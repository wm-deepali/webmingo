@extends('layouts.app')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/eCommerce/commerce.css') }}" />
@endpush

@php
  // WhatsApp icon (used in portfolio buttons)
  $waIcon = '<svg xmlns="http://www.w3.org/2000/svg" width="0.88em" height="1em" viewBox="0 0 448 512"><path d="M0 0h448v512H0z" fill="none"></path><path fill="currentColor" d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222c0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222c0-59.3-25.2-115-67.1-157m-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4l-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2c0-101.7 82.8-184.5 184.6-184.5c49.3 0 95.6 19.2 130.4 54.1s56.2 81.2 56.1 130.5c0 101.8-84.9 184.6-186.6 184.6m101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18c-5.1-1.9-8.8-2.8-12.5 2.8s-14.3 18-17.6 21.8c-3.2 3.7-6.5 4.2-12 1.4c-32.6-16.3-54-29.1-75.5-66c-5.7-9.8 5.7-9.1 16.3-30.3c1.8-3.7.9-6.9-.5-9.7s-12.5-30.1-17.1-41.2c-4.5-10.8-9.1-9.3-12.5-9.5c-3.2-.2-6.9-.2-10.6-.2s-9.7 1.4-14.8 6.9c-5.1 5.6-19.4 19-19.4 46.3s19.9 53.7 22.6 57.4c2.8 3.7 39.1 59.7 94.8 83.8c35.2 15.2 49 16.5 66.6 13.9c10.7-1.6 32.8-13.4 37.4-26.4s4.6-24.1 3.2-26.4c-1.3-2.5-5-3.9-10.5-6.6"></path></svg>';

  $connectCards = [
    ['Custom Developed', 'Built around your products, customers and business requirements—not a one-size-fits-all setup.', '<path d="M4 7h16"></path><path d="M6 4h12l2 3H4l2-3z"></path><path d="M5 7v13h14V7"></path><path d="M9 11h6"></path>'],
    ['Better Shopping Experience', 'Make it easier for customers to explore products, navigate your store and complete purchases.', '<path d="M4 7l8-4 8 4-8 4-8-4z"></path><path d="M4 7v10l8 4 8-4V7"></path><path d="M12 11v10"></path>'],
    ['Mobile-First Experience', 'Designed to provide a smooth shopping experience across smartphones, tablets and desktops.', '<path d="M4 5h2l2 11h10l2-8H7"></path><circle cx="10" cy="20" r="1.5"></circle><circle cx="18" cy="20" r="1.5"></circle>'],
    ['SEO-Ready Structure', 'Built with search-friendly structure, URLs and technical foundations to support organic visibility.', '<rect x="2" y="5" width="20" height="14" rx="2"></rect><path d="M2 10h20"></path><path d="M6 15h4"></path>'],
    ['Simple &amp; Secure Checkout', 'Reduce buying friction with a clear checkout journey and secure payment experience.', '<path d="M5 4h14v16H5z"></path><path d="M8 8h8"></path><path d="M8 12h8"></path><path d="M8 16h5"></path>'],
    ['Built-In Marketing Automation', 'Connect offers, abandoned-cart follow-ups, customer communication and remarketing opportunities to drive more conversions.', '<circle cx="9" cy="8" r="3"></circle><path d="M3 20c0-3.5 2.5-5 6-5"></path><circle cx="17" cy="9" r="2.5"></circle><path d="M13 20c0-2.8 1.7-4.5 4.5-4.5S22 17.2 22 20"></path>'],
  ];

  $tools = [
    ['Payment Gateways', '<rect x="2" y="5" width="20" height="14" rx="2"></rect><path d="M2 10h20"></path>'],
    ['Shipping Partners', '<rect x="1" y="6" width="15" height="11" rx="1"></rect><path d="M16 10h4l3 3v4h-7"></path><circle cx="6" cy="19" r="2"></circle><circle cx="18" cy="19" r="2"></circle>'],
    ['WhatsApp', '<path d="M20.5 11.5a8.5 8.5 0 0 1-12.8 7.3L3 21l2-4.4A8.5 8.5 0 1 1 20.5 11.5z"></path><path d="M8 9.5c.5 2 2 3.5 4 4.5"></path>'],
    ['CRM', '<circle cx="9" cy="8" r="3"></circle><path d="M3 20c0-3.5 2.5-5 6-5"></path><circle cx="17" cy="9" r="2.5"></circle><path d="M13 20c0-2.8 1.7-4.5 4.5-4.5S22 17.2 22 20"></path>'],
    ['ERP', '<rect x="3" y="3" width="18" height="18" rx="2"></rect><path d="M3 9h18"></path><path d="M9 21V9"></path>'],
    ['Analytics', '<path d="M4 18V9"></path><path d="M10 18v-5"></path><path d="M16 18V7"></path><path d="M22 18V4"></path>'],
    ['Meta Pixel', '<path d="M4 18V6"></path><path d="M4 17l5-5 4 3 7-8"></path>'],
    ['Google Merchant Center', '<circle cx="12" cy="12" r="8"></circle><path d="M8 12h8"></path><path d="M12 8v8"></path>'],
  ];

  $packageItems = [
    'Custom Designed E-Commerce Website',
    'Built-in Marketing Automation',
    'Online Payment Integration',
    'Shopping Cart &amp; Checkout',
    'Courier &amp; Delivery Setup',
    'Mobile Responsive Design',
    'WhatsApp Integration',
    'Basic SEO Setup',
  ];

  $features = [
    ['PRODUCT &amp; CATALOGUE', 'Product &amp; Catalogue', 'Organise and showcase your entire product range with a structured, easy-to-manage catalogue.', ['Unlimited Categories &amp; Sub-categories', 'Product Variants (Size, Color, Weight)', 'Brands &amp; Collections', 'Product Reviews &amp; Ratings']],
    ['STOCK MANAGEMENT', 'Stock Management', 'Stay on top of inventory with real-time tracking and automated stock alerts.', ['Real-time Inventory Tracking', 'Low Stock Alerts', 'Stock Import / Export', 'Variant Based Stock']],
    ['ORDER MANAGEMENT', 'Order Management', 'Handle every order from placement to delivery, with recovery tools built in.', ['Order Status Tracking', 'Return &amp; Refund Management', 'Abandoned Cart Recovery', 'Wishlist Management']],
    ['PAYMENTS &amp; INVOICE', 'Payments &amp; Invoice', 'Accept payments the way your customers prefer, with GST-ready billing built in.', ['Payment Gateway Integration', 'UPI, Cards, Netbanking, COD', 'GST-Compliant Auto Invoice', 'Transaction History &amp; Reports']],
    ['CUSTOMER MANAGEMENT', 'Customer Management', 'Build a complete picture of every customer and keep them engaged after checkout.', ['Customer Profiles &amp; Address Book', 'Customer Dashboard', 'Email &amp; SMS Notifications', 'Customer Wishlist']],
    ['COUPON MANAGEMENT', 'Coupon Management', 'Run offers and flash sales that drive conversions, with full usage tracking.', ['Discount Codes &amp; Offers', 'Flash Sale Management', 'Coupon Usage Reports', 'Announcement Bar']],
    ['DELIVERY &amp; COURIER', 'Delivery &amp; Courier', 'Automate shipping rules and keep customers updated from dispatch to doorstep.', ['Courier Delivery API', 'Delivery Charge Rules', 'Pincode-based Availability', 'Auto Tracking Updates']],
    ['REPORTS &amp; ANALYTICS', 'Reports &amp; Analytics', 'Track performance and connect the analytics tools you already use to make it work.', ['Sales &amp; Revenue Reports', 'Customer &amp; Stock Reports', 'Google Analytics Integration', 'Meta Pixel &amp; WhatsApp Integration']],
    ['CONTENT MANAGEMENT', 'Content Management', 'Control how your storefront looks and communicates, without touching any code.', ['Homepage Widget Management', 'Banner &amp; Offers Management', 'Blog &amp; FAQ Management', 'Dynamic Pages']],
  ];

  $portfolio = [
    ['vansh.png', 'Vansh IT & Comm website', 'Vansh IT &amp; Comm', 'A tech store for laptops, mobiles and accessories, with repair, exchange and shopping services in one place.'],
    ['b2b.png', 'B2B Gifts India website', 'B2B Gifts India', 'A corporate gifting platform for bulk orders, custom proposals and product discovery, built for businesses.'],
    ['oudhyana.png', 'Oudhyana Chikankari website', 'Oudhyana Chikankari', 'An elegant online store showcasing handcrafted Chikankari collections, offers and custom orders for customers.'],
    ['la-pavone.png', 'La Pavone perfume website', 'La Pavone', 'A luxury fragrance store designed to showcase collections, new arrivals and offers while supporting online sales.'],
    ['izharsonperfumers.png', 'Izharson Perfumers website', 'Izharson Perfumers', 'An online perfume store bringing traditional attars and modern fragrances together with simple product discovery.'],
    ['aparatuspastime.png', 'Apparatus Pastime toys and games website', 'Apparatus Pastime', 'A colourful online store for toys, games and outdoor play, helping parents explore products by age and interest.'],
  ];

  $caps = [
    ['Reach More Customers', 'Reach customers beyond your local market and expand your business online.', '<path d="M3 9l9-6 9 6v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" /><path d="M9 22V12h6v10" />'],
    ['Sell 24×7', 'Keep your store open around the clock and let customers shop anytime.', '<circle cx="9" cy="20" r="1.5" /><circle cx="18" cy="20" r="1.5" /><path d="M3 4h2l2.4 11.2A2 2 0 0 0 9.4 17h8.3a2 2 0 0 0 2-1.6L21 8H6" />'],
    ['Retarget Customers', 'Reconnect with interested customers and bring them back to your store.', '<circle cx="12" cy="8" r="4" /><path d="M4 21c0-4 4-6 8-6s8 2 8 6" />'],
    ['Use Data For Growth', 'Understand customer behaviour and use data to make better decisions.', '<path d="M4 19V5" /><path d="M4 17l5-5 4 3 7-8" />'],
  ];

  $steps = [
    ['DISCOVER', 'Understand Your Store &amp; Customers', 'We understand your products, customers, business model and sales goals to define what your online store needs to succeed.', ['Business Model', 'Target Customers', 'Store Goals'], '01', 'Foundation', '<circle cx="11" cy="11" r="6.5"></circle><path d="m16 16 4 4"></path><path d="M8.5 11h5"></path><path d="M11 8.5v5"></path>'],
    ['PLAN', 'Plan The Shopping Experience', 'We define the store structure, product categories, navigation, checkout flow and functionality required for a smooth buying journey.', ['Store Structure', 'Product Categories', 'Checkout Flow'], '02', 'Direction', '<rect x="4" y="4" width="16" height="16" rx="2"></rect><path d="M8 9h8"></path><path d="M8 13h5"></path><path d="M8 17h7"></path>'],
    ['DESIGN', 'Design To Make Products Sell', 'We create a clean, conversion-focused shopping experience that presents your products clearly and makes every step easy to follow.', ['Store UI', 'Product Experience', 'Mobile Design'], '03', 'Experience', '<path d="M5 19 19 5"></path><path d="m7 5 12 12"></path><path d="M5 12h4"></path><path d="M15 12h4"></path>'],
    ['DEVELOP', 'Build The Store &amp; Its Commerce Engine', 'We develop the complete e-commerce experience with product management, cart, checkout, payments and the integrations your business requires.', ['Product Management', 'Cart &amp; Checkout', 'Payment Gateway'], '04', 'Build', '<path d="m8 9-4 3 4 3"></path><path d="m16 9 4 3-4 3"></path><path d="m14 5-4 14"></path>'],
    ['TEST', 'Test Every Buying Interaction', 'We test products, cart, checkout, payments, forms, responsiveness and key customer journeys across devices and browsers.', ['Checkout Testing', 'Payment Testing', 'Responsive QA'], '05', 'Quality', '<rect x="4" y="4" width="16" height="16" rx="2"></rect><path d="m8 12 2.5 2.5L16 9"></path>'],
    ['LAUNCH', 'Launch Your Store &amp; Start Selling', 'We take the finished store live, complete the final checks and hand over a ready-to-manage e-commerce platform built for growth.', ['Go-Live', 'Store Handover', 'Growth Ready'], '06', 'Launch', '<path d="M12 19V5"></path><path d="m7 10 5-5 5 5"></path><path d="M5 19h14"></path>'],
  ];

  $industries = [
    ['education-coaching', 'education.jpg', 'Education and coaching business', 'Education &amp; Coaching', 'Course discovery, admissions and learning-focused websites.'],
    ['retail-e-commerce-d2c', 'retail.jpg', 'Retail and e-commerce business', 'Retail, E-Commerce &amp; D2C', 'Product-led experiences designed to showcase and sell online.'],
    ['real-estate-industry', 'realstate.jpg', 'Real estate business', 'Real Estate', 'Property-focused websites that showcase listings and build trust.'],
    ['healthcare-clinics', 'healthcare.jpg', 'Healthcare and clinic business', 'Healthcare &amp; Clinics', 'Clear, accessible websites for clinics, healthcare providers and patients.'],
    ['ngo-non-profits', 'ngo.jpg', 'NGO and non-profit organisation', 'NGO &amp; Non-Profits', 'Purpose-driven websites for organisations, campaigns and communities.'],
    ['manufacturing-export', 'manufacturing.jpg', 'Manufacturing and export business', 'Manufacturing &amp; Export', 'Product, capability and export-focused websites for manufacturers.'],
    ['hotels-hospitality', 'hotel.jpg', 'Hotels and hospitality business', 'Hotels &amp; Hospitality', 'Engaging websites that showcase properties, experiences and services.'],
    ['travel-tourism', 'travel.jpg', 'Travel and tourism business', 'Travel &amp; Tourism', 'Inspiring travel websites built around destinations, experiences and enquiries.'],
  ];

  $faqs = [
    ['How much does a custom e-commerce website cost?', 'Cost depends on the number of products, features, design complexity and integrations required. We provide a clear estimate after understanding your project.'],
    ['Can you build a B2B or D2C e-commerce store?', 'Yes. We build B2B, D2C, wholesale and hybrid e-commerce stores based on your products, customers and business requirements.'],
    ['Can you integrate payment, shipping and other APIs?', 'Yes. We can integrate payment gateways, shipping providers, courier APIs and other services required to support your online store.'],
    ['Can you connect our e-commerce store with ERP or CRM?', 'Yes. Depending on the platform and available APIs, we can connect your store with ERP, CRM, inventory, billing and other business systems.'],
    ['How long does e-commerce website development take?', 'Timeline depends on the number of products, features, integrations and content required. We share a clear development timeline after understanding your project.'],
  ];

  $moreLinks = [
    ['E-Commerce', '<rect x="3" y="3" width="18" height="18" rx="2" /><path d="M3 9h18M9 21V9" />'],
    ['Web Apps', '<path d="M8 3L3 8l5 5M16 3l5 5-5 5M14 4l-4 16" />'],
    ['Mobile Apps', '<rect x="7" y="2" width="10" height="20" rx="2" /><path d="M11 18h2" />'],
    ['SEO', '<circle cx="11" cy="11" r="7" /><path d="M21 21l-4.3-4.3" />'],
    ['Marketing', '<path d="M3 3v18h18" /><path d="M7 15l4-4 3 3 5-6" />'],
    ['Portfolio', '<path d="M12 19l7-7 3 3-7 7-3-3z" /><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z" />'],
    ['About Us', '<circle cx="12" cy="8" r="4" /><path d="M4 21c0-4 4-6 8-6s8 2 8 6" />'],
    ['Contact Us', '<path d="M4 4h16v16H4z" /><path d="M4 6l8 7 8-7" />'],
  ];
