{{--
    Google Tag Manager + conversion events. Included in the <head> of every public page
    (layouts/app, layouts/landing-page and the ad landing pages).

    dataLayer events (for Google Ads conversions in GTM):
      call_click      - any tel: link (header, floating button, page buttons)
      whatsapp_click  - any wa.me / api.whatsapp.com link (incl. the floating button)
      booking_submit  - booking form on an ad landing page (pushed by that page)
    Each event has page_url, page_path and service_name (no personal data).
--}}
<script>
    window.dataLayer = window.dataLayer || [];
    (function () {
        function serviceName() {
            var b = document.body;
            if (b && b.getAttribute('data-service')) return b.getAttribute('data-service');
            var h1 = document.querySelector('h1');
            return h1 ? h1.textContent.replace(/\s+/g, ' ').trim() : document.title;
        }
        // Push one event; extra fields are added to it. Exposed for page scripts (booking form).
        window.essenTrack = function (event, extra) {
            var data = { event: event, page_url: location.origin + location.pathname, page_path: location.pathname, service_name: serviceName() };
            for (var k in (extra || {})) { if (Object.prototype.hasOwnProperty.call(extra, k)) data[k] = extra[k]; }
            window.dataLayer.push(data);
            return data;
        };
        document.addEventListener('click', function (e) {
            var a = e.target && e.target.closest ? e.target.closest('a[href]') : null;
            if (!a) return;
            var href = a.getAttribute('href') || '';
            var where = a.closest('header, nav, footer, .modal') ? (a.closest('.modal') ? 'popup' : a.closest('footer') ? 'footer' : 'header')
                : (a.closest('[style*="position: fixed"], .lp-floating-action') ? 'floating_button' : 'page');
            if (/^tel:/i.test(href)) {
                window.essenTrack('call_click', { link_url: href, click_location: where });
            } else if (/^(https?:\/\/(wa\.me|api\.whatsapp\.com|web\.whatsapp\.com)\/|whatsapp:)/i.test(href)) {
                window.essenTrack('whatsapp_click', { link_url: href.split('?')[0], click_location: where });
            }
        }, true);
    })();
</script>
@if(! ($skipGtm ?? false) && app()->environment('production') && !in_array(request()->getHost(), ['127.0.0.1', 'localhost']))
<!-- Google Tag Manager & Google Analytics (loaded on first interaction or 5 s after load, to keep the first render fast) -->
<script>
    function gtag() { dataLayer.push(arguments); }
    gtag('js', new Date());
    gtag('config', '{{ config('seo.ga4_id') }}');

    function loadAnalyticsServices() {
        var gaScript = document.createElement('script');
        gaScript.async = true;
        gaScript.src = 'https://www.googletagmanager.com/gtag/js?id={{ config('seo.ga4_id') }}';
        document.head.appendChild(gaScript);

        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src = 'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', '{{ config('seo.gtm_id') }}');
    }

    // Load the tags on the first user interaction, or 5 s after the page has loaded,
    // so they never compete with the first render (keeps LCP/TBT and third-party cookies out of page load).
    // Events pushed before that wait in dataLayer and are sent when GTM starts.
    (function () {
        var started = false;
        var events = ['scroll', 'pointerdown', 'keydown', 'touchstart', 'mousemove'];
        function start() {
            if (started) return;
            started = true;
            events.forEach(function (e) { window.removeEventListener(e, start); });
            loadAnalyticsServices();
        }
        events.forEach(function (e) { window.addEventListener(e, start, { passive: true }); });
        window.addEventListener('load', function () { setTimeout(start, 5000); });
    })();
</script>
@endif
