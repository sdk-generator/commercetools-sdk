<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant;

final class SetAssetTagsAction extends \CommercetoolsSDK\DTOs\Variant\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    /**
     * The `id` of the Asset to update.
     */
    public string $assetId;
    /**
     * The `key` of the Asset to update.
     */
    public string $assetKey;
    /**
     * Whether only the staged Asset is updated. If `false`, both the current and staged Asset is updated.
     */
    public bool $staged;
    /**
     * Keywords for categorizing and organizing Assets.
     */
    public \TypedArray\StringArray $tags;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'assetId' => is_string($value) ? $this->assetId = $value : parent::assignMember($name, $value),
            'assetKey' => is_string($value) ? $this->assetKey = $value : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            'tags' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->tags = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
