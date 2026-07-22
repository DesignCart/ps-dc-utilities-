<?php
/**
 * Design Cart Utilities — Settings helper.
 *
 * @author    Paweł Nosko
 * @company   Design Cart
 * @website   https://www.designcart.pl
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

class DcUtilitiesSettings
{
    /* ─── Accordion ─── */
    public const ACC_HEADER_BG = 'DC_UT_ACC_HEADER_BG';
    public const ACC_HEADER_BORDER = 'DC_UT_ACC_HEADER_BORDER';
    public const ACC_BODY_BG = 'DC_UT_ACC_BODY_BG';
    public const ACC_BODY_BORDER = 'DC_UT_ACC_BODY_BORDER';
    public const ACC_BORDER_RADIUS = 'DC_UT_ACC_BORDER_RADIUS';
    public const ACC_SINGLE_OPEN = 'DC_UT_ACC_SINGLE_OPEN';
    public const ACC_FIRST_OPEN = 'DC_UT_ACC_FIRST_OPEN';

    /* ─── Tab ─── */
    public const TAB_MENU_BG = 'DC_UT_TAB_MENU_BG';
    public const TAB_MENU_ACTIVE_BG = 'DC_UT_TAB_MENU_ACTIVE_BG';
    public const TAB_MENU_BORDER = 'DC_UT_TAB_MENU_BORDER';
    public const TAB_BODY_BG = 'DC_UT_TAB_BODY_BG';
    public const TAB_BODY_BORDER = 'DC_UT_TAB_BODY_BORDER';
    public const TAB_BORDER_RADIUS = 'DC_UT_TAB_BORDER_RADIUS';

    /* ─── Featureds ─── */
    public const FEAT_BOX_BG = 'DC_UT_FEAT_BOX_BG';
    public const FEAT_BOX_BORDER = 'DC_UT_FEAT_BOX_BORDER';
    public const FEAT_BOX_BORDER_RADIUS = 'DC_UT_FEAT_BOX_BORDER_RADIUS';
    public const FEAT_COLUMNS = 'DC_UT_FEAT_COLUMNS';

    /** @var string[] */
    public const TYPO_KEYS = [
        'acc_header',
        'acc_body',
        'tab_menu',
        'tab_body',
        'feat_header',
        'feat_body',
    ];

    /** @var string[] */
    public const ALL_KEYS = [
        self::ACC_HEADER_BG,
        self::ACC_HEADER_BORDER,
        self::ACC_BODY_BG,
        self::ACC_BODY_BORDER,
        self::ACC_BORDER_RADIUS,
        self::ACC_SINGLE_OPEN,
        self::ACC_FIRST_OPEN,
        self::TAB_MENU_BG,
        self::TAB_MENU_ACTIVE_BG,
        self::TAB_MENU_BORDER,
        self::TAB_BODY_BG,
        self::TAB_BODY_BORDER,
        self::TAB_BORDER_RADIUS,
        self::FEAT_BOX_BG,
        self::FEAT_BOX_BORDER,
        self::FEAT_BOX_BORDER_RADIUS,
        self::FEAT_COLUMNS,
    ];

    public static function getDefaults(): array
    {
        return [
            self::ACC_HEADER_BG => '#f8fafc',
            self::ACC_HEADER_BORDER => '#d1d5db',
            self::ACC_BODY_BG => '#ffffff',
            self::ACC_BODY_BORDER => '#e5e7eb',
            self::ACC_BORDER_RADIUS => 12,
            self::ACC_SINGLE_OPEN => 1,
            self::ACC_FIRST_OPEN => 0,
            self::TAB_MENU_BG => '#f3f4f6',
            self::TAB_MENU_ACTIVE_BG => '#ffffff',
            self::TAB_MENU_BORDER => '#d1d5db',
            self::TAB_BODY_BG => '#ffffff',
            self::TAB_BODY_BORDER => '#e5e7eb',
            self::TAB_BORDER_RADIUS => 12,
            self::FEAT_BOX_BG => '#ffffff',
            self::FEAT_BOX_BORDER => '#e5e7eb',
            self::FEAT_BOX_BORDER_RADIUS => 8,
            self::FEAT_COLUMNS => 4,
        ];
    }

    public static function getTypographyConfigKey(string $key): string
    {
        return 'DC_UT_TYPO_' . Tools::strtoupper($key);
    }

    public static function getDefaultTypography(): array
    {
        return [
            'font_size' => 16,
            'font_weight' => 600,
            'color' => '#111827',
            'align' => 'left',
            'uppercase' => false,
        ];
    }

    /**
     * Domyślna typografia per utility — body nie jest pogrubione.
     */
    public static function getDefaultTypographyFor(string $key): array
    {
        $map = [
            'acc_header' => [
                'font_size' => 16,
                'font_weight' => 600,
                'color' => '#111827',
                'align' => 'left',
                'uppercase' => false,
            ],
            'acc_body' => [
                'font_size' => 15,
                'font_weight' => 400,
                'color' => '#4b5563',
                'align' => 'left',
                'uppercase' => false,
            ],
            'tab_menu' => [
                'font_size' => 15,
                'font_weight' => 600,
                'color' => '#111827',
                'align' => 'left',
                'uppercase' => false,
            ],
            'tab_body' => [
                'font_size' => 15,
                'font_weight' => 400,
                'color' => '#374151',
                'align' => 'left',
                'uppercase' => false,
            ],
            'feat_header' => [
                'font_size' => 18,
                'font_weight' => 700,
                'color' => '#111827',
                'align' => 'left',
                'uppercase' => false,
            ],
            'feat_body' => [
                'font_size' => 15,
                'font_weight' => 400,
                'color' => '#4b5563',
                'align' => 'left',
                'uppercase' => false,
            ],
        ];

        return $map[$key] ?? static::getDefaultTypography();
    }

    public static function getTypography(string $key): array
    {
        $defaults = static::getDefaultTypographyFor($key);
        $raw = (string) Configuration::get(static::getTypographyConfigKey($key));
        if ($raw === '') {
            return $defaults;
        }

        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            return $defaults;
        }

        return [
            'font_size' => max(10, min(72, (int) ($decoded['font_size'] ?? $defaults['font_size']))),
            'font_weight' => max(100, min(900, (int) ($decoded['font_weight'] ?? $defaults['font_weight']))),
            'color' => static::normalizeColor((string) ($decoded['color'] ?? $defaults['color'])),
            'align' => in_array(($decoded['align'] ?? ''), ['left', 'center', 'right'], true) ? $decoded['align'] : $defaults['align'],
            'uppercase' => !empty($decoded['uppercase']),
        ];
    }

    public static function saveTypography(string $key, array $data): bool
    {
        $defaults = static::getDefaultTypographyFor($key);
        $prepared = [
            'font_size' => max(10, min(72, (int) ($data['font_size'] ?? $defaults['font_size']))),
            'font_weight' => max(100, min(900, (int) ($data['font_weight'] ?? $defaults['font_weight']))),
            'color' => static::normalizeColor((string) ($data['color'] ?? $defaults['color']), $defaults['color']),
            'align' => in_array(($data['align'] ?? ''), ['left', 'center', 'right'], true) ? $data['align'] : $defaults['align'],
            'uppercase' => !empty($data['uppercase']),
        ];

        return (bool) Configuration::updateValue(static::getTypographyConfigKey($key), json_encode($prepared));
    }

    public static function normalizeColor(string $color, string $default = '#111827'): string
    {
        $color = trim($color);
        if (preg_match('/^#[0-9a-fA-F]{6}$/', $color) || preg_match('/^#[0-9a-fA-F]{3}$/', $color)) {
            return $color;
        }

        return $default;
    }

    public static function buildTypographyStyle(array $cfg): string
    {
        return sprintf(
            'font-size:%dpx !important;font-weight:%d !important;color:%s !important;text-align:%s !important;%s',
            (int) $cfg['font_size'],
            (int) $cfg['font_weight'],
            pSQL($cfg['color']),
            pSQL($cfg['align']),
            !empty($cfg['uppercase']) ? 'text-transform:uppercase !important;' : ''
        );
    }

    /**
     * Typografia jako CSS variables na kontenerze (jak kolory).
     * Prefiks np. --dc-ut-feat-header-font-size
     */
    public static function buildTypographyCssVars(string $prefix, array $cfg): string
    {
        $prefix = rtrim($prefix, '-');

        return sprintf(
            '%1$s-font-size:%2$dpx;%1$s-font-weight:%3$d;%1$s-color:%4$s;%1$s-align:%5$s;%1$s-transform:%6$s;',
            $prefix,
            (int) $cfg['font_size'],
            (int) $cfg['font_weight'],
            pSQL($cfg['color']),
            pSQL($cfg['align']),
            !empty($cfg['uppercase']) ? 'uppercase' : 'none'
        );
    }
}
