<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StagedOrder;

final class SetOrderTotalTaxAction extends \CommercetoolsSDK\DTOs\StagedOrder\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'externalTotalGross',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set.
     */
    public \CommercetoolsSDK\Collections\TaxPortionDraftArray $externalTaxPortions;
    public \CommercetoolsSDK\DTOs\Money $externalTotalGross;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'externalTaxPortions' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->externalTaxPortions = new \CommercetoolsSDK\Collections\TaxPortionDraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\TaxPortionDraft::class)) : parent::assignMember($name, $value),
            'externalTotalGross' => $value instanceof \stdClass ? $this->externalTotalGross = new \CommercetoolsSDK\DTOs\Money($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
