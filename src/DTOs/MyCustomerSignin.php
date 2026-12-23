<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\MyCustomerSigninActiveCartSignInMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MyCustomerSignin extends DTO
{
    public MyCustomerSigninActiveCartSignInMode $activeCartSignInMode;

    #[Required]
    public string $email;

    #[Required]
    public string $password;

    public bool $updateProductData;
}
