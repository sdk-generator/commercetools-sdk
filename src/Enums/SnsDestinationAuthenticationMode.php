<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum SnsDestinationAuthenticationMode: string
{
    case Credentials = 'Credentials';
    case IAM = 'IAM';
}
