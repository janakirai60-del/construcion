<?php

namespace App\Http\Traits;

use App\Services\ImageUploadService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

trait HandlesImageUploads
{
    protected function resolveUploadedImage(FormRequest|Request $request, array $data, string $field, string $folder, ?string $oldPath = null, string $targetField = 'image'): array
    {
        if ($request->hasFile($field)) {
            $data[$targetField] = app(ImageUploadService::class)->store(
                $request->file($field),
                $folder,
                $oldPath
            );
        }

        unset($data[$field]);

        return $data;
    }
}
