<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderCustomerSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public CustomerReference $customer;

    public CustomerGroupReference $customerGroup;

    public CustomerReference $oldCustomer;

    public CustomerGroupReference $oldCustomerGroup;
}
