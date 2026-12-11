<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Indicates whether the update succeeded or failed.
 *
 * Used by:
 * - VariantBulkUpdateResult.Status
 */
enum StatusEnum: string
{
    case Fail = 'Fail';
    case Success = 'Success';
}
