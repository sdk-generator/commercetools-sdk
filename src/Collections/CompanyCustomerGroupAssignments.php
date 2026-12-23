<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\CustomerGroupAssignment;
use \TypedArray\TypedCollection;

final class CompanyCustomerGroupAssignments extends TypedCollection
{
    protected CustomerGroupAssignment $type;
}
