<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class BusinessUnitAddressCustomFieldAddedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public string $addressId;

    #[Required]
    public string $name;

    #[Required, NullableField]
    public mixed $value;
}
