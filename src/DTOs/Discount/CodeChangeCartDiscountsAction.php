<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Discount;

final class CodeChangeCartDiscountsAction extends \CommercetoolsSDK\DTOs\Discount\CodeUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'cartDiscounts',
    ];

    protected const array VALIDATION = [
        'cartDiscounts' => [
            'minItems' => 1,
            'maxItems' => 10,
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * New value to set.
     */
    public \CommercetoolsSDK\Collections\Cart\DiscountResourceIdentifierArray $cartDiscounts {
        set {
            $this->assigning('cartDiscounts', $value);
            $this->cartDiscounts = $value;
        }
    }
}
