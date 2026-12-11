<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class ConfluentCloudDestination extends \CommercetoolsSDK\DTOs\Destination
{
    public const array REQUIRED_FIELDS = [
        'acks',
        'apiKey',
        'apiSecret',
        'bootstrapServer',
        'topic',
        'type',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * The Kafka `acks` value.
     */
    public \CommercetoolsSDK\Enums\AcksEnum $acks;
    /**
     * Partially hidden on retrieval for security reasons.
     */
    public string $apiKey;
    /**
     * Partially hidden on retrieval for security reasons.
     */
    public string $apiSecret;
    /**
     * URL to the bootstrap server including the port number in the format `<xxxxx>.<region>.<provider>.confluent.cloud:9092`.
     */
    public string $bootstrapServer;
    /**
     * The Kafka record key.
     */
    public string $key;
    /**
     * The name of the topic.
     */
    public string $topic;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'acks' => is_string($value) ? $this->acks = \CommercetoolsSDK\Enums\AcksEnum::from($value) : parent::assignMember($name, $value),
            'apiKey' => is_string($value) ? $this->apiKey = $value : parent::assignMember($name, $value),
            'apiSecret' => is_string($value) ? $this->apiSecret = $value : parent::assignMember($name, $value),
            'bootstrapServer' => is_string($value) ? $this->bootstrapServer = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'topic' => is_string($value) ? $this->topic = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
