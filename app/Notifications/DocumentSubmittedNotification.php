<?php

namespace App\Notifications;

use App\Filament\Resources\LpjResource;
use App\Filament\Resources\Proposals\ProposalResource;
use App\Filament\Resources\RabResource;
use App\Models\Lpj;
use App\Models\Proposal;
use App\Models\Rab;
use Illuminate\Bus\Queueable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notification;

class DocumentSubmittedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Model $document,
        public string $documentType,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => "{$this->documentType} baru diajukan",
            'body' => $this->documentTitle(),
            'document_type' => $this->documentType,
            'document_id' => $this->document->getKey(),
            'ormawa_id' => $this->document->getAttribute('ormawa_id'),
            'url' => $this->documentUrl(),
        ];
    }

    private function documentTitle(): string
    {
        return (string) ($this->document->getAttribute('judul')
            ?? $this->document->getAttribute('nama_program')
            ?? 'Dokumen diajukan');
    }

    private function documentUrl(): string
    {
        return match (true) {
            $this->document instanceof Proposal => ProposalResource::getUrl('view', ['record' => $this->document]),
            $this->document instanceof Rab => RabResource::getUrl('view', ['record' => $this->document]),
            $this->document instanceof Lpj => LpjResource::getUrl('view', ['record' => $this->document]),
            default => url('/admin'),
        };
    }
}
