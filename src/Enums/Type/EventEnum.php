<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Type;

/**
 * Type of events supported by [EventSubscriptions](ctp:api:type:EventSubscription).
 *
 * Used by:
 * - EventType
 */
enum EventEnum: string
{
    case CheckoutOrderCreationFailed = 'CheckoutOrderCreationFailed';
    case CheckoutPaymentAuthorizationCancelled = 'CheckoutPaymentAuthorizationCancelled';
    case CheckoutPaymentAuthorizationFailed = 'CheckoutPaymentAuthorizationFailed';
    case CheckoutPaymentAuthorized = 'CheckoutPaymentAuthorized';
    case CheckoutPaymentCancelAuthorizationFailed = 'CheckoutPaymentCancelAuthorizationFailed';
    case CheckoutPaymentChargeFailed = 'CheckoutPaymentChargeFailed';
    case CheckoutPaymentCharged = 'CheckoutPaymentCharged';
    case CheckoutPaymentRefundFailed = 'CheckoutPaymentRefundFailed';
    case CheckoutPaymentRefunded = 'CheckoutPaymentRefunded';
    case ImportContainerCreated = 'ImportContainerCreated';
    case ImportContainerDeleted = 'ImportContainerDeleted';
    case ImportOperationRejected = 'ImportOperationRejected';
    case ImportUnresolved = 'ImportUnresolved';
    case ImportValidationFailed = 'ImportValidationFailed';
    case ImportWaitForMasterVariant = 'ImportWaitForMasterVariant';
}
