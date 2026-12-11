<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class StagedQuoteStateChangedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'oldStagedQuoteState',
        'stagedQuoteState',
        'type',
    ];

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
