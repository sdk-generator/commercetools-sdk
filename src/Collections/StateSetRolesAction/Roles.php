<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\StateSetRolesAction;

use \CommercetoolsSDK\Enums\StateRoleEnum;
use \TypedArray\TypedCollection;

final class Roles extends TypedCollection
{
    protected StateRoleEnum $type;
}
