<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\State;

final class SetTransitionsAction extends \CommercetoolsSDK\DTOs\State\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set.
     * If omitted, any existing value is removed.
     *
     * Possible transformations of the current State to other States of the same `type` (for example, _Initial_ -> _Shipped_).
     * When performing a `transitionState` update action and `transitions` is set, the currently referenced State must have a transition to the new State.
     *
     * If `transitions` is an empty list, it means the current State is a final State and no further transitions are allowed.
     * If `transitions` is not set, the validation is turned off.
     *
     * When performing a `transitionState` update action, any other State of the same `type` can be transitioned to.
     *
     * If the new value is the same as the current value, an [InvalidOperation](ctp:api:type:InvalidOperationError) error is returned.
     */
    public \CommercetoolsSDK\Collections\State\ResourceIdentifierArray $transitions;
}
