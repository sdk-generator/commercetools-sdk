<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum AnonymousCartSignInMode: string
{
    case MergeWithExistingCustomerCart = 'MergeWithExistingCustomerCart';
    case UseAsNewActiveCustomerCart = 'UseAsNewActiveCustomerCart';
}
