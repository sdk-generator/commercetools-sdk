<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{DeliveryItemArray, ParcelDraftArray};
use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Models\DTO;

final class DeliveryDraft extends DTO
{
    public AddressDraft $address;

    public CustomFieldsDraft $custom;

    public DeliveryItemArray $items;

    #[Pattern('^[a-zA-Z0-9_-]'), Length(min: 2, max: 256)]
    public string $key;

    public ParcelDraftArray $parcels;
}
