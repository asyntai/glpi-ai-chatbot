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

// GLPI 11 boots the kernel before it loads this file; GLPI 10 does not.
if (!defined('GLPI_ROOT')) {
    include('../../../inc/includes.php');
}

Session::checkRight('config', UPDATE);

if (!Plugin::isPluginActive('asyntai')) {
    Html::displayNotFoundError();
}

$self = plugin_asyntai_web_dir() . '/front/config.form.php';

/*
 * Actions
 */
if (isset($_POST['asyntai_connect'])) {
    $site_id = trim((string) ($_POST['site_id'] ?? ''));
    if (!preg_match('/^[A-Za-z0-9_\-]{1,64}$/', $site_id)) {
        Session::addMessageAfterRedirect(__('The connection data is not valid. Please try again.', 'asyntai'), false, ERROR);
        Html::redirect($self);
    }

    // Accept only an https script served by asyntai.com.
    $script_url = trim((string) ($_POST['script_url'] ?? ''));
    if (!preg_match('#^https://([a-z0-9-]+\.)*asyntai\.com/[^\s"\'<>]*$#i', $script_url)) {
        $script_url = PLUGIN_ASYNTAI_DEFAULT_SCRIPT;
    }

    $email = trim((string) ($_POST['account_email'] ?? ''));
    if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $email = '';
    }

    Config::setConfigurationValues('plugin:asyntai', [
        'site_id'       => $site_id,
        'script_url'    => $script_url,
        'account_email' => $email,
    ]);
    // The admin who connects is on the Standard interface, where the chat is off by default.
    $config = plugin_asyntai_get_config();
    if ($config['show_central'] === '0' && $config['show_helpdesk'] === '1') {
        Session::addMessageAfterRedirect(__('Asyntai is connected. The chatbot is now live on the Self-Service interface. To see it as an administrator, select Standard interface below.', 'asyntai'));
    } else {
        Session::addMessageAfterRedirect(__('Asyntai is connected. The chatbot is now live.', 'asyntai'));
    }
    Html::redirect($self);
}

if (isset($_POST['asyntai_display'])) {
    Config::setConfigurationValues('plugin:asyntai', [
        'show_helpdesk' => empty($_POST['show_helpdesk']) ? '0' : '1',
        'show_central'  => empty($_POST['show_central']) ? '0' : '1',
        'show_login'    => empty($_POST['show_login']) ? '0' : '1',
    ]);
    Session::addMessageAfterRedirect(__('Settings saved.', 'asyntai'));
    Html::redirect($self);
}

if (isset($_POST['asyntai_reset'])) {
    Config::setConfigurationValues('plugin:asyntai', [
        'site_id'       => '',
        'script_url'    => PLUGIN_ASYNTAI_DEFAULT_SCRIPT,
        'account_email' => '',
    ]);
    Session::addMessageAfterRedirect(__('The Asyntai connection is removed.', 'asyntai'));
    Html::redirect($self);
}

/*
 * View
 */
$config = plugin_asyntai_get_config();
$connected = $config['site_id'] !== '';

Html::header(__('Asyntai AI Chatbot', 'asyntai'), $self, 'config', 'plugin');

$e = static function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$admin_js = plugin_asyntai_web_dir() . '/' . plugin_asyntai_public_path('js/admin.js')
    . '?v=' . rawurlencode(PLUGIN_ASYNTAI_VERSION);

echo '<div class="container-lg" id="asyntai-settings" style="max-width:860px;"'
    . ' data-msg-saving="' . $e(__('Asyntai is connected. Saving...', 'asyntai')) . '"'
    . ' data-msg-popup-blocked="' . $e(__('The browser blocked the window. Allow pop-ups or use the link below.', 'asyntai')) . '">';

// Connection card
echo '<div class="card mb-3">';
echo '<div class="card-header"><h3 class="card-title mb-0">' . $e(__('Asyntai AI Chatbot', 'asyntai')) . '</h3></div>';
echo '<div class="card-body">';

