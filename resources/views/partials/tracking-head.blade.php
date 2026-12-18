<meta name="google-site-verification" content="kQC09Ci6cyhVCICZem-7V854ez-LRyX5DkYg_EZWuPA" />
<meta name="facebook-domain-verification" content="u4uawfwqo2emyk768btwyog6nmkc0l" />

<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-5C3MCVT');</script>
<!-- End Google Tag Manager -->

<!-- Google tag (gtag.js) GA4 -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-2ZLFLJ108R"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-2ZLFLJ108R');
</script>

<!-- Universal Analytics (UA-138726351-1) removed: dead since July 2023 -->

<!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '369145566574383');
fbq('track', 'PageView');
</script>
<!-- End Meta Pixel Code -->

@if (request()->routeIs('home'))
    @php
        $orgSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => 'WEB MINGO IT SOLUTIONS PVT LTD',
            'url' => 'https://www.webmingo.com/',
            'logo' => 'https://www.webmingo.com/public/assets/images/logo-c.png',
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => '+91-7607770184',
                'contactType' => 'business',
                'availableLanguage' => 'en',
            ],
            'sameAs' => [
                'https://www.facebook.com/webmingoweb',
                'https://twitter.com/webmingoweb',
                'https://www.instagram.com/webmingoweb',
                'https://www.linkedin.com/company/webmingoweb',
            ],
        ];

        $businessSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            'name' => 'Web Mingo IT Solutions Pvt. Ltd.',
            'url' => 'https://www.webmingo.com/',
            'logo' => 'https://www.webmingo.com/public/assets/images/logo-b.png',
            'image' => 'https://www.webmingo.com/public/assets/images/logo-b.png',
            'description' => 'Website Design and Web Development Company in Noida and Lucknow',
            'email' => 'business@webmingo.com',
            'telephone' => '+91-7607770184',
            'foundingDate' => '2016',
            'priceRange' => '$$',
            'openingHours' => 'Mo-Sa 09:00-18:00',
            'address' => [
                [
                    '@type' => 'PostalAddress',
                    'streetAddress' => '1st Floor, Dayal Chamber, 3-Way Road, Ram Mohan Rai Marg, Hazratganj',
                    'addressLocality' => 'Lucknow',
                    'addressRegion' => 'Uttar Pradesh',
                    'postalCode' => '226001',
                    'addressCountry' => 'IN',
                ],
                [
                    '@type' => 'PostalAddress',
                    'streetAddress' => 'Plot No. A-40, i-Thum IT Park, Sector 62',
                    'addressLocality' => 'Noida',
                    'addressRegion' => 'Uttar Pradesh',
                    'postalCode' => '201301',
                    'addressCountry' => 'IN',
                ],
            ],
        ];

        $schemaFlags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT;
    @endphp

    <script type="application/ld+json">{!! json_encode($orgSchema, $schemaFlags) !!}</script>
    <script type="application/ld+json">{!! json_encode($businessSchema, $schemaFlags) !!}</script>
@endif