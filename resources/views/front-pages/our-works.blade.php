@extends('layouts.app')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/our-works/our-works.css')}}" />
@endpush

@section('content')

@php
  $works = [
    'archana' => [
      'dir' => 'E-Commerce', 'cat' => 'E-Commerce Website', 'title' => 'Archana Saree',
      'desc' => 'A premium online store for sarees and lehengas, with occasion-wise collections, smooth checkout, secure payment and a customer account dashboard.',
      'all' => [0,1,2,4,7],
      'slides' => [
        ['archana-saare-home.webp','Archana Saree home page'],
        ['archana-saare-category.webp','Archana Saree category page'],
        ['archana-saare-detail.webp','Archana Saree product detail page'],
        ['archana-saare-cart.webp','Archana Saree cart page'],
        ['archana-saare-checkout.webp','Archana Saree checkout page'],
        ['archana-saare-payment.webp','Archana Saree payment page'],
        ['archana-saare-thanks.webp','Archana Saree order confirmation page'],
        ['archana-saare-dashboard.webp','Archana Saree customer dashboard'],
      ],
    ],
    'jsv' => [
      'dir' => 'business-development', 'cat' => 'Business Website', 'title' => 'JSV Hyundai',
      'desc' => 'An authorized Hyundai dealership website in Lucknow with car models, service booking, showroom locations and instant enquiry forms.',
      'slides' => [
        ['jsvhyundai-home.webp','JSV Hyundai home page'],
        ['jsvhyundai-detail.webp','JSV Hyundai car detail page'],
        ['jsvhyundai-service.webp','JSV Hyundai service booking page'],
        ['jsvhyundai-about.webp','JSV Hyundai about page'],
        ['jsvhyundai-contact.webp','JSV Hyundai contact page'],
      ],
    ],
    'drbhawan' => [
      'dir' => 'business-development', 'cat' => 'Business Website', 'title' => 'Dr. Bhawan Nangarwal',
      'desc' => 'A personal brand website for a consultant neurosurgeon, featuring expertise, research papers, media coverage, events and patient appointment queries.',
      'slides' => [
        ['drbhawanneuro-home.webp','Dr. Bhawan Nangarwal home page'],
        ['drbhawanneuro-about.webp','Dr. Bhawan Nangarwal about page'],
        ['drbhawanneuro-research.webp','Dr. Bhawan Nangarwal research page'],
        ['drbhawanneuro-media.webp','Dr. Bhawan Nangarwal media page'],
        ['drbhawanneuro-event.webp','Dr. Bhawan Nangarwal events page'],
        ['drbhawanneuro-contact.webp','Dr. Bhawan Nangarwal contact page'],
      ],
    ],
    'tirkey' => [
      'dir' => 'business-development', 'cat' => 'Business Website', 'title' => 'Tirkey International',
      'desc' => 'A recruitment and visa consultancy website helping job seekers explore Gulf job openings, immigration services and apply online with ease.',
      'slides' => [
        ['Tirkeyhome.webp','Tirkey International home page'],
        ['Tirkeyabout.webp','Tirkey International about page'],
        ['Tirkeyindusrtry.webp','Tirkey International recruitment industry page'],
        ['Tirkeycontact.webp','Tirkey International contact page'],
      ],
    ],
    'indo' => [
      'dir' => 'custom-website', 'cat' => 'Custom Website', 'title' => 'Indo Tours & Adventures',
      'desc' => 'A custom travel booking website with tour search, package listings, attraction guides and quick enquiry for India and international trips.',
      'all' => [0,1,2,3,6],
      'slides' => [
        ['indotour-home.webp','Indo Tours home page'],
        ['indotour-listing.webp','Indo Tours tour listing page'],
        ['indotour-detail.webp','Indo Tours package detail page'],
        ['indotour-attraction.webp','Indo Tours attractions page'],
        ['indotour-attraction-detail.webp','Indo Tours attraction detail page'],
        ['indotour-about.webp','Indo Tours about page'],
        ['indotour-contact.webp','Indo Tours contact page'],
      ],
    ],
    'ashton' => [
      'dir' => 'custom-website', 'cat' => 'Custom Website', 'title' => 'Ashton & Well',
      'desc' => 'A custom corporate services website for business setup in Dubai, covering Mainland, Free Zone and Offshore packages, visas, licenses and bank accounts.',
      'slides' => [
        ['ashtonwell-home.webp','Ashton & Well home page'],
        ['ashtonwell-offshore.webp','Ashton & Well offshore company page'],
        ['ashtonwell-bank-accounet.webp','Ashton & Well bank account page'],
        ['ashtonwell-about.webp','Ashton & Well about page'],
        ['ashtonwell-career.webp','Ashton & Well career page'],
        ['ashtonwell-contact.webp','Ashton & Well contact page'],
      ],
    ],
    'nuvem' => [
      'dir' => 'custom-website', 'cat' => 'Custom Website', 'title' => 'Nuvem Print',
      'desc' => 'A custom website for a digital book and large format printer, with service pages, latest work showcase, quote requests and a customer portal.',
      'slides' => [
        ['pmmg-home.webp','Nuvem Print home page'],
        ['pmmg-whatWeDo.webp','Nuvem Print services page'],
        ['pmmg-latest-work.webp','Nuvem Print latest work page'],
        ['pmmg-qouts.webp','Nuvem Print request a quote page'],
        ['pmmg-bluk.webp','Nuvem Print bulk enquiry page'],
        ['pmmg-about.webp','Nuvem Print about page'],
        ['pmmg-contact.webp','Nuvem Print contact page'],
      ],
    ],
    'bookempire' => [
      'dir' => 'custom-website', 'cat' => 'Custom Website', 'title' => 'Book Empire',
      'desc' => 'A custom short-run book printing website with instant pricing, book tools, online ordering and free quote requests for authors and publishers.',
      'slides' => [
        ['bookempire-home.webp','Book Empire home page'],
        ['bookempire-price.webp','Book Empire instant price page'],
        ['bookempire-series.webp','Book Empire book series page'],
        ['bookempire-order.webp','Book Empire online order page'],
        ['bookempire-contact.webp','Book Empire contact page'],
      ],
    ],
    'b2b' => [
      'dir' => 'E-Commerce', 'cat' => 'E-Commerce Website', 'title' => 'B2B Gifts India',
      'desc' => 'A corporate gifting store with bulk order options, customised gift hampers, welcome kits and enquiry forms for businesses.',
      'slides' => [
        ['b2bgiftsindia-home.webp','B2B Gifts India home page'],
        ['b2bgiftsindia-listing.webp','B2B Gifts India product listing page'],
        ['b2bgiftsindia-detail.webp','B2B Gifts India product detail page'],
        ['b2bgiftsindia-why-us.webp','B2B Gifts India why choose us page'],
        ['b2bgiftsindia-about.webp','B2B Gifts India about page'],
        ['b2bgiftsindia-blog-listing.webp','B2B Gifts India blog listing page'],
        ['b2bgiftsindia-blog-detail.webp','B2B Gifts India blog detail page'],
        ['b2bgiftsindia-contact.webp','B2B Gifts India contact page'],
      ],
    ],
    'oriza' => [
      'dir' => 'E-Commerce', 'cat' => 'E-Commerce Website', 'title' => 'Oriza',
      'desc' => 'An elegant Chikankari fashion store with curated collections, product details, cart, checkout and a seamless online payment flow.',
      'slides' => [
        ['oriza-home.webp','Oriza home page'],
        ['oriza-listing.webp','Oriza product listing page'],
        ['oriza-home-detail.webp','Oriza product detail page'],
        ['oriza-cart.webp','Oriza cart page'],
        ['oriza-checkout.webp','Oriza checkout page'],
        ['oriza-payment.webp','Oriza payment page'],
        ['oriza-thanks.webp','Oriza order confirmation page'],
        ['oriza-dashboard.webp','Oriza customer dashboard'],
      ],
    ],
    'izharson' => [
      'dir' => 'E-Commerce', 'cat' => 'E-Commerce Website', 'title' => 'Izharson Perfumers',
      'desc' => 'An online store for premium attars and perfumes, with category browsing, best sellers, gift sets and a secure customer account.',
      'slides' => [
        ['izharsonperfumers-home.webp','Izharson Perfumers home page'],
        ['izharsonperfumers-listing.webp','Izharson Perfumers product listing page'],
        ['izharsonperfumers-detail.webp','Izharson Perfumers product detail page'],
        ['izharsonperfumers-login.webp','Izharson Perfumers login page'],
        ['izharsonperfumers-dashboard.webp','Izharson Perfumers customer dashboard'],
      ],
    ],
    'aparatus' => [
      'dir' => 'E-Commerce', 'cat' => 'E-Commerce Website', 'title' => 'Aparatus Pastime',
      'desc' => 'A kids toys and games store with age-wise shopping, hobby categories, easy product discovery and a parent account dashboard.',
      'slides' => [
        ['aparatuspastime-home.webp','Aparatus Pastime home page'],
        ['aparatuspastime-listing.webp','Aparatus Pastime product listing page'],
        ['aparatuspastime-all-listing.webp','Aparatus Pastime all products page'],
        ['aparatuspastime-detail.webp','Aparatus Pastime product detail page'],
        ['aparatuspastime-login.webp','Aparatus Pastime login page'],
        ['aparatuspastime-dashboard.webp','Aparatus Pastime customer dashboard'],
        ['aparatuspastime-about.webp','Aparatus Pastime about page'],
        ['aparatuspastime-contact.webp','Aparatus Pastime contact page'],
      ],
    ],
    'pashughar' => [
      'dir' => 'Classified%20Portals', 'cat' => 'Classified Portal', 'title' => 'PashuGhar',
      'desc' => 'A livestock and dairy classifieds marketplace where sellers post ads, buyers browse by category and connect through direct enquiries across India.',
      'all' => [0,1,3,4,5],
      'slides' => [
        ['pashughar-home.webp','PashuGhar home page'],
        ['pashughar-category.webp','PashuGhar categories page'],
        ['pashughar-all-listing.webp','PashuGhar all listings page'],
        ['pashughar-detail.webp','PashuGhar ad detail page'],
        ['pashughar-login.webp','PashuGhar login page'],
        ['pashughar-dashboard.webp','PashuGhar user dashboard'],
      ],
    ],
    'apnashaher' => [
      'dir' => 'Classified%20Portals', 'cat' => 'Classified Portal', 'title' => 'ApnaShaher',
      'desc' => 'A local business directory where coaching institutes list their profiles, choose visibility plans and get discovered by students in their city.',
      'slides' => [
        ['apnashaher-home.webp','ApnaShaher home page'],
        ['apnashaher-category.webp','ApnaShaher category listing page'],
        ['apnashaher-instiute.webp','ApnaShaher institute page'],
        ['apnashaher-pricing.webp','ApnaShaher pricing plans page'],
        ['apnashaher-why-us.webp','ApnaShaher why choose us page'],
        ['apnashaher-login.webp','ApnaShaher login page'],
        ['apnashaher-blog-listing.webp','ApnaShaher blog listing page'],
        ['apnashaher-blog-detail.webp','ApnaShaher blog detail page'],
        ['apnashaher-helpsupport.webp','ApnaShaher help and support page'],
        ['apnashaher-contact.webp','ApnaShaher contact page'],
      ],
    ],
    'examtime' => [
      'dir' => 'E-Learning-LMS', 'cat' => 'E-Learning & LMS Platform', 'title' => 'The Exam Time',
      'desc' => 'An online learning platform for civil service aspirants offering live classes, mock interviews, test series and on-demand teacher support for UPSC and state PSC exams.',
      'all' => [0,1,3,4,5],
      'slides' => [
        ['theexamtime-home.webp','The Exam Time home page'],
        ['theexamtime-liveclass.webp','The Exam Time live classes page'],
        ['theexamtime-classroom.webp','The Exam Time online classroom page'],
        ['theexamtime-live-interview.webp','The Exam Time live mock interview page'],
        ['theexamtime-call-on.webp','The Exam Time teacher on call page'],
        ['theexamtime-studentlogin.webp','The Exam Time student login page'],
        ['theexamtime-teacherlogin.webp','The Exam Time teacher login page'],
      ],
    ],
    'adhyayanam' => [
      'dir' => 'E-Learning-LMS', 'cat' => 'E-Learning & LMS Platform', 'title' => 'Adhyayanam',
      'desc' => 'A complete exam-preparation portal where students browse courses, test series and study material by exam, follow daily current affairs and watch short booster videos.',
      'slides' => [
        ['adhyayanam-home.webp','Adhyayanam home page'],
        ['adhyayanam-course.webp','Adhyayanam courses listing page'],
        ['adhyayanam-test-series.webp','Adhyayanam test series page'],
        ['adhyayanam-study-meterial.webp','Adhyayanam study material page'],
        ['adhyayanam-current-afair.webp','Adhyayanam current affairs page'],
        ['adhyayanam-sutdent-corner.webp','Adhyayanam student corner daily booster videos page'],
      ],
    ],
    'raceias' => [
      'dir' => 'E-Learning-LMS', 'cat' => 'Coaching Institute Website', 'title' => 'Race IAS',
      'desc' => 'A UPSC coaching institute website with foundation programs, books, downloadable test explanations, scholarship applications and multi-branch student enquiry.',
      'slides' => [
        ['rice-home.webp','Race IAS home page'],
        ['rice-course.webp','Race IAS foundation course page'],
        ['rice-resourse.webp','Race IAS books and study resources page'],
        ['rice-downloads.webp','Race IAS downloads page'],
        ['rice-schlership.webp','Race IAS scholarship form page'],
        ['rice-contact.webp','Race IAS student enquiry and contact page'],
      ],
    ],
    'prakash' => [
      'dir' => 'news-portals', 'cat' => 'News Portal', 'title' => 'Prakash Prabhaw News',
      'desc' => 'A Hindi news portal bringing live updates, video stories and trending headlines from Uttar Pradesh and across India, with category-wise browsing and reader login.',
      'all' => [0,1,2,3,5],
      'slides' => [
        ['prakash-home.webp','Prakash Prabhaw News home page'],
        ['prakash-listing.webp','Prakash Prabhaw News category listing page'],
        ['prakash-detail.webp','Prakash Prabhaw News article detail page'],
        ['prakash-video.webp','Prakash Prabhaw News videos page'],
        ['prakash-video-detail.webp','Prakash Prabhaw News video detail page'],
        ['prakash-login.webp','Prakash Prabhaw News login popup'],
      ],
    ],
    'tejyug' => [
      'dir' => 'news-portals', 'cat' => 'News Portal', 'title' => 'Tejyug News',
      'desc' => 'A Hindi news website covering state, crime, politics and viral videos, with e-paper access and a dedicated reporter login for publishing stories.',
      'slides' => [
        ['tejyug-home.webp','Tejyug News home page'],
        ['tejyug-listing.webp','Tejyug News state news listing page'],
        ['tejyug-detail.webp','Tejyug News article detail page'],
        ['tejyug-video.webp','Tejyug News videos page'],
        ['tejyug-login.webp','Tejyug News reporter login page'],
      ],
    ],
    'helpchildren' => [
      'dir' => 'Trust-NGO', 'cat' => 'Trust & NGO', 'title' => 'Help the Children',
      'desc' => 'A charitable trust website showcasing health, education and women empowerment programs, field stories and events, with easy bank and UPI donation options.',
      'all' => [0,1,2,3,5],
      'slides' => [
        ['helpthechildren-home.webp','Help the Children home page'],
        ['helpthechildren-about.webp','Help the Children about us page'],
        ['helpthechildren-what-we-do.webp','Help the Children programs page'],
        ['helpthechildren-gallery.webp','Help the Children photo and video gallery page'],
        ['helpthechildren-news.webp','Help the Children news centre page'],
        ['helpthechildren-donate.webp','Help the Children bank detail and UPI donation page'],
      ],
    ],
    'smile' => [
      'dir' => 'Trust-NGO', 'cat' => 'Trust & NGO', 'title' => 'Smile Child Care Foundation',
      'desc' => 'A 12A and 80G certified child welfare foundation focused on nutrition, education and healthcare, with a secure online donation form and event gallery.',
      'slides' => [
        ['smilechildcarefoundation-home.webp','Smile Child Care Foundation home page'],
        ['smilechildcarefoundation-about.webp','Smile Child Care Foundation about us page'],
        ['smilechildcarefoundation-program.webp','Smile Child Care Foundation programme page'],
        ['smilechildcarefoundation-gallery.webp','Smile Child Care Foundation image gallery page'],
        ['smilechildcarefoundation-donate.webp','Smile Child Care Foundation online donation page'],
        ['smilechildcarefoundation-contact.webp','Smile Child Care Foundation contact page'],
      ],
    ],
  ];

  $tabs = [
    'all'        => ['archana','jsv','indo','examtime','pashughar','prakash','helpchildren'],
    'Business'   => ['jsv','drbhawan','tirkey'],
    'Custom'     => ['indo','ashton','nuvem','bookempire'],
    'Ecommerce'  => ['archana','b2b','oriza','izharson','aparatus'],
    'Classified' => ['pashughar','apnashaher'],
    'Elearning'  => ['examtime','adhyayanam','raceias'],
    'News'       => ['prakash','tejyug'],
    'Trust'      => ['helpchildren','smile'],
  ];
