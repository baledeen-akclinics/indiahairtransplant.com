<?= $this->extend('layouts/app') ?>

<?= $this->section('styles') ?>
<style>.iht-about .internal-grey .cs-text a,.iht-about .internal-grey .feature-list a,.iht-about .celeb-story .cs-text a,.iht-about .celeb-story .feature-list a{color:#fff!important;text-decoration:underline;text-underline-offset:2px}.iht-steps{list-style:none;margin:14px 0 0;padding:0;display:grid;gap:12px;counter-reset:ihtstep}.iht-steps li{position:relative;margin:0;padding:14px 18px 14px 62px;background:#fff;border-radius:12px;box-shadow:0 1px 3px rgba(15,24,49,.10)}.iht-steps li::before{counter-increment:ihtstep;content:counter(ihtstep);position:absolute;left:18px;top:14px;width:30px;height:30px;border-radius:50%;background:var(--cta,#f39c12);color:#fff;font:700 14px/30px Inter,sans-serif;text-align:center}.iht-steps--plain li{padding-left:18px;border-left:4px solid var(--cta,#f39c12)}.iht-steps--plain li::before{content:none}.iht-steps h3{margin:0 0 4px;font:600 16px/1.35 Inter,sans-serif;color:#0F1831}.iht-steps p{margin:0;font-size:14.5px;line-height:1.65;color:#374151}@media (min-width:981px){.iht-about .cs-wrap:has(.iht-steps){align-items:start}}.iht-about .iht-steps{padding:0!important;margin-left:0!important}.iht-about .iht-steps--plain li{padding:14px 18px!important}.iht-about .iht-steps li{list-style:none!important}.iht-about .iht-steps h3{color:#0F1831!important}.iht-video{position:relative;width:100%;aspect-ratio:16/9;border-radius:12px;overflow:hidden;margin:0;background:#000;box-shadow:0 10px 30px rgba(0,0,0,.18)}.iht-video-sec .cs-wrap{display:grid!important;grid-template-columns:minmax(0,1.15fr) minmax(0,1fr)!important;gap:36px!important;align-items:center!important;max-width:1180px;margin-left:auto;margin-right:auto}.iht-video-sec .iht-video-col{width:100%}.iht-video-sec .cs-content{max-width:none!important;margin:0!important}.iht-video-sec .cs-content ul{display:block!important;columns:1!important;grid-template-columns:1fr!important}@media (max-width:980px){.iht-video-sec .cs-wrap{grid-template-columns:1fr!important;gap:18px!important}}.iht-video iframe{position:absolute;inset:0;width:100%;height:100%;border:0}@media (max-width:700px){.iht-about .iht-cost-table{min-width:0}.iht-about .iht-cost-table thead th,.iht-about .iht-cost-table tbody td{padding:10px 8px;font-size:13px}}</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="iht-about">

  <div class="brand-accent" aria-hidden="true"></div>

<section class="page-hero" role="banner" aria-label="Hair Transplant Cost in Mohali banner">
  <div class="container wrap">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= base_url() ?>">Home</a>
      <span class="sep">›</span>
      <a href="<?= base_url('hair-transplant') ?>">Hair Transplant</a>
      <span class="sep">›</span>
      <span aria-current="page">Hair Transplant Cost in Mohali</span>
    </nav>

    <h1 class="page-title">Hair Transplant Cost in Mohali</h1>
    <p class="page-sub">Transparent graft-based pricing, no-cost EMI and expert surgical care for patients from Mohali, Kharar and nearby sectors.</p>
    <?= $this->include('partials/hero-consult-cta') ?>
  </div>
</section>

<section class="internal-grey">
  <div class="container">
    <div class="cs-wrap">
      <div class="cs-content">
        <p class="cs-text">
          <strong>Quick answer:</strong> For patients from Mohali, a hair transplant at IHT typically costs between ₹50,000 and ₹4,50,000. The cost depends mainly on the number of grafts (usually 1,000 to 5,500) and the technique, with indicative rates of about ₹40 to ₹120 per graft. Mohali patients plan their hair transplant at IHT's Ludhiana clinics, about two hours away, where treatment is led by Dr Kapil Dua, Past President of the International Society of Hair Restoration Surgery (ISHRS). No-cost EMI options are available.
        </p>
      </div>
    </div>
  </div>
</section>

<section class="results-section" id="results" aria-labelledby="resultsHeading">
  <div class="container">
    <h2 id="resultsHeading" class="results-title">Hair Transplant Results for Mohali Patients</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="results-carousel" id="resultsCarousel" role="region" aria-roledescription="carousel" aria-label="Before and after hair transplant results at IHT">
      <button class="rc-arrow rc-prev" aria-label="Previous results" type="button">‹</button>
      <div class="rc-track" id="rcTrack" aria-live="polite">
        <figure class="rc-slide">
          <div class="rc-card">
            <img loading="lazy" src="<?= base_url('assets/images/iht-result-1.webp') ?>" alt="Hair transplant before and after result at IHT, patient 1">
          </div>
        </figure>
        <figure class="rc-slide">
          <div class="rc-card">
            <img loading="lazy" src="<?= base_url('assets/images/iht-result-2.webp') ?>" alt="Hair transplant before and after result at IHT, patient 2">
          </div>
        </figure>
        <figure class="rc-slide">
          <div class="rc-card">
            <img loading="lazy" src="<?= base_url('assets/images/iht-result-3.webp') ?>" alt="Hair transplant before and after result at IHT, patient 3">
          </div>
        </figure>
        <figure class="rc-slide">
          <div class="rc-card">
            <img loading="lazy" src="<?= base_url('assets/images/iht-result-4.webp') ?>" alt="Hair transplant before and after result at IHT, patient 4">
          </div>
        </figure>
        <figure class="rc-slide">
          <div class="rc-card">
            <img loading="lazy" src="<?= base_url('assets/images/iht-result-5.webp') ?>" alt="Hair transplant before and after result at IHT, patient 5">
          </div>
        </figure>
        <figure class="rc-slide">
          <div class="rc-card">
            <img loading="lazy" src="<?= base_url('assets/images/iht-result-6.webp') ?>" alt="Hair transplant before and after result at IHT, patient 6">
          </div>
        </figure>
      </div>
      <button class="rc-arrow rc-next" aria-label="Next results" type="button">›</button>
    </div>

    <p class="results-text">Every result shown here was planned around the patient's own hair loss pattern, donor strength and long-term goals. Your consultation includes a personalised graft plan, so you can see what a similar approach could achieve for you.</p>
  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Hair Transplant for Mohali Patients</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Mohali, officially Sahibzada Ajit Singh Nagar (SAS Nagar), is the Punjab side of the Chandigarh Tricity and one of the region's fastest-growing residential and IT centres. With IT City, Aerocity and newer sectors along Airport Road, many residents are working professionals who want treatment that is planned carefully and fits around their week.
        </p>
        <p class="cs-text">
          Mohali patients also have plenty of clinics close by in <a href="<?= base_url('hair-transplant-in-chandigarh') ?>">Chandigarh</a> and Panchkula. A sensible way to compare them is on who plans and performs the surgery, how your donor area is protected and how clearly the cost is written down, rather than on distance alone. Many Mohali patients choose IHT's Ludhiana clinics, about two hours away, for a planned day procedure, with the consultation and most follow-ups done by video from home.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey iht-video-sec">
  <div class="container">

    <h2 class="results-title">Watch Before You Plan Your Hair Transplant from Mohali</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-img iht-video-col">
        <div class="iht-video"><iframe loading="lazy" src="https://www.youtube-nocookie.com/embed/Dhm6LF1fYLQ?rel=0&amp;start=2057" title="Hair transplant video for patients from Mohali" allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe></div>
      </div>

      <div class="cs-content">

        <p class="cs-text">
          If you are still weighing up a hair transplant, take a few minutes to watch this conversation before you book. The video starts at the part most relevant to planning your treatment.
        </p>
        <p class="cs-text">
          Hearing a hair transplant discussed in detail often answers questions you did not know to ask, and makes your consultation more useful.
        </p>
        <p class="cs-text">
          Watch it before your consultation, then bring your questions to IHT's team from Mohali.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Best Time of Year for a Hair Transplant in Mohali</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          The Tricity has clear seasons. Summer runs from around mid-March to mid-June, with daytime temperatures commonly between 35°C and 42°C. The monsoon brings humid weather from late June to mid-September, followed by a pleasant autumn and a cool winter.
        </p>
        <p class="cs-text">
          The season matters because, in the first weeks after surgery, patients are generally advised to keep the scalp out of direct sun, avoid heavy sweating and keep it clean. That is easier in cooler months, so many Mohali patients find October to March the most comfortable time to recover. A transplant can still be done in summer or the monsoon with a little extra care, and the same advice applies to patients across the Tricity, including <a href="<?= base_url('hair-transplant-in-panchkula') ?>">Panchkula</a>.
        </p>
        <div class="iht-table-wrap" role="region" aria-label="Seasons in Mohali and what they mean for recovery" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Season</th><th>Approximate months</th><th>Recovery notes</th></tr></thead>
            <tbody>
                <tr><td>Autumn and winter</td><td>Mid-September to February</td><td>Most comfortable for recovery; less heat and sweating</td></tr>
                <tr><td>Spring</td><td>March</td><td>Usually comfortable early in the month; heat builds later</td></tr>
                <tr><td>Summer</td><td>April to mid-June</td><td>Travel early in the day, stay indoors in the afternoon heat and avoid sweating</td></tr>
                <tr><td>Monsoon</td><td>Late June to mid-September</td><td>Humid; keep the scalp dry and follow washing instructions closely</td></tr>
            </tbody>
          </table>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Fitting a Hair Transplant Around Work in Mohali</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          IHT's Ludhiana clinics are open Monday to Sunday, 10:30 am to 6:30 pm, so your procedure can fall on a weekend. Many Mohali professionals choose a Friday or Saturday procedure and use the following days to rest before returning to the office.
        </p>
        <div class="iht-table-wrap" role="region" aria-label="How a hair transplant can fit into a working week" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Step</th><th>How it usually fits</th></tr></thead>
            <tbody>
                <tr><td>Video consultation</td><td>During a lunch break or after work, with an initial graft estimate</td></tr>
                <tr><td>Procedure</td><td>One day at the clinic, often planned before a weekend</td></tr>
                <tr><td>Back to desk work</td><td>Many patients return within about one to two weeks; your surgeon advises on timing</td></tr>
                <tr><td>Follow-up reviews</td><td>At month 3, month 6 and months 9 to 12, by video where suitable</td></tr>
            </tbody>
          </table>
        </div>
        <p class="cs-text">
          If discretion matters, unshaven FUE places grafts without shaving the head, so your appearance changes less during the first weeks. Your surgeon will tell you whether it suits your hair loss pattern.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Hair Transplant Cost for Mohali Patients</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Your cost depends on the number of grafts you need and the technique your surgeon recommends. The final cost depends on your requirements and is shared after a consultation, once the doctor understands your needs and expectations.
        </p>
        <ul class="iht-steps iht-steps--plain">
          <li>
            <h3>FUE: ₹40 to ₹70 per graft</h3>
            <p>Follicles are taken individually from the donor area, leaving no linear scar. A natural choice for most patients.</p>
          </li>
          <li>
            <h3>Bio-FUE™: ₹40 to ₹90 per graft</h3>
            <p>IHT's trademarked approach, which adds growth factor support to FUE with a focus on graft quality and healing.</p>
          </li>
          <li>
            <h3>Unshaven FUE: ₹80 to ₹120 per graft</h3>
            <p>Grafts are extracted and implanted without shaving the head, for patients who want a discreet recovery.</p>
          </li>
        </ul>
        <div class="iht-table-wrap" role="region" aria-label="Hair transplant cost by number of grafts" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Number of grafts</th><th>Cost on lower side</th><th>Cost on higher side</th><th>Usual sittings</th></tr></thead>
            <tbody>
                <tr><td>1,000 to 1,500</td><td>₹50,000</td><td>₹1,20,000</td><td>1</td></tr>
                <tr><td>1,800 to 2,200</td><td>₹60,000</td><td>₹1,80,000</td><td>1</td></tr>
                <tr><td>2,200 to 2,800</td><td>₹80,000</td><td>₹2,20,000</td><td>1</td></tr>
                <tr><td>3,500 to 4,000</td><td>₹1,30,000</td><td>₹3,20,000</td><td>2</td></tr>
                <tr><td>4,500 to 5,500</td><td>₹1,70,000</td><td>₹4,50,000</td><td>2</td></tr>
                <tr><td>5,500+</td><td>Decided after the surgeon's assessment</td><td></td><td>2</td></tr>
            </tbody>
          </table>
        </div>
        <p class="cs-text">
          <strong>Example:</strong> a 2,000-graft FUE procedure comes to roughly ₹80,000 to ₹1,40,000. The <a href="<?= base_url('hair-transplant-cost') ?>">hair transplant cost guide</a> explains how pricing works in more detail.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">How Many Grafts Will You Need?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Graft numbers depend on your stage of hair loss, the area to be covered, your hair characteristics and the strength of your donor area. The ranges below are commonly used totals for a complete restoration; larger totals are often planned across two sessions.
        </p>
        <div class="iht-table-wrap" role="region" aria-label="Estimated grafts by Norwood stage" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Norwood stage</th><th>Typical area treated</th><th>Estimated total grafts</th></tr></thead>
            <tbody>
                <tr><td>Stage 2A to 3</td><td>Hairline and temples</td><td>1,400 to 2,400</td></tr>
                <tr><td>Stage 3 vertex</td><td>Hairline and crown</td><td>1,800 to 3,200</td></tr>
                <tr><td>Stage 4</td><td>Front, mid-scalp and crown</td><td>2,200 to 3,800</td></tr>
                <tr><td>Stage 5</td><td>Front, mid-scalp and crown</td><td>2,600 to 4,500</td></tr>
                <tr><td>Stage 6</td><td>Most of the top of the scalp</td><td>3,000 to 5,600</td></tr>
                <tr><td>Stage 7</td><td>Most of the top of the scalp</td><td>4,500 to 6,000</td></tr>
            </tbody>
          </table>
        </div>
        <p class="cs-text">
          For a quick personal estimate, try the <a href="<?= base_url('hair-transplant-cost-calculator') ?>">hair transplant cost calculator</a>.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">What the Cost Includes and No-Cost EMI</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          The quoted cost covers your surgery, including the surgeon's fees, operation theatre charges and the medication involved. The team explains your graft count, technique and follow-up schedule. No-cost EMI options are available through Bajaj Finance and other finance providers, and our team explains eligibility during your consultation.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Checks and Red Flags When Choosing a Clinic</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <ul class="feature-list">
          <li>Ask who plans your hairline and performs the key surgical steps</li>
          <li>Ask for your graft count and how the per-graft rate applies to you</li>
          <li>Be wary of a price quoted over the phone without any scalp or donor assessment</li>
          <li>Be wary of very high graft numbers promised in one session, or guarantees of full density</li>
          <li>Avoid pressure to book on the same day with a time-limited discount</li>
        </ul>
        <p class="cs-text">
          A good clinic also confirms what is causing your <a href="<?= base_url('hair-loss') ?>">hair loss</a> before recommending surgery.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Recovery Timeline</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <div class="iht-table-wrap" role="region" aria-label="Hair transplant recovery timeline" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Time after surgery</th><th>What to expect</th></tr></thead>
            <tbody>
                <tr><td>First week</td><td>Mild redness and small crusts that settle gradually</td></tr>
                <tr><td>Weeks 2 to 6</td><td>Transplanted hairs commonly shed; the follicles remain in place</td></tr>
                <tr><td>Months 3 to 4</td><td>New growth begins</td></tr>
                <tr><td>Months 6 to 9</td><td>Visible improvement in density</td></tr>
                <tr><td>Months 9 to 12</td><td>Final result; the crown can take up to 12 months</td></tr>
            </tbody>
          </table>
        </div>
        <p class="cs-text">
          Where suitable, your doctor may also recommend <a href="<?= base_url('prp-hair-treatment') ?>">PRP hair treatment</a> to support your existing hair during recovery.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Getting from Mohali to IHT Ludhiana</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Ludhiana is about 100 to 110 km from Mohali. Most patients travel by car, which takes around two hours, and there are also direct trains from Mohali that take a little over an hour and a half. As the clinics open at 10:30 am, leaving Mohali at around 8:00 am gives you a relaxed arrival for a morning start.
        </p>
        <div class="iht-table-wrap" role="region" aria-label="Travel options from Mohali to Ludhiana" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Option</th><th>Approximate time</th><th>Good to know</th></tr></thead>
            <tbody>
                <tr><td>Car or taxi</td><td>Around 2 hours</td><td>Most convenient on procedure day, as you will be driven home afterwards</td></tr>
                <tr><td>Train</td><td>About 1 hour 40 minutes</td><td>Direct trains run from Mohali; arrange a car from Ludhiana station</td></tr>
                <tr><td>Bus</td><td>Around 2 to 2.5 hours</td><td>Frequent services; less comfortable after the procedure</td></tr>
            </tbody>
          </table>
        </div>
        <p class="cs-text">
          On the day of your procedure, plan for someone else to drive you home. Patients from nearby <a href="<?= base_url('hair-transplant-in-zirakpur') ?>">Zirakpur</a> follow a very similar plan.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Your Surgical Team</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Your hair transplant is planned and performed by IHT's experienced hair transplant surgeons, under the clinical leadership of two doctors who have each served as president of leading hair restoration bodies.
        </p>
        <ul class="iht-steps iht-steps--plain">
          <li>
            <h3>Dr Kapil Dua, Chairman and Chief Hair Transplant Surgeon</h3>
            <p>ABHRS Diplomate; Past President of the International Society of Hair Restoration Surgery (ISHRS), 2022 to 2023; Past President of the Asian Association of Hair Restoration Surgeons (AAHRS); Past President of the Association of Hair Restoration Surgeons of India (AHRS India); Fellow of ISHRS (FISHRS). Learn more about <a href="<?= base_url('dr-kapil-dua') ?>">Dr Kapil Dua</a>.</p>
          </li>
          <li>
            <h3>Dr Aman Dua, Chief Dermatologist and Hair Transplant Surgeon</h3>
            <p>MBBS, MD Dermatology; Fellow of ISHRS (FISHRS); Past President of AHRS India, 2023 to 2025. Brings a dermatologist's approach to diagnosing the cause of hair loss and planning medical care alongside surgery.</p>
          </li>
        </ul>
        <p class="cs-text">
          Together, Dr Kapil Dua and Dr Aman Dua developed Bio-FUE™, IHT's trademarked hair transplant technique.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="iht-cta-strip">
  <div class="container iht-cta-wrap">
    <p class="iht-cta-text">Planning your hair transplant from Mohali? Book a video consultation for a personalised graft plan and cost estimate.</p>
    <a href="tel:+919780983427" class="iht-cta-btn">Call +91 97809 83427</a>
  </div>
</section>

<section class="results-section faq-sec faq--light">
  <div class="container">
    <h2 class="results-title">Frequently Asked Questions</h2>
    <div class="results-divider">
      <span class="line"></span><span class="cross">+</span><span class="line"></span>
    </div>

    <div class="faq-list" id="faqList">

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>How much does a hair transplant cost in Mohali?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          For Mohali patients treated at IHT, indicative costs range from about ₹50,000 for 1,000 to 1,500 grafts to ₹4,50,000 for 4,500 to 5,500 grafts, depending on the number of grafts and the technique. Per-graft rates are about ₹40 to ₹120.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Where do Mohali patients have their hair transplant at IHT?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Mohali patients are treated at IHT's two Ludhiana clinics, in Sarabha Nagar and South City, about 100 to 110 km away or around two hours by car. The consultation and most follow-ups can be done by video from Mohali.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>What is the best time of year for a hair transplant if I live in Mohali?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Many patients find October to March the most comfortable months to recover, because it is easier to avoid heat and sweating. A transplant can still be done in summer or the monsoon with extra care.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Can I travel from Mohali to Ludhiana by train?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Yes. Direct trains from Mohali take about 1 hour 40 minutes. On the procedure day, travelling home by car is usually more comfortable.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>How soon can I go back to work in Mohali after a hair transplant?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Many patients with office jobs return within about one to two weeks, depending on how quickly redness and small crusts settle. Your surgeon advises on timing for your type of work.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>How much do 2,000 grafts cost?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          With FUE at ₹40 to ₹70 per graft, 2,000 grafts cost roughly ₹80,000 to ₹1,40,000. Bio-FUE and unshaven FUE are priced differently.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Is EMI available for a hair transplant?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Yes. No-cost EMI options are available through Bajaj Finance and other finance providers.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Can PRP or GFC therapy be combined with a hair transplant?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Yes, where suitable. Your doctor may recommend PRP or <a href="<?= base_url('gfc-hair-treatment') ?>">GFC therapy</a> to support existing hair alongside your transplant plan. This is decided after your scalp assessment.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>When will I see the final result?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          New growth usually begins around three to four months after surgery. The hairline and mid-scalp mature in 9 to 12 months, and the crown can take up to 12 months.
        </div>
      </article>

    </div>
  </div>
</section>

<section class="internal-white">
  <div class="container">
    <div class="cs-wrap">
      <div class="cs-content">
        <p class="cs-text"><strong>Medical references</strong></p>
        <ul class="feature-list">
          <li><a href="https://ishrs.org/patients/consumer-alert/" target="_blank" rel="noopener">International Society of Hair Restoration Surgery. Consumer alert: unlicensed personnel performing hair restoration surgery</a></li>
          <li><a href="https://www.ishrs.org/wp-content/uploads/2019/08/July-15-2019-FUE-Guidelines.pdf" target="_blank" rel="noopener">International Society of Hair Restoration Surgery. FUE Clinical Practice Guidelines, 2019</a></li>
          <li><a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8719975" target="_blank" rel="noopener">True RH. Is Every Patient of Hair Loss a Candidate for Hair Transplant? Indian J Plast Surg. 2021;54(4):435-440</a></li>
          <li><a href="https://www.bernsteinmedical.com/hair-transplant/basics/graft-numbers/" target="_blank" rel="noopener">Bernstein Medical. Graft Numbers by Norwood Class (general guideline)</a></li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section>
    <aside class="faq-author faq-author--ak">
      <img loading="lazy" src="<?= base_url('assets/images/dr-kapil-dua-icon.png') ?>" alt="Dr. Kapil Dua" width="84" height="84">
      <div class="fa-meta">
        <p class="fa-row"><strong>Written by:</strong> IHT Medical Team</p>
        <p class="fa-row"><strong>Reviewed by:</strong> <a href="<?= base_url('dr-kapil-dua') ?>">Dr. Kapil Dua</a>, ABHRS Diplomate, ISHRS Past President</p>
        <p class="fa-row"><strong>Updated on:</strong> December 15, 2026</p>
      </div>
    </aside>
</section>

</div>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "MedicalWebPage",
      "@id": "https://indiahairtransplant.com/hair-transplant-in-mohali#webpage",
      "url": "https://indiahairtransplant.com/hair-transplant-in-mohali",
      "name": "Hair Transplant Cost in Mohali: Per-Graft Price | IHT",
      "description": "Hair transplant cost in Mohali: ₹40 to ₹120 per graft, cost by graft count, no-cost EMI and expert care at IHT Ludhiana.",
      "inLanguage": "en-IN",
      "isPartOf": {
        "@type": "WebSite",
        "url": "https://indiahairtransplant.com/",
        "name": "India Hair Transplant (IHT)"
      },
      "dateModified": "2026-12-15",
      "reviewedBy": {
        "@type": "Person",
        "name": "Dr. Kapil Dua",
        "jobTitle": "Chairman and Chief Hair Transplant Surgeon",
        "url": "https://indiahairtransplant.com/dr-kapil-dua"
      },
      "about": {
        "@type": "MedicalProcedure",
        "name": "Hair transplant",
        "procedureType": "https://schema.org/SurgicalProcedure",
        "bodyLocation": "Scalp"
      }
    },
    {
      "@type": "BreadcrumbList",
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "name": "Home",
          "item": "https://indiahairtransplant.com/"
        },
        {
          "@type": "ListItem",
          "position": 2,
          "name": "Hair Transplant",
          "item": "https://indiahairtransplant.com/hair-transplant"
        },
        {
          "@type": "ListItem",
          "position": 3,
          "name": "Hair Transplant Cost in Mohali",
          "item": "https://indiahairtransplant.com/hair-transplant-in-mohali"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "How much does a hair transplant cost in Mohali?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "For Mohali patients treated at IHT, indicative costs range from about ₹50,000 for 1,000 to 1,500 grafts to ₹4,50,000 for 4,500 to 5,500 grafts, depending on the number of grafts and the technique. Per-graft rates are about ₹40 to ₹120."
          }
        },
        {
          "@type": "Question",
          "name": "Where do Mohali patients have their hair transplant at IHT?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Mohali patients are treated at IHT's two Ludhiana clinics, in Sarabha Nagar and South City, about 100 to 110 km away or around two hours by car. The consultation and most follow-ups can be done by video from Mohali."
          }
        },
        {
          "@type": "Question",
          "name": "What is the best time of year for a hair transplant if I live in Mohali?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Many patients find October to March the most comfortable months to recover, because it is easier to avoid heat and sweating. A transplant can still be done in summer or the monsoon with extra care."
          }
        },
        {
          "@type": "Question",
          "name": "Can I travel from Mohali to Ludhiana by train?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. Direct trains from Mohali take about 1 hour 40 minutes. On the procedure day, travelling home by car is usually more comfortable."
          }
        },
        {
          "@type": "Question",
          "name": "How soon can I go back to work in Mohali after a hair transplant?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Many patients with office jobs return within about one to two weeks, depending on how quickly redness and small crusts settle. Your surgeon advises on timing for your type of work."
          }
        },
        {
          "@type": "Question",
          "name": "How much do 2,000 grafts cost?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "With FUE at ₹40 to ₹70 per graft, 2,000 grafts cost roughly ₹80,000 to ₹1,40,000. Bio-FUE and unshaven FUE are priced differently."
          }
        },
        {
          "@type": "Question",
          "name": "Is EMI available for a hair transplant?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. No-cost EMI options are available through Bajaj Finance and other finance providers."
          }
        },
        {
          "@type": "Question",
          "name": "Can PRP or GFC therapy be combined with a hair transplant?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, where suitable. Your doctor may recommend PRP or GFC therapy to support existing hair alongside your transplant plan. This is decided after your scalp assessment."
          }
        },
        {
          "@type": "Question",
          "name": "When will I see the final result?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "New growth usually begins around three to four months after surgery. The hairline and mid-scalp mature in 9 to 12 months, and the crown can take up to 12 months."
          }
        }
      ]
    }
  ]
}
</script>

<?= $this->endSection() ?>
