<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Project;

final class ChangeCountriesAction extends \CommercetoolsSDK\DTOs\Project\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'countries',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * New value to set. Must not be empty.
     */
    public \CommercetoolsSDK\Collections\StoreCountriesArray $countries;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'countries' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \CommercetoolsSDK\Collections\StoreCountriesArray::class, 'string')) !== null ? $this->countries = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
