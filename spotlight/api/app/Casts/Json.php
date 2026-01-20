<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\Castable;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Database\Eloquent\JsonEncodingException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use JsonException;
use JsonSerializable;
use Symfony\Component\Console\Exception\LogicException;


class Json implements Arrayable, Castable, JsonSerializable
{

    /**
     * Create a new class instance.
     */
    public function __construct(protected ?array $fill, ?object $o)
    {
        foreach ($fill as $k) {
            if (isset($o->{$k})) {
                $this->{$k} = $o->{$k};
            } else {
                $this->{$k} = null;
            }
        }
    }

    /**
     * Convert the model instance to an array.
     *
     * @return array
     */
    public function toArray(): array
    {
        $a = [];

        foreach ($this->fill as $f) {
            if (isset($this->{$f})) {
                $a[$f] = $this->{$f};
            }
        }

        return $a;
    }

    /**
     * Convert the model instance to JSON.
     *
     * @param  int  $options
     * @return string
     *
     * @throws \Illuminate\Database\Eloquent\JsonEncodingException
     */
    public function toJson(int $options = 0)
    {
        try {
            $json = json_encode($this->jsonSerialize(), $options | JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            throw JsonEncodingException::forAttribute($this, 'json-attribute', $e->getMessage());
        }

        return $json;
    }

    /**
     * Convert the object into something JSON serializable.
     *
     * @return mixed
     */
    public function jsonSerialize(): mixed
    {
        return $this->toArray();
    }

    public static function castAttributes(array $a)
    {
        return ':' . Arr::join($a, ',');
    }

    /**
     * Get the caster class to use when casting from / to this cast target.
     *
     * @param  array<string,mixed>  $arguments
     */
    public static function castUsing(array $arguments): CastsAttributes
    {
        return new class($arguments) implements CastsAttributes
        {
            // public bool $withoutObjectCaching = true;

            public function __construct(private array $arguments)
            {
                $this->arguments = $arguments;
            }

            public function get(Model $model, string $key, mixed $value, array $attributes)
            {
                return new Json($this->arguments, json_decode($attributes[$key]));
            }

            public function set(Model $model, string $key, mixed $value, array $attributes): array
            {
                if ($value instanceof Json) {
                    $value = $value->toArray();
                }

                if (isset($attributes[$key]) && is_array($value)) {
                    $a = (array) json_decode($attributes[$key]);

                    foreach (array_keys($value) as $k) {
                        if (!in_array($k, $this->arguments)) {
                            unset($value[$k]);
                        }
                    }

                    $value = array_replace($a, $value);
                }

                return [
                    $key => json_encode($value),
                ];
            }
        };;
    }
}
