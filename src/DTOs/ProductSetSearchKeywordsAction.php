<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\SearchKeywords;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductSetSearchKeywordsAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public SearchKeywords $searchKeywords;

    public bool $staged;
}
