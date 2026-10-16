<?php

namespace Tests\Traits;

use Exception;
use Illuminate\Database\Eloquent\Model;

trait HasJsonApiStructure
{
    protected const JSON_API_STRUCT_RELATED = 0b01;
    protected const JSON_API_STRUCT_INCLUDED = 0b10;

    private static function jsonApiStructureBin(bool $index = false, int $relation = 0): array
    {
        if ($relation > self::JSON_API_STRUCT_INCLUDED) {
            throw new Exception('Bad parameter: $relation');
        }

        $structure = [
            'type',
            'id',
            'attributes',
            'links',
        ];

        if ($relation & (self::JSON_API_STRUCT_RELATED | self::JSON_API_STRUCT_INCLUDED)) {
            array_push($structure, 'relationships');
        }

        if ($index) {
            $res = [
                'data' => [
                    $structure
                ],
            ];
        } else {
            $res =  [
                'data' => $structure,
            ];
        }

        if ($relation & self::JSON_API_STRUCT_INCLUDED) {
            array_push($res, 'included');
        }

        return $res;
    }
}
