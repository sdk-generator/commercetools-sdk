<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\Enums\Permission;
use \TypedArray\TypedCollection;

final class AssociateRolePermissions extends TypedCollection
{
    protected Permission $type;
}
