<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class ChannelSetGeoLocationAction extends DTO
{
    #[Required]
    public string $action;

    #[Discriminator('type', ['Point' => GeoJsonPoint::class])]
    public GeoJsonPoint $geoLocation;
}
