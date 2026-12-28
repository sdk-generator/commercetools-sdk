<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{DeliveryItemArray, ParcelArray};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Delivery extends DTO
{
    public Address $address;

    #[Required]
    public string $createdAt;

    public CustomFields $custom;

    #[Required]
    public string $id;

    #[Required]
    public DeliveryItemArray $items;

    #[Pattern('^[a-zA-Z0-9_-]'), Length(min: 2, max: 256)]
    public string $key;

    #[Required]
    public ParcelArray $parcels;
}
