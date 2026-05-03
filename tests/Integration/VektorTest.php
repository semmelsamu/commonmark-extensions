<?php

declare(strict_types=1);

namespace Semmelsamu\CommonmarkExtensions\Tests\Integration;

use League\CommonMark\Extension\Table\TableExtension;
use Semmelsamu\CommonmarkExtensions\Callout\CalloutExtension;
use Semmelsamu\CommonmarkExtensions\CodeHighlighting\CodeHighlightingExtension;
use Semmelsamu\CommonmarkExtensions\LaTex\LaTexExtension;
use Semmelsamu\CommonmarkExtensions\Tests\CommonMarkTest;
use Semmelsamu\CommonmarkExtensions\Wikilink\WikilinkExtension;
use Semmelsamu\CommonmarkExtensions\WikilinkEmbed\WikilinkEmbedExtension;

class VektorTest extends CommonMarkTest
{
    protected function setUp(): void
    {
        parent::configureEnvironment(
            extensions: [
                new CalloutExtension,
                new CodeHighlightingExtension,
                new LaTexExtension,
                new WikilinkExtension,
                new WikilinkEmbedExtension,
                new TableExtension,
            ],
            config: [
                'slug_normalizer' => [
                    'unique' => false,
                ],
            ]
        );
    }

    public function test_vektor(): void
    {
        $markdown = <<<'MARKDOWN'
        Ein **Vektor** im $\mathbb{R}^n$ ist ein [[Tupel]] reeller Zahlen, d.h. ein Element des [[Kartesisches Produkt|kartesischen Produkts]]

        $$\mathbb{R}^n = \mathbb{R} \times \mathbb{R} \times \dots \times \mathbb{R} = \{(x_1, x_2, \dots, x_n) \ | \ x_1, x_2, \dots, x_n \in \mathbb{R}\}$$

        ## Notation

        Notation eines Vektors $v = (v_i) = (v_i)_{i=1,\dots,n} \in \mathbb{R}$ als

        ### Spaltenvektor

        $$v = \begin{pmatrix} v_1 \\ v_2 \\ \vdots \\ v_n \end{pmatrix}$$

        ### Zeilenvektor

        $$v = (v_1 \ v_2 \ \dots \ v_n)$$

        > [!link] Siehe auch
        >
        > -   [[Gleichheit von Vektoren]]
        > -   [[Addition von Vektoren]]
        > -   [[Skalarmultiplikation]]
        MARKDOWN;

        $expected = <<<'HTML'
        <p>Ein <strong>Vektor</strong> im <span class="latex-inline">$\mathbb{R}^n$</span> ist ein <a href="Tupel">Tupel</a> reeller Zahlen, d.h. ein Element des <a href="Kartesisches Produkt">kartesischen Produkts</a></p>
        <div class="latex-block">
        $$
        \mathbb{R}^n = \mathbb{R} \times \mathbb{R} \times \dots \times \mathbb{R} = \{(x_1, x_2, \dots, x_n) \ | \ x_1, x_2, \dots, x_n \in \mathbb{R}\}
        $$
        </div>
        <h2>Notation</h2>
        <p>Notation eines Vektors <span class="latex-inline">$v = (v_i) = (v_i)_{i=1,\dots,n} \in \mathbb{R}$</span> als</p>
        <h3>Spaltenvektor</h3>
        <div class="latex-block">
        $$
        v = \begin{pmatrix} v_1 \\ v_2 \\ \vdots \\ v_n \end{pmatrix}
        $$
        </div>
        <h3>Zeilenvektor</h3>
        <div class="latex-block">
        $$
        v = (v_1 \ v_2 \ \dots \ v_n)
        $$
        </div>
        <blockquote class="callout callout-link">
        <div class="callout-title">
        link
        <strong class="callout-title-inner">Siehe auch</strong>
        </div>
        <div class="callout-content">
        <ul>
        <li><a href="Gleichheit von Vektoren">Gleichheit von Vektoren</a></li>
        <li><a href="Addition von Vektoren">Addition von Vektoren</a></li>
        <li><a href="Skalarmultiplikation">Skalarmultiplikation</a></li>
        </ul>
        </div>
        </blockquote>
        HTML;

        $this->assertMarkdown($expected, $markdown);
    }
}
