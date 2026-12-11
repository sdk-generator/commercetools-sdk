<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Project;

final class ChangeBusinessUnitStatusOnCreationAction extends \CommercetoolsSDK\DTOs\Project\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'status',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\Enums\RuleStatusEnum $status;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'status' => is_string($value) ? $this->status = \CommercetoolsSDK\Enums\RuleStatusEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
