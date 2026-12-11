<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class Customer extends \CommercetoolsSDK\DTOs\Base\Resource
{
    public const array REQUIRED_FIELDS = [
        'addresses',
        'authenticationMode',
        'billingAddressIds',
        'createdAt',
        'customerGroupAssignments',
        'email',
        'id',
        'isEmailVerified',
        'lastModifiedAt',
        'shippingAddressIds',
        'stores',
        'version',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    /**
     * Addresses used by the Customer.
     */
    public \CommercetoolsSDK\Collections\AddressArray $addresses;
    /**
     * Indicates whether the `password` is required for the Customer.
     */
    public \CommercetoolsSDK\Enums\AuthenticationMode\AuthenticationModeEnum $authenticationMode;
    /**
     * IDs of addresses in `addresses` used as billing addresses.
     */
    public \TypedArray\StringArray $billingAddressIds;
    /**
     * Company name of the Customer.
     */
    public string $companyName;
    public \CommercetoolsSDK\DTOs\CreatedBy $createdBy;
    public \CommercetoolsSDK\DTOs\Custom\Fields $custom;
    public \CommercetoolsSDK\DTOs\Customer\GroupReference $customerGroup;
    /**
     * Customer Groups that the Customer belongs to.
     *
     * Used for [Line Item price selection](/api/pricing-and-discounts-apis-overview#line-item-price-selection).
     */
    public \CommercetoolsSDK\Collections\Customer\GroupAssignmentArray $customerGroupAssignments;
    /**
     * User-defined unique identifier of the Customer.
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
     * ID of the address in `addresses` used as the default billing address.
     */
    public string $defaultBillingAddressId;
    /**
     * ID of the address in `addresses` used as the default shipping address.
     */
    public string $defaultShippingAddressId;
    /**
     * Email address of the Customer that is [unique](/api/customers-overview#customer-uniqueness) for an entire Project or to a Store the Customer is assigned to.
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
     * Indicates whether the email address of the Customer is [verified](#email-verification-of-customer).
     */
    public bool $isEmailVerified;
    /**
     * User-defined unique identifier of the Customer.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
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
     * Present only when `authenticationMode` is set to `Password`.
     */
    public string $password;
    /**
     * Salutation of the Customer, for example, 'Mr.' or 'Mrs.'.
     */
    public string $salutation;
    /**
     * IDs of addresses in `addresses` used as shipping addresses.
     */
    public \TypedArray\StringArray $shippingAddressIds;
    /**
     * [Stores](ctp:api:type:Store) to which the Customer is assigned to.
     *
     * - If `stores` is empty, the Customer is a global customer, and can log in using the [Password Flow for global Customers](/api/authorization#password-flow-for-global-customers).
     * - If any Stores are specified, the Customer can only log in using the [Password Flow for Customers in a Store](/api/authorization#password-flow-for-customers-in-a-store) for those specific Stores.
     */
    public \CommercetoolsSDK\Collections\Store\KeyReferenceArray $stores;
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
            'authenticationMode' => is_string($value) ? $this->authenticationMode = \CommercetoolsSDK\Enums\AuthenticationMode\AuthenticationModeEnum::from($value) : parent::assignMember($name, $value),
            'billingAddressIds' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->billingAddressIds = $list : parent::assignMember($name, $value),
            'companyName' => is_string($value) ? $this->companyName = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'customerGroupAssignments' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->customerGroupAssignments = new \CommercetoolsSDK\Collections\Customer\GroupAssignmentArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Customer\GroupAssignment::class)) : parent::assignMember($name, $value),
            'customerNumber' => is_string($value) ? $this->customerNumber = $value : parent::assignMember($name, $value),
            'dateOfBirth' => is_string($value) ? $this->dateOfBirth = $value : parent::assignMember($name, $value),
            'defaultBillingAddressId' => is_string($value) ? $this->defaultBillingAddressId = $value : parent::assignMember($name, $value),
            'defaultShippingAddressId' => is_string($value) ? $this->defaultShippingAddressId = $value : parent::assignMember($name, $value),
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
            'shippingAddressIds' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->shippingAddressIds = $list : parent::assignMember($name, $value),
            'stores' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->stores = new \CommercetoolsSDK\Collections\Store\KeyReferenceArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Store\KeyReference::class)) : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'vatId' => is_string($value) ? $this->vatId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
