<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Defines which resource type a [CustomFieldReferenceType](ctp:api:type:CustomFieldReferenceType) can reference.
 *
 * Used by:
 * - CustomFieldReferenceValue
 */
enum FieldReferenceValueEnum: string
{
    case ApprovalFlow = 'approval-flow';
    case ApprovalRule = 'approval-rule';
    case AssociateRole = 'associate-role';
    case BusinessUnit = 'business-unit';
    case Cart = 'cart';
    case CartDiscount = 'cart-discount';
    case Category = 'category';
    case Channel = 'channel';
    case Customer = 'customer';
    case CustomerGroup = 'customer-group';
    case KeyValueDocument = 'key-value-document';
    case Order = 'order';
    case Product = 'product';
    case ProductType = 'product-type';
    case Review = 'review';
    case ShippingMethod = 'shipping-method';
    case State = 'state';
    case Variant = 'variant';
    case Zone = 'zone';
}
