<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum ProductVariantSelectionTypeEnum: string
{
    case Exclusion = 'exclusion';
    case IncludeAllExcept = 'includeAllExcept';
    case IncludeOnly = 'includeOnly';
    case Inclusion = 'inclusion';
}
