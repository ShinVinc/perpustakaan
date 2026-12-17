<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class PixelVaultClient
{
    public function upload(UploadedFile $file): string
    {
        $contents = file_get_contents($file->getRealPath());

        if ($contents === false) {
            throw $this->failed();
        }

        $pending = Http::acceptJson()->timeout(30);

        $key = config('services.pixelvault.key');
        if (is_string($key) && $key !== '') {
            $pending = $pending->withToken($key);
        }

        try {
            $response = $pending->attach(
                'file',
                $contents,
                $file->getClientOriginalName(),
                ['Content-Type' => $file->getMimeType() ?: 'application/octet-stream'],
            )->post('https://api.pixelvault.dev/v1/images');
        } catch (ConnectionException) {
            throw $this->failed();
        }

        $url = $response->json('data.url');

        if (! $response->successful() || ! is_string($url) || filter_var($url, FILTER_VALIDATE_URL) === false) {
            throw $this->failed();
        }

        return $url;
    }

    private function failed(): ValidationException
    {
        return ValidationException::withMessages([
            'cover' => __('messages.cover_upload_failed'),
        ]);
    }
}
