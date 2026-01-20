<?php

namespace Tests\Feature\Controllers\Uploads;

use App\Models\User;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\Testing\File;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Storage;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class CreateS3UploadTest extends TestCase
{
    use RefreshDatabase;

    private File $file;

    private string $route;

    private FileSystem $storage;

    private User $user;

    public function setUp(): void
    {
        parent::setUp();

        $this->file = UploadedFile::fake()->image('photo.png');

        $this->route = route('api.upload.file');

        Storage::fake('s3');

        $this->user = User::factory()->create();
    }

    #[Test]
    public function user_can_upload_file_to_s3_bucket(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->user, [], 'api');

        $data = [
            $attribute = "attachment" => $this->file,
        ];

        $res = $this->json('POST', $this->route, $data)
            ->dump()
	    ->assertStatus(201)
            ->assertJsonPath('data.type', 'files');

        $file_hash = $this->file->hashName();

        Storage::assertExists($path = "files/{$file_hash}");

        $this->assertDatabaseHas('files', [
            'id' =>  $res->json('data.id'),
            'client_original_name' => $this->file->getClientOriginalName(),
            'path' => $path,
            'user_id' => $this->user->id,
        ]);
    }


    #[Test]
    public function user_upload_attachment_is_required(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->user, [], 'api');

        $data = [
            $attribute = "attachment" => null,
        ];

        $res = $this->json('POST', $this->route, $data)
            ->assertStatus(422)
            ->assertJsonPath('errors.0.source.pointer', $attribute);
    }

    #[Test]
    public function user_upload_attachment_must_be_of_type_file(): void
    {
        // $this->withoutExceptionHandling();

        Passport::actingAs($this->user, [], 'api');
        $data = [
            $attribute = "attachment" => 'string',
        ];

        $res = $this->json('POST', $this->route, $data)
            ->assertStatus(422)
            ->assertJsonPath('errors.0.source.pointer', $attribute);
    }
}
