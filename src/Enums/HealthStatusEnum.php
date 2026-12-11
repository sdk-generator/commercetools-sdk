<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * The health status of the Subscription that indicates whether notifications are being delivered.
 *
 * Used by:
 * - SubscriptionHealthStatus
 */
enum HealthStatusEnum: string
{
    case ConfigurationError = 'ConfigurationError';
    case ConfigurationErrorDeliveryStopped = 'ConfigurationErrorDeliveryStopped';
    case Healthy = 'Healthy';
    case ManuallySuspended = 'ManuallySuspended';
    case TemporaryError = 'TemporaryError';
}
