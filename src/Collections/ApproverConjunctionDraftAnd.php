<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\ApproverDisjunctionDraft;
use \TypedArray\TypedCollection;

final class ApproverConjunctionDraftAnd extends TypedCollection
{
    protected ApproverDisjunctionDraft $type;
}
