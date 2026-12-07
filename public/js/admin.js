/**
 * Asyntai AI Chatbot for GLPI: connect flow on the plugin settings page.
 *
 * Opens the Asyntai sign-in window, waits for the account to connect, then
 * posts the site ID to the settings page through a normal GLPI form (the form
 * carries the GLPI CSRF token).
 */
(function () {
  'use strict';

  var AUTH_URL = 'https://asyntai.com/wp-auth?platform=glpi';
  var STATUS_URL = 'https://asyntai.com/connect-status.js';
  var state = null;

  // Translated texts come from data attributes that the settings page sets.
  function text(name, fallback) {
    var root = document.getElementById('asyntai-settings');
    return (root && root.getAttribute('data-msg-' + name)) || fallback;
  }

  function showAlert(message, ok) {
    var el = document.getElementById('asyntai-alert');
    if (!el) return;
    el.className = 'alert ' + (ok ? 'alert-success' : 'alert-danger');
    el.textContent = message;
  }

  function newState() {
    return 'glpi_' + Math.random().toString(36).substr(2, 9);
  }

  function connectUrl() {
    return AUTH_URL + '&state=' + encodeURIComponent(state);
  }

  function updateFallbackLink() {
    var link = document.getElementById('asyntai-fallback-link');
    if (link) link.href = connectUrl();
  }

  function save(data) {
    var form = document.getElementById('asyntai-connect-form');
    if (!form) return;
    showAlert(text('saving', 'Asyntai is connected. Saving...'), true);
    form.elements.site_id.value = data.site_id || '';
    form.elements.script_url.value = data.script_url || '';
    form.elements.account_email.value = data.account_email || '';
    form.submit();
  }

  function poll() {
    var attempts = 0;
    var current = state;
    function check() {
      if (current !== state || attempts++ > 120) return;
      var cb = 'asyntai_cb_' + Date.now();
      var script = document.createElement('script');
      window[cb] = function (data) {
        try { delete window[cb]; } catch (e) { window[cb] = undefined; }
        script.remove();
        if (data && data.site_id) {
          save(data);
          return;
        }
        setTimeout(check, 1000);
      };
      script.onerror = function () {
        script.remove();
        setTimeout(check, 2000);
      };
      script.src = STATUS_URL + '?state=' + encodeURIComponent(current) + '&cb=' + cb;
      document.head.appendChild(script);
    }
    setTimeout(check, 800);
  }

  function openPopup() {
    var w = 800, h = 720;
    var y = window.top.outerHeight / 2 + window.top.screenY - (h / 2);
    var x = window.top.outerWidth / 2 + window.top.screenX - (w / 2);
    var pop = window.open(connectUrl(), 'asyntai_connect',
      'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes,width=' + w + ',height=' + h + ',top=' + y + ',left=' + x);
    if (!pop || pop.closed || typeof pop.closed === 'undefined') {
      showAlert(text('popup-blocked', 'The browser blocked the window. Allow pop-ups or use the link below.'), false);
    }
    poll();
  }

  function init() {
    var btn = document.getElementById('asyntai-connect-btn');
    if (!btn) return;
    state = newState();
    updateFallbackLink();
    btn.addEventListener('click', function () {
      openPopup();
    });
    // The fallback link opens the same window in a new tab; poll for it too.
    var link = document.getElementById('asyntai-fallback-link');
    if (link) {
      link.addEventListener('click', function () {
        poll();
      });
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
