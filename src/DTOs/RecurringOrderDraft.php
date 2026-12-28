<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class RecurringOrderDraft extends DTO
{
    #[Required]
    public CartResourceIdentifier $cart;

    #[Required]
    public int $cartVersion;

    public CustomFieldsDraft $custom;

    public string $expiresAt;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public string $startsAt;

    public StateResourceIdentifier $state;
}
