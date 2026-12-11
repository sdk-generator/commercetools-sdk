<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Agent;

final class ProductsNotFoundWarning extends \CommercetoolsSDK\DTOs\WarningObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'message',
        'products',
    ];

    protected const array VALIDATION = [
        'products' => [
            'minItems' => 1,
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Identifiers of the Products that could not be matched to the catalog or are unavailable in the bound Store, as they appeared in the input.
     */
    public \TypedArray\StringArray $products {
        set {
            $this->assigning('products', $value);
            $this->products = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'products' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->products = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
