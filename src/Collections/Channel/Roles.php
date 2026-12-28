<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Channel;

use \CommercetoolsSDK\Enums\ChannelRoleEnum;
use \TypedArray\TypedCollection;

final class Roles extends TypedCollection
{
    protected ChannelRoleEnum $type;
}
