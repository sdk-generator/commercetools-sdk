<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class StagedQuoteStateChangedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'oldStagedQuoteState',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'stagedQuoteState',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\Enums\StagedQuoteStateEnum $oldStagedQuoteState;
    public \CommercetoolsSDK\Enums\StagedQuoteStateEnum $stagedQuoteState;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'oldStagedQuoteState' => is_string($value) ? $this->oldStagedQuoteState = \CommercetoolsSDK\Enums\StagedQuoteStateEnum::from($value) : parent::assignMember($name, $value),
            'stagedQuoteState' => is_string($value) ? $this->stagedQuoteState = \CommercetoolsSDK\Enums\StagedQuoteStateEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
