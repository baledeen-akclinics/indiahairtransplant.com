/**
 * GA4 lead events
 * - click_whatsapp, click_call, click_email: fired on any WhatsApp, tel: or mailto: link click
 * - generate_lead: fired by form scripts on a successful submit, via window.ihtTrackLead(formName)
 *
 * GA4 attributes every event to the session source / medium automatically.
 * Extra parameters (register as event-scoped custom dimensions in GA4):
 *   contact_method, click_location, section_heading, link_text, link_url,
 *   form_name, first_touch_source, first_touch_medium
 */
(function () {
  'use strict';
  if (window.__ihtGa4LeadEvents) return;
  window.__ihtGa4LeadEvents = true;

  var WA_PATTERN = /(wa\.me|api\.whatsapp\.com|web\.whatsapp\.com|whatsapp:|wa\.link|wa\.akclinics\.com)/i;

  function clip(s, n) {
    s = (s || '').replace(/\s+/g, ' ').trim();
    return s.length > n ? s.slice(0, n) : s;
  }

  // First-touch source / medium from the existing lead_attribution cookie, if present
  function firstTouch() {
    try {
      var m = document.cookie.match(/(?:^|;\s*)lead_attribution=([^;]+)/);
      if (!m) return {};
      var d = JSON.parse(decodeURIComponent(m[1])) || {};
      var ft = d.first_touch || d.firstTouch || d;
      return {
        first_touch_source: clip(ft.first_touch_source || ft.source || '', 100),
        first_touch_medium: clip(ft.first_touch_medium || ft.medium || '', 100)
      };
    } catch (e) {
      return {};
    }
  }

  function send(name, params) {
    if (typeof window.gtag !== 'function') return;
    var p = params || {};
    var ft = firstTouch();
    for (var k in ft) { if (ft[k]) p[k] = ft[k]; }
    p.page_path = location.pathname;
    window.gtag('event', name, p);
  }

  function clickLocation(el) {
    if (el.closest('.iht-float-bar')) return 'floating_bar';
    if (el.closest('.iht-popup, #ihtPopup, .iht-popup-form, .iht-popup-success, [id^="ihtPopup"]')) return 'popup';
    if (el.closest('header, .site-header, .header')) return 'header';
    if (el.closest('footer, .site-footer, .footer')) return 'footer';
    return 'page_body';
  }

  function sectionHeading(el) {
    var sec = el.closest('section');
    if (!sec) return '';
    var h = sec.querySelector('h2, h3, h1');
    if (h) return clip(h.textContent, 100);
    return clip(sec.getAttribute('aria-label') || ('section: ' + (sec.className || sec.id || 'unnamed')), 100);
  }

  document.addEventListener('click', function (e) {
    var a = e.target && e.target.closest ? e.target.closest('a[href]') : null;
    if (!a) return;
    var href = a.getAttribute('href') || '';
    var name, method;
    if (/^tel:/i.test(href)) { name = 'click_call'; method = 'call'; }
    else if (/^mailto:/i.test(href)) { name = 'click_email'; method = 'email'; }
    else if (WA_PATTERN.test(href)) { name = 'click_whatsapp'; method = 'whatsapp'; }
    else return;

    send(name, {
      contact_method: method,
      click_location: clickLocation(a),
      section_heading: sectionHeading(a),
      link_text: clip(a.textContent || a.getAttribute('aria-label'), 100),
      // Only the channel, never the number or address itself
      link_url: method === 'whatsapp' ? clip(href.split('?')[0], 100) : method
    });
  }, true);

  // Called by form scripts after a successful submit
  window.ihtTrackLead = function (formName) {
    send('generate_lead', { form_name: formName || 'unknown', contact_method: 'form' });
  };
})();
