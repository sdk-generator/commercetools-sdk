<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\ReturnItemDraft;
use \TypedArray\TypedCollection;

final class ReturnInfoDraftItems extends TypedCollection
{
    protected ReturnItemDraft $type;
}
