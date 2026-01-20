<?php

namespace App\Models;

use Carbon\Carbon;
use Error;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Facades\Storage;
use Throwable;

class File extends Model
{
    use HasFactory,
        HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'client_original_name',
        'path',
    ];


    /**
     * Get the related user.
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo 
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'user_id',
            'id'
        );
    }

    public static function storage_put(mixed $file): string
    {
        $path = '';

        try {
            $path = Storage::disk('s3')->put("files", $file);
        } catch (Throwable $e) {
            throw new Error($e);
        }

        return $path;
    }

    public static function storage_delete(string $path): bool
    {
        $b = false;

        try {
            $b = Storage::disk('s3')->delete($path);
        } catch (Throwable $e) {
            throw new Error($e);
        }

        return $b;
    }

    // public static function storage_url(string $path, ?int $t): string
    // {
    //     return Storage::disk('s3')->temporaryUrl($path, Carbon::now()->addMinutes($t ?: 1));
    // }

    /**
     * Get the related model.
     *
     * @return Illuminate\Database\Eloquent\Relations\MorphTo
     */
    // public function attachable(): MorphTo
    // {
    //     return $this->morphTo(
    //         'model',
    //         'model_type',
    //         'model_id',
    //         'id'
    //     );
    // }

    /**
     * Get the related file models.
     *
     * @return Illuminate\Database\Eloquent\Relations\MorphToMany
     */
    public function posts(): MorphToMany
    {
        return $this->morphedByMany(
            Post::class,
            'model',
            'model_has_files',
            'file_id',
            'model_id',
        );
    }
}
