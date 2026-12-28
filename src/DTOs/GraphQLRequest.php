<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\GraphQLVariablesMap;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GraphQLRequest extends DTO
{
    public string $operationName;

    #[Required]
    public string $query;

    public GraphQLVariablesMap $variables;
}
