@extends('layouts.app')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/about/about.css')}}" />
@endpush

@section('content')
  <main>

    @include('partials.hero', [
      'video' => 'assets/video/about.mp4',
      'poster' => 'assets/video/poster/about.png',
      'default' => [
        'eyebrow' => 'ABOUT WEB MINGO',
        'heading' => 'Building Digital Solutions for Businesses Since 2016.',
        'description' => 'Web Mingo is an IT solutions company helping businesses build websites, applications, digital platforms and stronger online growth systems.',
        'primary_text' => 'Explore Our Services',
        'primary_url' => 'javascript:void()',
        'secondary_text' => 'Contact Our Team',
        'secondary_url' => '#enquire',
      ],
    ])

    <section class="about-secD how-we-work">
      <div class="container">
        <div class="heading">
          <span class="eyebrow"><span class="eyebrow-line"></span>Why Web Mingo?</span>
          <h2>More Than Just <br /><span>A Digital Agency</span></h2>
          <p>
            We bring strategy, creativity, and technology together to create
            digital experiences that help businesses move forward.
          </p>
        </div>

        <div class="hww-grid">
          <div class="hww-card">
            <span class="hww-card__num">01</span>
            <h4>Business First</h4>
            <p class="hww-card__tag">We understand before we create.</p>
            <p>
              We look beyond the brief to understand your business, goals,
              audience, and challenges — so every solution has a purpose.
            </p>
          </div>

          <div class="hww-card">
            <span class="hww-card__num">02</span>
            <h4>Strategy + Creativity</h4>
            <p class="hww-card__tag">Ideas backed by thinking.</p>
            <p>
              We combine strategic thinking with creative execution to build
              digital experiences that are engaging, relevant, and effective.
            </p>
          </div>

          <div class="hww-card">
            <span class="hww-card__num">03</span>
            <h4>Built to Perform</h4>
            <p class="hww-card__tag">Beautiful should work better.</p>
            <p>
              From design to development, we focus on creating experiences
              that are intuitive, reliable, scalable, and built for real-world
              results.
            </p>
          </div>

          <div class="hww-card">
            <span class="hww-card__num">04</span>
            <h4>Built for Growth</h4>
            <p class="hww-card__tag">We think beyond launch.</p>
            <p>
              We create digital solutions that can evolve with your business,
              while building relationships that go beyond a single project.
            </p>
          </div>
        </div>
      </div>
    </section>

    <section class="about-secA">
      <div class="container">
        <div class="whoWeAre">
          <div class="whoWeAre__image">
            <img src="{{ asset('assets/images/comman/why-us.png')}}" alt="Web Mingo team at work" loading="lazy" />
          </div>

          <span class="whoWeAre__corner whoWeAre__corner--tr"></span>

          <div class="container">
            <div class="whoWeAre__content">
              <div class="heading">
                <span class="eyebrow">
                  <span class="eyebrow-line"></span>
                  Who is Web Mingo?
                </span>

                <h3>
                  Your Digital Partner<br />
                  for Meaningful Growth
                </h3>
              </div>

              <p>
                Web Mingo is a website development and digital solutions company focused on helping
                businesses create a stronger and more effective presence
                online.
              </p>

              <p>
                We bring together strategy, design, technology and digital
                marketing to build solutions that are not only visually
                engaging, but also purposeful, usable and aligned with
                business goals.
              </p>

              <blockquote class="whoWeAre__highlight">
                <span class="whoWeAre__highlight-mark">“</span>
                We don't believe in building digital products just to look
                good. We build them to work, communicate and grow.
              </blockquote>

              <div class="whoWeAre__badge">
                <span class="whoWeAre__badge-num">100%</span>
                <span class="whoWeAre__badge-label">Focused on outcomes, not just aesthetics</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="about-secC">
      <div class="container">
        <div class="heading">
          <h3>
            From an Idea to a <br />
            <span>Digital Growth Partner</span>
          </h3>
          <p>
            Every stage of our journey has shaped how we think, build and work
            with businesses today.
          </p>
        </div>

        <div class="timeline-wrap">
          <!-- LEFT -->
          <div class="timeline-text">
            <span class="ghost-year" data-ghost>01</span>

            <div class="step-rail">
              <span class="step-rail__line"></span>
              <span class="step-rail__fill" data-rail-fill></span>
              <ul class="step-rail__list">
                <li class="is-active"></li>
                <li></li>
                <li></li>
                <li></li>
                <li></li>
              </ul>
            </div>

            <div class="textSlider swiper">
              <div class="swiper-wrapper">
                <div class="swiper-slide">
                  <span class="year">2016</span>
                  <h4>Building Our Foundation</h4>
                  <p>
                    Web Mingo IT Solutions Private Limited was established 
                    to help businesses build their digital presence through website design and development.
                  </p>
                </div>
                <div class="swiper-slide">
                  <span class="year">2018</span>
                  <h4>Taking on Bigger Projects & Challenges</h4>
                  <p>
                    We expanded our development capabilities to 
                    handle more advanced websites and projects with diverse business requirements.
                  </p>
                </div>
                <div class="swiper-slide">
                  <span class="year">2020</span>
                  <h4>Adapting to a Changing World</h4>
                  <p>
                    The shift to remote work during the pandemic helped us adapt our
                    workflows and gain experience collaborating and delivering projects remotely.
                  </p>
                </div>
                <div class="swiper-slide">
                  <span class="year">2022</span>
                  <h4>Expanding Our Capabilities</h4>
                  <p>
                    We broadened our development expertise, taking on projects such as e-commerce stores, 
                    education platforms and classified portals.
                  </p>
                </div>
                <div class="swiper-slide">
                  <span class="year">2024</span>
                  <h4>Moving Towards Custom Solutions</h4>
                  <p>
                    Our work increasingly focused on custom development and 
                    digital platforms designed around specific business needs.
                  </p>
                </div>
                <div class="swiper-slide">
                  <span class="year">Today</span>
                  <h4>Building for What's Next</h4>
                  <p>
                    We bring website development, e-commerce, custom solutions and digital 
                    marketing together to help businesses strengthen their online presence..
                  </p>
                </div>
              </div>
            </div>

            <div class="timeline-nav">
              <span class="nav-count"><em data-current>01</em> / 06</span>

              <div class="timeline-nav__btns">
                <button type="button" class="timeline-nav__btn tl-prev" aria-label="Previous">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="m15 6-6 6 6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                      stroke-linejoin="round" fill="none" />
                  </svg>
                </button>
                <button type="button" class="timeline-nav__btn tl-next" aria-label="Next">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="m9 6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                      stroke-linejoin="round" fill="none" />
                  </svg>
                </button>
              </div>
            </div>
          </div>

          <!-- RIGHT -->
          <div class="timeline-media">
            <div class="media-frame">
              <span class="frame-tag" data-frame-tag>2016</span>

              <div class="mediaSlider swiper">
                <div class="swiper-wrapper">
                  <div class="swiper-slide">
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=900&q=80"
                      alt="The Beginning" />
                  </div>
                  <div class="swiper-slide">
                    <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?w=900&q=80"
                      alt="Building Our Foundation" />
                  </div>
                  <div class="swiper-slide">
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=900&q=80"
                      alt="Expanding Our Expertise" />
                  </div>
                  <div class="swiper-slide">
                    <img src="https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=900&q=80"
                      alt="Growing With Our Clients" />
                  </div>
                  <div class="swiper-slide">
                    <img src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d?w=900&q=80"
                      alt="Where We Are Today" />
                  </div>
                  <div class="swiper-slide">
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=900&q=80"
                      alt="The Beginning" />
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <div class="container">
      <div class="stats-promo">
        <div class="stats-promo__inner">
          <span class="stats-promo__eyebrow">Our Track Record</span>

          <h3 class="stats-promo__heading">
            A Journey of Building, Learning & Growth.
          </h3>

          <div class="stats-promo__grid">
            <div class="stats-promo__item">
              <div class="stats-promo__num">10<span>+</span></div>
              <div class="stats-promo__label">Years</div>
            </div>

            <div class="stats-promo__item">
              <div class="stats-promo__num">250<span>+</span></div>
              <div class="stats-promo__label">Businesses</div>
            </div>

            <div class="stats-promo__item">
              <div class="stats-promo__num">300<span>+</span></div>
              <div class="stats-promo__label">Projects</div>
            </div>

            <div class="stats-promo__item">
              <div class="stats-promo__num">12<span>+</span></div>
              <div class="stats-promo__label">Industries</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <section class="about-secE">
      <div class="container">
        <div class="heading">
          <h3>Behind The <span>Work</span></h3>
          <p>
            The meetings, whiteboards, coffee, bugs, ideas, debates and small
            wins that happen before the final product.
          </p>
        </div>

        <div class="culture-gallery">
          <div class="culture-gallery__item culture-gallery__item--tall">
            <div class="culture-gallery__photo">
              <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=600&q=80"
                alt="Team meeting" />
            </div>
            <div class="culture-gallery__caption">
              <span>Monday, 09:00 AM</span>
              <i>Something finally clicked.</i>
            </div>
          </div>

          <div class="culture-gallery__item culture-gallery__item--square">
            <div class="culture-gallery__photo">
              <img src="https://images.unsplash.com/photo-1487014679447-9f8336841d58?auto=format&fit=crop&w=600&q=80"
                alt="Designer working" />
            </div>
            <div class="culture-gallery__caption">
              <span>Design desk</span>
              <i>Pixel by pixel.</i>
            </div>
          </div>

          <div class="culture-gallery__item culture-gallery__item--tall">
            <div class="culture-gallery__photo">
              <img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=600&q=80"
                alt="Developer coding" />
            </div>
            <div class="culture-gallery__caption">
              <span>Development</span>
              <i>47 tabs open. Still going.</i>
            </div>
          </div>

          <div class="culture-gallery__item culture-gallery__item--square">
            <div class="culture-gallery__photo">
              <img src="https://images.unsplash.com/photo-1497215728101-856f4ea42174?auto=format&fit=crop&w=600&q=80"
                alt="Office space" />
            </div>
            <div class="culture-gallery__caption">
              <span>The office</span>
              <i>Where it all happens.</i>
            </div>
          </div>

          <div class="culture-gallery__item culture-gallery__item--tall">
            <div class="culture-gallery__photo">
              <img src="https://images.unsplash.com/photo-1531403009284-440f080d1e12?auto=format&fit=crop&w=600&q=80"
                alt="Whiteboard session" />
            </div>
            <div class="culture-gallery__caption">
              <span>Whiteboard session</span>
              <i>Every idea starts messy.</i>
            </div>
          </div>

          <div class="culture-gallery__item culture-gallery__item--square">
            <div class="culture-gallery__photo">
              <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=600&q=80"
                alt="Coffee break" />
            </div>
            <div class="culture-gallery__caption">
              <span>3 PM coffee run</span>
              <i>Fuel for deadlines.</i>
            </div>
          </div>

          <div class="culture-gallery__item culture-gallery__item--tall">
            <div class="culture-gallery__photo">
              <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=600&q=80"
                alt="Client meeting" />
            </div>
            <div class="culture-gallery__caption">
              <span>Client meeting</span>
              <i>Good questions &gt; quick answers.</i>
            </div>
          </div>

          <div class="culture-gallery__item culture-gallery__item--square">
            <div class="culture-gallery__photo">
              <img src="https://images.unsplash.com/photo-1543269865-cbf427effbad?auto=format&fit=crop&w=600&q=80"
                alt="Team celebration" />
            </div>
            <div class="culture-gallery__caption">
              <span>Friday, 6 PM</span>
              <i>Ship it. Celebrate it.</i>
            </div>
          </div>
        </div>
      </div>
    </section>

   
