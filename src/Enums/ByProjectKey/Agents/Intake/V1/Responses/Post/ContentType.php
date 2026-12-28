<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums\ByProjectKey\Agents\Intake\V1\Responses\Post;

enum ContentType: string
{
    case ApplicationJson = 'application/json';
    case MultipartFormData = 'multipart/form-data';
}
