<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

final class QuoteChangeMyQuoteStateAction extends \CommercetoolsSDK\DTOs\My\QuoteUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'quoteState',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\Enums\QuoteStateEnum $quoteState;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'quoteState' => is_string($value) ? $this->quoteState = \CommercetoolsSDK\Enums\QuoteStateEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
