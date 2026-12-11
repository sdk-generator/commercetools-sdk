<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class EditDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'resource',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    /**
     * User-defined description regarding the Order Edit.
     */
    public string $comment;
    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    /**
     * Whether to [preview](ctp:api:type:OrderEditPreviewSuccess) the edited Order first without persisting it (dry run).
     * A dry run allows checking for potential [errors](ctp:api:type:OrderEditPreviewFailure) when trying to apply the `stagedActions`.
     *
     * Order [API Extensions](/api/projects/api-extensions), if any, are also called in dry runs.
     */
    public bool $dryRun;
    /**
     * User-defined unique identifier for the Order Edit.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\Order\Reference $resource;
    /**
     * Update actions to apply to the Order referenced in `resource`.
     * Cannot be updated if the [edit has been applied](ctp:api:endpoint:/{projectKey}/orders/edits/{id}/apply:POST).
     */
    public \CommercetoolsSDK\Collections\StagedOrder\UpdateActionArray $stagedActions;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'comment' => is_string($value) ? $this->comment = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'dryRun' => is_bool($value) ? $this->dryRun = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
