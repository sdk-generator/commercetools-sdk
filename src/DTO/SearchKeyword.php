<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class SearchKeyword extends DTO
{
    #[Discriminator('type', ['custom' => CustomTokenizer::class, 'whitespace' => WhitespaceTokenizer::class])]
    public CustomTokenizer|WhitespaceTokenizer $suggestTokenizer;

    #[Required]
    public string $text;
}
