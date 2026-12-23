<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum SqsDestinationAuthenticationMode: string
{
    case Credentials = 'Credentials';
    case IAM = 'IAM';
}
