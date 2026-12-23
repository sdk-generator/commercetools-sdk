<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{GraphQLAssociateMissingPermissionErrorPermissions, NullableMixedMap};
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class GraphQLAssociateMissingPermissionError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public CustomerResourceIdentifier $associate;

    public CustomerResourceIdentifier $associateOnBehalf;

    #[Required]
    public BusinessUnitResourceIdentifier $businessUnit;

    #[Required]
    public GraphQLAssociateMissingPermissionErrorPermissions $permissions;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
