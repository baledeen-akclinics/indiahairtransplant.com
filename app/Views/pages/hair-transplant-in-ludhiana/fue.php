<?= $this->extend('layouts/app') ?>

<?= $this->section('styles') ?>
<style>.iht-about .internal-grey .cs-text a,.iht-about .internal-grey .feature-list a,.iht-about .celeb-story .cs-text a,.iht-about .celeb-story .feature-list a{color:#fff!important;text-decoration:underline;text-underline-offset:2px}.iht-steps{list-style:none;margin:14px 0 0;padding:0;display:grid;gap:12px;counter-reset:ihtstep}.iht-steps li{position:relative;margin:0;padding:14px 18px 14px 62px;background:#fff;border-radius:12px;box-shadow:0 1px 3px rgba(15,24,49,.10)}.iht-steps li::before{counter-increment:ihtstep;content:counter(ihtstep);position:absolute;left:18px;top:14px;width:30px;height:30px;border-radius:50%;background:var(--cta,#f39c12);color:#fff;font:700 14px/30px Inter,sans-serif;text-align:center}.iht-steps--plain li{padding-left:18px;border-left:4px solid var(--cta,#f39c12)}.iht-steps--plain li::before{content:none}.iht-steps h3{margin:0 0 4px;font:600 16px/1.35 Inter,sans-serif;color:#0F1831}.iht-steps p{margin:0;font-size:14.5px;line-height:1.65;color:#374151}@media (min-width:981px){.iht-about .cs-wrap:has(.iht-steps){align-items:start}}.iht-about .iht-steps{padding:0!important;margin-left:0!important}.iht-about .iht-steps--plain li{padding:14px 18px!important}.iht-about .iht-steps li{list-style:none!important}.iht-about .iht-steps h3{color:#0F1831!important}.iht-video{position:relative;width:100%;aspect-ratio:16/9;border-radius:12px;overflow:hidden;margin:0;background:#000;box-shadow:0 10px 30px rgba(0,0,0,.18)}.iht-video-sec .cs-wrap{display:grid!important;grid-template-columns:minmax(0,1.15fr) minmax(0,1fr)!important;gap:36px!important;align-items:center!important;max-width:1180px;margin-left:auto;margin-right:auto}.iht-video-sec .iht-video-col{width:100%}.iht-video-sec .cs-content{max-width:none!important;margin:0!important}.iht-video-sec .cs-content ul{display:block!important;columns:1!important;grid-template-columns:1fr!important}@media (max-width:980px){.iht-video-sec .cs-wrap{grid-template-columns:1fr!important;gap:18px!important}}.iht-video iframe{position:absolute;inset:0;width:100%;height:100%;border:0}@media (max-width:700px){.iht-about .iht-cost-table{min-width:0}.iht-about .iht-cost-table thead th,.iht-about .iht-cost-table tbody td{padding:10px 8px;font-size:13px}}.iht-img-ph{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;width:100%;max-height:520px;padding:20px;border:2px dashed #F58220;border-radius:12px;background:#fff7ea;color:#0F1831;text-align:center;font:500 14px/1.4 Inter,sans-serif}.iht-img-ph strong{color:#cc7a06;font-size:15px}.iht-img-ph em{font-style:normal;color:#4b5563;font-size:13px;max-width:320px}.iht-img-wide{margin:0 0 18px}.iht-img-wide .iht-img-ph{max-height:none}.iht-cards{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px;margin:16px 0}.iht-cards--3{grid-template-columns:repeat(3,minmax(0,1fr))}.iht-about .iht-card{background:#fff;border-radius:12px;padding:18px 20px;border-top:4px solid #F58220;box-shadow:0 2px 10px rgba(15,24,49,.08)}.iht-about .iht-card h3{margin:0 0 6px;font:600 16.5px/1.35 Inter,sans-serif;color:#0F1831!important}.iht-about .iht-cards .iht-card p{margin:0;font-size:14.5px;line-height:1.65;color:#374151!important}.iht-about .iht-card a{color:#d9661a!important}.iht-about .iht-callout{margin:16px 0;padding:14px 18px;border-left:4px solid #F58220;border-radius:8px;background:#fff7ea;color:#0F1831!important;font-size:15px;line-height:1.65}.iht-about .iht-callout a{color:#d9661a!important}.iht-about .cs-content ol.iht-steps{list-style:none!important;padding:0!important;margin:16px 0!important;display:grid!important;gap:12px;counter-reset:ihtstep}.iht-about .cs-content ol.iht-steps>li{position:relative!important;list-style:none!important;margin:0!important;padding:14px 18px 14px 62px!important;background:#fff!important;border-radius:12px!important;box-shadow:0 1px 3px rgba(15,24,49,.10)!important;color:#374151!important}.iht-about .cs-content ol.iht-steps>li::before{counter-increment:ihtstep!important;content:counter(ihtstep)!important;display:block!important;position:absolute!important;left:18px!important;top:14px!important;width:30px!important;height:30px!important;border-radius:50%!important;background:#F58220!important;color:#fff!important;font:700 14px/30px Inter,sans-serif!important;text-align:center!important}.iht-about .cs-content ol.iht-steps>li h3{margin:0 0 4px!important;font:600 16px/1.35 Inter,sans-serif!important;color:#0F1831!important}.iht-about .cs-content ol.iht-steps>li p{margin:0!important;font-size:14.5px!important;line-height:1.65!important;color:#374151!important}.iht-about .cs-content ol.iht-steps>li a{color:#d9661a!important}.iht-docs{display:grid;grid-template-columns:repeat(auto-fit,minmax(460px,1fr));gap:20px;margin:18px 0}.iht-about .iht-docs .iht-doc{background:#fff;border-radius:14px;overflow:hidden;box-shadow:0 4px 16px rgba(15,24,49,.10);display:grid;grid-template-columns:190px 1fr;min-height:240px}.iht-docs .iht-doc-img{background:#f3f4f6;overflow:hidden}.iht-docs .iht-doc-img img{width:100%;height:100%;object-fit:cover;object-position:top center;display:block}.iht-docs .iht-doc-body{padding:18px 20px}.iht-about .iht-docs .iht-doc h3{margin:0;font:700 18px/1.3 Inter,sans-serif;color:#0F1831!important}.iht-about .iht-docs .iht-doc .iht-doc-role{margin:4px 0 10px;color:#d9661a!important;font-weight:600;font-size:14px}.iht-about .iht-docs .iht-doc .iht-doc-body ul{margin:0 0 12px!important;padding-left:18px!important;display:block!important}.iht-about .iht-docs .iht-doc .iht-doc-body ul li{color:#374151!important;font-size:14px;line-height:1.6;list-style:disc!important;padding:0!important;margin:0 0 2px!important}.iht-about .iht-docs .iht-doc .iht-doc-body ul li::before{content:none!important}.iht-about .iht-docs .iht-doc-link{font-weight:600;color:#d9661a!important;text-decoration:underline}@media (max-width:640px){.iht-docs{grid-template-columns:1fr}.iht-about .iht-docs .iht-doc{grid-template-columns:120px 1fr}}.iht-clinics{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,380px));justify-content:center;gap:18px;margin:18px auto}.iht-about .iht-clinic{background:#fff;border-radius:12px;padding:0;overflow:hidden;box-shadow:0 2px 10px rgba(15,24,49,.08);border-top:4px solid #0F1831}.iht-clinic-info{padding:14px 20px 18px}.iht-clinics-row{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px;margin:18px 0}.iht-about .iht-clinics-row .iht-clinic-mini{background:#fff;border-radius:12px;padding:18px;border-top:4px solid #F58220;box-shadow:0 2px 10px rgba(15,24,49,.08);display:flex;flex-direction:column}.iht-about .iht-clinics-row .iht-clinic-mini h3{margin:0 0 8px;font:700 17px/1.3 Inter,sans-serif;color:#0F1831!important}.iht-about .iht-clinics-row .iht-clinic-mini h3 span{display:block;font-size:14px;font-weight:600;color:#d9661a}.iht-about .iht-clinics-row .iht-clinic-mini .iht-clinic-btn{align-self:flex-start}.iht-about .iht-clinics-row .iht-clinic-mini p{margin:0 0 14px;font-size:14px;line-height:1.55;color:#374151!important;flex:1}@media (max-width:980px){.iht-clinics-row{grid-template-columns:repeat(2,minmax(0,1fr))}}@media (max-width:560px){.iht-clinics-row{grid-template-columns:1fr}}.iht-clinics--one{grid-template-columns:1fr!important}.iht-about .iht-clinics--one .iht-clinic{display:grid;grid-template-columns:340px minmax(0,1fr);align-items:stretch;max-width:860px}.iht-clinics--one .iht-clinic-img{aspect-ratio:auto;height:100%;min-height:210px}.iht-clinics--one .iht-clinic-info{padding:18px 24px}@media (max-width:760px){.iht-about .iht-clinics--one .iht-clinic{grid-template-columns:1fr}}.iht-clinic-img{margin:0;aspect-ratio:16/9;overflow:hidden;background:#f3f4f6}.iht-clinic-img img{width:100%;height:100%;object-fit:cover;display:block;border-radius:0!important;box-shadow:none!important}.iht-about .iht-clinic h3{margin:0 0 8px;font:700 16px/1.3 Inter,sans-serif;color:#0F1831!important}.iht-about .iht-clinic h3 span{display:block;font-weight:600;font-size:14px;color:#d9661a}.iht-about .iht-clinics .iht-clinic p{margin:0 0 4px;font-size:14px;line-height:1.5;color:#374151!important}.iht-about .iht-clinic a{color:#0F1831!important}.iht-about .iht-clinic-near{color:#6b7280!important;font-size:13.5px!important}.iht-about a.iht-clinic-btn{display:inline-block;margin-top:8px;padding:8px 16px;border-radius:999px;background:#F58220;color:#fff!important;font-weight:600;font-size:14px;text-decoration:none}@media (max-width:980px){.iht-cards,.iht-cards--3{grid-template-columns:1fr}}.iht-about .iht-intro .iht-quick{background:#fff;border-left:5px solid #F58220;border-radius:12px;padding:18px 22px;margin:0 0 16px;box-shadow:0 2px 10px rgba(15,24,49,.10)}.iht-about .iht-intro .iht-quick-label{display:inline-block;margin:0 0 6px;font:700 12px/1 Inter,sans-serif;letter-spacing:.08em;text-transform:uppercase;color:#d9661a}.iht-about .iht-intro .iht-quick p{margin:0;color:#0F1831!important;font-size:16px;line-height:1.7}.iht-about .iht-intro .cs-text{font-size:15.5px;line-height:1.75}.iht-norwood{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:14px;margin:18px 0}.iht-about .iht-norwood .iht-nw{background:#fff;border-radius:12px;padding:14px 10px 16px;text-align:center;box-shadow:0 2px 10px rgba(15,24,49,.08);border-bottom:4px solid #F58220}.iht-norwood .iht-nw img{height:110px;width:auto;margin:0 auto 8px;display:block;box-shadow:none!important;border-radius:0!important}.iht-about .iht-norwood .iht-nw h3{margin:0 0 4px;font:700 15px/1.3 Inter,sans-serif;color:#0F1831!important}.iht-about .iht-norwood .iht-nw p{margin:0 0 6px;font-size:13px;line-height:1.4;color:#4b5563!important}.iht-about .iht-norwood .iht-nw span{display:inline-block;font:700 13.5px/1.3 Inter,sans-serif;color:#d9661a}@media (max-width:980px){.iht-norwood{grid-template-columns:repeat(3,minmax(0,1fr))}}@media (max-width:560px){.iht-norwood{grid-template-columns:repeat(2,minmax(0,1fr))}}.iht-cta-text a{color:#fff!important;text-decoration:underline;text-underline-offset:2px}.celeb-story .iht-img-ph{background:#fff7ea}</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="iht-about">

  <div class="brand-accent" aria-hidden="true"></div>

<section class="page-hero" role="banner" aria-label="FUE and Bio-FUE™ Hair Transplant in Ludhiana banner">
  <div class="container wrap">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= base_url() ?>">Home</a>
      <span class="sep">›</span>
      <a href="<?= base_url('hair-transplant-in-ludhiana') ?>">Hair Transplant in Ludhiana</a>
      <span class="sep">›</span>
      <span aria-current="page">FUE and Bio-FUE™ Hair Transplant in Ludhiana</span>
    </nav>

    <h1 class="page-title">FUE and Bio-FUE™ Hair Transplant in Ludhiana</h1>
    <p class="page-sub">Follicle-by-follicle hair transplant at IHT Ludhiana, with the option of IHT's trademarked Bio-FUE™.</p>
    <?= $this->include('partials/hero-consult-cta') ?>
  </div>
</section>

<section class="internal-grey iht-intro">
  <div class="container">
    <div class="cs-wrap">
      <div class="cs-content">
        <div class="iht-quick"><span class="iht-quick-label">Quick answer</span><p>At IHT Ludhiana, hair transplants are done with FUE, where follicles are removed one at a time, or with Bio-FUE™, IHT's trademarked approach that adds growth factor support for the grafts. Unshaven FUE is an option for some patients. The surgeon recommends the technique after examining your scalp and donor area.</p></div>
        <p class="cs-text">
          For NRI patients visiting Punjab, FUE and Bio-FUE fit well into a short trip, because the procedure is done in a day and follow-ups can be done by video after you fly home. Patients come from across Punjab and the Tricity, including <a href="<?= base_url('hair-transplant-in-jalandhar') ?>">Jalandhar</a>, <a href="<?= base_url('hair-transplant-in-amritsar') ?>">Amritsar</a> and <a href="<?= base_url('hair-transplant-in-chandigarh') ?>">Chandigarh</a>, as well as many NRIs visiting family in Punjab.
        </p>
      </div>
    </div>
  </div>
</section>

<section class="celeb-story-white">
  <div class="container">

    <h2 class="results-title">How does FUE work?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-img">
        <img loading="lazy" src="<?= base_url('assets/images/fue-hair-transplant-benefits.png') ?>" alt="FUE hair transplant: follicles extracted one at a time from the donor area">
      </div>
      <div class="cs-content">

        <p class="cs-text">
          FUE hair transplant in Ludhiana at IHT moves hair in its natural groups of one to four hairs, called follicular units. Of the hair transplant techniques IHT Ludhiana offers, it is the one most patients have, because it suits most areas of the scalp and leaves no linear scar.
        </p>
        <ul class="feature-list">
          <li><strong>Extraction:</strong> follicles are removed one at a time from the back and sides of the head, where hair is genetically more resistant to thinning.</li>
          <li><strong>Implantation:</strong> each graft is placed into a tiny opening in the thinning area at the angle and direction of your natural hair.</li>
          <li><strong>Donor area:</strong> small dot-like marks are left that are hard to see once hair grows back.</li>
          <li><strong>Comfort:</strong> the procedure is done under local anaesthesia, and you go home the same day.</li>
        </ul>
        <p class="cs-text">
          More detail is on <a href="<?= base_url('fue-hair-transplant') ?>">FUE hair transplant</a>.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="results-section" id="results" aria-labelledby="resultsHeading">
  <div class="container">
    <h2 id="resultsHeading" class="results-title">FUE Hair Transplant Results for Ludhiana Patients</h2>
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

    <h2 class="results-title">What does Bio-FUE add?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Bio-FUE™ was developed by Dr Kapil Dua and Dr Aman Dua and is available at IHT Ludhiana. It keeps the same extraction and implantation as FUE and adds customised extraction tools and Bio-therapy, a growth factor support intended to protect the grafts and help them settle. The surgeon plans it case by case, often where donor hair is limited or grafts are placed among existing hair. More is on <a href="<?= base_url('bio-fue-hair-transplant') ?>">Bio-FUE hair transplant</a>.
        </p>
        <div class="iht-table-wrap" role="region" aria-label="Technique, Price per graft, Good to know" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Technique</th><th>Price per graft</th><th>Good to know</th></tr></thead>
            <tbody>
                <tr><td>FUE</td><td>₹40 to ₹70</td><td>Follicles removed one at a time; suits most candidates</td></tr>
                <tr><td>Bio-FUE™</td><td>₹40 to ₹90</td><td>FUE with customised tools and growth factor support; planned case by case</td></tr>
                <tr><td>Unshaven FUE</td><td>₹80 to ₹120</td><td>Done without shaving the whole head; usually for smaller graft counts</td></tr>
            </tbody>
          </table>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Which hair transplant technique is right for you?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <div class="iht-cards">
          <div class="iht-card"><h3>Your stage of hair loss</h3><p>Larger areas need more grafts, which affects technique and whether one or two sessions are planned.</p></div>
          <div class="iht-card"><h3>Your donor area</h3><p>Where donor hair is limited, careful graft handling matters more.</p></div>
          <div class="iht-card"><h3>How discreet you need it</h3><p>Unshaven FUE avoids shaving the whole head, usually for smaller procedures.</p></div>
          <div class="iht-card"><h3>Your budget</h3><p>Each technique is priced differently, and the technique and cost are discussed at your consultation.</p></div>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">What happens on the day?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <ol class="iht-steps">
          <li><h3>Final design</h3><p>The surgeon reviews your plan, marks the area to be treated and takes photographs.</p></li>
          <li><h3>Local anaesthesia</h3><p>A numbing gel is applied, then local anaesthetic. After a few minutes of stinging, you feel pressure rather than pain.</p></li>
          <li><h3>Extraction and implantation</h3><p>Grafts are taken from the donor area and placed into the thinning area. A hair transplant typically takes 4 to 8 hours, with breaks.</p></li>
          <li><h3>Going home</h3><p>You receive aftercare instructions and go home the same day.</p></li>
        </ol>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Hair transplant recovery timeline for Ludhiana patients</h2>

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

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Why patients choose IHT Ludhiana</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <div class="iht-cards iht-cards--3">
          <div class="iht-card"><h3>Doctor-led planning</h3><p>Every plan starts with a doctor's diagnosis, and your hairline and graft plan are made by the surgeon.</p></div>
          <div class="iht-card"><h3>Bio-FUE™ available</h3><p>IHT's trademarked technique, developed by Dr Kapil Dua and Dr Aman Dua, is planned where it suits you.</p></div>
          <div class="iht-card"><h3>Clear cost guidance</h3><p>You know the graft count, technique and what is included before you decide.</p></div>
          <div class="iht-card"><h3>Donor area protected</h3><p>Grafts are planned over your lifetime, not just for one session, to avoid over-harvesting.</p></div>
          <div class="iht-card"><h3>Open seven days</h3><p>The Ludhiana clinics are open Monday to Sunday, so consultations and procedures fit around work.</p></div>
          <div class="iht-card"><h3>Follow-up by video</h3><p>Progress reviews over the following year can be done by video if you live far away.</p></div>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Visiting IHT Ludhiana</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Your consultation and procedure take place at one of IHT's two Ludhiana clinics, at 51-E, Sarabha Nagar (opposite Kipps Market) or 60, Canal Road, South City. Both are open Monday to Sunday, 10:30 am to 6:30 pm, so you can choose the one closer to home. Hair transplant at IHT starts from ₹50,000; costs by graft count are on <a href="<?= base_url('hair-transplant-in-ludhiana/cost') ?>">hair transplant cost in Ludhiana</a>, and no-cost EMI is available.
        </p>
        <div class="iht-clinics">
          <article class="iht-clinic">
            <div class="iht-clinic-img"><img loading="lazy" src="<?= base_url('assets/images/clinic-ludhiana-sarabha-nagar.webp') ?>" alt="Reception at IHT Clinic, Ludhiana, Sarabha Nagar" width="1200" height="900"></div>
            <div class="iht-clinic-info">
              <h3>IHT Clinic, Ludhiana <span>Sarabha Nagar</span></h3>
              <p><strong>Address:</strong> 51-E, Sarabha Nagar, opposite Kipps Market, Ludhiana 141001</p>
              <p><strong>Hours:</strong> Monday to Sunday, 10:30 am to 6:30 pm</p>
              <p><strong>Phone:</strong> <a href="tel:+919780983427">+91 97809 83427</a></p>
              <p class="iht-clinic-near">Central Ludhiana, opposite Kipps Market</p>
              <a class="iht-clinic-btn" href="https://maps.app.goo.gl/YVDA7hQoYqQEeLEt7" target="_blank" rel="noopener">Get directions</a>
            </div>
          </article>
          <article class="iht-clinic">
            <div class="iht-clinic-img"><img loading="lazy" src="<?= base_url('assets/images/clinic-ludhiana-south-city.webp') ?>" alt="Reception at IHT Clinic, Ludhiana, South City" width="1200" height="900"></div>
            <div class="iht-clinic-info">
              <h3>IHT Clinic, Ludhiana <span>South City</span></h3>
              <p><strong>Address:</strong> 60, Canal Road, South End, Aggar Nagar, Ludhiana</p>
              <p><strong>Hours:</strong> Monday to Sunday, 10:30 am to 6:30 pm</p>
              <p><strong>Phone:</strong> <a href="tel:+919780983427">+91 97809 83427</a></p>
              <p class="iht-clinic-near">On Canal Road, South City</p>
              <a class="iht-clinic-btn" href="https://maps.app.goo.gl/dm1sDLoYsLvfBfKB8" target="_blank" rel="noopener">Get directions</a>
            </div>
          </article>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Risks and side effects of an FUE hair transplant</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Like any surgical procedure, an FUE hair transplant comes with expected healing responses and a small number of uncommon complications. Most side effects are mild, temporary and settle on their own within the first few weeks. Knowing what is normal in advance makes recovery far less worrying.
        </p>
        <div class="iht-cards iht-cards--3">
          <div class="iht-card"><h3>Swelling</h3><p>Caused by the anaesthetic fluid. It usually builds over the first two days, can move down to the forehead, and clears within seven to ten days.</p></div>
          <div class="iht-card"><h3>Redness and tenderness</h3><p>The donor and recipient areas look red and feel tender at first. Redness in the recipient area usually fades within two to four weeks.</p></div>
          <div class="iht-card"><h3>Itching and scabs</h3><p>Itching is common in the first week as tiny wounds close. Do not scratch; the prescribed saline spray helps. Small scabs usually shed within ten to fourteen days.</p></div>
          <div class="iht-card"><h3>Temporary numbness</h3><p>Reduced sensation at the donor or recipient area usually returns within a few weeks to three months as small nerves recover.</p></div>
          <div class="iht-card"><h3>Shock loss</h3><p>Temporary shedding of transplanted or nearby hair two to six weeks after surgery. The follicles stay in place, and new hair grows back over the following months.</p></div>
          <div class="iht-card"><h3>Folliculitis</h3><p>Small pimple-like bumps can appear as new hairs push through, usually four to eight weeks after surgery. Most settle on their own; persistent cases are treated by the doctor.</p></div>
        </div>
        <div class="iht-callout">Infection, visible donor scarring and poor graft growth are uncommon when a transplant is properly planned, done in a sterile setting and led by a qualified surgeon. Visible donor thinning is usually the result of over-harvesting, which is why IHT plans grafts over your lifetime rather than one session.</div>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Hair transplant aftercare for Ludhiana patients</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          The first week after surgery is the most important for graft stability. You will receive written instructions before you leave, and the team is available for questions during recovery.
        </p>
        <div class="iht-cards">
          <div class="iht-card"><h3>Do</h3><p>Follow the prescribed wash routine and saline spray; sleep with your head slightly elevated for the first nights; take medicines as prescribed; eat a balanced diet rich in protein, fruit and vegetables, and drink plenty of water.</p></div>
          <div class="iht-card"><h3>Avoid</h3><p>Touching, scratching or rubbing the grafts; exercise, heavy sweating, smoking and alcohol in the first week; tight caps; direct sun on the scalp; and gym or swimming for about three weeks, as advised.</p></div>
        </div>
        <p class="cs-text">
          After the first month, most surface healing is complete. Light activity can usually resume, but avoid aggressive styling, chemical treatments and heat on the scalp until your doctor advises otherwise.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Treatments that protect your hair after a transplant</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          A transplant restores hair where it has been lost, but pattern hair loss can continue in the native hair around it. Medical treatment helps protect that hair, so the result stays natural as you age. Your doctor may recommend:
        </p>
        <div class="iht-cards">
          <div class="iht-card"><h3><a href="<?= base_url('minoxidil-for-hair-loss') ?>">Minoxidil</a></h3><p>Helps prolong the growth phase of hair and is used by men and women.</p></div>
          <div class="iht-card"><h3><a href="<?= base_url('finasteride-for-hair-loss') ?>">Finasteride</a></h3><p>A prescription tablet for men that lowers DHT and slows pattern hair loss.</p></div>
          <div class="iht-card"><h3><a href="<?= base_url('prp-hair-treatment') ?>">PRP hair treatment</a></h3><p>Platelet-rich plasma from your own blood, given in sessions to support weak follicles.</p></div>
          <div class="iht-card"><h3><a href="<?= base_url('gfc-hair-treatment') ?>">GFC hair treatment</a></h3><p>A growth factor concentrate from your blood, used alone or alongside a transplant.</p></div>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">How many grafts do you need for a hair transplant in Ludhiana?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Graft numbers depend on your stage of hair loss, the area to be covered, your hair characteristics and the strength of your donor area. The ranges below are commonly used totals for a complete restoration; larger totals are often planned across two sessions, and your own number is worked out at your consultation.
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

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">How to choose an FUE hair transplant surgeon in Ludhiana</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          The person who plans and performs your surgery affects your result more than any single technique. Before you book anywhere, ask:
        </p>
        <ul class="feature-list">
          <li><strong>Who examines me, designs my hairline and extracts the grafts?</strong> The International Society of Hair Restoration Surgery (ISHRS) states that diagnosis, surgical planning, donor harvesting and recipient incisions should be performed by a licensed physician.</li>
          <li><strong>How is my cost worked out?</strong> A per-graft explanation lets you compare clinics fairly.</li>
          <li><strong>How many grafts can my donor area give over my lifetime?</strong> Over-harvesting in one session can leave visible thinning at the back of the head.</li>
          <li><strong>How will my long-term hair loss be managed?</strong> A plan for native hair protects your result.</li>
          <li><strong>Be cautious of</strong> scarless claims, guaranteed density, a final price over the phone or pressure to book the same day.</li>
        </ul>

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
    <p class="iht-cta-text">To book at IHT Ludhiana, <a href="<?= base_url('contact-us') ?>">book a consultation</a>.</p>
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
          <span>Is Bio-FUE better than FUE?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          It adds graft support on top of FUE. Whether it benefits you is decided by the surgeon after examining your scalp.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Do I have to shave my head?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Not always. Unshaven FUE may be possible for smaller procedures. Ask at your consultation.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Is a hair transplant painful?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          The part most people feel is the first few minutes of local anaesthetic injections, which sting briefly. Once the scalp is numb, you feel pressure and movement rather than pain. Afterwards, most people have mild soreness for a few days, managed with the painkillers the clinic prescribes.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>How long does the procedure take?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          A hair transplant typically takes 4 to 8 hours, depending on the number of grafts, the technique and the complexity of the hairline. It is done as a day procedure, so you go home the same day.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>How much time off work will I need?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Many patients with office jobs return within about one to two weeks, depending on how quickly redness and small crusts settle. Your surgeon advises on timing for your procedure.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Are the results permanent?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Follicles taken from a stable donor area usually keep growing long term, so transplanted hair is considered permanent. Native hair around it can still thin with age, which is why medicines are often advised to protect it.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Which Ludhiana clinic should I choose?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Either. Sarabha Nagar and South City both offer consultations, so you can pick the one closer to home. Ask the team which clinic your procedure will be done at.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Who will perform my procedure?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Your procedure is planned and performed by IHT's experienced hair transplant surgeons, under the clinical leadership of Dr Kapil Dua and Dr Aman Dua. The ISHRS states that diagnosis, surgical planning, donor harvesting and recipient incisions should be performed by a licensed physician, so it is worth asking any clinic who performs each step.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Will FUE leave a scar?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          FUE leaves tiny dot-like marks in the donor area rather than a linear scar, and these are usually hidden by the surrounding hair once healed.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Will the donor area look thin afterwards?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          When grafts are planned around your lifetime donor supply and taken evenly, the donor area usually looks natural once healed. Visible thinning at the back of the head is usually the result of over-harvesting in one session.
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

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Is EMI available?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Yes. No-cost EMI options are available through Bajaj Finance and other finance providers. See <a href="<?= base_url('hair-transplant-emi') ?>">hair transplant on EMI</a>.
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
      "@id": "https://indiahairtransplant.com/hair-transplant-in-ludhiana/fue#webpage",
      "url": "https://indiahairtransplant.com/hair-transplant-in-ludhiana/fue",
      "name": "FUE and Bio-FUE Hair Transplant in Ludhiana | IHT",
      "description": "FUE and Bio-FUE hair transplant at IHT Ludhiana: how the techniques differ, who they suit, what the day involves and cost from ₹50,000.",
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
          "name": "Hair Transplant in Ludhiana",
          "item": "https://indiahairtransplant.com/hair-transplant-in-ludhiana"
        },
        {
          "@type": "ListItem",
          "position": 3,
          "name": "FUE and Bio-FUE™ Hair Transplant in Ludhiana",
          "item": "https://indiahairtransplant.com/hair-transplant-in-ludhiana/fue"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "Is Bio-FUE better than FUE?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "It adds graft support on top of FUE. Whether it benefits you is decided by the surgeon after examining your scalp."
          }
        },
        {
          "@type": "Question",
          "name": "Do I have to shave my head?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Not always. Unshaven FUE may be possible for smaller procedures. Ask at your consultation."
          }
        },
        {
          "@type": "Question",
          "name": "Is a hair transplant painful?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "The part most people feel is the first few minutes of local anaesthetic injections, which sting briefly. Once the scalp is numb, you feel pressure and movement rather than pain. Afterwards, most people have mild soreness for a few days, managed with the painkillers the clinic prescribes."
          }
        },
        {
          "@type": "Question",
          "name": "How long does the procedure take?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "A hair transplant typically takes 4 to 8 hours, depending on the number of grafts, the technique and the complexity of the hairline. It is done as a day procedure, so you go home the same day."
          }
        },
        {
          "@type": "Question",
          "name": "How much time off work will I need?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Many patients with office jobs return within about one to two weeks, depending on how quickly redness and small crusts settle. Your surgeon advises on timing for your procedure."
          }
        },
        {
          "@type": "Question",
          "name": "Are the results permanent?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Follicles taken from a stable donor area usually keep growing long term, so transplanted hair is considered permanent. Native hair around it can still thin with age, which is why medicines are often advised to protect it."
          }
        },
        {
          "@type": "Question",
          "name": "Which Ludhiana clinic should I choose?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Either. Sarabha Nagar and South City both offer consultations, so you can pick the one closer to home. Ask the team which clinic your procedure will be done at."
          }
        },
        {
          "@type": "Question",
          "name": "Who will perform my procedure?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Your procedure is planned and performed by IHT's experienced hair transplant surgeons, under the clinical leadership of Dr Kapil Dua and Dr Aman Dua. The ISHRS states that diagnosis, surgical planning, donor harvesting and recipient incisions should be performed by a licensed physician, so it is worth asking any clinic who performs each step."
          }
        },
        {
          "@type": "Question",
          "name": "Will FUE leave a scar?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "FUE leaves tiny dot-like marks in the donor area rather than a linear scar, and these are usually hidden by the surrounding hair once healed."
          }
        },
        {
          "@type": "Question",
          "name": "Will the donor area look thin afterwards?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "When grafts are planned around your lifetime donor supply and taken evenly, the donor area usually looks natural once healed. Visible thinning at the back of the head is usually the result of over-harvesting in one session."
          }
        },
        {
          "@type": "Question",
          "name": "When will I see the final result?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "New growth usually begins around three to four months after surgery. The hairline and mid-scalp mature in 9 to 12 months, and the crown can take up to 12 months."
          }
        },
        {
          "@type": "Question",
          "name": "Is EMI available?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. No-cost EMI options are available through Bajaj Finance and other finance providers. See hair transplant on EMI."
          }
        }
      ]
    }
  ]
}
</script>

<?= $this->endSection() ?>
