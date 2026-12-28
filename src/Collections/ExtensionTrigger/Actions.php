<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\ExtensionTrigger;

use \CommercetoolsSDK\Enums\ExtensionAction;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    protected ExtensionAction $type;
}
