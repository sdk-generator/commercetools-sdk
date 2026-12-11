<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class PublishAction extends \CommercetoolsSDK\DTOs\Product\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public \CommercetoolsSDK\Enums\PublishScopeEnum $scope;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'scope' => is_string($value) ? $this->scope = \CommercetoolsSDK\Enums\PublishScopeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
