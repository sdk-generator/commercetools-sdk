<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\AssociateDraft;

use \CommercetoolsSDK\Enums\AssociateRoleDeprecated;
use \TypedArray\TypedCollection;

final class Roles extends TypedCollection
{
    protected AssociateRoleDeprecated $type;
}
