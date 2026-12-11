<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StandalonePrice;

final class TiersSetMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'previousTiers',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'tiers',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * The previous content of the field `tiers` of the affected [StandalonePrice](ctp:api:type:StandalonePrice).
     */
    public \CommercetoolsSDK\Collections\Price\TierArray $previousTiers;
    /**
     * The updated content of the field `tiers` of the affected [StandalonePrice](ctp:api:type:StandalonePrice).
     */
    public \CommercetoolsSDK\Collections\Price\TierArray $tiers;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'previousTiers' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->previousTiers = new \CommercetoolsSDK\Collections\Price\TierArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Price\Tier::class)) : parent::assignMember($name, $value),
            'tiers' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->tiers = new \CommercetoolsSDK\Collections\Price\TierArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Price\Tier::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
