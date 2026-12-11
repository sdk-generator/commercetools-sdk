<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Quote;

final class RequestStateChangedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'oldQuoteRequestState',
        'quoteRequestState',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\Enums\RequestStateEnum $oldQuoteRequestState;
    public \CommercetoolsSDK\Enums\RequestStateEnum $quoteRequestState;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'oldQuoteRequestState' => is_string($value) ? $this->oldQuoteRequestState = \CommercetoolsSDK\Enums\RequestStateEnum::from($value) : parent::assignMember($name, $value),
            'quoteRequestState' => is_string($value) ? $this->quoteRequestState = \CommercetoolsSDK\Enums\RequestStateEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
