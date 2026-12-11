<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\State;

final class Draft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'key',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\LocalizedString $description;
    /**
     * Set to `false` if the State is not the first step in a workflow.
     */
    public bool $initial;
    /**
     * User-defined unique identifier for the State.
     *
     * If set to an empty value, an [InvalidOperation](ctp:api:type:InvalidOperationError) error is returned.
     *
     * If the value is used by another State in the Project, a [DuplicateField](ctp:api:type:DuplicateFieldError) error is returned.
     */
    public string $key;
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    /**
     * If suitable, assign predefined roles the State can fulfill in case the State's `type` is `LineItemState` or `ReviewState`.
     */
    public \CommercetoolsSDK\Collections\Role\StateEnumArray $roles;
    /**
     * Define the list of States of the same `type` to which the current State can be transitioned to.
     *
     * - If, for example, the current State is the _Initial_ State of [StateType](ctp:api:type:StateTypeEnum) `OrderState` and you want to allow the transition _Initial_ -> _Shipped_, then add the [StateResourceIdentifier](ctp:api:type:StateResourceIdentifier) to the _Shipped_ `OrderState` to this list.
     * - Set to empty list for not allowing any transition from the current State and defining it as final State for a workflow.
     * - Do not set this field at all to turn off validation and allowing transitions to any other State of the same `type` as the current State.
     */
    public \CommercetoolsSDK\Collections\State\ResourceIdentifierArray $transitions;
    public \CommercetoolsSDK\Enums\Type\StateEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'initial' => is_bool($value) ? $this->initial = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \CommercetoolsSDK\Enums\Type\StateEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
