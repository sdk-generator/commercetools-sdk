<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Determines how an anonymous Cart is handled when a Customer signs in. For more information, see [Cart merge during sign-in and sign-up](/api/customers-apis-overview#cart-merge-during-sign-in-and-sign-up).
 *
 * Used by:
 * - AnonymousCartSignInMode
 * - CartMergeMode
 * - CustomerSignin.AnonymousCartSignInMode
 * - MergeCartDraft.MergeMode
 * - MyCustomerSignin.ActiveCartSignInMode
 */
enum AnonymousCartSignInModeEnum: string
{
    case MergeWithExistingCustomerCart = 'MergeWithExistingCustomerCart';
    case UseAsNewActiveCustomerCart = 'UseAsNewActiveCustomerCart';
}
