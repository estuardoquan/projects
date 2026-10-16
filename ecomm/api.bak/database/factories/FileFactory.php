<?php

namespace Database\Factories;

use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Http\Testing\File;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\File>
 */
class FileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string,mixed>
     */

    // private Filesystem $storage;

    // private File $file;

    public function definition(): array
    {
        // $this->storage ??= Storage::fake('public');

        // $this->file ??= UploadedFile::fake()->image('photo.png');

        return [
            // 'client_original_name' => $this->file->getClientoriginalName(),
            // 'path' => Storage::put('files', $this->file),
            'client_original_name' => '',
            'path' => '',
        ];
    }
}
