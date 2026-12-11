<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\SelectionMode;

/**
 * Defines which matching items are to be discounted.
 *
 * Used by:
 * - SelectionMode
 */
enum SelectionModeEnum: string
{
    case Cheapest = 'Cheapest';
    case MostExpensive = 'MostExpensive';
}
