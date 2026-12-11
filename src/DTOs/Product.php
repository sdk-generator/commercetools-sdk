<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class Product extends \CommercetoolsSDK\DTOs\Base\Resource
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'masterData',
        'productType',
        'version',
    ];

    public \CommercetoolsSDK\DTOs\CreatedBy $createdBy;
    /**
     * User-defined unique identifier of the Product.
     *
     * This is different from the `key` of a [ProductVariant](ctp:api:type:ProductVariant).
     */
    public string $key;
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
    public \CommercetoolsSDK\DTOs\Product\CatalogData $masterData;
    /**
     * Type of Price to be used when looking up a price for the Product.
     */
    public \CommercetoolsSDK\Enums\PriceMode\ProductEnum $priceMode;
    public \CommercetoolsSDK\DTOs\Product\TypeReference $productType;
    public \CommercetoolsSDK\DTOs\Review\RatingStatistics $reviewRatingStatistics;
    public \CommercetoolsSDK\DTOs\State\Reference $state;
    public \CommercetoolsSDK\DTOs\TaxCategory\Reference $taxCategory;
    /**
     * Warnings about processing of a request.
     * Appears in response to requests with response status code `202 Accepted`.
     */
    public \CommercetoolsSDK\Collections\WarningObjectArray $warnings;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'masterData' => $value instanceof \stdClass ? $this->masterData = new \CommercetoolsSDK\DTOs\Product\CatalogData($value) : parent::assignMember($name, $value),
            'priceMode' => is_string($value) ? $this->priceMode = \CommercetoolsSDK\Enums\PriceMode\ProductEnum::from($value) : parent::assignMember($name, $value),
            'reviewRatingStatistics' => $value instanceof \stdClass ? $this->reviewRatingStatistics = new \CommercetoolsSDK\DTOs\Review\RatingStatistics($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
