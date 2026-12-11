<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Category;

final class ChangeParentAction extends \CommercetoolsSDK\DTOs\Category\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'parent',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Category\ResourceIdentifier $parent;
}
