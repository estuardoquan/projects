<?php

namespace Tests\Unit\Storage;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;


class PublicDiskTest extends TestCase
{

    use RefreshDatabase;

    #[Test]
    public function public_disk_add_new_file(): void
    {
        $created = Storage::disk('public')->put(
            'test/file.txt',
            'Hello World!'
        );

        $this->assertTrue($created);
    }

    #[Test]
    public function public_disk_check_file_exists(): void
    {
        $exists = Storage::disk('public')->exists('test/file.txt');

        $this->assertTrue($exists);
    }

    #[Test]
    public function public_disk_check_file_size(): void
    {
        $size = Storage::disk('public')->size('test/file.txt');

        $this->assertEquals($size, 12);
    }

    #[Test]
    public function public_disk_read_file()
    {
        $text = 'Hello World!';

        $file = Storage::disk('public')->get('test/file.txt');

        $this->assertEquals($text, $file);
    }

    #[Test]
    public function public_disk_read_files()
    {
        $files = Storage::disk('public')->files('test');

        $this->assertCount(1, $files);
        $this->assertNotNull($files);
    }

    #[Test]
    public function public_disk_get_file_url()
    {
        $url = Storage::disk('public')->url('test/file.txt');
        // $url = asset('test/file.txt');

        dump($url);
    }
    /**
     * Driver does not support temporary urls
     */
    // #[Test]
    // public function public_disk_get_temporary_file_url()
    // {
    //     $url = Storage::disk('public')
    //         ->temporaryUrl(
    //             'test/file.txt',
    //             Carbon::now()->addMinutes(1)
    //         );

    //     dump($url);
    // }

    #[Test]
    public function public_disk_delete_file()
    {
        $deleted = Storage::disk('public')->delete('test/file.txt');

        $this->assertTrue($deleted);

        $exists = Storage::disk('public')->exists('test/file.txt');

        $this->assertFalse($exists);
    }
}
