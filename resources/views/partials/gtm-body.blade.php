@if(! ($skipGtm ?? false) && app()->environment('production') && !in_array(request()->getHost(), ['127.0.0.1', 'localhost']))
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ config('seo.gtm_id') }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
@endif
