<?php

namespace App\Tests\Support\Services;

use RonasIT\AutoDoc\Exceptions\MissedProductionFilePathException;
class SwaggerService
{
    protected ?string $prodFilePath;

    /**
     * @throws MissedProductionFilePathException
     */
    public function __construct()
    {
        $this->prodFilePath = config('auto-doc.drivers.local.production_path');

        if (empty($this->prodFilePath)) {
            throw new MissedProductionFilePathException();
        }
    }
    public function saveData(): void
    {
        unlink(storage_path('temp_documentation.json'));

        $directory = dirname($this->prodFilePath);
        $pattern = $directory . '/temp_documentation_*.json';
        $files = glob($pattern);

        if (!$files) {
            return;
        }

        $data = [];

        foreach ($files as $file) {
            if (file_exists($file)) {
                $content = json_decode(file_get_contents($file), true);
                $this->recursiveMerge($data, $content);
                unlink($file);
            }
        }

        $data = $this->dataSort($data);

        file_put_contents($this->prodFilePath, json_encode($data));
    }

    public function dataSort(array $data): array
    {
        ksort($data['paths']);
        ksort($data['components']['schemas']);

        return $data;
    }

    public function recursiveMerge(array &$array1, array $array2): void
    {
        foreach ($array2 as $key => $value) {
            if (is_array($value) && isset($array1[$key]) && is_array($array1[$key])) {
                $this->recursiveMerge($array1[$key], $value);
            } else {
                if (!isset($array1[$key]) || $array1[$key] !== $value) {
                    $array1[$key] = $value;
                }
            }
        }
    }
}
