<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\ReferenceTypeId;

/**
 * Name of the resource type that the value should reference. Supported resource type identifiers:
 *
 * Used by:
 * - AttributeReferenceTypeId
 */
enum AttributeEnum: string
{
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
