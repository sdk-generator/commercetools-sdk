<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Used by:
 * - BaseEvent.NotificationType
 * - CheckoutOrderCreationFailedEvent.NotificationType
 * - CheckoutPaymentAuthorizationCancelledEvent.NotificationType
 * - CheckoutPaymentAuthorizationFailedEvent.NotificationType
 * - CheckoutPaymentAuthorizedEvent.NotificationType
 * - CheckoutPaymentCancelAuthorizationFailedEvent.NotificationType
 * - CheckoutPaymentChargeFailedEvent.NotificationType
 * - CheckoutPaymentChargedEvent.NotificationType
 * - CheckoutPaymentRefundFailedEvent.NotificationType
 * - CheckoutPaymentRefundedEvent.NotificationType
 * - Event.NotificationType
 * - ImportContainerCreatedEvent.NotificationType
 * - and 5 more
 */
enum NotificationTypeEnum: string
{
    case Event = 'Event';
}
