<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\AgentResponsesMultipartRequest;

use \Psr\Http\Message\UploadedFileInterface;
use \TypedArray\TypedCollection;

final class Files extends TypedCollection
{
    protected string|UploadedFileInterface $type;
}
