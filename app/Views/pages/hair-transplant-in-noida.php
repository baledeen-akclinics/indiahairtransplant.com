<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="iht-about">

  <div class="brand-accent" aria-hidden="true"></div>

  <!-- ============ BANNER ============ -->
  <section class="page-hero" role="banner" aria-label="Hair Transplant in Noida Banner">
    <div class="container wrap">
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="<?= base_url() ?>">Home</a>
        <span class="sep">›</span>

        <a href="<?= base_url('hair-transplant') ?>">Hair Transplant</a>
        <span class="sep">›</span>

        <span aria-current="page">Hair Transplant in Noida</span>
      </nav>

      <h1 class="page-title">Hair Transplant in Noida</h1>
      <p class="page-sub">
        Looking for a trusted hair transplant clinic in Noida? At IHT, every procedure is carefully planned and performed by qualified surgeons with customised hairline design, precise graft placement, and long-term donor area preservation.
      </p>
      <?= $this->include('partials/hero-consult-cta') ?>
    </div>
  </section>

  <!-- ============ MEDIA INTRO ============ -->
  <section class="internal-white">
    <div class="container">

      <h2 class="results-title">Hair Transplant in Noida: Advanced Techniques & Trusted Care</h2>

      <div class="results-divider">
        <span class="line"></span>
        <span class="cross">✚</span>
        <span class="line"></span>
      </div>

      <div class="cs-wrap">
        <div class="cs-content">

          <p class="cs-text">
            Hair thinning often begins gradually. You may notice a widening hairline, thinning crown, or reduced density while styling your hair. In a growing corporate and residential hub like Noida, appearance and confidence are closely connected. Many individuals searching for a hair transplant in Noida are looking for a permanent medical solution rather than temporary cosmetic fixes.
          </p>

          <p class="cs-text">
            India Hair Transplant (IHT) is trusted by patients from Noida and across NCR for its ethical planning, surgical precision, and natural-looking results. Public figures and professionals prefer IHT for its structured approach, privacy standards, and long-term donor safety.
          </p>

          <p class="cs-text">
            At IHT, every procedure begins with a detailed scalp assessment, graft calculation, customised hairline design, and donor preservation planning. Surgeries are performed by qualified surgeons using advanced techniques that focus on correct angulation, balanced density, and lasting stability.
          </p>

          <p class="cs-text">
            If you are considering a hair transplant in Noida, book a detailed consultation to understand graft requirements, technique suitability, and transparent cost estimation based on medical evaluation.
          </p>

        </div>
      </div>

    </div>
  </section>


  <!-- ============ RESULTS SECTION ============ -->
  <section class="results-section" id="results">
    <div class="container">
      <h2 class="results-title">Hair Transplant Results Delivered at IHT</h2>

      <div class="results-divider">
        <span class="line"></span>
        <span class="cross">✚</span>
        <span class="line"></span>
      </div>

      <div class="results-carousel" role="region" aria-label="Before & After Hair Transplant Results in Noida">
        <button class="rc-arrow rc-prev" type="button">‹</button>

        <div class="rc-track">
          <figure class="rc-slide"><div class="rc-card"><img loading="lazy" src="<?= base_url('assets/images/iht-result-1.webp') ?>" alt="Hair transplant before and after result at IHT - patient 1"></div></figure>
          <figure class="rc-slide"><div class="rc-card"><img loading="lazy" src="<?= base_url('assets/images/iht-result-2.webp') ?>" alt="Hair transplant before and after result at IHT - patient 2"></div></figure>
          <figure class="rc-slide"><div class="rc-card"><img loading="lazy" src="<?= base_url('assets/images/iht-result-3.webp') ?>" alt="Hair transplant before and after result at IHT - patient 3"></div></figure>
          <figure class="rc-slide"><div class="rc-card"><img loading="lazy" src="<?= base_url('assets/images/iht-result-4.webp') ?>" alt="Hair transplant before and after result at IHT - patient 4"></div></figure>
          <figure class="rc-slide"><div class="rc-card"><img loading="lazy" src="<?= base_url('assets/images/iht-result-5.webp') ?>" alt="Hair transplant before and after result at IHT - patient 5"></div></figure>
          <figure class="rc-slide"><div class="rc-card"><img loading="lazy" src="<?= base_url('assets/images/iht-result-6.webp') ?>" alt="Hair transplant before and after result at IHT - patient 6"></div></figure>
        </div>

        <button class="rc-arrow rc-next" type="button">›</button>
      </div>

      <p class="results-text">
        These results reflect careful graft planning, surgical expertise, and medically supervised execution. Real patient testimonials help individuals understand recovery timelines and long-term outcome expectations.
      </p>
    </div>
  </section>


  <!-- ============ COST SECTION ============ -->
  <section class="internal-white">
    <div class="container">

      <h2 class="results-title">Average Hair Transplant Cost in Noida Based on Graft Requirement</h2>

      <div class="results-divider">
        <span class="line"></span>
        <span class="cross">✚</span>
        <span class="line"></span>
      </div>

      <div class="cs-content">

        <p class="cs-text">
          The cost of a hair transplant in Noida usually ranges from Rs. 55,000 to Rs. 4,20,000 depending on the number of grafts required, the technique used, and overall case complexity.
        </p>

        <p class="cs-text">
          The final cost is determined only after detailed scalp analysis and donor area assessment during consultation.
        </p>

        <!-- City comparison table excluding Noida -->
        <div class="iht-table-wrap">
          <table class="iht-cost-table">
            <thead>
              <tr>
                <th>City</th>
                <th>Cost on Lower Side (Rs.)</th>
                <th>Cost on Higher Side (Rs.)</th>
              </tr>
            </thead>
            <tbody>
              <tr><td>Delhi</td><td>Rs. 60,000</td><td>Rs. 4,50,000+</td></tr>
              <tr><td>Mumbai</td><td>Rs. 90,000</td><td>Rs. 4,50,000+</td></tr>
              <tr><td>Bangalore</td><td>Rs. 85,000</td><td>Rs. 4,00,000+</td></tr>
              <tr><td>Chandigarh</td><td>Rs. 50,000</td><td>Rs. 3,50,000+</td></tr>
              <tr><td>Ludhiana</td><td>Rs. 50,000</td><td>Rs. 4,50,000+</td></tr>
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </section>


  <?= $this->include('partials/location') ?>


  <!-- ============ FAQ SECTION ============ -->
  <section class="results-section faq-sec faq--light">
    <div class="container">
      <h2 class="results-title">FAQs</h2>

      <div class="results-divider">
        <span class="line"></span><span class="cross">+</span><span class="line"></span>
      </div>

      <div class="faq-list">

        <article class="faq-item">
          <button class="faq-q"><span>What is the cost of hair transplant in Noida?</span></button>
          <div class="faq-a">Hair transplant cost in Noida generally ranges from Rs. 55,000 to Rs. 4,20,000 depending on graft requirement and case complexity.</div>
        </article>

        <article class="faq-item">
          <button class="faq-q"><span>Is Noida water quality responsible for hair fall?</span></button>
          <div class="faq-a">In some individuals, hard water, pollution exposure, and work-related stress may worsen dryness or breakage. A medical evaluation helps determine if thinning is temporary or pattern hair loss.</div>
        </article>

        <article class="faq-item">
          <button class="faq-q"><span>How long does it take to see results?</span></button>
          <div class="faq-a">New hair growth usually starts around 3 to 4 months after surgery, with full visible results appearing between 10 to 12 months.</div>
        </article>

        <article class="faq-item">
          <button class="faq-q"><span>Who performs the hair transplant surgery?</span></button>
          <div class="faq-a">At IHT, critical surgical steps such as graft extraction, hairline design, and implantation are performed by qualified surgeons.</div>
        </article>

        <article class="faq-item">
          <button class="faq-q"><span>How can I book consultation?</span></button>
          <div class="faq-a">You can call <a href="tel:+919780983427">+91 97809 83427</a> or message us on <a href="https://wa.akclinics.com/AKC3355" target="_blank" rel="noopener">WhatsApp</a> to schedule a detailed consultation.</div>
        </article>

      </div>
    </div>
  </section>

