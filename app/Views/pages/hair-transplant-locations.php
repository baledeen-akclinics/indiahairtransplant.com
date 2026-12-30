<?= $this->extend('layouts/app') ?>

<?= $this->section('styles') ?>
<style>.iht-about .internal-grey .cs-text a,.iht-about .internal-grey .feature-list a,.iht-about .celeb-story .cs-text a,.iht-about .celeb-story .feature-list a{color:#fff!important;text-decoration:underline;text-underline-offset:2px}.iht-steps{list-style:none;margin:14px 0 0;padding:0;display:grid;gap:12px;counter-reset:ihtstep}.iht-steps li{position:relative;margin:0;padding:14px 18px 14px 62px;background:#fff;border-radius:12px;box-shadow:0 1px 3px rgba(15,24,49,.10)}.iht-steps li::before{counter-increment:ihtstep;content:counter(ihtstep);position:absolute;left:18px;top:14px;width:30px;height:30px;border-radius:50%;background:var(--cta,#f39c12);color:#fff;font:700 14px/30px Inter,sans-serif;text-align:center}.iht-steps--plain li{padding-left:18px;border-left:4px solid var(--cta,#f39c12)}.iht-steps--plain li::before{content:none}.iht-steps h3{margin:0 0 4px;font:600 16px/1.35 Inter,sans-serif;color:#0F1831}.iht-steps p{margin:0;font-size:14.5px;line-height:1.65;color:#374151}@media (min-width:981px){.iht-about .cs-wrap:has(.iht-steps){align-items:start}}.iht-about .iht-steps{padding:0!important;margin-left:0!important}.iht-about .iht-steps--plain li{padding:14px 18px!important}.iht-about .iht-steps li{list-style:none!important}.iht-about .iht-steps h3{color:#0F1831!important}.iht-video{position:relative;width:100%;aspect-ratio:16/9;border-radius:12px;overflow:hidden;margin:0;background:#000;box-shadow:0 10px 30px rgba(0,0,0,.18)}.iht-video-sec .cs-wrap{display:grid!important;grid-template-columns:minmax(0,1.15fr) minmax(0,1fr)!important;gap:36px!important;align-items:center!important;max-width:1180px;margin-left:auto;margin-right:auto}.iht-video-sec .iht-video-col{width:100%}.iht-video-sec .cs-content{max-width:none!important;margin:0!important}.iht-video-sec .cs-content ul{display:block!important;columns:1!important;grid-template-columns:1fr!important}@media (max-width:980px){.iht-video-sec .cs-wrap{grid-template-columns:1fr!important;gap:18px!important}}.iht-video iframe{position:absolute;inset:0;width:100%;height:100%;border:0}@media (max-width:700px){.iht-about .iht-cost-table{min-width:0}.iht-about .iht-cost-table thead th,.iht-about .iht-cost-table tbody td{padding:10px 8px;font-size:13px}}.iht-img-ph{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;width:100%;max-height:520px;padding:20px;border:2px dashed #F58220;border-radius:12px;background:#fff7ea;color:#0F1831;text-align:center;font:500 14px/1.4 Inter,sans-serif}.iht-img-ph strong{color:#cc7a06;font-size:15px}.iht-img-ph em{font-style:normal;color:#4b5563;font-size:13px;max-width:320px}.iht-img-wide{margin:0 0 18px}.iht-img-wide .iht-img-ph{max-height:none}.iht-cta-text a{color:#fff!important;text-decoration:underline;text-underline-offset:2px}.celeb-story .iht-img-ph{background:#fff7ea}</style>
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
    <p class="page-sub">IHT has clinics in Delhi, Ludhiana and Bangalore and treats patients from across India and abroad. Find your nearest clinic and how to plan your visit.</p>
    <?= $this->include('partials/hero-consult-cta') ?>
  </div>
</section>

<section class="internal-grey">
  <div class="container">
    <div class="cs-wrap">
      <div class="cs-content">
        <p class="cs-text">
          <strong>Quick answer:</strong> IHT has four clinics: one in Greater Kailash-I, Delhi, two in Ludhiana (Sarabha Nagar and South City) and one in Indiranagar, Bangalore. All are open Monday to Sunday, 10:30 am to 6:30 pm. Patients from other cities start with a video consultation and usually need only one or two visits, because a hair transplant is a day procedure.
        </p>
      </div>
    </div>
  </div>
</section>

<section class="internal-white">
  <div class="container">

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          This page lists every IHT clinic and the cities whose patients each one serves. Choose your city below to see travel times, costs and how planning works from where you live.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="celeb-story">
  <div class="container">

    <h2 class="results-title">Where are IHT's clinics?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-img">
        <div class="iht-img-ph" style="aspect-ratio:800/900"><strong>Image needed (Lovepreet)</strong><span>iht-clinic-locations-map.webp</span><span>800 × 900 px</span><em>Simple India map marking only Delhi, Ludhiana and Bangalore</em></div>
      </div>
      <div class="cs-content">

        <div class="iht-table-wrap" role="region" aria-label="Clinic, Address" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Clinic</th><th>Address</th></tr></thead>
            <tbody>
                <tr><td><a href="<?= base_url('hair-transplant-in-delhi') ?>">IHT Clinic, Delhi</a></td><td>M-20, Greater Kailash-I, near M Block Market, New Delhi 110048</td></tr>
                <tr><td><a href="<?= base_url('hair-transplant-in-ludhiana') ?>">IHT Clinic, Ludhiana</a> (Sarabha Nagar)</td><td>51-E, Sarabha Nagar, opposite Kipps Market, Ludhiana 141001</td></tr>
                <tr><td>IHT Clinic, Ludhiana (South City)</td><td>60, Canal Road, South End, Aggar Nagar, Ludhiana</td></tr>
                <tr><td><a href="<?= base_url('hair-transplant-in-bangalore') ?>">IHT Clinic, Bangalore</a></td><td>149, 10th Cross Road, Indiranagar, Bangalore</td></tr>
            </tbody>
          </table>
        </div>
        <p class="cs-text">
          Full details for each clinic, including directions and what to expect when you arrive, are on the <a href="<?= base_url('our-clinics') ?>">our clinics</a> page.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Which cities does the Delhi clinic serve?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Patients from Delhi NCR, western Uttar Pradesh, Uttarakhand and northern Rajasthan usually plan their procedure at the Delhi clinic: <a href="<?= base_url('hair-transplant-in-noida') ?>">Noida</a>, <a href="<?= base_url('hair-transplant-in-gurgaon') ?>">Gurgaon</a>, <a href="<?= base_url('hair-transplant-in-meerut') ?>">Meerut</a>, <a href="<?= base_url('hair-transplant-in-agra') ?>">Agra</a>, <a href="<?= base_url('hair-transplant-in-jaipur') ?>">Jaipur</a> and <a href="<?= base_url('hair-transplant-in-kota') ?>">Kota</a>.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Which cities does the Ludhiana clinic serve?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          The two Ludhiana clinics serve patients from across Punjab, the Tricity and northern Rajasthan: <a href="<?= base_url('hair-transplant-in-amritsar') ?>">Amritsar</a>, <a href="<?= base_url('hair-transplant-in-jalandhar') ?>">Jalandhar</a>, <a href="<?= base_url('hair-transplant-in-patiala') ?>">Patiala</a>, <a href="<?= base_url('hair-transplant-in-bathinda') ?>">Bathinda</a>, <a href="<?= base_url('hair-transplant-in-chandigarh') ?>">Chandigarh</a>, <a href="<?= base_url('hair-transplant-in-mohali') ?>">Mohali</a>, <a href="<?= base_url('hair-transplant-in-panchkula') ?>">Panchkula</a>, <a href="<?= base_url('hair-transplant-in-zirakpur') ?>">Zirakpur</a>, <a href="<?= base_url('hair-transplant-in-morinda') ?>">Morinda</a>, <a href="<?= base_url('hair-transplant-in-fazilka') ?>">Fazilka</a>, <a href="<?= base_url('hair-transplant-in-shri-muktsar-sahib') ?>">Sri Muktsar Sahib</a>, <a href="<?= base_url('hair-transplant-in-sri-ganganagar') ?>">Sri Ganganagar</a> and <a href="<?= base_url('hair-transplant-in-hanumangarh') ?>">Hanumangarh</a>.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Which cities does the Bangalore clinic serve?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          The Bangalore clinic in Indiranagar serves patients from Bangalore and across south India who prefer to travel within the region.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">How does it work if there is no clinic in your city?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Most patients who travel to IHT follow the same simple steps:
        </p>
        <ul class="feature-list">
          <li><strong>Video consultation:</strong> share photos and your medical history, and the doctor gives an initial plan and graft estimate.</li>
          <li><strong>Procedure day:</strong> a hair transplant is a day procedure, so outstation patients can usually return home the same day.</li>
          <li><strong>Visits:</strong> one or two visits are usually enough in total.</li>
          <li><strong>Follow-up:</strong> check-ups during recovery can be done by video.</li>
        </ul>
        <p class="cs-text">
          Patients travelling from outside India can read about planning, travel and follow-up for <a href="<?= base_url('international-patients') ?>">international patients</a>.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="iht-cta-strip">
  <div class="container iht-cta-wrap">
    <p class="iht-cta-text">To plan your visit, <a href="<?= base_url('contact-us') ?>">book a consultation</a> with IHT Clinic® and tell the team which city you are travelling from.</p>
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
          <span>Are all IHT clinics open on weekends?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Yes. All four clinics are open Monday to Sunday, 10:30 am to 6:30 pm.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Is the cost different at each clinic?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Hair transplant at IHT starts from ₹50,000, and the final cost depends on the number of grafts and the technique rather than the city. Your quote is confirmed after the consultation.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Can I have my consultation by video and the procedure in person?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Yes. Many outstation patients start with a video consultation and visit the clinic for the procedure.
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
      "description": "IHT has clinics in Delhi, Ludhiana and Bangalore and treats patients from across India and abroad. Find your nearest clinic and how to plan your visit.",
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
          "name": "Are all IHT clinics open on weekends?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. All four clinics are open Monday to Sunday, 10:30 am to 6:30 pm."
          }
        },
        {
          "@type": "Question",
          "name": "Is the cost different at each clinic?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Hair transplant at IHT starts from ₹50,000, and the final cost depends on the number of grafts and the technique rather than the city. Your quote is confirmed after the consultation."
          }
        },
        {
          "@type": "Question",
          "name": "Can I have my consultation by video and the procedure in person?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. Many outstation patients start with a video consultation and visit the clinic for the procedure."
          }
        }
      ]
    }
  ]
}
</script>

<?= $this->endSection() ?>
