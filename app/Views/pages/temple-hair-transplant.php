<?= $this->extend('layouts/app') ?>

<?= $this->section('styles') ?>
<style>.iht-about .internal-grey .cs-text a,.iht-about .internal-grey .feature-list a,.iht-about .celeb-story .cs-text a,.iht-about .celeb-story .feature-list a{color:#fff!important;text-decoration:underline;text-underline-offset:2px}.iht-steps{list-style:none;margin:14px 0 0;padding:0;display:grid;gap:12px;counter-reset:ihtstep}.iht-steps li{position:relative;margin:0;padding:14px 18px 14px 62px;background:#fff;border-radius:12px;box-shadow:0 1px 3px rgba(15,24,49,.10)}.iht-steps li::before{counter-increment:ihtstep;content:counter(ihtstep);position:absolute;left:18px;top:14px;width:30px;height:30px;border-radius:50%;background:var(--cta,#f39c12);color:#fff;font:700 14px/30px Inter,sans-serif;text-align:center}.iht-steps--plain li{padding-left:18px;border-left:4px solid var(--cta,#f39c12)}.iht-steps--plain li::before{content:none}.iht-steps h3{margin:0 0 4px;font:600 16px/1.35 Inter,sans-serif;color:#0F1831}.iht-steps p{margin:0;font-size:14.5px;line-height:1.65;color:#374151}@media (min-width:981px){.iht-about .cs-wrap:has(.iht-steps){align-items:start}}.iht-about .iht-steps{padding:0!important;margin-left:0!important}.iht-about .iht-steps--plain li{padding:14px 18px!important}.iht-about .iht-steps li{list-style:none!important}.iht-about .iht-steps h3{color:#0F1831!important}.iht-video{position:relative;width:100%;aspect-ratio:16/9;border-radius:12px;overflow:hidden;margin:0;background:#000;box-shadow:0 10px 30px rgba(0,0,0,.18)}.iht-video-sec .cs-wrap{display:grid!important;grid-template-columns:minmax(0,1.15fr) minmax(0,1fr)!important;gap:36px!important;align-items:center!important;max-width:1180px;margin-left:auto;margin-right:auto}.iht-video-sec .iht-video-col{width:100%}.iht-video-sec .cs-content{max-width:none!important;margin:0!important}.iht-video-sec .cs-content ul{display:block!important;columns:1!important;grid-template-columns:1fr!important}@media (max-width:980px){.iht-video-sec .cs-wrap{grid-template-columns:1fr!important;gap:18px!important}}.iht-video iframe{position:absolute;inset:0;width:100%;height:100%;border:0}@media (max-width:700px){.iht-about .iht-cost-table{min-width:0}.iht-about .iht-cost-table thead th,.iht-about .iht-cost-table tbody td{padding:10px 8px;font-size:13px}}.iht-img-ph{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;width:100%;max-height:520px;padding:20px;border:2px dashed #F58220;border-radius:12px;background:#fff7ea;color:#0F1831;text-align:center;font:500 14px/1.4 Inter,sans-serif}.iht-img-ph strong{color:#cc7a06;font-size:15px}.iht-img-ph em{font-style:normal;color:#4b5563;font-size:13px;max-width:320px}.iht-img-wide{margin:0 0 18px}.iht-img-wide .iht-img-ph{max-height:none}.iht-cta-text a{color:#fff!important;text-decoration:underline;text-underline-offset:2px}.celeb-story .iht-img-ph{background:#fff7ea}</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="iht-about">

  <div class="brand-accent" aria-hidden="true"></div>

<section class="page-hero" role="banner" aria-label="Temple Hair Transplant: Treating Recession at the Temples banner">
  <div class="container wrap">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= base_url() ?>">Home</a>
      <span class="sep">›</span>
      <a href="<?= base_url('hair-transplant') ?>">Hair Transplant</a>
      <span class="sep">›</span>
      <span aria-current="page">Temple Hair Transplant: Treating Recession at the Temples</span>
    </nav>

    <h1 class="page-title">Temple Hair Transplant: Treating Recession at the Temples</h1>
    <p class="page-sub">Hair receding at the temples? See how IHT plans a temple hair transplant to frame the face naturally, who it suits and how long results take.</p>
    <?= $this->include('partials/hero-consult-cta') ?>
  </div>
</section>

<section class="internal-grey">
  <div class="container">
    <div class="cs-wrap">
      <div class="cs-content">
        <p class="cs-text">
          <strong>Quick answer:</strong> A temple hair transplant restores hair at the corners of the forehead, where recession often creates an M-shaped hairline. Grafts from the donor area are placed at a very low angle to match the flat growth of temple hair. It is often planned together with the front hairline so the two blend into one natural frame for the face.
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
          Temple recession is one of the earliest signs of male pattern hair loss. Some recession at the temples is normal as men mature, so the first question is whether treatment is needed at all, and how much.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="celeb-story">
  <div class="container">

    <h2 class="results-title">What is the difference between temple recession and temple points?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-img">
        <div class="iht-img-ph" style="aspect-ratio:533/610"><strong>Image needed (Lovepreet)</strong><span>temple-recession-vs-temple-points.webp</span><span>533 × 610 px</span><em>Diagram labelling temple recession (M shape) and temple points (beside the eyes)</em></div>
      </div>
      <div class="cs-content">

        <p class="cs-text">
          Two areas are often confused. <strong>Temple recession</strong> is the hair loss at the corners of the forehead that forms an M shape. <strong>Temple points</strong> are the small triangles of hair above the ears, beside the eyes, which help frame the face from the side. A transplant can address either, and the surgeon will explain which one matters for your face.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="celeb-story-white">
  <div class="container">

    <h2 class="results-title">Who is suitable for a temple hair transplant?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-img">
        <div class="iht-img-ph" style="aspect-ratio:533/610"><strong>Image needed (Lovepreet)</strong><span>temple-hair-transplant-candidate.webp</span><span>533 × 610 px</span><em>Who is suitable for a temple transplant</em></div>
      </div>
      <div class="cs-content">

        <p class="cs-text">
          You may be suitable if temple recession has been stable, your donor area is healthy and the treatment will still look right as you age. Filling the temples completely in a younger man can look unnatural later if the hair behind continues to thin, so the surgeon may suggest a softer correction. Medicines may also be advised to protect existing hair. More on early hair loss is on <a href="<?= base_url('hair-loss-in-men') ?>">hair loss in men</a>.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Why is temple work delicate?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <ul class="feature-list">
          <li>Temple hair grows almost flat against the skin and changes direction across a small area</li>
          <li>Fine single-hair grafts are needed to avoid a harsh edge</li>
          <li>The temples must blend with the <a href="<?= base_url('hairline-hair-transplant') ?>">hairline</a> so the face is framed evenly on both sides</li>
        </ul>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">What does the procedure involve?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          The procedure uses FUE or Bio-FUE under local anaesthesia and is done as a day procedure. The surgeon marks the planned shape beforehand and places each graft at the angle and direction of your natural temple hair.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">When do results show?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Transplanted hairs usually shed in the first few weeks, and new growth starts after a few months. Like the hairline, the temples typically mature over 9 to 12 months. Results vary with hair type and donor quality.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="iht-cta-strip">
  <div class="container iht-cta-wrap">
    <p class="iht-cta-text">To find out whether your temples can be restored naturally, <a href="<?= base_url('contact-us') ?>">book a consultation</a> with IHT Clinic®.</p>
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
          <span>Can temples be treated without the hairline?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Yes, if the rest of the hairline is strong. Often the two are treated together so they blend.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>How many grafts do the temples need?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          It depends on the size of the recession on each side. The surgeon estimates this after examining your scalp.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>What does a temple hair transplant cost?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Hair transplant at IHT starts from ₹50,000, and the cost depends on the number of grafts. See <a href="<?= base_url('hair-transplant-cost') ?>">hair transplant cost in India</a>.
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
      "@id": "https://indiahairtransplant.com/temple-hair-transplant#webpage",
      "url": "https://indiahairtransplant.com/temple-hair-transplant",
      "name": "Temple Hair Transplant in India | IHT",
      "description": "Hair receding at the temples? See how IHT plans a temple hair transplant to frame the face naturally, who it suits and how long results take.",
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
          "name": "Temple Hair Transplant: Treating Recession at the Temples",
          "item": "https://indiahairtransplant.com/temple-hair-transplant"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "Can temples be treated without the hairline?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, if the rest of the hairline is strong. Often the two are treated together so they blend."
          }
        },
        {
          "@type": "Question",
          "name": "How many grafts do the temples need?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "It depends on the size of the recession on each side. The surgeon estimates this after examining your scalp."
          }
        },
        {
          "@type": "Question",
          "name": "What does a temple hair transplant cost?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Hair transplant at IHT starts from ₹50,000, and the cost depends on the number of grafts. See hair transplant cost in India."
          }
        }
      ]
    }
  ]
}
</script>

<?= $this->endSection() ?>
