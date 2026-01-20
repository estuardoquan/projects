<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Post extends Model
{
    use HasFactory,
        HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'text',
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

    /**
     * Get the related file models.
     *
     * @return Illuminate\Database\Eloquent\Relations\MorphToMany
     */
    public function files(): MorphToMany
    {
        return $this->morphToMany(
            File::class,
            'model',
            'model_has_files',
            'model_id',
            'file_id',
        );
    }
}
