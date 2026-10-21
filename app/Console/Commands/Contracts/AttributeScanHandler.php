<?php

namespace App\Console\Commands\Contracts;

interface AttributeScanHandler
{
    /**
     * Nama kelas atribut PHP (misal: 'LayoutData', 'Layout')
     */
    public function attributeClass(): string;

    /**
     * Ekstrak kunci translasi dari argumen atribut
     *
     * @param array $arguments Argumen yang dievaluasi dari atribut
     * @return array<int, string>
     */
    public function extractTranslationKeys(array $arguments): array;
}
