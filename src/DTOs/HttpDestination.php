<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class HttpDestination extends DTO
{
    #[Required]
    public string $type;

    #[Discriminator('type', ['AuthorizationHeader' => AuthorizationHeaderAuthentication::class, 'AzureFunctions' => AzureFunctionsAuthentication::class])]
    public AuthorizationHeaderAuthentication|AzureFunctionsAuthentication $authentication;

    #[Required]
    public string $url;
}
