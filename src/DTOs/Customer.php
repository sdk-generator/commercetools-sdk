<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{CustomerAddresses, CustomerCustomerGroupAssignments, CustomerStores, Strings};
use \CommercetoolsSDK\Enums\CustomerAuthenticationMode;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Customer extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $id;

    #[Required]
    public string $lastModifiedAt;

    #[Required]
    public int $version;

    #[Required]
    public CustomerAddresses $addresses;

    #[Required]
    public CustomerAuthenticationMode $authenticationMode;

    #[Required]
    public Strings $billingAddressIds;

    public string $companyName;

    public CreatedBy $createdBy;

    public CustomFields $custom;

    public CustomerGroupReference $customerGroup;

    #[Required]
    public CustomerCustomerGroupAssignments $customerGroupAssignments;

    public string $customerNumber;

    public string $dateOfBirth;

    public string $defaultBillingAddressId;

    public string $defaultShippingAddressId;

    #[Required]
    public string $email;

    public string $externalId;

    public string $firstName;

    #[Required]
    public bool $isEmailVerified;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public LastModifiedBy $lastModifiedBy;

    public string $lastName;

    public string $locale;

    public string $middleName;

    public string $password;

    public string $salutation;

    #[Required]
    public Strings $shippingAddressIds;

    #[Required]
    public CustomerStores $stores;

    public string $title;

    public string $vatId;
}
