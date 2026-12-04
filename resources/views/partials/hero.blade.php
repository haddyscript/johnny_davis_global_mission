<!-- ============================================================
     HERO
     Live text and buttons on the left, Johnny's photo (used exactly as
     provided) on the right. The photo's white studio background blends into
     the hero's white right side, so no cut-out is needed.
============================================================ -->
<section id="hero" aria-label="Johnny Davis Ministries Hero">

  <div class="container hero-inner">
    <div class="hero-content">
      <div class="hero-badge hero-badge-icon">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2 4 5v6c0 5.25 3.4 9.74 8 11 4.6-1.26 8-5.75 8-11V5l-8-3zm0 2.18 6 2.25V11c0 4.17-2.6 7.79-6 8.92C8.6 18.79 6 15.17 6 11V6.43l6-2.25z"/></svg>
        <span>Empowering to Lead</span>
        <span class="hero-badge-sep" aria-hidden="true">&#124;</span>
        <span>Maximizing Vision</span>
      </div>

      <h1 class="hero-headline">
        <span class="hero-headline-line hero-headline-navy">Johnny Davis</span>
        <span class="hero-headline-line hero-headline-gold">Ministries <span class="hero-headline-dash" aria-hidden="true">&mdash;</span></span>
      </h1>

      <p class="hero-script">Transforming Lives | Empowering Communities.</p>

      <p class="hero-explore">
        {{ $cms->text('hero', 'explore_line', 'Explore ministry updates, videos, podcast, and upcoming events.') }}
      </p>

      <div class="hero-ctas">
        <a href="#daily-push" class="btn btn-blue btn-lg">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
          Watch Daily Push
        </a>
        <a href="{{ str_contains(request()->getHost(), 'johnnydavisministries.org') ? route('donate').'?campaign=Feed+Filipino+Children' : route('donate') }}" class="btn btn-outline btn-lg">
          <span class="hero-cta-heart" aria-hidden="true">&#9829;</span> Support the Mission
        </a>
      </div>
    </div>

    <figure class="hero-portrait">
      <img class="hero-photo"
           src="{{ asset('images/johnny-davis-ministry/johnny-davis-hero-chair.webp') }}"
           alt="Johnny Davis"
           width="971" height="1620"
           fetchpriority="high"
           decoding="async" />
    </figure>
  </div>

  <ul class="hero-focus" aria-label="Ministry focus areas">
    <li>Teaching</li>
    <li>Prophetic Word</li>
    <li>Prayer</li>
    <li>Healing</li>
  </ul>

</section>
