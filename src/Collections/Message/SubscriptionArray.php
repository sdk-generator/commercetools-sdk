<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Message;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Message\Subscription> */
final class SubscriptionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Message\Subscription::class;
}
