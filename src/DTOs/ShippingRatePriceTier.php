<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

class ShippingRatePriceTier extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'type';
    public const array DISCRIMINATOR_MAPPING = [
        'CartClassification' => 'CommercetoolsSDK\\DTOs\\Cart\\ClassificationTier',
        'CartClassificationTier' => 'CommercetoolsSDK\\DTOs\\Cart\\ClassificationTier',
        'CartScore' => 'CommercetoolsSDK\\DTOs\\Cart\\ScoreTier',
        'CartScoreTier' => 'CommercetoolsSDK\\DTOs\\Cart\\ScoreTier',
        'CartValue' => 'CommercetoolsSDK\\DTOs\\Cart\\ValueTier',
        'CartValueTier' => 'CommercetoolsSDK\\DTOs\\Cart\\ValueTier',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\Enums\ShippingRateTierTypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = \CommercetoolsSDK\Enums\ShippingRateTierTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
