<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\LineItemImportDraft;
use \TypedArray\TypedCollection;

final class OrderImportDraftLineItems extends TypedCollection
{
    protected LineItemImportDraft $type;
}
