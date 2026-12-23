<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum MergeMode: string
{
    case MergeWithExistingCustomerCart = 'MergeWithExistingCustomerCart';
    case UseAsNewActiveCustomerCart = 'UseAsNewActiveCustomerCart';
}
