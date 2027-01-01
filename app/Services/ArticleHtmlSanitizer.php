<?php

namespace App\Services;

use Dom\Element;
use Dom\HTMLDocument;
use Dom\Node;
use Dom\Text;

class ArticleHtmlSanitizer
{
    /**
     * The tags the CMS editor can produce. Anything else is unwrapped to its text.
     */
    private const ALLOWED_TAGS = ['p', 'br', 'h1', 'h2', 'h3', 'strong', 'b', 'em', 'i', 'u', 's', 'ol', 'ul', 'li', 'a', 'blockquote'];

    private const DROPPED_TAGS = ['script', 'style', 'iframe', 'object', 'embed', 'template', 'svg', 'math', 'noscript'];

    public function sanitize(string $html): string
    {
        $document = HTMLDocument::createFromString('<body>'.$html.'</body>', LIBXML_NOERROR, 'UTF-8');

        $this->clean($document->body);

        return trim($document->body->innerHTML);
    }

    private function clean(Node $parent): void
    {
        foreach (iterator_to_array($parent->childNodes) as $node) {
            if ($node instanceof Text) {
                continue;
            }

            if (! $node instanceof Element || in_array(strtolower($node->localName), self::DROPPED_TAGS, true)) {
                $parent->removeChild($node);

                continue;
            }

            $this->clean($node);

            if (! in_array($node->localName, self::ALLOWED_TAGS, true)) {
                while ($node->firstChild) {
                    $parent->insertBefore($node->firstChild, $node);
                }

                $parent->removeChild($node);

                continue;
            }

            $this->stripAttributes($node);
        }
    }

    private function stripAttributes(Element $element): void
    {
        $href = $element->localName === 'a' ? trim((string) $element->getAttribute('href')) : '';

        foreach (iterator_to_array($element->attributes) as $attribute) {
            $element->removeAttribute($attribute->name);
        }

        if (preg_match('#^(https?://|mailto:|tel:)#i', $href) === 1) {
            $element->setAttribute('href', $href);
            $element->setAttribute('rel', 'noopener noreferrer');
        }
    }
}
