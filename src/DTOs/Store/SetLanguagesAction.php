<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class SetLanguagesAction extends \CommercetoolsSDK\DTOs\Store\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set.
     *
     * If a language is not configured for the Project, a [ProjectNotConfiguredForLanguages](ctp:api:type:ProjectNotConfiguredForLanguagesError) error is returned.
     */
    public \TypedArray\StringArray $languages;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'languages' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->languages = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
