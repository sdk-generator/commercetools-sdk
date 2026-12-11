<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Approval;

final class FlowCompletedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'order',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'status',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Order\Reference $order;
    public \CommercetoolsSDK\Enums\FlowStatusEnum $status;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'status' => is_string($value) ? $this->status = \CommercetoolsSDK\Enums\FlowStatusEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
