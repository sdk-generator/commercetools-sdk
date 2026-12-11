<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * With Types, you can model your own Custom Fields on the following resources and data types.
 *
 * Used by:
 * - ResourceTypeId
 */
enum TypeIdEnum: string
{
    case Address = 'address';
    case ApprovalFlow = 'approval-flow';
    case ApprovalRule = 'approval-rule';
    case Asset = 'asset';
    case AssociateRole = 'associate-role';
    case BusinessUnit = 'business-unit';
    case CartDiscount = 'cart-discount';
    case Category = 'category';
    case Channel = 'channel';
    case CustomLineItem = 'custom-line-item';
    case Customer = 'customer';
    case CustomerGroup = 'customer-group';
    case DiscountCode = 'discount-code';
    case InventoryEntry = 'inventory-entry';
    case LineItem = 'line-item';
    case Order = 'order';
    case OrderDelivery = 'order-delivery';
    case OrderEdit = 'order-edit';
    case OrderParcel = 'order-parcel';
    case OrderReturnItem = 'order-return-item';
    case Payment = 'payment';
    case PaymentInterfaceInteraction = 'payment-interface-interaction';
    case PaymentMethod = 'payment-method';
    case PaymentMethodInfo = 'payment-method-info';
    case ProductPrice = 'product-price';
    case ProductSelection = 'product-selection';
    case ProductTailoring = 'product-tailoring';
    case Quote = 'quote';
    case RecurringOrder = 'recurring-order';
    case Reservation = 'reservation';
    case Review = 'review';
    case Shipping = 'shipping';
    case ShippingMethod = 'shipping-method';
    case ShoppingList = 'shopping-list';
    case ShoppingListTextLineItem = 'shopping-list-text-line-item';
    case StandalonePrice = 'standalone-price';
    case Store = 'store';
    case Transaction = 'transaction';
}
