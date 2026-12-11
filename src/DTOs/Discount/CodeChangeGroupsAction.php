<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Discount;

final class CodeChangeGroupsAction extends \CommercetoolsSDK\DTOs\Discount\CodeUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'groups',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * New value to set. An empty array removes the DiscountCode from all groups.
     */
    public \TypedArray\StringArray $groups;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'groups' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->groups = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
