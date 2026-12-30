<?= $this->extend('layouts/app') ?>

<?= $this->section('styles') ?>
<style>.iht-about .internal-grey .cs-text a,.iht-about .internal-grey .feature-list a,.iht-about .celeb-story .cs-text a,.iht-about .celeb-story .feature-list a{color:#fff!important;text-decoration:underline;text-underline-offset:2px}.iht-steps{list-style:none;margin:14px 0 0;padding:0;display:grid;gap:12px;counter-reset:ihtstep}.iht-steps li{position:relative;margin:0;padding:14px 18px 14px 62px;background:#fff;border-radius:12px;box-shadow:0 1px 3px rgba(15,24,49,.10)}.iht-steps li::before{counter-increment:ihtstep;content:counter(ihtstep);position:absolute;left:18px;top:14px;width:30px;height:30px;border-radius:50%;background:var(--cta,#f39c12);color:#fff;font:700 14px/30px Inter,sans-serif;text-align:center}.iht-steps--plain li{padding-left:18px;border-left:4px solid var(--cta,#f39c12)}.iht-steps--plain li::before{content:none}.iht-steps h3{margin:0 0 4px;font:600 16px/1.35 Inter,sans-serif;color:#0F1831}.iht-steps p{margin:0;font-size:14.5px;line-height:1.65;color:#374151}@media (min-width:981px){.iht-about .cs-wrap:has(.iht-steps){align-items:start}}.iht-about .iht-steps{padding:0!important;margin-left:0!important}.iht-about .iht-steps--plain li{padding:14px 18px!important}.iht-about .iht-steps li{list-style:none!important}.iht-about .iht-steps h3{color:#0F1831!important}.iht-video{position:relative;width:100%;aspect-ratio:16/9;border-radius:12px;overflow:hidden;margin:0;background:#000;box-shadow:0 10px 30px rgba(0,0,0,.18)}.iht-video-sec .cs-wrap{display:grid!important;grid-template-columns:minmax(0,1.15fr) minmax(0,1fr)!important;gap:36px!important;align-items:center!important;max-width:1180px;margin-left:auto;margin-right:auto}.iht-video-sec .iht-video-col{width:100%}.iht-video-sec .cs-content{max-width:none!important;margin:0!important}.iht-video-sec .cs-content ul{display:block!important;columns:1!important;grid-template-columns:1fr!important}@media (max-width:980px){.iht-video-sec .cs-wrap{grid-template-columns:1fr!important;gap:18px!important}}.iht-video iframe{position:absolute;inset:0;width:100%;height:100%;border:0}@media (max-width:700px){.iht-about .iht-cost-table{min-width:0}.iht-about .iht-cost-table thead th,.iht-about .iht-cost-table tbody td{padding:10px 8px;font-size:13px}}.iht-img-ph{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;width:100%;max-height:520px;padding:20px;border:2px dashed #F58220;border-radius:12px;background:#fff7ea;color:#0F1831;text-align:center;font:500 14px/1.4 Inter,sans-serif}.iht-img-ph strong{color:#cc7a06;font-size:15px}.iht-img-ph em{font-style:normal;color:#4b5563;font-size:13px;max-width:320px}.iht-img-wide{margin:0 0 18px}.iht-img-wide .iht-img-ph{max-height:none}.iht-cards{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px;margin:16px 0}.iht-cards--3{grid-template-columns:repeat(3,minmax(0,1fr))}.iht-about .iht-card{background:#fff;border-radius:12px;padding:18px 20px;border-top:4px solid #F58220;box-shadow:0 2px 10px rgba(15,24,49,.08)}.iht-about .iht-card h3{margin:0 0 6px;font:600 16.5px/1.35 Inter,sans-serif;color:#0F1831!important}.iht-about .iht-cards .iht-card p{margin:0;font-size:14.5px;line-height:1.65;color:#374151!important}.iht-about .iht-card a{color:#d9661a!important}.iht-about .iht-callout{margin:16px 0;padding:14px 18px;border-left:4px solid #F58220;border-radius:8px;background:#fff7ea;color:#0F1831!important;font-size:15px;line-height:1.65}.iht-about .iht-callout a{color:#d9661a!important}.iht-about .cs-content ol.iht-steps{list-style:none!important;padding:0!important;margin:16px 0!important;display:grid!important;gap:12px;counter-reset:ihtstep}.iht-about .cs-content ol.iht-steps>li{position:relative!important;list-style:none!important;margin:0!important;padding:14px 18px 14px 62px!important;background:#fff!important;border-radius:12px!important;box-shadow:0 1px 3px rgba(15,24,49,.10)!important;color:#374151!important}.iht-about .cs-content ol.iht-steps>li::before{counter-increment:ihtstep!important;content:counter(ihtstep)!important;display:block!important;position:absolute!important;left:18px!important;top:14px!important;width:30px!important;height:30px!important;border-radius:50%!important;background:#F58220!important;color:#fff!important;font:700 14px/30px Inter,sans-serif!important;text-align:center!important}.iht-about .cs-content ol.iht-steps>li h3{margin:0 0 4px!important;font:600 16px/1.35 Inter,sans-serif!important;color:#0F1831!important}.iht-about .cs-content ol.iht-steps>li p{margin:0!important;font-size:14.5px!important;line-height:1.65!important;color:#374151!important}.iht-about .cs-content ol.iht-steps>li a{color:#d9661a!important}.iht-docs{display:grid;grid-template-columns:repeat(auto-fit,minmax(460px,1fr));gap:20px;margin:18px 0}.iht-about .iht-docs .iht-doc{background:#fff;border-radius:14px;overflow:hidden;box-shadow:0 4px 16px rgba(15,24,49,.10);display:grid;grid-template-columns:190px 1fr;min-height:240px}.iht-docs .iht-doc-img{background:#f3f4f6;overflow:hidden}.iht-docs .iht-doc-img img{width:100%;height:100%;object-fit:cover;object-position:top center;display:block}.iht-docs .iht-doc-body{padding:18px 20px}.iht-about .iht-docs .iht-doc h3{margin:0;font:700 18px/1.3 Inter,sans-serif;color:#0F1831!important}.iht-about .iht-docs .iht-doc .iht-doc-role{margin:4px 0 10px;color:#d9661a!important;font-weight:600;font-size:14px}.iht-about .iht-docs .iht-doc .iht-doc-body ul{margin:0 0 12px!important;padding-left:18px!important;display:block!important}.iht-about .iht-docs .iht-doc .iht-doc-body ul li{color:#374151!important;font-size:14px;line-height:1.6;list-style:disc!important;padding:0!important;margin:0 0 2px!important}.iht-about .iht-docs .iht-doc .iht-doc-body ul li::before{content:none!important}.iht-about .iht-docs .iht-doc-link{font-weight:600;color:#d9661a!important;text-decoration:underline}@media (max-width:640px){.iht-docs{grid-template-columns:1fr}.iht-about .iht-docs .iht-doc{grid-template-columns:120px 1fr}}.iht-clinics{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,380px));justify-content:center;gap:18px;margin:18px auto}.iht-about .iht-clinic{background:#fff;border-radius:12px;padding:0;overflow:hidden;box-shadow:0 2px 10px rgba(15,24,49,.08);border-top:4px solid #0F1831}.iht-clinic-info{padding:14px 20px 18px}.iht-clinics-row{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px;margin:18px 0}.iht-about .iht-clinics-row .iht-clinic-mini{background:#fff;border-radius:12px;padding:18px;border-top:4px solid #F58220;box-shadow:0 2px 10px rgba(15,24,49,.08);display:flex;flex-direction:column}.iht-about .iht-clinics-row .iht-clinic-mini h3{margin:0 0 8px;font:700 17px/1.3 Inter,sans-serif;color:#0F1831!important}.iht-about .iht-clinics-row .iht-clinic-mini h3 span{display:block;font-size:14px;font-weight:600;color:#d9661a}.iht-about .iht-clinics-row .iht-clinic-mini .iht-clinic-btn{align-self:flex-start}.iht-about .iht-clinics-row .iht-clinic-mini p{margin:0 0 14px;font-size:14px;line-height:1.55;color:#374151!important;flex:1}@media (max-width:980px){.iht-clinics-row{grid-template-columns:repeat(2,minmax(0,1fr))}}@media (max-width:560px){.iht-clinics-row{grid-template-columns:1fr}}.iht-clinics--one{grid-template-columns:1fr!important}.iht-about .iht-clinics--one .iht-clinic{display:grid;grid-template-columns:340px minmax(0,1fr);align-items:stretch;max-width:860px}.iht-clinics--one .iht-clinic-img{aspect-ratio:auto;height:100%;min-height:210px}.iht-clinics--one .iht-clinic-info{padding:18px 24px}@media (max-width:760px){.iht-about .iht-clinics--one .iht-clinic{grid-template-columns:1fr}}.iht-clinic-img{margin:0;aspect-ratio:16/9;overflow:hidden;background:#f3f4f6}.iht-clinic-img img{width:100%;height:100%;object-fit:cover;display:block;border-radius:0!important;box-shadow:none!important}.iht-about .iht-clinic h3{margin:0 0 8px;font:700 16px/1.3 Inter,sans-serif;color:#0F1831!important}.iht-about .iht-clinic h3 span{display:block;font-weight:600;font-size:14px;color:#d9661a}.iht-about .iht-clinics .iht-clinic p{margin:0 0 4px;font-size:14px;line-height:1.5;color:#374151!important}.iht-about .iht-clinic a{color:#0F1831!important}.iht-about .iht-clinic-near{color:#6b7280!important;font-size:13.5px!important}.iht-about a.iht-clinic-btn{display:inline-block;margin-top:8px;padding:8px 16px;border-radius:999px;background:#F58220;color:#fff!important;font-weight:600;font-size:14px;text-decoration:none}@media (max-width:980px){.iht-cards,.iht-cards--3{grid-template-columns:1fr}}.iht-about .iht-intro .iht-quick{background:#fff;border-left:5px solid #F58220;border-radius:12px;padding:18px 22px;margin:0 0 16px;box-shadow:0 2px 10px rgba(15,24,49,.10)}.iht-about .iht-intro .iht-quick-label{display:inline-block;margin:0 0 6px;font:700 12px/1 Inter,sans-serif;letter-spacing:.08em;text-transform:uppercase;color:#d9661a}.iht-about .iht-intro .iht-quick p{margin:0;color:#0F1831!important;font-size:16px;line-height:1.7}.iht-about .iht-intro .cs-text{font-size:15.5px;line-height:1.75}.iht-norwood{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:14px;margin:18px 0}.iht-about .iht-norwood .iht-nw{background:#fff;border-radius:12px;padding:14px 10px 16px;text-align:center;box-shadow:0 2px 10px rgba(15,24,49,.08);border-bottom:4px solid #F58220}.iht-norwood .iht-nw img{height:110px;width:auto;margin:0 auto 8px;display:block;box-shadow:none!important;border-radius:0!important}.iht-about .iht-norwood .iht-nw h3{margin:0 0 4px;font:700 15px/1.3 Inter,sans-serif;color:#0F1831!important}.iht-about .iht-norwood .iht-nw p{margin:0 0 6px;font-size:13px;line-height:1.4;color:#4b5563!important}.iht-about .iht-norwood .iht-nw span{display:inline-block;font:700 13.5px/1.3 Inter,sans-serif;color:#d9661a}@media (max-width:980px){.iht-norwood{grid-template-columns:repeat(3,minmax(0,1fr))}}@media (max-width:560px){.iht-norwood{grid-template-columns:repeat(2,minmax(0,1fr))}}.iht-cta-text a{color:#fff!important;text-decoration:underline;text-underline-offset:2px}.celeb-story .iht-img-ph{background:#fff7ea}</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="iht-about">

  <div class="brand-accent" aria-hidden="true"></div>

<section class="page-hero" role="banner" aria-label="Hair Transplant in Ludhiana banner">
  <div class="container wrap">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= base_url() ?>">Home</a>
      <span class="sep">›</span>
      <a href="<?= base_url('hair-transplant') ?>">Hair Transplant</a>
      <span class="sep">›</span>
      <span aria-current="page">Hair Transplant in Ludhiana</span>
    </nav>

    <h1 class="page-title">Hair Transplant in Ludhiana</h1>
    <p class="page-sub">Doctor-led hair transplant at IHT's two Ludhiana clinics, in Sarabha Nagar and South City, open seven days a week.</p>
    <?= $this->include('partials/hero-consult-cta') ?>
  </div>
</section>

<section class="internal-grey iht-intro">
  <div class="container">
    <div class="cs-wrap">
      <div class="cs-content">
        <div class="iht-quick"><span class="iht-quick-label">Quick answer</span><p>A hair transplant in Ludhiana at IHT starts from ₹50,000, with the final cost depending on the number of grafts and the technique. IHT has two clinics in Ludhiana, in Sarabha Nagar and South City, offering FUE, Bio-FUE™ and unshaven FUE for the hairline, crown, beard and female hair loss. Every plan is doctor-led, under the clinical leadership of Dr Kapil Dua, Past President of the ISHRS, and both clinics are open seven days a week.</p></div>
        <p class="cs-text">
          If you are looking for a hair transplant in Ludhiana, you will find clinics of every size across the city and wider Punjab, and quotes that vary a great deal for what sounds like the same number of grafts. Finding the best hair transplant clinic in Ludhiana for you comes down to the things that shape the result: an experienced, qualified hair transplant surgeon who designs your hairline and leads the surgery, a technique suited to your hair such as FUE or Bio-FUE™, honest advice on whether you are ready for surgery, and a clear explanation of how many grafts you need and why. Transplanted follicles come from the back and sides of the head, where hair is usually resistant to pattern hair loss, so they tend to keep growing long term. That only works well when the donor area is protected and the hair around the transplant is looked after too.
        </p>
        <p class="cs-text">
          Ludhiana is Punjab's largest city and its biggest industrial centre, known for its hosiery, textiles and bicycle manufacturing. It is also where IHT has two clinics, at 51-E, Sarabha Nagar, opposite Kipps Market, and at 60, Canal Road, South City, both open Monday to Sunday. Every plan is doctor-led, under the clinical leadership of Dr Kapil Dua, Past President of the International Society of Hair Restoration Surgery (ISHRS), and Dr Aman Dua, Past President of AHRS India, who together developed IHT's trademarked Bio-FUE™ technique. Because Ludhiana sits at the centre of Punjab, the clinics also serve patients from across the state, the Tricity and northern Rajasthan.
        </p>
      </div>
    </div>
  </div>
</section>

<section class="results-section" id="results" aria-labelledby="resultsHeading">
  <div class="container">
    <h2 id="resultsHeading" class="results-title">Hair Transplant Results for Ludhiana Patients</h2>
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

    <h2 class="results-title">Why patients choose IHT for a hair transplant in Ludhiana</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          A natural result depends on decisions made before the first graft is moved. These are the parts of the process IHT's Ludhiana team focuses on for every patient.
        </p>
        <div class="iht-cards iht-cards--3">
          <div class="iht-card"><h3>Doctor-led planning</h3><p>Your diagnosis, hairline design and graft plan are made by a doctor, under the clinical leadership of Dr Kapil Dua and Dr Aman Dua.</p></div>
          <div class="iht-card"><h3>Bio-FUE™</h3><p>IHT's trademarked technique, developed by Dr Kapil Dua and Dr Aman Dua, adds customised tools and growth factor support to FUE.</p></div>
          <div class="iht-card"><h3>Lifetime donor planning</h3><p>Grafts are planned around the donor hair you have over your lifetime, not one session, to avoid a thin patch at the back of the head.</p></div>
          <div class="iht-card"><h3>Natural hairline design</h3><p>Hairlines are designed to suit your face and age, with fine single-hair grafts at the front placed at natural angles.</p></div>
          <div class="iht-card"><h3>Care beyond surgery</h3><p>Medicines, PRP and GFC are used where suitable to protect the hair around the transplant, so the result keeps looking natural.</p></div>
          <div class="iht-card"><h3>Open seven days</h3><p>Consultations and procedures run Monday to Sunday, 10:30 am to 6:30 pm, and you can start with a video consultation.</p></div>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Hair transplant treatments at IHT Ludhiana</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Each treatment below has its own page with details for Ludhiana patients, including who it suits, how it is planned and what recovery involves.
        </p>
        <div class="iht-cards iht-cards--3">
          <div class="iht-card"><h3><a href="<?= base_url('hair-transplant-in-ludhiana/fue') ?>">FUE and Bio-FUE™ hair transplant</a></h3><p>Follicle-by-follicle transplant for most men and women with stable pattern hair loss, with the option of IHT's trademarked Bio-FUE.</p></div>
          <div class="iht-card"><h3><a href="<?= base_url('hair-transplant-in-ludhiana/crown') ?>">Crown hair transplant</a></h3><p>For thinning at the top back of the head, planned around the natural swirl and future hair loss.</p></div>
          <div class="iht-card"><h3><a href="<?= base_url('hair-transplant-in-ludhiana/beard-transplant') ?>">Beard transplant</a></h3><p>For patchy or uneven facial hair, with single-hair grafts placed flat to match natural growth.</p></div>
          <div class="iht-card"><h3><a href="<?= base_url('hair-transplant-in-ludhiana/female') ?>">Female hair transplant</a></h3><p>Diagnosis-first treatment for women with stable thinning, often without shaving the head.</p></div>
          <div class="iht-card"><h3><a href="<?= base_url('hair-transplant-in-ludhiana/repair') ?>">Hair transplant repair</a></h3><p>An honest assessment and plan for patients unhappy with an earlier transplant.</p></div>
          <div class="iht-card"><h3><a href="<?= base_url('hair-transplant-in-ludhiana/cost') ?>">Hair transplant cost in Ludhiana</a></h3><p>Per-graft rates, cost by graft count, worked examples and no-cost EMI.</p></div>
        </div>
        <p class="cs-text">
          You can also <a href="<?= base_url('hair-transplant-in-ludhiana/doctors') ?>">meet the hair transplant surgeons in Ludhiana</a> before you book.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey iht-video-sec">
  <div class="container">

    <h2 class="results-title">Watch Before You Plan Your Hair Transplant in Ludhiana</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-img iht-video-col">
        <div class="iht-video"><iframe loading="lazy" src="https://www.youtube-nocookie.com/embed/Dhm6LF1fYLQ?rel=0&amp;start=2057" title="Hair transplant video for patients in Ludhiana" allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe></div>
      </div>

      <div class="cs-content">

        <p class="cs-text">
          If you are still weighing up a hair transplant, take a few minutes to watch this conversation before you book. The video starts at the part most relevant to planning your treatment.
        </p>
        <p class="cs-text">
          Hearing a hair transplant discussed in detail often answers questions you did not know to ask, and makes your consultation more useful.
        </p>
        <p class="cs-text">
          Watch it before your consultation, then bring your questions to IHT's team in Ludhiana.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="celeb-story-white">
  <div class="container">

    <h2 class="results-title">Is a hair transplant right for you?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-img">
        <img loading="lazy" src="<?= base_url('assets/images/fue-hair-transplant-candidate.png') ?>" alt="Doctor assessing a patient's scalp and donor area before a hair transplant at IHT">
      </div>
      <div class="cs-content">

        <p class="cs-text">
          Not everyone who searches for a hair transplant in Ludhiana needs one now. A transplant works best for people with a clear, stable pattern of hair loss, a healthy scalp, a good donor area at the back and sides of the head, good general health and realistic expectations. Early or still-active hair loss often responds to medicines or PRP first, and surgery is planned once the pattern is clearer. Understanding the cause of your <a href="<?= base_url('hair-loss') ?>">hair loss</a> is always the first step.
        </p>
        <div class="iht-cards">
          <div class="iht-card"><h3>Usually a good fit</h3><p>Patterned hair loss at the hairline, temples, mid-scalp or crown; dense, stable hair at the back and sides; hair loss that has slowed or is being treated; age 25 or over, with a predictable pattern.</p></div>
          <div class="iht-card"><h3>Usually better to wait or reconsider</h3><p>Diffuse thinning across the whole scalp, a weak or thinning donor area, rapid hair loss that has not been assessed, or scalp conditions and scarring alopecia that need diagnosis first.</p></div>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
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
          Graft numbers depend on your stage of hair loss, the area to be covered, your hair characteristics and the strength of your donor area. Doctors describe male pattern hair loss with the Norwood scale, and the ranges below are commonly used totals for a complete restoration. Larger totals are often planned across two sessions, and your own graft count is worked out at your consultation.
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

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">How much does a hair transplant cost in Ludhiana?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          At IHT, a hair transplant in Ludhiana starts from ₹50,000. The cost depends mainly on the number of grafts you need and the technique, so two people with different stages of hair loss will receive different figures. The final cost is shared after a consultation, once the doctor understands your requirements and expectations.
        </p>
        <div class="iht-cards">
          <div class="iht-card"><h3>Starts from ₹50,000</h3><p>Smaller areas, such as a hairline correction, sit at the lower end; extensive hair loss needs more grafts.</p></div>
          <div class="iht-card"><h3>Based on your grafts</h3><p>Your cost follows your graft count and technique, so you can compare clinics fairly.</p></div>
          <div class="iht-card"><h3>No-cost EMI</h3><p>Monthly instalments are available through finance providers; see <a href="<?= base_url('hair-transplant-emi') ?>">hair transplant on EMI</a>.</p></div>
          <div class="iht-card"><h3>Full cost breakdown</h3><p>Per-graft rates, cost by graft count and worked examples are on <a href="<?= base_url('hair-transplant-in-ludhiana/cost') ?>">hair transplant cost in Ludhiana</a>.</p></div>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="celeb-story">
  <div class="container">

    <h2 class="results-title">How your hair transplant is planned at IHT Ludhiana</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-img">
        <img loading="lazy" src="<?= base_url('assets/images/hairline-design-and-donor-area.png') ?>" alt="Surgeon planning a natural hairline and checking the donor area at IHT">
      </div>
      <div class="cs-content">

        <p class="cs-text">
          A good result is decided long before the procedure day. At IHT Ludhiana, planning starts with a doctor's diagnosis of your hair loss, followed by a hair analysis test, a check of your donor area and a discussion of what is realistic for your age and stage of hair loss. The surgeon then designs a hairline that suits your face, works out how many grafts your donor area can safely provide over your lifetime and confirms the technique and expected cost.
        </p>
        <ul class="feature-list">
          <li><strong>Medical review:</strong> conditions such as diabetes, blood pressure or thyroid disorders are checked, because they can affect healing.</li>
          <li><strong>Medicines:</strong> blood thinners, supplements and topical minoxidil are reviewed, and paused before surgery where advised.</li>
          <li><strong>Before the day:</strong> avoid alcohol and smoking, wash your hair the day before and eat a normal meal on the morning of the procedure.</li>
          <li><strong>What to wear:</strong> a loose, button-up top, so nothing needs to be pulled over your head afterwards.</li>
        </ul>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">What happens on the day of your hair transplant?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          A hair transplant at IHT's Ludhiana clinic is a day procedure under local anaesthesia, so you are awake, can take breaks and go home the same day. The length of the day depends on the number of grafts planned, and your team will tell you what to expect when your plan is confirmed.
        </p>
        <ol class="iht-steps">
          <li><h3>Arrival and checks</h3><p>Consent, photographs and a final review of your plan.</p></li>
          <li><h3>Hairline design</h3><p>Your surgeon marks the hairline and the areas to be treated.</p></li>
          <li><h3>Local anaesthesia</h3><p>A numbing gel, then local anaesthetic. After a few minutes of stinging, you feel pressure rather than pain.</p></li>
          <li><h3>Extraction and implantation</h3><p>Grafts are taken from the back and sides of the head and placed at planned angles and density. This usually takes 4 to 8 hours.</p></li>
          <li><h3>Aftercare briefing</h3><p>Washing, sleeping and medication instructions before you go home the same day.</p></li>
        </ol>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Best time of year for a hair transplant in Ludhiana</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Ludhiana's summers are hot, with highs of around 44°C to 45°C recorded during recent heatwaves in May and June. The monsoon follows from late June, and the months from October to March are much cooler.
        </p>
        <p class="cs-text">
          The season matters because, in the first weeks after surgery, patients are generally advised to keep the scalp out of direct sun, avoid heavy sweating and keep it clean. That is easier in cooler months. A transplant can still be done in summer with extra care, and your doctor will give you aftercare instructions suited to the season.
        </p>
        <div class="iht-table-wrap" role="region" aria-label="Season, Approximate months, Recovery notes" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Season</th><th>Approximate months</th><th>Recovery notes</th></tr></thead>
            <tbody>
                <tr><td>Autumn and winter</td><td>October to February</td><td>Most comfortable for recovery</td></tr>
                <tr><td>Spring</td><td>March</td><td>Usually comfortable; heat builds in April</td></tr>
                <tr><td>Summer</td><td>April to June</td><td>Avoid sun and sweating; travel early in the day</td></tr>
                <tr><td>Monsoon</td><td>Late June to September</td><td>Humid; keep the scalp dry</td></tr>
            </tbody>
          </table>
        </div>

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
        <p class="cs-text">
          Many patients with office jobs return to work within about one to two weeks, once redness and small crusts settle. Follow-up reviews during the year can be at the clinic or by video.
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
          <div class="iht-card"><h3><a href="<?= base_url('prp-hair-treatment-in-ludhiana') ?>">PRP hair treatment in Ludhiana</a></h3><p>Platelet-rich plasma from your own blood, given in sessions to support weak follicles.</p></div>
          <div class="iht-card"><h3><a href="<?= base_url('gfc-hair-treatment-in-ludhiana') ?>">GFC hair treatment in Ludhiana</a></h3><p>A growth factor concentrate from your blood, used alone or alongside a transplant.</p></div>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">How IHT keeps your hair transplant safe</h2>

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

    <h2 class="results-title">Hair transplant side effects and risks: what to expect</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Like any surgical procedure, a hair transplant comes with expected healing responses and a small number of uncommon complications. Most side effects are mild, temporary and settle on their own within the first few weeks. Knowing what is normal in advance makes recovery far less worrying.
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

    <h2 class="results-title">How to choose the best hair transplant clinic in Ludhiana</h2>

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
          Your hair transplant is planned and performed by IHT's experienced hair transplant surgeons, under the clinical leadership of two doctors who have each served as president of leading hair restoration bodies. Together, Dr Kapil Dua and Dr Aman Dua developed Bio-FUE™, IHT's trademarked hair transplant technique.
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

    <h2 class="results-title">Hair transplant for patients across Punjab and the Tricity</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          IHT's Ludhiana clinics treat patients from every part of the city, from Model Town and Civil Lines to Dugri, BRS Nagar and Pakhowal Road, and from across the region. Each city below has its own page with travel and planning details.
        </p>
        <div class="iht-cards">
          <div class="iht-card"><h3>Punjab</h3><p><a href="<?= base_url('hair-transplant-in-jalandhar') ?>">Jalandhar</a>, <a href="<?= base_url('hair-transplant-in-amritsar') ?>">Amritsar</a>, <a href="<?= base_url('hair-transplant-in-patiala') ?>">Patiala</a>, <a href="<?= base_url('hair-transplant-in-bathinda') ?>">Bathinda</a>, <a href="<?= base_url('hair-transplant-in-morinda') ?>">Morinda</a>, <a href="<?= base_url('hair-transplant-in-fazilka') ?>">Fazilka</a> and <a href="<?= base_url('hair-transplant-in-shri-muktsar-sahib') ?>">Shri Muktsar Sahib</a>.</p></div>
          <div class="iht-card"><h3>Chandigarh Tricity</h3><p><a href="<?= base_url('hair-transplant-in-chandigarh') ?>">Chandigarh</a>, <a href="<?= base_url('hair-transplant-in-mohali') ?>">Mohali</a>, <a href="<?= base_url('hair-transplant-in-panchkula') ?>">Panchkula</a> and <a href="<?= base_url('hair-transplant-in-zirakpur') ?>">Zirakpur</a>. Most Tricity patients reach either clinic in around two hours.</p></div>
          <div class="iht-card"><h3>Northern Rajasthan</h3><p><a href="<?= base_url('hair-transplant-in-sri-ganganagar') ?>">Sri Ganganagar</a> and <a href="<?= base_url('hair-transplant-in-hanumangarh') ?>">Hanumangarh</a>, usually planned as one long day or with a single night in Ludhiana.</p></div>
          <div class="iht-card"><h3>From outside India</h3><p>Many Punjabi families abroad plan their procedure during a visit home. See <a href="<?= base_url('international-patients') ?>">hair transplant for international patients</a>.</p></div>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Visiting IHT in Ludhiana</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          IHT has two clinics in Ludhiana, both open Monday to Sunday, 10:30 am to 6:30 pm. You can choose whichever location is more convenient for your consultation, procedure and follow-up reviews, and you can see the same team at either clinic. Patients from outside Ludhiana can start with a video consultation and visit for the procedure.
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

<section class="iht-cta-strip">
  <div class="container iht-cta-wrap">
    <p class="iht-cta-text">Planning your hair transplant in Ludhiana? Book a consultation at the clinic or by video for a personalised graft plan.</p>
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
          <span>Where are IHT's clinics in Ludhiana?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          IHT has two clinics in Ludhiana: 51-E, Sarabha Nagar, opposite Kipps Market, and 60, Canal Road, South End, Aggar Nagar (South City). Both are open Monday to Sunday, 10:30 am to 6:30 pm.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>How much does a hair transplant cost in Ludhiana?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          At IHT, a hair transplant in Ludhiana starts from ₹50,000. The cost depends on the number of grafts and the technique, and the final figure is shared after the doctor examines your scalp and understands your requirements and expectations. No-cost EMI is available.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>How do I choose the best hair transplant clinic in Ludhiana?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Ask who examines you, designs your hairline and performs the key surgical steps, how your graft count and cost are worked out, how much donor hair you have over your lifetime and how your long-term hair loss will be managed. Be cautious of guaranteed density, scarless claims or a final price over the phone.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Who will perform my hair transplant?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Your hair transplant is planned and performed by IHT's experienced hair transplant surgeons, under the clinical leadership of Dr Kapil Dua and Dr Aman Dua. The ISHRS states that diagnosis, surgical planning, donor harvesting and recipient incisions should be performed by a licensed physician, so ask every clinic who will perform each step.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Is a hair transplant painful?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          The part most people feel is the first few minutes of local anaesthetic injections, which sting briefly. Once the scalp is numb, you feel pressure and movement rather than pain, and most people have mild soreness for a few days afterwards.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>How much time off work will I need?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Many patients with office jobs return within about one to two weeks, depending on how quickly redness and small crusts settle. Your surgeon advises on timing.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Will the transplanted hair fall out?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Shedding of transplanted hairs between weeks 2 and 6 is common and expected. The follicles stay in place, and new hair starts growing around months 3 to 4.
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
          <span>Can women have a hair transplant in Ludhiana?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Yes, once the cause of thinning has been diagnosed and the pattern is stable. See <a href="<?= base_url('hair-transplant-in-ludhiana/female') ?>">female hair transplant in Ludhiana</a>.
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
          <span>Can PRP or GFC therapy be combined with a hair transplant?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Yes, where suitable. Your doctor may recommend PRP or GFC therapy to support existing hair alongside your transplant plan. This is decided after your scalp assessment.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Which of the two Ludhiana clinics should I choose?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Choose whichever is easier for you to reach. Consultations, procedures and follow-ups are offered at both, and the team will confirm the doctor and date when you book.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>What is the best season for a hair transplant in Ludhiana?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Many patients find October to March the most comfortable months to recover, because it is easier to avoid heat and sweating. A transplant can still be done in summer with extra care.
        </div>
      </article>

    </div>
  </div>
</section>

<section class="internal-grey">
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
          <li>International Society of Hair Restoration Surgery. Consumer alert: unlicensed personnel performing hair restoration surgery</li>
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
      "@id": "https://indiahairtransplant.com/hair-transplant-in-ludhiana#webpage",
      "url": "https://indiahairtransplant.com/hair-transplant-in-ludhiana",
      "name": "Hair Transplant in Ludhiana | Two IHT Clinics",
      "description": "Hair transplant in Ludhiana at IHT's two clinics, Sarabha Nagar and South City: doctor-led FUE and Bio-FUE, cost from ₹50,000, no-cost EMI.",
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
          "name": "Hair Transplant in Ludhiana",
          "item": "https://indiahairtransplant.com/hair-transplant-in-ludhiana"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "Where are IHT's clinics in Ludhiana?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "IHT has two clinics in Ludhiana: 51-E, Sarabha Nagar, opposite Kipps Market, and 60, Canal Road, South End, Aggar Nagar (South City). Both are open Monday to Sunday, 10:30 am to 6:30 pm."
          }
        },
        {
          "@type": "Question",
          "name": "How much does a hair transplant cost in Ludhiana?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "At IHT, a hair transplant in Ludhiana starts from ₹50,000. The cost depends on the number of grafts and the technique, and the final figure is shared after the doctor examines your scalp and understands your requirements and expectations. No-cost EMI is available."
          }
        },
        {
          "@type": "Question",
          "name": "How do I choose the best hair transplant clinic in Ludhiana?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Ask who examines you, designs your hairline and performs the key surgical steps, how your graft count and cost are worked out, how much donor hair you have over your lifetime and how your long-term hair loss will be managed. Be cautious of guaranteed density, scarless claims or a final price over the phone."
          }
        },
        {
          "@type": "Question",
          "name": "Who will perform my hair transplant?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Your hair transplant is planned and performed by IHT's experienced hair transplant surgeons, under the clinical leadership of Dr Kapil Dua and Dr Aman Dua. The ISHRS states that diagnosis, surgical planning, donor harvesting and recipient incisions should be performed by a licensed physician, so ask every clinic who will perform each step."
          }
        },
        {
          "@type": "Question",
          "name": "Is a hair transplant painful?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "The part most people feel is the first few minutes of local anaesthetic injections, which sting briefly. Once the scalp is numb, you feel pressure and movement rather than pain, and most people have mild soreness for a few days afterwards."
          }
        },
        {
          "@type": "Question",
          "name": "How much time off work will I need?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Many patients with office jobs return within about one to two weeks, depending on how quickly redness and small crusts settle. Your surgeon advises on timing."
          }
        },
        {
          "@type": "Question",
          "name": "Will the transplanted hair fall out?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Shedding of transplanted hairs between weeks 2 and 6 is common and expected. The follicles stay in place, and new hair starts growing around months 3 to 4."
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
          "name": "Can women have a hair transplant in Ludhiana?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, once the cause of thinning has been diagnosed and the pattern is stable. See female hair transplant in Ludhiana."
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
          "name": "Can PRP or GFC therapy be combined with a hair transplant?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, where suitable. Your doctor may recommend PRP or GFC therapy to support existing hair alongside your transplant plan. This is decided after your scalp assessment."
          }
        },
        {
          "@type": "Question",
          "name": "Which of the two Ludhiana clinics should I choose?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Choose whichever is easier for you to reach. Consultations, procedures and follow-ups are offered at both, and the team will confirm the doctor and date when you book."
          }
        },
        {
          "@type": "Question",
          "name": "What is the best season for a hair transplant in Ludhiana?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Many patients find October to March the most comfortable months to recover, because it is easier to avoid heat and sweating. A transplant can still be done in summer with extra care."
          }
        }
      ]
    }
  ]
}
</script>

<?= $this->endSection() ?>
