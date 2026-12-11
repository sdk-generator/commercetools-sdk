<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class EditPreviewSuccess extends \CommercetoolsSDK\DTOs\Order\EditResult
{
    public const array REQUIRED_FIELDS = [
        'messagePayloads',
        'preview',
        'type',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Messages that will be generated if the edit is applied.
     */
    public \CommercetoolsSDK\Collections\Message\PayloadArray $messagePayloads;
    public \CommercetoolsSDK\DTOs\Order $preview;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'messagePayloads' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->messagePayloads = new \CommercetoolsSDK\Collections\Message\PayloadArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Message\Payload::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
