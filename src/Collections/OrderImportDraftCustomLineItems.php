<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\CustomLineItemImportDraft;
use \TypedArray\TypedCollection;

final class OrderImportDraftCustomLineItems extends TypedCollection
{
    protected CustomLineItemImportDraft $type;
}
