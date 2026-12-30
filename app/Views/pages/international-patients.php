<?= $this->extend('layouts/app') ?>

<?= $this->section('styles') ?>
<style>.iht-about .internal-grey .cs-text a,.iht-about .internal-grey .feature-list a,.iht-about .celeb-story .cs-text a,.iht-about .celeb-story .feature-list a{color:#fff!important;text-decoration:underline;text-underline-offset:2px}.iht-steps{list-style:none;margin:14px 0 0;padding:0;display:grid;gap:12px;counter-reset:ihtstep}.iht-steps li{position:relative;margin:0;padding:14px 18px 14px 62px;background:#fff;border-radius:12px;box-shadow:0 1px 3px rgba(15,24,49,.10)}.iht-steps li::before{counter-increment:ihtstep;content:counter(ihtstep);position:absolute;left:18px;top:14px;width:30px;height:30px;border-radius:50%;background:var(--cta,#f39c12);color:#fff;font:700 14px/30px Inter,sans-serif;text-align:center}.iht-steps--plain li{padding-left:18px;border-left:4px solid var(--cta,#f39c12)}.iht-steps--plain li::before{content:none}.iht-steps h3{margin:0 0 4px;font:600 16px/1.35 Inter,sans-serif;color:#0F1831}.iht-steps p{margin:0;font-size:14.5px;line-height:1.65;color:#374151}@media (min-width:981px){.iht-about .cs-wrap:has(.iht-steps){align-items:start}}.iht-about .iht-steps{padding:0!important;margin-left:0!important}.iht-about .iht-steps--plain li{padding:14px 18px!important}.iht-about .iht-steps li{list-style:none!important}.iht-about .iht-steps h3{color:#0F1831!important}.iht-video{position:relative;width:100%;aspect-ratio:16/9;border-radius:12px;overflow:hidden;margin:0;background:#000;box-shadow:0 10px 30px rgba(0,0,0,.18)}.iht-video-sec .cs-wrap{display:grid!important;grid-template-columns:minmax(0,1.15fr) minmax(0,1fr)!important;gap:36px!important;align-items:center!important;max-width:1180px;margin-left:auto;margin-right:auto}.iht-video-sec .iht-video-col{width:100%}.iht-video-sec .cs-content{max-width:none!important;margin:0!important}.iht-video-sec .cs-content ul{display:block!important;columns:1!important;grid-template-columns:1fr!important}@media (max-width:980px){.iht-video-sec .cs-wrap{grid-template-columns:1fr!important;gap:18px!important}}.iht-video iframe{position:absolute;inset:0;width:100%;height:100%;border:0}@media (max-width:700px){.iht-about .iht-cost-table{min-width:0}.iht-about .iht-cost-table thead th,.iht-about .iht-cost-table tbody td{padding:10px 8px;font-size:13px}}.iht-img-ph{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;width:100%;max-height:520px;padding:20px;border:2px dashed #F58220;border-radius:12px;background:#fff7ea;color:#0F1831;text-align:center;font:500 14px/1.4 Inter,sans-serif}.iht-img-ph strong{color:#cc7a06;font-size:15px}.iht-img-ph em{font-style:normal;color:#4b5563;font-size:13px;max-width:320px}.iht-img-wide{margin:0 0 18px}.iht-img-wide .iht-img-ph{max-height:none}.iht-cta-text a{color:#fff!important;text-decoration:underline;text-underline-offset:2px}.celeb-story .iht-img-ph{background:#fff7ea}</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="iht-about">

  <div class="brand-accent" aria-hidden="true"></div>

<section class="page-hero" role="banner" aria-label="Hair Transplant in India for International Patients banner">
  <div class="container wrap">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= base_url() ?>">Home</a>
      <span class="sep">›</span>
      <span aria-current="page">Hair Transplant in India for International Patients</span>
    </nav>

    <h1 class="page-title">Hair Transplant in India for International Patients</h1>
    <p class="page-sub">Planning a hair transplant in India from abroad? See how IHT's video consultation, day procedure, short stay and video follow-up work.</p>
    <?= $this->include('partials/hero-consult-cta') ?>
  </div>
</section>

<section class="internal-grey">
  <div class="container">
    <div class="cs-wrap">
      <div class="cs-content">
        <p class="cs-text">
          <strong>Quick answer:</strong> International patients can plan a hair transplant at IHT Clinic® without a long stay in India. You start with a video consultation, receive a graft estimate and quote, then travel for the procedure, which is done as a day procedure. Most patients need only one or two clinic visits, and follow-up during recovery is done by video once you are home.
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
          Many of IHT's patients live outside India, including NRIs visiting family and people who travel specifically for treatment. This page explains how planning works from abroad, which clinic to choose and what to expect before and after the procedure.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">How does planning work from abroad?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <div class="iht-img-wide"><div class="">
        <div class="iht-img-ph" style="aspect-ratio:1200/500"><strong>Image needed (Lovepreet)</strong><span>international-patient-journey.webp</span><span>1200 × 500 px</span><em>4 steps: video consultation, plan and quote, procedure in India, video follow-up at home</em></div>
      </div></div>
        <div class="iht-table-wrap" role="region" aria-label="Step, What happens" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Step</th><th>What happens</th></tr></thead>
            <tbody>
                <tr><td>1. Video consultation</td><td>Share clear photos of your scalp and your medical history. The doctor assesses your hair loss, donor area and suitability.</td></tr>
                <tr><td>2. Plan and quote</td><td>You receive an estimate of the grafts you need, the technique and a written quote, so you can plan travel dates.</td></tr>
                <tr><td>3. Procedure in India</td><td>The transplant is done at your chosen clinic as a day procedure. Most patients need only one or two visits in total.</td></tr>
                <tr><td>4. Recovery at home</td><td>Aftercare instructions are explained before you leave, and follow-up check-ups are done by video.</td></tr>
            </tbody>
          </table>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Which IHT clinic should you choose?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Choose the clinic closest to where you will stay or where you land. The <a href="<?= base_url('hair-transplant-in-delhi') ?>">Delhi clinic</a> in Greater Kailash-I suits patients flying into Delhi, the two Ludhiana clinics suit those visiting family in Punjab, and the Bangalore clinic in Indiranagar suits patients travelling to south India. Addresses and hours for all four are on <a href="<?= base_url('our-clinics') ?>">our clinics</a>.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">How much does a hair transplant cost for international patients?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          The cost is the same structure for every patient: a hair transplant at IHT starts from ₹50,000, and the final cost depends on the number of grafts you need and the technique. The quoted cost includes the surgery, the surgeon, operation theatre charges and the medication involved. No-cost EMI options are also available through Indian finance providers. See <a href="<?= base_url('hair-transplant-cost') ?>">hair transplant cost in India</a> for graft-wise ranges.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">How should you prepare before you travel?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <ul class="feature-list">
          <li>Tell the doctor about every medicine you take, including blood thinners and supplements, so you know which to pause and when</li>
          <li>Bring recent blood test reports if you have them, and details of any medical conditions</li>
          <li>Plan loose, button-up clothing for the procedure day and a soft cap for the journey home</li>
          <li>Leave a few days before any long flight home so the team can check the scalp, as advised at your consultation</li>
        </ul>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">What about aftercare once you are home?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          You will receive written instructions on washing, sleeping, medicines and what is normal during healing. Check-ups during recovery are done by video, so the team can see progress and answer questions without another trip. Growth takes time: the hairline and mid-scalp usually take 9 to 12 months to mature, and the crown can take up to 12 months.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="iht-cta-strip">
  <div class="container iht-cta-wrap">
    <p class="iht-cta-text">To start planning from abroad, <a href="<?= base_url('contact-us') ?>">book a consultation</a> and ask for a video appointment.</p>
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
          <span>How many days should I plan to stay in India?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          The procedure is done in a day, and most patients need one or two visits in total. The doctor will advise how long to stay before a long flight, based on your procedure.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Can I have the consultation before I book my flights?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Yes. The video consultation and quote come first, so you can confirm the plan before you book travel.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Can I fly soon after a hair transplant?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Ask the doctor at your consultation. The advice depends on the size of your procedure and how the scalp is healing.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Will I need to come back to India for check-ups?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Usually not. Follow-up during recovery is done by video.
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
      "@id": "https://indiahairtransplant.com/international-patients#webpage",
      "url": "https://indiahairtransplant.com/international-patients",
      "name": "Hair Transplant in India for International Patients | IHT",
      "description": "Planning a hair transplant in India from abroad? See how IHT's video consultation, day procedure, short stay and video follow-up work.",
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
          "name": "Hair Transplant in India for International Patients",
          "item": "https://indiahairtransplant.com/international-patients"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "How many days should I plan to stay in India?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "The procedure is done in a day, and most patients need one or two visits in total. The doctor will advise how long to stay before a long flight, based on your procedure."
          }
        },
        {
          "@type": "Question",
          "name": "Can I have the consultation before I book my flights?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. The video consultation and quote come first, so you can confirm the plan before you book travel."
          }
        },
        {
          "@type": "Question",
          "name": "Can I fly soon after a hair transplant?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Ask the doctor at your consultation. The advice depends on the size of your procedure and how the scalp is healing."
          }
        },
        {
          "@type": "Question",
          "name": "Will I need to come back to India for check-ups?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Usually not. Follow-up during recovery is done by video."
          }
        }
      ]
    }
  ]
}
</script>

<?= $this->endSection() ?>