<section class="founder-sec">
  <div class="container">
    <div class="founder-sec__wrap">

      <div class="founder-sec__media">
        <div class="founder-sec__frame"></div>
        <div class="founder-sec__photo">
          <img
            src="{{ asset('assets/images/home/wmfounder.webp
') }}"
            alt="Tariq Habib, Founder and Director of Web Mingo"
            loading="lazy"
          />
        </div>
      </div>

      <div class="founder-sec__content">
        <div class="heading">
          <span class="eyebrow">
            <span class="eyebrow-line"></span>
            The Mind Behind Web Mingo
          </span>
          <h3>It Started With A <span>Simple Belief.</span></h3>
        </div>

        <p class="founder-sec__quote">
          We're not here to simply build websites. We're here to build
          things that matter to the businesses behind them.
        </p>

        <p>
          Web Mingo is led by its Founder &amp; Director, Tariq Habib.
          His journey began with helping local businesses establish
          their online presence. Over the years, he has developed a
          strong understanding of diverse business models and how
          technology can support their goals.
        </p>

        <p>
          From retail and manufacturing to education, healthcare and
          real estate, he understands the processes, requirements and
          challenges that shape the right digital solution for each
          business.
        </p>

        <p>
          What began with a focus on helping local businesses has
          grown into a team offering website design and development,
          e-commerce solutions, custom development, SEO and digital
          marketing. Our approach remains the same: understand the
          business first, then build a solution around its needs.
        </p>

        <div class="founder-sec__belief">
          <span class="dot"></span>
          <p>Good digital work should create real value.</p>
        </div>

        <div class="founder-sec__footer">
          <div class="founder-sec__info">
            <h4>Tariq Habib</h4>
            <span>Founder &amp; Director</span>
          </div>
          <span class="founder-sec__pill">
            Professional Experience Since 2009
          </span>
        </div>
      </div>

    </div>
  </div>