@endphp

  <main>

    @include('partials.hero', [
      'video' => 'assets/video/effect8.mp4',
      'poster' => 'assets/video/poster/effect8.webp',
      'default' => [
        'eyebrow' => 'OUR WORK',
        'heading' => 'Digital Work Designed To Be Remembered.',
        'description' => 'From websites, web applications and e-commerce to LMS, digital marketing, mobile apps, graphics and video. Explore what we create.',
        'primary_text' => 'Explore Our Work',
        'primary_url' => '#our-work',
        'secondary_text' => 'Start Your Project',
        'secondary_url' => '#enquire',
      ],
    ])

    <section class="our-work" id="our-work">
  <div class="container">
    <div class="heading">
      <span class="eyebrow"><span class="eyebrow-line"></span>OUR WORK</span>
      <h2>
        Digital Experiences We've Built
        <span>For Growing Businesses.</span>
      </h2>
      <p>
        Explore selected Web Mingo work across websites, applications,
        marketing and creative services.
      </p>
    </div>

    <div class="work-layout">
      <ul class="work-tab-nav">
        <li class="work-tab-btn active" data-work-tab="all"><span>All Work</span><i>↗</i></li>
        <li class="work-tab-btn" data-work-tab="Business"><span>Business Website</span><i>↗</i></li>
        <li class="work-tab-btn" data-work-tab="Custom"><span>Custom Website</span><i>↗</i></li>
        <li class="work-tab-btn" data-work-tab="Ecommerce"><span>E-Commerce</span><i>↗</i></li>
        <li class="work-tab-btn" data-work-tab="Classified"><span>Classified Portals</span><i>↗</i></li>
        <li class="work-tab-btn" data-work-tab="Elearning"><span>E-Learning &amp; LMS</span><i>↗</i></li>
        <li class="work-tab-btn" data-work-tab="News"><span>News Portals</span><i>↗</i></li>
        <li class="work-tab-btn" data-work-tab="Trust"><span>Trust &amp; NGO</span><i>↗</i></li>
      </ul>

      <div class="work-panels">

        @foreach ($tabs as $tabKey => $ids)
        <div class="work-panel{{ $tabKey === 'all' ? ' active' : '' }}" data-work-tab="{{ $tabKey }}">
          <div class="work-grid">

            @foreach ($ids as $id)
              @php
                $w = $works[$id];
                $slides = ($tabKey === 'all' && isset($w['all']))
                  ? array_intersect_key($w['slides'], array_flip($w['all']))
                  : $w['slides'];
                $firstItem = ($tabKey === 'all' && $loop->first);
              @endphp
            <article class="work-item">
              <div class="work-item__media is-browser is-scroll">
                <div class="swiper work-swiper">
                  <div class="swiper-wrapper">
                    @foreach ($slides as $s)
                    @php $url = asset('assets/images/portfolio/' . $w['dir'] . '/' . $s[0]); @endphp
                    <div class="swiper-slide">
                      <div class="shot">
                        @if ($firstItem && $loop->first)
                        <img src="{{ $url }}" alt="{{ $s[1] }}" fetchpriority="high" decoding="async" />
                        @else
                        <img data-src="{{ $url }}" alt="{{ $s[1] }}" decoding="async" />
                        @endif
                      </div>
                    </div>
                    @endforeach
                  </div>
                </div>
                <button type="button" class="work-nav work-prev" aria-label="Previous page">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6"></polyline>
                  </svg>
                </button>
                <button type="button" class="work-nav work-next" aria-label="Next page">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="9 18 15 12 9 6"></polyline>
                  </svg>
                </button>
              </div>
              <div class="work-item__info">
                <span class="work-item__cat">{{ $w['cat'] }}</span>
                <h4>{{ $w['title'] }}</h4>
                <p>{{ $w['desc'] }}</p>
                <i>↗</i>
              </div>
            </article>
            @endforeach

          </div>
        </div>
        @endforeach

      </div>
    </div>
  </div>
