<?php

namespace Tests\Unit\Storage;

use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;


class MinioS3Test extends TestCase
{

    use RefreshDatabase;

    #[Test]
    public function minio_add_new_file(): void
    {
        $created = Storage::disk('s3')->put('test/file.txt', 'Hello World!');
        $this->assertTrue($created);
    }

    #[Test]
    public function minio_check_file_exists(): void
    {
        $exists = Storage::disk('s3')->exists('test/file.txt');
        $this->assertTrue($exists);
    }

    #[Test]
    public function minio_check_file_size(): void
    {
        $size = Storage::disk('s3')->size('test/file.txt');
        $this->assertEquals($size, 12);
    }

    #[Test]
    public function minio_read_file()
    {
        $text = 'Hello World!';

        $file = Storage::disk('s3')->get('test/file.txt');

        $this->assertEquals($text, $file);
    }

    #[Test]
    public function minio_read_files()
    {
        $files = Storage::disk('s3')->files('test');

        $this->assertCount(1, $files);
        $this->assertNotNull($files);
    }

    #[Test]
    public function minio_get_file_url()
    {
        $url = Storage::disk('s3')->url('test/file.txt');
        dump($url);
    }

    #[Test]
    public function minio_get_temporary_file_url()
    {
        $url = Storage::disk('s3')->temporaryUrl('test/file.txt', Carbon::now()->addMinutes(1));
        dump($url);
    }

    #[Test]
    public function minio_delete_file()
    {
        $deleted = Storage::disk('s3')->delete('test/file.txt');
        $this->assertTrue($deleted);

        $exists = Storage::disk('s3')->exists('test/file.txt');
        $this->assertFalse($exists);
    }
}
