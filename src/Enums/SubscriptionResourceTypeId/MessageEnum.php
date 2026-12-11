<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\SubscriptionResourceTypeId;

/**
 * Resource types supported by [MessageSubscriptions](ctp:api:type:MessageSubscription):
 *
 * Used by:
 * - MessageSubscriptionResourceTypeId
 */
enum MessageEnum: string
{
    case ApprovalFlow = 'approval-flow';
    case ApprovalRule = 'approval-rule';
    case AssociateRole = 'associate-role';
    case BusinessUnit = 'business-unit';
    case Category = 'category';
    case Customer = 'customer';
    case CustomerEmailToken = 'customer-email-token';
    case CustomerGroup = 'customer-group';
    case CustomerPasswordToken = 'customer-password-token';
    case InventoryEntry = 'inventory-entry';
    case Order = 'order';
    case Payment = 'payment';
    case Product = 'product';
    case ProductSelection = 'product-selection';
    case ProductTailoring = 'product-tailoring';
    case Quote = 'quote';
    case QuoteRequest = 'quote-request';
    case Review = 'review';
    case ShoppingList = 'shopping-list';
    case StagedQuote = 'staged-quote';
    case StandalonePrice = 'standalone-price';
    case Store = 'store';
    case Variant = 'variant';
}
