<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\RecurringOrder;

final class FailedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'cartId',
        'createdAt',
        'failedAt',
        'failureReason',
        'id',
        'lastModifiedAt',
        'orderScheduledAt',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * ID of the [Cart](ctp:api:type:Cart) used in the failed Order creation attempt.
     */
    public string $cartId;
    /**
     * Errors due to which the Order creation failed.
     */
    public \CommercetoolsSDK\Collections\RecurringOrder\FailureErrorArray $errors;
    /**
     * Date and time (UTC) when the Order creation attempt failed.
     * Format: date-time
     */
    public string $failedAt;
    /**
     * Description of why the Order creation failed, such as insufficient stock.
     */
    public string $failureReason;
    /**
     * Date and time (UTC) the Order was scheduled to be created.
     * Format: date-time
     */
    public string $orderScheduledAt;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'cartId' => is_string($value) ? $this->cartId = $value : parent::assignMember($name, $value),
            'failedAt' => is_string($value) ? $this->failedAt = $value : parent::assignMember($name, $value),
            'failureReason' => is_string($value) ? $this->failureReason = $value : parent::assignMember($name, $value),
            'orderScheduledAt' => is_string($value) ? $this->orderScheduledAt = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
