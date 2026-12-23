<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum CartDiscountValueFixedDraftApplicationMode: string
{
    case EvenDistribution = 'EvenDistribution';
    case IndividualApplication = 'IndividualApplication';
    case ProportionateDistribution = 'ProportionateDistribution';
}
