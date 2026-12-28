<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\DTOs\SuggestTokenizer\Option2;
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class SearchKeyword extends DTO
{
    #[Discriminator('type', ['custom' => CustomTokenizer::class, 'whitespace' => Option2::class])]
    public CustomTokenizer|Option2 $suggestTokenizer;

    #[Required]
    public string $text;
}
