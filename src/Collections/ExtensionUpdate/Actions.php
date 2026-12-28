<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\ExtensionUpdate;

use \CommercetoolsSDK\DTOs\{
    ExtensionChangeDestinationAction, ExtensionChangeTriggersAction, ExtensionSetAdditionalContextAction,
    ExtensionSetDependenciesAction, ExtensionSetExpansionPathsAction, ExtensionSetKeyAction,
    ExtensionSetTimeoutInMsAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['changeDestination' => ExtensionChangeDestinationAction::class, 'changeTriggers' => ExtensionChangeTriggersAction::class, 'setAdditionalContext' => ExtensionSetAdditionalContextAction::class, 'setDependencies' => ExtensionSetDependenciesAction::class, 'setExpansionPaths' => ExtensionSetExpansionPathsAction::class, 'setKey' => ExtensionSetKeyAction::class, 'setTimeoutInMs' => ExtensionSetTimeoutInMsAction::class])]
    protected ExtensionChangeDestinationAction|ExtensionChangeTriggersAction|ExtensionSetAdditionalContextAction|ExtensionSetDependenciesAction|ExtensionSetExpansionPathsAction|ExtensionSetKeyAction|ExtensionSetTimeoutInMsAction $type;
}
