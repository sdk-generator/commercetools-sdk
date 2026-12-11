<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\SelectionMode;

/**
 * Product Selections can have the following modes:
 *
 * Used by:
 * - ProductSelection.Mode
 * - ProductSelectionDraft.Mode
 * - ProductSelectionMode
 */
enum ProductEnum: string
{
    case Individual = 'Individual';
    case IndividualExclusion = 'IndividualExclusion';
}
