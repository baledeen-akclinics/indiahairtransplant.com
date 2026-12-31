<?= $this->extend('layouts/app') ?>

<?= $this->section('styles') ?>
<style>.iht-about .internal-grey .cs-text a,.iht-about .internal-grey .feature-list a,.iht-about .celeb-story .cs-text a,.iht-about .celeb-story .feature-list a{color:#fff!important;text-decoration:underline;text-underline-offset:2px}.iht-steps{list-style:none;margin:14px 0 0;padding:0;display:grid;gap:12px;counter-reset:ihtstep}.iht-steps li{position:relative;margin:0;padding:14px 18px 14px 62px;background:#fff;border-radius:12px;box-shadow:0 1px 3px rgba(15,24,49,.10)}.iht-steps li::before{counter-increment:ihtstep;content:counter(ihtstep);position:absolute;left:18px;top:14px;width:30px;height:30px;border-radius:50%;background:var(--cta,#f39c12);color:#fff;font:700 14px/30px Inter,sans-serif;text-align:center}.iht-steps--plain li{padding-left:18px;border-left:4px solid var(--cta,#f39c12)}.iht-steps--plain li::before{content:none}.iht-steps h3{margin:0 0 4px;font:600 16px/1.35 Inter,sans-serif;color:#0F1831}.iht-steps p{margin:0;font-size:14.5px;line-height:1.65;color:#374151}@media (min-width:981px){.iht-about .cs-wrap:has(.iht-steps){align-items:start}}.iht-about .iht-steps{padding:0!important;margin-left:0!important}.iht-about .iht-steps--plain li{padding:14px 18px!important}.iht-about .iht-steps li{list-style:none!important}.iht-about .iht-steps h3{color:#0F1831!important}.iht-video{position:relative;width:100%;aspect-ratio:16/9;border-radius:12px;overflow:hidden;margin:0;background:#000;box-shadow:0 10px 30px rgba(0,0,0,.18)}.iht-video-sec .cs-wrap{display:grid!important;grid-template-columns:minmax(0,1.15fr) minmax(0,1fr)!important;gap:36px!important;align-items:center!important;max-width:1180px;margin-left:auto;margin-right:auto}.iht-video-sec .iht-video-col{width:100%}.iht-video-sec .cs-content{max-width:none!important;margin:0!important}.iht-video-sec .cs-content ul{display:block!important;columns:1!important;grid-template-columns:1fr!important}@media (max-width:980px){.iht-video-sec .cs-wrap{grid-template-columns:1fr!important;gap:18px!important}}.iht-video iframe{position:absolute;inset:0;width:100%;height:100%;border:0}@media (max-width:700px){.iht-about .iht-cost-table{min-width:0}.iht-about .iht-cost-table thead th,.iht-about .iht-cost-table tbody td{padding:10px 8px;font-size:13px}}.iht-img-ph{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;width:100%;max-height:520px;padding:20px;border:2px dashed #F58220;border-radius:12px;background:#fff7ea;color:#0F1831;text-align:center;font:500 14px/1.4 Inter,sans-serif}.iht-img-ph strong{color:#cc7a06;font-size:15px}.iht-img-ph em{font-style:normal;color:#4b5563;font-size:13px;max-width:320px}.iht-img-wide{margin:0 0 18px}.iht-img-wide .iht-img-ph{max-height:none}.iht-cards{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px;margin:16px 0}.iht-cards--3{grid-template-columns:repeat(3,minmax(0,1fr))}.iht-about .iht-card{background:#fff;border-radius:12px;padding:18px 20px;border-top:4px solid #F58220;box-shadow:0 2px 10px rgba(15,24,49,.08)}.iht-about .iht-card h3{margin:0 0 6px;font:600 16.5px/1.35 Inter,sans-serif;color:#0F1831!important}.iht-about .iht-cards .iht-card p{margin:0;font-size:14.5px;line-height:1.65;color:#374151!important}.iht-about .iht-card a{color:#d9661a!important}.iht-about .iht-callout{margin:16px 0;padding:14px 18px;border-left:4px solid #F58220;border-radius:8px;background:#fff7ea;color:#0F1831!important;font-size:15px;line-height:1.65}.iht-about .iht-callout a{color:#d9661a!important}.iht-about .cs-content ol.iht-steps{list-style:none!important;padding:0!important;margin:16px 0!important;display:grid!important;gap:12px;counter-reset:ihtstep}.iht-about .cs-content ol.iht-steps>li{position:relative!important;list-style:none!important;margin:0!important;padding:14px 18px 14px 62px!important;background:#fff!important;border-radius:12px!important;box-shadow:0 1px 3px rgba(15,24,49,.10)!important;color:#374151!important}.iht-about .cs-content ol.iht-steps>li::before{counter-increment:ihtstep!important;content:counter(ihtstep)!important;display:block!important;position:absolute!important;left:18px!important;top:14px!important;width:30px!important;height:30px!important;border-radius:50%!important;background:#F58220!important;color:#fff!important;font:700 14px/30px Inter,sans-serif!important;text-align:center!important}.iht-about .cs-content ol.iht-steps>li h3{margin:0 0 4px!important;font:600 16px/1.35 Inter,sans-serif!important;color:#0F1831!important}.iht-about .cs-content ol.iht-steps>li p{margin:0!important;font-size:14.5px!important;line-height:1.65!important;color:#374151!important}.iht-about .cs-content ol.iht-steps>li a{color:#d9661a!important}.iht-docs{display:grid;grid-template-columns:repeat(auto-fit,minmax(460px,1fr));gap:20px;margin:18px 0}.iht-about .iht-docs .iht-doc{background:#fff;border-radius:14px;overflow:hidden;box-shadow:0 4px 16px rgba(15,24,49,.10);display:grid;grid-template-columns:190px 1fr;min-height:240px}.iht-docs .iht-doc-img{background:#f3f4f6;overflow:hidden}.iht-docs .iht-doc-img img{width:100%;height:100%;object-fit:cover;object-position:top center;display:block}.iht-docs .iht-doc-body{padding:18px 20px}.iht-about .iht-docs .iht-doc h3{margin:0;font:700 18px/1.3 Inter,sans-serif;color:#0F1831!important}.iht-about .iht-docs .iht-doc .iht-doc-role{margin:4px 0 10px;color:#d9661a!important;font-weight:600;font-size:14px}.iht-about .iht-docs .iht-doc .iht-doc-body ul{margin:0 0 12px!important;padding-left:18px!important;display:block!important}.iht-about .iht-docs .iht-doc .iht-doc-body ul li{color:#374151!important;font-size:14px;line-height:1.6;list-style:disc!important;padding:0!important;margin:0 0 2px!important}.iht-about .iht-docs .iht-doc .iht-doc-body ul li::before{content:none!important}.iht-about .iht-docs .iht-doc-link{font-weight:600;color:#d9661a!important;text-decoration:underline}@media (max-width:640px){.iht-docs{grid-template-columns:1fr}.iht-about .iht-docs .iht-doc{grid-template-columns:120px 1fr}}.iht-clinics{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,380px));justify-content:center;gap:18px;margin:18px auto}.iht-about .iht-clinic{background:#fff;border-radius:12px;padding:0;overflow:hidden;box-shadow:0 2px 10px rgba(15,24,49,.08);border-top:4px solid #0F1831}.iht-clinic-info{padding:14px 20px 18px}.iht-clinics-row{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px;margin:18px 0}.iht-about .iht-clinics-row .iht-clinic-mini{background:#fff;border-radius:12px;padding:18px;border-top:4px solid #F58220;box-shadow:0 2px 10px rgba(15,24,49,.08);display:flex;flex-direction:column}.iht-about .iht-clinics-row .iht-clinic-mini h3{margin:0 0 8px;font:700 17px/1.3 Inter,sans-serif;color:#0F1831!important}.iht-about .iht-clinics-row .iht-clinic-mini h3 span{display:block;font-size:14px;font-weight:600;color:#d9661a}.iht-about .iht-clinics-row .iht-clinic-mini .iht-clinic-btn{align-self:flex-start}.iht-about .iht-clinics-row .iht-clinic-mini p{margin:0 0 14px;font-size:14px;line-height:1.55;color:#374151!important;flex:1}@media (max-width:980px){.iht-clinics-row{grid-template-columns:repeat(2,minmax(0,1fr))}}@media (max-width:560px){.iht-clinics-row{grid-template-columns:1fr}}.iht-clinics--one{grid-template-columns:1fr!important}.iht-about .iht-clinics--one .iht-clinic{display:grid;grid-template-columns:340px minmax(0,1fr);align-items:stretch;max-width:860px}.iht-clinics--one .iht-clinic-img{aspect-ratio:auto;height:100%;min-height:210px}.iht-clinics--one .iht-clinic-info{padding:18px 24px}@media (max-width:760px){.iht-about .iht-clinics--one .iht-clinic{grid-template-columns:1fr}}.iht-clinic-img{margin:0;aspect-ratio:16/9;overflow:hidden;background:#f3f4f6}.iht-clinic-img img{width:100%;height:100%;object-fit:cover;display:block;border-radius:0!important;box-shadow:none!important}.iht-about .iht-clinic h3{margin:0 0 8px;font:700 16px/1.3 Inter,sans-serif;color:#0F1831!important}.iht-about .iht-clinic h3 span{display:block;font-weight:600;font-size:14px;color:#d9661a}.iht-about .iht-clinics .iht-clinic p{margin:0 0 4px;font-size:14px;line-height:1.5;color:#374151!important}.iht-about .iht-clinic a{color:#0F1831!important}.iht-about .iht-clinic-near{color:#6b7280!important;font-size:13.5px!important}.iht-about a.iht-clinic-btn{display:inline-block;margin-top:8px;padding:8px 16px;border-radius:999px;background:#F58220;color:#fff!important;font-weight:600;font-size:14px;text-decoration:none}@media (max-width:980px){.iht-cards,.iht-cards--3{grid-template-columns:1fr}}.iht-about .iht-intro .iht-quick{background:#fff;border-left:5px solid #F58220;border-radius:12px;padding:18px 22px;margin:0 0 16px;box-shadow:0 2px 10px rgba(15,24,49,.10)}.iht-about .iht-intro .iht-quick-label{display:inline-block;margin:0 0 6px;font:700 12px/1 Inter,sans-serif;letter-spacing:.08em;text-transform:uppercase;color:#d9661a}.iht-about .iht-intro .iht-quick p{margin:0;color:#0F1831!important;font-size:16px;line-height:1.7}.iht-about .iht-intro .cs-text{font-size:15.5px;line-height:1.75}.iht-norwood{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:14px;margin:18px 0}.iht-about .iht-norwood .iht-nw{background:#fff;border-radius:12px;padding:14px 10px 16px;text-align:center;box-shadow:0 2px 10px rgba(15,24,49,.08);border-bottom:4px solid #F58220}.iht-norwood .iht-nw img{height:110px;width:auto;margin:0 auto 8px;display:block;box-shadow:none!important;border-radius:0!important}.iht-about .iht-norwood .iht-nw h3{margin:0 0 4px;font:700 15px/1.3 Inter,sans-serif;color:#0F1831!important}.iht-about .iht-norwood .iht-nw p{margin:0 0 6px;font-size:13px;line-height:1.4;color:#4b5563!important}.iht-about .iht-norwood .iht-nw span{display:inline-block;font:700 13.5px/1.3 Inter,sans-serif;color:#d9661a}@media (max-width:980px){.iht-norwood{grid-template-columns:repeat(3,minmax(0,1fr))}}@media (max-width:560px){.iht-norwood{grid-template-columns:repeat(2,minmax(0,1fr))}}.iht-cta-text a{color:#fff!important;text-decoration:underline;text-underline-offset:2px}.celeb-story .iht-img-ph{background:#fff7ea}</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="iht-about">

  <div class="brand-accent" aria-hidden="true"></div>

<section class="page-hero" role="banner" aria-label="Hair Transplant Cost in Bangalore banner">
  <div class="container wrap">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= base_url() ?>">Home</a>
      <span class="sep">›</span>
      <a href="<?= base_url('hair-transplant-in-bangalore') ?>">Hair Transplant in Bangalore</a>
      <span class="sep">›</span>
      <span aria-current="page">Cost</span>
    </nav>

    <h1 class="page-title">Hair Transplant Cost in Bangalore</h1>
    <p class="page-sub">Transparent graft-based pricing and no-cost EMI at IHT in Bangalore.</p>
    <?= $this->include('partials/hero-consult-cta') ?>
  </div>
</section>

<section class="internal-grey iht-intro">
  <div class="container">
    <div class="cs-wrap">
      <div class="cs-content">
        <div class="iht-quick"><span class="iht-quick-label">Quick answer</span><p>In Bangalore, a hair transplant at IHT typically costs between ₹50,000 and ₹4,50,000. The cost depends mainly on the number of grafts (usually 1,000 to 5,500) and the technique, with indicative rates of about ₹40 to ₹120 per graft. No-cost EMI options are available, and the final cost is shared after a consultation, once the doctor understands your requirements and expectations.</p></div>
      </div>
    </div>
  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Hair transplant cost per graft in Bangalore</h2>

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

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Hair transplant cost in Bangalore by number of grafts</h2>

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

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">How many grafts do you need for a hair transplant in Bangalore?</h2>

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
        <div class="iht-norwood">
          <div class="iht-nw"><img loading="lazy" src="<?= base_url('assets/images/norwood-3.webp') ?>" alt="Norwood stage 2A to 3 hair loss pattern" width="143" height="196"><h3>Norwood 2A to 3</h3><p>Hairline and temples</p><span>1,400 to 2,400 grafts</span></div>
          <div class="iht-nw"><img loading="lazy" src="<?= base_url('assets/images/norwood-4.webp') ?>" alt="Norwood stage 3 vertex hair loss pattern" width="143" height="196"><h3>Norwood 3 vertex</h3><p>Hairline and crown</p><span>1,800 to 3,200 grafts</span></div>
          <div class="iht-nw"><img loading="lazy" src="<?= base_url('assets/images/norwood-5.webp') ?>" alt="Norwood stage 4 hair loss pattern" width="143" height="196"><h3>Norwood 4</h3><p>Front, mid-scalp and crown</p><span>2,200 to 3,800 grafts</span></div>
          <div class="iht-nw"><img loading="lazy" src="<?= base_url('assets/images/norwood-6.webp') ?>" alt="Norwood stage 5 hair loss pattern" width="143" height="196"><h3>Norwood 5</h3><p>Front, mid-scalp and crown</p><span>2,600 to 4,500 grafts</span></div>
          <div class="iht-nw"><img loading="lazy" src="<?= base_url('assets/images/norwood-7.webp') ?>" alt="Norwood stage 6 hair loss pattern" width="143" height="196"><h3>Norwood 6</h3><p>Most of the top of the scalp</p><span>3,000 to 5,600 grafts</span></div>
          <div class="iht-nw"><img loading="lazy" src="<?= base_url('assets/images/norwood-8.webp') ?>" alt="Norwood stage 7 hair loss pattern" width="143" height="196"><h3>Norwood 7</h3><p>Most of the top of the scalp</p><span>4,500 to 6,000 grafts</span></div>
        </div>
        <p class="cs-text">
          For a quick personal estimate, try the <a href="<?= base_url('hair-transplant-cost-calculator') ?>">hair transplant cost calculator</a>.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Why do hair transplant quotes differ so much between clinics?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Bangalore patients often collect several quotes before deciding. Two quotes for the same number of grafts can describe very different procedures. A graft is a follicular unit, a natural bundle of one to four hairs, so the result depends on how well those grafts are harvested, handled and placed, not just on how many are promised.
        </p>
        <div class="iht-table-wrap" role="region" aria-label="Ask the clinic, Why it matters" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Ask the clinic</th><th>Why it matters</th></tr></thead>
            <tbody>
                <tr><td>Who examines me, designs my hairline and extracts the grafts?</td><td>The ISHRS states that diagnosis, surgical planning, donor harvesting and recipient incisions should be performed by a licensed physician</td></tr>
                <tr><td>Is my quote per graft, and what happens if fewer grafts are placed?</td><td>A per-graft quote lets you compare clinics fairly and pay only for what is transplanted</td></tr>
                <tr><td>How many grafts can my donor area give over my lifetime?</td><td>Donor hair is finite; over-harvesting in one session can leave visible thinning at the back of the head</td></tr>
                <tr><td>How is my long-term hair loss being managed?</td><td>Pattern hair loss continues around transplanted hair, so a plan for native hair protects your result</td></tr>
            </tbody>
          </table>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Checks and red flags when choosing a clinic</h2>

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

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">What the cost includes and no-cost EMI for Bangalore patients</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          The quoted cost covers your surgery, including the surgeon's fees, operation theatre charges and the medication involved. The team explains your graft count, technique and follow-up schedule. No-cost EMI options are available through Bajaj Finance and other finance providers; see <a href="<?= base_url('hair-transplant-emi') ?>">hair transplant on EMI</a>.
        </p>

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
      </div>
      <button class="rc-arrow rc-next" aria-label="Next results" type="button">›</button>
    </div>

    <p class="results-text">Every result shown here was planned around the patient's own hair loss pattern, donor strength and long-term goals. Your consultation includes a personalised graft plan, so you can see what a similar approach could achieve for you.</p>
  </div>
</section>
<section class="internal-white">
  <div class="container">

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          For treatments, the surgical team, the procedure day and recovery, see <a href="<?= base_url('hair-transplant-in-bangalore') ?>">hair transplant in Bangalore</a>. To get your own quote, book a consultation at the clinic or by video, or call +91 97809 83427.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Hair transplant cost in Bangalore: worked examples</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          The fairest way to estimate your cost is to start from your stage of hair loss, convert it into a graft range and then apply the per-graft rate for the technique. Your own figure is shared after the surgeon examines your scalp and donor area and understands your requirements and expectations.
        </p>
        <div class="iht-table-wrap" role="region" aria-label="Typical situation, Likely grafts, FUE (₹40 to ₹70), Bio-FUE™ (₹40 to ₹90), Sessions" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Typical situation</th><th>Likely grafts</th><th>FUE (₹40 to ₹70)</th><th>Bio-FUE™ (₹40 to ₹90)</th><th>Sessions</th></tr></thead>
            <tbody>
                <tr><td>Receding hairline and temples (Norwood 3)</td><td>About 2,000</td><td>₹80,000 to ₹1,40,000</td><td>₹80,000 to ₹1,80,000</td><td>1</td></tr>
                <tr><td>Front and mid-scalp thinning (Norwood 4)</td><td>About 2,800</td><td>₹1,12,000 to ₹1,96,000</td><td>₹1,12,000 to ₹2,52,000</td><td>1</td></tr>
                <tr><td>Front, mid-scalp and crown (Norwood 5)</td><td>About 3,500</td><td>₹1,40,000 to ₹2,45,000</td><td>₹1,40,000 to ₹3,15,000</td><td>Usually 2</td></tr>
            </tbody>
          </table>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">What affects the cost of a hair transplant in Bangalore?</h2>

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

<section class="results-section faq-sec faq--light">
  <div class="container">
    <h2 class="results-title">Frequently Asked Questions</h2>
    <div class="results-divider">
      <span class="line"></span><span class="cross">+</span><span class="line"></span>
    </div>

    <div class="faq-list" id="faqList">

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>How much does a hair transplant cost in Bangalore?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          For Bangalore patients treated at IHT, indicative costs range from about ₹50,000 for 1,000 to 1,500 grafts to ₹4,50,000 for 4,500 to 5,500 grafts, depending on the number of grafts and the technique. Per-graft rates are about ₹40 to ₹120.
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
          <span>What is included in the quoted cost?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          The surgeon's fees, operation theatre charges and the medication involved, and the team explains your graft count, technique and follow-up schedule.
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
          <span>Can I get a final price over the phone?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          An initial estimate is possible after a video consultation, but the final cost is shared after the surgeon examines your scalp and donor area and understands your requirements and expectations.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Is Bio-FUE more expensive than FUE?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Bio-FUE™ is quoted at about ₹40 to ₹90 per graft, compared with ₹40 to ₹70 for FUE, because it adds growth factor support. Your surgeon explains which technique suits you.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Why does unshaven FUE cost more?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Unshaven FUE is quoted at about ₹80 to ₹120 per graft, because grafts are extracted and implanted without shaving the head, which takes longer and needs more precision.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Is a cheaper rate per graft better value?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Not always. If fewer grafts survive, or the donor area is over-harvested, the real cost per growing hair rises and a second procedure may be needed.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>How many sessions will I need?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Up to about 2,800 grafts is usually done in one session. Larger totals of 3,500 grafts or more are often planned across two sessions, as the table above shows.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Does the cost depend on which city I travel from?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          No. The cost depends on your graft count and technique, not on the city you travel from.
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
          <li>International Society of Hair Restoration Surgery. Consumer alert: unlicensed personnel performing hair restoration surgery</li>
          <li>Bernstein Medical. Graft Numbers by Norwood Class (general guideline)</li>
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
      "@id": "https://indiahairtransplant.com/hair-transplant-in-bangalore/cost#webpage",
      "url": "https://indiahairtransplant.com/hair-transplant-in-bangalore/cost",
      "name": "Hair Transplant Cost in Bangalore: Per-Graft Price | IHT",
      "description": "Hair transplant cost in Bangalore: ₹40 to ₹120 per graft, cost by graft count, no-cost EMI and expert care at IHT Bangalore.",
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
          "name": "Hair Transplant in Bangalore",
          "item": "https://indiahairtransplant.com/hair-transplant-in-bangalore"
        },
        {
          "@type": "ListItem",
          "position": 3,
          "name": "Cost",
          "item": "https://indiahairtransplant.com/hair-transplant-in-bangalore/cost"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "How much does a hair transplant cost in Bangalore?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "For Bangalore patients treated at IHT, indicative costs range from about ₹50,000 for 1,000 to 1,500 grafts to ₹4,50,000 for 4,500 to 5,500 grafts, depending on the number of grafts and the technique. Per-graft rates are about ₹40 to ₹120."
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
          "name": "What is included in the quoted cost?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "The surgeon's fees, operation theatre charges and the medication involved, and the team explains your graft count, technique and follow-up schedule."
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
          "name": "Can I get a final price over the phone?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "An initial estimate is possible after a video consultation, but the final cost is shared after the surgeon examines your scalp and donor area and understands your requirements and expectations."
          }
        },
        {
          "@type": "Question",
          "name": "Is Bio-FUE more expensive than FUE?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Bio-FUE™ is quoted at about ₹40 to ₹90 per graft, compared with ₹40 to ₹70 for FUE, because it adds growth factor support. Your surgeon explains which technique suits you."
          }
        },
        {
          "@type": "Question",
          "name": "Why does unshaven FUE cost more?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Unshaven FUE is quoted at about ₹80 to ₹120 per graft, because grafts are extracted and implanted without shaving the head, which takes longer and needs more precision."
          }
        },
        {
          "@type": "Question",
          "name": "Is a cheaper rate per graft better value?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Not always. If fewer grafts survive, or the donor area is over-harvested, the real cost per growing hair rises and a second procedure may be needed."
          }
        },
        {
          "@type": "Question",
          "name": "How many sessions will I need?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Up to about 2,800 grafts is usually done in one session. Larger totals of 3,500 grafts or more are often planned across two sessions, as the table above shows."
          }
        },
        {
          "@type": "Question",
          "name": "Does the cost depend on which city I travel from?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "No. The cost depends on your graft count and technique, not on the city you travel from."
          }
        }
      ]
    }
  ]
}
</script>

<?= $this->endSection() ?>
