<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

final class CustomerDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'email',
        'password',
    ];

    /**
     * Addresses of the Customer.
     */
    public \CommercetoolsSDK\Collections\Base\AddressArray $addresses;
    /**
     * Company name of the Customer.
     */
    public string $companyName;
    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    /**
     * Date of birth of the Customer.
     * Format: date
     */
    public string $dateOfBirth;
    /**
     * Index of the address in the `addresses` array to use as the default billing address.
     * The `defaultBillingAddressId` of the Customer will be set to the `id` of that address.
     * Format: int64
     */
    public int $defaultBillingAddress;
    /**
     * Index of the address in the `addresses` array to use as the default shipping address.
     * The `defaultShippingAddressId` of the Customer will be set to the `id` of that address.
     * Format: int64
     */
    public int $defaultShippingAddress;
    /**
     * Email address of the Customer that is [unique](/api/customers-overview#customer-uniqueness) for an entire Project or Store the Customer is assigned to.
     * It is the mandatory unique identifier of a Customer.
     */
    public string $email;
    /**
     * Given name (first name) of the Customer.
     */
    public string $firstName;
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
     * Password of the Customer.
     */
    public string $password;
    /**
     * Salutation of the Customer, for example, 'Mr.' or 'Mrs.'.
     */
    public string $salutation;
    /**
     * Sets the [Stores](ctp:api:type:Store) for the Customer.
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
            'companyName' => is_string($value) ? $this->companyName = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'dateOfBirth' => is_string($value) ? $this->dateOfBirth = $value : parent::assignMember($name, $value),
            'defaultBillingAddress' => is_int($value) ? $this->defaultBillingAddress = $value : parent::assignMember($name, $value),
            'defaultShippingAddress' => is_int($value) ? $this->defaultShippingAddress = $value : parent::assignMember($name, $value),
            'email' => is_string($value) ? $this->email = $value : parent::assignMember($name, $value),
            'firstName' => is_string($value) ? $this->firstName = $value : parent::assignMember($name, $value),
            'lastName' => is_string($value) ? $this->lastName = $value : parent::assignMember($name, $value),
            'locale' => is_string($value) ? $this->locale = $value : parent::assignMember($name, $value),
            'middleName' => is_string($value) ? $this->middleName = $value : parent::assignMember($name, $value),
            'password' => is_string($value) ? $this->password = $value : parent::assignMember($name, $value),
            'salutation' => is_string($value) ? $this->salutation = $value : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'vatId' => is_string($value) ? $this->vatId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