echo '<p class="mb-3">' . $e(__('Status', 'asyntai')) . ': ';
if ($connected) {
    echo '<span class="badge bg-success text-white">' . $e(__('Connected', 'asyntai')) . '</span>';
    if ($config['account_email'] !== '') {
        echo ' <span class="text-muted">' . $e(sprintf(__('as %s', 'asyntai'), $config['account_email'])) . '</span>';
    }
} else {
    echo '<span class="badge bg-secondary text-white">' . $e(__('Not connected', 'asyntai')) . '</span>';
}
echo '</p>';

echo '<div id="asyntai-alert" class="alert d-none" role="alert"></div>';

if ($connected) {
    echo '<h4>' . $e(__('Asyntai is now enabled', 'asyntai')) . '</h4>';
    echo '<p>' . $e(__('The AI chatbot answers your users on the GLPI pages you select below. Set up the chatbot, read chat logs and more in the Asyntai panel.', 'asyntai')) . '</p>';
    echo '<div class="d-flex flex-wrap gap-2 align-items-center">';
    echo '<a class="btn btn-primary" href="https://asyntai.com/dashboard" target="_blank" rel="noopener">' . $e(__('Open Asyntai Panel', 'asyntai')) . '</a>';
    echo '<a class="btn btn-outline-secondary" href="https://asyntai.com/dashboard#setup" target="_blank" rel="noopener">' . $e(__('Change how the AI answers', 'asyntai')) . '</a>';
    echo '<form method="post" action="' . $e($self) . '" class="d-inline" onsubmit="return confirm(' . $e(json_encode(__('Remove the Asyntai connection?', 'asyntai'))) . ');">';
    echo '<button type="submit" name="asyntai_reset" value="1" class="btn btn-outline-danger">' . $e(__('Reset', 'asyntai')) . '</button>';
    Html::closeForm();
    echo '</div>';
} else {
    echo '<p class="fs-3 mb-3">' . $e(__('Create a free Asyntai account or sign in to enable the chatbot.', 'asyntai')) . '</p>';
    echo '<button type="button" id="asyntai-connect-btn" class="btn btn-primary btn-lg">' . $e(__('Get started', 'asyntai')) . '</button>';
    echo '<p class="mt-3 text-muted">' . $e(__('If the window does not open,', 'asyntai'))
        . ' <a href="https://asyntai.com/wp-auth?platform=glpi" id="asyntai-fallback-link" target="_blank" rel="noopener">'
        . $e(__('open the connect window', 'asyntai')) . '</a>.</p>';

    // Filled in by admin.js when the connect window reports success.
    echo '<form method="post" action="' . $e($self) . '" id="asyntai-connect-form" class="d-none">';
    echo '<input type="hidden" name="asyntai_connect" value="1">';
    echo '<input type="hidden" name="site_id" value="">';
    echo '<input type="hidden" name="script_url" value="">';
    echo '<input type="hidden" name="account_email" value="">';
    Html::closeForm();
}

echo '</div></div>';

// Display settings card
$checkbox = static function ($name, $label, $help) use ($config, $e) {
    return '<label class="form-check mb-2">'
        . '<input class="form-check-input" type="checkbox" name="' . $name . '" value="1"' . ($config[$name] === '1' ? ' checked' : '') . '>'
        . '<span class="form-check-label"><strong>' . $e($label) . '</strong>'
        . '<br><span class="text-muted">' . $e($help) . '</span></span>'
        . '</label>';
};

echo '<div class="card mb-3">';
echo '<div class="card-header"><h3 class="card-title mb-0">' . $e(__('Where to show the chatbot', 'asyntai')) . '</h3></div>';
echo '<div class="card-body">';
echo '<form method="post" action="' . $e($self) . '">';
echo $checkbox('show_helpdesk', __('Self-Service interface', 'asyntai'), __('Your users get instant answers before they open a ticket.', 'asyntai'));
echo $checkbox('show_central', __('Standard interface', 'asyntai'), __('Technicians and administrators see the chatbot too.', 'asyntai'));
echo $checkbox('show_login', __('Login page', 'asyntai'), __('Visitors can ask questions before they sign in.', 'asyntai'));
echo '<button type="submit" name="asyntai_display" value="1" class="btn btn-primary mt-2">' . $e(__('Save', 'asyntai')) . '</button>';
Html::closeForm();
echo '</div></div>';

echo '</div>';

echo '<script src="' . $e($admin_js) . '"></script>';

Html::footer();
