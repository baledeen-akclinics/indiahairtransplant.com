<?= $this->extend('layouts/app') ?>

<?= $this->section('styles') ?>
<style>.iht-about .internal-grey .cs-text a,.iht-about .internal-grey .feature-list a,.iht-about .celeb-story .cs-text a,.iht-about .celeb-story .feature-list a{color:#fff!important;text-decoration:underline;text-underline-offset:2px}.iht-steps{list-style:none;margin:14px 0 0;padding:0;display:grid;gap:12px;counter-reset:ihtstep}.iht-steps li{position:relative;margin:0;padding:14px 18px 14px 62px;background:#fff;border-radius:12px;box-shadow:0 1px 3px rgba(15,24,49,.10)}.iht-steps li::before{counter-increment:ihtstep;content:counter(ihtstep);position:absolute;left:18px;top:14px;width:30px;height:30px;border-radius:50%;background:var(--cta,#f39c12);color:#fff;font:700 14px/30px Inter,sans-serif;text-align:center}.iht-steps--plain li{padding-left:18px;border-left:4px solid var(--cta,#f39c12)}.iht-steps--plain li::before{content:none}.iht-steps h3{margin:0 0 4px;font:600 16px/1.35 Inter,sans-serif;color:#0F1831}.iht-steps p{margin:0;font-size:14.5px;line-height:1.65;color:#374151}@media (min-width:981px){.iht-about .cs-wrap:has(.iht-steps){align-items:start}}.iht-about .iht-steps{padding:0!important;margin-left:0!important}.iht-about .iht-steps--plain li{padding:14px 18px!important}.iht-about .iht-steps li{list-style:none!important}.iht-about .iht-steps h3{color:#0F1831!important}.iht-video{position:relative;width:100%;aspect-ratio:16/9;border-radius:12px;overflow:hidden;margin:0;background:#000;box-shadow:0 10px 30px rgba(0,0,0,.18)}.iht-video-sec .cs-wrap{display:grid!important;grid-template-columns:minmax(0,1.15fr) minmax(0,1fr)!important;gap:36px!important;align-items:center!important;max-width:1180px;margin-left:auto;margin-right:auto}.iht-video-sec .iht-video-col{width:100%}.iht-video-sec .cs-content{max-width:none!important;margin:0!important}.iht-video-sec .cs-content ul{display:block!important;columns:1!important;grid-template-columns:1fr!important}@media (max-width:980px){.iht-video-sec .cs-wrap{grid-template-columns:1fr!important;gap:18px!important}}.iht-video iframe{position:absolute;inset:0;width:100%;height:100%;border:0}@media (max-width:700px){.iht-about .iht-cost-table{min-width:0}.iht-about .iht-cost-table thead th,.iht-about .iht-cost-table tbody td{padding:10px 8px;font-size:13px}}.iht-img-ph{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;width:100%;max-height:520px;padding:20px;border:2px dashed #F58220;border-radius:12px;background:#fff7ea;color:#0F1831;text-align:center;font:500 14px/1.4 Inter,sans-serif}.iht-img-ph strong{color:#cc7a06;font-size:15px}.iht-img-ph em{font-style:normal;color:#4b5563;font-size:13px;max-width:320px}.iht-img-wide{margin:0 0 18px}.iht-img-wide .iht-img-ph{max-height:none}.iht-cta-text a{color:#fff!important;text-decoration:underline;text-underline-offset:2px}.celeb-story .iht-img-ph{background:#fff7ea}</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="iht-about">

  <div class="brand-accent" aria-hidden="true"></div>

<section class="page-hero" role="banner" aria-label="Our Hair Transplant Clinics in Delhi, Ludhiana and Bangalore banner">
  <div class="container wrap">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= base_url() ?>">Home</a>
      <span class="sep">›</span>
      <span aria-current="page">Our Hair Transplant Clinics in Delhi, Ludhiana and Bangalore</span>
    </nav>

    <h1 class="page-title">Our Hair Transplant Clinics in Delhi, Ludhiana and Bangalore</h1>
    <p class="page-sub">Addresses, opening hours and directions for IHT's four hair transplant clinics in Delhi, Ludhiana and Bangalore, and what to expect on your first visit.</p>
    <?= $this->include('partials/hero-consult-cta') ?>
  </div>
</section>

<section class="internal-grey">
  <div class="container">
    <div class="cs-wrap">
      <div class="cs-content">
        <p class="cs-text">
          <strong>Quick answer:</strong> IHT Clinic® has four clinics, all open Monday to Sunday from 10:30 am to 6:30 pm: M-20, Greater Kailash-I in New Delhi; 51-E, Sarabha Nagar and 60, Canal Road, South City in Ludhiana; and 149, 10th Cross Road, Indiranagar in Bangalore. You can call +91 97809 83427 to book a visit at any of them.
        </p>
      </div>
    </div>
  </div>
</section>

<section class="celeb-story-white">
  <div class="container">

    <h2 class="results-title">IHT Clinic, Delhi (Greater Kailash-I)</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-img">
        <div class="iht-img-ph" style="aspect-ratio:1200/800"><strong>Image needed (Lovepreet)</strong><span>clinic-delhi-gk1-exterior.webp</span><span>1200 × 800 px</span><em>Real photo: outside of the Delhi clinic, Greater Kailash-I (also needed: clinic-delhi-gk1-reception.webp)</em></div>
      </div>
      <div class="cs-content">

        <p class="cs-text">
          The Delhi clinic is in Greater Kailash-I, a residential area of south Delhi, close to M Block Market. The nearest Delhi Metro station is Greater Kailash on the Magenta Line. Patients from across Delhi NCR, Uttar Pradesh, Uttarakhand and Rajasthan plan their procedure here. More about treatment at this clinic is on <a href="<?= base_url('hair-transplant-in-delhi') ?>">hair transplant in Delhi</a>.
        </p>
        <div class="iht-table-wrap" role="region" aria-label="Address, M-20, Greater Kailash-I, near M Block Market, New Delhi 110048" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Address</th><th>M-20, Greater Kailash-I, near M Block Market, New Delhi 110048</th></tr></thead>
            <tbody>
                <tr><td>Hours</td><td>Monday to Sunday, 10:30 am to 6:30 pm</td></tr>
                <tr><td>Phone</td><td>+91 97809 83427</td></tr>
                <tr><td>Nearest metro</td><td>Greater Kailash (Magenta Line)</td></tr>
            </tbody>
          </table>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="celeb-story">
  <div class="container">

    <h2 class="results-title">IHT Clinics, Ludhiana (Sarabha Nagar and South City)</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-img">
        <div class="iht-img-ph" style="aspect-ratio:1200/800"><strong>Image needed (Lovepreet)</strong><span>clinic-ludhiana-sarabha-nagar-exterior.webp</span><span>1200 × 800 px</span><em>Real photos: outside of the Sarabha Nagar and South City clinics (also needed: both reception photos)</em></div>
      </div>
      <div class="cs-content">

        <p class="cs-text">
          Ludhiana has two IHT clinics, which makes it easy for patients from across Punjab and the Tricity to choose the one closer to them. The Sarabha Nagar clinic is opposite Kipps Market, and the South City clinic is on Canal Road in Aggar Nagar. Read more on <a href="<?= base_url('hair-transplant-in-ludhiana') ?>">hair transplant in Ludhiana</a>.
        </p>
        <div class="iht-table-wrap" role="region" aria-label="Clinic, Address" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Clinic</th><th>Address</th></tr></thead>
            <tbody>
                <tr><td>Sarabha Nagar</td><td>51-E, Sarabha Nagar, opposite Kipps Market, Ludhiana 141001</td></tr>
                <tr><td>South City</td><td>60, Canal Road, South End, Aggar Nagar, Ludhiana</td></tr>
                <tr><td>Hours (both)</td><td>Monday to Sunday, 10:30 am to 6:30 pm</td></tr>
                <tr><td>Phone</td><td>+91 97809 83427</td></tr>
            </tbody>
          </table>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="celeb-story-white">
  <div class="container">

    <h2 class="results-title">IHT Clinic, Bangalore (Indiranagar)</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-img">
        <div class="iht-img-ph" style="aspect-ratio:1200/800"><strong>Image needed (Lovepreet)</strong><span>clinic-bangalore-indiranagar-exterior.webp</span><span>1200 × 800 px</span><em>Real photo: outside of the Indiranagar clinic (also needed: clinic-bangalore-indiranagar-reception.webp)</em></div>
      </div>
      <div class="cs-content">

        <p class="cs-text">
          The Bangalore clinic is on 10th Cross Road in Indiranagar and serves patients from Bangalore and across south India. More on treatment here is on <a href="<?= base_url('hair-transplant-in-bangalore') ?>">hair transplant in Bangalore</a>.
        </p>
        <div class="iht-table-wrap" role="region" aria-label="Address, 149, 10th Cross Road, Indiranagar, Bangalore" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Address</th><th>149, 10th Cross Road, Indiranagar, Bangalore</th></tr></thead>
            <tbody>
                <tr><td>Hours</td><td>Monday to Sunday, 10:30 am to 6:30 pm</td></tr>
                <tr><td>Phone</td><td>+91 97809 83427</td></tr>
            </tbody>
          </table>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">What happens on your first visit?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Your first visit is a consultation with a doctor, not a sales meeting. It usually includes:
        </p>
        <ul class="feature-list">
          <li>A conversation about your hair loss, family history, health and any medicines you take</li>
          <li>A hair analysis test to check the scalp, the pattern of loss and the strength of your donor area</li>
          <li>A clear explanation of your options, which may be medicines, PRP or GFC, a hair transplant or a combination</li>
          <li>If a transplant suits you, an estimate of the grafts needed and a written quote, with no-cost EMI options if you want them</li>
        </ul>
        <p class="cs-text">
          Bring a list of your current medicines and any recent blood test reports. If you cannot visit first, a video consultation is also available.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Which doctors will you meet?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Surgical planning at IHT is led by <a href="<?= base_url('dr-kapil-dua') ?>">Dr. Kapil Dua</a>, Chief Hair Transplant Surgeon and Past President of the International Society of Hair Restoration Surgery, with <a href="<?= base_url('dr-aman-dua') ?>">Dr. Aman Dua</a>, dermatologist and Past President of AHRS India, and Dr. Gagandeep Singh, hair transplant surgeon. Ask when you book which doctor will see you at your chosen clinic.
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
          <span>Do I need an appointment?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Yes, booking ahead is recommended so a doctor has time for a proper consultation. Call +91 97809 83427 or <a href="<?= base_url('contact-us') ?>">book a consultation</a> online.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Are the clinics open on Sundays?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Yes. All four clinics are open every day, including Sunday, from 10:30 am to 6:30 pm.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Can I be treated at one clinic and follow up at another?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Ask the team at your consultation. Follow-up appointments can also be done by video.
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
      "@id": "https://indiahairtransplant.com/our-clinics#webpage",
      "url": "https://indiahairtransplant.com/our-clinics",
      "name": "IHT Clinics in Delhi, Ludhiana and Bangalore",
      "description": "Addresses, opening hours and directions for IHT's four hair transplant clinics in Delhi, Ludhiana and Bangalore, and what to expect on your first visit.",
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
          "name": "Our Hair Transplant Clinics in Delhi, Ludhiana and Bangalore",
          "item": "https://indiahairtransplant.com/our-clinics"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "Do I need an appointment?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, booking ahead is recommended so a doctor has time for a proper consultation. Call +91 97809 83427 or book a consultation online."
          }
        },
        {
          "@type": "Question",
          "name": "Are the clinics open on Sundays?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. All four clinics are open every day, including Sunday, from 10:30 am to 6:30 pm."
          }
        },
        {
          "@type": "Question",
          "name": "Can I be treated at one clinic and follow up at another?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Ask the team at your consultation. Follow-up appointments can also be done by video."
          }
        }
      ]
    }
  ]
}
</script>

<?= $this->endSection() ?>
