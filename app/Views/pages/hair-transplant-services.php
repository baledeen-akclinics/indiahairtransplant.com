<?= $this->extend('layouts/app') ?>

<?= $this->section('styles') ?>
<style>.iht-about .internal-grey .cs-text a,.iht-about .internal-grey .feature-list a,.iht-about .celeb-story .cs-text a,.iht-about .celeb-story .feature-list a{color:#fff!important;text-decoration:underline;text-underline-offset:2px}.iht-steps{list-style:none;margin:14px 0 0;padding:0;display:grid;gap:12px;counter-reset:ihtstep}.iht-steps li{position:relative;margin:0;padding:14px 18px 14px 62px;background:#fff;border-radius:12px;box-shadow:0 1px 3px rgba(15,24,49,.10)}.iht-steps li::before{counter-increment:ihtstep;content:counter(ihtstep);position:absolute;left:18px;top:14px;width:30px;height:30px;border-radius:50%;background:var(--cta,#f39c12);color:#fff;font:700 14px/30px Inter,sans-serif;text-align:center}.iht-steps--plain li{padding-left:18px;border-left:4px solid var(--cta,#f39c12)}.iht-steps--plain li::before{content:none}.iht-steps h3{margin:0 0 4px;font:600 16px/1.35 Inter,sans-serif;color:#0F1831}.iht-steps p{margin:0;font-size:14.5px;line-height:1.65;color:#374151}@media (min-width:981px){.iht-about .cs-wrap:has(.iht-steps){align-items:start}}.iht-about .iht-steps{padding:0!important;margin-left:0!important}.iht-about .iht-steps--plain li{padding:14px 18px!important}.iht-about .iht-steps li{list-style:none!important}.iht-about .iht-steps h3{color:#0F1831!important}.iht-video{position:relative;width:100%;aspect-ratio:16/9;border-radius:12px;overflow:hidden;margin:0;background:#000;box-shadow:0 10px 30px rgba(0,0,0,.18)}.iht-video-sec .cs-wrap{display:grid!important;grid-template-columns:minmax(0,1.15fr) minmax(0,1fr)!important;gap:36px!important;align-items:center!important;max-width:1180px;margin-left:auto;margin-right:auto}.iht-video-sec .iht-video-col{width:100%}.iht-video-sec .cs-content{max-width:none!important;margin:0!important}.iht-video-sec .cs-content ul{display:block!important;columns:1!important;grid-template-columns:1fr!important}@media (max-width:980px){.iht-video-sec .cs-wrap{grid-template-columns:1fr!important;gap:18px!important}}.iht-video iframe{position:absolute;inset:0;width:100%;height:100%;border:0}@media (max-width:700px){.iht-about .iht-cost-table{min-width:0}.iht-about .iht-cost-table thead th,.iht-about .iht-cost-table tbody td{padding:10px 8px;font-size:13px}}.iht-img-ph{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;width:100%;max-height:520px;padding:20px;border:2px dashed #F58220;border-radius:12px;background:#fff7ea;color:#0F1831;text-align:center;font:500 14px/1.4 Inter,sans-serif}.iht-img-ph strong{color:#cc7a06;font-size:15px}.iht-img-ph em{font-style:normal;color:#4b5563;font-size:13px;max-width:320px}.iht-img-wide{margin:0 0 18px}.iht-img-wide .iht-img-ph{max-height:none}.iht-cards{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px;margin:16px 0}.iht-cards--3{grid-template-columns:repeat(3,minmax(0,1fr))}.iht-about .iht-card{background:#fff;border-radius:12px;padding:18px 20px;border-top:4px solid #F58220;box-shadow:0 2px 10px rgba(15,24,49,.08)}.iht-about .iht-card h3{margin:0 0 6px;font:600 16.5px/1.35 Inter,sans-serif;color:#0F1831!important}.iht-about .iht-cards .iht-card p{margin:0;font-size:14.5px;line-height:1.65;color:#374151!important}.iht-about .iht-card a{color:#d9661a!important}.iht-about .iht-callout{margin:16px 0;padding:14px 18px;border-left:4px solid #F58220;border-radius:8px;background:#fff7ea;color:#0F1831!important;font-size:15px;line-height:1.65}.iht-about .iht-callout a{color:#d9661a!important}.iht-about .cs-content ol.iht-steps{list-style:none!important;padding:0!important;margin:16px 0!important;display:grid!important;gap:12px;counter-reset:ihtstep}.iht-about .cs-content ol.iht-steps>li{position:relative!important;list-style:none!important;margin:0!important;padding:14px 18px 14px 62px!important;background:#fff!important;border-radius:12px!important;box-shadow:0 1px 3px rgba(15,24,49,.10)!important;color:#374151!important}.iht-about .cs-content ol.iht-steps>li::before{counter-increment:ihtstep!important;content:counter(ihtstep)!important;display:block!important;position:absolute!important;left:18px!important;top:14px!important;width:30px!important;height:30px!important;border-radius:50%!important;background:#F58220!important;color:#fff!important;font:700 14px/30px Inter,sans-serif!important;text-align:center!important}.iht-about .cs-content ol.iht-steps>li h3{margin:0 0 4px!important;font:600 16px/1.35 Inter,sans-serif!important;color:#0F1831!important}.iht-about .cs-content ol.iht-steps>li p{margin:0!important;font-size:14.5px!important;line-height:1.65!important;color:#374151!important}.iht-about .cs-content ol.iht-steps>li a{color:#d9661a!important}.iht-docs{display:grid;grid-template-columns:repeat(auto-fit,minmax(460px,1fr));gap:20px;margin:18px 0}.iht-about .iht-docs .iht-doc{background:#fff;border-radius:14px;overflow:hidden;box-shadow:0 4px 16px rgba(15,24,49,.10);display:grid;grid-template-columns:190px 1fr;min-height:240px}.iht-docs .iht-doc-img{background:#f3f4f6;overflow:hidden}.iht-docs .iht-doc-img img{width:100%;height:100%;object-fit:cover;object-position:top center;display:block}.iht-docs .iht-doc-body{padding:18px 20px}.iht-about .iht-docs .iht-doc h3{margin:0;font:700 18px/1.3 Inter,sans-serif;color:#0F1831!important}.iht-about .iht-docs .iht-doc .iht-doc-role{margin:4px 0 10px;color:#d9661a!important;font-weight:600;font-size:14px}.iht-about .iht-docs .iht-doc .iht-doc-body ul{margin:0 0 12px!important;padding-left:18px!important;display:block!important}.iht-about .iht-docs .iht-doc .iht-doc-body ul li{color:#374151!important;font-size:14px;line-height:1.6;list-style:disc!important;padding:0!important;margin:0 0 2px!important}.iht-about .iht-docs .iht-doc .iht-doc-body ul li::before{content:none!important}.iht-about .iht-docs .iht-doc-link{font-weight:600;color:#d9661a!important;text-decoration:underline}@media (max-width:640px){.iht-docs{grid-template-columns:1fr}.iht-about .iht-docs .iht-doc{grid-template-columns:120px 1fr}}.iht-clinics{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,380px));justify-content:center;gap:18px;margin:18px auto}.iht-about .iht-clinic{background:#fff;border-radius:12px;padding:0;overflow:hidden;box-shadow:0 2px 10px rgba(15,24,49,.08);border-top:4px solid #0F1831}.iht-clinic-info{padding:14px 20px 18px}.iht-clinics-row{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px;margin:18px 0}.iht-about .iht-clinics-row .iht-clinic-mini{background:#fff;border-radius:12px;padding:18px;border-top:4px solid #F58220;box-shadow:0 2px 10px rgba(15,24,49,.08);display:flex;flex-direction:column}.iht-about .iht-clinics-row .iht-clinic-mini h3{margin:0 0 8px;font:700 17px/1.3 Inter,sans-serif;color:#0F1831!important}.iht-about .iht-clinics-row .iht-clinic-mini h3 span{display:block;font-size:14px;font-weight:600;color:#d9661a}.iht-about .iht-clinics-row .iht-clinic-mini .iht-clinic-btn{align-self:flex-start}.iht-about .iht-clinics-row .iht-clinic-mini p{margin:0 0 14px;font-size:14px;line-height:1.55;color:#374151!important;flex:1}@media (max-width:980px){.iht-clinics-row{grid-template-columns:repeat(2,minmax(0,1fr))}}@media (max-width:560px){.iht-clinics-row{grid-template-columns:1fr}}.iht-clinics--one{grid-template-columns:1fr!important}.iht-about .iht-clinics--one .iht-clinic{display:grid;grid-template-columns:340px minmax(0,1fr);align-items:stretch;max-width:860px}.iht-clinics--one .iht-clinic-img{aspect-ratio:auto;height:100%;min-height:210px}.iht-clinics--one .iht-clinic-info{padding:18px 24px}@media (max-width:760px){.iht-about .iht-clinics--one .iht-clinic{grid-template-columns:1fr}}.iht-clinic-img{margin:0;aspect-ratio:16/9;overflow:hidden;background:#f3f4f6}.iht-clinic-img img{width:100%;height:100%;object-fit:cover;display:block;border-radius:0!important;box-shadow:none!important}.iht-about .iht-clinic h3{margin:0 0 8px;font:700 16px/1.3 Inter,sans-serif;color:#0F1831!important}.iht-about .iht-clinic h3 span{display:block;font-weight:600;font-size:14px;color:#d9661a}.iht-about .iht-clinics .iht-clinic p{margin:0 0 4px;font-size:14px;line-height:1.5;color:#374151!important}.iht-about .iht-clinic a{color:#0F1831!important}.iht-about .iht-clinic-near{color:#6b7280!important;font-size:13.5px!important}.iht-about a.iht-clinic-btn{display:inline-block;margin-top:8px;padding:8px 16px;border-radius:999px;background:#F58220;color:#fff!important;font-weight:600;font-size:14px;text-decoration:none}@media (max-width:980px){.iht-cards,.iht-cards--3{grid-template-columns:1fr}}.iht-about .iht-intro .iht-quick{background:#fff;border-left:5px solid #F58220;border-radius:12px;padding:18px 22px;margin:0 0 16px;box-shadow:0 2px 10px rgba(15,24,49,.10)}.iht-about .iht-intro .iht-quick-label{display:inline-block;margin:0 0 6px;font:700 12px/1 Inter,sans-serif;letter-spacing:.08em;text-transform:uppercase;color:#d9661a}.iht-about .iht-intro .iht-quick p{margin:0;color:#0F1831!important;font-size:16px;line-height:1.7}.iht-about .iht-intro .cs-text{font-size:15.5px;line-height:1.75}.iht-norwood{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:14px;margin:18px 0}.iht-about .iht-norwood .iht-nw{background:#fff;border-radius:12px;padding:14px 10px 16px;text-align:center;box-shadow:0 2px 10px rgba(15,24,49,.08);border-bottom:4px solid #F58220}.iht-norwood .iht-nw img{height:110px;width:auto;margin:0 auto 8px;display:block;box-shadow:none!important;border-radius:0!important}.iht-about .iht-norwood .iht-nw h3{margin:0 0 4px;font:700 15px/1.3 Inter,sans-serif;color:#0F1831!important}.iht-about .iht-norwood .iht-nw p{margin:0 0 6px;font-size:13px;line-height:1.4;color:#4b5563!important}.iht-about .iht-norwood .iht-nw span{display:inline-block;font:700 13.5px/1.3 Inter,sans-serif;color:#d9661a}@media (max-width:980px){.iht-norwood{grid-template-columns:repeat(3,minmax(0,1fr))}}@media (max-width:560px){.iht-norwood{grid-template-columns:repeat(2,minmax(0,1fr))}}.iht-cta-text a{color:#fff!important;text-decoration:underline;text-underline-offset:2px}.celeb-story .iht-img-ph{background:#fff7ea}</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="iht-about">

  <div class="brand-accent" aria-hidden="true"></div>

<section class="page-hero" role="banner" aria-label="Hair Transplant and Hair Loss Treatments at IHT banner">
  <div class="container wrap">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= base_url() ?>">Home</a>
      <span class="sep">›</span>
      <span aria-current="page">Hair Transplant and Hair Loss Treatments at IHT</span>
    </nav>

    <h1 class="page-title">Hair Transplant and Hair Loss Treatments at IHT</h1>
    <p class="page-sub">Surgical and non-surgical hair restoration, planned by doctors around the cause and stage of your hair loss.</p>
    <?= $this->include('partials/hero-consult-cta') ?>
  </div>
</section>

<section class="internal-grey iht-intro">
  <div class="container">
    <div class="cs-wrap">
      <div class="cs-content">
        <div class="iht-quick"><span class="iht-quick-label">Quick answer</span><p>IHT Clinic® offers surgical hair restoration for the scalp, beard, moustache, eyebrows and body, using FUE, Bio-FUE™ and unshaven FUE, alongside non-surgical treatments such as PRP, GFC, low-level laser therapy and medicines. A doctor examines your scalp first and recommends the option, or combination, that suits your stage of hair loss.</p></div>
        <p class="cs-text">
          Hair loss has many causes, and the right treatment depends on which one you have. Some people need a transplant, some need medical treatment to protect the hair they still have, and many benefit from both. At IHT, every plan starts with a doctor's diagnosis, and treatment ranges from FUE and Bio-FUE™ hair transplants to PRP, GFC and prescribed medicines, often combined for a longer-lasting result.
        </p>
      </div>
    </div>
  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Hair transplant procedures in India</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Every transplant moves healthy follicles from a donor area, usually the back and sides of the scalp, to where hair is thin or missing. The area being treated decides how the surgeon plans the design, the graft count and the angle of each graft.
        </p>
        <div class="iht-cards iht-cards--3">
          <div class="iht-card"><h3><a href="<?= base_url('male-hair-transplant') ?>">Hair transplant for men</a></h3><p>For a receding hairline, thinning crown or more advanced pattern baldness, planned around how your hair loss is likely to progress.</p></div>
          <div class="iht-card"><h3><a href="<?= base_url('female-hair-transplant') ?>">Hair transplant for women</a></h3><p>For a widening parting or thinning over the top of the scalp, once the cause of hair loss has been diagnosed.</p></div>
          <div class="iht-card"><h3><a href="<?= base_url('crown-hair-transplant') ?>">Crown hair transplant</a></h3><p>For thinning at the top back of the head, where the natural swirl needs careful graft direction.</p></div>
          <div class="iht-card"><h3><a href="<?= base_url('hairline-hair-transplant') ?>">Hairline hair transplant</a></h3><p>For a receding or uneven front hairline, designed to suit your face and age.</p></div>
          <div class="iht-card"><h3><a href="<?= base_url('beard-transplant') ?>">Beard transplant</a></h3><p>For patchy or uneven beard growth, or gaps left by scarring.</p></div>
          <div class="iht-card"><h3><a href="<?= base_url('eyebrow-hair-transplant') ?>">Eyebrow transplant</a></h3><p>For thin, over-plucked or scarred eyebrows that do not grow back.</p></div>
        </div>
        <p class="cs-text">
          Other procedures include <a href="<?= base_url('moustache-transplant') ?>">moustache transplant</a>, <a href="<?= base_url('temple-hair-transplant') ?>">temple hair transplant</a>, <a href="<?= base_url('hair-transplant-repair') ?>">hair transplant repair</a> for patients unhappy with an earlier transplant, and <a href="<?= base_url('body-hair-transplant') ?>">body hair transplant</a> when the scalp donor area alone is not enough.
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

    <h2 class="results-title">Techniques used at IHT</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          The technique is the method used to remove and place the grafts. The surgeon chooses it after looking at your donor area, the number of grafts you need and whether you want to avoid shaving your head.
        </p>
        <div class="iht-table-wrap" role="region" aria-label="Technique, How it works, Often chosen when" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Technique</th><th>How it works</th><th>Often chosen when</th></tr></thead>
            <tbody>
                <tr><td><a href="<?= base_url('fue-hair-transplant') ?>">FUE</a></td><td>Follicles are removed one at a time, leaving tiny dot-like marks</td><td>Most patients, for most areas of the scalp</td></tr>
                <tr><td><a href="<?= base_url('bio-fue-hair-transplant') ?>">Bio-FUE™</a></td><td>FUE with customised extraction tools and growth factor support for the grafts</td><td>Careful graft handling matters, planned case by case</td></tr>
                <tr><td><a href="<?= base_url('unshaven-hair-transplant') ?>">Unshaven FUE</a></td><td>Grafts are extracted and implanted without shaving the whole head</td><td>You want a discreet procedure, usually for smaller graft counts</td></tr>
                <tr><td><a href="<?= base_url('fut-hair-transplant') ?>">FUT</a></td><td>A strip of donor skin is removed and divided into grafts</td><td>Selected cases, after discussing the linear scar</td></tr>
            </tbody>
          </table>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Non-surgical hair loss treatments</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Not everyone needs surgery, and many people need treatment alongside it. Non-surgical options aim to slow hair loss and strengthen the hair you already have. They are often the first step for younger patients whose hair loss is still active, and they help protect native hair around a transplant.
        </p>
        <div class="iht-cards iht-cards--3">
          <div class="iht-card"><h3><a href="<?= base_url('prp-hair-treatment') ?>">PRP hair treatment</a></h3><p>A concentrate of your own platelets, injected into the scalp in sessions to support weak follicles.</p></div>
          <div class="iht-card"><h3><a href="<?= base_url('gfc-hair-treatment') ?>">GFC hair treatment</a></h3><p>A growth factor concentrate prepared from your blood and given in sessions.</p></div>
          <div class="iht-card"><h3><a href="<?= base_url('low-level-laser-therapy') ?>">Low-level laser therapy</a></h3><p>Red light therapy for early thinning, often combined with other treatment.</p></div>
          <div class="iht-card"><h3><a href="<?= base_url('minoxidil-for-hair-loss') ?>">Minoxidil</a></h3><p>A medicine that helps prolong the growth phase of hair, used by both men and women.</p></div>
          <div class="iht-card"><h3><a href="<?= base_url('finasteride-for-hair-loss') ?>">Finasteride</a></h3><p>A prescription tablet for men that lowers DHT, the hormone behind male pattern hair loss.</p></div>
          <div class="iht-card"><h3><a href="<?= base_url('dutasteride-for-hair-loss') ?>">Dutasteride</a></h3><p>A stronger DHT blocker, usually considered when finasteride has not worked well enough.</p></div>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="celeb-story">
  <div class="container">

    <h2 class="results-title">How do you know which option is right for you?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-img">
        <img loading="lazy" src="<?= base_url('assets/images/fue-hair-transplant-candidate.png') ?>" alt="Doctor assessing a patient's scalp before recommending hair loss treatment at IHT">
      </div>
      <div class="cs-content">

        <p class="cs-text">
          The right choice depends on the cause of your hair loss, how far it has progressed and whether it is still changing. At your consultation, the doctor works through four questions with you:
        </p>
        <ol class="iht-steps">
          <li><h3>What is causing your hair loss?</h3><p>Pattern hair loss, shedding after illness or stress, scalp conditions and hormonal causes all need different treatment. Understanding the cause of your <a href="<?= base_url('hair-loss') ?>">hair loss</a> always comes first.</p></li>
          <li><h3>Is your hair loss stable or still active?</h3><p>Active hair loss usually needs medical treatment before surgery, so a transplant is not placed into an area that will keep changing.</p></li>
          <li><h3>How strong is your donor area?</h3><p>Donor hair is limited. The doctor checks how many grafts can be taken safely over your lifetime, not just in one session.</p></li>
          <li><h3>What result is realistic for you?</h3><p>Your age, hair type and stage of hair loss decide what a transplant can achieve. The doctor explains this honestly before any plan is made.</p></li>
        </ol>
        <p class="cs-text">
          If you would like a first idea before you visit, try the <a href="<?= base_url('hair-loss-assessment') ?>">online hair loss assessment</a>. Hair transplant at IHT starts from ₹50,000, and the <a href="<?= base_url('hair-transplant-cost-calculator') ?>">graft calculator</a> gives an estimate by stage of hair loss.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Hair loss conditions treated at IHT</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Choosing the right treatment starts with the right diagnosis. IHT's doctors assess and treat the full range of hair and scalp conditions, including:
        </p>
        <div class="iht-cards iht-cards--3">
          <div class="iht-card"><h3><a href="<?= base_url('androgenetic-alopecia') ?>">Androgenetic alopecia</a></h3><p>Male and female pattern hair loss, the most common reason people consider a transplant.</p></div>
          <div class="iht-card"><h3><a href="<?= base_url('alopecia-areata') ?>">Alopecia areata</a></h3><p>Patchy hair loss caused by the immune system, treated medically rather than with surgery.</p></div>
          <div class="iht-card"><h3><a href="<?= base_url('telogen-effluvium') ?>">Telogen effluvium</a></h3><p>Temporary shedding after illness, stress or other triggers, which usually recovers once the cause is treated.</p></div>
          <div class="iht-card"><h3><a href="<?= base_url('traction-alopecia') ?>">Traction alopecia</a></h3><p>Hair loss from long-term pulling, for example from tight hairstyles.</p></div>
          <div class="iht-card"><h3><a href="<?= base_url('cicatricial-alopecia') ?>">Scarring alopecia</a></h3><p>Conditions that damage follicles permanently and need diagnosis before any treatment is planned.</p></div>
          <div class="iht-card"><h3><a href="<?= base_url('seborrheic-dermatitis') ?>">Scalp conditions</a></h3><p>Dandruff, seborrheic dermatitis, psoriasis and folliculitis, which are treated before any surgery.</p></div>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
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

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">How IHT keeps your procedure safe</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          A hair transplant uses your own follicles, so there is no risk of rejection, and the work is done in the superficial layers of the scalp. Safety comes from careful planning before surgery and a controlled environment on the day.
        </p>
        <ol class="iht-steps">
          <li><h3>Medical history review</h3><p>Conditions such as diabetes, blood pressure or thyroid disorders are identified, because they can affect healing.</p></li>
          <li><h3>Medication review</h3><p>Blood thinners, supplements and other medicines that increase bleeding are reviewed and paused where needed.</p></li>
          <li><h3>Donor and scalp assessment</h3><p>The donor area is checked for safe density, and the scalp is examined for infection, inflammation or other conditions.</p></li>
          <li><h3>Sterile procedure room</h3><p>Surgery is done in an OT-grade sterile setup, with controlled graft handling to protect graft survival.</p></li>
        </ol>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">How to choose a hair transplant clinic</h2>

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

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Where you can have these treatments</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          IHT treats patients from its clinics in Delhi, Ludhiana and Bangalore, all open Monday to Sunday, 10:30 am to 6:30 pm. You can start with a video consultation and visit the clinic that suits you for the procedure.
        </p>
        <div class="iht-clinics-row">
          <article class="iht-clinic-mini">
            <h3>Delhi <span>Greater Kailash-I</span></h3>
            <p>M-20, Greater Kailash-I, near M Block Market, New Delhi 110048</p>
            <a class="iht-clinic-btn" href="https://www.google.com/maps/dir//AK+Clinics+-+Hair+Transplant+Delhi+-+Best+Hair+Transplant+Clinic+In+Delhi+NCR+M+20,+Hansraj+Gupta+Rd,+near+M+Block+Market,+Greater+Kailash-1,+M+Block,+Greater+Kailash+I,+Greater+Kailash+New+Delhi,+Delhi+110048/@28.5493619,77.2347296,14z/data=!4m5!4m4!1m0!1m2!1m1!1s0x391a83c5cd3f06e9:0x86a558e406078cfd" target="_blank" rel="noopener">Get directions</a>
          </article>
          <article class="iht-clinic-mini">
            <h3>Ludhiana <span>Sarabha Nagar</span></h3>
            <p>51-E, Sarabha Nagar, opposite Kipps Market, Ludhiana 141001</p>
            <a class="iht-clinic-btn" href="https://maps.app.goo.gl/YVDA7hQoYqQEeLEt7" target="_blank" rel="noopener">Get directions</a>
          </article>
          <article class="iht-clinic-mini">
            <h3>Ludhiana <span>South City</span></h3>
            <p>60, Canal Road, South End, Aggar Nagar, Ludhiana</p>
            <a class="iht-clinic-btn" href="https://maps.app.goo.gl/dm1sDLoYsLvfBfKB8" target="_blank" rel="noopener">Get directions</a>
          </article>
          <article class="iht-clinic-mini">
            <h3>Bangalore <span>Indiranagar</span></h3>
            <p>149, 10th Cross Road, Indiranagar, Bangalore</p>
            <a class="iht-clinic-btn" href="https://maps.app.goo.gl/qgX83P9UfZ3YUXfo9" target="_blank" rel="noopener">Get directions</a>
          </article>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="iht-cta-strip">
  <div class="container iht-cta-wrap">
    <p class="iht-cta-text">To find out which option suits you, <a href="<?= base_url('contact-us') ?>">book a consultation</a> with IHT Clinic.</p>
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
          <span>Do I need a hair transplant or medicines first?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          It depends on your stage of hair loss and whether it is still active. Many younger patients start with medicines or PRP to protect their existing hair, and a transplant is planned once the pattern is clearer.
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
          <span>Can treatments be combined?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Yes. Medicines, PRP or GFC are often used alongside a transplant to protect the non-transplanted hair, which helps the result look natural for longer.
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
          <span>Is EMI available?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Yes. No-cost EMI options are available through Bajaj Finance and other finance providers. See <a href="<?= base_url('hair-transplant-emi') ?>">hair transplant on EMI</a>.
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
          <span>Where can I have this treatment?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          IHT treats patients from its clinics in Delhi, Ludhiana and Bangalore, all open Monday to Sunday, 10:30 am to 6:30 pm. When you book, the team confirms the doctor and dates available at the clinic you choose.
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
      "@id": "https://indiahairtransplant.com/hair-transplant-services#webpage",
      "url": "https://indiahairtransplant.com/hair-transplant-services",
      "name": "Hair Transplant and Hair Loss Treatments | IHT",
      "description": "Every hair transplant procedure, technique and hair loss treatment at IHT in one place, from FUE and Bio-FUE to PRP, GFC and medicines.",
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
          "name": "Hair Transplant and Hair Loss Treatments at IHT",
          "item": "https://indiahairtransplant.com/hair-transplant-services"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "Do I need a hair transplant or medicines first?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "It depends on your stage of hair loss and whether it is still active. Many younger patients start with medicines or PRP to protect their existing hair, and a transplant is planned once the pattern is clearer."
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
          "name": "Can treatments be combined?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. Medicines, PRP or GFC are often used alongside a transplant to protect the non-transplanted hair, which helps the result look natural for longer."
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
          "name": "Is EMI available?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. No-cost EMI options are available through Bajaj Finance and other finance providers. See hair transplant on EMI."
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
          "name": "Where can I have this treatment?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "IHT treats patients from its clinics in Delhi, Ludhiana and Bangalore, all open Monday to Sunday, 10:30 am to 6:30 pm. When you book, the team confirms the doctor and dates available at the clinic you choose."
          }
        }
      ]
    }
  ]
}
</script>

<?= $this->endSection() ?>
