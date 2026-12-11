<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Extension;

final class Input extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
        'resource',
    ];

    public \CommercetoolsSDK\Enums\ActionEnum $action;
    public \CommercetoolsSDK\DTOs\Reference $oldResource;
    public \CommercetoolsSDK\DTOs\Reference $resource;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'action' => is_string($value) ? $this->action = \CommercetoolsSDK\Enums\ActionEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
