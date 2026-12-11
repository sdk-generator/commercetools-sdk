<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Event;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Event\Subscription> */
final class SubscriptionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Event\Subscription::class;
}
