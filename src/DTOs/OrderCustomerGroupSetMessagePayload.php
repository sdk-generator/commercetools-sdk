<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderCustomerGroupSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public CustomerGroupReference $customerGroup;

    public CustomerGroupReference $oldCustomerGroup;
}
