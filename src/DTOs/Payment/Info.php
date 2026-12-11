<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class Info extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'payments',
    ];

    /**
     * [References](ctp:api:type:Reference) to the Payments associated with the Order.
     */
    public \CommercetoolsSDK\Collections\Payment\ReferenceArray $payments;
}
