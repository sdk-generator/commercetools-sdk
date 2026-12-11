<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Approval;

final class RuleStatusSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'oldStatus',
        'status',
        'type',
    ];

    public \CommercetoolsSDK\Enums\RuleStatusEnum $oldStatus;
    public \CommercetoolsSDK\Enums\RuleStatusEnum $status;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'oldStatus' => is_string($value) ? $this->oldStatus = \CommercetoolsSDK\Enums\RuleStatusEnum::from($value) : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = \CommercetoolsSDK\Enums\RuleStatusEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
