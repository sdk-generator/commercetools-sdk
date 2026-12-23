<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class LastModifiedBy extends DTO
{
    public string $anonymousId;

    public CustomerReference $associate;

    public string $clientId;

    public CustomerReference $customer;

    #[Length(max: 128)]
    public string $externalUserId;

    public bool $isPlatformClient;

    public Attribution $attributedTo;
}
