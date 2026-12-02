{{-- Optional tracking set in Admin > Trust & tracking. Each loads only when its ID is filled in (GTM is in the layout). --}}
@if($adsId = setting('google_ads_id'))
<script async src="https://www.googletagmanager.com/gtag/js?id={{ $adsId }}"></script>
<script>window.dataLayer = window.dataLayer || []; function gtag(){ dataLayer.push(arguments); } gtag('js', new Date()); gtag('config', @js($adsId));</script>
@endif
@if($pixel = setting('meta_pixel_id'))
<script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init', @js($pixel)); fbq('track', 'PageView');</script>
@endif
@if($clarity = setting('clarity_id'))
<script>(function(c,l,a,r,i,t,y){c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);})(window,document,"clarity","script",@js($clarity));</script>
@endif
