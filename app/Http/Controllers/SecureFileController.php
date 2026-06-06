<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SecureFileController extends Controller
{
    public function show(string $area, string $path): BinaryFileResponse|Response
    {
        $relativePath = "{$area}/{$path}";

        abort_unless(Storage::disk('private')->exists($relativePath), 404);

        return response()->file(Storage::disk('private')->path($relativePath));
    }
}
