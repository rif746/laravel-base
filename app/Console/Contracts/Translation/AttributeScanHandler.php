<?php

namespace App\Console\Contracts\Translation;

interface AttributeScanHandler
{
    /**
     * The PHP attribute class name (e.g., 'LayoutData' or 'Layout').
     */
    public function attributeClass(): string;

    /**
     * Extract translation keys from the attribute arguments.
     *
     * @param array $arguments The evaluated attribute arguments.
     * @return array
     */
    public function extractTranslationKeys(array $arguments): array;
}
