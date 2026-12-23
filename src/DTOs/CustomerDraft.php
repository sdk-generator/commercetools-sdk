<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    CustomerDraftAddresses, CustomerDraftCustomerGroupAssignments, CustomerDraftStores, Integers
};
use \CommercetoolsSDK\Enums\CustomerDraftAuthenticationMode;
use \SDKRuntime\Attributes\{Format, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class CustomerDraft extends DTO
{
    public CustomerDraftAddresses $addresses;

    public CartResourceIdentifier $anonymousCart;

    public string $anonymousCartId;

    public string $anonymousId;

    public CustomerDraftAuthenticationMode $authenticationMode;

    public Integers $billingAddresses;

    public string $companyName;

    public CustomFieldsDraft $custom;

    public CustomerGroupResourceIdentifier $customerGroup;

    public CustomerDraftCustomerGroupAssignments $customerGroupAssignments;

    public string $customerNumber;

    public string $dateOfBirth;

    #[Format('int32')]
    public int $defaultBillingAddress;

    #[Format('int32')]
    public int $defaultShippingAddress;

    #[Required]
    public string $email;

    public string $externalId;

    public string $firstName;

    public bool $isEmailVerified;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public string $lastName;

    public string $locale;

    public string $middleName;

    public string $password;

    public string $salutation;

    public Integers $shippingAddresses;

    public CustomerDraftStores $stores;

    public string $title;

    public string $vatId;
}
