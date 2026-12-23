<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\Enums\ExtensionAction;
use \TypedArray\TypedCollection;

final class ExtensionTriggerActions extends TypedCollection
{
    protected ExtensionAction $type;
}
