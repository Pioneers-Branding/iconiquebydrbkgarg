<?php
/**
 * Site-wide compliance footer. Include once per page, just before </body>
 * (the shared footers already do this). Outputs:
 *   1. AI-generated content disclaimer + medical disclaimer + policy links
 *   2. Cookie consent banner and preferences dialog (DPDP Act 2023)
 *   3. Privacy notice + consent checkbox added to every enquiry/appointment form
 */
include_once __DIR__ . '/config.php';
if (!defined('ICK_COMPLIANCE_FOOTER')) { define('ICK_COMPLIANCE_FOOTER', 1);
$ickUrl = rtrim($ICK['site_url'], '/');
?>
<style>
.ick-compliance{background:#111;color:#cfcfcf;font-family:Montserrat,Arial,sans-serif;font-size:12.5px;line-height:1.6;padding:14px 0 16px;text-align:left}
.ick-compliance .ick-wrap{max-width:1140px;margin:0 auto;padding:0 16px}
.ick-compliance p{margin:0 0 8px;font-size:12.5px;color:#cfcfcf}
.ick-compliance strong{color:#fff}
.ick-compliance a,.ick-compliance button.ick-link{color:#d1ad6c;text-decoration:underline;background:none;border:0;padding:0;font:inherit;cursor:pointer}
.ick-compliance .ick-links{margin:6px 0 0;font-size:12.5px}
.ick-compliance .ick-links span{color:#777;margin:0 6px}
#ick-cookie-banner{position:fixed;left:0;right:0;bottom:0;z-index:2147483000;background:#1b1b1b;color:#eee;font-family:Montserrat,Arial,sans-serif;font-size:13.5px;line-height:1.55;box-shadow:0 -4px 18px rgba(0,0,0,.35);padding:16px;display:none}
#ick-cookie-banner .ick-inner{max-width:1140px;margin:0 auto;display:flex;flex-wrap:wrap;gap:12px 20px;align-items:center;justify-content:space-between}
#ick-cookie-banner p{margin:0;flex:1 1 420px;color:#eee;font-size:13.5px}
#ick-cookie-banner a{color:#d1ad6c;text-decoration:underline}
.ick-btns{display:flex;flex-wrap:wrap;gap:8px}
.ick-btn{font:600 13px/1 Montserrat,Arial,sans-serif;padding:11px 18px;border-radius:4px;border:1px solid #d1ad6c;cursor:pointer;min-width:110px}
.ick-btn-solid{background:#d1ad6c;color:#111}
.ick-btn-ghost{background:transparent;color:#d1ad6c}
#ick-cookie-modal{position:fixed;inset:0;z-index:2147483001;background:rgba(0,0,0,.6);display:none;align-items:center;justify-content:center;padding:16px;font-family:Montserrat,Arial,sans-serif}
#ick-cookie-modal .ick-dialog{background:#fff;color:#222;max-width:560px;width:100%;max-height:90vh;overflow:auto;border-radius:6px;padding:22px}
#ick-cookie-modal h2{font-size:19px;margin:0 0 8px;color:#111}
#ick-cookie-modal p{font-size:13.5px;margin:0 0 10px;color:#333}
.ick-cat{border-top:1px solid #e5e5e5;padding:12px 0}
.ick-cat label{display:flex;gap:10px;align-items:flex-start;font-weight:600;font-size:14px;color:#111;margin:0;cursor:pointer}
.ick-cat input{margin-top:4px;width:17px;height:17px;flex:0 0 auto}
.ick-cat small{display:block;font-weight:400;color:#555;font-size:12.5px;margin-top:2px}
#ick-cookie-modal .ick-btns{margin-top:12px;justify-content:flex-end}
#ick-cookie-modal .ick-btn-ghost{color:#8a6a2c;border-color:#8a6a2c}
.ick-form-consent{display:block;width:100%;clear:both;text-align:left;margin:10px 0 12px;font-size:12px;line-height:1.5;color:inherit}
.ick-form-consent label{display:flex!important;gap:8px;align-items:flex-start;font-weight:400!important;font-size:12px!important;line-height:1.5!important;margin:0!important;cursor:pointer;color:inherit;text-transform:none!important;letter-spacing:normal!important;width:auto!important;float:none!important}
.ick-form-consent input[type=checkbox]{width:16px!important;height:16px!important;min-width:16px;margin:2px 0 0!important;flex:0 0 auto;display:inline-block!important;opacity:1!important;position:static!important;-webkit-appearance:checkbox;appearance:auto}
.ick-form-consent a{color:inherit;text-decoration:underline}
</style>

<div class="ick-compliance" role="contentinfo" aria-label="Disclaimers and privacy">
  <div class="ick-wrap">
    <p><strong>AI-Generated Content Disclaimer:</strong> Certain images, illustrations, or textual content on this website may be generated or assisted by artificial intelligence (AI). Such content is intended for informational and illustrative purposes only. AI-generated images do not depict actual patients or real treatment results, and individual outcomes vary from person to person.</p>
    <p><strong>Medical Disclaimer:</strong> Information on this website is for general awareness only and is not a substitute for professional medical advice, diagnosis or treatment. Please consult a qualified doctor before making any decision about a procedure.</p>
    <p class="ick-links">
      <a href="<?php echo $ickUrl; ?>/privacy-policy.php">Privacy Policy</a><span>|</span>
      <a href="<?php echo $ickUrl; ?>/privacy-policy.php#cookies">Cookie Policy</a><span>|</span>
      <button type="button" class="ick-link" data-ick-open-cookies>Cookie Settings</button><span>|</span>
      <a href="<?php echo $ickUrl; ?>/disclaimer.php">Medical Disclaimer</a>
    </p>
  </div>
</div>

<div id="ick-cookie-banner" role="region" aria-label="Cookie consent">
  <div class="ick-inner">
    <p>We use strictly necessary cookies to run this website. With your permission, we would also like to use analytics cookies to understand how the site is used, marketing cookies (Google, Meta) to measure our advertising, and live-chat cookies (tawk.to). These stay off unless you choose otherwise. You can change your choice at any time from "Cookie Settings" in the footer. <a href="<?php echo $ickUrl; ?>/privacy-policy.php#cookies">Learn more</a></p>
    <div class="ick-btns">
      <button type="button" class="ick-btn ick-btn-ghost" data-ick-reject>Reject all</button>
      <button type="button" class="ick-btn ick-btn-ghost" data-ick-open-cookies>Customise</button>
      <button type="button" class="ick-btn ick-btn-solid" data-ick-accept>Accept all</button>
    </div>
  </div>
</div>

<div id="ick-cookie-modal" role="dialog" aria-modal="true" aria-labelledby="ick-cookie-title">
  <div class="ick-dialog">
    <h2 id="ick-cookie-title">Cookie settings</h2>
    <p>Choose which optional cookies you allow. You can withdraw consent at any time, as easily as you gave it. See our <a href="<?php echo $ickUrl; ?>/privacy-policy.php#cookies">Cookie Policy</a>.</p>
    <div class="ick-cat"><label><input type="checkbox" checked disabled> Strictly necessary <small>Needed for the website to work and to remember your cookie choice. Always on.</small></label></div>
    <div class="ick-cat"><label><input type="checkbox" id="ick-cat-a"> Analytics <small>Google Analytics / Tag Manager: anonymous usage statistics to improve the website.</small></label></div>
    <div class="ick-cat"><label><input type="checkbox" id="ick-cat-m"> Marketing <small>Google Ads and Meta Pixel: measure and personalise our advertising.</small></label></div>
    <div class="ick-cat"><label><input type="checkbox" id="ick-cat-f"> Live chat <small>tawk.to chat widget, which sets its own cookies when loaded.</small></label></div>
    <div class="ick-btns">
      <button type="button" class="ick-btn ick-btn-ghost" data-ick-reject>Reject all</button>
      <button type="button" class="ick-btn ick-btn-ghost" data-ick-save>Save choices</button>
      <button type="button" class="ick-btn ick-btn-solid" data-ick-accept>Accept all</button>
    </div>
  </div>
</div>

<script>
(function (w, d) {
    var VERSION = <?php echo json_encode(ICK_CONSENT_VERSION); ?>;
    var POLICY = <?php echo json_encode($ickUrl . '/privacy-policy.php'); ?>;
    var CLINIC = <?php echo json_encode($ICK['clinic_name']); ?>;
    if (!w.ickConsent) { w.ickConsent = { a: 0, m: 0, f: 0, set: 0 }; }
    if (!w.ickQueue) { w.ickQueue = []; }
    if (!w.ickOnConsent) { w.ickOnConsent = function (cat, fn) { if (w.ickConsent[cat]) { fn(); } else { w.ickQueue.push([cat, fn]); } }; }

    var banner = d.getElementById('ick-cookie-banner');
    var modal = d.getElementById('ick-cookie-modal');

    function gtagSafe() { w.dataLayer = w.dataLayer || []; w.dataLayer.push(arguments); }

    function clearCookies(names) {
        var host = location.hostname.replace(/^www\./, '');
        d.cookie.split(';').forEach(function (c) {
            var n = c.split('=')[0].trim();
            for (var i = 0; i < names.length; i++) {
                if (names[i].test(n)) {
                    ['', '; domain=' + host, '; domain=.' + host, '; domain=' + location.hostname].forEach(function (dm) {
                        d.cookie = n + '=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/' + dm;
                    });
                }
            }
        });
    }

    function apply(c, prev) {
        w.ickConsent = { a: c.a, m: c.m, f: c.f, set: 1 };
        gtagSafe('consent', 'update', {
            ad_storage: c.m ? 'granted' : 'denied',
            ad_user_data: c.m ? 'granted' : 'denied',
            ad_personalization: c.m ? 'granted' : 'denied',
            analytics_storage: c.a ? 'granted' : 'denied'
        });
        gtagSafe('set', 'ads_data_redaction', !c.m);
        gtagSafe({ event: 'ick_consent_update', ick_analytics: !!c.a, ick_marketing: !!c.m, ick_chat: !!c.f });
        if (typeof w.fbq === 'function') { w.fbq('consent', c.m ? 'grant' : 'revoke'); }
        w.ickQueue = w.ickQueue.filter(function (q) { if (c[q[0]]) { try { q[1](); } catch (e) {} return false; } return true; });
        if (prev && ((prev.a && !c.a) || (prev.m && !c.m) || (prev.f && !c.f))) {
            if (!c.a) { clearCookies([/^_ga/, /^_gid$/, /^_gat/]); }
            if (!c.m) { clearCookies([/^_gcl_/, /^_fbp$/, /^_fbc$/]); }
            if (!c.f) { clearCookies([/^Tawk/i, /^twk_/i, /^__tawk/i]); }
            location.reload(); /* scripts already running can only be stopped by reloading */
        }
    }

    function save(c) {
        var prev = w.ickConsent && w.ickConsent.set ? w.ickConsent : null;
        var rec = { v: VERSION, a: c.a ? 1 : 0, m: c.m ? 1 : 0, f: c.f ? 1 : 0, t: new Date().toISOString() };
        d.cookie = 'ick_consent=' + encodeURIComponent(JSON.stringify(rec)) + '; max-age=' + (180 * 24 * 3600) + '; path=/; SameSite=Lax' + (location.protocol === 'https:' ? '; Secure' : '');
        banner.style.display = 'none';
        modal.style.display = 'none';
        apply(rec, prev);
    }

    function openModal() {
        d.getElementById('ick-cat-a').checked = !!w.ickConsent.a;
        d.getElementById('ick-cat-m').checked = !!w.ickConsent.m;
        d.getElementById('ick-cat-f').checked = !!w.ickConsent.f;
        modal.style.display = 'flex';
    }

    d.addEventListener('click', function (e) {
        var t = e.target.closest ? e.target.closest('[data-ick-accept],[data-ick-reject],[data-ick-save],[data-ick-open-cookies]') : null;
        if (!t) { if (e.target === modal) { modal.style.display = 'none'; } return; }
        e.preventDefault();
        if (t.hasAttribute('data-ick-accept')) { save({ a: 1, m: 1, f: 1 }); }
        else if (t.hasAttribute('data-ick-reject')) { save({ a: 0, m: 0, f: 0 }); }
        else if (t.hasAttribute('data-ick-save')) { save({ a: d.getElementById('ick-cat-a').checked, m: d.getElementById('ick-cat-m').checked, f: d.getElementById('ick-cat-f').checked }); }
        else { openModal(); }
    });
    d.addEventListener('keydown', function (e) { if (e.key === 'Escape') { modal.style.display = 'none'; } });

    if (!w.ickConsent.set) { banner.style.display = 'block'; }
    else { apply(w.ickConsent, null); }

    /* ---------- Privacy notice + consent on every form that collects personal data ---------- */
    var n = 0;
    function isLeadForm(f) {
        var mode = f.getAttribute('data-ick-consent');
        if (mode === 'manual' || mode === 'off') { return false; }
        if (f.querySelector('input[type=password]')) { return false; }
        return !!f.querySelector('input[type=tel],input[type=email],input[name=phone],input[name=email],input[name=mobile],input[name=name],input[name=fname]');
    }
    function consentBlock() {
        n++;
        var id = 'ick-consent-' + n;
        var wrap = d.createElement('div');
        wrap.className = 'ick-form-consent';
        wrap.innerHTML = '<label for="' + id + '"><input type="checkbox" id="' + id + '" name="privacy_consent" value="Yes (Privacy Policy ' + VERSION + ')" required>' +
            '<span>I consent to ' + CLINIC + ' collecting and using the details I have entered (including any health information I share) to respond to my enquiry and arrange my consultation, as explained in the <a href="' + POLICY + '" target="_blank" rel="noopener">Privacy Policy</a>. I can withdraw my consent at any time.</span></label>';
        return wrap;
    }
    function fieldCount(el) { return el.querySelectorAll('input:not([type=submit]):not([type=button]):not([type=hidden]):not([type=image]),select,textarea').length; }
    function attach(f) {
        if (f.getAttribute('data-ick-consent-done') || !isLeadForm(f)) { return; }
        f.setAttribute('data-ick-consent-done', '1');
        var block = consentBlock();
        var btn = f.querySelector('[type=submit],button:not([type]),input[type=image]');
        if (!btn) { f.appendChild(block); return; }
        var top = btn;
        while (top.parentNode && top.parentNode !== f && top.parentNode.tagName !== 'FIELDSET') { top = top.parentNode; }
        if (fieldCount(top) === 0) { top.parentNode.insertBefore(block, top); }
        else if (top.nextSibling) { top.parentNode.insertBefore(block, top.nextSibling); }
        else { top.parentNode.appendChild(block); }
    }
    function scan() { var fs = d.getElementsByTagName('form'); for (var i = 0; i < fs.length; i++) { attach(fs[i]); } }
    /* Safety net: block submission (even for scripts that bypass HTML validation) until consent is ticked. */
    d.addEventListener('submit', function (e) {
        var f = e.target, box = f && f.querySelector ? f.querySelector('input[name=privacy_consent]') : null;
        if (box && !box.checked) {
            e.preventDefault(); e.stopImmediatePropagation();
            alert('Please tick the consent box to confirm you agree to us using your details to respond to your enquiry.');
            try { box.focus(); } catch (x) {}
        }
    }, true);
    if (d.readyState === 'loading') { d.addEventListener('DOMContentLoaded', scan); } else { scan(); }
    w.addEventListener('load', scan);
})(window, document);
</script>
<?php } ?>
