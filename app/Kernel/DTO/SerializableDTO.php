<?php

declare(strict_types=1);

namespace App\Kernel\DTO;

use App\Kernel\ValueObjects\ValueObject;
use Carbon\CarbonInterface;
use Illuminate\Contracts\Support\Jsonable;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

readonly class SerializableDTO extends DTO implements Jsonable
{
    public function toArray(): array
    {
        $properties = get_object_vars($this);
        $data = [];

        foreach ($properties as $property => $value) {
            if ($value instanceof Collection) {
                $value = $value->toArray();
            }
            if (is_array($value)) {
                $parsedValue = array_map(function (mixed $item) {
                    return $this->parseValue($item);
                }, $value);
            } else {
                $parsedValue = $this->parseValue($value);
            }

            $data[$this->formatArrayKey($property)] = $parsedValue;
        }

        return $data;
    }

    protected function parseValue(mixed $value): mixed
    {
        if ($value instanceof SerializableDTO) {
            $parsedValue = $value->toArray();
        } elseif ($value instanceof \BackedEnum) {
            $parsedValue = $value->value;
        } elseif ($value instanceof CarbonInterface) {
            $parsedValue = $value->toDateTimeString();
        } elseif ($value instanceof ValueObject) {
            $parsedValue = $value->getValue();
        } else {
            $parsedValue = $value;
        }

        return $parsedValue;
    }

    protected function formatArrayKey(string $key): string
    {
        return Str::camel($key);
    }

    public function toJson($options = 0): string
    {
        return json_encode($this->toArray(), $options);
    }
}
