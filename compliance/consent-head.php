<?php
/**
 * Include this inside <head> BEFORE any analytics / advertising / chat script.
 * It reads the visitor's saved cookie choice and sets Google Consent Mode v2
 * defaults so Google tags (GTM, GA, Google Ads) stay cookieless until the
 * visitor opts in. Meta Pixel and tawk.to are gated with window.ickConsent /
 * window.ickOnConsent (see compliance/footer.php).
 */
include_once __DIR__ . '/config.php';
if (!defined('ICK_CONSENT_HEAD')) { define('ICK_CONSENT_HEAD', 1); ?>
<script>
(function (w, d) {
    var c = null;
    try {
        var m = d.cookie.match(/(?:^|;\s*)ick_consent=([^;]*)/);
        if (m) { c = JSON.parse(decodeURIComponent(m[1])); if (!c || c.v !== <?php echo json_encode(ICK_CONSENT_VERSION); ?>) { c = null; } }
    } catch (e) { c = null; }
    w.ickConsent = c ? { a: c.a ? 1 : 0, m: c.m ? 1 : 0, f: c.f ? 1 : 0, set: 1 } : { a: 0, m: 0, f: 0, set: 0 };
    w.dataLayer = w.dataLayer || [];
    function g() { w.dataLayer.push(arguments); }
    var k = w.ickConsent;
    g('consent', 'default', {
        ad_storage: k.m ? 'granted' : 'denied',
        ad_user_data: k.m ? 'granted' : 'denied',
        ad_personalization: k.m ? 'granted' : 'denied',
        analytics_storage: k.a ? 'granted' : 'denied',
        functionality_storage: 'granted',
        personalization_storage: 'denied',
        security_storage: 'granted',
        wait_for_update: 500
    });
    g('set', 'ads_data_redaction', !k.m);
    /* Run fn now if category (a = analytics, m = marketing, f = live chat) is allowed, otherwise once it is. */
    w.ickQueue = w.ickQueue || [];
    w.ickOnConsent = function (cat, fn) { if (w.ickConsent[cat]) { try { fn(); } catch (e) {} } else { w.ickQueue.push([cat, fn]); } };
})(window, document);
</script>
<?php } ?>
