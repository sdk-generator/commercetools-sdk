<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class ReturnInfoSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    /**
     * The [ReturnInfo](ctp:api:type:ReturnInfo) that was set on the [Order](ctp:api:type:Order) or [Order Edit](ctp:api:type:OrderEdit).
     */
    public \CommercetoolsSDK\Collections\ReturnInfoArray $returnInfo;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'returnInfo' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->returnInfo = new \CommercetoolsSDK\Collections\ReturnInfoArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\ReturnInfo::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
