<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums\ByProjectKey\Agents\Intake\V1\Responses;

enum PostContentType: string
{
    case ApplicationJson = 'application/json';
    case MultipartFormData = 'multipart/form-data';
}
