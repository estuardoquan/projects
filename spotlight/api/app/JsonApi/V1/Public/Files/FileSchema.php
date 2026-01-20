<?php

namespace App\JsonApi\V1\Public\Files;

use App\JsonApi\Proxies\Models\PublicFile;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use LaravelJsonApi\Eloquent\Contracts\Paginator;
use LaravelJsonApi\Eloquent\Fields\DateTime;
use LaravelJsonApi\Eloquent\Fields\ID;
use LaravelJsonApi\Eloquent\Fields\Relations\BelongsTo;
use LaravelJsonApi\Eloquent\Fields\Str;
use LaravelJsonApi\Eloquent\Filters\WhereIdIn;
use LaravelJsonApi\Eloquent\Pagination\PagePagination;
use LaravelJsonApi\Eloquent\ProxySchema;

class FileSchema extends ProxySchema
{

    /**
     * The model the schema corresponds to.
     *
     * @var string
     */
    public static string $model = PublicFile::class;

    /**
     * Get the resource fields.
     *
     * @return array
     */
    public function fields(): array
    {
        $storage = Storage::disk('s3');
        return [
            ID::make()->uuid(),
            Str::make('url', 'path')->serializeUsing(function ($value) use ($storage) {
                return Storage::temporaryUrl($value, Carbon::now()->addMinutes(1));
            }),

            BelongsTo::make('user')->type('users'),
        ];
    }

    /**
     * Get the resource filters.
     *
     * @return array
     */
    public function filters(): array
    {
        return [
            WhereIdIn::make($this),
        ];
    }

    /**
     * Get the resource paginator.
     *
     * @return Paginator|null
     */
    public function pagination(): ?Paginator
    {
        return PagePagination::make();
    }

    /**
     * Set global index query filter.
     *
     * @return Builder
     */
    public function indexQuery(?Request $request, Builder $query): Builder
    {
        return $query->where('user_id', Auth::id());
    }
}
