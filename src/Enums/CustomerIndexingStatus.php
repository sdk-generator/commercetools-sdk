<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum CustomerIndexingStatus: string
{
    case Failed = 'Failed';
    case Indexing = 'Indexing';
    case Ready = 'Ready';
    case Scheduled = 'Scheduled';
}
