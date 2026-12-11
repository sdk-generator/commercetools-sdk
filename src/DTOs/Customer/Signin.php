<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class Signin extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'email',
        'password',
    ];

    public \CommercetoolsSDK\DTOs\Cart\ResourceIdentifier $anonymousCart;
    /**
     * Deprecated since it is now possible to identify an anonymous cart by using its `id` or external `key`.
     */
    public string $anonymousCartId;
    /**
     * - Set to `MergeWithExistingCustomerCart` if [LineItems](ctp:api:type:LineItem) of the anonymous Cart should be merged with the active Customer Cart that has been modified most recently.
     * - Set to `UseAsNewActiveCustomerCart` if the anonymous Cart should be used as the new active Customer Cart and no [LineItems](ctp:api:type:LineItem) are to be merged.
     */
    public \CommercetoolsSDK\Enums\AnonymousCartSignInModeEnum $anonymousCartSignInMode;
    /**
     * Assigns the Customer to all [Carts](ctp:api:type:Cart), [Orders](ctp:api:type:Order), [ShoppingLists](ctp:api:type:ShoppingList), and [Payments](ctp:api:type:Payment) with the same `anonymousId`.
     *
     * If `anonymousCart` is provided, this value must match the `anonymousId` of the anonymous [Cart](ctp:api:type:Cart); otherwise, an [InvalidOperation](ctp:api:type:InvalidOperationError) error is returned.
     */
    public string $anonymousId;
    /**
     * Email address of the Customer treated as [case-insensitive](/api/customers-overview#email-case-insensitivity).
     */
    public string $email;
    /**
     * Password of the Customer.
     */
    public string $password;
    /**
     * Whether the [LineItem](ctp:api:type:LineItem) Product data (`name`, `variant`, and `productType`) of the returned Cart will be updated. If `false`, only the prices, discounts, and tax rates will be updated.
     */
    public bool $updateProductData;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'anonymousCartId' => is_string($value) ? $this->anonymousCartId = $value : parent::assignMember($name, $value),
            'anonymousCartSignInMode' => is_string($value) ? $this->anonymousCartSignInMode = \CommercetoolsSDK\Enums\AnonymousCartSignInModeEnum::from($value) : parent::assignMember($name, $value),
            'anonymousId' => is_string($value) ? $this->anonymousId = $value : parent::assignMember($name, $value),
            'email' => is_string($value) ? $this->email = $value : parent::assignMember($name, $value),
            'password' => is_string($value) ? $this->password = $value : parent::assignMember($name, $value),
            'updateProductData' => is_bool($value) ? $this->updateProductData = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
