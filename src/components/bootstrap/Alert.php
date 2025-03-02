<?php
namespace app\src\components\bootstrap;
use app\src\components\HtmlTag;

class Alert extends HtmlTag
{
    public function __construct(string $text="", string $type ="primary", array $styles=[], string|null $id = null)
    {
        parent::__construct($id, "alert alert-".$type, $text, $styles, "div", ['role="alert"']);
    }
}