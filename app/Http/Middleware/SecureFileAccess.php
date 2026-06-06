<?php

namespace App\Http\Middleware;

use App\Models\Lpj;
use App\Models\Proposal;
use App\Models\Rab;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecureFileAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        abort_unless($user, 403);

        $area = (string) $request->route('area');
        $path = ltrim((string) $request->route('path'), '/');
        $relativePath = "{$area}/{$path}";

        $record = match ($area) {
            'proposal' => Proposal::where('file_proposal', $relativePath)->first(),
            'rab' => Rab::where('file_rab', $relativePath)->first(),
            'lpj' => Lpj::where('file_lpj', $relativePath)->first(),
            'bukti' => Lpj::where('file_bukti_pengeluaran', $relativePath)->first(),
            default => null,
        };

        abort_unless($record, 404);

        $isReviewer = $user->hasAnyRole(['super_admin', 'kemahasiswaan', 'lkpka', 'mpm']);
        $ownsOrmawa = $user->isAdminOrmawa() && (int) $user->ormawa_id === (int) $record->ormawa_id;

        abort_unless($isReviewer || $ownsOrmawa, 403);

        return $next($request);
    }
}
