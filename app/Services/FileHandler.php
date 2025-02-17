<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class FileHandler
{
    public function upload($file, $disk = 'public', $destination = '', $keepOriginalName = false): false|string
    {
        $fileName = $keepOriginalName ? $file->getClientOriginalName() : $this->generateUniqueFilename($file);

        $path = $destination ? "$destination/$fileName" : $fileName;

        if ($file->storeAs($destination, $fileName, $disk)) {
            return $path;
        }

        return false;
    }

    public function uploadMultiple($files, $disk = 'public', $destination = '', $keepOriginalName = false): array
    {
        $uploadedFiles = [];
        foreach ($files as $file) {
            $uploadedPath = $this->upload($file, $disk, $destination, $keepOriginalName);
            if ($uploadedPath) {
                $uploadedFiles[] = $uploadedPath;
            }
        }

        return $uploadedFiles;
    }

    public function delete($path, $disk = 'public'): bool
    {
        return Storage::disk($disk)->delete($path);
    }

    public function validateExtension(string $fileName, array $validExtensions): bool
    {
        // Extract the file extension
        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        // Check if the extension is in the list of valid extensions
        return in_array($extension, array_map('strtolower', $validExtensions), true);
    }

    private function generateUniqueFilename($file): string
    {
        // Get the original extension of the file
        $extension = $file->getClientOriginalExtension();

        // Get the original filename without the extension
        $filenameWithoutExtension = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

        // Generate a unique ID and append it to the filename, preserving the extension
        return $filenameWithoutExtension . '_' . uniqid() . '.' . $extension;
    }

}
