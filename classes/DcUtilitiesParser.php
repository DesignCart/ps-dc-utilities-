<?php
/**
 * Design Cart Utilities — Shortcode parser.
 *
 * Parses {dc-tab}, {dc-accordion}, {dc-featureds} shortcodes
 * and converts them to semantic HTML.
 *
 * @author    Paweł Nosko
 * @company   Design Cart
 * @website   https://www.designcart.pl
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

class DcUtilitiesParser
{
    /** @var bool */
    public static $assetsNeeded = false;

    /**
     * Process all shortcodes in given content string.
     */
    public function processContent(string $content): string
    {
        if ($content === '') {
            return $content;
        }

        // Tylko nasze shortcode'y — nie ruszaj np. {dcgallery}
        if (!$this->containsOurShortcodes($content)) {
            return $content;
        }

        $original = $content;

        try {
            // TinyMCE często tnie shortcode'y tagami <code> — to psuje HTML i font na stronie
            $content = $this->sanitizeEditorNoise($content);
            $content = $this->parseFeatureds($content);
            $content = $this->parseTabs($content);
            $content = $this->parseAccordions($content);
            // Domknij ewentualne śmieci po parsowaniu
            $content = $this->stripOrphanCodeAroundUtilities($content);
        } catch (Throwable $e) {
            return $original;
        }

        return $content;
    }

    private function containsOurShortcodes(string $content): bool
    {
        return (bool) preg_match(
            '/\{\s*\/?\s*dc-(?:tab|accordion|featureds|featured)\b/i',
            $content
        );
    }

    /* ═══════════════════════════════════════════════════════
     *  TAB
     * ═══════════════════════════════════════════════════════ */
    private function parseTabs(string $content): string
    {
        if (stripos($content, '{dc-tab}') === false && stripos($content, '{ dc-tab}') === false && stripos($content, '{ dc-tab }') === false) {
            return $content;
        }

        $pattern = '/\{\s*dc-tab\s*\}(.*?)\{\s*\/dc-tab\s*\}/is';

        return (string) preg_replace_callback($pattern, function ($m) {
            self::$assetsNeeded = true;
            return $this->renderTab($m[1]);
        }, $content);
    }

    private function renderTab(string $inner): string
    {
        // Extract menus
        preg_match_all('/\{\s*dc-tab-menu\s*\}(.*?)\{\s*\/dc-tab-menu\s*\}/is', $inner, $menus);
        // Extract bodies
        preg_match_all('/\{\s*dc-tab-body\s*\}(.*?)\{\s*\/dc-tab-body\s*\}/is', $inner, $bodies);

        if (empty($menus[1])) {
            return '';
        }

        $settings = $this->getSettings();
        $id = 'dc-tab-' . mt_rand(1000, 99999);

        $html = '<div class="dc-ut-tab" id="' . $id . '" style="'
            . '--dc-ut-tab-menu-bg:' . $settings['tab_menu_bg'] . ';'
            . '--dc-ut-tab-menu-active-bg:' . $settings['tab_menu_active_bg'] . ';'
            . '--dc-ut-tab-menu-border:' . $settings['tab_menu_border'] . ';'
            . '--dc-ut-tab-body-bg:' . $settings['tab_body_bg'] . ';'
            . '--dc-ut-tab-body-border:' . $settings['tab_body_border'] . ';'
            . '--dc-ut-tab-radius:' . $settings['tab_border_radius'] . 'px;'
            . $settings['tab_menu_vars']
            . $settings['tab_body_vars']
            . '">';

        // Nav
        $html .= '<div class="dc-ut-tab-nav" role="tablist">';
        foreach ($menus[1] as $i => $label) {
            $tabId = $id . '-t' . $i;
            $panelId = $id . '-p' . $i;
            $active = $i === 0 ? ' is-active' : '';
            $html .= '<button type="button" class="dc-ut-tab-btn' . $active . '" role="tab"'
                . ' aria-selected="' . ($i === 0 ? 'true' : 'false') . '"'
                . ' aria-controls="' . $panelId . '" id="' . $tabId . '"'
                . ' style="' . $settings['tab_menu_style'] . '"'
                . '>' . $this->cleanShortcodeText($label) . '</button>';
        }
        $html .= '</div>';

        // Panels
        foreach ($bodies[1] as $i => $body) {
            $tabId = $id . '-t' . $i;
            $panelId = $id . '-p' . $i;
            $hidden = $i === 0 ? '' : ' hidden';
            $html .= '<div class="dc-ut-tab-panel" role="tabpanel" id="' . $panelId . '"'
                . ' aria-labelledby="' . $tabId . '"'
                . ' style="' . $settings['tab_body_style'] . '"'
                . $hidden . '>' . $this->cleanShortcodeText($body) . '</div>';
        }

        $html .= '</div>';

        return $html;
    }

    /* ═══════════════════════════════════════════════════════
     *  ACCORDION
     * ═══════════════════════════════════════════════════════ */
    private function parseAccordions(string $content): string
    {
        if (stripos($content, '{dc-accordion}') === false && stripos($content, '{ dc-accordion}') === false && stripos($content, '{ dc-accordion }') === false) {
            return $content;
        }

        $pattern = '/\{\s*dc-accordion\s*\}(.*?)\{\s*\/dc-accordion\s*\}/is';

        return (string) preg_replace_callback($pattern, function ($m) {
            self::$assetsNeeded = true;
            return $this->renderAccordion($m[1]);
        }, $content);
    }

    private function renderAccordion(string $inner): string
    {
        preg_match_all('/\{\s*dc-accordion-header(?:\s+([^}]*))?\s*\}(.*?)\{\s*\/dc-accordion-header\s*\}/is', $inner, $headers);
        preg_match_all('/\{\s*dc-accordion-body\s*\}(.*?)\{\s*\/dc-accordion-?\s*body\s*\}/is', $inner, $bodies);

        if (empty($headers[2])) {
            return '';
        }

        $settings = $this->getSettings();
        $id = 'dc-acc-' . mt_rand(1000, 99999);

        $html = '<div class="dc-ut-accordion" id="' . $id . '"'
            . ' data-dc-ut-single-open="' . ($settings['acc_single_open'] ? '1' : '0') . '"'
            . ' data-dc-ut-first-open="' . ($settings['acc_first_open'] ? '1' : '0') . '"'
            . ' style="'
            . '--dc-ut-acc-header-bg:' . $settings['acc_header_bg'] . ';'
            . '--dc-ut-acc-header-border:' . $settings['acc_header_border'] . ';'
            . '--dc-ut-acc-body-bg:' . $settings['acc_body_bg'] . ';'
            . '--dc-ut-acc-body-border:' . $settings['acc_body_border'] . ';'
            . '--dc-ut-acc-radius:' . $settings['acc_border_radius'] . 'px;'
            . $settings['acc_header_vars']
            . $settings['acc_body_vars']
            . '">';

        foreach ($headers[2] as $i => $headerText) {
            $attrs = $this->parseAttributes($headers[1][$i] ?? '');
            $tag = $this->resolveHeadingTag($attrs['h'] ?? '3');
            $bodyContent = $bodies[1][$i] ?? '';
            $isFirst = $i === 0;
            $openClass = ($settings['acc_first_open'] && $isFirst) ? ' is-open' : '';

            $html .= '<div class="dc-ut-accordion-item' . $openClass . '">';
            $html .= '<button type="button" class="dc-ut-accordion-header" aria-expanded="'
                . ($openClass ? 'true' : 'false') . '">';
            // Inline + !important — CCC motywu / .rich-text h2 nie mogą przebić rozmiaru czcionki
            $html .= '<' . $tag . ' class="dc-ut-accordion-title" style="' . $settings['acc_header_style'] . '">'
                . $this->cleanShortcodeText($headerText) . '</' . $tag . '>';
            $html .= '<svg class="dc-ut-accordion-arrow" width="12" height="8" viewBox="0 0 12 8" fill="none"><path d="M1 1.5L6 6.5L11 1.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
            $html .= '</button>';
            // 3 warstwy: body (collapse) → inner (overflow) → panel (padding/border)
            // Padding NIE może być na warstwie zwijanej — powoduje „wyciek” treści i podkreślenie.
            $html .= '<div class="dc-ut-accordion-body">'
                . '<div class="dc-ut-accordion-body-inner">'
                . '<div class="dc-ut-accordion-body-panel" style="' . $settings['acc_body_style'] . '">'
                . $this->cleanShortcodeText($bodyContent)
                . '</div></div></div>';
            $html .= '</div>';
        }

        $html .= '</div>';

        return $html;
    }

    /* ═══════════════════════════════════════════════════════
     *  FEATUREDS
     * ═══════════════════════════════════════════════════════ */
    private function parseFeatureds(string $content): string
    {
        if (stripos($content, '{dc-featureds') === false && stripos($content, '{ dc-featureds') === false) {
            return $content;
        }

        $pattern = '/\{\s*dc-featureds(?:\s+([^}]*))?\s*\}(.*?)\{\s*\/dc-featureds\s*\}/is';

        return (string) preg_replace_callback($pattern, function ($m) {
            self::$assetsNeeded = true;
            return $this->renderFeatureds($m[1] ?? '', $m[2]);
        }, $content);
    }

    private function renderFeatureds(string $attrsRaw, string $inner): string
    {
        $attrs = $this->parseAttributes($attrsRaw);
        $settings = $this->getSettings();

        $cols = (int) ($attrs['cols'] ?? $settings['feat_columns']);
        if ($cols < 1 || $cols > 6) {
            $cols = (int) $settings['feat_columns'];
        }

        // Parse individual featured items (depth-aware — inner { /dc-featured } for icon)
        $items = $this->extractNestedBlocks($inner, 'dc-featured');

        // WAŻNE: nigdy nie zwracaj pustego stringa — kasowałoby zagnieżdżone tab/accordion
        if (empty($items)) {
            return $inner;
        }

        $id = 'dc-feat-' . mt_rand(1000, 99999);

        $html = '<div class="dc-ut-featureds" id="' . $id . '" style="'
            . '--dc-ut-feat-cols:' . $cols . ';'
            . '--dc-ut-feat-box-bg:' . $settings['feat_box_bg'] . ';'
            . '--dc-ut-feat-box-border:' . $settings['feat_box_border'] . ';'
            . '--dc-ut-feat-box-radius:' . $settings['feat_box_border_radius'] . 'px;'
            . $settings['feat_header_vars']
            . $settings['feat_body_vars']
            . '">';

        foreach ($items as $itemContent) {
            $html .= $this->renderFeaturedItem($itemContent, $settings);
        }

        $html .= '</div>';

        return $html;
    }

    private function renderFeaturedItem(string $inner, array $settings): string
    {
        $headerAlign = '';
        $bodyAlign = '';
        $btnAlign = '';

        // Header
        $header = '';
        if (preg_match('/\{\s*dc-featured-header(?:\s+([^}]*))?\s*\}(.*?)\{\s*\/dc-featured-header\s*\}/is', $inner, $hMatch)) {
            $hAttrs = $this->parseAttributes($hMatch[1] ?? '');
            $tag = $this->resolveHeadingTag($hAttrs['h'] ?? '3');
            $headerAlign = $this->normalizeAlign($hAttrs['align'] ?? '');
            $alignClass = $headerAlign !== '' ? ' dc-ut-align-' . $headerAlign : '';
            $header = '<' . $tag . ' class="dc-ut-featured-title' . $alignClass . '" style="' . $settings['feat_header_style'] . '">'
                . $this->cleanShortcodeText($hMatch[2]) . '</' . $tag . '>';
        }

        // Body
        $body = '';
        if (preg_match('/\{\s*dc-featured-body(?:\s+([^}]*))?\s*\}(.*?)\{\s*\/dc-featured-body\s*\}/is', $inner, $bMatch)) {
            $bAttrs = $this->parseAttributes($bMatch[1] ?? '');
            $bodyAlign = $this->normalizeAlign($bAttrs['align'] ?? '');
            $alignClass = $bodyAlign !== '' ? ' dc-ut-align-' . $bodyAlign : '';
            $body = '<div class="dc-ut-featured-body' . $alignClass . '" style="' . $settings['feat_body_style'] . '">'
                . $this->cleanShortcodeText($bMatch[2]) . '</div>';
        }

        // Button
        $btn = '';
        if (preg_match('/\{\s*dc-featured-btn(?:\s+([^}]*))?\s*\}(.*?)\{\s*\/dc-featured-btn\s*\}/is', $inner, $btnMatch)) {
            $btnAttrs = $this->parseAttributes($btnMatch[1] ?? '');
            $href = $btnAttrs['href'] ?? '#';
            $btnAlign = $this->normalizeAlign($btnAttrs['align'] ?? '');
            $alignClass = $btnAlign !== '' ? ' dc-ut-align-' . $btnAlign : '';
            $btn = '<a href="' . htmlspecialchars($href, ENT_QUOTES, 'UTF-8') . '" class="dc-ut-featured-btn' . $alignClass . '">'
                . $this->cleanShortcodeText($btnMatch[2]) . '</a>';
        }

        $iconData = $this->parseFeaturedIcon($inner);
        $iconPos = $iconData['pos'];
        $iconHtml = $iconData['html'];

        $content = '<div class="dc-ut-featured-content">' . $header . $body . $btn . '</div>';

        return '<div class="dc-ut-featured-item dc-ut-featured-item--icon-' . htmlspecialchars($iconPos, ENT_QUOTES, 'UTF-8') . '">'
            . $iconHtml
            . $content
            . '</div>';
    }

    /**
     * @return array{html: string, pos: string}
     */
    private function parseFeaturedIcon(string $inner): array
    {
        if (preg_match('/\{\s*dc-featured-icon(?:\s+([^}]*))?\s*\}(.*?)\{\s*\/dc-featured-icon\s*\}/is', $inner, $m)) {
            return $this->buildFeaturedIconHtml($m[1] ?? '', trim($m[2]));
        }

        // Ikona: { dc-featured icon="top" align="center" src="..." }…{ /dc-featured }
        if (preg_match('/\{\s*dc-featured(?![a-z0-9_-])\s+([^}]+)\}(.*?)\{\s*\/dc-featured\s*\}/is', $inner, $m)) {
            return $this->buildFeaturedIconHtml($m[1], trim($m[2]));
        }

        return ['html' => '', 'pos' => 'top'];
    }

    /**
     * @return array{html: string, pos: string}
     */
    private function buildFeaturedIconHtml(string $attrsRaw, string $innerHtml): array
    {
        $attrs = $this->parseAttributes($attrsRaw);
        $iconSrc = $attrs['src'] ?? '';
        $iconPos = Tools::strtolower(trim((string) ($attrs['icon'] ?? 'top')));
        if (!in_array($iconPos, ['left', 'top', 'right'], true)) {
            $iconPos = 'top';
        }

        // align TYLKO z tagu ikony: { dc-featured icon="top" align="center" ... }
        $align = $this->normalizeAlign($attrs['align'] ?? '');
        $alignClass = $align !== '' ? ' dc-ut-align-' . $align : '';

        $width = $this->normalizeIconWidth($attrs['width'] ?? '');
        $wrapStyle = $this->buildIconWrapInlineStyle($width, $align, $iconPos);
        $imgStyle = $this->buildIconImgInlineStyle($width);

        $posClass = htmlspecialchars($iconPos, ENT_QUOTES, 'UTF-8');
        $html = '';

        if ($iconSrc !== '') {
            $html = '<div class="dc-ut-featured-icon-wrap dc-ut-featured-icon-wrap--' . $posClass . $alignClass . '" style="' . $wrapStyle . '">'
                . '<img src="' . htmlspecialchars($iconSrc, ENT_QUOTES, 'UTF-8') . '" class="dc-ut-featured-icon" alt="" loading="lazy" style="' . $imgStyle . '">'
                . '</div>';
        } elseif ($innerHtml !== '') {
            $html = '<div class="dc-ut-featured-icon-wrap dc-ut-featured-icon-wrap--' . $posClass . $alignClass . '" style="' . $wrapStyle . '">'
                . '<div class="dc-ut-featured-icon" style="' . $imgStyle . '">' . $innerHtml . '</div>'
                . '</div>';
        }

        return ['html' => $html, 'pos' => $iconPos];
    }

    private function buildIconWrapInlineStyle(int $width, string $align, string $iconPos): string
    {
        $justify = 'flex-start';
        if ($align === 'center') {
            $justify = 'center';
        } elseif ($align === 'right') {
            $justify = 'flex-end';
        }

        $parts = [
            'display:flex !important',
            'flex-shrink:0 !important',
            'justify-content:' . $justify . ' !important',
        ];

        if ($iconPos === 'top') {
            $parts[] = 'width:100% !important';
        }

        if ($width > 0) {
            $parts[] = '--dc-ut-feat-icon-width:' . $width . 'px !important';
        }

        return implode(';', $parts);
    }

    private function buildIconImgInlineStyle(int $width): string
    {
        $w = $width > 0 ? $width : 48;

        return 'width:' . $w . 'px !important;max-width:' . $w . 'px !important;height:auto !important;display:block !important;flex:0 0 auto !important';
    }

    private function normalizeAlign(string $align): string
    {
        $align = Tools::strtolower(trim($align));

        return in_array($align, ['left', 'center', 'right'], true) ? $align : '';
    }

    private function normalizeIconWidth($value): int
    {
        if ($value === '' || $value === null) {
            return 0;
        }

        $n = (int) preg_replace('/[^0-9]/', '', (string) $value);

        return max(0, min(400, $n));
    }

    /**
     * Extract blocks with nested same-tag support.
     * Outer opener: { dc-featured } (bez atrybutów).
     * Tag name must not be a prefix of another tag (dc-featureds, dc-featured-header…).
     *
     * @return string[]
     */
    private function extractNestedBlocks(string $content, string $tag): array
    {
        $blocks = [];
        $tagQuoted = preg_quote($tag, '/');
        // Negative lookahead: nie łap dc-featureds / dc-featured-header / dc-featured-body / dc-featured-btn
        $tokenPattern = '/\{\s*(\/?)\s*' . $tagQuoted . '(?![a-z0-9_-])(?:\s+([^}]*))?\s*\}/i';
        $openPattern = '/\{\s*' . $tagQuoted . '(?![a-z0-9_-])\s*\}/i';
        $offset = 0;
        $len = strlen($content);

        while ($offset < $len) {
            if (!preg_match($openPattern, $content, $openMatch, PREG_OFFSET_CAPTURE, $offset)) {
                break;
            }

            $contentStart = $openMatch[0][1] + strlen($openMatch[0][0]);
            $depth = 1;
            $pos = $contentStart;
            $closed = false;

            while ($depth > 0 && $pos < $len) {
                if (!preg_match($tokenPattern, $content, $m, PREG_OFFSET_CAPTURE, $pos)) {
                    break;
                }

                $isClose = ($m[1][0] ?? '') === '/';
                if ($isClose) {
                    --$depth;
                    if ($depth === 0) {
                        $blocks[] = substr($content, $contentStart, $m[0][1] - $contentStart);
                        $offset = $m[0][1] + strlen($m[0][0]);
                        $closed = true;
                        break;
                    }
                } else {
                    ++$depth;
                }

                $pos = $m[0][1] + strlen($m[0][0]);
            }

            if (!$closed) {
                // Nie znaleziono zamknięcia — nie zjadaj dalszej treści
                break;
            }
        }

        return $blocks;
    }

    /* ═══════════════════════════════════════════════════════
     *  HELPERS
     * ═══════════════════════════════════════════════════════ */

    private function unwrapShortcodeWrappers(string $content): string
    {
        return $this->sanitizeEditorNoise($content);
    }

    /**
     * TinyMCE / artykuły często owijają shortcode w <pre><code>…</code></pre>
     * albo tną je tagami <code> w środku. Wywalamy te tagi zanim cokolwiek parsujemy.
     */
    private function sanitizeEditorNoise(string $content): string
    {
        // 0) TinyMCE owija każdą linię shortcode w <p> — przywróć entery
        $content = $this->normalizeEditorParagraphBreaks($content);

        // 1) Całe bloki <pre>…</pre> / <code>…</code> zawierające nasze shortcode → zostaw tylko wnętrze
        $content = $this->unwrapPreCodeBlocksContainingShortcodes($content);

        // 2) Wyczyść artefakty wewnątrz naszych bloków shortcode
        $blockTags = ['dc-featureds', 'dc-tab', 'dc-accordion'];
        foreach ($blockTags as $tag) {
            $tagQ = preg_quote($tag, '/');
            $content = (string) preg_replace_callback(
                '/\{\s*' . $tagQ . '(?:\s+[^}]*)?\s*\}(.*?)\{\s*\/\s*' . $tagQ . '\s*\}/is',
                function (array $m) {
                    return $this->stripEditorTagsFromShortcodeChunk($m[0]);
                },
                $content
            );
        }

        // 3) Osierocone <code>/<pre> tuż przed/po shortcode
        $content = (string) preg_replace(
            '/(?:<\/?(?:code|pre)(?:\s[^>]*)?>\s*)+(?=\{\s*(?:\/\s*)?dc-(?:tab|accordion|featureds|featured))/iu',
            '',
            $content
        );
        $content = (string) preg_replace(
            '/(?<=\})\s*(?:<\/?(?:code|pre)(?:\s[^>]*)?>\s*)+/iu',
            '',
            $content
        );

        return $content;
    }

    /**
     * TinyMCE skleja shortcode w jedną linię — każdy <p>…</p> zamieniamy na enter.
     * Nie ruszamy <p> z listami, tabelami itp. wewnątrz dc-tab-body / dc-accordion-body.
     */
    private function normalizeEditorParagraphBreaks(string $content): string
    {
        if (!preg_match('/\{\s*\/?\s*dc-(?:tab|accordion|featureds|featured)\b/i', $content)) {
            return $content;
        }

        $content = (string) preg_replace_callback(
            '/<p(?:\s[^>]*)?>\s*(.*?)\s*<\/p>/is',
            function (array $m) {
                $inner = trim(str_replace("\xc2\xa0", ' ', $m[1]));
                if ($inner === '') {
                    return "\n";
                }
                // Prawdziwy HTML (lista, tabela, obraz) — zostaw
                if (preg_match('/<(?:ul|ol|table|img|div|h[1-6]|blockquote|iframe)\b/i', $inner)) {
                    return $m[0];
                }
                // Shortcode lub zwykła linia tekstu między tagami
                return "\n" . $inner . "\n";
            },
            $content
        );

        $content = preg_replace("/\n{3,}/", "\n\n", $content) ?? $content;

        return $content;
    }

    /**
     * Jeśli shortcode siedzi w <pre> lub <code> — wywal te tagi, zostaw treść.
     * Obsługuje zagnieżdżenie <pre><code>…</code></pre> oraz pojedyncze <code>…</code>.
     */
    private function unwrapPreCodeBlocksContainingShortcodes(string $content): string
    {
        $shortcodeHint = 'dc-(?:tab|accordion|featureds|featured)\b';

        // <pre ...> ... </pre> zawierające shortcode
        $content = (string) preg_replace_callback(
            '/<pre(?:\s[^>]*)?>\s*(.*?)\s*<\/pre>/is',
            function (array $m) use ($shortcodeHint) {
                if (!preg_match('/\{\s*(?:\/\s*)?' . $shortcodeHint . '/i', $m[1])) {
                    return $m[0];
                }
                $inner = $m[1];
                // Zdejmij ewentualne wewnętrzne <code>
                $inner = preg_replace('/^<code(?:\s[^>]*)?>\s*/iu', '', $inner) ?? $inner;
                $inner = preg_replace('/\s*<\/code>$/iu', '', $inner) ?? $inner;
                $inner = $this->stripEditorTagsFromShortcodeChunk($inner);

                return "\n" . $inner . "\n";
            },
            $content
        );

        // Samodzielne <code>...</code> zawierające shortcode (nie w pre — już obsłużone)
        $content = (string) preg_replace_callback(
            '/<code(?:\s[^>]*)?>\s*(.*?)\s*<\/code>/is',
            function (array $m) use ($shortcodeHint) {
                if (!preg_match('/\{\s*(?:\/\s*)?' . $shortcodeHint . '/i', $m[1])) {
                    return $m[0];
                }

                return $this->stripEditorTagsFromShortcodeChunk($m[1]);
            },
            $content
        );

        return $content;
    }

    private function stripEditorTagsFromShortcodeChunk(string $chunk): string
    {
        // Wywal WSZYSTKIE pozostałe code/pre w chunku (także rozcięte w środku atrybutów)
        $chunk = preg_replace('/<\/?(?:code|pre)(?:\s[^>]*)?>/iu', '', $chunk) ?? $chunk;
        $chunk = preg_replace('/<br\s*\/?>/iu', "\n", $chunk) ?? $chunk;
        $chunk = preg_replace('/<\/?p(?:\s[^>]*)?>/iu', "\n", $chunk) ?? $chunk;
        $chunk = preg_replace('/<\/?span(?:\s[^>]*)?>/iu', '', $chunk) ?? $chunk;
        // Sklej rozcięte atrybuty: src="x" \n width="50"
        $chunk = preg_replace('/"\s+(?=[a-z]+=)/iu', '" ', $chunk) ?? $chunk;

        return $chunk;
    }

    private function stripOrphanCodeAroundUtilities(string $content): string
    {
        $content = (string) preg_replace(
            '/(?:<\/?(?:code|pre)(?:\s[^>]*)?>\s*)+(?=<div class="dc-ut-)/iu',
            '',
            $content
        );
        $content = (string) preg_replace(
            '/(?<=<\/div>)\s*(?:<\/?(?:code|pre)(?:\s[^>]*)?>\s*)+/iu',
            '',
            $content
        );

        return $content;
    }

    /**
     * Czyści tekst z wnętrza shortcode (bez wycinania bezpiecznego HTML jak <img> w body).
     * Dla tytułów/btn — strip tagów edytora; dla body zostaw img/strong/em/a/br/ul/ol/li/p.
     */
    private function cleanShortcodeText(string $text, bool $allowHtml = true): string
    {
        $text = preg_replace('/<\/?(?:code|pre)(?:\s[^>]*)?>/iu', '', $text) ?? $text;
        $text = preg_replace('/<\/?span(?:\s[^>]*)?>/iu', '', $text) ?? $text;

        if (!$allowHtml) {
            $text = strip_tags($text);
        } else {
            // Zostaw podstawowy HTML, wyrzuć śmieci edytora
            $text = preg_replace('/<\/?(?:font|div)(?:\s[^>]*)?>/iu', '', $text) ?? $text;
        }

        return trim($text);
    }

    private function parseAttributes(string $str): array
    {
        $attrs = [];
        // Najpierw usuń artefakty TinyMCE z ciągu atrybutów
        $str = preg_replace('/<\/?(?:code|pre|span|p|br)(?:\s[^>]*)?\s*\/?>/iu', ' ', $str) ?? $str;
        $str = html_entity_decode($str, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $str = trim($str);
        if ($str === '') {
            return $attrs;
        }

        $regex = '/([a-zA-Z0-9_-]+)\s*=\s*[\'"""\x{201C}\x{201D}]([^\'"""\x{201C}\x{201D}]*)[\'"""\x{201C}\x{201D}]/u';
        if (preg_match_all($regex, $str, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $attrs[Tools::strtolower(trim($match[1]))] = trim($match[2]);
            }
        }

        return $attrs;
    }

    private function resolveHeadingTag(string $level): string
    {
        $n = (int) $level;
        if ($n >= 1 && $n <= 6) {
            return 'h' . $n;
        }

        return 'h3';
    }

    private ?array $settingsCache = null;

    private function getSettings(): array
    {
        if ($this->settingsCache !== null) {
            return $this->settingsCache;
        }

        $this->settingsCache = [
            'acc_header_bg' => (string) Configuration::get(DcUtilitiesSettings::ACC_HEADER_BG) ?: '#f8fafc',
            'acc_header_border' => (string) Configuration::get(DcUtilitiesSettings::ACC_HEADER_BORDER) ?: '#d1d5db',
            'acc_body_bg' => (string) Configuration::get(DcUtilitiesSettings::ACC_BODY_BG) ?: '#ffffff',
            'acc_body_border' => (string) Configuration::get(DcUtilitiesSettings::ACC_BODY_BORDER) ?: '#e5e7eb',
            'acc_border_radius' => (int) Configuration::get(DcUtilitiesSettings::ACC_BORDER_RADIUS) ?: 12,
            'acc_single_open' => (bool) Configuration::get(DcUtilitiesSettings::ACC_SINGLE_OPEN),
            'acc_first_open' => (bool) Configuration::get(DcUtilitiesSettings::ACC_FIRST_OPEN),
            'acc_header_vars' => DcUtilitiesSettings::buildTypographyCssVars('--dc-ut-acc-header', DcUtilitiesSettings::getTypography('acc_header')),
            'acc_body_vars' => DcUtilitiesSettings::buildTypographyCssVars('--dc-ut-acc-body', DcUtilitiesSettings::getTypography('acc_body')),
            'acc_header_style' => DcUtilitiesSettings::buildTypographyStyle(DcUtilitiesSettings::getTypography('acc_header')),
            'acc_body_style' => DcUtilitiesSettings::buildTypographyStyle(DcUtilitiesSettings::getTypography('acc_body')),
            'tab_menu_bg' => (string) Configuration::get(DcUtilitiesSettings::TAB_MENU_BG) ?: '#f3f4f6',
            'tab_menu_active_bg' => (string) Configuration::get(DcUtilitiesSettings::TAB_MENU_ACTIVE_BG) ?: '#ffffff',
            'tab_menu_border' => (string) Configuration::get(DcUtilitiesSettings::TAB_MENU_BORDER) ?: '#d1d5db',
            'tab_body_bg' => (string) Configuration::get(DcUtilitiesSettings::TAB_BODY_BG) ?: '#ffffff',
            'tab_body_border' => (string) Configuration::get(DcUtilitiesSettings::TAB_BODY_BORDER) ?: '#e5e7eb',
            'tab_border_radius' => (int) Configuration::get(DcUtilitiesSettings::TAB_BORDER_RADIUS) ?: 12,
            'tab_menu_vars' => DcUtilitiesSettings::buildTypographyCssVars('--dc-ut-tab-menu', DcUtilitiesSettings::getTypography('tab_menu')),
            'tab_body_vars' => DcUtilitiesSettings::buildTypographyCssVars('--dc-ut-tab-body', DcUtilitiesSettings::getTypography('tab_body')),
            'tab_menu_style' => DcUtilitiesSettings::buildTypographyStyle(DcUtilitiesSettings::getTypography('tab_menu')),
            'tab_body_style' => DcUtilitiesSettings::buildTypographyStyle(DcUtilitiesSettings::getTypography('tab_body')),
            'feat_box_bg' => (string) Configuration::get(DcUtilitiesSettings::FEAT_BOX_BG) ?: '#ffffff',
            'feat_box_border' => (string) Configuration::get(DcUtilitiesSettings::FEAT_BOX_BORDER) ?: '#e5e7eb',
            'feat_box_border_radius' => (int) Configuration::get(DcUtilitiesSettings::FEAT_BOX_BORDER_RADIUS) ?: 8,
            'feat_columns' => (int) Configuration::get(DcUtilitiesSettings::FEAT_COLUMNS) ?: 4,
            'feat_header_vars' => DcUtilitiesSettings::buildTypographyCssVars('--dc-ut-feat-header', DcUtilitiesSettings::getTypography('feat_header')),
            'feat_body_vars' => DcUtilitiesSettings::buildTypographyCssVars('--dc-ut-feat-body', DcUtilitiesSettings::getTypography('feat_body')),
            'feat_header_style' => DcUtilitiesSettings::buildTypographyStyle(DcUtilitiesSettings::getTypography('feat_header')),
            'feat_body_style' => DcUtilitiesSettings::buildTypographyStyle(DcUtilitiesSettings::getTypography('feat_body')),
        ];

        return $this->settingsCache;
    }
}
