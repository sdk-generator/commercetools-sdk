<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\AnonymousCartSignInMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomerSignin extends DTO
{
    public CartResourceIdentifier $anonymousCart;

    public string $anonymousCartId;

    public AnonymousCartSignInMode $anonymousCartSignInMode;

    public string $anonymousId;

    #[Required]
    public string $email;

    #[Required]
    public string $password;

    public bool $updateProductData;
}
