<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \Psr\Http\Message\UploadedFileInterface;
use \TypedArray\TypedCollection;

final class AgentResponsesMultipartRequestFiles extends TypedCollection
{
    protected string|UploadedFileInterface $type;
}
