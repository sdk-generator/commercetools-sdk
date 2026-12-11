<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Quote;

final class RequestChangeQuoteRequestStateAction extends \CommercetoolsSDK\DTOs\Quote\RequestUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'quoteRequestState',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\Enums\RequestStateEnum $quoteRequestState;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'quoteRequestState' => is_string($value) ? $this->quoteRequestState = \CommercetoolsSDK\Enums\RequestStateEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
