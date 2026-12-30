<?= $this->extend('layouts/app') ?>

<?= $this->section('styles') ?>
<style>.iht-about .internal-grey .cs-text a,.iht-about .internal-grey .feature-list a,.iht-about .celeb-story .cs-text a,.iht-about .celeb-story .feature-list a{color:#fff!important;text-decoration:underline;text-underline-offset:2px}.iht-steps{list-style:none;margin:14px 0 0;padding:0;display:grid;gap:12px;counter-reset:ihtstep}.iht-steps li{position:relative;margin:0;padding:14px 18px 14px 62px;background:#fff;border-radius:12px;box-shadow:0 1px 3px rgba(15,24,49,.10)}.iht-steps li::before{counter-increment:ihtstep;content:counter(ihtstep);position:absolute;left:18px;top:14px;width:30px;height:30px;border-radius:50%;background:var(--cta,#f39c12);color:#fff;font:700 14px/30px Inter,sans-serif;text-align:center}.iht-steps--plain li{padding-left:18px;border-left:4px solid var(--cta,#f39c12)}.iht-steps--plain li::before{content:none}.iht-steps h3{margin:0 0 4px;font:600 16px/1.35 Inter,sans-serif;color:#0F1831}.iht-steps p{margin:0;font-size:14.5px;line-height:1.65;color:#374151}@media (min-width:981px){.iht-about .cs-wrap:has(.iht-steps){align-items:start}}.iht-about .iht-steps{padding:0!important;margin-left:0!important}.iht-about .iht-steps--plain li{padding:14px 18px!important}.iht-about .iht-steps li{list-style:none!important}.iht-about .iht-steps h3{color:#0F1831!important}.iht-video{position:relative;width:100%;aspect-ratio:16/9;border-radius:12px;overflow:hidden;margin:0;background:#000;box-shadow:0 10px 30px rgba(0,0,0,.18)}.iht-video-sec .cs-wrap{display:grid!important;grid-template-columns:minmax(0,1.15fr) minmax(0,1fr)!important;gap:36px!important;align-items:center!important;max-width:1180px;margin-left:auto;margin-right:auto}.iht-video-sec .iht-video-col{width:100%}.iht-video-sec .cs-content{max-width:none!important;margin:0!important}.iht-video-sec .cs-content ul{display:block!important;columns:1!important;grid-template-columns:1fr!important}@media (max-width:980px){.iht-video-sec .cs-wrap{grid-template-columns:1fr!important;gap:18px!important}}.iht-video iframe{position:absolute;inset:0;width:100%;height:100%;border:0}@media (max-width:700px){.iht-about .iht-cost-table{min-width:0}.iht-about .iht-cost-table thead th,.iht-about .iht-cost-table tbody td{padding:10px 8px;font-size:13px}}.iht-img-ph{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;width:100%;max-height:520px;padding:20px;border:2px dashed #F58220;border-radius:12px;background:#fff7ea;color:#0F1831;text-align:center;font:500 14px/1.4 Inter,sans-serif}.iht-img-ph strong{color:#cc7a06;font-size:15px}.iht-img-ph em{font-style:normal;color:#4b5563;font-size:13px;max-width:320px}.iht-img-wide{margin:0 0 18px}.iht-img-wide .iht-img-ph{max-height:none}.iht-cta-text a{color:#fff!important;text-decoration:underline;text-underline-offset:2px}.celeb-story .iht-img-ph{background:#fff7ea}</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="iht-about">

  <div class="brand-accent" aria-hidden="true"></div>

<section class="page-hero" role="banner" aria-label="Hair Transplant Surgeons in Ludhiana banner">
  <div class="container wrap">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= base_url() ?>">Home</a>
      <span class="sep">›</span>
      <a href="<?= base_url('hair-transplant-in-ludhiana') ?>">Hair Transplant in Ludhiana</a>
      <span class="sep">›</span>
      <span aria-current="page">Hair Transplant Surgeons in Ludhiana</span>
    </nav>

    <h1 class="page-title">Hair Transplant Surgeons in Ludhiana</h1>
    <p class="page-sub">Meet the hair transplant surgeons at IHT Ludhiana, led by Dr Kapil Dua, Past President of ISHRS, and Dr Aman Dua, Past President of AHRS India.</p>
    <?= $this->include('partials/hero-consult-cta') ?>
  </div>
</section>

<section class="internal-grey">
  <div class="container">
    <div class="cs-wrap">
      <div class="cs-content">
        <p class="cs-text">
          <strong>Quick answer:</strong> Hair transplants at IHT Ludhiana are planned and performed by IHT's surgical team under the clinical leadership of Dr Kapil Dua, Past President of the International Society of Hair Restoration Surgery (ISHRS), and Dr Aman Dua, dermatologist and Past President of AHRS India. You can ask which surgeon will see you when you book.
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
          Ludhiana is where IHT's founding doctors trained and built their practice, and the city has two IHT clinics. Patients come from across Punjab and the Tricity, including <a href="<?= base_url('hair-transplant-in-jalandhar') ?>">Jalandhar</a>, <a href="<?= base_url('hair-transplant-in-amritsar') ?>">Amritsar</a> and <a href="<?= base_url('hair-transplant-in-chandigarh') ?>">Chandigarh</a>, as well as many NRIs visiting family in Punjab.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="celeb-story">
  <div class="container">

    <h2 class="results-title">Dr Kapil Dua, Chairman and Chief Hair Transplant Surgeon</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-img">
        <img loading="lazy" src="<?= base_url('assets/images/dr-kapil-dua.webp') ?>" alt="Dr Kapil Dua, Chairman and Chief Hair Transplant Surgeon, IHT">
      </div>
      <div class="cs-content">

        <p class="cs-text">
          MBBS, MS. ABHRS Diplomate; Past President of the International Society of Hair Restoration Surgery (ISHRS), 2022 to 2023; Past President of the Asian Association of Hair Restoration Surgeons (AAHRS); Past President of AHRS India; Fellow of ISHRS. He practises at IHT's clinics in Delhi, Ludhiana and Bangalore. Read his full profile: <a href="<?= base_url('dr-kapil-dua') ?>">Dr Kapil Dua</a>.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="celeb-story-white">
  <div class="container">

    <h2 class="results-title">Dr Aman Dua, Chief Dermatologist and Hair Transplant Surgeon</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-img">
        <img loading="lazy" src="<?= base_url('assets/images/dr-aman-dua.webp') ?>" alt="Dr Aman Dua, Chief Dermatologist and Hair Transplant Surgeon, IHT">
      </div>
      <div class="cs-content">

        <p class="cs-text">
          MBBS, MD Dermatology, Dayanand Medical College and Hospital, Ludhiana; Fellow of ISHRS; Past President of AHRS India, 2023 to 2025. She leads the diagnosis-first approach to hair loss at IHT, including female hair loss. Read her full profile: <a href="<?= base_url('dr-aman-dua') ?>">Dr Aman Dua</a>.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="celeb-story">
  <div class="container">

    <h2 class="results-title">Dr Gagandeep Singh, Hair Transplant Surgeon</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-img">
        <img loading="lazy" src="<?= base_url('assets/images/dr-gagandeep-singh.webp') ?>" alt="Dr Gagandeep Singh, Hair Transplant Surgeon, IHT">
      </div>
      <div class="cs-content">

        <p class="cs-text">
          Hair transplant surgeon and Member of the Indian Association of Dermatologists, Venereologists and Leprologists (IADVL).
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">What to ask any hair transplant surgeon</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <ul class="feature-list">
          <li>Who designs the hairline and who performs extraction and implantation?</li>
          <li>How many grafts can my donor area safely provide over my lifetime?</li>
          <li>What does the quote include, and what follow-up is provided?</li>
        </ul>

      </div>
    </div>

  </div>
</section>

<section class="celeb-story">
  <div class="container">

    <h2 class="results-title">Visiting IHT Ludhiana</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-img">
        <div class="iht-img-ph" style="aspect-ratio:1200/800"><strong>Image needed (Lovepreet)</strong><span>clinic-ludhiana-sarabha-nagar-exterior.webp</span><span>1200 × 800 px</span><em>Real photo: outside of the Sarabha Nagar clinic</em></div>
      </div>
      <div class="cs-content">

        <p class="cs-text">
          Your consultation and procedure take place at IHT's two Ludhiana clinics, at 51-E, Sarabha Nagar (opposite Kipps Market) and 60, Canal Road, South City, open Monday to Sunday, 10:30 am to 6:30 pm. With one clinic in Sarabha Nagar and another on Canal Road in South City, you can choose the one closer to home. Hair transplant at IHT starts from ₹50,000; costs by graft count are on <a href="<?= base_url('hair-transplant-in-ludhiana/cost') ?>">hair transplant cost in Ludhiana</a>.
        </p>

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
          <span>Can I choose which doctor treats me?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Ask when you book. The team will tell you which surgeon is available at the clinic and on the dates you prefer.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Who developed Bio-FUE?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Bio-FUE™ was developed by Dr Kapil Dua and Dr Aman Dua.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Which Ludhiana clinic should I choose?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Either. Sarabha Nagar and South City offer consultations, and you can pick the one closer to home. Ask the team which clinic your procedure will be done at.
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
      "@id": "https://indiahairtransplant.com/hair-transplant-in-ludhiana/doctors#webpage",
      "url": "https://indiahairtransplant.com/hair-transplant-in-ludhiana/doctors",
      "name": "Hair Transplant Surgeons in Ludhiana | IHT",
      "description": "Meet the hair transplant surgeons at IHT Ludhiana, led by Dr Kapil Dua, Past President of ISHRS, and Dr Aman Dua, Past President of AHRS India.",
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
          "name": "Hair Transplant Surgeons in Ludhiana",
          "item": "https://indiahairtransplant.com/hair-transplant-in-ludhiana/doctors"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "Can I choose which doctor treats me?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Ask when you book. The team will tell you which surgeon is available at the clinic and on the dates you prefer."
          }
        },
        {
          "@type": "Question",
          "name": "Who developed Bio-FUE?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Bio-FUE™ was developed by Dr Kapil Dua and Dr Aman Dua."
          }
        },
        {
          "@type": "Question",
          "name": "Which Ludhiana clinic should I choose?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Either. Sarabha Nagar and South City offer consultations, and you can pick the one closer to home. Ask the team which clinic your procedure will be done at."
          }
        }
      ]
    }
  ]
}
</script>

<?= $this->endSection() ?>
