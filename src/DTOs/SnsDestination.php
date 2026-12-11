<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class SnsDestination extends \CommercetoolsSDK\DTOs\Destination
{
    public const array REQUIRED_FIELDS = [
        'topicArn',
        'type',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Only present if `authenticationMode` is set to `Credentials`.
     */
    public string $accessKey;
    /**
     * Only present if `authenticationMode` is set to `Credentials`.
     */
    public string $accessSecret;
    /**
     * Defines the method of authentication for the SNS topic.
     */
    public \CommercetoolsSDK\Enums\AwsAuthenticationModeEnum $authenticationMode;
    /**
     * Amazon Resource Name (ARN) of the topic.
     */
    public string $topicArn;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'accessKey' => is_string($value) ? $this->accessKey = $value : parent::assignMember($name, $value),
            'accessSecret' => is_string($value) ? $this->accessSecret = $value : parent::assignMember($name, $value),
            'authenticationMode' => is_string($value) ? $this->authenticationMode = \CommercetoolsSDK\Enums\AwsAuthenticationModeEnum::from($value) : parent::assignMember($name, $value),
            'topicArn' => is_string($value) ? $this->topicArn = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
