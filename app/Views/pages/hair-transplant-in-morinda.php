<?= $this->extend('layouts/app') ?>

<?= $this->section('styles') ?>
<style>.iht-about .internal-grey .cs-text a,.iht-about .internal-grey .feature-list a,.iht-about .celeb-story .cs-text a,.iht-about .celeb-story .feature-list a{color:#fff!important;text-decoration:underline;text-underline-offset:2px}.iht-steps{list-style:none;margin:14px 0 0;padding:0;display:grid;gap:12px;counter-reset:ihtstep}.iht-steps li{position:relative;margin:0;padding:14px 18px 14px 62px;background:#fff;border-radius:12px;box-shadow:0 1px 3px rgba(15,24,49,.10)}.iht-steps li::before{counter-increment:ihtstep;content:counter(ihtstep);position:absolute;left:18px;top:14px;width:30px;height:30px;border-radius:50%;background:var(--cta,#f39c12);color:#fff;font:700 14px/30px Inter,sans-serif;text-align:center}.iht-steps--plain li{padding-left:18px;border-left:4px solid var(--cta,#f39c12)}.iht-steps--plain li::before{content:none}.iht-steps h3{margin:0 0 4px;font:600 16px/1.35 Inter,sans-serif;color:#0F1831}.iht-steps p{margin:0;font-size:14.5px;line-height:1.65;color:#374151}@media (min-width:981px){.iht-about .cs-wrap:has(.iht-steps){align-items:start}}.iht-about .iht-steps{padding:0!important;margin-left:0!important}.iht-about .iht-steps--plain li{padding:14px 18px!important}.iht-about .iht-steps li{list-style:none!important}.iht-about .iht-steps h3{color:#0F1831!important}.iht-video{position:relative;width:100%;aspect-ratio:16/9;border-radius:12px;overflow:hidden;margin:0;background:#000;box-shadow:0 10px 30px rgba(0,0,0,.18)}.iht-video-sec .cs-wrap{display:grid!important;grid-template-columns:minmax(0,1.15fr) minmax(0,1fr)!important;gap:36px!important;align-items:center!important;max-width:1180px;margin-left:auto;margin-right:auto}.iht-video-sec .iht-video-col{width:100%}.iht-video-sec .cs-content{max-width:none!important;margin:0!important}.iht-video-sec .cs-content ul{display:block!important;columns:1!important;grid-template-columns:1fr!important}@media (max-width:980px){.iht-video-sec .cs-wrap{grid-template-columns:1fr!important;gap:18px!important}}.iht-video iframe{position:absolute;inset:0;width:100%;height:100%;border:0}@media (max-width:700px){.iht-about .iht-cost-table{min-width:0}.iht-about .iht-cost-table thead th,.iht-about .iht-cost-table tbody td{padding:10px 8px;font-size:13px}}</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="iht-about">

  <div class="brand-accent" aria-hidden="true"></div>

<section class="page-hero" role="banner" aria-label="Hair Transplant Cost in Morinda banner">
  <div class="container wrap">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= base_url() ?>">Home</a>
      <span class="sep">›</span>
      <a href="<?= base_url('hair-transplant') ?>">Hair Transplant</a>
      <span class="sep">›</span>
      <span aria-current="page">Hair Transplant Cost in Morinda</span>
    </nav>

    <h1 class="page-title">Hair Transplant Cost in Morinda</h1>
    <p class="page-sub">Transparent graft-based pricing, no-cost EMI and expert surgical care for patients from Morinda, Kurali and nearby towns in Rupnagar district.</p>
    <?= $this->include('partials/hero-consult-cta') ?>
  </div>
</section>

<section class="internal-grey">
  <div class="container">
    <div class="cs-wrap">
      <div class="cs-content">
        <p class="cs-text">
          <strong>Quick answer:</strong> For patients from Morinda, a hair transplant at IHT typically costs between ₹50,000 and ₹4,50,000. The cost depends mainly on the number of grafts (usually 1,000 to 5,500) and the technique, with indicative rates of about ₹40 to ₹120 per graft. Morinda patients plan their hair transplant at IHT's Ludhiana clinics, about an hour and a half away, where treatment is led by Dr Kapil Dua, Past President of the International Society of Hair Restoration Surgery (ISHRS). No-cost EMI options are available.
        </p>
      </div>
    </div>
  </div>
</section>

<section class="results-section" id="results" aria-labelledby="resultsHeading">
  <div class="container">
    <h2 id="resultsHeading" class="results-title">Hair Transplant Results for Morinda Patients</h2>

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

    <h2 class="results-title">Hair Transplant for Patients in Morinda and Rupnagar District</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Morinda is a municipal town in Rupnagar district, long nicknamed the City of Gardens, and known across the region for Gurdwara Shri Kotwali Sahib and its cooperative sugar mill. It sits on the road that links Chandigarh and Ludhiana, with two railway stations, Morinda Junction and New Morinda Junction, connecting it to both cities.
        </p>
        <p class="cs-text">
          That position on the corridor shapes how most Morinda patients research a hair transplant. Quotes usually arrive from clinics in <a href="<?= base_url('hair-transplant-in-chandigarh') ?>">Chandigarh</a>, Mohali and Ludhiana, often in different formats: one quotes per graft, another quotes a package, a third quotes per session. The sections below explain how to compare them properly, what your own case is likely to cost and whether surgery is the right step for you yet.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey iht-video-sec">
  <div class="container">

    <h2 class="results-title">Watch Before You Plan Your Hair Transplant from Morinda</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-img iht-video-col">
        <div class="iht-video"><iframe loading="lazy" src="https://www.youtube-nocookie.com/embed/Dhm6LF1fYLQ?rel=0&amp;start=2057" title="Hair transplant video for patients from Morinda" allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe></div>
      </div>

      <div class="cs-content">

        <p class="cs-text">
          If you are still weighing up a hair transplant, take a few minutes to watch this conversation before you book. The video starts at the part most relevant to planning your treatment.
        </p>
        <p class="cs-text">
          Hearing a hair transplant discussed in detail often answers questions you did not know to ask, and makes your consultation more useful.
        </p>
        <p class="cs-text">
          Watch it before your consultation, then bring your questions to IHT's team from Morinda.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">How Much Will Your Hair Transplant Cost? Worked Examples</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          The fairest way to estimate your cost is to start from your stage of hair loss, convert it into a graft range and then apply the per-graft rate for the technique. The examples below use IHT's published rates and commonly used graft ranges. Your own figure is shared after your surgeon examines your scalp and donor area and understands your requirements.
        </p>
        <div class="iht-table-wrap" role="region" aria-label="Worked hair transplant cost examples for Morinda patients" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Typical situation</th><th>Likely grafts</th><th>FUE (₹40 to ₹70)</th><th>Bio-FUE™ (₹40 to ₹90)</th><th>Sessions</th></tr></thead>
            <tbody>
                <tr><td>Receding hairline and temples (Norwood 3)</td><td>About 2,000</td><td>₹80,000 to ₹1,40,000</td><td>₹80,000 to ₹1,80,000</td><td>1</td></tr>
                <tr><td>Front and mid-scalp thinning (Norwood 4)</td><td>About 2,800</td><td>₹1,12,000 to ₹1,96,000</td><td>₹1,12,000 to ₹2,52,000</td><td>1</td></tr>
                <tr><td>Front, mid-scalp and crown (Norwood 5)</td><td>About 3,500</td><td>₹1,40,000 to ₹2,45,000</td><td>₹1,40,000 to ₹3,15,000</td><td>Usually 2</td></tr>
            </tbody>
          </table>
        </div>
        <div class="iht-table-wrap" role="region" aria-label="Indicative cost by number of grafts" tabindex="0">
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
          Two practical points change the real figure. First, crown work is often planned later, because the front of the scalp has the greatest effect on how you look and donor grafts are limited. Second, travel from Morinda adds very little: Ludhiana is about 65 to 70 km away, so most patients need only one or two short trips in total. The <a href="<?= base_url('hair-transplant-cost') ?>">hair transplant cost guide</a> explains the pricing model in more detail.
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

    <h2 class="results-title">Which Technique Is Right for You? FUE, Bio-FUE™ and Unshaven FUE Compared</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          All three techniques harvest individual follicular units from the back and sides of the head, so none leaves a linear scar. They differ in how the grafts are supported, whether the head is shaved and the per-graft rate. Your surgeon recommends one after assessing your hair loss pattern, donor area and lifestyle.
        </p>
        <div class="iht-table-wrap" role="region" aria-label="Hair transplant techniques at IHT compared" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Technique</th><th>How it works</th><th>Rate per graft</th><th>Often chosen by</th></tr></thead>
            <tbody>
                <tr><td>FUE</td><td>Follicles are extracted one at a time with a fine punch and implanted into the thinning area</td><td>₹40 to ₹70</td><td>Most patients with patterned hair loss</td></tr>
                <tr><td>Bio-FUE™</td><td>IHT's trademarked FUE approach, which adds growth factor support with a focus on graft quality and healing</td><td>₹40 to ₹90</td><td>Patients who want additional support for healing and growth</td></tr>
                <tr><td>Unshaven FUE</td><td>Grafts are extracted and implanted without shaving the head</td><td>₹80 to ₹120</td><td>Working professionals who want a discreet recovery</td></tr>
            </tbody>
          </table>
        </div>
        <p class="cs-text">
          Read more about <a href="<?= base_url('fue-hair-transplant') ?>">FUE hair transplant</a> and how it is planned.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Why Do Hair Transplant Quotes Differ So Much Between Clinics?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Two quotes for the same number of grafts can describe very different procedures. A graft is a follicular unit, a natural bundle of one to four hairs, so the number of hairs moved, and the result you see, depends on how well those grafts are harvested, handled and placed, not just on how many are promised.
        </p>
        <div class="iht-table-wrap" role="region" aria-label="Questions that separate one quote from another" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Ask the clinic</th><th>Why it matters</th></tr></thead>
            <tbody>
                <tr><td>Who examines me, designs my hairline and extracts the grafts?</td><td>The International Society of Hair Restoration Surgery (ISHRS) states that diagnosis, surgical planning, donor harvesting and recipient incisions should be performed by a licensed physician</td></tr>
                <tr><td>Is my quote per graft, and what happens if fewer grafts are placed?</td><td>A per-graft quote lets you compare clinics fairly and pay only for what is transplanted</td></tr>
                <tr><td>How many grafts can my donor area give over my lifetime?</td><td>Donor hair is finite; over-harvesting in one session can leave visible thinning at the back of the head</td></tr>
                <tr><td>How is my long-term hair loss being managed?</td><td>Pattern hair loss continues around transplanted hair, so a plan for native hair protects your result</td></tr>
                <tr><td>Can I see results with graft counts and timelines?</td><td>Photographs without graft numbers or follow-up periods are difficult to judge</td></tr>
            </tbody>
          </table>
        </div>
        <p class="cs-text">
          Be cautious of any clinic that promises scarless surgery, guarantees a fixed density or gives a final price over the phone. The ISHRS has issued repeated consumer alerts about clinics where unlicensed technicians perform the surgery while a doctor's credentials are used in advertising.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Is a Hair Transplant Right for You Yet?</h2>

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
        <div class="iht-table-wrap" role="region" aria-label="When surgery is usually a good fit and when to wait" tabindex="0">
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

    <h2 class="results-title">Getting from Morinda to IHT Ludhiana</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Ludhiana is about 65 to 70 km from Morinda, usually one to one and a half hours by road. Several trains a day also run from New Morinda Junction to Ludhiana. With both IHT clinics opening at 10:30 am, a morning departure from Morinda leaves plenty of time for a relaxed start.
        </p>
        <div class="iht-table-wrap" role="region" aria-label="Travel options from Morinda to Ludhiana" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Option</th><th>Approximate time</th><th>Good to know</th></tr></thead>
            <tbody>
                <tr><td>Car or taxi</td><td>1 to 1.5 hours</td><td>Most comfortable on procedure day; arrange for someone else to drive you home</td></tr>
                <tr><td>Train</td><td>About 1.5 hours</td><td>From New Morinda Junction; arrange a car from Ludhiana station</td></tr>
                <tr><td>Bus</td><td>Around 1.5 to 2 hours</td><td>Frequent on the Chandigarh to Ludhiana road</td></tr>
            </tbody>
          </table>
        </div>
        <p class="cs-text">
          Patients from Kurali, Kharar and <a href="<?= base_url('hair-transplant-in-mohali') ?>">Mohali</a> often travel along the same corridor.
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
    <p class="iht-cta-text">Planning your hair transplant from Morinda? Book a video consultation for a personalised graft plan and cost estimate.</p>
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
          <span>How much does a hair transplant cost in Morinda?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          For Morinda patients treated at IHT, indicative costs range from about ₹50,000 for 1,000 to 1,500 grafts to ₹4,50,000 for 4,500 to 5,500 grafts, depending on the number of grafts and the technique. Per-graft rates are about ₹40 to ₹120.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Where do Morinda patients have their hair transplant at IHT?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Morinda patients are treated at IHT's two Ludhiana clinics, in Sarabha Nagar and South City, about 65 to 70 km away or one to one and a half hours by road.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Is 2,000 grafts enough for a receding hairline?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          For many people with a receding hairline and temples (around Norwood 3), 1,400 to 2,400 grafts is a commonly used range. Your surgeon confirms the number after checking your donor area and the size of the area to be covered.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>How many hairs are there in 2,000 grafts?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Each graft is a follicular unit of one to four hairs, so 2,000 grafts usually carry several thousand hairs. This is why careful harvesting and handling matter as much as the graft count.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Am I too young for a hair transplant?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Surgeons are generally cautious under the age of 25, because the final extent of hair loss is harder to predict. Medical treatment and a clear diagnosis usually come first.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Who should perform my hair transplant?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          The ISHRS states that diagnosis, surgical planning, donor harvesting and recipient incisions should be performed by a licensed physician. Ask every clinic who will perform each step of your procedure.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Why do some clinics quote much less per graft?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          A lower rate can reflect differences in who performs the surgery, how carefully grafts are harvested and handled, and what the quote leaves out, such as medication or follow-up. Compare written, itemised quotes for the same graft count.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Is a hair transplant covered by health insurance?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          A hair transplant for pattern hair loss is generally treated as a cosmetic procedure, so most health insurance policies do not cover it. No-cost EMI options are available instead.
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
      "@id": "https://indiahairtransplant.com/hair-transplant-in-morinda#webpage",
      "url": "https://indiahairtransplant.com/hair-transplant-in-morinda",
      "name": "Hair Transplant Cost in Morinda: Per-Graft Price | IHT",
      "description": "Hair transplant cost in Morinda: ₹40 to ₹120 per graft, worked examples by hair loss stage, no-cost EMI and expert care at IHT Ludhiana.",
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
          "name": "Hair Transplant Cost in Morinda",
          "item": "https://indiahairtransplant.com/hair-transplant-in-morinda"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "How much does a hair transplant cost in Morinda?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "For Morinda patients treated at IHT, indicative costs range from about ₹50,000 for 1,000 to 1,500 grafts to ₹4,50,000 for 4,500 to 5,500 grafts, depending on the number of grafts and the technique. Per-graft rates are about ₹40 to ₹120."
          }
        },
        {
          "@type": "Question",
          "name": "Where do Morinda patients have their hair transplant at IHT?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Morinda patients are treated at IHT's two Ludhiana clinics, in Sarabha Nagar and South City, about 65 to 70 km away or one to one and a half hours by road."
          }
        },
        {
          "@type": "Question",
          "name": "Is 2,000 grafts enough for a receding hairline?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "For many people with a receding hairline and temples (around Norwood 3), 1,400 to 2,400 grafts is a commonly used range. Your surgeon confirms the number after checking your donor area and the size of the area to be covered."
          }
        },
        {
          "@type": "Question",
          "name": "How many hairs are there in 2,000 grafts?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Each graft is a follicular unit of one to four hairs, so 2,000 grafts usually carry several thousand hairs. This is why careful harvesting and handling matter as much as the graft count."
          }
        },
        {
          "@type": "Question",
          "name": "Am I too young for a hair transplant?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Surgeons are generally cautious under the age of 25, because the final extent of hair loss is harder to predict. Medical treatment and a clear diagnosis usually come first."
          }
        },
        {
          "@type": "Question",
          "name": "Who should perform my hair transplant?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "The ISHRS states that diagnosis, surgical planning, donor harvesting and recipient incisions should be performed by a licensed physician. Ask every clinic who will perform each step of your procedure."
          }
        },
        {
          "@type": "Question",
          "name": "Why do some clinics quote much less per graft?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "A lower rate can reflect differences in who performs the surgery, how carefully grafts are harvested and handled, and what the quote leaves out, such as medication or follow-up. Compare written, itemised quotes for the same graft count."
          }
        },
        {
          "@type": "Question",
          "name": "Is a hair transplant covered by health insurance?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "A hair transplant for pattern hair loss is generally treated as a cosmetic procedure, so most health insurance policies do not cover it. No-cost EMI options are available instead."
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
