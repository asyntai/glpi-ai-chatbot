<?php

/**
 * -------------------------------------------------------------------------
 * Asyntai AI Chatbot plugin for GLPI
 * -------------------------------------------------------------------------
 *
 * LICENSE
 *
 * This file is part of Asyntai AI Chatbot.
 *
 * Asyntai AI Chatbot is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 3 of the License, or
 * (at your option) any later version.
 *
 * Asyntai AI Chatbot is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with Asyntai AI Chatbot. If not, see <https://www.gnu.org/licenses/>.
 * -------------------------------------------------------------------------
 * @copyright Copyright (C) 2026 Asyntai
 * @license   GPLv3+ https://www.gnu.org/licenses/gpl-3.0.html
 * @link      https://asyntai.com
 * -------------------------------------------------------------------------
 */

define('PLUGIN_ASYNTAI_VERSION', '1.0.0');
define('PLUGIN_ASYNTAI_MIN_GLPI', '10.0.0');
define('PLUGIN_ASYNTAI_MAX_GLPI', '11.0.99');
define('PLUGIN_ASYNTAI_DEFAULT_SCRIPT', 'https://asyntai.com/static/js/chat-widget.js');

/**
 * Default settings, stored in the GLPI configuration table under the
 * "plugin:asyntai" context.
 *
 * @return array<string, string>
 */
function plugin_asyntai_default_config()
{
    return [
        'site_id'        => '',
        'script_url'     => PLUGIN_ASYNTAI_DEFAULT_SCRIPT,
        'account_email'  => '',
        'show_helpdesk'  => '1',
        'show_central'   => '0',
        'show_login'     => '0',
    ];
}

/**
 * Current settings merged over the defaults.
 *
 * @return array<string, string>
 */
function plugin_asyntai_get_config()
{
    $stored = Config::getConfigurationValues('plugin:asyntai');
    return array_merge(plugin_asyntai_default_config(), is_array($stored) ? $stored : []);
}

/**
 * Public URL of a file in the plugin "public" directory.
 * GLPI 11 serves plugin files from "public/" without the prefix;
 * GLPI 10 serves them from the plugin root.
 */
function plugin_asyntai_public_path($file)
{
    if (version_compare(GLPI_VERSION, '11.0.0-dev', '>=')) {
        return $file;
    }
    return 'public/' . $file;
}

/**
 * Web path of the plugin root, for links to the plugin "front" pages.
 */
function plugin_asyntai_web_dir()
{
    global $CFG_GLPI;

    if (version_compare(GLPI_VERSION, '11.0.0-dev', '>=')) {
        return $CFG_GLPI['root_doc'] . '/plugins/asyntai';
    }
    return Plugin::getWebDir('asyntai');
}

/**
 * Init hooks of the plugin.
 * REQUIRED
 *
 * @return void
 */
function plugin_init_asyntai()
{
    global $PLUGIN_HOOKS;

    $PLUGIN_HOOKS['csrf_compliant']['asyntai'] = true;

    if (!Plugin::isPluginActive('asyntai')) {
        return;
    }

    if (Session::haveRight('config', UPDATE)) {
        $PLUGIN_HOOKS['config_page']['asyntai'] = 'front/config.form.php';
    }

    $config = plugin_asyntai_get_config();
    if ($config['site_id'] === '') {
        return;
    }

    $tags = [
        ['tag' => 'meta', 'properties' => ['name' => 'asyntai-id', 'content' => $config['site_id']]],
        ['tag' => 'meta', 'properties' => ['name' => 'asyntai-script', 'content' => $config['script_url'] ?: PLUGIN_ASYNTAI_DEFAULT_SCRIPT]],
    ];
    $loader = plugin_asyntai_public_path('js/asyntai.js');

    // Logged-in pages: Self-Service ("helpdesk") and Standard ("central") interfaces.
    $interface = Session::getCurrentInterface();
    if (
        ($interface === 'helpdesk' && $config['show_helpdesk'] === '1')
        || ($interface === 'central' && $config['show_central'] === '1')
    ) {
        $PLUGIN_HOOKS['add_header_tag']['asyntai'] = $tags;
        $PLUGIN_HOOKS['add_javascript']['asyntai'][] = $loader;
    }

    // Anonymous pages: login page, password reset, public forms.
    if ($config['show_login'] === '1') {
        $PLUGIN_HOOKS['add_header_tag_anonymous_page']['asyntai'] = $tags;
        $PLUGIN_HOOKS['add_javascript_anonymous_page']['asyntai'][] = $loader;
    }
}

/**
 * Get the name and the version of the plugin.
 * REQUIRED
 *
 * @return array
 */
function plugin_version_asyntai()
{
    return [
        'name'           => 'Asyntai AI Chatbot',
        'version'        => PLUGIN_ASYNTAI_VERSION,
        'author'         => '<a href="https://asyntai.com">Asyntai</a>',
        'license'        => 'GPLv3+',
        'homepage'       => 'https://asyntai.com/documentation/integrations/glpi/',
        'requirements'   => [
            'glpi' => [
                'min' => PLUGIN_ASYNTAI_MIN_GLPI,
                'max' => PLUGIN_ASYNTAI_MAX_GLPI,
            ],
        ],
    ];
}

/**
 * Check pre-requisites before install.
 *
 * @return boolean
 */
function plugin_asyntai_check_prerequisites()
{
    return true;
}

/**
 * Check configuration process.
 *
 * @param boolean $verbose Whether to display message on failure. Defaults to false
 *
 * @return boolean
 */
function plugin_asyntai_check_config($verbose = false)
{
    return true;
}
