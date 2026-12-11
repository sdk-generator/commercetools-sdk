<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class SqsDestination extends \CommercetoolsSDK\DTOs\Destination
{
    public const array REQUIRED_FIELDS = [
        'queueUrl',
        'region',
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
     * Defines the method of authentication for the SQS queue.
     */
    public \CommercetoolsSDK\Enums\AwsAuthenticationModeEnum $authenticationMode;
    /**
     * URL of the Amazon SQS queue.
     */
    public string $queueUrl;
    /**
     * [AWS Region](https://docs.aws.amazon.com/general/latest/gr/rande-manage.html) the message queue is located in.
     */
    public string $region;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'accessKey' => is_string($value) ? $this->accessKey = $value : parent::assignMember($name, $value),
            'accessSecret' => is_string($value) ? $this->accessSecret = $value : parent::assignMember($name, $value),
            'authenticationMode' => is_string($value) ? $this->authenticationMode = \CommercetoolsSDK\Enums\AwsAuthenticationModeEnum::from($value) : parent::assignMember($name, $value),
            'queueUrl' => is_string($value) ? $this->queueUrl = $value : parent::assignMember($name, $value),
            'region' => is_string($value) ? $this->region = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
