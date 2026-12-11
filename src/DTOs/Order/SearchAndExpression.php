<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class SearchAndExpression extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'and',
    ];

    public \CommercetoolsSDK\Collections\AndArray $and;
}
