<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\Enums\ChannelRoleEnum;
use \TypedArray\TypedCollection;

final class ChannelAddRolesActionRoles extends TypedCollection
{
    protected ChannelRoleEnum $type;
}
