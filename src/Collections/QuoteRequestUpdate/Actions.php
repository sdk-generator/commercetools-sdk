<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\QuoteRequestUpdate;

use \CommercetoolsSDK\DTOs\{
    QuoteRequestChangeCustomerAction, QuoteRequestChangeQuoteRequestStateAction, QuoteRequestSetCustomFieldAction,
    QuoteRequestSetCustomTypeAction, QuoteRequestTransitionStateAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['changeCustomer' => QuoteRequestChangeCustomerAction::class, 'changeQuoteRequestState' => QuoteRequestChangeQuoteRequestStateAction::class, 'setCustomField' => QuoteRequestSetCustomFieldAction::class, 'setCustomType' => QuoteRequestSetCustomTypeAction::class, 'transitionState' => QuoteRequestTransitionStateAction::class])]
    protected QuoteRequestChangeCustomerAction|QuoteRequestChangeQuoteRequestStateAction|QuoteRequestSetCustomFieldAction|QuoteRequestSetCustomTypeAction|QuoteRequestTransitionStateAction $type;
}
