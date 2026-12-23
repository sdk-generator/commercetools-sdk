<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \stdClass;
use \CommercetoolsSDK\Collections\BusinessUnitSearchRequestSort;
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Models\DTO;

final class BusinessUnitSearchRequest extends DTO
{
    #[Format('int32'), Range(min: 1, max: 100)]
    public int $limit;

    #[Format('int32'), Range(min: 0, max: 9900)]
    public int $offset;

    public stdClass $query;

    public BusinessUnitSearchRequestSort $sort;
}
