<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * RPG Rating extension for Nova 2.7
 *
 * Shows your RPG Rating image (rpgrating.com) on the front page.
 * Settings are on the admin page: Manage Extensions > RPG Rating.
 * Saved settings live in one row of the `settings` table.
 *
 * How placing works: invisible markers are dropped into the front page
 * (top, after the welcome message, bottom). When the page is finished,
 * the chosen marker is swapped for the image and the others are removed.
 */

if (! class_exists('Rpg_rating_ext')) {
    class Rpg_rating_ext
    {
        const SETTING_KEY = 'rpg_rating_settings';
        const MARK_TOP = 'RPGRATINGTOPQ7Z';
        const MARK_WELCOME = 'RPGRATINGWELCOMEQ7Z';
        const MARK_BOTTOM = 'RPGRATINGBOTTOMQ7Z';
        const MARK_CUSTOM = '{rpg_rating}';

        public static $defaults = [
            'enabled' => true,
            'language' => '',
            'sex' => '',
            'violence' => '',
            'position' => 'welcome',
            'align' => 'center',
        ];

        public static $positions = [
            'top' => 'Top of the page',
            'welcome' => 'After the welcome message',
            'bottom' => 'Bottom of the page',
            'footer' => 'Footer',
            'custom' => 'Custom (where you type {rpg_rating})',
        ];

        public static $aligns = [
            'left' => 'Left',
            'center' => 'Centre',
            'right' => 'Right',
        ];

        // Level wording from rpgrating.com (CC BY-NC-SA 4.0)
        public static $levels = [
            'language' => [
                '0' => 'No profanity or vulgar language.',
                '1' => 'Infrequent mild profanity and occasional vulgar expressions.',
                '2' => 'Moderate to frequent profanity, including strong language and vulgar expressions.',
                '3' => 'Unrestricted profanity, including frequent and highly explicit language.',
            ],
            'sex' => [
                '0' => 'No sexual content or references.',
                '1' => 'Mild romantic or sexual references, innuendo, and non-explicit affection.',
                '2' => 'Sexual situations, suggestive descriptions, and non-graphic references to sexual activity.',
                '3' => 'Explicit sexual descriptions and depictions of sexual activity.',
            ],
            'violence' => [
                '0' => 'No depictions or descriptions of physical violence.',
                '1' => 'Mild or implied violence, with minimal injury detail.',
                '2' => 'Depictions of physical violence, injuries, and moderate graphic detail.',
                '3' => 'Explicit depictions of violence, severe injuries, gore, and graphic detail.',
            ],
        ];

        private static $cache = null;

        public static function settings()
        {
            if (self::$cache !== null) {
                return self::$cache;
            }

            $settings = self::$defaults;

            $ci =& get_instance();

            if (isset($ci->db)) {
                $query = $ci->db->get_where('settings', ['setting_key' => self::SETTING_KEY], 1);

                if ($query->num_rows() > 0) {
                    $saved = json_decode($query->row()->setting_value, true);

                    if (is_array($saved)) {
                        $settings = self::clean(array_merge($settings, $saved));
                    }
                }
            }

            self::$cache = $settings;

            return $settings;
        }

        public static function save(array $settings)
        {
            $settings = self::clean($settings);
            $json = json_encode($settings);
            $label = 'RPG Rating - settings (change on the RPG Rating admin page)';

            $ci =& get_instance();

            $existing = $ci->db->get_where('settings', ['setting_key' => self::SETTING_KEY], 1);

            if ($existing->num_rows() > 0) {
                $ci->db->where('setting_id', $existing->row()->setting_id);
                $ci->db->update('settings', [
                    'setting_value' => $json,
                    'setting_label' => $label,
                ]);
            } else {
                $ci->db->insert('settings', [
                    'setting_key' => self::SETTING_KEY,
                    'setting_value' => $json,
                    'setting_label' => $label,
                    'setting_user_created' => 'n',
                ]);
            }

            self::$cache = $settings;

            return $settings;
        }

        /**
         * Only accept values that are in the lists above.
         */
        public static function clean(array $in)
        {
            $out = self::$defaults;

            $out['enabled'] = ! empty($in['enabled']);

            foreach (['language', 'sex', 'violence'] as $key) {
                $value = isset($in[$key]) ? (string) $in[$key] : '';

                if (preg_match('/^[0-3]$/', $value)) {
                    $out[$key] = $value;
                }
            }

            if (isset($in['position']) and isset(self::$positions[$in['position']])) {
                $out['position'] = $in['position'];
            }

            if (isset($in['align']) and isset(self::$aligns[$in['align']])) {
                $out['align'] = $in['align'];
            }

            return $out;
        }

        /**
         * True when the rating is switched on and all three levels are chosen.
         */
        public static function is_ready()
        {
            $s = self::settings();

            return $s['enabled'] and $s['language'] !== '' and $s['sex'] !== '' and $s['violence'] !== '';
        }

        public static function image_html()
        {
            $s = self::settings();

            $code = $s['language'].$s['sex'].$s['violence'];
            $alt = 'RPG Rating: Language '.$s['language'].', Sex '.$s['sex'].', Violence '.$s['violence'];

            // Spans, not divs, so it stays valid inside a paragraph
            return '<span class="rpg-rating" style="display:block;margin:0.75em 0 0 0;text-indent:0;text-align:'.$s['align'].';">'
                .'<a href="https://rpgrating.com" target="_blank" rel="noopener">'
                .'<img src="https://rpgrating.com/ratings/'.$code.'.png" alt="'.$alt.'" title="'.$alt.'" style="display:inline-block;max-width:100%;height:auto;float:none;">'
                .'</a></span>';
        }

        /**
         * Put the image in the chosen place on the finished front page.
         * If that place can't be found, it goes after the welcome message,
         * and failing that at the bottom of the page.
         */
        public static function render($html)
        {
            $marks = [self::MARK_TOP, self::MARK_WELCOME, self::MARK_BOTTOM, self::MARK_CUSTOM];

            if (self::is_ready()) {
                $image = self::image_html();
                $position = self::settings()['position'];
                $done = false;

                if ($position === 'top') {
                    $done = self::swap($html, self::MARK_TOP, $image);
                } elseif ($position === 'bottom') {
                    $done = self::swap($html, self::MARK_BOTTOM, $image);
                } elseif ($position === 'custom') {
                    $done = self::swap($html, self::MARK_CUSTOM, $image);
                } elseif ($position === 'footer') {
                    $done = self::into_footer($html, str_replace('margin:0.75em 0 0 0;', 'margin:0;align-self:center;', $image));
                }

                if (! $done) {
                    $done = self::swap($html, self::MARK_WELCOME, $image);
                }

                if (! $done) {
                    $done = self::swap($html, self::MARK_BOTTOM, $image);
                }
            }

            // Never leave a marker visible
            return str_replace($marks, '', $html);
        }

        private static function swap(&$html, $mark, $image)
        {
            $at = strpos($html, $mark);

            if ($at === false) {
                return false;
            }

            $html = substr_replace($html, $image, $at, strlen($mark));

            return true;
        }

        /**
         * Add the image just inside the skin's footer, if it has one.
         */
        private static function into_footer(&$html, $image)
        {
            $patterns = [
                '~<footer\b[^>]*>~i',
                '~<div\b[^>]*\bid\s*=\s*["\']footer["\'][^>]*>~i',
                '~<div\b[^>]*\bclass\s*=\s*["\'](?:[^"\']*\s)?footer(?:\s[^"\']*)?["\'][^>]*>~i',
            ];

            foreach ($patterns as $pattern) {
                // Use the last match, so an article footer higher up is ignored
                if (preg_match_all($pattern, $html, $found, PREG_OFFSET_CAPTURE)) {
                    $last = end($found[0]);
                    $html = substr_replace($html, $image, $last[1] + strlen($last[0]), 0);

                    return true;
                }
            }

            return false;
        }

        /**
         * Adds "RPG Rating" under Manage Extensions in the admin menu.
         * Does nothing once the menu item exists.
         */
        public static function install_menu()
        {
            $ci =& get_instance();

            if (! isset($ci->db) or ! Auth::is_logged_in()) {
                return;
            }

            $ci->load->model('menu_model');

            if ($ci->menu_model->get_menu_category('manageext') === false) {
                $ci->menu_model->add_menu_category([
                    'menucat_menu_cat' => 'manageext',
                    'menucat_name' => 'Manage Extensions',
                    'menucat_type' => 'adminsub',
                    'menucat_order' => 7,
                ]);
            }

            $query = $ci->db->get_where('menu_items', ['menu_name' => 'RPG Rating']);

            if ($query->num_rows() == 0) {
                $ci->menu_model->add_menu_item([
                    'menu_name' => 'RPG Rating',
                    'menu_group' => 0,
                    'menu_order' => 0,
                    'menu_sim_type' => 1,
                    'menu_link' => 'extensions/rpg_rating/Manage/index',
                    'menu_link_type' => 'onsite',
                    'menu_need_login' => 'none',
                    'menu_use_access' => 'y',
                    'menu_access' => 'site/settings',
                    'menu_access_level' => 0,
                    'menu_display' => 'y',
                    'menu_type' => 'adminsub',
                    'menu_cat' => 'manageext',
                ]);
            }
        }
    }
}

Rpg_rating_ext::install_menu();

// Marker after the welcome message
$this->event->listen(['location', 'view', 'data', 'main', 'main_index'], function ($event) {
    $data = $event['data'];
    $welcome = isset($data['msg_welcome']) ? (string) $data['msg_welcome'] : '';
    $event['data']['msg_welcome'] = $welcome.Rpg_rating_ext::MARK_WELCOME;
});

// Markers at the top and bottom of the front page content
$this->event->listen(['location', 'view', 'output', 'main', 'main_index'], function ($event) {
    $event['output'] = Rpg_rating_ext::MARK_TOP.$event['output'].Rpg_rating_ext::MARK_BOTTOM;
});

// Swap the chosen marker for the image
$this->event->listen(['template', 'render', 'output', 'main', 'index'], function ($event) {
    $event['output'] = Rpg_rating_ext::render($event['output']);
});
