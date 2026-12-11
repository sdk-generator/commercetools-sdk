<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Extension;

final class SetExpansionPathsAction extends \CommercetoolsSDK\DTOs\Extension\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'expansionPaths',
    ];

    protected const array VALIDATION = [
        'expansionPaths' => [
            'maxItems' => 3,
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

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

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'expansionPaths' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->expansionPaths = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
