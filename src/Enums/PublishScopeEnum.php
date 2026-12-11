<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * The scope controls which part of the product information is published.
 *
 * Used by:
 * - ProductPublishScope
 */
enum PublishScopeEnum: string
{
    case All = 'All';
    case Prices = 'Prices';
}