</section>


    <div class="container">
      <div class="cta-promo">
        <div class="cta-promo__inner">
          <span class="cta-promo__eyebrow">Have Questions?</span>

          <h3 class="cta-promo__heading">
            Ready to Build Something<br />
            That Moves Your Business Forward?
          </h3>

          <p class="cta-promo__sub">
            Share your goals with us and let’s create a digital solution that
            fits your business, audience, and growth plans.
          </p>

          <div class="cta-promo__actions">
            <button class="btn btn-white" data-model=".enquire-pop">
              Get FREE Consultation
            </button>
            @if ($general->whatsapp_url)
<a href="{{ $general->whatsapp_url }}" target="_blank" rel="noopener" aria-label="WhatsApp" class="btn btn-outline-white">Chat on WhatsApp</a>
@endif
          </div>
        </div>
      </div>
    </div>

    <section class="home-secI">
  <svg xmlns="http://www.w3.org/2000/svg" style="display:none" aria-hidden="true">
    <symbol id="star-icon" viewBox="0 0 24 24">
      <path fill="currentColor" d="M12 .587l3.668 7.431 8.204 1.193-5.936 5.788 1.401 8.171L12 19.771l-7.337 3.399 1.401-8.171L.128 9.211l8.204-1.193z" />
    </symbol>
    <symbol id="arrow-icon" viewBox="0 0 24 24">
      <path fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M9 7h8v8" />
    </symbol>
    <symbol id="chevron-icon" viewBox="0 0 24 24">
      <path fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" d="M15 5l-7 7 7 7" />
    </symbol>
  </svg>

  <div class="container">
    <div class="heading">
      <h3>What Our <span>Clients Say</span></h3>
      <p>
        We create lasting partnerships through thoughtful design, reliable
        technology, and measurable digital results.
      </p>
    </div>

    <div class="swiper-wrap">
      <div class="swiper testiSwiper">
        <div class="swiper-wrapper">
          <div class="swiper-slide">
            <div class="test_card_group">
              <div class="test_card test_card--name">
                <h5>Sumit Kumar</h5>
                <span>The Exam Time, Delhi</span>
              </div>
              <div class="test_card">
                <div class="test_card__rating">
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                </div>
                <p>We had a clear idea of what we wanted to offer students, but turning that idea into a proper online platform required the right technical team. Web Mingo understood the requirement well and helped us bring it to life. We’re really happy with the work they’ve done for us.</p>
                <div class="test_card__meta">
                  <span class="test_card__tag">Educational Platform</span>
                  <a class="test_card__link" href="https://theexamtime.com" target="_blank" rel="noopener">Visit Website <svg><use href="#arrow-icon" /></svg></a>
                </div>
              </div>
            </div>
          </div>

          <div class="swiper-slide">
            <div class="test_card_group">
              <div class="test_card">
                <div class="test_card__rating">
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                </div>
                <p>Plants are best appreciated when people can see them properly, and we wanted our online presence to reflect our business. Web Mingo helped us present our nursery online in a much better way. The website gives our customers another way to discover what we offer.</p>
                <div class="test_card__meta">
                  <span class="test_card__tag">Plant Nursery</span>
                  <a class="test_card__link" href="https://hariyalinursery.com" target="_blank" rel="noopener">Visit Website <svg><use href="#arrow-icon" /></svg></a>
                </div>
              </div>
              <div class="test_card test_card--name">
                <h5>Mohd Umar</h5>
                <span>Hariyali Nursery, Malihabad</span>
              </div>
            </div>
          </div>

          <div class="swiper-slide">
            <div class="test_card_group">
              <div class="test_card test_card--name">
                <h5>Ashish Tirkey</h5>
                <span>Tirkey International, Noida</span>
              </div>
              <div class="test_card">
                <div class="test_card__rating">
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                </div>
                <p>What I appreciated about Web Mingo was their effort to understand our business before working on the website. The final work gave us a more professional online presence, which was exactly what we were looking for. Thank you to the team for their efforts and support.</p>
                <div class="test_card__meta">
                  <span class="test_card__tag">Recruitment Consultant</span>
                  <a class="test_card__link" href="https://tirkeyinternational.com" target="_blank" rel="noopener">Visit Website <svg><use href="#arrow-icon" /></svg></a>
                </div>
              </div>
            </div>
          </div>

          <div class="swiper-slide">
            <div class="test_card_group">
              <div class="test_card">
                <div class="test_card__rating">
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                </div>
                <p>Wahid Biryani has its own legacy, and presenting the brand online in the right way was important to us. Web Mingo worked on giving our business a digital presence that reflects the brand. We appreciate their work and the effort put into the project.</p>
                <div class="test_card__meta">
                  <span class="test_card__tag">Food &amp; Hospitality</span>
                  <a class="test_card__link" href="https://wahidbiryani.com" target="_blank" rel="noopener">Visit Website <svg><use href="#arrow-icon" /></svg></a>
                </div>
              </div>
              <div class="test_card test_card--name">
                <h5>Abid Ali Qureshi</h5>
                <span>Wahid Biryani, Lucknow</span>
              </div>
            </div>
          </div>

          <div class="swiper-slide">
            <div class="test_card_group">
              <div class="test_card test_card--name">
                <h5>Sushil Pandey</h5>
                <span>Adhyayanam Education, Azamgarh</span>
              </div>
              <div class="test_card">
                <div class="test_card__rating">
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                </div>
                <p>For an education-focused business, information needs to be presented clearly so that students and parents can understand it without confusion. Web Mingo helped us organise our online presence with that in mind. The team was helpful throughout the project, and we appreciate their contribution.</p>
                <div class="test_card__meta">
                  <span class="test_card__tag">Education Platform</span>
                  <a class="test_card__link" href="https://adhyayanam.co.in" target="_blank" rel="noopener">Visit Website <svg><use href="#arrow-icon" /></svg></a>
                </div>
              </div>
            </div>
          </div>

          <div class="swiper-slide">
            <div class="test_card_group">
              <div class="test_card">
                <div class="test_card__rating">
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                </div>
                <p>PashuGhar serves a market where simplicity really matters. We needed an online platform built around the needs of our users, not just a good-looking website. Web Mingo worked on understanding that requirement and building the platform accordingly. We value the effort the team put into the project.</p>
                <div class="test_card__meta">
                  <span class="test_card__tag">Livestock Classified</span>
                  <a class="test_card__link" href="https://pashughar.com" target="_blank" rel="noopener">Visit Website <svg><use href="#arrow-icon" /></svg></a>
                </div>
              </div>
              <div class="test_card test_card--name">
                <h5>Mohd Faisal</h5>
                <span>PashuGhar Livestock Trade &amp; Marketing, Delhi</span>
              </div>
            </div>
          </div>

          <div class="swiper-slide">
            <div class="test_card_group">
              <div class="test_card test_card--name">
                <h5>Mohd Rais</h5>
                <span>Prakash Prabhaw, Lucknow</span>
              </div>
              <div class="test_card">
                <div class="test_card__rating">
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                </div>
                <p>A news website needs to be organised, easy to manage and ready for regular publishing. Web Mingo understood the practical side of our requirements and worked on a platform suited to our needs. We appreciate their technical work and the support provided during the project.</p>
                <div class="test_card__meta">
                  <span class="test_card__tag">News Portal &amp; Agency</span>
                  <a class="test_card__link" href="https://prakashprabhaw.com" target="_blank" rel="noopener">Visit Website <svg><use href="#arrow-icon" /></svg></a>
                </div>
              </div>
            </div>
          </div>

          <div class="swiper-slide">
            <div class="test_card_group">
              <div class="test_card">
                <div class="test_card__rating">
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                </div>
                <p>I’m genuinely pleased with the work Web Mingo has done. They took the project seriously, paid attention to the details and worked to deliver a website that presents the business professionally. It’s been a positive experience, and I’d be happy to recognise the team for their work.</p>
                <div class="test_card__meta">
                  <span class="test_card__tag">Book Publishing &amp; Printing</span>
                  <a class="test_card__link" href="https://bookempire.co.uk" target="_blank" rel="noopener">Visit Website <svg><use href="#arrow-icon" /></svg></a>
                </div>
              </div>
              <div class="test_card test_card--name">
                <h5>Andy Cox</h5>
                <span>Book Empire &amp; Nuvem Print, Leeds, UK</span>
              </div>
            </div>
          </div>

          <div class="swiper-slide">
            <div class="test_card_group">
              <div class="test_card test_card--name">
                <h5>Puneet Mittal</h5>
                <span>Archana Saree Emporium, Delhi</span>
              </div>
              <div class="test_card">
                <div class="test_card__rating">
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                </div>
                <p>When you're selling sarees online, how the products are presented makes a big difference. We wanted customers to browse our collection comfortably and get a better feel for our products. Web Mingo helped us take that step, and we're pleased with the way our online store has come together.</p>
                <div class="test_card__meta">
                  <span class="test_card__tag">Saree &amp; Ethnic Wear</span>
                  <a class="test_card__link" href="https://archanasaree.com" target="_blank" rel="noopener">Visit Website <svg><use href="#arrow-icon" /></svg></a>
                </div>
              </div>
            </div>
          </div>

          <div class="swiper-slide">
            <div class="test_card_group">
              <div class="test_card">
                <div class="test_card__rating">
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                </div>
                <p>We wanted a website that felt right for our brand rather than something built from a standard template. Web Mingo worked with our requirements and helped translate the idea into a finished website. I appreciate the team's involvement and the effort they put into the project.</p>
                <div class="test_card__meta">
                  <span class="test_card__tag">Perfumes &amp; Luxury</span>
                  <a class="test_card__link" href="https://lapavone.com" target="_blank" rel="noopener">Visit Website <svg><use href="#arrow-icon" /></svg></a>
                </div>
              </div>
              <div class="test_card test_card--name">
                <h5>Mayur Kinra</h5>
                <span>Lapavone, Rajasthan</span>
              </div>
            </div>
          </div>

          <div class="swiper-slide">
            <div class="test_card_group">
              <div class="test_card test_card--name">
                <h5>Rajesh Prasad</h5>
                <span>Regional College of Polytechnic, Lucknow</span>
              </div>
              <div class="test_card">
                <div class="test_card__rating">
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                </div>
                <p>A college website should make it easy for students and parents to find the information they need. Web Mingo understood the importance of presenting our institution clearly online. We appreciate the team's work and their support in developing our website.</p>
                <div class="test_card__meta">
                  <span class="test_card__tag">Educational Institution</span>
                  <a class="test_card__link" href="https://rcpindia.org" target="_blank" rel="noopener">Visit Website <svg><use href="#arrow-icon" /></svg></a>
                </div>
              </div>
            </div>
          </div>

          <div class="swiper-slide">
            <div class="test_card_group">
              <div class="test_card">
                <div class="test_card__rating">
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                  <svg><use href="#star-icon" /></svg>
                </div>
                <p>For a resort, the website is often one of the first things a potential guest sees. We wanted it to create the right impression and present our property well. Web Mingo helped us build that online presence, and we're thankful for the work and attention the team gave to our project.</p>
                <div class="test_card__meta">
                  <span class="test_card__tag">Resort &amp; Hospitality</span>
                  <a class="test_card__link" href="https://sparrowresort.com" target="_blank" rel="noopener">Visit Website <svg><use href="#arrow-icon" /></svg></a>
                </div>
              </div>
              <div class="test_card test_card--name">
                <h5>Nafees Ahmad</h5>
                <span>Sparrow Resort, Lucknow</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <button type="button" class="testi-nav testi-prev" aria-label="Previous">
        <svg><use href="#chevron-icon" /></svg>
      </button>

      <button type="button" class="testi-nav testi-next" aria-label="Next">
        <svg><use href="#chevron-icon" /></svg>
      </button>
    </div>
  </div>
