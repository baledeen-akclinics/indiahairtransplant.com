<?= $this->extend('layouts/app') ?>

<?= $this->section('styles') ?>
<style>.iht-about .internal-grey .cs-text a,.iht-about .internal-grey .feature-list a,.iht-about .celeb-story .cs-text a,.iht-about .celeb-story .feature-list a{color:#fff!important;text-decoration:underline;text-underline-offset:2px}.iht-steps{list-style:none;margin:14px 0 0;padding:0;display:grid;gap:12px;counter-reset:ihtstep}.iht-steps li{position:relative;margin:0;padding:14px 18px 14px 62px;background:#fff;border-radius:12px;box-shadow:0 1px 3px rgba(15,24,49,.10)}.iht-steps li::before{counter-increment:ihtstep;content:counter(ihtstep);position:absolute;left:18px;top:14px;width:30px;height:30px;border-radius:50%;background:var(--cta,#f39c12);color:#fff;font:700 14px/30px Inter,sans-serif;text-align:center}.iht-steps--plain li{padding-left:18px;border-left:4px solid var(--cta,#f39c12)}.iht-steps--plain li::before{content:none}.iht-steps h3{margin:0 0 4px;font:600 16px/1.35 Inter,sans-serif;color:#0F1831}.iht-steps p{margin:0;font-size:14.5px;line-height:1.65;color:#374151}@media (min-width:981px){.iht-about .cs-wrap:has(.iht-steps){align-items:start}}.iht-about .iht-steps{padding:0!important;margin-left:0!important}.iht-about .iht-steps--plain li{padding:14px 18px!important}.iht-about .iht-steps li{list-style:none!important}.iht-about .iht-steps h3{color:#0F1831!important}.iht-video{position:relative;width:100%;aspect-ratio:16/9;border-radius:12px;overflow:hidden;margin:0;background:#000;box-shadow:0 10px 30px rgba(0,0,0,.18)}.iht-video-sec .cs-wrap{display:grid!important;grid-template-columns:minmax(0,1.15fr) minmax(0,1fr)!important;gap:36px!important;align-items:center!important;max-width:1180px;margin-left:auto;margin-right:auto}.iht-video-sec .iht-video-col{width:100%}.iht-video-sec .cs-content{max-width:none!important;margin:0!important}.iht-video-sec .cs-content ul{display:block!important;columns:1!important;grid-template-columns:1fr!important}@media (max-width:980px){.iht-video-sec .cs-wrap{grid-template-columns:1fr!important;gap:18px!important}}.iht-video iframe{position:absolute;inset:0;width:100%;height:100%;border:0}@media (max-width:700px){.iht-about .iht-cost-table{min-width:0}.iht-about .iht-cost-table thead th,.iht-about .iht-cost-table tbody td{padding:10px 8px;font-size:13px}}.iht-img-ph{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;width:100%;max-height:520px;padding:20px;border:2px dashed #F58220;border-radius:12px;background:#fff7ea;color:#0F1831;text-align:center;font:500 14px/1.4 Inter,sans-serif}.iht-img-ph strong{color:#cc7a06;font-size:15px}.iht-img-ph em{font-style:normal;color:#4b5563;font-size:13px;max-width:320px}.iht-img-wide{margin:0 0 18px}.iht-img-wide .iht-img-ph{max-height:none}.iht-cards{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px;margin:16px 0}.iht-cards--3{grid-template-columns:repeat(3,minmax(0,1fr))}.iht-about .iht-card{background:#fff;border-radius:12px;padding:18px 20px;border-top:4px solid #F58220;box-shadow:0 2px 10px rgba(15,24,49,.08)}.iht-about .iht-card h3{margin:0 0 6px;font:600 16.5px/1.35 Inter,sans-serif;color:#0F1831!important}.iht-about .iht-cards .iht-card p{margin:0;font-size:14.5px;line-height:1.65;color:#374151!important}.iht-about .iht-card a{color:#d9661a!important}.iht-about .iht-callout{margin:16px 0;padding:14px 18px;border-left:4px solid #F58220;border-radius:8px;background:#fff7ea;color:#0F1831!important;font-size:15px;line-height:1.65}.iht-about .iht-callout a{color:#d9661a!important}.iht-about .cs-content ol.iht-steps{list-style:none!important;padding:0!important;margin:16px 0!important;display:grid!important;gap:12px;counter-reset:ihtstep}.iht-about .cs-content ol.iht-steps>li{position:relative!important;list-style:none!important;margin:0!important;padding:14px 18px 14px 62px!important;background:#fff!important;border-radius:12px!important;box-shadow:0 1px 3px rgba(15,24,49,.10)!important;color:#374151!important}.iht-about .cs-content ol.iht-steps>li::before{counter-increment:ihtstep!important;content:counter(ihtstep)!important;display:block!important;position:absolute!important;left:18px!important;top:14px!important;width:30px!important;height:30px!important;border-radius:50%!important;background:#F58220!important;color:#fff!important;font:700 14px/30px Inter,sans-serif!important;text-align:center!important}.iht-about .cs-content ol.iht-steps>li h3{margin:0 0 4px!important;font:600 16px/1.35 Inter,sans-serif!important;color:#0F1831!important}.iht-about .cs-content ol.iht-steps>li p{margin:0!important;font-size:14.5px!important;line-height:1.65!important;color:#374151!important}.iht-about .cs-content ol.iht-steps>li a{color:#d9661a!important}.iht-docs{display:grid;grid-template-columns:repeat(auto-fit,minmax(460px,1fr));gap:20px;margin:18px 0}.iht-about .iht-docs .iht-doc{background:#fff;border-radius:14px;overflow:hidden;box-shadow:0 4px 16px rgba(15,24,49,.10);display:grid;grid-template-columns:190px 1fr;min-height:240px}.iht-docs .iht-doc-img{background:#f3f4f6;overflow:hidden}.iht-docs .iht-doc-img img{width:100%;height:100%;object-fit:cover;object-position:top center;display:block}.iht-docs .iht-doc-body{padding:18px 20px}.iht-about .iht-docs .iht-doc h3{margin:0;font:700 18px/1.3 Inter,sans-serif;color:#0F1831!important}.iht-about .iht-docs .iht-doc .iht-doc-role{margin:4px 0 10px;color:#d9661a!important;font-weight:600;font-size:14px}.iht-about .iht-docs .iht-doc .iht-doc-body ul{margin:0 0 12px!important;padding-left:18px!important;display:block!important}.iht-about .iht-docs .iht-doc .iht-doc-body ul li{color:#374151!important;font-size:14px;line-height:1.6;list-style:disc!important;padding:0!important;margin:0 0 2px!important}.iht-about .iht-docs .iht-doc .iht-doc-body ul li::before{content:none!important}.iht-about .iht-docs .iht-doc-link{font-weight:600;color:#d9661a!important;text-decoration:underline}@media (max-width:640px){.iht-docs{grid-template-columns:1fr}.iht-about .iht-docs .iht-doc{grid-template-columns:120px 1fr}}.iht-clinics{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,380px));justify-content:center;gap:18px;margin:18px auto}.iht-about .iht-clinic{background:#fff;border-radius:12px;padding:0;overflow:hidden;box-shadow:0 2px 10px rgba(15,24,49,.08);border-top:4px solid #0F1831}.iht-clinic-info{padding:14px 20px 18px}.iht-clinics-row{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px;margin:18px 0}.iht-about .iht-clinics-row .iht-clinic-mini{background:#fff;border-radius:12px;padding:18px;border-top:4px solid #F58220;box-shadow:0 2px 10px rgba(15,24,49,.08);display:flex;flex-direction:column}.iht-about .iht-clinics-row .iht-clinic-mini h3{margin:0 0 8px;font:700 17px/1.3 Inter,sans-serif;color:#0F1831!important}.iht-about .iht-clinics-row .iht-clinic-mini h3 span{display:block;font-size:14px;font-weight:600;color:#d9661a}.iht-about .iht-clinics-row .iht-clinic-mini .iht-clinic-btn{align-self:flex-start}.iht-about .iht-clinics-row .iht-clinic-mini p{margin:0 0 14px;font-size:14px;line-height:1.55;color:#374151!important;flex:1}@media (max-width:980px){.iht-clinics-row{grid-template-columns:repeat(2,minmax(0,1fr))}}@media (max-width:560px){.iht-clinics-row{grid-template-columns:1fr}}.iht-clinics--one{grid-template-columns:1fr!important}.iht-about .iht-clinics--one .iht-clinic{display:grid;grid-template-columns:340px minmax(0,1fr);align-items:stretch;max-width:860px}.iht-clinics--one .iht-clinic-img{aspect-ratio:auto;height:100%;min-height:210px}.iht-clinics--one .iht-clinic-info{padding:18px 24px}@media (max-width:760px){.iht-about .iht-clinics--one .iht-clinic{grid-template-columns:1fr}}.iht-clinic-img{margin:0;aspect-ratio:16/9;overflow:hidden;background:#f3f4f6}.iht-clinic-img img{width:100%;height:100%;object-fit:cover;display:block;border-radius:0!important;box-shadow:none!important}.iht-about .iht-clinic h3{margin:0 0 8px;font:700 16px/1.3 Inter,sans-serif;color:#0F1831!important}.iht-about .iht-clinic h3 span{display:block;font-weight:600;font-size:14px;color:#d9661a}.iht-about .iht-clinics .iht-clinic p{margin:0 0 4px;font-size:14px;line-height:1.5;color:#374151!important}.iht-about .iht-clinic a{color:#0F1831!important}.iht-about .iht-clinic-near{color:#6b7280!important;font-size:13.5px!important}.iht-about a.iht-clinic-btn{display:inline-block;margin-top:8px;padding:8px 16px;border-radius:999px;background:#F58220;color:#fff!important;font-weight:600;font-size:14px;text-decoration:none}@media (max-width:980px){.iht-cards,.iht-cards--3{grid-template-columns:1fr}}.iht-about .iht-intro .iht-quick{background:#fff;border-left:5px solid #F58220;border-radius:12px;padding:18px 22px;margin:0 0 16px;box-shadow:0 2px 10px rgba(15,24,49,.10)}.iht-about .iht-intro .iht-quick-label{display:inline-block;margin:0 0 6px;font:700 12px/1 Inter,sans-serif;letter-spacing:.08em;text-transform:uppercase;color:#d9661a}.iht-about .iht-intro .iht-quick p{margin:0;color:#0F1831!important;font-size:16px;line-height:1.7}.iht-about .iht-intro .cs-text{font-size:15.5px;line-height:1.75}.iht-norwood{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:14px;margin:18px 0}.iht-about .iht-norwood .iht-nw{background:#fff;border-radius:12px;padding:14px 10px 16px;text-align:center;box-shadow:0 2px 10px rgba(15,24,49,.08);border-bottom:4px solid #F58220}.iht-norwood .iht-nw img{height:110px;width:auto;margin:0 auto 8px;display:block;box-shadow:none!important;border-radius:0!important}.iht-about .iht-norwood .iht-nw h3{margin:0 0 4px;font:700 15px/1.3 Inter,sans-serif;color:#0F1831!important}.iht-about .iht-norwood .iht-nw p{margin:0 0 6px;font-size:13px;line-height:1.4;color:#4b5563!important}.iht-about .iht-norwood .iht-nw span{display:inline-block;font:700 13.5px/1.3 Inter,sans-serif;color:#d9661a}@media (max-width:980px){.iht-norwood{grid-template-columns:repeat(3,minmax(0,1fr))}}@media (max-width:560px){.iht-norwood{grid-template-columns:repeat(2,minmax(0,1fr))}}.iht-cta-text a{color:#fff!important;text-decoration:underline;text-underline-offset:2px}.celeb-story .iht-img-ph{background:#fff7ea}</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="iht-about">

  <div class="brand-accent" aria-hidden="true"></div>

<section class="page-hero" role="banner" aria-label="Hair Transplant on EMI: No-Cost EMI Options at IHT banner">
  <div class="container wrap">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= base_url() ?>">Home</a>
      <span class="sep">›</span>
      <a href="<?= base_url('hair-transplant') ?>">Hair Transplant</a>
      <span class="sep">›</span>
      <span aria-current="page">Hair Transplant on EMI: No-Cost EMI Options at IHT</span>
    </nav>

    <h1 class="page-title">Hair Transplant on EMI: No-Cost EMI Options at IHT</h1>
    <p class="page-sub">Plan treatment when it suits you medically, and pay in monthly instalments.</p>
    <?= $this->include('partials/hero-consult-cta') ?>
  </div>
</section>

<section class="internal-grey iht-intro">
  <div class="container">
    <div class="cs-wrap">
      <div class="cs-content">
        <div class="iht-quick"><span class="iht-quick-label">Quick answer</span><p>Yes, you can have a hair transplant at IHT Clinic® on EMI. No-cost EMI is available through Bajaj Finance and other finance providers, so you can spread the cost into monthly instalments instead of paying the full amount at once. Eligibility, tenure and paperwork are set by the finance provider, and the team helps you through the application at the clinic.</p></div>
        <p class="cs-text">
          A hair transplant is usually a one-time procedure, but the cost can feel like a large single payment. Waiting until you have saved the full amount can mean starting treatment later than is ideal. EMI lets you plan the procedure when it makes sense medically and spread the payment over time.
        </p>
      </div>
    </div>
  </div>
</section>

<section class="celeb-story-white">
  <div class="container">

    <h2 class="results-title">How does no-cost EMI work?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-img">
        <img loading="lazy" src="<?= base_url('assets/images/hair-transplant-emi-steps.webp') ?>" alt="4 steps: consultation and quote, choose EMI, application, approval and monthly instalments">
      </div>
      <div class="cs-content">

        <p class="cs-text">
          With no-cost EMI, the treatment cost is divided into equal monthly instalments over a set number of months. The process is simple and handled at the clinic:
        </p>
        <ol class="iht-steps">
          <li><h3>Consultation and quote</h3><p>The doctor confirms the number of grafts and the technique, and you the team explains the expected cost.</p></li>
          <li><h3>Choose EMI</h3><p>Tell the team you would like to pay in instalments. They explain the plans available through the finance provider.</p></li>
          <li><h3>Application</h3><p>The finance provider checks your eligibility and documents, usually with the clinic team helping you through the form.</p></li>
          <li><h3>Approval and procedure</h3><p>Once approved, your procedure date is confirmed, and you pay monthly instalments directly to the finance provider.</p></li>
        </ol>

      </div>
    </div>

  </div>
</section>

<section class="results-section" id="results" aria-labelledby="resultsHeading">
  <div class="container">
    <h2 id="resultsHeading" class="results-title">Hair Transplant Results at IHT</h2>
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
<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">What does the cost include?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          A hair transplant at IHT starts from ₹50,000. The amount you finance is the full treatment cost in your quote, which includes:
        </p>
        <div class="iht-cards">
          <div class="iht-card"><h3>Surgery and surgeon's fees</h3><p>The procedure itself, planned and performed by IHT's surgical team.</p></div>
          <div class="iht-card"><h3>Operation theatre charges</h3><p>Use of the operation theatre and equipment on the day.</p></div>
          <div class="iht-card"><h3>Medication</h3><p>The medication involved in your procedure, as set out in your quote.</p></div>
          <div class="iht-card"><h3>Your plan explained</h3><p>The team explains your graft count, technique and follow-up schedule.</p></div>
        </div>
        <p class="cs-text">
          How the number of grafts affects the price is explained on <a href="<?= base_url('hair-transplant-cost') ?>">hair transplant cost in India</a>, and you can get an estimate by stage of hair loss with the <a href="<?= base_url('hair-transplant-cost-calculator') ?>">graft calculator</a>.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Who is eligible for EMI?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Eligibility is decided by the finance provider, not by the clinic. It usually depends on:
        </p>
        <ul class="feature-list">
          <li>Your age and income</li>
          <li>Your credit history</li>
          <li>Identity and address documents</li>
        </ul>
        <p class="cs-text">
          The team will tell you exactly what the provider needs when you apply, so you can bring the right documents to the clinic.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Example: how your quote is worked out</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Your quote is based on the number of grafts and the technique. As an example, a 2,000-graft FUE procedure at ₹40 to ₹70 per graft comes to roughly ₹80,000 to ₹1,40,000. The table below shows indicative costs by graft count, which the EMI amount is based on.
        </p>
        <div class="iht-table-wrap" role="region" aria-label="Number of grafts, Cost on lower side, Cost on higher side, Usual sittings" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Number of grafts</th><th>Cost on lower side</th><th>Cost on higher side</th><th>Usual sittings</th></tr></thead>
            <tbody>
                <tr><td>1,000 to 1,500</td><td>₹50,000</td><td>₹1,20,000</td><td>1</td></tr>
                <tr><td>1,800 to 2,200</td><td>₹60,000</td><td>₹1,80,000</td><td>1</td></tr>
                <tr><td>2,200 to 2,800</td><td>₹80,000</td><td>₹2,20,000</td><td>1</td></tr>
                <tr><td>3,500 to 4,000</td><td>₹1,30,000</td><td>₹3,20,000</td><td>2</td></tr>
                <tr><td>4,500 to 5,500</td><td>₹1,70,000</td><td>₹4,50,000</td><td>2</td></tr>
            </tbody>
          </table>
        </div>
        <p class="cs-text">
          Where a procedure is planned in two sessions, the team will explain how EMI applies to each session.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Planning your treatment budget</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <ul class="feature-list">
          <li><strong>Ask how the cost is worked out:</strong> a per-graft explanation lets you compare clinics fairly and see what you are paying for.</li>
          <li><strong>Check what is included:</strong> surgeon's fees, operation theatre charges and medication should all be in the quote.</li>
          <li><strong>Avoid phone quotes without an assessment:</strong> a final price needs a doctor to examine your scalp and donor area.</li>
          <li><strong>Plan for medical treatment too:</strong> medicines to protect native hair may be advised alongside a transplant.</li>
        </ul>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Is EMI the right choice for you?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          EMI suits patients who have decided on treatment and prefer to spread the cost. It does not change the medical plan: the doctor recommends the same grafts and technique whether you pay at once or in instalments. Read the provider's terms before you sign, and ask the team about any processing fee.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">What affects the cost of a hair transplant?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <div class="iht-cards">
          <div class="iht-card"><h3>Number of grafts</h3><p>The biggest factor. More extensive hair loss needs more grafts and sometimes two sessions.</p></div>
          <div class="iht-card"><h3>Technique</h3><p>FUE, Bio-FUE™ and unshaven FUE are priced differently per graft.</p></div>
          <div class="iht-card"><h3>Surgeon involvement</h3><p>Experienced surgeons focus on hairline design, safe extraction and donor protection, which reduces the risk of corrective procedures later.</p></div>
          <div class="iht-card"><h3>Donor quality and hair type</h3><p>Donor density and hair characteristics affect how many grafts can be taken and how the plan is built.</p></div>
        </div>
        <p class="cs-text">
          A very low rate per graft is not always better value. If fewer grafts survive, or the donor area is over-harvested, the real cost per growing hair rises and a second procedure may be needed.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">How many grafts will you need, and what will they cost?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Your graft count decides most of the cost, and so the size of your EMI. These ranges are commonly used totals for a complete restoration; larger totals are often planned across two sessions.
        </p>
        <div class="iht-norwood">
          <div class="iht-nw"><img loading="lazy" src="<?= base_url('assets/images/norwood-3.webp') ?>" alt="Norwood stage 2A to 3 hair loss pattern" width="143" height="196"><h3>Norwood 2A to 3</h3><p>Hairline and temples</p><span>1,400 to 2,400 grafts</span></div>
          <div class="iht-nw"><img loading="lazy" src="<?= base_url('assets/images/norwood-4.webp') ?>" alt="Norwood stage 3 vertex hair loss pattern" width="143" height="196"><h3>Norwood 3 vertex</h3><p>Hairline and crown</p><span>1,800 to 3,200 grafts</span></div>
          <div class="iht-nw"><img loading="lazy" src="<?= base_url('assets/images/norwood-5.webp') ?>" alt="Norwood stage 4 hair loss pattern" width="143" height="196"><h3>Norwood 4</h3><p>Front, mid-scalp and crown</p><span>2,200 to 3,800 grafts</span></div>
          <div class="iht-nw"><img loading="lazy" src="<?= base_url('assets/images/norwood-6.webp') ?>" alt="Norwood stage 5 hair loss pattern" width="143" height="196"><h3>Norwood 5</h3><p>Front, mid-scalp and crown</p><span>2,600 to 4,500 grafts</span></div>
          <div class="iht-nw"><img loading="lazy" src="<?= base_url('assets/images/norwood-7.webp') ?>" alt="Norwood stage 6 hair loss pattern" width="143" height="196"><h3>Norwood 6</h3><p>Most of the top of the scalp</p><span>3,000 to 5,600 grafts</span></div>
          <div class="iht-nw"><img loading="lazy" src="<?= base_url('assets/images/norwood-8.webp') ?>" alt="Norwood stage 7 hair loss pattern" width="143" height="196"><h3>Norwood 7</h3><p>Most of the top of the scalp</p><span>4,500 to 6,000 grafts</span></div>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Cost per graft by technique</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          At IHT, a hair transplant starts from ₹50,000. The cost depends mainly on the number of grafts you need and the technique, and the final figure is shared after a consultation, once the doctor understands your requirements and expectations. No-cost EMI is available.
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
        <p class="cs-text">
          Cost by graft count and worked examples are in the <a href="<?= base_url('hair-transplant-cost') ?>">hair transplant cost guide</a>.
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
          Every IHT plan is made and led by experienced hair transplant surgeons, under the clinical leadership of Dr Kapil Dua and Dr Aman Dua, who have each served as president of leading hair restoration bodies and together developed IHT's trademarked Bio-FUE™ technique.
        </p>
        <div class="iht-docs">
          <article class="iht-doc">
            <div class="iht-doc-img"><img loading="lazy" src="<?= base_url('assets/images/dr-kapil-dua.webp') ?>" alt="Dr Kapil Dua, Chairman and Chief Hair Transplant Surgeon, IHT"></div>
            <div class="iht-doc-body">
              <h3>Dr Kapil Dua</h3>
              <p class="iht-doc-role">Chairman and Chief Hair Transplant Surgeon</p>
              <ul><li>MBBS, MS; ABHRS Diplomate</li><li>Past President, ISHRS (2022 to 2023)</li><li>Past President, AAHRS and AHRS India</li><li>Fellow of ISHRS (FISHRS)</li></ul>
              <a class="iht-doc-link" href="<?= base_url('dr-kapil-dua') ?>">View full profile</a>
            </div>
          </article>
          <article class="iht-doc">
            <div class="iht-doc-img"><img loading="lazy" src="<?= base_url('assets/images/dr-aman-dua.webp') ?>" alt="Dr Aman Dua, Chief Dermatologist and Hair Transplant Surgeon, IHT"></div>
            <div class="iht-doc-body">
              <h3>Dr Aman Dua</h3>
              <p class="iht-doc-role">Chief Dermatologist and Hair Transplant Surgeon</p>
              <ul><li>MBBS, MD Dermatology</li><li>Fellow of ISHRS (FISHRS)</li><li>Past President, AHRS India (2023 to 2025)</li><li>Leads hair loss diagnosis, including female hair loss</li></ul>
              <a class="iht-doc-link" href="<?= base_url('dr-aman-dua') ?>">View full profile</a>
            </div>
          </article>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="iht-cta-strip">
  <div class="container iht-cta-wrap">
    <p class="iht-cta-text">To find out which EMI plan suits you, <a href="<?= base_url('contact-us') ?>">book a consultation</a> with IHT Clinic.</p>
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
          <span>Is no-cost EMI really interest free?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          No-cost EMI means you repay the treatment cost in equal instalments without paying interest on top. The finance provider may charge a processing fee, which the team will explain before you sign.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Can I choose EMI after my consultation?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Yes. Most patients decide on EMI after they receive their final quote.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>What documents will I need?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Usually identity and address documents and proof of income. The team will confirm what the finance provider needs when you apply.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Does EMI cover PRP or GFC sessions?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Ask the team at your consultation which treatments the finance provider covers.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Is EMI available at every IHT clinic?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          EMI options are available at IHT's clinics in Delhi, Ludhiana and Bangalore.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Will the treatment plan change if I pay by EMI?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          No. The doctor recommends the same plan however you choose to pay.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>What is the starting cost of a hair transplant at IHT?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          At IHT, a hair transplant starts from ₹50,000. Your cost depends on the number of grafts and the technique, and the final figure is shared after a consultation.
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
          <span>Can I have my procedure on a weekend?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Yes. IHT's clinics are open Monday to Sunday, 10:30 am to 6:30 pm, so the procedure can be planned around your work week.
        </div>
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
      "@type": "MedicalWebPage",
      "@id": "https://indiahairtransplant.com/hair-transplant-emi#webpage",
      "url": "https://indiahairtransplant.com/hair-transplant-emi",
      "name": "Hair Transplant on No-Cost EMI | IHT",
      "description": "Spread the cost of your hair transplant with no-cost EMI through Bajaj Finance and other finance providers at IHT. See how it works and what is included.",
      "inLanguage": "en-IN",
      "isPartOf": {
        "@type": "WebSite",
        "url": "https://indiahairtransplant.com/",
        "name": "India Hair Transplant (IHT)"
      },
      "dateModified": "2026-12-30"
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
          "name": "Hair Transplant on EMI: No-Cost EMI Options at IHT",
          "item": "https://indiahairtransplant.com/hair-transplant-emi"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "Is no-cost EMI really interest free?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "No-cost EMI means you repay the treatment cost in equal instalments without paying interest on top. The finance provider may charge a processing fee, which the team will explain before you sign."
          }
        },
        {
          "@type": "Question",
          "name": "Can I choose EMI after my consultation?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. Most patients decide on EMI after they receive their final quote."
          }
        },
        {
          "@type": "Question",
          "name": "What documents will I need?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Usually identity and address documents and proof of income. The team will confirm what the finance provider needs when you apply."
          }
        },
        {
          "@type": "Question",
          "name": "Does EMI cover PRP or GFC sessions?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Ask the team at your consultation which treatments the finance provider covers."
          }
        },
        {
          "@type": "Question",
          "name": "Is EMI available at every IHT clinic?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "EMI options are available at IHT's clinics in Delhi, Ludhiana and Bangalore."
          }
        },
        {
          "@type": "Question",
          "name": "Will the treatment plan change if I pay by EMI?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "No. The doctor recommends the same plan however you choose to pay."
          }
        },
        {
          "@type": "Question",
          "name": "What is the starting cost of a hair transplant at IHT?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "At IHT, a hair transplant starts from ₹50,000. Your cost depends on the number of grafts and the technique, and the final figure is shared after a consultation."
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
          "name": "Can I have my procedure on a weekend?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. IHT's clinics are open Monday to Sunday, 10:30 am to 6:30 pm, so the procedure can be planned around your work week."
          }
        }
      ]
    }
  ]
}
</script>

<?= $this->endSection() ?>
