<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\RuleApproverDraft;
use \TypedArray\TypedCollection;

final class ApproverDisjunctionDraftOr extends TypedCollection
{
    protected RuleApproverDraft $type;
}
