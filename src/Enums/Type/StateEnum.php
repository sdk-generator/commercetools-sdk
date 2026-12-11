<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Type;

/**
 * Resource or object type the State can be assigned to.
 *
 * Used by:
 * - StateTypeEnum
 */
enum StateEnum: string
{
    case LineItemState = 'LineItemState';
    case OrderState = 'OrderState';
    case PaymentState = 'PaymentState';
    case ProductState = 'ProductState';
    case QuoteRequestState = 'QuoteRequestState';
    case QuoteState = 'QuoteState';
    case RecurringOrderState = 'RecurringOrderState';
    case ReviewState = 'ReviewState';
    case StagedQuoteState = 'StagedQuoteState';
}
