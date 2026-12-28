<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum ReturnPaymentState: string
{
    case Initial = 'Initial';
    case NonRefundable = 'NonRefundable';
    case NotRefunded = 'NotRefunded';
    case Refunded = 'Refunded';
}
