<?php

/**
 * -------------------------------------------------------------------------
 * Asyntai AI Chatbot plugin for GLPI
 * -------------------------------------------------------------------------
 * @copyright Copyright (C) 2026 Asyntai
 * @license   GPLv3+ https://www.gnu.org/licenses/gpl-3.0.html
 * @link      https://asyntai.com
 * -------------------------------------------------------------------------
 */

/**
 * Plugin install process.
 * Settings live in the GLPI configuration table, so no table is created.
 *
 * @return boolean
 */
function plugin_asyntai_install()
{
    $stored = Config::getConfigurationValues('plugin:asyntai');
    $missing = array_diff_key(plugin_asyntai_default_config(), is_array($stored) ? $stored : []);
    if (count($missing)) {
        Config::setConfigurationValues('plugin:asyntai', $missing);
    }
    return true;
}

/**
 * Plugin uninstall process.
 *
 * @return boolean
 */
function plugin_asyntai_uninstall()
{
    Config::deleteConfigurationValues('plugin:asyntai', array_keys(plugin_asyntai_default_config()));
    return true;
}
