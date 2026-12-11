<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class State extends \CommercetoolsSDK\DTOs\Base\Resource
{
    public const array REQUIRED_FIELDS = [
        'builtIn',
        'createdAt',
        'id',
        'initial',
        'key',
        'lastModifiedAt',
        'type',
        'version',
    ];

    /**
     * `true` for States that are an integral part of the [Project](ctp:api:type:Project). Those States cannot be deleted and their `key` cannot be changed.
     */
    public bool $builtIn;
    public \CommercetoolsSDK\DTOs\CreatedBy $createdBy;
    public \CommercetoolsSDK\DTOs\LocalizedString $description;
    /**
     * `true` for an initial State, the first State in a workflow.
     */
    public bool $initial;
    /**
     * User-defined unique identifier of the State.
     */
    public string $key;
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    /**
     * Roles the State can fulfill for [Reviews](ctp:api:type:Review) and [Line Items](ctp:api:type:LineItem).
     */
    public \CommercetoolsSDK\Collections\Role\StateEnumArray $roles;
    /**
     * - list of States of the same `type` that the current State can be transitioned to. For example, when the current State is the _Initial_ State of [StateType](ctp:api:type:StateTypeEnum) `OrderState` and this list contains the reference to the _Shipped_ `OrderState`, the transition _Initial_ -> _Shipped_ is allowed.
     * - if empty, no transitions are allowed from the current State, defining the current State as final for this workflow.
     * - if not set, the validation is turned off and the current State can be transitioned to any other State of the same `type` as the current State.
     */
    public \CommercetoolsSDK\Collections\State\ReferenceArray $transitions;
    public \CommercetoolsSDK\Enums\Type\StateEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'builtIn' => is_bool($value) ? $this->builtIn = $value : parent::assignMember($name, $value),
            'initial' => is_bool($value) ? $this->initial = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \CommercetoolsSDK\Enums\Type\StateEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
