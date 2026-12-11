<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class RecurringOrder extends \CommercetoolsSDK\DTOs\Base\Resource
{
    public const array REQUIRED_FIELDS = [
        'cart',
        'createdAt',
        'id',
        'lastModifiedAt',
        'originOrder',
        'recurringOrderState',
        'schedule',
        'startsAt',
        'version',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    public \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference $businessUnit;
    public \CommercetoolsSDK\DTOs\Cart\Reference $cart;
    public \CommercetoolsSDK\DTOs\CreatedBy $createdBy;
    public \CommercetoolsSDK\DTOs\Custom\Fields $custom;
    public \CommercetoolsSDK\DTOs\Customer\Reference $customer;
    /**
     * Email address of the Customer that the RecurringOrder belongs to.
     */
    public string $customerEmail;
    /**
     * Date and time (UTC) when the RecurringOrder expires.
     * Format: date-time
     */
    public string $expiresAt;
    /**
     * User-defined unique identifier of the RecurringOrder.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
    /**
     * Date and time (UTC) when the last Order was created from this RecurringOrder.
     * Format: date-time
     */
    public string $lastOrderAt;
    /**
     * Date and time (UTC) when the next Order will be created from this RecurringOrder.
     * Format: date-time
     */
    public string $nextOrderAt;
    public \CommercetoolsSDK\DTOs\Order\Reference $originOrder;
    public \CommercetoolsSDK\Enums\State\RecurringOrderEnum $recurringOrderState;
    /**
     * Date and time (UTC) when the RecurringOrder resumes creating Orders after being unpaused.
     * Format: date-time
     */
    public string $resumesAt;
    public \CommercetoolsSDK\DTOs\RecurrencePolicy\Schedule $schedule;
    public \CommercetoolsSDK\DTOs\SkipConfiguration $skipConfiguration;
    /**
     * Date and time (UTC) when the RecurringOrder starts creating new Orders.
     * Format: date-time
     */
    public string $startsAt;
    public \CommercetoolsSDK\DTOs\State\Reference $state;
    public \CommercetoolsSDK\DTOs\Store\KeyReference $store;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'businessUnit' => $value instanceof \stdClass ? $this->businessUnit = new \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference($value) : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'customerEmail' => is_string($value) ? $this->customerEmail = $value : parent::assignMember($name, $value),
            'expiresAt' => is_string($value) ? $this->expiresAt = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'lastOrderAt' => is_string($value) ? $this->lastOrderAt = $value : parent::assignMember($name, $value),
            'nextOrderAt' => is_string($value) ? $this->nextOrderAt = $value : parent::assignMember($name, $value),
            'recurringOrderState' => is_string($value) ? $this->recurringOrderState = \CommercetoolsSDK\Enums\State\RecurringOrderEnum::from($value) : parent::assignMember($name, $value),
            'resumesAt' => is_string($value) ? $this->resumesAt = $value : parent::assignMember($name, $value),
            'startsAt' => is_string($value) ? $this->startsAt = $value : parent::assignMember($name, $value),
            'store' => $value instanceof \stdClass ? $this->store = new \CommercetoolsSDK\DTOs\Store\KeyReference($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
