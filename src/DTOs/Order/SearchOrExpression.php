<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class SearchOrExpression extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'or',
    ];

    public \CommercetoolsSDK\Collections\AndArray $or;
}
