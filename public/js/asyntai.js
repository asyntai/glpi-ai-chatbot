/**
 * Asyntai AI Chatbot for GLPI: loads the chat widget.
 *
 * The site ID and the script URL come from <meta> tags that the plugin adds
 * to the page head. The widget script is added only after the page "load"
 * event: an async script tag still holds the load event open until its fetch
 * ends, so an unreachable Asyntai server would otherwise delay GLPI pages.
 */
(function () {
  'use strict';

  if (window.__asyntaiGlpiLoaded) {
    return;
  }
  window.__asyntaiGlpiLoaded = true;

  function meta(name) {
    var el = document.querySelector('meta[name="' + name + '"]');
    return el ? (el.getAttribute('content') || '') : '';
  }

  function inject() {
    var siteId = meta('asyntai-id');
    if (!siteId || document.querySelector('script[data-asyntai-id]')) {
      return;
    }
    var s = document.createElement('script');
    s.src = meta('asyntai-script') || 'https://asyntai.com/static/js/chat-widget.js';
    s.async = true;
    s.setAttribute('data-asyntai-id', siteId);
    document.head.appendChild(s);
  }

  if (document.readyState === 'complete') {
    inject();
  } else {
    window.addEventListener('load', inject);
  }
})();
