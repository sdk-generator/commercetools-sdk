<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class SetCountriesAction extends \CommercetoolsSDK\DTOs\Store\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * New value to set.
     */
    public \CommercetoolsSDK\Collections\Store\CountryArray $countries;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'countries' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->countries = new \CommercetoolsSDK\Collections\Store\CountryArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Store\Country::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
