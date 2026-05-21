<?php

namespace App\Solarity;

class VariationType
{
    public const COLOR = 'color';
    public const SIZE = 'size';
    public const WEIGHT = 'weight';
    public const LENGHT = 'length';
    public const HEIGHT = 'height';
    public const POWER = 'power';
    public const DEFAULT = 'default';
    public const NUMBER = 'number';

    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public static function getVariationTypeList(): array {
        return [
            self::COLOR,
            self::SIZE,
            self::WEIGHT,
            self::LENGHT,
            self::HEIGHT,
            self::POWER,
            self::DEFAULT,
            self::NUMBER,
        ];
    }
}
