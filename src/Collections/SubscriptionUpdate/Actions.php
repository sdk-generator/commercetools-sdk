<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\SubscriptionUpdate;

use \CommercetoolsSDK\DTOs\{
    SubscriptionChangeDestinationAction, SubscriptionSetChangesAction, SubscriptionSetEventsAction,
    SubscriptionSetKeyAction, SubscriptionSetMessagesAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['changeDestination' => SubscriptionChangeDestinationAction::class, 'setChanges' => SubscriptionSetChangesAction::class, 'setEvents' => SubscriptionSetEventsAction::class, 'setKey' => SubscriptionSetKeyAction::class, 'setMessages' => SubscriptionSetMessagesAction::class])]
    protected SubscriptionChangeDestinationAction|SubscriptionSetChangesAction|SubscriptionSetEventsAction|SubscriptionSetKeyAction|SubscriptionSetMessagesAction $type;
}
