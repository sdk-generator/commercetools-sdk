<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum StagedQuoteState: string
{
    case Closed = 'Closed';
    case InProgress = 'InProgress';
    case Sent = 'Sent';
}
