<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Extension;

final class SetDependenciesAction extends \CommercetoolsSDK\DTOs\Extension\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'dependencies',
    ];

    protected const array VALIDATION = [
        'dependencies' => [
            'maxItems' => 5,
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Extensions this Extension depends on, identified by `id` or `key`. Set to an empty array to remove all dependencies. Maximum 5 entries.
     */
    public \CommercetoolsSDK\Collections\Extension\ResourceIdentifierArray $dependencies {
        set {
            $this->assigning('dependencies', $value);
            $this->dependencies = $value;
        }
    }
}
