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

class AvlTest extends CommonMarkTest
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

    public function test_avl(): void
    {
        $markdown = <<<'MARKDOWN'
        Ein [[Binärer verketteter Suchbaum|binär verketteter Suchbaum]] heißt **AVL-Baum**, wenn für jeden Knoten gilt, dass sich die [[Höhe eines Baumes|Höhen]] des linken und rechen Teilbaums um maximal 1 unterscheiden:

        _AVL-Eigenschaft_ (AVL-Balancierung):
        $\forall$ Knoten $v: |h($linker Teilbaum von $v) - h($rechter Teilbaum von $v)| \leq 1$

        ## Balance

        Die **Balance** ist der [[Betrag]] der [[Höhe eines Baumes|Höhendifferenz]] zwischen dem rechten Teilbaum und dem linken Teilbaum. Existiert ein Teilbaum nicht, wird $-1$ verwendet.

        ## Rotationen

        Rotationen werden an einem Knoten durchgeführt, wenn bei ihm die AVL-Eigenschaft verletzt ist.

        | **Ist der...**                          | **...linkte Teilbaum zu hoch und...**             | **...rechte Teilbaum zu hoch und...**             |
        | --------------------------------------- | ------------------------------------------------- | ------------------------------------------------- |
        | **...davon der rechte Teilbaum höher:** | [[#Links-Rechts-Rotation\|Links-Rechts-Rotation]] | [[#Links-Rotation\|Links-Rotation]]               |
        | **...davon der linke Teilbaum höher:**  | [[#Rechts-Rotation\|Rechts-Rotation]]             | [[#Rechts-Links-Rotation\|Rechts-Links-Rotation]] |

        ### Einfachrotationen

        Einfachrotationen werden durchgeführt, wenn der **äußere Teilbaum** zu hoch ist.

        #### Links-Rotation

        Das innere Kindelement wird umgehängt.

        #### Rechts-Rotation

        Das innere Kindelement wird umgehängt.

        ### Doppelrotationen

        Doppelrotationen werden durchgeführt, wenn der **innere Teilbaum** zu hoch ist. Sie bestehen aus **zwei [[#Einfachrotationen|Einfachrotationen]]**, was auch algorithmisch so umsetzbar ist.

        Doppelrotationen rotieren **zuerst einen Teilbaum**, dann sich selbst.

        #### Rechts-Links-Rotation

        Es erfolgt eine [[#Rechts-Rotation|Rechts-Rotation]] am rechten Teilbaum mit anschließender [[#Links-Rotation|Links-Rotation]] am Element.

        #### Links-Rechts-Rotation

        Es erfolgt eine [[#Links-Rotation|Links-Rotation]] am rechten Teilbaum mit anschließender [[#Rechts-Rotation|Rechts-Rotation]] am Element.
        MARKDOWN;

        $expected = <<<'HTML'
        <p>Ein <a href="Binärer verketteter Suchbaum">binär verketteter Suchbaum</a> heißt <strong>AVL-Baum</strong>, wenn für jeden Knoten gilt, dass sich die <a href="Höhe eines Baumes">Höhen</a> des linken und rechen Teilbaums um maximal 1 unterscheiden:</p>
        <p><em>AVL-Eigenschaft</em> (AVL-Balancierung):
        <span class="latex-inline">$\forall$</span> Knoten <span class="latex-inline">$v: |h($</span>linker Teilbaum von <span class="latex-inline">$v) - h($</span>rechter Teilbaum von <span class="latex-inline">$v)| \leq 1$</span></p>
        <h2>Balance</h2>
        <p>Die <strong>Balance</strong> ist der <a href="Betrag">Betrag</a> der <a href="Höhe eines Baumes">Höhendifferenz</a> zwischen dem rechten Teilbaum und dem linken Teilbaum. Existiert ein Teilbaum nicht, wird <span class="latex-inline">$-1$</span> verwendet.</p>
        <h2>Rotationen</h2>
        <p>Rotationen werden an einem Knoten durchgeführt, wenn bei ihm die AVL-Eigenschaft verletzt ist.</p>
        <table>
        <thead>
        <tr>
        <th><strong>Ist der...</strong></th>
        <th><strong>...linkte Teilbaum zu hoch und...</strong></th>
        <th><strong>...rechte Teilbaum zu hoch und...</strong></th>
        </tr>
        </thead>
        <tbody>
        <tr>
        <td><strong>...davon der rechte Teilbaum höher:</strong></td>
        <td><a href="#links-rechts-rotation">Links-Rechts-Rotation</a></td>
        <td><a href="#links-rotation">Links-Rotation</a></td>
        </tr>
        <tr>
        <td><strong>...davon der linke Teilbaum höher:</strong></td>
        <td><a href="#rechts-rotation">Rechts-Rotation</a></td>
        <td><a href="#rechts-links-rotation">Rechts-Links-Rotation</a></td>
        </tr>
        </tbody>
        </table>
        <h3>Einfachrotationen</h3>
        <p>Einfachrotationen werden durchgeführt, wenn der <strong>äußere Teilbaum</strong> zu hoch ist.</p>
        <h4>Links-Rotation</h4>
        <p>Das innere Kindelement wird umgehängt.</p>
        <h4>Rechts-Rotation</h4>
        <p>Das innere Kindelement wird umgehängt.</p>
        <h3>Doppelrotationen</h3>
        <p>Doppelrotationen werden durchgeführt, wenn der <strong>innere Teilbaum</strong> zu hoch ist. Sie bestehen aus <strong>zwei <a href="#einfachrotationen">Einfachrotationen</a></strong>, was auch algorithmisch so umsetzbar ist.</p>
        <p>Doppelrotationen rotieren <strong>zuerst einen Teilbaum</strong>, dann sich selbst.</p>
        <h4>Rechts-Links-Rotation</h4>
        <p>Es erfolgt eine <a href="#rechts-rotation">Rechts-Rotation</a> am rechten Teilbaum mit anschließender <a href="#links-rotation">Links-Rotation</a> am Element.</p>
        <h4>Links-Rechts-Rotation</h4>
        <p>Es erfolgt eine <a href="#links-rotation">Links-Rotation</a> am rechten Teilbaum mit anschließender <a href="#rechts-rotation">Rechts-Rotation</a> am Element.</p>
        HTML;

        $this->assertMarkdown($expected, $markdown);
    }
}
