<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\ExtensionResourceIdentifier;
use \TypedArray\TypedCollection;

final class ExtensionDraftDependencies extends TypedCollection
{
    protected ExtensionResourceIdentifier $type;
}
