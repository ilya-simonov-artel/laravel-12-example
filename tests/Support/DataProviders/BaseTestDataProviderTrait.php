<?php

namespace App\Tests\Support\DataProviders;

trait BaseTestDataProviderTrait
{
    const array locales = ['en', 'ru'];

    public static function createInvalidData(array $baseData, string $dataFieldName = 'data'): array
    {
        $dataProvider = [];

        foreach ($baseData as $key => $value) {
            foreach (self::locales as $locale) {
                $dataProvider["{$key}_{$locale}"] = [
                    $dataFieldName => $value[$dataFieldName],
                    'locale' => $locale,
                ];

                if (isset($value['fixture'])) {
                    $dataProvider["{$key}_{$locale}"]['fixture'] = str_replace('.json', "_{$locale}.json", $value['fixture']);
                }
            }
        }

        return $dataProvider;
    }

    public static function localeProvider(): array
    {
        return array_map(fn($locale) => [$locale], self::locales);
    }
}
