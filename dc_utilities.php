<?php
/**
 * Design Cart Utilities
 *
 * Shortcode-based UI components (Tabs, Accordions, Featured boxes)
 * for CMS pages, product descriptions, and category content.
 *
 * @author    Paweł Nosko
 * @company   Design Cart
 * @website   https://www.designcart.pl
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

require_once __DIR__ . '/classes/DcUtilitiesSettings.php';
require_once __DIR__ . '/classes/DcUtilitiesParser.php';

class Dc_Utilities extends Module
{
    public function __construct()
    {
        $this->name = 'dc_utilities';
        $this->tab = 'front_office_features';
        $this->version = '1.1.0';
        $this->author = 'Design Cart';
        $this->need_instance = 0;
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->l('Design Cart Utilities');
        $this->description = $this->l('Shortcode-based UI components: Tabs, Accordions, Featured boxes — działają w dowolnej treści HTML na froncie.');
        $this->ps_versions_compliancy = ['min' => '9.0.0', 'max' => _PS_VERSION_];
    }

    public function install()
    {
        return parent::install()
            && $this->installDefaultConfig()
            && $this->registerHooks();
    }

    public function enable($force_all = false)
    {
        return parent::enable($force_all) && $this->registerHooks();
    }

    public function uninstall()
    {
        return $this->removeConfig() && parent::uninstall();
    }

    /**
     * @return list<string>
     */
    private function getRequiredHooks(): array
    {
        return [
            'filterCmsContent',
            'filterCmsCategoryContent',
            'filterCategoryContent',
            'filterProductContent',
            'filterHtmlContent',
            // Globalnie: cały HTML strony (custom text, szczegóły produktu, dowolny moduł)
            'actionOutputHTMLBefore',
            'displayHeader',
            'displayBackOfficeHeader',
        ];
    }

    private function registerHooks(): bool
    {
        foreach ($this->getRequiredHooks() as $hookName) {
            if (!$this->isRegisteredInHook($hookName) && !$this->registerHook($hookName)) {
                return false;
            }
        }

        $this->upgradeTypographyDefaults();

        return true;
    }

    /**
     * Aktualizuje domyślne typografie (np. feat_body bez pogrubienia).
     */
    private function upgradeTypographyDefaults(): void
    {
        $rev = (int) Configuration::get('DC_UT_TYPO_REV');
        if ($rev >= 2) {
            return;
        }

        foreach (DcUtilitiesSettings::TYPO_KEYS as $key) {
            DcUtilitiesSettings::saveTypography($key, DcUtilitiesSettings::getDefaultTypographyFor($key));
        }
        Configuration::updateValue('DC_UT_TYPO_REV', 2);
    }

    private function installDefaultConfig(): bool
    {
        $defaults = DcUtilitiesSettings::getDefaults();
        foreach ($defaults as $key => $value) {
            Configuration::updateValue($key, $value);
        }
        foreach (DcUtilitiesSettings::TYPO_KEYS as $key) {
            DcUtilitiesSettings::saveTypography($key, DcUtilitiesSettings::getDefaultTypographyFor($key));
        }
        Configuration::updateValue('DC_UT_TYPO_REV', 2);

        return true;
    }

    private function removeConfig(): bool
    {
        foreach (DcUtilitiesSettings::ALL_KEYS as $key) {
            Configuration::deleteByName($key);
        }
        foreach (DcUtilitiesSettings::TYPO_KEYS as $key) {
            Configuration::deleteByName(DcUtilitiesSettings::getTypographyConfigKey($key));
        }
        Configuration::deleteByName('DC_UT_TYPO_REV');

        return true;
    }

    /* ─── Configuration page ─── */

    public function getContent()
    {
        $this->registerHooks();

        $output = '';

        if (Tools::isSubmit('submitDcUtSaveSettings')) {
            $output .= $this->processSaveSettings();
        }

        $this->context->controller->addCSS($this->_path . 'views/css/admin-config.css');
        $this->context->controller->addJS($this->_path . 'views/js/admin-config.js');

        $typography = [];
        foreach (DcUtilitiesSettings::TYPO_KEYS as $key) {
            $typography[$key] = DcUtilitiesSettings::getTypography($key);
        }

        $this->context->smarty->assign([
            'dc_ut_module_name' => $this->name,
            'dc_ut_token' => Tools::getAdminTokenLite('AdminModules'),
            'dc_ut_current_section' => (string) (Tools::getValue('section') ?: 'tab'),
            'dc_ut_current' => AdminController::$currentIndex . '&token=' . Tools::getAdminTokenLite('AdminModules'),
            'dc_ut_settings' => [
                'acc_header_bg' => (string) Configuration::get(DcUtilitiesSettings::ACC_HEADER_BG),
                'acc_header_border' => (string) Configuration::get(DcUtilitiesSettings::ACC_HEADER_BORDER),
                'acc_body_bg' => (string) Configuration::get(DcUtilitiesSettings::ACC_BODY_BG),
                'acc_body_border' => (string) Configuration::get(DcUtilitiesSettings::ACC_BODY_BORDER),
                'acc_border_radius' => (int) Configuration::get(DcUtilitiesSettings::ACC_BORDER_RADIUS),
                'acc_single_open' => (bool) Configuration::get(DcUtilitiesSettings::ACC_SINGLE_OPEN),
                'acc_first_open' => (bool) Configuration::get(DcUtilitiesSettings::ACC_FIRST_OPEN),
                'tab_menu_bg' => (string) Configuration::get(DcUtilitiesSettings::TAB_MENU_BG),
                'tab_menu_active_bg' => (string) Configuration::get(DcUtilitiesSettings::TAB_MENU_ACTIVE_BG),
                'tab_menu_border' => (string) Configuration::get(DcUtilitiesSettings::TAB_MENU_BORDER),
                'tab_body_bg' => (string) Configuration::get(DcUtilitiesSettings::TAB_BODY_BG),
                'tab_body_border' => (string) Configuration::get(DcUtilitiesSettings::TAB_BODY_BORDER),
                'tab_border_radius' => (int) Configuration::get(DcUtilitiesSettings::TAB_BORDER_RADIUS),
                'feat_box_bg' => (string) Configuration::get(DcUtilitiesSettings::FEAT_BOX_BG),
                'feat_box_border' => (string) Configuration::get(DcUtilitiesSettings::FEAT_BOX_BORDER),
                'feat_box_border_radius' => (int) Configuration::get(DcUtilitiesSettings::FEAT_BOX_BORDER_RADIUS),
                'feat_columns' => (int) Configuration::get(DcUtilitiesSettings::FEAT_COLUMNS),
                'typography' => $typography,
            ],
        ]);

        return $output . $this->fetch('module:' . $this->name . '/views/templates/admin/configure.tpl');
    }

    /* ─── Hook: filter content ─── */

    public function hookFilterCmsContent(array $params)
    {
        return $this->filterObjectFields($params, ['content']);
    }

    public function hookFilterCmsCategoryContent(array $params)
    {
        try {
            if (empty($params['object']['cms_category']['description'])) {
                return $params;
            }
            $parser = new DcUtilitiesParser();
            $params['object']['cms_category']['description'] = $parser->processContent(
                (string) $params['object']['cms_category']['description']
            );
        } catch (Throwable $e) {
            // nie przerywaj łańcucha filtrów
        }

        return $params;
    }

    public function hookFilterCategoryContent(array $params)
    {
        return $this->filterObjectFields($params, ['description', 'additional_description']);
    }

    public function hookFilterProductContent(array $params)
    {
        return $this->filterObjectFields($params, ['description', 'description_short']);
    }

    public function hookFilterHtmlContent(array $params)
    {
        if (empty($params['object']) || empty($params['htmlFields']) || !is_array($params['htmlFields'])) {
            return $params;
        }

        return $this->filterObjectFields($params, $params['htmlFields']);
    }

    /**
     * Globalny filtr całego HTML frontu — shortcode'y działają wszędzie:
     * opisy kategorii, CMS, custom text, zakładki produktu, bloki motywów itd.
     */
    public function hookActionOutputHTMLBefore(array $params)
    {
        if (empty($params['html']) || !is_string($params['html'])) {
            return;
        }

        try {
            $params['html'] = (new DcUtilitiesParser())->processContent($params['html']);
        } catch (Throwable $e) {
            // nie psuj renderu strony
        }
    }

    /**
     * Bezpieczna podmiana pól HTML w obiekcie/tablicy z filtra.
     *
     * @param array<string, mixed> $params
     * @param list<string> $fields
     *
     * @return array<string, mixed>
     */
    private function filterObjectFields(array $params, array $fields): array
    {
        try {
            if (empty($params['object'])) {
                return $params;
            }

            $parser = new DcUtilitiesParser();
            $object = $params['object'];

            foreach ($fields as $field) {
                if (is_array($object)) {
                    if (empty($object[$field]) || !is_string($object[$field])) {
                        continue;
                    }
                    $object[$field] = $parser->processContent($object[$field]);
                } elseif (is_object($object)) {
                    $value = null;
                    if (isset($object[$field])) {
                        $value = $object[$field];
                    } elseif (isset($object->{$field})) {
                        $value = $object->{$field};
                    }
                    if (!is_string($value) || $value === '') {
                        continue;
                    }
                    $processed = $parser->processContent($value);
                    if (isset($object[$field]) || $object instanceof ArrayAccess) {
                        $object[$field] = $processed;
                    } else {
                        $object->{$field} = $processed;
                    }
                }
            }

            $params['object'] = $object;
        } catch (Throwable $e) {
            // nie przerywaj łańcucha filtrów (dc_pgallery itd.)
        }

        return $params;
    }

    /* ─── Hook: front assets ─── */

    public function hookDisplayHeader()
    {
        // priority wysoko — po stylach motywu; version bust CCC
        $this->context->controller->registerStylesheet(
            'dc-utilities-front',
            'modules/' . $this->name . '/views/css/front.css',
            ['media' => 'all', 'priority' => 900, 'version' => '1.0.5']
        );
        $this->context->controller->registerJavascript(
            'dc-utilities-front',
            'modules/' . $this->name . '/views/js/front.js',
            ['position' => 'bottom', 'priority' => 150, 'attributes' => 'defer']
        );
    }

    public function hookDisplayBackOfficeHeader()
    {
        $controller = (string) Tools::getValue('controller');
        if ($controller === 'AdminModules' && Tools::getValue('configure') === $this->name) {
            $this->context->controller->addCSS($this->_path . 'views/css/admin-config.css');
            $this->context->controller->addJS($this->_path . 'views/js/admin-config.js');
        }
    }

    /* ─── Settings persistence ─── */

    private function processSaveSettings(): string
    {
        $section = (string) Tools::getValue('section');

        if ($section === 'accordion' || $section === '') {
            Configuration::updateValue(DcUtilitiesSettings::ACC_HEADER_BG, DcUtilitiesSettings::normalizeColor((string) Tools::getValue('acc_header_bg'), '#f8fafc'));
            Configuration::updateValue(DcUtilitiesSettings::ACC_HEADER_BORDER, DcUtilitiesSettings::normalizeColor((string) Tools::getValue('acc_header_border'), '#d1d5db'));
            Configuration::updateValue(DcUtilitiesSettings::ACC_BODY_BG, DcUtilitiesSettings::normalizeColor((string) Tools::getValue('acc_body_bg'), '#ffffff'));
            Configuration::updateValue(DcUtilitiesSettings::ACC_BODY_BORDER, DcUtilitiesSettings::normalizeColor((string) Tools::getValue('acc_body_border'), '#e5e7eb'));
            Configuration::updateValue(DcUtilitiesSettings::ACC_BORDER_RADIUS, max(0, min(40, (int) Tools::getValue('acc_border_radius'))));
            Configuration::updateValue(DcUtilitiesSettings::ACC_SINGLE_OPEN, Tools::getValue('acc_single_open') ? 1 : 0);
            Configuration::updateValue(DcUtilitiesSettings::ACC_FIRST_OPEN, Tools::getValue('acc_first_open') ? 1 : 0);
            DcUtilitiesSettings::saveTypography('acc_header', [
                'font_size' => Tools::getValue('acc_header_font_size'),
                'font_weight' => Tools::getValue('acc_header_font_weight'),
                'color' => Tools::getValue('acc_header_color'),
                'align' => Tools::getValue('acc_header_align'),
                'uppercase' => Tools::getValue('acc_header_uppercase'),
            ]);
            DcUtilitiesSettings::saveTypography('acc_body', [
                'font_size' => Tools::getValue('acc_body_font_size'),
                'font_weight' => Tools::getValue('acc_body_font_weight'),
                'color' => Tools::getValue('acc_body_color'),
                'align' => Tools::getValue('acc_body_align'),
                'uppercase' => Tools::getValue('acc_body_uppercase'),
            ]);
        }

        if ($section === 'tab') {
            Configuration::updateValue(DcUtilitiesSettings::TAB_MENU_BG, DcUtilitiesSettings::normalizeColor((string) Tools::getValue('tab_menu_bg'), '#f3f4f6'));
            Configuration::updateValue(DcUtilitiesSettings::TAB_MENU_ACTIVE_BG, DcUtilitiesSettings::normalizeColor((string) Tools::getValue('tab_menu_active_bg'), '#ffffff'));
            Configuration::updateValue(DcUtilitiesSettings::TAB_MENU_BORDER, DcUtilitiesSettings::normalizeColor((string) Tools::getValue('tab_menu_border'), '#d1d5db'));
            Configuration::updateValue(DcUtilitiesSettings::TAB_BODY_BG, DcUtilitiesSettings::normalizeColor((string) Tools::getValue('tab_body_bg'), '#ffffff'));
            Configuration::updateValue(DcUtilitiesSettings::TAB_BODY_BORDER, DcUtilitiesSettings::normalizeColor((string) Tools::getValue('tab_body_border'), '#e5e7eb'));
            Configuration::updateValue(DcUtilitiesSettings::TAB_BORDER_RADIUS, max(0, min(40, (int) Tools::getValue('tab_border_radius'))));
            DcUtilitiesSettings::saveTypography('tab_menu', [
                'font_size' => Tools::getValue('tab_menu_font_size'),
                'font_weight' => Tools::getValue('tab_menu_font_weight'),
                'color' => Tools::getValue('tab_menu_color'),
                'align' => Tools::getValue('tab_menu_align'),
                'uppercase' => Tools::getValue('tab_menu_uppercase'),
            ]);
            DcUtilitiesSettings::saveTypography('tab_body', [
                'font_size' => Tools::getValue('tab_body_font_size'),
                'font_weight' => Tools::getValue('tab_body_font_weight'),
                'color' => Tools::getValue('tab_body_color'),
                'align' => Tools::getValue('tab_body_align'),
                'uppercase' => Tools::getValue('tab_body_uppercase'),
            ]);
        }

        if ($section === 'featureds') {
            Configuration::updateValue(DcUtilitiesSettings::FEAT_BOX_BG, DcUtilitiesSettings::normalizeColor((string) Tools::getValue('feat_box_bg'), '#ffffff'));
            Configuration::updateValue(DcUtilitiesSettings::FEAT_BOX_BORDER, DcUtilitiesSettings::normalizeColor((string) Tools::getValue('feat_box_border'), '#e5e7eb'));
            Configuration::updateValue(DcUtilitiesSettings::FEAT_BOX_BORDER_RADIUS, max(0, min(40, (int) Tools::getValue('feat_box_border_radius'))));
            Configuration::updateValue(DcUtilitiesSettings::FEAT_COLUMNS, max(1, min(6, (int) Tools::getValue('feat_columns'))));
            DcUtilitiesSettings::saveTypography('feat_header', [
                'font_size' => Tools::getValue('feat_header_font_size'),
                'font_weight' => Tools::getValue('feat_header_font_weight'),
                'color' => Tools::getValue('feat_header_color'),
                'align' => Tools::getValue('feat_header_align'),
                'uppercase' => Tools::getValue('feat_header_uppercase'),
            ]);
            DcUtilitiesSettings::saveTypography('feat_body', [
                'font_size' => Tools::getValue('feat_body_font_size'),
                'font_weight' => Tools::getValue('feat_body_font_weight'),
                'color' => Tools::getValue('feat_body_color'),
                'align' => Tools::getValue('feat_body_align'),
                'uppercase' => Tools::getValue('feat_body_uppercase'),
            ]);
        }

        return $this->displayConfirmation($this->l('Zapisano ustawienia.'));
    }
}
