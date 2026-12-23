<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum MergeCartDraftMergeMode: string
{
    case MergeWithExistingCustomerCart = 'MergeWithExistingCustomerCart';
    case UseAsNewActiveCustomerCart = 'UseAsNewActiveCustomerCart';
}
