<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class EventoVideoController extends Controller
{
    public function show(Evento $evento): BinaryFileResponse
    {
        abort_if($evento->video_path === null, 404);

        $disco = Storage::disk('public');

        abort_unless($disco->exists($evento->video_path), 404);

        return response()->file($disco->path($evento->video_path), [
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
}