<?= $this->extend('layouts/app') ?>

<?= $this->section('styles') ?>
<style>.iht-about .internal-grey .cs-text a,.iht-about .internal-grey .feature-list a,.iht-about .celeb-story .cs-text a,.iht-about .celeb-story .feature-list a{color:#fff!important;text-decoration:underline;text-underline-offset:2px}.iht-steps{list-style:none;margin:14px 0 0;padding:0;display:grid;gap:12px;counter-reset:ihtstep}.iht-steps li{position:relative;margin:0;padding:14px 18px 14px 62px;background:#fff;border-radius:12px;box-shadow:0 1px 3px rgba(15,24,49,.10)}.iht-steps li::before{counter-increment:ihtstep;content:counter(ihtstep);position:absolute;left:18px;top:14px;width:30px;height:30px;border-radius:50%;background:var(--cta,#f39c12);color:#fff;font:700 14px/30px Inter,sans-serif;text-align:center}.iht-steps--plain li{padding-left:18px;border-left:4px solid var(--cta,#f39c12)}.iht-steps--plain li::before{content:none}.iht-steps h3{margin:0 0 4px;font:600 16px/1.35 Inter,sans-serif;color:#0F1831}.iht-steps p{margin:0;font-size:14.5px;line-height:1.65;color:#374151}@media (min-width:981px){.iht-about .cs-wrap:has(.iht-steps){align-items:start}}.iht-about .iht-steps{padding:0!important;margin-left:0!important}.iht-about .iht-steps--plain li{padding:14px 18px!important}.iht-about .iht-steps li{list-style:none!important}.iht-about .iht-steps h3{color:#0F1831!important}.iht-video{position:relative;width:100%;aspect-ratio:16/9;border-radius:12px;overflow:hidden;margin:0;background:#000;box-shadow:0 10px 30px rgba(0,0,0,.18)}.iht-video-sec .cs-wrap{display:grid!important;grid-template-columns:minmax(0,1.15fr) minmax(0,1fr)!important;gap:36px!important;align-items:center!important;max-width:1180px;margin-left:auto;margin-right:auto}.iht-video-sec .iht-video-col{width:100%}.iht-video-sec .cs-content{max-width:none!important;margin:0!important}.iht-video-sec .cs-content ul{display:block!important;columns:1!important;grid-template-columns:1fr!important}@media (max-width:980px){.iht-video-sec .cs-wrap{grid-template-columns:1fr!important;gap:18px!important}}.iht-video iframe{position:absolute;inset:0;width:100%;height:100%;border:0}@media (max-width:700px){.iht-about .iht-cost-table{min-width:0}.iht-about .iht-cost-table thead th,.iht-about .iht-cost-table tbody td{padding:10px 8px;font-size:13px}}.iht-img-ph{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;width:100%;max-height:520px;padding:20px;border:2px dashed #F58220;border-radius:12px;background:#fff7ea;color:#0F1831;text-align:center;font:500 14px/1.4 Inter,sans-serif}.iht-img-ph strong{color:#cc7a06;font-size:15px}.iht-img-ph em{font-style:normal;color:#4b5563;font-size:13px;max-width:320px}.iht-img-wide{margin:0 0 18px}.iht-img-wide .iht-img-ph{max-height:none}.iht-cta-text a{color:#fff!important;text-decoration:underline;text-underline-offset:2px}.celeb-story .iht-img-ph{background:#fff7ea}</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="iht-about">

  <div class="brand-accent" aria-hidden="true"></div>

<section class="page-hero" role="banner" aria-label="Hair Transplant in Delhi banner">
  <div class="container wrap">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= base_url() ?>">Home</a>
      <span class="sep">›</span>
      <a href="<?= base_url('hair-transplant') ?>">Hair Transplant</a>
      <span class="sep">›</span>
      <span aria-current="page">Hair Transplant in Delhi</span>
    </nav>

    <h1 class="page-title">Hair Transplant in Delhi</h1>
    <p class="page-sub">Doctor-led hair restoration at IHT in Greater Kailash-I, open seven days a week.</p>
    <?= $this->include('partials/hero-consult-cta') ?>
  </div>
</section>

<section class="internal-grey">
  <div class="container">
    <div class="cs-wrap">
      <div class="cs-content">
        <p class="cs-text">
          <strong>Quick answer:</strong> IHT's Delhi clinic in Greater Kailash-I offers hair transplants using FUE, Bio-FUE™ and unshaven FUE, along with crown, hairline, beard and female hair restoration. Treatment is planned and performed by experienced surgeons under the clinical leadership of Dr Kapil Dua, Past President of the International Society of Hair Restoration Surgery (ISHRS). The clinic is open seven days a week.
        </p>
      </div>
    </div>
  </div>
</section>

<section class="results-section" id="results" aria-labelledby="resultsHeading">
  <div class="container">
    <h2 id="resultsHeading" class="results-title">Hair Transplant Results for Delhi Patients</h2>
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

    <h2 class="results-title">Hair transplant in Delhi at IHT</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Delhi offers patients one of the widest choices of hair transplant clinics in the country, from small set-ups to large hospital groups. IHT's Delhi clinic is in Greater Kailash-I, a residential area of South Delhi known for its M Block Market, and is open seven days a week.
        </p>
        <p class="cs-text">
          With so much choice, the most useful way to compare clinics is on what shapes your result: who performs your surgery, whether surgery is the right step yet and how your long-term hair loss will be managed. Patients also travel to this clinic from <a href="<?= base_url('hair-transplant-in-gurgaon') ?>">Gurgaon</a>, Noida, Ghaziabad, Meerut and further afield.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Treatments at IHT Delhi</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Each treatment below has its own page with details for Delhi patients.
        </p>
        <div class="iht-table-wrap" role="region" aria-label="Treatment, Who it is for" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Treatment</th><th>Who it is for</th></tr></thead>
            <tbody>
                <tr><td><a href="<?= base_url('hair-transplant-in-delhi/fue') ?>">FUE and Bio-FUE™ hair transplant</a></td><td>Most men and women with stable pattern hair loss</td></tr>
                <tr><td><a href="<?= base_url('hair-transplant-in-delhi/crown') ?>">Crown hair transplant</a></td><td>Thinning at the top back of the head</td></tr>
                <tr><td><a href="<?= base_url('hair-transplant-in-delhi/beard-transplant') ?>">Beard transplant</a></td><td>Patchy or uneven facial hair</td></tr>
                <tr><td><a href="<?= base_url('hair-transplant-in-delhi/female') ?>">Female hair transplant</a></td><td>Women with diagnosed, stable thinning</td></tr>
                <tr><td><a href="<?= base_url('hair-transplant-in-delhi/repair') ?>">Hair transplant repair</a></td><td>Patients unhappy with an earlier transplant</td></tr>
                <tr><td><a href="<?= base_url('hair-transplant-in-delhi/doctors') ?>">Hair transplant surgeons in Delhi</a></td><td>Meet the surgical team</td></tr>
                <tr><td><a href="<?= base_url('hair-transplant-in-delhi/cost') ?>">Hair transplant cost in Delhi</a></td><td>Per-graft rates, cost by graft count and EMI</td></tr>
            </tbody>
          </table>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey iht-video-sec">
  <div class="container">

    <h2 class="results-title">Watch Before You Plan Your Hair Transplant in Delhi</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-img iht-video-col">
        <div class="iht-video"><iframe loading="lazy" src="https://www.youtube-nocookie.com/embed/5K1X0u7g-GM?rel=0" title="5 Red Flags Before Choosing a Hair Transplant Clinic | Surgeon, Cost and Safety" allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe></div>
      </div>

      <div class="cs-content">

        <p class="cs-text">
          Choosing the clinic matters as much as choosing the procedure. In this AK Clinics video, <strong>5 Red Flags Before Choosing a Hair Transplant Clinic</strong>, you will see what to check about the surgeon, the cost and patient safety before you book.
        </p>
        <ul class="feature-list">
          <li>What to check about the surgeon</li>
          <li>What to check about the cost</li>
          <li>What to check about patient safety</li>
        </ul>
        <p class="cs-text">
          Watch it before your consultation, then bring your questions to IHT's team in Delhi.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Is a hair transplant right for you yet?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          A hair transplant works best for people with a clear, stable pattern of hair loss, a healthy scalp, a good donor area, good general health and realistic expectations. Published guidance on surgical candidacy also identifies situations where surgery should be delayed or avoided.
        </p>
        <div class="iht-table-wrap" role="region" aria-label="Usually a good fit, Usually better to wait or reconsider" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Usually a good fit</th><th>Usually better to wait or reconsider</th></tr></thead>
            <tbody>
                <tr><td>Patterned hair loss at the hairline, temples or mid-scalp</td><td>Diffuse thinning across the whole scalp, including the donor area</td></tr>
                <tr><td>Dense, stable hair at the back and sides of the head</td><td>A weak or thinning donor area</td></tr>
                <tr><td>Hair loss that has slowed or is being treated medically</td><td>Rapid, ongoing hair loss that has not yet been assessed</td></tr>
                <tr><td>Age 25 or over, with a predictable pattern</td><td>Under 25, when future hair loss is harder to predict</td></tr>
                <tr><td>Healthy scalp</td><td>Active scalp conditions or scarring alopecia that need diagnosis first</td></tr>
            </tbody>
          </table>
        </div>
        <p class="cs-text">
          If you are not yet a candidate, medical treatment comes first. Understanding the cause of your <a href="<?= base_url('hair-loss') ?>">hair loss</a> is always the first step, and surgery can be planned later when the pattern is clearer.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">What happens on the day of your procedure</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          A hair transplant at IHT's Delhi clinic is a day procedure under local anaesthesia, and you go home the same day.
        </p>
        <div class="iht-table-wrap" role="region" aria-label="Step, What happens" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Step</th><th>What happens</th></tr></thead>
            <tbody>
                <tr><td>Arrival and checks</td><td>Consent, photographs and a final review of your plan</td></tr>
                <tr><td>Hairline design</td><td>Your surgeon marks the hairline and the areas to be treated</td></tr>
                <tr><td>Local anaesthesia</td><td>The donor and recipient areas are numbed</td></tr>
                <tr><td>Graft extraction</td><td>Follicular units are taken from the back and sides of the head</td></tr>
                <tr><td>Implantation</td><td>Grafts are placed into the thinning areas at planned angles and density</td></tr>
                <tr><td>Aftercare briefing</td><td>Washing, sleeping and medication instructions before you leave</td></tr>
            </tbody>
          </table>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Recovery timeline</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <div class="iht-table-wrap" role="region" aria-label="Time after surgery, What to expect" tabindex="0">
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
          Where suitable, your doctor may also recommend <a href="<?= base_url('prp-hair-treatment-in-delhi') ?>">PRP hair treatment</a> to support your existing hair during recovery.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">How much does a hair transplant cost in Delhi?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          At IHT, a hair transplant starts from ₹50,000. Your cost depends on the number of grafts you need and the technique, and is confirmed in writing after a scalp and donor assessment. No-cost EMI is available. Per-graft rates, cost by graft count and worked examples are on <a href="<?= base_url('hair-transplant-in-delhi/cost') ?>">hair transplant cost in Delhi</a>.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Visiting IHT in Delhi</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          IHT's Delhi clinic is at M-20, Greater Kailash-I, near M Block Market, and is open Monday to Sunday, 10:30 am to 6:30 pm. The nearest Delhi Metro station is Greater Kailash on the Magenta Line.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Your surgical team</h2>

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
        <ul class="feature-list">
          <li><strong>Dr Kapil Dua, Chairman and Chief Hair Transplant Surgeon:</strong> ABHRS Diplomate; Past President of the International Society of Hair Restoration Surgery (ISHRS), 2022 to 2023; Past President of the Asian Association of Hair Restoration Surgeons (AAHRS); Past President of AHRS India; Fellow of ISHRS (FISHRS). Learn more about <a href="<?= base_url('dr-kapil-dua') ?>">Dr Kapil Dua</a>.</li>
          <li><strong>Dr Aman Dua, Chief Dermatologist and Hair Transplant Surgeon:</strong> MBBS, MD Dermatology; Fellow of ISHRS (FISHRS); Past President of AHRS India, 2023 to 2025.</li>
        </ul>
        <p class="cs-text">
          Together, Dr Kapil Dua and Dr Aman Dua developed Bio-FUE™, IHT's trademarked hair transplant technique.
        </p>
        <p class="cs-text">
          Planning your hair transplant in Delhi? Book a consultation at the clinic or by video for a personalised graft plan. Call +91 97809 83427.
        </p>

      </div>
    </div>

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
          <span>Where is IHT's clinic in Delhi?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          IHT's Delhi clinic is at M-20, Greater Kailash-I, near M Block Market, New Delhi. It is open Monday to Sunday, 10:30 am to 6:30 pm.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Is the clinic open on weekends?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Yes. The clinic is open Monday to Sunday, 10:30 am to 6:30 pm.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Which hair transplant techniques are available in Delhi?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          FUE, Bio-FUE™ and unshaven FUE. The surgeon recommends the technique after examining your scalp and donor area.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Can I start with a video consultation?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Yes. You can begin with a video consultation, share scalp photographs and receive an initial graft estimate before visiting.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Who should perform my hair transplant?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          The ISHRS states that diagnosis, surgical planning, donor harvesting and recipient incisions should be performed by a licensed physician. Ask every clinic who will perform each step.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Can PRP or GFC therapy be combined with a hair transplant?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Yes, where suitable. Your doctor may recommend PRP or <a href="<?= base_url('gfc-hair-treatment-in-delhi') ?>">GFC therapy</a> to support existing hair alongside your transplant plan. This is decided after your scalp assessment.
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

    <h2 class="results-title">Medical references</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <ul class="feature-list">
          <li>International Society of Hair Restoration Surgery. FUE Clinical Practice Guidelines, 2019</li>
          <li>True RH. Is Every Patient of Hair Loss a Candidate for Hair Transplant? Indian J Plast Surg. 2021;54(4):435-440</li>
        </ul>

      </div>
    </div>

  </div>
</section>

<section>
    <aside class="faq-author faq-author--ak">
      <img loading="lazy" src="<?= base_url('assets/images/dr-kapil-dua-icon.png') ?>" alt="Dr. Kapil Dua" width="84" height="84">
      <div class="fa-meta">
        <p class="fa-row"><strong>Reviewed by:</strong> <a href="<?= base_url('dr-kapil-dua') ?>">Dr. Kapil Dua</a>, ABHRS Diplomate, ISHRS Past President</p>
        <p class="fa-row"><strong>Updated on:</strong> December 30, 2026</p>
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
      "@id": "https://indiahairtransplant.com/hair-transplant-in-delhi#webpage",
      "url": "https://indiahairtransplant.com/hair-transplant-in-delhi",
      "name": "Hair Transplant in Delhi | IHT Greater Kailash-I",
      "description": "Hair transplant in Delhi at IHT Greater Kailash-I: FUE and Bio-FUE, crown, beard and female treatment, led by Dr Kapil Dua. Open seven days a week.",
      "inLanguage": "en-IN",
      "isPartOf": {
        "@type": "WebSite",
        "url": "https://indiahairtransplant.com/",
        "name": "India Hair Transplant (IHT)"
      },
      "dateModified": "2026-12-30",
      "reviewedBy": {
        "@type": "Person",
        "name": "Dr. Kapil Dua",
        "jobTitle": "Chairman and Chief Hair Transplant Surgeon",
        "url": "https://indiahairtransplant.com/dr-kapil-dua"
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
          "name": "Hair Transplant in Delhi",
          "item": "https://indiahairtransplant.com/hair-transplant-in-delhi"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "Where is IHT's clinic in Delhi?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "IHT's Delhi clinic is at M-20, Greater Kailash-I, near M Block Market, New Delhi. It is open Monday to Sunday, 10:30 am to 6:30 pm."
          }
        },
        {
          "@type": "Question",
          "name": "Is the clinic open on weekends?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. The clinic is open Monday to Sunday, 10:30 am to 6:30 pm."
          }
        },
        {
          "@type": "Question",
          "name": "Which hair transplant techniques are available in Delhi?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "FUE, Bio-FUE™ and unshaven FUE. The surgeon recommends the technique after examining your scalp and donor area."
          }
        },
        {
          "@type": "Question",
          "name": "Can I start with a video consultation?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. You can begin with a video consultation, share scalp photographs and receive an initial graft estimate before visiting."
          }
        },
        {
          "@type": "Question",
          "name": "Who should perform my hair transplant?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "The ISHRS states that diagnosis, surgical planning, donor harvesting and recipient incisions should be performed by a licensed physician. Ask every clinic who will perform each step."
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
