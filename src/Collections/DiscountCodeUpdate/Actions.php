<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\DiscountCodeUpdate;

use \CommercetoolsSDK\DTOs\{
    DiscountCodeChangeCartDiscountsAction, DiscountCodeChangeGroupsAction, DiscountCodeChangeIsActiveAction,
    DiscountCodeSetCartPredicateAction, DiscountCodeSetCustomFieldAction, DiscountCodeSetCustomTypeAction,
    DiscountCodeSetDescriptionAction, DiscountCodeSetKeyAction, DiscountCodeSetMaxApplicationsAction,
    DiscountCodeSetMaxApplicationsPerCustomerAction, DiscountCodeSetNameAction, DiscountCodeSetValidFromAction,
    DiscountCodeSetValidFromAndUntilAction, DiscountCodeSetValidUntilAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['changeCartDiscounts' => DiscountCodeChangeCartDiscountsAction::class, 'changeGroups' => DiscountCodeChangeGroupsAction::class, 'changeIsActive' => DiscountCodeChangeIsActiveAction::class, 'setCartPredicate' => DiscountCodeSetCartPredicateAction::class, 'setCustomField' => DiscountCodeSetCustomFieldAction::class, 'setCustomType' => DiscountCodeSetCustomTypeAction::class, 'setDescription' => DiscountCodeSetDescriptionAction::class, 'setKey' => DiscountCodeSetKeyAction::class, 'setMaxApplications' => DiscountCodeSetMaxApplicationsAction::class, 'setMaxApplicationsPerCustomer' => DiscountCodeSetMaxApplicationsPerCustomerAction::class, 'setName' => DiscountCodeSetNameAction::class, 'setValidFrom' => DiscountCodeSetValidFromAction::class, 'setValidFromAndUntil' => DiscountCodeSetValidFromAndUntilAction::class, 'setValidUntil' => DiscountCodeSetValidUntilAction::class])]
    protected DiscountCodeChangeCartDiscountsAction|DiscountCodeChangeGroupsAction|DiscountCodeChangeIsActiveAction|DiscountCodeSetCartPredicateAction|DiscountCodeSetCustomFieldAction|DiscountCodeSetCustomTypeAction|DiscountCodeSetDescriptionAction|DiscountCodeSetKeyAction|DiscountCodeSetMaxApplicationsAction|DiscountCodeSetMaxApplicationsPerCustomerAction|DiscountCodeSetNameAction|DiscountCodeSetValidFromAction|DiscountCodeSetValidFromAndUntilAction|DiscountCodeSetValidUntilAction $type;
}
