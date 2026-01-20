<?php

namespace App\JsonApi\V1\Public;

use App\Models\File;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use LaravelJsonApi\Core\Server\Server as BaseServer;

class Server extends BaseServer
{

    /**
     * The base URI namespace for this server.
     *
     * @var string
     */
    protected string $baseUri = '/api/v1/public';

    /**
     * Bootstrap the server when it is handling an HTTP request.
     *
     * @return void
     */
    public function serving(): void
    {
        /**
         * The "deleting" hook of the file model.
         */
        File::deleting(function (File $f) {
            /**
             * Delete file from storage.
             */
            File::storage_delete($f->path);
            /**
             * Detatch all posts.
             */
            $f->posts()->detach();
        });

        /**
         * The "creating" hook of the post model.
         */
        Post::creating(function (Post $p): void {
            /**
             * Associate auth user.
             */
            $p->user()->associate(Auth::user());
        });

        /**
         * The "deleting" hook of the post model.
         */
        Post::deleting(function (Post $p): void {
            /**
             * Detatch all files.
             */
            $p->files()->detach();
        });
    }

    /**
     * Get the server's list of schemas.
     *
     * @return array<int,string>
     */
    protected function allSchemas(): array
    {
        return [
            Files\FileSchema::class,
            Posts\PostSchema::class,
            Users\UserSchema::class,
        ];
    }
}
