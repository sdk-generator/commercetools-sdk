<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\CustomerGroupAssignment;
use \TypedArray\TypedCollection;

final class CustomerCustomerGroupAssignments extends TypedCollection
{
    protected CustomerGroupAssignment $type;
}
