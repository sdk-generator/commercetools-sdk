<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{AssociateMissingPermissionErrorPermissions, NullableMixedMap};
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class AssociateMissingPermissionError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;

    #[Required]
    public CustomerResourceIdentifier $associate;

    public CustomerResourceIdentifier $associateOnBehalf;

    #[Required]
    public BusinessUnitResourceIdentifier $businessUnit;

    #[Required]
    public AssociateMissingPermissionErrorPermissions $permissions;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
