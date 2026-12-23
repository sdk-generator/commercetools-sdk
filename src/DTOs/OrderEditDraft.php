<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\OrderEditDraftStagedActions;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class OrderEditDraft extends DTO
{
    public string $comment;

    public CustomFieldsDraft $custom;

    public bool $dryRun;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    #[Required]
    public OrderReference $resource;

    public OrderEditDraftStagedActions $stagedActions;
}
