<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class CreatedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'distributionChannels',
        'id',
        'lastModifiedAt',
        'productSelections',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'supplyChannels',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * [Countries](ctp:api:type:StoreCountry) of the [Store](ctp:api:type:Store) that was created.
     */
    public \CommercetoolsSDK\Collections\Store\CountryArray $countries;
    public \CommercetoolsSDK\DTOs\Custom\Fields $custom;
    /**
     * [Distribution Channels](ctp:api:type:ChannelRoleEnum) of the [Store](ctp:api:type:Store) that was created.
     */
    public \CommercetoolsSDK\Collections\Channel\ReferenceArray $distributionChannels;
    /**
     * Languages of the [Store](ctp:api:type:Store) that was created. Languages are represented as [IETF language tags](https://en.wikipedia.org/wiki/IETF_language_tag).
     */
    public \TypedArray\StringArray $languages;
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    /**
     * [ProductSelectionSettings](ctp:api:type:ProductSelectionSetting) of the [Store](ctp:api:type:Store) that was created.
     */
    public \CommercetoolsSDK\Collections\Product\SelectionSettingArray $productSelections;
    /**
     * [Supply Channels](ctp:api:type:ChannelRoleEnum) of the [Store](ctp:api:type:Store) that was created.
     */
    public \CommercetoolsSDK\Collections\Channel\ReferenceArray $supplyChannels;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'countries' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->countries = new \CommercetoolsSDK\Collections\Store\CountryArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Store\Country::class)) : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'languages' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->languages = $list : parent::assignMember($name, $value),
            'productSelections' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->productSelections = new \CommercetoolsSDK\Collections\Product\SelectionSettingArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Product\SelectionSetting::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
