<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class Draft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'email',
    ];

    protected const array VALIDATION = [
        'defaultBillingAddress' => [
            'format' => 'int32',
        ],
        'defaultShippingAddress' => [
            'format' => 'int32',
        ],
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    /**
     * Addresses of the Customer.
     */
    public \CommercetoolsSDK\Collections\Base\AddressArray $addresses;
    public \CommercetoolsSDK\DTOs\Cart\ResourceIdentifier $anonymousCart;
    /**
     * Deprecated since an anonymous [Cart](ctp:api:type:Cart) can be identified by its `id` or external `key`.
     */
    public string $anonymousCartId;
    /**
     * Assigns the Customer to all [Carts](ctp:api:type:Cart), [Orders](ctp:api:type:Order), [ShoppingLists](ctp:api:type:ShoppingList), and [Payments](ctp:api:type:Payment) with the same `anonymousId`.
     *
     * If `anonymousCart` is provided, this value must match the `anonymousId` of the anonymous [Cart](ctp:api:type:Cart); otherwise, an [InvalidOperation](ctp:api:type:InvalidOperationError) error is returned.
     */
    public string $anonymousId;
    /**
     * - Set to `Password` to make the `password` field required for the Customer.
     * - Set to `ExternalAuth` when the password is not required for the Customer.
     */
    public \CommercetoolsSDK\Enums\AuthenticationMode\AuthenticationModeEnum $authenticationMode;
    /**
     * Indices of the billing addresses in the `addresses` array.
     * The `billingAddressIds` of the Customer will be set to the IDs of these addresses.
     */
    public \TypedArray\IntegerArray $billingAddresses;
    /**
     * Company name of the Customer. When representing a company as a Customer, [Business Units](ctp:api:type:BusinessUnit) provide extended functionality.
     */
    public string $companyName;
    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    public \CommercetoolsSDK\DTOs\Customer\GroupResourceIdentifier $customerGroup;
    /**
     * Customer Groups to assign the Customer to.
     *
     * Used for [Line Item price selection](/api/pricing-and-discounts-apis-overview#line-item-price-selection).
     */
    public \CommercetoolsSDK\Collections\Customer\GroupAssignmentDraftArray $customerGroupAssignments;
    /**
     * User-defined unique identifier for a Customer.
     * Once set, it cannot be changed.
     *
     * Can be used to refer to a Customer in a human-readable way (in emails, invoices, and other correspondence).
     */
    public string $customerNumber;
    /**
     * Date of birth of the Customer.
     * Format: date
     */
    public string $dateOfBirth;
    /**
     * Index of the address in the `addresses` array to use as the default billing address.
     * The `defaultBillingAddressId` of the Customer will be set to the `id` of that address.
     * Format: int32
     */
    public int $defaultBillingAddress {
        set {
            $this->assigning('defaultBillingAddress', $value);
            $this->defaultBillingAddress = $value;
        }
    }
    /**
     * Index of the address in the `addresses` array to use as the default shipping address.
     * The `defaultShippingAddressId` of the Customer will be set to the `id` of that address.
     * Format: int32
     */
    public int $defaultShippingAddress {
        set {
            $this->assigning('defaultShippingAddress', $value);
            $this->defaultShippingAddress = $value;
        }
    }
    /**
     * Email address of the Customer that must be [unique](/api/customers-overview#customer-uniqueness) for an entire Project or to a Store the Customer is assigned to.
     * It is the mandatory unique identifier of a Customer.
     */
    public string $email;
    /**
     * Optional identifier for use in external systems like customer relationship management (CRM) or enterprise resource planning (ERP).
     */
    public string $externalId;
    /**
     * Given name (first name) of the Customer.
     */
    public string $firstName;
    /**
     * Whether the email address of the Customer has been verified already.
     * The intended use is to leave this field unset upon sign-up of the Customer and initiate the [email verification](#email-verification-of-customer) afterwards.
     */
    public bool $isEmailVerified;
    /**
     * User-defined unique identifier for the Customer.
     * The `key` field is preferred over `customerNumber` as it is mutable and provides more flexibility.
     *
     * This field is optional for backwards compatibility reasons, but we strongly recommend setting it. Keys are mandatory for importing Customers with the [Import API](/api/import-export/overview).
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    /**
     * Family name (last name) of the Customer.
     */
    public string $lastName;
    /**
     * String value specifying linguistic and regional preferences using the [IETF language tag format](https://en.wikipedia.org/wiki/IETF_language_tag), as described in [BCP 47](https://www.rfc-editor.org/info/bcp47/). The format combines language, script, and region using hyphen-separated subtags. For example: `en`, `en-US`, `zh-Hans-SG`.
     */
    public string $locale;
    /**
     * Middle name of the Customer.
     */
    public string $middleName;
    /**
     * Required when `authenticationMode` is set to `Password`.
     * Provide the Customer's password in plain text. The API stores passwords in an encrypted format.
     */
    public string $password;
    /**
     * Salutation of the Customer, for example, 'Mr.' or 'Mrs.'.
     */
    public string $salutation;
    /**
     * Indices of the shipping addresses in the `addresses` array.
     * The `shippingAddressIds` of the Customer will be set to the IDs of these addresses.
     */
    public \TypedArray\IntegerArray $shippingAddresses;
    /**
     * Sets the [Stores](ctp:api:type:Store) for the Customer.
     *
     * - If no Stores are specified, the Customer is a global customer, and can log in using the [Password Flow for global Customers](/api/authorization#password-flow-for-global-customers).
     * - If any Stores are specified, the Customer can only log in using the [Password Flow for Customers in a Store](/api/authorization#password-flow-for-customers-in-a-store) for those specific Stores.
     */
    public \CommercetoolsSDK\Collections\Store\ResourceIdentifierArray $stores;
    /**
     * Title of the Customer, for example, 'Dr.'.
     */
    public string $title;
    /**
     * Individual VAT ID of the Customer.
     */
    public string $vatId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'addresses' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->addresses = new \CommercetoolsSDK\Collections\Base\AddressArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Base\Address::class)) : parent::assignMember($name, $value),
            'anonymousCartId' => is_string($value) ? $this->anonymousCartId = $value : parent::assignMember($name, $value),
            'anonymousId' => is_string($value) ? $this->anonymousId = $value : parent::assignMember($name, $value),
            'authenticationMode' => is_string($value) ? $this->authenticationMode = \CommercetoolsSDK\Enums\AuthenticationMode\AuthenticationModeEnum::from($value) : parent::assignMember($name, $value),
            'billingAddresses' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\IntegerArray::class, 'int')) !== null ? $this->billingAddresses = $list : parent::assignMember($name, $value),
            'companyName' => is_string($value) ? $this->companyName = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'customerGroupAssignments' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->customerGroupAssignments = new \CommercetoolsSDK\Collections\Customer\GroupAssignmentDraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Customer\GroupAssignmentDraft::class)) : parent::assignMember($name, $value),
            'customerNumber' => is_string($value) ? $this->customerNumber = $value : parent::assignMember($name, $value),
            'dateOfBirth' => is_string($value) ? $this->dateOfBirth = $value : parent::assignMember($name, $value),
            'defaultBillingAddress' => is_int($value) ? $this->defaultBillingAddress = $value : parent::assignMember($name, $value),
            'defaultShippingAddress' => is_int($value) ? $this->defaultShippingAddress = $value : parent::assignMember($name, $value),
            'email' => is_string($value) ? $this->email = $value : parent::assignMember($name, $value),
            'externalId' => is_string($value) ? $this->externalId = $value : parent::assignMember($name, $value),
            'firstName' => is_string($value) ? $this->firstName = $value : parent::assignMember($name, $value),
            'isEmailVerified' => is_bool($value) ? $this->isEmailVerified = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'lastName' => is_string($value) ? $this->lastName = $value : parent::assignMember($name, $value),
            'locale' => is_string($value) ? $this->locale = $value : parent::assignMember($name, $value),
            'middleName' => is_string($value) ? $this->middleName = $value : parent::assignMember($name, $value),
            'password' => is_string($value) ? $this->password = $value : parent::assignMember($name, $value),
            'salutation' => is_string($value) ? $this->salutation = $value : parent::assignMember($name, $value),
            'shippingAddresses' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\IntegerArray::class, 'int')) !== null ? $this->shippingAddresses = $list : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'vatId' => is_string($value) ? $this->vatId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