</section>
  </main>
@endsection

@push('scripts')
  <script>
    const textSlider = new Swiper(".textSlider", {
      direction: "vertical",
      slidesPerView: 1,
      effect: "slide",
      speed: 700,
      autoHeight: true, // adjusts height to slide content, no overlap
      allowTouchMove: false,
    });

    const mediaSlider = new Swiper(".mediaSlider", {
      slidesPerView: 1,
      spaceBetween: 10,
      fadeEffect: { crossFade: true },
      speed: 700,
      navigation: {
        nextEl: ".tl-next",
        prevEl: ".tl-prev",
      },
    });

    mediaSlider.on("slideChange", () => {
      const i = mediaSlider.activeIndex;
      updateTrack(i);
      document.getElementById("ghostYear").textContent = String(
        i + 1,
      ).padStart(2, "0");
      document.getElementById("tlCurrent").textContent = String(
        i + 1,
      ).padStart(2, "0");
    });

    // sync both swipers
    textSlider.controller.control = mediaSlider;
    mediaSlider.controller.control = textSlider;

    // bottom year track sync
    const trackPoints = document.querySelectorAll(
      ".timeline-track .track-points li",
    );
    const trackFill = document.querySelector(".track-fill");

    function updateTrack(index) {
      trackPoints.forEach((li, i) =>
        li.classList.toggle("active", i === index),
      );
      trackFill.style.width = (index / (trackPoints.length - 1)) * 100 + "%";
    }

    trackPoints.forEach((li) => {
      li.addEventListener("click", () => {
        mediaSlider.slideTo(parseInt(li.dataset.index, 10));
      });
    });

    mediaSlider.on("slideChange", () => {
      updateTrack(mediaSlider.activeIndex);
    });

    updateTrack(0);
  </script>

  <script>
    gsap.registerPlugin(ScrollTrigger);

    document.querySelectorAll(".about-secC").forEach((section) => {
      const years = ["2012", "2016", "2020", "2024", "NOW"];
      const dots = section.querySelectorAll(".step-rail__list li");
      const railFill = section.querySelector("[data-rail-fill]");
      const ghost = section.querySelector("[data-ghost]");
      const current = section.querySelector("[data-current]");
      const frameTag = section.querySelector("[data-frame-tag]");

      const textSwiper = new Swiper(section.querySelector(".textSlider"), {
        direction: "vertical",
        speed: 900,
        allowTouchMove: false,
        effect: "slide",
        autoHeight: false,
      });

      const mediaSwiper = new Swiper(section.querySelector(".mediaSlider"), {
        effect: "fade",
        fadeEffect: { crossFade: true },
        speed: 900,
        allowTouchMove: false,
      });

      const total = textSwiper.slides.length;

      textSwiper.on("slideChange", () => {
        const idx = textSwiper.activeIndex;
        const primaryColor =
          getComputedStyle(section).getPropertyValue("--primary").trim() ||
          "#000";

        mediaSwiper.slideTo(idx);

        dots.forEach((el, i) => {
          const active = i <= idx;
          el.classList.toggle("is-active", active);

          gsap.to(el, {
            backgroundColor: active ? primaryColor : "#ffffff",
            borderColor: active ? primaryColor : "rgba(0,0,0,.22)",
            duration: 0.35,
            ease: "power1.out",
          });
        });

        gsap.to(railFill, {
          height: `${(idx / (total - 1)) * 100}%`,
          backgroundColor: primaryColor,
          boxShadow: `0 0 12px ${primaryColor}`,
          duration: 0.5,
          ease: "power2.out",
        });

        ghost.textContent = String(idx + 1).padStart(2, "0");
        current.textContent = String(idx + 1).padStart(2, "0");
        frameTag.textContent = years[idx];

        gsap.fromTo(
          ghost,
          { scale: 0.9, opacity: 0.6 },
          { scale: 1, opacity: 1, duration: 0.4, ease: "power2.out" },
        );
      });

      let lastIndex = -1;

      ScrollTrigger.matchMedia({
        "(min-width: 900px)": function () {
          ScrollTrigger.create({
            trigger: section,
            start: "top top",
            end: () => `+=${window.innerHeight * (total - 1) * 1.15}`,
            pin: true,
            scrub: 0.6,
            onUpdate: (self) => {
              const idx = Math.min(
                total - 1,
                Math.floor(self.progress * total),
              );
              if (idx !== lastIndex) {
                lastIndex = idx;
                textSwiper.slideTo(idx);
              }
            },
            onLeaveBack: () => {
              lastIndex = 0;
              textSwiper.slideTo(0);
            },
          });
        },

        "(max-width: 899px)": function () {
          textSwiper.params.direction = "horizontal";
          textSwiper.params.allowTouchMove = true;
          mediaSwiper.params.allowTouchMove = true;
          textSwiper.update();
          mediaSwiper.update();
        },
      });
    });
  </script>
@endpush