</section>

    <div class="container">
      <div class="cta-promo">
        <div class="cta-promo__inner">
          <span class="cta-promo__eyebrow">STILL HAVE QUESTIONS?</span>
          <h3 class="cta-promo__heading">
            Get Clear Answers For Your Digital Challenges.
          </h3>
          <p class="cta-promo__sub">
            If you cannot find the answer you are looking for, talk to our
            team. We can understand your requirement, explain the options and
            help you identify the right next step for your business.
          </p>
          <div class="cta-promo__actions">
            <button class="btn btn-white" data-model=".enquire-pop">
              Get A Free Consultation <i>↗</i>
            </button>
            <a href="javascript:void(0)" class="btn btn-outline-white">
              Talk To Our Team <i>↗</i>
            </a>
          </div>
        </div>
      </div>
    </div>
  </main>


@endsection


@push('scripts')
  <script>
    (function ($) {
      var PRELOAD_MARGIN = "1400px 0px"; 
      var DEBOUNCE = 100;                
      var MAX_PARALLEL = 3;          
      var SPEED = 300;                  

      var saveData = !!(navigator.connection && navigator.connection.saveData);
      var canHover = window.matchMedia("(hover: hover)").matches;
      var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

      var queue = [];
      var running = 0;

      function markLoaded(img) {
        $(img).closest(".shot").addClass("is-loaded");
      }

      function pump() {
        while (running < MAX_PARALLEL && queue.length) {
          run(queue.shift());
        }
      }

      function run(img) {
        var src = img.getAttribute("data-src");
        if (!src) { pump(); return; }
        running++;
        img.removeAttribute("data-src");

        var pre = new Image();
        pre.decoding = "async";
        pre.src = src;

        var finish = function () {
          img.src = src;
          markLoaded(img);
          running--;
          pump();
        };

        if (pre.decode) {
          pre.decode().then(finish, finish);
        } else {
          pre.onload = pre.onerror = finish;
        }
      }

      function enqueue(img, urgent) {
        if (!img.getAttribute("data-src") || img.__queued) return;
        img.__queued = true;
        if (urgent) queue.unshift(img); else queue.push(img);
        pump();
      }

      function cancelPending(el) {
        queue = queue.filter(function (img) {
          if ($.contains(el, img)) { img.__queued = false; return false; }
          return true;
        });
      }

      function loadAround(sw) {
        var a = sw.activeIndex;
        var reach = saveData ? 0 : 2;
        for (var i = a; i <= a + reach; i++) {
          if (!sw.slides[i]) continue;
          $(sw.slides[i]).find("img[data-src]").each(function () {
            enqueue(this, i === a);
          });
        }
      }

      function setup(el) {
        if (el.__sw) return el.__sw;

        var $item = $(el);
        var $m = $item.find(".work-item__media");
        var $box = $m.find(".work-swiper");

        var sw = new Swiper($box[0], {
          speed: 600,
          observer: true,
          observeParents: true,
          navigation: {
            nextEl: $m.find(".work-next")[0],
            prevEl: $m.find(".work-prev")[0],
          },
        });
        el.__sw = sw;

        $item.find("img[src]").each(function () {
          var img = this;
          if (img.complete) markLoaded(img);
          else img.addEventListener("load", function () { markLoaded(img); }, { once: true });
        });

        function move(down) {
          var $shot = $(sw.slides[sw.activeIndex]).find(".shot");
          var dist = $shot.height() - $box.height();

          $m.find(".shot").css({ transition: "transform .8s ease", transform: "none" });

          if (down && dist > 0 && $shot.hasClass("is-loaded")) {
            $shot.css({
              transition: "transform " + (dist / SPEED) + "s linear",
              transform: "translateY(-" + dist + "px)",
            });
          }
        }

        if (canHover && !reduceMotion) {
          $item.on("mouseenter", function () { move(true); });
          $item.on("mouseleave", function () { move(false); });
          sw.on("slideChangeTransitionStart", function () { move(false); });
          sw.on("slideChangeTransitionEnd", function () {
            if ($item.is(":hover")) move(true);
          });
        }

        sw.on("slideChange", function () { loadAround(sw); });

        return sw;
      }

      function activate(el) {
        loadAround(setup(el));
      }

      var items = document.querySelectorAll(".our-work .work-item");
      var io = null;

      if ("IntersectionObserver" in window) {
        io = new IntersectionObserver(function (entries) {
          entries.forEach(function (e) {
            var el = e.target;
            clearTimeout(el.__t);
            if (e.isIntersecting) {
              el.__t = setTimeout(function () { activate(el); }, DEBOUNCE);
            } else {
              cancelPending(el);
            }
          });
        }, { rootMargin: PRELOAD_MARGIN });

        Array.prototype.forEach.call(items, function (el) { io.observe(el); });
      } else {
        $(".work-panel.active .work-item").each(function () { activate(this); });
      }

      var $btns = $(".work-tab-btn");
      var $panels = $(".work-panel");
      var $layout = $(".our-work .work-layout");

      $btns.on("click", function () {
        var key = $(this).attr("data-work-tab");

        if (!$(this).hasClass("active")) {
          $btns.removeClass("active");
          $(this).addClass("active");
          $panels.removeClass("active")
                 .filter('[data-work-tab="' + key + '"]').addClass("active");

          if (!io) {
            $(".work-panel.active .work-item").each(function () { activate(this); });
          }
        }

        var top = Math.max($layout.offset().top - 100, 0);
        requestAnimationFrame(function () {
          window.scrollTo({ top: top, behavior: reduceMotion ? "auto" : "smooth" });
        });
      });
    })(jQuery);
  </script>
@endpush