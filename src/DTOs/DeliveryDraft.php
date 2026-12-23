<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{DeliveryDraftItems, DeliveryDraftParcels};
use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Models\DTO;

final class DeliveryDraft extends DTO
{
    public AddressDraft $address;

    public CustomFieldsDraft $custom;

    public DeliveryDraftItems $items;

    #[Pattern('^[a-zA-Z0-9_-]'), Length(min: 2, max: 256)]
    public string $key;

    public DeliveryDraftParcels $parcels;
}
