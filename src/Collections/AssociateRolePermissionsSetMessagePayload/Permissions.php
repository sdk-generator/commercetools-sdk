<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\AssociateRolePermissionsSetMessagePayload;

use \CommercetoolsSDK\Enums\Permission;
use \TypedArray\TypedCollection;

final class Permissions extends TypedCollection
{
    protected Permission $type;
}
