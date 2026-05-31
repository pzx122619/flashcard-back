<?php

namespace App\Kernel\ValueObjects;

use Illuminate\Contracts\Support\Jsonable;
use JsonSerializable;

abstract class ValueObject implements Jsonable, JsonSerializable
{
    abstract public function getValue(): mixed;

    abstract public function __toString(): string;

    public function toJson($options = 0): string
    {
        return json_encode($this->__toString());
    }

    public function jsonSerialize(): string
    {
        return $this->toJson();
    }
}
