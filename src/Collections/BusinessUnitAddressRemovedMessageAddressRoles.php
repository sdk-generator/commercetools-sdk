<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\Enums\AddressRole;
use \TypedArray\TypedCollection;

final class BusinessUnitAddressRemovedMessageAddressRoles extends TypedCollection
{
    protected AddressRole $type;
}
