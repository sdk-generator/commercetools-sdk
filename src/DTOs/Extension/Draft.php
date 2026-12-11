<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Extension;

final class Draft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'destination',
        'triggers',
    ];

    protected const array VALIDATION = [
        'dependencies' => [
            'maxItems' => 5,
        ],
        'expansionPaths' => [
            'maxItems' => 3,
        ],
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
        'timeoutInMs' => [
            'maximum' => 10000,
        ],
    ];

    public \CommercetoolsSDK\DTOs\Extension\AdditionalContextDraft $additionalContext;
    /**
     * Extensions that must complete before this Extension is called, identified by `id` or `key`. Maximum 5 entries. If omitted, the Extension has no dependencies and may run concurrently with other independent Extensions.
     */
    public \CommercetoolsSDK\Collections\Extension\ResourceIdentifierArray $dependencies {
        set {
            $this->assigning('dependencies', $value);
            $this->dependencies = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\Extension\Destination $destination;
    /**
     * [Expansion paths](/api/general-concepts#expansion-paths) used for reference expansion of the payload.
     *
     * Be aware of the [limits](/api/limits#api-extensions) of this feature and its [performance impact](/api/performance-tips#api-extensions).
     */
    public \TypedArray\StringArray $expansionPaths {
        set {
            $this->assigning('expansionPaths', $value);
            $this->expansionPaths = $value;
        }
    }
    /**
     * User-defined unique identifier for the Extension.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    /**
     * Maximum time (in milliseconds) the Extension can respond within.
     * If no timeout is provided, the default value is used for all [types of Extensions](ctp:api:type:ExtensionResourceTypeId).
     * We recommend keeping the timeout as low as possible to avoid performance issues.
     *
     * The limit of 10000 ms (10 seconds) can be increased per Project after we review the performance impact.
     * Please contact the [commercetools support team](https://support.commercetools.com) and provide the Region, Project key, and use case.
     */
    public int $timeoutInMs {
        set {
            $this->assigning('timeoutInMs', $value);
            $this->timeoutInMs = $value;
        }
    }
    /**
     * Describes what triggers the Extension.
     */
    public \CommercetoolsSDK\Collections\Extension\TriggerArray $triggers;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'additionalContext' => $value instanceof \stdClass ? $this->additionalContext = new \CommercetoolsSDK\DTOs\Extension\AdditionalContextDraft($value) : parent::assignMember($name, $value),
            'expansionPaths' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->expansionPaths = $list : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'timeoutInMs' => is_int($value) ? $this->timeoutInMs = $value : parent::assignMember($name, $value),
            'triggers' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->triggers = new \CommercetoolsSDK\Collections\Extension\TriggerArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Extension\Trigger::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
