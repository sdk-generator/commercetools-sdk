<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum ExtensionResourceTypeId: string
{
    case BusinessUnit = 'business-unit';
    case Cart = 'cart';
    case Customer = 'customer';
    case CustomerGroup = 'customer-group';
    case Order = 'order';
    case Payment = 'payment';
    case PaymentMethod = 'payment-method';
    case Product = 'product';
    case Quote = 'quote';
    case QuoteRequest = 'quote-request';
    case ShoppingList = 'shopping-list';
    case StagedQuote = 'staged-quote';
}
