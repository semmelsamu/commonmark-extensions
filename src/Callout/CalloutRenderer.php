<?php

declare(strict_types=1);

namespace Semmelsamu\CommonmarkExtensions\Callout;

use League\CommonMark\Node\Node;
use League\CommonMark\Renderer\ChildNodeRendererInterface;
use League\CommonMark\Renderer\NodeRendererInterface;
use League\CommonMark\Util\HtmlElement;

final class CalloutRenderer implements NodeRendererInterface
{
    private mixed $renderIcon;

    public function __construct(callable $renderIcon)
    {
        $this->renderIcon = $renderIcon;
    }

    /**
     * @param  Callout  $node
     */
    public function render(Node $node, ChildNodeRendererInterface $childRenderer): \Stringable
    {
        Callout::assertInstanceOf($node);

        $type = strtolower($node->type);
        $title = $node->title ?? ucfirst($type);
        $content = $childRenderer->renderNodes($node->children());

        $titleHtml = new HtmlElement(
            'div',
            ['class' => 'callout-title'],
            [
                "\n",
                ($this->renderIcon)($type),
                "\n",
                new HtmlElement('strong', ['class' => 'callout-title-inner'], $title, false),
                "\n",
            ],
            false
        );

        $contentHtml = new HtmlElement(
            'div',
            ['class' => 'callout-content'],
            ["\n", $content, "\n"]
        );

        return new HtmlElement(
            'blockquote',
            ['class' => "callout callout-{$type}"],
            ["\n", $titleHtml, "\n", $contentHtml, "\n"]
        );
    }
}
