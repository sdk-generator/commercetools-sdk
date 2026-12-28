<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomerSignInResult extends DTO
{
    public Cart $cart;

    #[Required]
    public Customer $customer;
}
