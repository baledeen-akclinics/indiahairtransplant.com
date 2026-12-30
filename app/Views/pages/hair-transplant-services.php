<?= $this->extend('layouts/app') ?>

<?= $this->section('styles') ?>
<style>.iht-about .internal-grey .cs-text a,.iht-about .internal-grey .feature-list a,.iht-about .celeb-story .cs-text a,.iht-about .celeb-story .feature-list a{color:#fff!important;text-decoration:underline;text-underline-offset:2px}.iht-steps{list-style:none;margin:14px 0 0;padding:0;display:grid;gap:12px;counter-reset:ihtstep}.iht-steps li{position:relative;margin:0;padding:14px 18px 14px 62px;background:#fff;border-radius:12px;box-shadow:0 1px 3px rgba(15,24,49,.10)}.iht-steps li::before{counter-increment:ihtstep;content:counter(ihtstep);position:absolute;left:18px;top:14px;width:30px;height:30px;border-radius:50%;background:var(--cta,#f39c12);color:#fff;font:700 14px/30px Inter,sans-serif;text-align:center}.iht-steps--plain li{padding-left:18px;border-left:4px solid var(--cta,#f39c12)}.iht-steps--plain li::before{content:none}.iht-steps h3{margin:0 0 4px;font:600 16px/1.35 Inter,sans-serif;color:#0F1831}.iht-steps p{margin:0;font-size:14.5px;line-height:1.65;color:#374151}@media (min-width:981px){.iht-about .cs-wrap:has(.iht-steps){align-items:start}}.iht-about .iht-steps{padding:0!important;margin-left:0!important}.iht-about .iht-steps--plain li{padding:14px 18px!important}.iht-about .iht-steps li{list-style:none!important}.iht-about .iht-steps h3{color:#0F1831!important}.iht-video{position:relative;width:100%;aspect-ratio:16/9;border-radius:12px;overflow:hidden;margin:0;background:#000;box-shadow:0 10px 30px rgba(0,0,0,.18)}.iht-video-sec .cs-wrap{display:grid!important;grid-template-columns:minmax(0,1.15fr) minmax(0,1fr)!important;gap:36px!important;align-items:center!important;max-width:1180px;margin-left:auto;margin-right:auto}.iht-video-sec .iht-video-col{width:100%}.iht-video-sec .cs-content{max-width:none!important;margin:0!important}.iht-video-sec .cs-content ul{display:block!important;columns:1!important;grid-template-columns:1fr!important}@media (max-width:980px){.iht-video-sec .cs-wrap{grid-template-columns:1fr!important;gap:18px!important}}.iht-video iframe{position:absolute;inset:0;width:100%;height:100%;border:0}@media (max-width:700px){.iht-about .iht-cost-table{min-width:0}.iht-about .iht-cost-table thead th,.iht-about .iht-cost-table tbody td{padding:10px 8px;font-size:13px}}.iht-img-ph{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;width:100%;max-height:520px;padding:20px;border:2px dashed #F58220;border-radius:12px;background:#fff7ea;color:#0F1831;text-align:center;font:500 14px/1.4 Inter,sans-serif}.iht-img-ph strong{color:#cc7a06;font-size:15px}.iht-img-ph em{font-style:normal;color:#4b5563;font-size:13px;max-width:320px}.iht-img-wide{margin:0 0 18px}.iht-img-wide .iht-img-ph{max-height:none}.iht-cta-text a{color:#fff!important;text-decoration:underline;text-underline-offset:2px}.celeb-story .iht-img-ph{background:#fff7ea}</style>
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
    <p class="page-sub">Every hair transplant procedure, technique and hair loss treatment offered at IHT, from FUE and Bio-FUE to PRP and GFC, with links to each in one place.</p>
    <?= $this->include('partials/hero-consult-cta') ?>
  </div>
</section>

<section class="internal-grey">
  <div class="container">
    <div class="cs-wrap">
      <div class="cs-content">
        <p class="cs-text">
          <strong>Quick answer:</strong> IHT Clinic® offers surgical hair restoration for the scalp, beard, moustache, eyebrows and body, using FUE, Bio-FUE and unshaven FUE, alongside non-surgical treatments such as PRP, GFC, low-level laser therapy and medicines. A doctor examines your scalp first and recommends the option, or combination, that suits your stage of hair loss.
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
          This page brings every service together so you can see what each one is for. If you are not sure where to start, the doctor will usually begin with a hair analysis test and a look at your family history, then explain whether you need a transplant, treatment to protect the hair you have, or both.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Which hair transplant procedures does IHT offer?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Each procedure moves healthy follicles from a donor area, usually the back of the scalp, to where hair is thin or missing. The area treated decides how the surgeon plans the graft count and the design.
        </p>
        <div class="iht-table-wrap" role="region" aria-label="Procedure, Who it is for" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Procedure</th><th>Who it is for</th></tr></thead>
            <tbody>
                <tr><td><a href="<?= base_url('male-hair-transplant') ?>">Hair transplant for men</a></td><td>Men with a receding hairline, thinning crown or more advanced pattern baldness</td></tr>
                <tr><td><a href="<?= base_url('female-hair-transplant') ?>">Hair transplant for women</a></td><td>Women with a widening parting or thinning in a defined area, once the cause has been diagnosed</td></tr>
                <tr><td><a href="<?= base_url('beard-transplant') ?>">Beard transplant</a></td><td>Patchy or uneven beard growth, or gaps after scarring</td></tr>
                <tr><td><a href="<?= base_url('moustache-transplant') ?>">Moustache transplant</a></td><td>A thin or patchy moustache</td></tr>
                <tr><td><a href="<?= base_url('eyebrow-hair-transplant') ?>">Eyebrow transplant</a></td><td>Thin, over-plucked or scarred eyebrows</td></tr>
                <tr><td><a href="<?= base_url('body-hair-transplant') ?>">Body hair transplant</a></td><td>Advanced baldness where the scalp donor area alone is not enough</td></tr>
            </tbody>
          </table>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Which techniques are used?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          The technique is the method used to remove and place the grafts. At IHT the choice depends on your donor area, the number of grafts needed and how much of your existing hair you want to keep long during the procedure.
        </p>
        <ul class="feature-list">
          <li><strong>FUE:</strong> follicles are removed one at a time, leaving tiny dot-like marks that are hard to see once the hair grows back. Read more on <a href="<?= base_url('fue-hair-transplant') ?>">FUE hair transplant</a>.</li>
          <li><strong>Bio-FUE:</strong> IHT's own approach, developed by Dr. Kapil Dua and Dr. Aman Dua, which builds on FUE with additional steps to support the grafts.</li>
          <li><strong>Unshaven FUE:</strong> for patients who do not want to shave the head, usually suited to smaller graft counts.</li>
          <li><strong>FUT:</strong> a strip of donor skin is removed and divided into grafts, leaving a linear scar at the back of the head.</li>
        </ul>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">What non-surgical hair loss treatments are available?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Not everyone needs surgery, and many people need treatment alongside it. Non-surgical options aim to slow hair loss and improve the strength of existing hair, and they are often the first step for younger patients whose hair loss is still active.
        </p>
        <div class="iht-table-wrap" role="region" aria-label="Treatment, What it does" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Treatment</th><th>What it does</th></tr></thead>
            <tbody>
                <tr><td><a href="<?= base_url('prp-hair-treatment') ?>">PRP hair treatment</a></td><td>Uses a concentrate of your own platelets to support weak follicles</td></tr>
                <tr><td><a href="<?= base_url('gfc-hair-treatment') ?>">GFC hair treatment</a></td><td>A growth factor concentrate prepared from your blood, given in sessions</td></tr>
                <tr><td><a href="<?= base_url('low-level-laser-therapy') ?>">Low-level laser therapy</a></td><td>Red light therapy for early thinning, often combined with other treatment</td></tr>
                <tr><td><a href="<?= base_url('minoxidil-for-hair-loss') ?>">Minoxidil</a></td><td>A medicine that helps prolong the growth phase of hair</td></tr>
            </tbody>
          </table>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="celeb-story-white">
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
          The right choice depends on the cause of your hair loss, how far it has progressed and whether it is still changing. At your consultation, the doctor reviews your medical history, examines the scalp with a hair analysis test and checks the strength of the donor area. If you would like a first idea before you visit, try the <a href="<?= base_url('hair-loss-assessment') ?>">online hair loss assessment</a>.
        </p>
        <p class="cs-text">
          Cost and planning are covered separately: hair transplant at IHT starts from ₹50,000, and the final figure depends on the number of grafts you need. The <a href="<?= base_url('hair-transplant-cost-calculator') ?>">graft calculator</a> gives an estimate by stage of hair loss.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="iht-cta-strip">
  <div class="container iht-cta-wrap">
    <p class="iht-cta-text">To discuss which option suits you, <a href="<?= base_url('contact-us') ?>">book a consultation</a> with IHT Clinic.</p>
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
          <span>Do I need a hair transplant or treatment first?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          It depends on your stage of hair loss and whether it is still active. Many younger patients start with medicines or PRP to protect their existing hair, and a transplant is planned once the pattern is clearer.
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
          <span>Are all services available at every IHT clinic?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          IHT has clinics in Delhi, Ludhiana and Bangalore. Ask the team when you book which services are offered at the clinic you plan to visit.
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
      "description": "Every hair transplant procedure, technique and hair loss treatment offered at IHT, from FUE and Bio-FUE to PRP and GFC, with links to each in one place.",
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
          "name": "Do I need a hair transplant or treatment first?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "It depends on your stage of hair loss and whether it is still active. Many younger patients start with medicines or PRP to protect their existing hair, and a transplant is planned once the pattern is clearer."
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
          "name": "Are all services available at every IHT clinic?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "IHT has clinics in Delhi, Ludhiana and Bangalore. Ask the team when you book which services are offered at the clinic you plan to visit."
          }
        }
      ]
    }
  ]
}
</script>

<?= $this->endSection() ?>
