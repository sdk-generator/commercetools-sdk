<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * The Kafka `acks` value.
 *
 * Used by:
 * - ConfluentCloudDestination.Acks
 */
enum AcksEnum: string
{
    case Value0 = '0';
    case Value1 = '1';
    case All = 'all';
}
