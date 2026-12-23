<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum AgentResponsesOutputType: string
{
    case Cart = 'Cart';
    case QuoteRequest = 'QuoteRequest';
    case ShoppingList = 'ShoppingList';
}
