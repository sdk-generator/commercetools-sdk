<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{BaseAddressArray, StoreResourceIdentifierArray};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MyCustomerDraft extends DTO
{
    public BaseAddressArray $addresses;

    public string $companyName;

    public CustomFieldsDraft $custom;

    public string $dateOfBirth;

    public int $defaultBillingAddress;

    public int $defaultShippingAddress;

    #[Required]
    public string $email;

    public string $firstName;

    public string $lastName;

    public string $locale;

    public string $middleName;

    #[Required]
    public string $password;

    public string $salutation;

    public StoreResourceIdentifierArray $stores;

    public string $title;

    public string $vatId;
}
