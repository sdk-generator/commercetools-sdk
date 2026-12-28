<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\InheritedAssociate;
use \TypedArray\TypedCollection;

final class InheritedAssociateArray extends TypedCollection
{
    protected InheritedAssociate $type;
}
