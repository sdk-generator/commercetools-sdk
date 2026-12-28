<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\ReviewUpdate;

use \CommercetoolsSDK\DTOs\{
    ReviewSetAuthorNameAction, ReviewSetCustomFieldAction, ReviewSetCustomTypeAction, ReviewSetCustomerAction,
    ReviewSetKeyAction, ReviewSetLocaleAction, ReviewSetRatingAction, ReviewSetTargetAction, ReviewSetTextAction,
    ReviewSetTitleAction, ReviewTransitionStateAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['setAuthorName' => ReviewSetAuthorNameAction::class, 'setCustomField' => ReviewSetCustomFieldAction::class, 'setCustomType' => ReviewSetCustomTypeAction::class, 'setCustomer' => ReviewSetCustomerAction::class, 'setKey' => ReviewSetKeyAction::class, 'setLocale' => ReviewSetLocaleAction::class, 'setRating' => ReviewSetRatingAction::class, 'setTarget' => ReviewSetTargetAction::class, 'setText' => ReviewSetTextAction::class, 'setTitle' => ReviewSetTitleAction::class, 'transitionState' => ReviewTransitionStateAction::class])]
    protected ReviewSetAuthorNameAction|ReviewSetCustomFieldAction|ReviewSetCustomTypeAction|ReviewSetCustomerAction|ReviewSetKeyAction|ReviewSetLocaleAction|ReviewSetRatingAction|ReviewSetTargetAction|ReviewSetTextAction|ReviewSetTitleAction|ReviewTransitionStateAction $type;
}
