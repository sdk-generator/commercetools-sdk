<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class FreezeCartAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    /**
     * Strategy that determines the freezing behavior.
     */
    public \CommercetoolsSDK\Enums\FreezeStrategyEnum $strategy;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'strategy' => is_string($value) ? $this->strategy = \CommercetoolsSDK\Enums\FreezeStrategyEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
