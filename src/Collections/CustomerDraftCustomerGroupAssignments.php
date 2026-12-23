<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\CustomerGroupAssignmentDraft;
use \TypedArray\TypedCollection;

final class CustomerDraftCustomerGroupAssignments extends TypedCollection
{
    protected CustomerGroupAssignmentDraft $type;
}
