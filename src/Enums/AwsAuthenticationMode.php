<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum AwsAuthenticationMode: string
{
    case Credentials = 'Credentials';
    case IAM = 'IAM';
}
