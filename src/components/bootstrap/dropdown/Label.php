<?php

namespace app\src\components\bootstrap\dropdown;

use app\components\bootstrap\dropdown\HtmlTag;

class Label extends HtmlTag
{
    public function __construct(
        string $for,
        string $text
    )
    {
        parent::__construct(
            null,
            'form-label',
            $text,
            [],
            'label',
            ["for=\"$for . '-select'\""]);
    }
}