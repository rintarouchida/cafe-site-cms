<?php

namespace App\Services;

use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

/**
 * お知らせ本文を、要件で決めた装飾だけに絞る。許可していない要素は中身ごと取り除く。
 */
class PostBodySanitizer
{
    private HtmlSanitizer $sanitizer;

    public function __construct()
    {
        $config = (new HtmlSanitizerConfig)
            ->allowElement('a', ['href'])
            ->allowLinkSchemes(['http', 'https', 'mailto', 'tel'])
            ->forceAttribute('a', 'rel', 'noopener noreferrer')
            // 長さは入力検証で確かめる。ここで黙って切り詰めない
            ->withMaxInputLength(-1);

        foreach (['h2', 'h3', 'p', 'br', 'strong', 'ul', 'ol', 'li', 'blockquote'] as $element) {
            $config = $config->allowElement($element);
        }

        // デモでは、宣伝への悪用を防ぐためリンクを外し、文字だけを残す
        if (config('app.demo')) {
            $config = $config->blockElement('a');
        }

        $this->sanitizer = new HtmlSanitizer($config);
    }

    public function sanitize(string $html): string
    {
        return trim($this->sanitizer->sanitize($html));
    }
}
