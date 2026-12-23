<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\ActiveCartSignInMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MyCustomerSignin extends DTO
{
    public ActiveCartSignInMode $activeCartSignInMode;

    #[Required]
    public string $email;

    #[Required]
    public string $password;

    public bool $updateProductData;
}
