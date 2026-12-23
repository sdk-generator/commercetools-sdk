<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Enums\AnonymousCartSignInMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MyCustomerSignin extends DTO
{
    public AnonymousCartSignInMode $activeCartSignInMode;

    #[Required]
    public string $email;

    #[Required]
    public string $password;

    public bool $updateProductData;
}
