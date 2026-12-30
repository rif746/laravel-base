<?php

namespace App\Console\Handlers\Translations;

use App\Console\Contracts\Translation\AttributeScanHandler;

class LayoutDataAttributeHandler implements AttributeScanHandler
{
    public function attributeClass(): string
    {
        return 'LayoutData';
    }

    public function extractTranslationKeys(array $arguments): array
    {
        $keys = [];

        // Get 'header' if it is a translation key
        if (isset($arguments['header']) && is_string($arguments['header']) && $this->isTranslationKey($arguments['header'])) {
            $keys[] = $arguments['header'];
        }

        // Get breadcrumbs (only KEY/LABEL from array, ignore URL/Value)
        if (isset($arguments['breadcrumbs']) && is_array($arguments['breadcrumbs'])) {
            foreach ($arguments['breadcrumbs'] as $labelKey => $url) {
                if (is_string($labelKey) && $this->isTranslationKey($labelKey)) {
                    $keys[] = $labelKey;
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
