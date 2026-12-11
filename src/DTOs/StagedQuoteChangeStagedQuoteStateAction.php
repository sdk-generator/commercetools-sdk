<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class StagedQuoteChangeStagedQuoteStateAction extends \CommercetoolsSDK\DTOs\StagedQuoteUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'stagedQuoteState',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\Enums\StagedQuoteStateEnum $stagedQuoteState;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'stagedQuoteState' => is_string($value) ? $this->stagedQuoteState = \CommercetoolsSDK\Enums\StagedQuoteStateEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
