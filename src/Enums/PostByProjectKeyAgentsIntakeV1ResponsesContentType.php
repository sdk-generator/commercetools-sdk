<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum PostByProjectKeyAgentsIntakeV1ResponsesContentType: string
{
    case ApplicationJson = 'application/json';
    case MultipartFormData = 'multipart/form-data';
}
