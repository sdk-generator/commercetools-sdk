<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\AttributeDefinitionDraft;
use \TypedArray\TypedCollection;

final class ProductTypeDraftAttributes extends TypedCollection
{
    protected AttributeDefinitionDraft $type;
}
