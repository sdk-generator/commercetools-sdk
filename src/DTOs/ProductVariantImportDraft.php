<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{AttributeArray, ImageArray, PriceDraftArray};
use \SDKRuntime\Models\DTO;

final class ProductVariantImportDraft extends DTO
{
    public AttributeArray $attributes;

    public int $id;

    public ImageArray $images;

    public PriceDraftArray $prices;

    public string $sku;
}
