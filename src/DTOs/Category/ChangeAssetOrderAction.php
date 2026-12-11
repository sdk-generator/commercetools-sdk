<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Category;

final class ChangeAssetOrderAction extends \CommercetoolsSDK\DTOs\Category\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'assetOrder',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * New value to set. Must contain all Asset `id`s.
     */
    public \TypedArray\StringArray $assetOrder;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'assetOrder' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->assetOrder = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
