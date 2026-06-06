<?php

namespace App\Filament\Resources\Proposals\Tables;

use App\Models\Ormawa;
use App\Models\Proposal;
use App\Services\ProposalReviewService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProposalsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nomor_pengajuan')
                    ->label('Nomor')
                    ->searchable(),
                TextColumn::make('judul')
                    ->limit(35)
                    ->searchable(),
                TextColumn::make('ormawa.nama')
                    ->label('ORMAWA')
                    ->searchable(),
                TextColumn::make('programKerja.nama_program')
                    ->label('Program Kerja')
                    ->searchable(),
                TextColumn::make('dana_diajukan')
                    ->label('Dana Diajukan')
                    ->money('IDR', locale: 'id')
                    ->sortable(),
                TextColumn::make('dana_disetujui')
                    ->label('Dana Disetujui')
                    ->money('IDR', locale: 'id')
                    ->placeholder('-')
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Draft', 'Dibatalkan' => 'gray',
                        'Diajukan' => 'warning',
                        'Dalam Review' => 'info',
                        'Revisi' => 'warning',
                        'Disetujui' => 'success',
                        'Ditolak' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('revisi_ke')
                    ->label('Revisi')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('submitted_at')
                    ->label('Diajukan')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('reviewer.name')
                    ->label('Reviewer')
                    ->placeholder('-')
                    ->toggleable(),
                TextColumn::make('reviewed_by_role')
                    ->label('Role Reviewer')
                    ->placeholder('-')
                    ->toggleable(),
                TextColumn::make('reviewed_at')
                    ->label('Direview')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'Draft' => 'Draft',
                        'Diajukan' => 'Diajukan',
                        'Dalam Review' => 'Dalam Review',
                        'Revisi' => 'Revisi',
                        'Disetujui' => 'Disetujui',
                        'Ditolak' => 'Ditolak',
                        'Dibatalkan' => 'Dibatalkan',
                    ]),
                SelectFilter::make('ormawa_id')
                    ->label('ORMAWA')
                    ->options(fn (): array => Ormawa::query()->pluck('nama', 'id')->all()),
                SelectFilter::make('reviewed_by_role')
                    ->label('Role Reviewer')
                    ->options([
                        'super_admin' => 'Super Admin',
                        'kemahasiswaan' => 'Kemahasiswaan/LKPKA',
                        'mpm' => 'MPM',
                    ]),
                Filter::make('submitted_at')
                    ->schema([
                        DatePicker::make('submitted_from')->label('Diajukan Dari'),
                        DatePicker::make('submitted_until')->label('Diajukan Sampai'),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query
                        ->when($data['submitted_from'] ?? null, fn (Builder $query, string $date): Builder => $query->whereDate('submitted_at', '>=', $date))
                        ->when($data['submitted_until'] ?? null, fn (Builder $query, string $date): Builder => $query->whereDate('submitted_at', '<=', $date))),
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('review')
                    ->label('Review')
                    ->color('primary')
                    ->schema([
                        Select::make('status')
                            ->label('Status Review')
                            ->options([
                                'Dalam Review' => 'Dalam Review',
                                'Revisi' => 'Revisi',
                                'Disetujui' => 'Disetujui',
                                'Ditolak' => 'Ditolak',
                            ])
                            ->live()
                            ->required(),
                        TextInput::make('dana_disetujui')
                            ->label('Dana Disetujui')
                            ->prefix('Rp')
                            ->numeric()
                            ->visible(fn (Get $get): bool => $get('status') === 'Disetujui'),
                        Textarea::make('catatan_reviewer')
                            ->label('Catatan Reviewer')
                            ->required(fn (Get $get): bool => in_array($get('status'), ['Revisi', 'Ditolak'], true)),
                    ])
                    ->visible(fn (Proposal $record): bool => auth()->user()?->hasAnyRole(['super_admin', 'kemahasiswaan', 'lkpka', 'mpm'])
                        && in_array($record->status, ['Diajukan', 'Dalam Review'], true))
                    ->action(function (Proposal $record, array $data): void {
                        app(ProposalReviewService::class)->reviewProposal(
                            proposal: $record,
                            reviewer: auth()->user(),
                            statusBaru: $data['status'],
                            catatan: $data['catatan_reviewer'] ?? null,
                            danaDisetujui: isset($data['dana_disetujui']) ? (float) $data['dana_disetujui'] : null,
                        );

                        Notification::make()
                            ->title('Review proposal berhasil disimpan.')
                            ->success()
                            ->send();
                    }),
                Action::make('submitProposal')
                    ->label('Ajukan Proposal')
                    ->color('primary')
                    ->requiresConfirmation()
                    ->visible(fn (Proposal $record): bool => auth()->user()?->isAdminOrmawa()
                        && $record->ormawa_id === auth()->user()?->ormawa_id
                        && $record->isEditableByOrmawa())
                    ->action(function (Proposal $record): void {
                        app(ProposalReviewService::class)->submitProposal($record, auth()->user());

                        Notification::make()
                            ->title('Proposal berhasil diajukan.')
                            ->success()
                            ->send();
                    }),
                Action::make('startReview')
                    ->label('Mulai Review')
                    ->color('info')
                    ->requiresConfirmation()
                    ->visible(fn (Proposal $record): bool => auth()->user()?->hasAnyRole(['super_admin', 'kemahasiswaan', 'lkpka', 'mpm'])
                        && $record->status === 'Diajukan')
                    ->action(function (Proposal $record): void {
                        app(ProposalReviewService::class)->reviewProposal($record, auth()->user(), 'Dalam Review', null);

                        Notification::make()
                            ->title('Review proposal dimulai.')
                            ->success()
                            ->send();
                    }),
                Action::make('approve')
                    ->label('Setujui')
                    ->color('success')
                    ->schema([
                        TextInput::make('dana_disetujui')
                            ->label('Dana Disetujui')
                            ->prefix('Rp')
                            ->numeric()
                            ->required(),
                        Textarea::make('catatan_reviewer')
                            ->label('Catatan Reviewer'),
                    ])
                    ->visible(fn (Proposal $record): bool => auth()->user()?->hasAnyRole(['super_admin', 'kemahasiswaan', 'lkpka', 'mpm'])
                        && $record->isWaitingReview())
                    ->action(function (Proposal $record, array $data): void {
                        app(ProposalReviewService::class)->reviewProposal(
                            proposal: $record,
                            reviewer: auth()->user(),
                            statusBaru: 'Disetujui',
                            catatan: $data['catatan_reviewer'] ?? null,
                            danaDisetujui: (float) $data['dana_disetujui'],
                        );

                        Notification::make()
                            ->title('Proposal disetujui.')
                            ->success()
                            ->send();
                    }),
                Action::make('requestRevision')
                    ->label('Minta Revisi')
                    ->color('warning')
                    ->schema([
                        Textarea::make('catatan_reviewer')
                            ->label('Catatan Revisi')
                            ->required(),
                    ])
                    ->visible(fn (Proposal $record): bool => auth()->user()?->hasAnyRole(['super_admin', 'kemahasiswaan', 'lkpka', 'mpm'])
                        && $record->isWaitingReview())
                    ->action(function (Proposal $record, array $data): void {
                        app(ProposalReviewService::class)->reviewProposal($record, auth()->user(), 'Revisi', $data['catatan_reviewer']);

                        Notification::make()
                            ->title('Proposal dikembalikan untuk revisi.')
                            ->success()
                            ->send();
                    }),
                Action::make('reject')
                    ->label('Tolak')
                    ->color('danger')
                    ->schema([
                        Textarea::make('catatan_reviewer')
                            ->label('Alasan Penolakan')
                            ->required(),
                    ])
                    ->visible(fn (Proposal $record): bool => auth()->user()?->hasAnyRole(['super_admin', 'kemahasiswaan', 'lkpka', 'mpm'])
                        && $record->isWaitingReview())
                    ->action(function (Proposal $record, array $data): void {
                        app(ProposalReviewService::class)->reviewProposal($record, auth()->user(), 'Ditolak', $data['catatan_reviewer']);

                        Notification::make()
                            ->title('Proposal ditolak.')
                            ->success()
                            ->send();
                    }),
                Action::make('cancelProposal')
                    ->label('Batalkan')
                    ->color('gray')
                    ->requiresConfirmation()
                    ->visible(fn (Proposal $record): bool => auth()->user()?->isAdminOrmawa()
                        && $record->ormawa_id === auth()->user()?->ormawa_id
                        && $record->isEditableByOrmawa())
                    ->action(function (Proposal $record): void {
                        app(ProposalReviewService::class)->cancelProposal($record, auth()->user());

                        Notification::make()
                            ->title('Proposal dibatalkan.')
                            ->success()
                            ->send();
                    }),
                EditAction::make()
                    ->visible(fn (Proposal $record): bool => auth()->user()?->can('update', $record) ?? false),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
