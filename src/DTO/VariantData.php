<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\{VariantDataAssets, VariantDataAttributes, VariantDataImages};
use \SDKRuntime\Models\DTO;

final class VariantData extends DTO
{
    public VariantDataAssets $assets;

    public VariantDataAttributes $attributes;

    public VariantDataImages $images;

    public string $sku;
}
