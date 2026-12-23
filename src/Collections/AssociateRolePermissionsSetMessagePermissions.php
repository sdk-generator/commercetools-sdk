<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\Enums\Permission;
use \TypedArray\TypedCollection;

final class AssociateRolePermissionsSetMessagePermissions extends TypedCollection
{
    protected Permission $type;
}
