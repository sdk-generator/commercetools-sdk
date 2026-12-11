<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Used by:
 * - AttributionSource
 */
enum AttributionSourceEnum: string
{
    case Export = 'Export';
    case Import = 'Import';
    case IntakeAgent = 'IntakeAgent';
    case ManagedCommerceMCP = 'ManagedCommerceMCP';
    case ProductEnrichmentAgent = 'ProductEnrichmentAgent';
    case PromotionsAgent = 'PromotionsAgent';
}
