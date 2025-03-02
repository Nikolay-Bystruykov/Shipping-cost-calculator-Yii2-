<?php
namespace app\src\components;

class HtmlTag implements \Stringable, Renderable
{
    private string $name;
    private string|null $id = null;
    private string|null $className = null;
    private array $styles = [];
    private string $innerHtml = '';
    private array $customAttributes = [];
    private array $innerTags = [];

    public function __construct(
        string|null $id = null,
        string|null $className = null,
        string $innerHtml = "",
        array $styles = [],
        string $name = "div",
        array $customAttributes = []
    ) {
        $this->name = $name;
        $this->id = $id;
        $this->className = $className;
        $this->innerHtml = $innerHtml;
        $this->styles = $styles;
        $this->customAttributes = $customAttributes;
    }

    public function render(): string
    {
        $content = "<{$this->name}";
        if ($this->id !== null) {
            $content .= " id=\"{$this->id}\"";
        }
        if ($this->className !== null) {
            $content .= " class=\"{$this->className}\"";
        }
        if (empty($this->styles) !== true) {
            $styles = [];
            foreach ($this->styles as $key => $value) {
                $styles[] = "$key: $value";
            }
            $content .= 'style="' . implode('; ', $styles) . '"';
        }
        foreach ($this->innerTags as $innerTag) {
            if ($innerTag instanceof Renderable) {
                $this->innerHtml .= ' ' . $innerTag->render();
            }
        }
        //dd($this->innerTags);
        $content .= implode(' ', $this->customAttributes) . ">" . $this->innerHtml . "</$this->name>";

        return $content;
    }
    public function addInnerTag(Renderable $tag): self
    {
        $this->innerTags[] = $tag;
        return $this;
    }
    public function addInnerTags(array $tags): self
    {
        foreach ($tags as $tag) {
            $this->addInnerTag($tag);
        }
        return $this;
    }
    public function __toString(): string
    {
        return $this->render();
    }
}