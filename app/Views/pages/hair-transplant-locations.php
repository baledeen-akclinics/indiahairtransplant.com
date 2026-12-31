<?= $this->extend('layouts/app') ?>

<?= $this->section('styles') ?>
<style>.iht-about .internal-grey .cs-text a,.iht-about .internal-grey .feature-list a,.iht-about .celeb-story .cs-text a,.iht-about .celeb-story .feature-list a{color:#fff!important;text-decoration:underline;text-underline-offset:2px}.iht-steps{list-style:none;margin:14px 0 0;padding:0;display:grid;gap:12px;counter-reset:ihtstep}.iht-steps li{position:relative;margin:0;padding:14px 18px 14px 62px;background:#fff;border-radius:12px;box-shadow:0 1px 3px rgba(15,24,49,.10)}.iht-steps li::before{counter-increment:ihtstep;content:counter(ihtstep);position:absolute;left:18px;top:14px;width:30px;height:30px;border-radius:50%;background:var(--cta,#f39c12);color:#fff;font:700 14px/30px Inter,sans-serif;text-align:center}.iht-steps--plain li{padding-left:18px;border-left:4px solid var(--cta,#f39c12)}.iht-steps--plain li::before{content:none}.iht-steps h3{margin:0 0 4px;font:600 16px/1.35 Inter,sans-serif;color:#0F1831}.iht-steps p{margin:0;font-size:14.5px;line-height:1.65;color:#374151}@media (min-width:981px){.iht-about .cs-wrap:has(.iht-steps){align-items:start}}.iht-about .iht-steps{padding:0!important;margin-left:0!important}.iht-about .iht-steps--plain li{padding:14px 18px!important}.iht-about .iht-steps li{list-style:none!important}.iht-about .iht-steps h3{color:#0F1831!important}.iht-video{position:relative;width:100%;aspect-ratio:16/9;border-radius:12px;overflow:hidden;margin:0;background:#000;box-shadow:0 10px 30px rgba(0,0,0,.18)}.iht-video-sec .cs-wrap{display:grid!important;grid-template-columns:minmax(0,1.15fr) minmax(0,1fr)!important;gap:36px!important;align-items:center!important;max-width:1180px;margin-left:auto;margin-right:auto}.iht-video-sec .iht-video-col{width:100%}.iht-video-sec .cs-content{max-width:none!important;margin:0!important}.iht-video-sec .cs-content ul{display:block!important;columns:1!important;grid-template-columns:1fr!important}@media (max-width:980px){.iht-video-sec .cs-wrap{grid-template-columns:1fr!important;gap:18px!important}}.iht-video iframe{position:absolute;inset:0;width:100%;height:100%;border:0}@media (max-width:700px){.iht-about .iht-cost-table{min-width:0}.iht-about .iht-cost-table thead th,.iht-about .iht-cost-table tbody td{padding:10px 8px;font-size:13px}}.iht-img-ph{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;width:100%;max-height:520px;padding:20px;border:2px dashed #F58220;border-radius:12px;background:#fff7ea;color:#0F1831;text-align:center;font:500 14px/1.4 Inter,sans-serif}.iht-img-ph strong{color:#cc7a06;font-size:15px}.iht-img-ph em{font-style:normal;color:#4b5563;font-size:13px;max-width:320px}.iht-img-wide{margin:0 0 18px}.iht-img-wide .iht-img-ph{max-height:none}.iht-cards{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px;margin:16px 0}.iht-cards--3{grid-template-columns:repeat(3,minmax(0,1fr))}.iht-about .iht-card{background:#fff;border-radius:12px;padding:18px 20px;border-top:4px solid #F58220;box-shadow:0 2px 10px rgba(15,24,49,.08)}.iht-about .iht-card h3{margin:0 0 6px;font:600 16.5px/1.35 Inter,sans-serif;color:#0F1831!important}.iht-about .iht-cards .iht-card p{margin:0;font-size:14.5px;line-height:1.65;color:#374151!important}.iht-about .iht-card a{color:#d9661a!important}.iht-about .iht-callout{margin:16px 0;padding:14px 18px;border-left:4px solid #F58220;border-radius:8px;background:#fff7ea;color:#0F1831!important;font-size:15px;line-height:1.65}.iht-about .iht-callout a{color:#d9661a!important}.iht-about .cs-content ol.iht-steps{list-style:none!important;padding:0!important;margin:16px 0!important;display:grid!important;gap:12px;counter-reset:ihtstep}.iht-about .cs-content ol.iht-steps>li{position:relative!important;list-style:none!important;margin:0!important;padding:14px 18px 14px 62px!important;background:#fff!important;border-radius:12px!important;box-shadow:0 1px 3px rgba(15,24,49,.10)!important;color:#374151!important}.iht-about .cs-content ol.iht-steps>li::before{counter-increment:ihtstep!important;content:counter(ihtstep)!important;display:block!important;position:absolute!important;left:18px!important;top:14px!important;width:30px!important;height:30px!important;border-radius:50%!important;background:#F58220!important;color:#fff!important;font:700 14px/30px Inter,sans-serif!important;text-align:center!important}.iht-about .cs-content ol.iht-steps>li h3{margin:0 0 4px!important;font:600 16px/1.35 Inter,sans-serif!important;color:#0F1831!important}.iht-about .cs-content ol.iht-steps>li p{margin:0!important;font-size:14.5px!important;line-height:1.65!important;color:#374151!important}.iht-about .cs-content ol.iht-steps>li a{color:#d9661a!important}.iht-docs{display:grid;grid-template-columns:repeat(auto-fit,minmax(460px,1fr));gap:20px;margin:18px 0}.iht-about .iht-docs .iht-doc{background:#fff;border-radius:14px;overflow:hidden;box-shadow:0 4px 16px rgba(15,24,49,.10);display:grid;grid-template-columns:190px 1fr;min-height:240px}.iht-docs .iht-doc-img{background:#f3f4f6;overflow:hidden}.iht-docs .iht-doc-img img{width:100%;height:100%;object-fit:cover;object-position:top center;display:block}.iht-docs .iht-doc-body{padding:18px 20px}.iht-about .iht-docs .iht-doc h3{margin:0;font:700 18px/1.3 Inter,sans-serif;color:#0F1831!important}.iht-about .iht-docs .iht-doc .iht-doc-role{margin:4px 0 10px;color:#d9661a!important;font-weight:600;font-size:14px}.iht-about .iht-docs .iht-doc .iht-doc-body ul{margin:0 0 12px!important;padding-left:18px!important;display:block!important}.iht-about .iht-docs .iht-doc .iht-doc-body ul li{color:#374151!important;font-size:14px;line-height:1.6;list-style:disc!important;padding:0!important;margin:0 0 2px!important}.iht-about .iht-docs .iht-doc .iht-doc-body ul li::before{content:none!important}.iht-about .iht-docs .iht-doc-link{font-weight:600;color:#d9661a!important;text-decoration:underline}@media (max-width:640px){.iht-docs{grid-template-columns:1fr}.iht-about .iht-docs .iht-doc{grid-template-columns:120px 1fr}}.iht-clinics{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,380px));justify-content:center;gap:18px;margin:18px auto}.iht-about .iht-clinic{background:#fff;border-radius:12px;padding:0;overflow:hidden;box-shadow:0 2px 10px rgba(15,24,49,.08);border-top:4px solid #0F1831}.iht-clinic-info{padding:14px 20px 18px}.iht-clinics-row{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px;margin:18px 0}.iht-about .iht-clinics-row .iht-clinic-mini{background:#fff;border-radius:12px;padding:18px;border-top:4px solid #F58220;box-shadow:0 2px 10px rgba(15,24,49,.08);display:flex;flex-direction:column}.iht-about .iht-clinics-row .iht-clinic-mini h3{margin:0 0 8px;font:700 17px/1.3 Inter,sans-serif;color:#0F1831!important}.iht-about .iht-clinics-row .iht-clinic-mini h3 span{display:block;font-size:14px;font-weight:600;color:#d9661a}.iht-about .iht-clinics-row .iht-clinic-mini .iht-clinic-btn{align-self:flex-start}.iht-about .iht-clinics-row .iht-clinic-mini p{margin:0 0 14px;font-size:14px;line-height:1.55;color:#374151!important;flex:1}@media (max-width:980px){.iht-clinics-row{grid-template-columns:repeat(2,minmax(0,1fr))}}@media (max-width:560px){.iht-clinics-row{grid-template-columns:1fr}}.iht-clinics--one{grid-template-columns:1fr!important}.iht-about .iht-clinics--one .iht-clinic{display:grid;grid-template-columns:340px minmax(0,1fr);align-items:stretch;max-width:860px}.iht-clinics--one .iht-clinic-img{aspect-ratio:auto;height:100%;min-height:210px}.iht-clinics--one .iht-clinic-info{padding:18px 24px}@media (max-width:760px){.iht-about .iht-clinics--one .iht-clinic{grid-template-columns:1fr}}.iht-clinic-img{margin:0;aspect-ratio:16/9;overflow:hidden;background:#f3f4f6}.iht-clinic-img img{width:100%;height:100%;object-fit:cover;display:block;border-radius:0!important;box-shadow:none!important}.iht-about .iht-clinic h3{margin:0 0 8px;font:700 16px/1.3 Inter,sans-serif;color:#0F1831!important}.iht-about .iht-clinic h3 span{display:block;font-weight:600;font-size:14px;color:#d9661a}.iht-about .iht-clinics .iht-clinic p{margin:0 0 4px;font-size:14px;line-height:1.5;color:#374151!important}.iht-about .iht-clinic a{color:#0F1831!important}.iht-about .iht-clinic-near{color:#6b7280!important;font-size:13.5px!important}.iht-about a.iht-clinic-btn{display:inline-block;margin-top:8px;padding:8px 16px;border-radius:999px;background:#F58220;color:#fff!important;font-weight:600;font-size:14px;text-decoration:none}@media (max-width:980px){.iht-cards,.iht-cards--3{grid-template-columns:1fr}}.iht-about .iht-intro .iht-quick{background:#fff;border-left:5px solid #F58220;border-radius:12px;padding:18px 22px;margin:0 0 16px;box-shadow:0 2px 10px rgba(15,24,49,.10)}.iht-about .iht-intro .iht-quick-label{display:inline-block;margin:0 0 6px;font:700 12px/1 Inter,sans-serif;letter-spacing:.08em;text-transform:uppercase;color:#d9661a}.iht-about .iht-intro .iht-quick p{margin:0;color:#0F1831!important;font-size:16px;line-height:1.7}.iht-about .iht-intro .cs-text{font-size:15.5px;line-height:1.75}.iht-norwood{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:14px;margin:18px 0}.iht-about .iht-norwood .iht-nw{background:#fff;border-radius:12px;padding:14px 10px 16px;text-align:center;box-shadow:0 2px 10px rgba(15,24,49,.08);border-bottom:4px solid #F58220}.iht-norwood .iht-nw img{height:110px;width:auto;margin:0 auto 8px;display:block;box-shadow:none!important;border-radius:0!important}.iht-about .iht-norwood .iht-nw h3{margin:0 0 4px;font:700 15px/1.3 Inter,sans-serif;color:#0F1831!important}.iht-about .iht-norwood .iht-nw p{margin:0 0 6px;font-size:13px;line-height:1.4;color:#4b5563!important}.iht-about .iht-norwood .iht-nw span{display:inline-block;font:700 13.5px/1.3 Inter,sans-serif;color:#d9661a}@media (max-width:980px){.iht-norwood{grid-template-columns:repeat(3,minmax(0,1fr))}}@media (max-width:560px){.iht-norwood{grid-template-columns:repeat(2,minmax(0,1fr))}}.iht-cta-text a{color:#fff!important;text-decoration:underline;text-underline-offset:2px}.celeb-story .iht-img-ph{background:#fff7ea}</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="iht-about">

  <div class="brand-accent" aria-hidden="true"></div>

<section class="page-hero" role="banner" aria-label="Hair Transplant Locations: IHT Clinics and the Cities We Serve banner">
  <div class="container wrap">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= base_url() ?>">Home</a>
      <span class="sep">›</span>
      <span aria-current="page">Hair Transplant Locations</span>
    </nav>

    <h1 class="page-title">Hair Transplant Locations: IHT Clinics and the Cities We Serve</h1>
    <p class="page-sub">Four clinics in three cities, open seven days a week, serving patients from across India and abroad.</p>
    <?= $this->include('partials/hero-consult-cta') ?>
  </div>
</section>

<section class="internal-grey iht-intro">
  <div class="container">
    <div class="cs-wrap">
      <div class="cs-content">
        <div class="iht-quick"><span class="iht-quick-label">Quick answer</span><p>IHT has four clinics: one in Greater Kailash-I, Delhi, two in Ludhiana (Sarabha Nagar and South City) and one in Indiranagar, Bangalore. All are open Monday to Sunday, 10:30 am to 6:30 pm. Patients from other cities start with a video consultation and usually need only one or two visits, because a hair transplant is a day procedure.</p></div>
        <p class="cs-text">
          IHT treats patients from across India and around the world. Most patients visit the IHT hair transplant location nearest to them, in Delhi, Ludhiana or Bangalore, while those travelling from further away plan their treatment around a video consultation and a single visit for the procedure. Each clinic is doctor-led, open seven days a week and offers the same techniques, from FUE and Bio-FUE™ to non-surgical hair loss treatment.
        </p>
      </div>
    </div>
  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">IHT hair transplant locations and clinics</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          All four clinics are open Monday to Sunday, 10:30 am to 6:30 pm, and you can book at any of them on +91 97809 83427.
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
        <p class="cs-text">
          Photos, directions and details for each clinic are on the <a href="<?= base_url('our-clinics') ?>">our clinics</a> page.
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

    <h2 class="results-title">Which cities does each clinic serve?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Patients usually choose the clinic that is easiest to reach. Each city page below explains travel, costs and planning for patients from that city.
        </p>
        <div class="iht-cards">
          <div class="iht-card"><h3>Delhi clinic</h3><p><a href="<?= base_url('hair-transplant-in-noida') ?>">Noida</a>, <a href="<?= base_url('hair-transplant-in-gurgaon') ?>">Gurgaon</a>, <a href="<?= base_url('hair-transplant-in-ghaziabad') ?>">Ghaziabad</a>, <a href="<?= base_url('hair-transplant-in-meerut') ?>">Meerut</a>, <a href="<?= base_url('hair-transplant-in-agra') ?>">Agra</a>, <a href="<?= base_url('hair-transplant-in-jaipur') ?>">Jaipur</a>, <a href="<?= base_url('hair-transplant-in-kota') ?>">Kota</a>, <a href="<?= base_url('hair-transplant-in-dehradun') ?>">Dehradun</a>, <a href="<?= base_url('hair-transplant-in-haridwar') ?>">Haridwar</a>, <a href="<?= base_url('hair-transplant-in-roorkee') ?>">Roorkee</a>, <a href="<?= base_url('hair-transplant-in-saharanpur') ?>">Saharanpur</a>, <a href="<?= base_url('hair-transplant-in-lucknow') ?>">Lucknow</a>, <a href="<?= base_url('hair-transplant-in-patna') ?>">Patna</a>, <a href="<?= base_url('hair-transplant-in-guwahati') ?>">Guwahati</a>, <a href="<?= base_url('hair-transplant-in-ahmedabad') ?>">Ahmedabad</a>, <a href="<?= base_url('hair-transplant-in-surat') ?>">Surat</a> and <a href="<?= base_url('hair-transplant-in-indore') ?>">Indore</a>.</p></div>
          <div class="iht-card"><h3>Ludhiana clinics</h3><p><a href="<?= base_url('hair-transplant-in-amritsar') ?>">Amritsar</a>, <a href="<?= base_url('hair-transplant-in-jalandhar') ?>">Jalandhar</a>, <a href="<?= base_url('hair-transplant-in-patiala') ?>">Patiala</a>, <a href="<?= base_url('hair-transplant-in-bathinda') ?>">Bathinda</a>, <a href="<?= base_url('hair-transplant-in-chandigarh') ?>">Chandigarh</a>, <a href="<?= base_url('hair-transplant-in-mohali') ?>">Mohali</a>, <a href="<?= base_url('hair-transplant-in-panchkula') ?>">Panchkula</a>, <a href="<?= base_url('hair-transplant-in-zirakpur') ?>">Zirakpur</a>, <a href="<?= base_url('hair-transplant-in-morinda') ?>">Morinda</a>, <a href="<?= base_url('hair-transplant-in-fazilka') ?>">Fazilka</a>, <a href="<?= base_url('hair-transplant-in-shri-muktsar-sahib') ?>">Sri Muktsar Sahib</a>, <a href="<?= base_url('hair-transplant-in-sri-ganganagar') ?>">Sri Ganganagar</a> and <a href="<?= base_url('hair-transplant-in-hanumangarh') ?>">Hanumangarh</a>.</p></div>
          <div class="iht-card"><h3>Bangalore clinic</h3><p>Bangalore and south India, including <a href="<?= base_url('hair-transplant-in-chennai') ?>">Chennai</a>, <a href="<?= base_url('hair-transplant-in-hyderabad') ?>">Hyderabad</a> and <a href="<?= base_url('hair-transplant-in-kochi') ?>">Kochi</a>.</p></div>
          <div class="iht-card"><h3>From abroad</h3><p>NRIs and overseas patients usually choose the clinic nearest where they land or stay. See <a href="<?= base_url('international-patients') ?>">international patients</a>.</p></div>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">How does a visit work if you live in another city?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          The process is built so that you travel as little as possible. Most patients follow the same four steps:
        </p>
        <ol class="iht-steps">
          <li><h3>Video consultation from home</h3><p>Share clear scalp photos and your medical history. The doctor assesses your hair loss and donor area and tells you whether you need a transplant, medicines or both.</p></li>
          <li><h3>Plan and quote</h3><p>You receive a graft estimate and an idea of the cost, so you can plan travel dates and budget with confidence.</p></li>
          <li><h3>Procedure day</h3><p>A hair transplant is a day procedure under local anaesthesia. Many outstation patients return home the same day; those travelling further usually stay one or two nights.</p></li>
          <li><h3>Follow-up by video</h3><p>Check-ups during recovery are done by video, so you do not need to travel again unless the doctor advises it.</p></li>
        </ol>
        <div class="iht-callout">Hair transplant at IHT starts from ₹50,000. Your cost depends on the number of grafts and the technique, not on the city you travel from, and no-cost EMI is available.</div>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Treatments available at IHT clinics</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Every IHT clinic offers consultations, hair transplant surgery and non-surgical hair loss treatment, planned by doctors. Common treatments include:
        </p>
        <div class="iht-cards">
          <div class="iht-card"><h3><a href="<?= base_url('fue-hair-transplant') ?>">FUE</a> and <a href="<?= base_url('bio-fue-hair-transplant') ?>">Bio-FUE™</a></h3><p>Follicle-by-follicle hair transplant, with IHT's trademarked technique where it suits you.</p></div>
          <div class="iht-card"><h3><a href="<?= base_url('crown-hair-transplant') ?>">Crown</a> and <a href="<?= base_url('hairline-hair-transplant') ?>">hairline</a></h3><p>Restoration planned around your stage of hair loss and your face.</p></div>
          <div class="iht-card"><h3><a href="<?= base_url('beard-transplant') ?>">Beard</a> and <a href="<?= base_url('eyebrow-hair-transplant') ?>">eyebrow</a></h3><p>Facial hair restoration with single-hair grafts.</p></div>
          <div class="iht-card"><h3><a href="<?= base_url('prp-hair-treatment') ?>">PRP</a> and <a href="<?= base_url('gfc-hair-treatment') ?>">GFC</a></h3><p>Non-surgical treatment to support weak or thinning hair.</p></div>
        </div>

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

<section class="iht-cta-strip">
  <div class="container iht-cta-wrap">
    <p class="iht-cta-text">To plan your visit, <a href="<?= base_url('contact-us') ?>">book a consultation</a> and tell the team which city you are travelling from.</p>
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
          <span>Which IHT clinic should I choose?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Choose the one that is easiest for you to reach. All four clinics offer consultations, and the team will confirm where your procedure will be done when you book.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Can I travel home on the day of my procedure?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Many patients do, because a hair transplant is a day procedure. You should not drive yourself home, and patients travelling long distances often prefer to rest one night first.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>How many times will I need to visit?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Most patients need only one or two visits in total. The consultation and follow-ups can be done by video.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Is the cost different in each city?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Hair transplant at IHT starts from ₹50,000, and the final cost depends on the number of grafts and the technique. The final cost is shared after the doctor examines your scalp and understands your requirements and expectations.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Are the clinics open on weekends?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Yes. All four clinics are open Monday to Sunday, 10:30 am to 6:30 pm.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Can I start with a video consultation?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Yes. You can share scalp photographs and your medical history on a video consultation and receive an initial graft estimate before you visit.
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
          <span>Is a hair transplant painful?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          The part most people feel is the first few minutes of local anaesthetic injections, which sting briefly. Once the scalp is numb, you feel pressure and movement rather than pain, and most people have mild soreness for a few days afterwards.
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
      "@id": "https://indiahairtransplant.com/hair-transplant-locations#webpage",
      "url": "https://indiahairtransplant.com/hair-transplant-locations",
      "name": "Hair Transplant Locations and Clinics | IHT",
      "description": "IHT has clinics in Delhi, Ludhiana and Bangalore and treats patients from across India and abroad. Find your nearest clinic and plan your visit.",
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
          "name": "Hair Transplant Locations",
          "item": "https://indiahairtransplant.com/hair-transplant-locations"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "Which IHT clinic should I choose?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Choose the one that is easiest for you to reach. All four clinics offer consultations, and the team will confirm where your procedure will be done when you book."
          }
        },
        {
          "@type": "Question",
          "name": "Can I travel home on the day of my procedure?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Many patients do, because a hair transplant is a day procedure. You should not drive yourself home, and patients travelling long distances often prefer to rest one night first."
          }
        },
        {
          "@type": "Question",
          "name": "How many times will I need to visit?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Most patients need only one or two visits in total. The consultation and follow-ups can be done by video."
          }
        },
        {
          "@type": "Question",
          "name": "Is the cost different in each city?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Hair transplant at IHT starts from ₹50,000, and the final cost depends on the number of grafts and the technique. The final cost is shared after the doctor examines your scalp and understands your requirements and expectations."
          }
        },
        {
          "@type": "Question",
          "name": "Are the clinics open on weekends?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. All four clinics are open Monday to Sunday, 10:30 am to 6:30 pm."
          }
        },
        {
          "@type": "Question",
          "name": "Can I start with a video consultation?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. You can share scalp photographs and your medical history on a video consultation and receive an initial graft estimate before you visit."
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
          "name": "Is a hair transplant painful?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "The part most people feel is the first few minutes of local anaesthetic injections, which sting briefly. Once the scalp is numb, you feel pressure and movement rather than pain, and most people have mild soreness for a few days afterwards."
          }
        }
      ]
    }
  ]
}
</script>

<?= $this->endSection() ?>
