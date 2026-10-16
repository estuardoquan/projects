<?php

namespace Tests\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

trait HasJsonApiData
{
    protected function jsonApiData(array $attributes, Model $model, ?string $type = null)
    {
        $type = $type ?: strtolower(
            preg_replace(
                '/(?<!^)[A-Z]/',
                '-$0',
                str_replace('App\Models\\', '', get_class($model))
            )
        );

        $type = $type === 'plus' ? $type : Str::plural($type);

        $data = [
            'type' => $type,
        ];

        $a = collect($attributes)->mapWithKeys(function ($k) use ($model) {
            return [
                $k => $model->{$k}
            ];
        });


        if (!$a->isEmpty()) {
            $data = array_merge($data, ['attributes' => $a->toArray()]);
        }

        if ($model->id) {
            $data = array_merge($data, ['id' => $model->id]);
        }

        return $data;
    }

    protected function jsonApiDataWithRelationships(
        array $relationships,
        array $attributes,
        $model,
        ?string $type = null
    ) {
        $data = $this->jsonApiData($attributes, $model, $type);

        $r = collect($relationships)->map(function ($v, $k) {
            $type = $k === 'plus' ? $k : Str::plural($k);

            if (is_string($v)) {
                return [
                    'data' => [
                        'type' => $type,
                        'id' => $v,
                    ]
                ];
            }

            if (is_array($v)) {
                $v = collect($v);
            }

            $a = $v->map(function ($n) use ($type) {
                return [
                    'type' => $type,
                    'id' => $n,
                ];
            });

            return [
                'data' => $a->toArray()
            ];
        });

        return $data = array_merge($data, [
            'relationships' => $r->toArray()
        ]);
    }
}
