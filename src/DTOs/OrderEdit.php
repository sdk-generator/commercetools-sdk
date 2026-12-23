<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\OrderEditStagedActions;
use \SDKRuntime\Attributes\{Discriminator, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class OrderEdit extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $id;

    #[Required]
    public string $lastModifiedAt;

    #[Required]
    public int $version;

    public string $comment;

    public CreatedBy $createdBy;

    public CustomFields $custom;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public LastModifiedBy $lastModifiedBy;

    #[Required]
    public OrderReference $resource;

    #[Discriminator('type', ['Applied' => OrderEditApplied::class, 'NotProcessed' => OrderEditNotProcessed::class, 'PreviewFailure' => OrderEditPreviewFailure::class, 'PreviewSuccess' => OrderEditPreviewSuccess::class]), Required]
    public OrderEditApplied|OrderEditNotProcessed|OrderEditPreviewFailure|OrderEditPreviewSuccess $result;

    #[Required]
    public OrderEditStagedActions $stagedActions;
}
