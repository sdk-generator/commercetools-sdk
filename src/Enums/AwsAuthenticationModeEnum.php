<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Defines the method of authentication for AWS SQS and SNS Destinations.
 *
 * Used by:
 * - AwsAuthenticationMode
 * - SnsDestination.AuthenticationMode
 * - SqsDestination.AuthenticationMode
 */
enum AwsAuthenticationModeEnum: string
{
    case Credentials = 'Credentials';
    case IAM = 'IAM';
}
