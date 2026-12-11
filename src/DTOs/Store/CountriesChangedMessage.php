<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class CountriesChangedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * [Countries](ctp:api:type:StoreCountry) added to the [Store](ctp:api:type:Store).
     */
    public \CommercetoolsSDK\Collections\Store\CountryArray $addedCountries;
    /**
     * [Countries](ctp:api:type:StoreCountry) removed from the [Store](ctp:api:type:Store).
     */
    public \CommercetoolsSDK\Collections\Store\CountryArray $removedCountries;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'addedCountries' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->addedCountries = new \CommercetoolsSDK\Collections\Store\CountryArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Store\Country::class)) : parent::assignMember($name, $value),
            'removedCountries' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->removedCountries = new \CommercetoolsSDK\Collections\Store\CountryArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Store\Country::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
