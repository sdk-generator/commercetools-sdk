<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\SubscriptionResourceTypeId;

/**
 * Resource types supported by [EventSubscriptions](ctp:api:type:EventSubscription).
 *
 * Used by:
 * - CheckoutOrderCreationFailedEvent.ResourceType
 * - CheckoutPaymentAuthorizationCancelledEvent.ResourceType
 * - CheckoutPaymentAuthorizationFailedEvent.ResourceType
 * - CheckoutPaymentAuthorizedEvent.ResourceType
 * - CheckoutPaymentCancelAuthorizationFailedEvent.ResourceType
 * - CheckoutPaymentChargeFailedEvent.ResourceType
 * - CheckoutPaymentChargedEvent.ResourceType
 * - CheckoutPaymentRefundFailedEvent.ResourceType
 * - CheckoutPaymentRefundedEvent.ResourceType
 * - EventSubscriptionResourceTypeId
 * - ImportContainerCreatedEvent.ResourceType
 * - ImportContainerDeletedEvent.ResourceType
 * - and 4 more
 */
enum EventEnum: string
{
    case Checkout = 'checkout';
    case ImportApi = 'import-api';
}
