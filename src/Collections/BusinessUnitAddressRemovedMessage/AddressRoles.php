<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\BusinessUnitAddressRemovedMessage;

use \CommercetoolsSDK\Enums\AddressRole;
use \TypedArray\TypedCollection;

final class AddressRoles extends TypedCollection
{
    protected AddressRole $type;
}
