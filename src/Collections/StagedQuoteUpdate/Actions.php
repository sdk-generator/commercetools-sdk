<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\StagedQuoteUpdate;

use \CommercetoolsSDK\DTOs\{
    StagedQuoteChangeStagedQuoteStateAction, StagedQuoteSetCustomFieldAction, StagedQuoteSetCustomTypeAction,
    StagedQuoteSetSellerCommentAction, StagedQuoteSetValidToAction, StagedQuoteTransitionStateAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['changeStagedQuoteState' => StagedQuoteChangeStagedQuoteStateAction::class, 'setCustomField' => StagedQuoteSetCustomFieldAction::class, 'setCustomType' => StagedQuoteSetCustomTypeAction::class, 'setSellerComment' => StagedQuoteSetSellerCommentAction::class, 'setValidTo' => StagedQuoteSetValidToAction::class, 'transitionState' => StagedQuoteTransitionStateAction::class])]
    protected StagedQuoteChangeStagedQuoteStateAction|StagedQuoteSetCustomFieldAction|StagedQuoteSetCustomTypeAction|StagedQuoteSetSellerCommentAction|StagedQuoteSetValidToAction|StagedQuoteTransitionStateAction $type;
}
