<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\SearchKeyword;
use \TypedArray\TypedCollection;

final class SearchKeywordsItem extends TypedCollection
{
    protected SearchKeyword $type;
}
