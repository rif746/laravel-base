<?php

namespace App\Console\Handlers\Translations;

use App\Console\Contracts\Translation\AttributeScanHandler;

class GenericSeoAttributeHandler implements AttributeScanHandler
{
    public function __construct(private readonly string $className) {}

    public function attributeClass(): string
    {
        return $this->className;
    }

    public function extractTranslationKeys(array $arguments): array
    {
        $keys = [];

        array_walk_recursive($arguments, function ($val) use (&$keys) {
            if (is_string($val) && (str_contains($val, '/') || str_contains($val, '.'))) {
                $keys[] = $val;
            }
        });

        return $keys;
    }
}
