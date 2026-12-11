<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Type;

/**
 * Used by:
 * - SuggestTokenizer.Type
 */
enum SuggestTokenizerEnum: string
{
    case Custom = 'custom';
    case Whitespace = 'whitespace';
}
