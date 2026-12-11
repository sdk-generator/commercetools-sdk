<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\AuthenticationMode;

/**
 * Used by:
 * - AuthenticationMode
 * - Customer.AuthenticationMode
 * - CustomerDraft.AuthenticationMode
 */
enum AuthenticationModeEnum: string
{
    case ExternalAuth = 'ExternalAuth';
    case Password = 'Password';
}
