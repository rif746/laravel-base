<?php

namespace App\Console\Handlers\Translations;

use App\Console\Contracts\Translation\AttributeScanHandler;

class LayoutAttributeHandler implements AttributeScanHandler
{
    public function attributeClass(): string
    {
        return 'Layout';
    }

    public function extractTranslationKeys(array $arguments): array
    {
        $keys = [];

        foreach ($arguments as $argument) {
            if (is_array($argument)) {
                foreach ($argument as $label) {
                    $keys[] = $label;
                }
            }
        }

        return $keys;
    }

    private function isTranslationKey(string $value): bool
    {
        return str_contains($value, '/') || str_contains($value, '.');
    }
}