@endphp

@section('content')
  <main>
    <!-- ============================================================
           01 — HERO
      ============================================================= -->
    @include('partials.hero', [
      'video' => 'assets/video/effect4.mp4',
      'poster' => 'assets/video/poster/effect4.png',
      'default' => [
        'eyebrow' => 'E-COMMERCE WEBSITE DEVELOPMENT',
        'heading' => 'Build an Online Store Designed to Sell &amp; Scale.',
        'description' => 'From single-vendor stores to multi-vendor marketplaces, we build e-commerce platforms around your products, customers and business model.',
        'price_label' => 'Starting From',
        'price' => '₹24,999/-',
        'primary_text' => 'Discuss Your E-Commerce Project',
        'primary_url' => 'javascript:void(0)',
        'secondary_text' => 'Chat on WhatsApp',
        'secondary_url' => 'javascript:void(0)',
      ],
    ])

    <!-- ============================================================
           02 — E-COMMERCE INTRODUCTION
      ============================================================= -->
    <section class="secA">
      <div class="container">
        <div class="secA-main">
          <div class="heading">
            <span class="eyebrow">
              <span class="eyebrow-line"></span>
              E-COMMERCE DEVELOPMENT
            </span>

            <h2>
              Build an E-Commerce Website
              <span>Made for Your Business.</span>
            </h2>

            <p>
              We create e-commerce experiences that help customers discover,
              choose and purchase products while making everyday operations
              easier for your team.
            </p>
          </div>

          <div class="secA-content">
            <p>
              Your e-commerce website should be more than a digital catalogue.
              It should bring your products, customers, orders and business
              operations together in one seamless experience.
            </p>

            <p>
              We build custom e-commerce websites around the way your business
              actually works — from product discovery and shopping carts to
              payments, order management, shipping and customer interactions.
            </p>

            <p>
              Whether you’re launching a new store or upgrading an existing
              one, we create a fast, responsive and scalable foundation that
              can grow with your products and customers.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- ============================================================
           03 — TYPES OF E-COMMERCE
      ============================================================= -->
    <section class="ecomTypes">
      <div class="container">
        <div class="heading">
          <span class="eyebrow">
            <span class="eyebrow-line"></span>
            CHOOSE YOUR COMMERCE MODEL
          </span>

          <h3>
            Types Of E-Commerce
            <span>Websites We Develop.</span>
          </h3>

          <p>
            Different commerce models need different store structures,
            features and customer journeys.
          </p>
        </div>

        <!-- ROW 1 — FEATURED PAIR -->
        <div class="ecomTypes-featured-row">
          <article class="ecomTypes-item ecomTypes-item--featured">
            <div class="ecomTypes-media">
              <img src="{{ asset('assets/images/website/single-vendor.png') }}"
                alt="Single-vendor e-commerce online store" loading="lazy" />
              <div class="ecomTypes-overlay"></div>
            </div>

            <div class="ecomTypes-featured-content">
              <h4>Single-Vendor E-Commerce</h4>
              <p>
                A dedicated online store for one brand — full control over
                catalogue, pricing and the entire customer journey.
              </p>
            </div>
          </article>

          <article class="ecomTypes-item ecomTypes-item--featured">
            <div class="ecomTypes-media">
              <img src="{{ asset('assets/images/website/multi-vendor.png') }}"
                alt="Multi-vendor marketplace platform" loading="lazy" />
              <div class="ecomTypes-overlay"></div>
            </div>

            <div class="ecomTypes-featured-content">
              <h4>Multi-Vendor Marketplace</h4>
              <p>
                A platform where multiple sellers manage products, with vendor
                dashboards, commissions and shared checkout.
              </p>
            </div>
          </article>
        </div>

        <!-- ROW 2 — TYPES + CTA -->
        <div class="ecomTypes-grid">
          <article class="ecomTypes-item">
            <span class="ecomTypes-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24">
                <path d="M3 21V9l9-6 9 6v12" />
                <path d="M9 21v-8h6v8" />
              </svg>
            </span>
            <h4>B2B E-Commerce</h4>
            <p>
              Built for businesses selling to other businesses with bulk
              ordering, trade pricing and account-based purchasing.
            </p>
          </article>

          <article class="ecomTypes-item">
            <span class="ecomTypes-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24">
                <path d="M3 7h18l-2 13H5L3 7z" />
                <path d="M8 7a4 4 0 0 1 8 0" />
              </svg>
            </span>
            <h4>B2C E-Commerce</h4>
            <p>
              Direct-to-consumer stores where customers browse, add to cart
              and purchase — ideal for retail and D2C brands.
            </p>
          </article>

          <article class="ecomTypes-item">
            <span class="ecomTypes-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24">
                <circle cx="6" cy="12" r="3" />
                <circle cx="18" cy="6" r="3" />
                <circle cx="18" cy="18" r="3" />
                <path d="M9 12h6M12 9l4-2M12 15l4 2" />
              </svg>
            </span>
            <h4>B2B2C E-Commerce</h4>
            <p>
              A hybrid model where a business sells through another business
              to reach the end consumer.
            </p>
          </article>

          <article class="ecomTypes-item ecomTypes-item--cta">
            <span class="ecomTypes-cta-label"> HAVE A DIFFERENT MODEL? </span>

            <h4>Tell Us About<br />Your Business.</h4>

            <p>
              Have a unique commerce model? Let’s build the right solution for it.
            </p>
            <button type="button" class="btn btn-black" data-model=".enquire-pop">
              Let’s Talk
              <i>↗</i>
            </button>
          </article>
        </div>
      </div>
    </section>

    <!-- ============================================================
           04 — WHY E-COMMERCE MATTERS
      ============================================================= -->
    <section class="ecomNeed">
      <div class="container">
        <div class="heading">
          <span class="eyebrow">
            <span class="eyebrow-line"></span>
            WHY E-COMMERCE MATTERS
          </span>

          <h3>
            Your Business Can Sell Beyond
            <span>The Limits Of A Physical Store.</span>
          </h3>

          <p>
            E-commerce gives your business a dedicated digital sales channel
            to reach customers, showcase products and generate orders beyond
            your physical location.
          </p>
        </div>

        <div class="ecomNeed-wrap">
          <div class="ecomNeed-comparison">
            <div class="ecomNeed-column ecomNeed-column--old">
              <div class="ecomNeed-column-head">
                <span>TRADITIONAL / OFFLINE BUSINESS</span>
                <h4>Growth Depends On Physical Reach</h4>
              </div>

              @foreach ([
                ['Customer Reach', 'Mostly depends on your location and local audience.'],
                ['Sales Availability', 'Sales are tied to your store’s operating hours.'],
                ['Product Discovery', 'Customers need to visit, call or know your business.'],
                ['Business Expansion', 'New markets need more physical sales effort.'],
              ] as $row)
                <div class="ecomNeed-row">
                  <div class="ecomNeed-row-mark ecomNeed-row-mark--negative">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                      <path d="M7 7l10 10"></path>
                      <path d="M17 7L7 17"></path>
                    </svg>
                  </div>
                  <div>
                    <h5>{{ $row[0] }}</h5>
                    <p>{{ $row[1] }}</p>
                  </div>
                </div>
              @endforeach
            </div>

            <div class="ecomNeed-divider">
              <div class="ecomNeed-divider-line"></div>
              <div class="ecomNeed-divider-badge">
                <span>VS</span>
              </div>
            </div>

            <div class="ecomNeed-column ecomNeed-column--new">
              <div class="ecomNeed-column-head">
                <span>E-COMMERCE ENABLED BUSINESS</span>
                <h4>Growth Extends Beyond Your Store</h4>
              </div>

              @foreach ([
                ['Wider Customer Reach', 'Make your products accessible beyond your location.'],
                ['Always-Available Sales Channel', 'Keep your digital store available anytime.'],
                ['Better Product Discovery', 'Show products, pricing and offers in one place.'],
                ['Built For Business Growth', 'Expand with new products, customers and markets.'],
              ] as $row)
                <div class="ecomNeed-row">
                  <div class="ecomNeed-row-mark ecomNeed-row-mark--positive">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                      <path d="m5 12 4 4L19 6"></path>
                    </svg>
                  </div>
                  <div>
                    <h5>{{ $row[0] }}</h5>
                    <p>{{ $row[1] }}</p>
                  </div>
                </div>
              @endforeach
            </div>
          </div>

          <div class="ecomNeed-impact">
            <div class="ecomNeed-impact-title">
              <span>WHAT CHANGES FOR YOUR BUSINESS?</span>

              <h4>
                More Than An Online Store.
                <strong>A New Sales Channel.</strong>
              </h4>
            </div>

            <div class="ecomNeed-impact-items">
              <div>
                <span class="ecomNeed-impact-icon">
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="12" r="8"></circle>
                    <path d="M4 12h16"></path>
                    <path d="M12 4c2.2 2.3 3.3 5 3.3 8s-1.1 5.7-3.3 8"></path>
                  </svg>
                </span>
                <span>Reach More Customers</span>
              </div>

              <div>
                <span class="ecomNeed-impact-icon">
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="12" r="8"></circle>
                    <path d="M12 8v4l3 2"></path>
                  </svg>
                </span>
                <span>Sell Anytime</span>
              </div>

              <div>
                <span class="ecomNeed-impact-icon">
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M4 18V9"></path>
                    <path d="M10 18v-5"></path>
                    <path d="M16 18V7"></path>
                    <path d="M22 18V4"></path>
                  </svg>
                </span>
                <span>Grow Your Market</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ============================================================
           05 — BUILT FOR BETTER E-COMMERCE
      ============================================================= -->
    <section class="ecomConnect">
      <div class="container">
        <div class="heading">
          <span class="eyebrow">
            <span class="eyebrow-line"></span>
            BUILT FOR BETTER E-COMMERCE
          </span>

          <h3>
            More Than an Online Store.
            <span>Built to Perform.</span>
          </h3>

          <p>
            We focus on the experience, technology and growth foundations your
            e-commerce business needs—not just the features needed to launch.
          </p>
        </div>

        <div class="ecomConnect-wrap">
          <!-- STORE VISUAL -->
          <div class="ecomConnect-store">
            <div class="ecomConnect-store__image">
              <img src="{{ asset('assets/images/website/online.png') }}"
                alt="E-commerce online shopping experience" loading="lazy" />
            </div>

            <div class="ecomConnect-store__content">
              <span class="ecomConnect-store__eyebrow">ONLINE SHOPPING EXPERIENCE</span>

              <h4>
                An E-Commerce Store<br />
                Designed to Sell,<br />
                Perform &amp; Grow.
              </h4>

              <p>
                From custom development and user experience to SEO and
                marketing automation, every part of your store is built with
                business growth in mind.
              </p>

              <div class="ecomConnect-store__stats">
                <div><strong>01</strong><span>Experience</span></div>
                <div><strong>02</strong><span>Performance</span></div>
                <div><strong>03</strong><span>Growth</span></div>
              </div>
            </div>
          </div>

          <!-- FEATURES SIDE -->
          <div class="ecomConnect-integrations">
            <div class="ecomConnect-integrations__intro">
              <span>ONLINE SHOPPING EXPERIENCE</span>

              <h4>
                An E-Commerce Store Designed to Sell,<br />
                Perform &amp; Grow.
              </h4>

              <p>
                From custom development and user experience to SEO and
                marketing automation, every part of your store is built with
                business growth in mind.
              </p>
            </div>

            <div class="ecomConnect-grid">
              @foreach ($connectCards as $i => $card)
                <article class="ecomConnect-card">
                  <span class="ecomConnect-card__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24">{!! $card[2] !!}</svg>
                  </span>

                  <div>
                    <span class="ecomConnect-card__num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <h5>{!! $card[0] !!}</h5>
                    <p>{{ $card[1] }}</p>
                  </div>
                </article>
              @endforeach
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ============================================================
           06 — INTEGRATIONS STRIP
      ============================================================= -->
    <section class="ecomTools">
      <div class="container">
        <div class="ecomTools-wrap">
          <div class="ecomTools-content">
            <span class="ecomTools-eyebrow"> READY TO CONNECT </span>

            <h4>
              Integrate With The Tools
              <span>Your Business Uses.</span>
            </h4>

            <p>
              Connect the platforms that support your sales, operations and
              marketing.
            </p>
          </div>

          <div class="ecomTools-list">
            @foreach ($tools as $tool)
              <div class="ecomTools-item">
                <span class="ecomTools-icon">
                  <svg viewBox="0 0 24 24" aria-hidden="true">{!! $tool[1] !!}</svg>
                </span>
                <span>{{ $tool[0] }}</span>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </section>

    <!-- ============================================================
           07 — PACKAGE + CUSTOM REQUIREMENTS
      ============================================================= -->
    <section class="ecomPackage">
      <div class="container">
        <div class="ecomPackage-inner">
          <!-- LEFT — PACKAGE -->
          <div class="ecomPackage-content">
            <span class="ecomPackage-label">E-COMMERCE WEBSITE DEVELOPMENT</span>

            <h3>
              Start Selling Online
              <span>With Your Own E-Commerce Website.</span>
            </h3>

            <p class="ecomPackage-intro">
              A professional e-commerce website designed to showcase your
              products, manage orders, and help you sell online with complete
              control of your store.
            </p>

            <div class="ecomPackage-package">
              <div class="ecomPackage-package-head">
                <div>
                  <span class="ecomPackage-package-label">E-COMMERCE WEBSITE PACKAGE</span>
                  <h4>Custom E-Commerce Website</h4>
                </div>

                <div class="ecomPackage-package-price">
                  <small>PACKAGE PRICE</small>
                  <strong> ₹24,999<sup>/-</sup> </strong>
                </div>
              </div>

              <div class="ecomPackage-package-list">
                @foreach ($packageItems as $item)
                  <div class="ecomPackage-package-item">
                    <i>✓</i>
                    <span>{!! $item !!}</span>
                  </div>
                @endforeach
              </div>

              <div class="ecomPackage-package-bottom">
                <div class="ecomPackage-offer">
                  <span class="ecomPackage-offer-tag">1 YEAR FREE</span>

                  <span class="ecomPackage-offer-text">
                    <strong>Web Hosting &amp; Technical Support</strong>
                    <small>Included with your package</small>
                  </span>
                </div>

                <button type="button" class="btn btn-outline-primary" data-model=".enquire-pop">
                  View Package &amp; Pricing <i>↗</i>
                </button>
              </div>
            </div>

            <!-- MULTI-VENDOR OFFER -->
            <div class="ecomPackage-dynamic">
              <div class="ecomPackage-dynamic-text">
                <h5>Need a Multi-Vendor E-Commerce Website?</h5>

                <p>
                  Build a marketplace where multiple sellers can register,
                  list their products, and manage their own orders.
                </p>
              </div>

              <button type="button" class="btn btn-primary" data-model=".enquire-pop">
                Get an Instant Quote <i>↗</i>
              </button>
            </div>
          </div>

          <!-- RIGHT — CUSTOM REQUIREMENTS FORM -->
          <div class="ecomPackage-form">
            <div class="ecomPackage-form-head">
              <span class="ecomPackage-form-label">HAVE CUSTOM REQUIREMENTS?</span>

              <h4>
                Tell Us Your
                <span>Requirements.</span>
              </h4>

              <p>
                Need custom features, integrations or a complete e-commerce
                solution built specifically for your business?
              </p>
            </div>

            {{-- TODO: set action/method to your enquiry route if this form should post to the backend --}}
            <form>
              <div class="ecomPackage-form-group">
                <label for="packageName">Full Name</label>
                <input type="text" id="packageName" name="name" placeholder="Enter your full name" />
              </div>

              <div class="ecomPackage-form-group">
                <label for="packageMobile">Mobile Number</label>
                <input type="tel" id="packageMobile" name="mobile" placeholder="Enter your mobile number" />
              </div>

              <div class="ecomPackage-form-group">
                <label for="packageBusiness">Business Type</label>

                <select id="packageBusiness" name="business_type">
                  <option value="" selected disabled>Select your business type</option>
                  <option value="b2c">B2C E-Commerce</option>
                  <option value="b2b">B2B E-Commerce</option>
                  <option value="d2c">D2C Brand</option>
                  <option value="multi-vendor">Multi-Vendor Marketplace</option>
                  <option value="retail">Retail Business</option>
                  <option value="other">Other Business</option>
                </select>
              </div>

              <div class="ecomPackage-form-group">
                <label for="packageMessage">Your Requirements</label>
                <textarea id="packageMessage" name="requirements" rows="4"
                  placeholder="Tell us about your store requirements"></textarea>
              </div>

              <div class="ecomPackage-form-action">
                <button type="submit" class="btn btn-black">
                  Get a Custom Quote <i>↗</i>
                </button>

                <p class="ecomPackage-form-privacy">
                  We respect your privacy. Your details are safe with us.
                </p>
              </div>
            </form>
          </div>
        </div>
      </div>
    </section>

    <!-- ============================================================
           08 — FEATURES SWIPER
      ============================================================= -->
    <section class="ecomScale">
      <div class="container">
        <div class="heading">
          <h3>
            Everything Your Store<br />
            <span>Needs To Run &amp; Grow.</span>
          </h3>
          <p>
            A complete set of e-commerce features covering catalogue, orders,
            payments, delivery and everything in between.
          </p>
        </div>

        <div class="ecomScale-roadmap">
          <div class="ecomScale-line" aria-hidden="true">
            <span></span>
            <span></span>
            <span></span>
          </div>

          <div class="swiper ecomScale-swiper">
            <div class="swiper-wrapper">
              @foreach ($features as $i => $f)
                <div class="swiper-slide">
                  <article class="ecomScale-step{{ $i === 0 ? ' ecomScale-step--featured' : '' }}{{ $i === count($features) - 1 ? ' ecomScale-step--last' : '' }}">
                    <div class="ecomScale-marker"><span>{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span></div>
                    <div class="ecomScale-card">
                      <div class="ecomScale-card-top">
                        <span class="ecomScale-kicker">{!! $f[0] !!}</span>
                        <span class="ecomScale-arrow">↗</span>
                      </div>
                      <h4>{!! $f[1] !!}</h4>
                      <p>{{ $f[2] }}</p>
                      <ul>
                        @foreach ($f[3] as $point)
                          <li>{!! $point !!}</li>
                        @endforeach
                      </ul>
                    </div>
                  </article>
                </div>
              @endforeach
            </div>

            <div class="swiper-pagination ecomScale-pagination"></div>
          </div>
        </div>

        <div class="ecomScale-bottom">
          <div class="ecomScale-bottom__content">
            <span class="ecomScale-bottom__label">BUILT TO GROW WITH YOUR BUSINESS</span>

            <h4>
              You don’t need every feature
              <span>from day one.</span>
            </h4>

            <p>
              Start with the features that matter most today and expand your
              e-commerce platform as your business, customers and operations
              evolve.
            </p>
          </div>

          <button type="button" class="btn btn-outline-black" data-model=".enquire-pop">
            Build Your E-Commerce Plan <i>↗</i>
          </button>
        </div>
      </div>
    </section>

    <!-- ============================================================
           09 — WHY WEB MINGO
      ============================================================= -->
    <section class="secL">
      <div class="container">
        <div class="heading">
          <span class="eyebrow"><span class="eyebrow-line"></span>WHY WEB MINGO</span>
          <h3>
            Why Build Your Website<br />
            <span>With Web Mingo.</span>
          </h3>
          <p>
            We combine strategy, design, and technology to build websites that
            work for your business, connect with your audience, and support
            your growth.
          </p>
        </div>

        <ul class="secL-list">
          <li>
            <span class="secL-icon">
              <svg viewBox="0 0 24 24">
                <path d="M12 3v18" />
                <path d="M3 12h18" />
                <path d="M5 5l14 14" />
                <path d="M19 5L5 19" />
              </svg>
            </span>
            <div>
              <h4>Strategy First</h4>
              <p>
                We understand your business, audience and goals before
                designing your website.
              </p>
            </div>
          </li>

          <li>
            <span class="secL-icon">
              <svg viewBox="0 0 24 24">
                <path d="M13 2L3 14h7l-1 8 11-13h-7l1-7z" />
              </svg>
            </span>
            <div>
              <h4>Built For Your Business</h4>
              <p>
                Every website is tailored to your requirements instead of
                relying on a one-size-fits-all template.
              </p>
            </div>
          </li>

          <li>
            <span class="secL-icon">
              <svg viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="7" />
                <path d="M21 21l-4.3-4.3" />
              </svg>
            </span>
            <div>
              <h4>Made For Real Users</h4>
              <p>
                Clear navigation, responsive layouts and thoughtful
                interactions make your website easy to use.
              </p>
            </div>
          </li>

          <li>
            <span class="secL-icon">
              <svg viewBox="0 0 24 24">
                <path d="M4 12a8 8 0 1116 0 8 8 0 01-16 0z" />
                <path d="M12 8v4l3 2" />
              </svg>
            </span>
            <div>
              <h4>Ready To Grow</h4>
              <p>
                We build a strong foundation that can support new pages,
                features, content and future growth.
              </p>
            </div>
          </li>
        </ul>

        <div class="cntr">
          <button type="button" data-model=".enquire-pop" class="btn btn-outline-black">
            Start Your Project <i>↗</i>
          </button>
        </div>
      </div>
    </section>

    <!-- ============================================================
           10 — PORTFOLIO
      ============================================================= -->
    <section class="secC" id="marketing-results">
      <div class="container">
        <div class="heading">
          <span class="eyebrow">
            <span class="eyebrow-line"></span>
            OUR PORTFOLIO
          </span>

          <h3>
            E-Commerce Experiences Built For<br />
            <span>Different Ways Of Selling.</span>
          </h3>

          <p>
            From direct-to-consumer stores to complex B2B platforms, we build
            e-commerce experiences around your products, customers and
            business model.
          </p>
        </div>

        <div class="swiper-wrapped">
          <div class="swiper secC-swiper">
            <div class="swiper-wrapper">
              @foreach ($portfolio as $p)
                <div class="swiper-slide">
                  <div class="secC-panel">
                    <div class="secC-panel__media">
                      <img src="{{ asset('assets/images/website/portfolio/' . $p[0]) }}" alt="{{ $p[1] }}" loading="lazy" />
                    </div>

                    <div class="secC-panel__body">
                      <div class="secC-panel__text">
                        <h4>{!! $p[2] !!}</h4>
                        <p>{{ $p[3] }}</p>
                      </div>

                      

                      <div class="secC-panel__actions">
                          @if ($general->whatsapp_url)
                        <a href="{{ $general->whatsapp_url }}" target="_blank" rel="noopener" class="btn btn-outline-black">
                          {!! $waIcon !!}
                        </a>
                          @endif
                        <button type="button" class="btn btn-black" data-model=".enquire-pop">
                          Get a Quote
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
          </div>

          <div class="swiper-group">
            <button type="button" class="secC-prev btn-prev" tabindex="0" aria-label="Previous slide">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024">
                <path fill="#ffff"
                  d="M609.408 149.376L277.76 489.6a32 32 0 0 0 0 44.672l331.648 340.352a29.12 29.12 0 0 0 41.728 0a30.59 30.59 0 0 0 0-42.752L339.264 511.936l311.872-319.872a30.59 30.59 0 0 0 0-42.688a29.12 29.12 0 0 0-41.728 0">
                </path>
              </svg>
            </button>

            <button type="button" class="secC-next btn-next" tabindex="0" aria-label="Next slide">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024">
                <path fill="#ffff"
                  d="M609.408 149.376L277.76 489.6a32 32 0 0 0 0 44.672l331.648 340.352a29.12 29.12 0 0 0 41.728 0a30.59 30.59 0 0 0 0-42.752L339.264 511.936l311.872-319.872a30.59 30.59 0 0 0 0-42.688a29.12 29.12 0 0 0-41.728 0">
                </path>
              </svg>
            </button>
          </div>
        </div>
      </div>
    </section>

    <!-- ============================================================
           11 — HOW E-COMMERCE HELPS
      ============================================================= -->
    <section class="ecomCaps">
      <div class="container">
        <div class="heading">
          <span class="eyebrow">
            <span class="eyebrow-line"></span>
            HOW E-COMMERCE HELPS
          </span>

          <h3>
            How E-Commerce Can
            <span>Help Your Business Grow.</span>
          </h3>

          <p>
            Take your business beyond traditional selling and create more
            opportunities to reach, engage and retain customers.
          </p>
        </div>

        <div class="ecomCaps-grid">
          @foreach ($caps as $cap)
            <article class="ecomCaps-item">
              <span class="ecomCaps-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24">{!! $cap[2] !!}</svg>
              </span>
              <h4>{{ $cap[0] }}</h4>
              <p>{{ $cap[1] }}</p>
            </article>
          @endforeach
        </div>
      </div>
    </section>

    <!-- ============================================================
           12 — HOW WE BUILD (PROCESS)
      ============================================================= -->
    <section class="secG">
      <div class="container">
        <div class="heading">
          <span class="eyebrow">
            <span class="eyebrow-line"></span>
            HOW WE BUILD
          </span>

          <h3>From Requirement <span>To Online Store.</span></h3>

          <p>
            We turn your e-commerce requirements into a structured shopping
            experience, from store planning and product architecture through
            development, testing, and launch.
          </p>
        </div>

        <div class="secG-process">
          <div class="secG-line">
            <span></span>
          </div>

          @foreach ($steps as $i => $s)
            <article class="secG-step{{ $i === count($steps) - 1 ? ' secG-step-last' : '' }}">
              <div class="secG-marker">
                <div class="secG-icon">
                  <svg viewBox="0 0 24 24" aria-hidden="true">{!! $s[6] !!}</svg>
                </div>
              </div>

              <div class="secG-info">
                <span class="secG-kicker">{{ $s[0] }}</span>
                <h4>{!! $s[1] !!}</h4>
                <p>{{ $s[2] }}</p>

                <div class="secG-details">
                  @foreach ($s[3] as $d)
                    <span>{!! $d !!}</span>
                  @endforeach
                </div>
              </div>

              <div class="secG-side">
                <span>{{ $s[4] }}</span>
                <strong>{{ $s[5] }}</strong>
              </div>
            </article>
          @endforeach
        </div>
      </div>
    </section>

    <!-- ============================================================
           13 — INDUSTRIES
      ============================================================= -->
    <section class="secH">
      <div class="container">
        <div class="heading">
          <span class="eyebrow">
            <span class="eyebrow-line"></span>
            E-COMMERCE FOR DIFFERENT INDUSTRIES
          </span>

          <h3>
            E-Commerce Solutions For <br />
            <span>Different Industries.</span>
          </h3>

          <p>
            We build online stores around the products, customers and business
            models of different industries.
          </p>
        </div>

        <ul class="secH-grid">
          @foreach ($industries as $ind)
            <li>
              {{-- Swap url() for route('...') if named routes exist for these pages --}}
              <a href="{{ url($ind[0]) }}">
                <img src="{{ asset('assets/images/website/' . $ind[1]) }}" alt="{{ $ind[2] }}" loading="lazy" />

                <span class="secH-name">{!! $ind[3] !!}</span>
                <span class="secH-desc">{{ $ind[4] }}</span>
              </a>
            </li>
          @endforeach
        </ul>
      </div>
    </section>

    <!-- ============================================================
           14 — FAQ
      ============================================================= -->
    <section class="secN">
      <div class="container">
        <div class="heading">
          <h3>
            FAQs About E-Commerce<span> Development &amp; Online Stores.</span>
          </h3>
          <p>
            Clear answers to common questions about building an online store
            with Web Mingo.
          </p>
        </div>

        <div class="accordion-wrapper">
          @foreach ($faqs as $faq)
            <div class="accordion-item">
              <div class="accordion-header">
                <div class="faq-question">
                  <h4>{{ $faq[0] }}</h4>
                </div>
                <span class="accordion-icon">+</span>
              </div>
              <div class="accordion-content">
                <p>{{ $faq[1] }}</p>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>

    <!-- ============================================================
           15 — FINAL CTA
      ============================================================= -->
    <div class="container">
      <div class="cta-promo">
        <div class="cta-promo__inner">
          <span class="cta-promo__eyebrow">READY TO BUILD YOUR E-COMMERCE PLATFORM?</span>
          <h3 class="cta-promo__heading">
            Let’s Discuss Your<br />E-Commerce Requirement.
          </h3>
          <p class="cta-promo__sub">
            Tell us about your products, customers, business model and goals.
            We’ll help you plan the right e-commerce solution — whether that’s
            a focused store or a scalable commerce platform.
          </p>
          <div class="cta-promo__actions">
            <button class="btn btn-white" data-model=".enquire-pop">
              Discuss Your Requirement
            </button>
           @if ($general->whatsapp_url)
    <a href="{{ $general->whatsapp_url }}" target="_blank" rel="noopener" aria-label="WhatsApp" class="btn btn-outline-white">Chat on WhatsApp</a>
@endif
          </div>
        </div>
      </div>
    </div>

    <!-- ============================================================
           SEO LINKS (.secO)
      ============================================================= -->
    <section class="secO">
      <div class="container">
        <div class="heading">
          <span class="eyebrow">
            <span class="eyebrow-line"></span>
            MORE FROM WEB MINGO
          </span>

          <h3>Your Digital Journey, <span>Continues.</span></h3>

          <p>
            Explore our digital solutions, latest work, and the services built
            to help your business grow online.
          </p>
        </div>

        <ul class="secO-grid">
          @foreach ($moreLinks as $link)
            <li>
              <a href="javascript:void(0)"><span aria-hidden="true"><svg viewBox="0 0 24 24">{!! $link[1] !!}</svg></span><em>{{ $link[0] }}</em></a>
            </li>
          @endforeach
        </ul>
      </div>
    </section>
  </main>
@endsection

@push('scripts')
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      if (typeof Swiper === "undefined") {
        console.error("Swiper not loaded — check CDN script placement.");
        return;
      }

      var el = document.querySelector(".ecomScale-swiper");
      if (!el) return;

      var scaleSwiper = new Swiper(el, {
        slidesPerView: 4,
        spaceBetween: 18,
        loop: true,
        grabCursor: true,
        observer: true,
        speed: 2000,
        observeParents: true,
        autoplay: {
          delay: 2200,
          disableOnInteraction: false,
          pauseOnMouseEnter: true,
        },
        pagination: {
          el: ".ecomScale-pagination",
          clickable: true,
        },
        breakpoints: {
          0: { slidesPerView: 1.15, spaceBetween: 14 },
          540: { slidesPerView: 1.4, spaceBetween: 16 },
          768: { slidesPerView: 2.2, spaceBetween: 16 },
          1024: { slidesPerView: 3, spaceBetween: 18 },
          1280: { slidesPerView: 4, spaceBetween: 18 },
        },
      });

      window.addEventListener("load", function () {
        scaleSwiper.update();
      });
    });
  </script>
@endpush