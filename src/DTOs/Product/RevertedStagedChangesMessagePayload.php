<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class RevertedStagedChangesMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'removedImageUrls',
        'type',
    ];

    /**
     * List of image URLs that were removed during the [Revert Staged Changes](ctp:api:type:ProductRevertStagedChangesAction) update action.
     */
    public \TypedArray\StringArray $removedImageUrls;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'removedImageUrls' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->removedImageUrls = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
