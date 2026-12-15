<?php

namespace App\Http\Controllers;

use App\Models\LearningResource;
use App\Models\Video;
use App\Services\ProgramAccessService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MediaController extends Controller
{
    public function streamVideo(Request $request, Video $video, ProgramAccessService $accessService): StreamedResponse|BinaryFileResponse
    {
        $video->loadMissing('lesson');
        $check = $accessService->canAccessLesson($request->user(), $video->lesson);

        if (! $check['allowed']) {
            abort(403, 'Anda tidak memiliki hak akses untuk memutar video ini.');
        }

        $disk = Storage::disk($video->storage_disk);
        if (! $disk->exists($video->storage_key)) {
            abort(404, 'File video belum diunggah oleh admin.');
        }

        $fullPath = $disk->path($video->storage_key);
        $fileSize = filesize($fullPath);
        $mimeType = $video->mime_type ?: 'video/mp4';

        $start = 0;
        $end = $fileSize - 1;
        $status = 200;

        $headers = [
            'Content-Type' => $mimeType,
            'Accept-Ranges' => 'bytes',
            'Cache-Control' => 'private, no-store, max-age=0',
            'Content-Disposition' => 'inline; filename="' . basename($video->storage_key) . '"',
        ];

        if ($request->headers->has('Range')) {
            $range = $request->header('Range');
            if (preg_match('/bytes=(\d+)-(\d*)/', $range, $matches)) {
                $start = (int) $matches[1];
                $end = $matches[2] !== '' ? min((int) $matches[2], $fileSize - 1) : $fileSize - 1;
                $status = 206;
                $headers['Content-Range'] = "bytes {$start}-{$end}/{$fileSize}";
            }
        }

        $length = $end - $start + 1;
        $headers['Content-Length'] = (string) $length;

        return response()->stream(function () use ($fullPath, $start, $length) {
            $handle = fopen($fullPath, 'rb');
            fseek($handle, $start);
            $remaining = $length;
            $chunkSize = 1024 * 64;

            while ($remaining > 0 && ! feof($handle)) {
                $read = min($chunkSize, $remaining);
                echo fread($handle, $read);
                $remaining -= $read;
                flush();
            }
            fclose($handle);
        }, $status, $headers);
    }

    public function downloadResource(Request $request, LearningResource $resource, ProgramAccessService $accessService): StreamedResponse
    {
        $resource->loadMissing('lesson');
        $check = $accessService->canAccessLesson($request->user(), $resource->lesson);

        if (! $check['allowed']) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengunduh materi ini.');
        }

        $disk = Storage::disk($resource->storage_disk);
        if (! $disk->exists($resource->storage_key)) {
            abort(404, 'File materi belum tersedia.');
        }

        $resource->increment('download_count');

        return $disk->download($resource->storage_key, basename($resource->storage_key));
    }
}
