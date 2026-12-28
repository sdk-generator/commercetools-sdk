<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\LocalizedString;
use \CommercetoolsSDK\Collections\ChannelDraft\Roles;
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class ChannelDraft extends DTO
{
    public BaseAddress $address;

    public CustomFieldsDraft $custom;

    public LocalizedString $description;

    #[Discriminator('type', ['Point' => GeoJsonPoint::class])]
    public GeoJsonPoint $geoLocation;

    #[Required]
    public string $key;

    public LocalizedString $name;

    public Roles $roles;
}
