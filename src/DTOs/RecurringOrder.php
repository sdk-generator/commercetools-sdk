<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\RecurringOrderState;
use \SDKRuntime\Attributes\{Discriminator, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class RecurringOrder extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $id;

    #[Required]
    public string $lastModifiedAt;

    #[Required]
    public int $version;

    public BusinessUnitKeyReference $businessUnit;

    #[Required]
    public CartReference $cart;

    public CreatedBy $createdBy;

    public CustomFields $custom;

    public CustomerReference $customer;

    public string $customerEmail;

    public string $expiresAt;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public LastModifiedBy $lastModifiedBy;

    public string $lastOrderAt;

    public string $nextOrderAt;

    #[Required]
    public OrderReference $originOrder;

    #[Required]
    public RecurringOrderState $recurringOrderState;

    public string $resumesAt;

    #[Discriminator('type', ['dayOfMonth' => DayOfMonthSchedule::class, 'standard' => StandardSchedule::class]), Required]
    public DayOfMonthSchedule|StandardSchedule $schedule;

    #[Discriminator('type', ['Counter' => Counter::class])]
    public Counter $skipConfiguration;

    #[Required]
    public string $startsAt;

    public StateReference $state;

    public StoreKeyReference $store;
}
