<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\AssociateRoleDraftPermissions;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class AssociateRoleDraft extends DTO
{
    public bool $buyerAssignable;

    public CustomFieldsDraft $custom;

    #[Required, Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public string $name;

    public AssociateRoleDraftPermissions $permissions;
}
