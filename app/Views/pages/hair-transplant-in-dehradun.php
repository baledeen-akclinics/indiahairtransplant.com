<?= $this->extend('layouts/app') ?>

<?= $this->section('styles') ?>
<style>.iht-about .internal-grey .cs-text a,.iht-about .internal-grey .feature-list a,.iht-about .celeb-story .cs-text a,.iht-about .celeb-story .feature-list a{color:#fff!important;text-decoration:underline;text-underline-offset:2px}.iht-steps{list-style:none;margin:14px 0 0;padding:0;display:grid;gap:12px;counter-reset:ihtstep}.iht-steps li{position:relative;margin:0;padding:14px 18px 14px 62px;background:#fff;border-radius:12px;box-shadow:0 1px 3px rgba(15,24,49,.10)}.iht-steps li::before{counter-increment:ihtstep;content:counter(ihtstep);position:absolute;left:18px;top:14px;width:30px;height:30px;border-radius:50%;background:var(--cta,#f39c12);color:#fff;font:700 14px/30px Inter,sans-serif;text-align:center}.iht-steps--plain li{padding-left:18px;border-left:4px solid var(--cta,#f39c12)}.iht-steps--plain li::before{content:none}.iht-steps h3{margin:0 0 4px;font:600 16px/1.35 Inter,sans-serif;color:#0F1831}.iht-steps p{margin:0;font-size:14.5px;line-height:1.65;color:#374151}@media (min-width:981px){.iht-about .cs-wrap:has(.iht-steps){align-items:start}}.iht-about .iht-steps{padding:0!important;margin-left:0!important}.iht-about .iht-steps--plain li{padding:14px 18px!important}.iht-about .iht-steps li{list-style:none!important}.iht-about .iht-steps h3{color:#0F1831!important}.iht-video{position:relative;width:100%;aspect-ratio:16/9;border-radius:12px;overflow:hidden;margin:0;background:#000;box-shadow:0 10px 30px rgba(0,0,0,.18)}.iht-video-sec .cs-wrap{display:grid!important;grid-template-columns:minmax(0,1.15fr) minmax(0,1fr)!important;gap:36px!important;align-items:center!important;max-width:1180px;margin-left:auto;margin-right:auto}.iht-video-sec .iht-video-col{width:100%}.iht-video-sec .cs-content{max-width:none!important;margin:0!important}.iht-video-sec .cs-content ul{display:block!important;columns:1!important;grid-template-columns:1fr!important}@media (max-width:980px){.iht-video-sec .cs-wrap{grid-template-columns:1fr!important;gap:18px!important}}.iht-video iframe{position:absolute;inset:0;width:100%;height:100%;border:0}@media (max-width:700px){.iht-about .iht-cost-table{min-width:0}.iht-about .iht-cost-table thead th,.iht-about .iht-cost-table tbody td{padding:10px 8px;font-size:13px}}.iht-img-ph{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;width:100%;max-height:520px;padding:20px;border:2px dashed #F58220;border-radius:12px;background:#fff7ea;color:#0F1831;text-align:center;font:500 14px/1.4 Inter,sans-serif}.iht-img-ph strong{color:#cc7a06;font-size:15px}.iht-img-ph em{font-style:normal;color:#4b5563;font-size:13px;max-width:320px}.iht-img-wide{margin:0 0 18px}.iht-img-wide .iht-img-ph{max-height:none}.iht-cta-text a{color:#fff!important;text-decoration:underline;text-underline-offset:2px}.celeb-story .iht-img-ph{background:#fff7ea}</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="iht-about">

  <div class="brand-accent" aria-hidden="true"></div>

<section class="page-hero" role="banner" aria-label="Hair Transplant Cost in Dehradun banner">
  <div class="container wrap">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= base_url() ?>">Home</a>
      <span class="sep">›</span>
      <a href="<?= base_url('hair-transplant') ?>">Hair Transplant</a>
      <span class="sep">›</span>
      <span aria-current="page">Hair Transplant Cost in Dehradun</span>
    </nav>

    <h1 class="page-title">Hair Transplant Cost in Dehradun</h1>
    <p class="page-sub">Hair transplant for Dehradun patients at IHT Delhi: graft-based cost from ₹50,000, no-cost EMI, video consultation and travel planning from Dehradun.</p>
    <?= $this->include('partials/hero-consult-cta') ?>
  </div>
</section>

<section class="internal-grey">
  <div class="container">
    <div class="cs-wrap">
      <div class="cs-content">
        <p class="cs-text">
          <strong>Quick answer:</strong> Patients from Dehradun, Mussoorie and the Doon valley have their hair transplant at IHT's Delhi clinic in Greater Kailash-I. You consult a doctor by video from Dehradun, make one trip for the procedure and recover at home, with follow-ups by video. Treatment typically costs ₹50,000 to ₹4,50,000, depending on the number of grafts and the technique, and no-cost EMI is available.
        </p>
      </div>
    </div>
  </div>
</section>

<section class="results-section" id="results" aria-labelledby="resultsHeading">
  <div class="container">
    <h2 id="resultsHeading" class="results-title">Hair Transplant Results for Dehradun Patients</h2>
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

    <h2 class="results-title">Hair transplant for patients from Dehradun</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Dehradun, the capital of Uttarakhand, is known for its schools, defence institutions and its place at the foot of the hills on the road to Mussoorie.
        </p>
        <p class="cs-text">
          Dehradun is well connected to Delhi by train, road and air, so most patients plan one longer day or a single overnight stay for the procedure. Your procedure is planned and performed by IHT's hair transplant surgeons under the clinical leadership of Dr Kapil Dua, Past President of the International Society of Hair Restoration Surgery (ISHRS).
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Which treatments do Dehradun patients plan at IHT?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Most patients come for a scalp hair transplant using <a href="<?= base_url('fue-hair-transplant') ?>">FUE</a> or Bio-FUE™, IHT's trademarked technique developed by Dr Kapil Dua and Dr Aman Dua. The same visit can also cover:
        </p>
        <ul class="feature-list">
          <li><strong>Crown and hairline restoration</strong>, planned around your stage of hair loss and the strength of your donor area</li>
          <li><a href="<?= base_url('beard-transplant') ?>">Beard transplant</a> for patchy or uneven facial hair</li>
          <li><a href="<?= base_url('female-hair-transplant') ?>">Hair transplant for women</a>, once the cause of thinning has been diagnosed</li>
          <li><strong>Non-surgical treatment</strong> such as PRP or GFC to support existing hair, where the doctor advises it</li>
        </ul>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Do you need a hair transplant yet?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Not everyone who asks about a transplant needs one now. Early or still-active hair loss often responds to medicines or PRP first, and surgery is planned once the pattern is clearer. That is why every Dehradun enquiry starts with a doctor looking at your hair loss, not with a graft count.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Consult from Dehradun, one trip to Delhi, recover at home</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <ul class="feature-list">
          <li><strong>Step 1, consult from Dehradun:</strong> share photos and your medical history on a video consultation. The doctor tells you whether you need a transplant, medicines or both, and gives a graft estimate and written quote.</li>
          <li><strong>Step 2, the procedure in Delhi:</strong> a hair transplant is a day procedure, done under local anaesthesia at IHT Delhi.</li>
          <li><strong>Step 3, recover at home:</strong> aftercare instructions are explained before you leave, and check-ups during recovery are done by video, so you do not need to travel again unless the doctor advises it.</li>
        </ul>
        <p class="cs-text">
          Patients from Dehradun usually start with a video consultation, then travel to Delhi for the procedure. Some return home the same evening; many prefer one night in Delhi so they can rest before the journey. Most need only one or two visits in total.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Getting from Dehradun to IHT Delhi</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Delhi is roughly 250 km from Dehradun. Express trains reach Delhi in about four and a half to six hours, the road journey usually takes five to six hours, and flights from Jolly Grant Airport take about an hour. The clinic is at M-20, Greater Kailash-I, near M Block Market, New Delhi. It is open Monday to Sunday, 10:30 am to 6:30 pm.
        </p>
        <div class="iht-table-wrap" role="region" aria-label="Option, Approximate time, Good to know" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Option</th><th>Approximate time</th><th>Good to know</th></tr></thead>
            <tbody>
                <tr><td>Flight from Jolly Grant</td><td>About 1 hour</td><td>Plus time to and from the airports</td></tr>
                <tr><td>Express train</td><td>About 4.5 to 6 hours</td><td>Arrange a car from the station to Greater Kailash-I</td></tr>
                <tr><td>Car or taxi</td><td>About 5 to 6 hours</td><td>Consider resting overnight in Delhi after the procedure</td></tr>
            </tbody>
          </table>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Where to stay</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          There are hotels and serviced apartments across south Delhi, many within a short drive of Greater Kailash-I. If you prefer not to travel home on the same day, one night nearby is usually enough.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Aftercare once you are back in Dehradun</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Dehradun winters can be cold. In the first weeks after surgery, keep the scalp protected outdoors with the loose cap your doctor advises, rather than a tight woollen cap.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Hair transplant cost for Dehradun patients</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Your cost depends on the number of grafts you need and the technique your surgeon recommends.
        </p>
        <div class="iht-table-wrap" role="region" aria-label="Technique, Per graft, Good to know" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Technique</th><th>Per graft</th><th>Good to know</th></tr></thead>
            <tbody>
                <tr><td>FUE</td><td>₹40 to ₹70</td><td>Follicles taken individually from the donor area, leaving no linear scar</td></tr>
                <tr><td>Bio-FUE™</td><td>₹40 to ₹90</td><td>IHT's trademarked approach, adding growth factor support to FUE</td></tr>
                <tr><td>Unshaven FUE</td><td>₹80 to ₹120</td><td>Extracted and implanted without shaving the head, for a discreet recovery</td></tr>
            </tbody>
          </table>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Hair transplant cost by number of grafts</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <div class="iht-table-wrap" role="region" aria-label="Number of grafts, Cost on lower side, Cost on higher side, Usual sittings" tabindex="0">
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
          Example: a 2,000-graft FUE procedure comes to roughly ₹80,000 to ₹1,40,000. The <a href="<?= base_url('hair-transplant-cost') ?>">hair transplant cost guide</a> explains how pricing works in more detail.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">How many grafts will you need?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Graft numbers depend on your stage of hair loss, the area to be covered, your hair characteristics and the strength of your donor area. Larger totals are often planned across two sessions.
        </p>
        <div class="iht-table-wrap" role="region" aria-label="Norwood stage, Typical area treated, Estimated total grafts" tabindex="0">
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

    <h2 class="results-title">What the cost includes and no-cost EMI</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          The quoted cost covers your surgery, including the surgeon's fees, operation theatre charges and the medication involved. You receive a written plan with your graft count, technique and follow-up schedule. No-cost EMI options are available through Bajaj Finance and other finance providers; see <a href="<?= base_url('hair-transplant-emi') ?>">hair transplant on EMI</a>.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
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
          Where suitable, your doctor may also recommend <a href="<?= base_url('prp-hair-treatment') ?>">PRP hair treatment</a> to support your existing hair during recovery.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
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

      </div>
    </div>

  </div>
</section>

<section class="iht-cta-strip">
  <div class="container iht-cta-wrap">
    <p class="iht-cta-text">Planning your hair transplant from Dehradun? <a href="<?= base_url('contact-us') ?>">Book a video consultation</a>.</p>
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
          <span>How much does a hair transplant cost for patients from Dehradun?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Treatment at IHT typically costs ₹50,000 to ₹4,50,000. The cost depends on the number of grafts and the technique, not on the city you travel from, and is confirmed in writing after the surgeon examines your scalp.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Where will my hair transplant take place?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          IHT treats Dehradun patients from its clinics in Delhi, Ludhiana and Bangalore. Most choose the Delhi clinic in Greater Kailash-I, the easiest to reach from Dehradun.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Can I wear a woollen cap after surgery in Dehradun's winter?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Avoid tight caps in the first days. Your doctor will tell you when and what kind of head covering is safe.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Do I need to come back for follow-ups?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Usually not. Check-ups during recovery can be done by video, so you do not need to travel again unless the doctor advises it.
        </div>
      </article>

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
      "@id": "https://indiahairtransplant.com/hair-transplant-in-dehradun#webpage",
      "url": "https://indiahairtransplant.com/hair-transplant-in-dehradun",
      "name": "Hair Transplant Cost in Dehradun | IHT",
      "description": "Hair transplant for Dehradun patients at IHT Delhi: graft-based cost from ₹50,000, no-cost EMI, video consultation and travel planning from Dehradun.",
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
          "name": "Hair Transplant Cost in Dehradun",
          "item": "https://indiahairtransplant.com/hair-transplant-in-dehradun"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "How much does a hair transplant cost for patients from Dehradun?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Treatment at IHT typically costs ₹50,000 to ₹4,50,000. The cost depends on the number of grafts and the technique, not on the city you travel from, and is confirmed in writing after the surgeon examines your scalp."
          }
        },
        {
          "@type": "Question",
          "name": "Where will my hair transplant take place?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "IHT treats Dehradun patients from its clinics in Delhi, Ludhiana and Bangalore. Most choose the Delhi clinic in Greater Kailash-I, the easiest to reach from Dehradun."
          }
        },
        {
          "@type": "Question",
          "name": "Can I wear a woollen cap after surgery in Dehradun's winter?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Avoid tight caps in the first days. Your doctor will tell you when and what kind of head covering is safe."
          }
        },
        {
          "@type": "Question",
          "name": "Do I need to come back for follow-ups?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Usually not. Check-ups during recovery can be done by video, so you do not need to travel again unless the doctor advises it."
          }
        }
      ]
    }
  ]
}
</script>

<?= $this->endSection() ?>
