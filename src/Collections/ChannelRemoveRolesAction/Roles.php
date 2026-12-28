<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\ChannelRemoveRolesAction;

use \CommercetoolsSDK\Enums\ChannelRoleEnum;
use \TypedArray\TypedCollection;

final class Roles extends TypedCollection
{
    protected ChannelRoleEnum $type;
}
