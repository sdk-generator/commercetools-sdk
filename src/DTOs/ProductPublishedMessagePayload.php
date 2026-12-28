<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\Strings;
use \CommercetoolsSDK\Enums\ProductPublishScope;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductPublishedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public ProductProjection $productProjection;

    #[Required]
    public Strings $removedImageUrls;

    #[Required]
    public ProductPublishScope $scope;
}
