<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class SearchNotExpression extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'not',
    ];

    public \CommercetoolsSDK\Collections\AndArray $not;
}
