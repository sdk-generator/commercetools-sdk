<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class EditSetStagedActionsAction extends \CommercetoolsSDK\DTOs\Order\EditUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'stagedActions',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to replace the `stagedActions` of the Order Edit.
     */
    public \CommercetoolsSDK\Collections\StagedOrder\UpdateActionArray $stagedActions;
}
