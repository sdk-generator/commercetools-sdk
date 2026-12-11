<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\ReferenceTypeId;

/**
 * Type of resource the value should reference. Supported resource type identifiers are:
 *
 * Used by:
 * - ReferenceTypeId
 */
enum ReferenceTypeIdEnum: string
{
    case ApprovalFlow = 'approval-flow';
    case ApprovalRule = 'approval-rule';
    case AssociateRole = 'associate-role';
    case AttributeGroup = 'attribute-group';
    case BusinessUnit = 'business-unit';
    case Cart = 'cart';
    case CartDiscount = 'cart-discount';
    case Category = 'category';
    case Channel = 'channel';
    case Customer = 'customer';
    case CustomerEmailToken = 'customer-email-token';
    case CustomerGroup = 'customer-group';
    case CustomerPasswordToken = 'customer-password-token';
    case DirectDiscount = 'direct-discount';
    case DiscountCode = 'discount-code';
    case DiscountGroup = 'discount-group';
    case Extension = 'extension';
    case InventoryEntry = 'inventory-entry';
    case KeyValueDocument = 'key-value-document';
    case McpServer = 'mcp-server';
    case Order = 'order';
    case OrderEdit = 'order-edit';
    case Payment = 'payment';
    case PaymentMethod = 'payment-method';
    case Product = 'product';
    case ProductDiscount = 'product-discount';
    case ProductPrice = 'product-price';
    case ProductSelection = 'product-selection';
    case ProductTailoring = 'product-tailoring';
    case ProductType = 'product-type';
    case Quote = 'quote';
    case QuoteRequest = 'quote-request';
    case RecurrencePolicy = 'recurrence-policy';
    case RecurringOrder = 'recurring-order';
    case Reservation = 'reservation';
    case Review = 'review';
    case ShippingMethod = 'shipping-method';
    case ShoppingList = 'shopping-list';
    case StagedQuote = 'staged-quote';
    case StandalonePrice = 'standalone-price';
    case State = 'state';
    case Store = 'store';
    case Subscription = 'subscription';
    case TaxCategory = 'tax-category';
    case Type = 'type';
    case Variant = 'variant';
    case Zone = 'zone';
}
