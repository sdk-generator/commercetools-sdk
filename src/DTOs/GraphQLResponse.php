<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\GraphQLResponseErrors;
use \SDKRuntime\Models\DTO;

final class GraphQLResponse extends DTO
{
    public mixed $data;

    public GraphQLResponseErrors $errors;
}
