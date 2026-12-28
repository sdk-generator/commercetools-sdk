<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class AddressDraft extends DTO
{
    public string $additionalAddressInfo;

    public string $additionalStreetInfo;

    public string $apartment;

    public string $building;

    public string $city;

    public string $company;

    #[Required, Pattern('^[A-Z]{2}$')]
    public string $country;

    public string $department;

    public string $email;

    public string $externalId;

    public string $fax;

    public string $firstName;

    public string $id;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public string $lastName;

    public string $mobile;

    public string $pOBox;

    public string $phone;

    public string $postalCode;

    public string $region;

    public string $salutation;

    public string $state;

    public string $streetName;

    public string $streetNumber;

    public string $title;

    public CustomFieldsDraft $custom;
}
