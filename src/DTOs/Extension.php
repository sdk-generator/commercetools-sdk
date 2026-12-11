<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class Extension extends \CommercetoolsSDK\DTOs\Base\Resource
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'destination',
        'id',
        'lastModifiedAt',
        'triggers',
        'version',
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

    public \CommercetoolsSDK\DTOs\Extension\AdditionalContext $additionalContext;
    public \CommercetoolsSDK\DTOs\CreatedBy $createdBy;
    /**
     * References to other Extensions that must complete before this Extension is called. The Extension receives the resource state after all transitive ancestors' update actions have been applied. Maximum 5 entries.
     */
    public \CommercetoolsSDK\Collections\Extension\ReferenceArray $dependencies {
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
     * User-defined unique identifier of the Extension.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
    /**
     * Maximum time (in milliseconds) that the Extension can respond within.
     * If no timeout is provided, the default value is used for all [types of Extensions](ctp:api:type:ExtensionResourceTypeId).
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
            'additionalContext' => $value instanceof \stdClass ? $this->additionalContext = new \CommercetoolsSDK\DTOs\Extension\AdditionalContext($value) : parent::assignMember($name, $value),
            'expansionPaths' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->expansionPaths = $list : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'timeoutInMs' => is_int($value) ? $this->timeoutInMs = $value : parent::assignMember($name, $value),
            'triggers' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->triggers = new \CommercetoolsSDK\Collections\Extension\TriggerArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Extension\Trigger::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
