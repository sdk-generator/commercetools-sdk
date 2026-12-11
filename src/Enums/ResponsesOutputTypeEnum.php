<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Entity that Intake creates from a [/responses](/api/projects/intake#create-a-cart-quote-request-or-shopping-list) request. Never inferred from the input.
 *
 * Used by:
 * - AgentResponsesOutputType
 */
enum ResponsesOutputTypeEnum: string
{
    case Cart = 'Cart';
    case QuoteRequest = 'QuoteRequest';
    case ShoppingList = 'ShoppingList';
}
