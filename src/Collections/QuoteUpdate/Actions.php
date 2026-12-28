<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\QuoteUpdate;

use \CommercetoolsSDK\DTOs\{
    QuoteChangeCustomerAction, QuoteChangeQuoteStateAction, QuoteRequestQuoteRenegotiationAction,
    QuoteSetCustomFieldAction, QuoteSetCustomTypeAction, QuoteTransitionStateAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['changeCustomer' => QuoteChangeCustomerAction::class, 'changeQuoteState' => QuoteChangeQuoteStateAction::class, 'requestQuoteRenegotiation' => QuoteRequestQuoteRenegotiationAction::class, 'setCustomField' => QuoteSetCustomFieldAction::class, 'setCustomType' => QuoteSetCustomTypeAction::class, 'transitionState' => QuoteTransitionStateAction::class])]
    protected QuoteChangeCustomerAction|QuoteChangeQuoteStateAction|QuoteRequestQuoteRenegotiationAction|QuoteSetCustomFieldAction|QuoteSetCustomTypeAction|QuoteTransitionStateAction $type;
}