</div>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "WebPage",
      "url": "https://indiahairtransplant.com/hair-transplant-in-noida",
      "isPartOf": {
        "@type": "WebSite",
        "url": "https://indiahairtransplant.com/"
      }
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "What is the cost of hair transplant in Noida?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Hair transplant cost in Noida generally ranges from Rs. 55,000 to Rs. 4,20,000 depending on graft requirement and case complexity."
          }
        },
        {
          "@type": "Question",
          "name": "Is Noida water quality responsible for hair fall?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "In some individuals, hard water, pollution exposure, and work-related stress may worsen dryness or breakage. A medical evaluation helps determine if thinning is temporary or pattern hair loss."
          }
        },
        {
          "@type": "Question",
          "name": "How long does it take to see results?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "New hair growth usually starts around 3 to 4 months after surgery, with full visible results appearing between 10 to 12 months."
          }
        },
        {
          "@type": "Question",
          "name": "Who performs the hair transplant surgery?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "At IHT, critical surgical steps such as graft extraction, hairline design, and implantation are performed by qualified surgeons."
          }
        },
        {
          "@type": "Question",
          "name": "How can I book consultation?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "You can call or WhatsApp +91-97799-44207 to schedule a detailed consultation."
          }
        }
      ]
    }
  ]
}
</script>

<?= $this->endSection() ?>
