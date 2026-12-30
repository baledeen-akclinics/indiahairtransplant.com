<?= $this->extend('layouts/app') ?>

<?= $this->section('styles') ?>
<style>.iht-about .internal-grey .cs-text a,.iht-about .internal-grey .feature-list a,.iht-about .celeb-story .cs-text a,.iht-about .celeb-story .feature-list a{color:#fff!important;text-decoration:underline;text-underline-offset:2px}.iht-steps{list-style:none;margin:14px 0 0;padding:0;display:grid;gap:12px;counter-reset:ihtstep}.iht-steps li{position:relative;margin:0;padding:14px 18px 14px 62px;background:#fff;border-radius:12px;box-shadow:0 1px 3px rgba(15,24,49,.10)}.iht-steps li::before{counter-increment:ihtstep;content:counter(ihtstep);position:absolute;left:18px;top:14px;width:30px;height:30px;border-radius:50%;background:var(--cta,#f39c12);color:#fff;font:700 14px/30px Inter,sans-serif;text-align:center}.iht-steps--plain li{padding-left:18px;border-left:4px solid var(--cta,#f39c12)}.iht-steps--plain li::before{content:none}.iht-steps h3{margin:0 0 4px;font:600 16px/1.35 Inter,sans-serif;color:#0F1831}.iht-steps p{margin:0;font-size:14.5px;line-height:1.65;color:#374151}@media (min-width:981px){.iht-about .cs-wrap:has(.iht-steps){align-items:start}}.iht-about .iht-steps{padding:0!important;margin-left:0!important}.iht-about .iht-steps--plain li{padding:14px 18px!important}.iht-about .iht-steps li{list-style:none!important}.iht-about .iht-steps h3{color:#0F1831!important}.iht-video{position:relative;width:100%;aspect-ratio:16/9;border-radius:12px;overflow:hidden;margin:0;background:#000;box-shadow:0 10px 30px rgba(0,0,0,.18)}.iht-video-sec .cs-wrap{display:grid!important;grid-template-columns:minmax(0,1.15fr) minmax(0,1fr)!important;gap:36px!important;align-items:center!important;max-width:1180px;margin-left:auto;margin-right:auto}.iht-video-sec .iht-video-col{width:100%}.iht-video-sec .cs-content{max-width:none!important;margin:0!important}.iht-video-sec .cs-content ul{display:block!important;columns:1!important;grid-template-columns:1fr!important}@media (max-width:980px){.iht-video-sec .cs-wrap{grid-template-columns:1fr!important;gap:18px!important}}.iht-video iframe{position:absolute;inset:0;width:100%;height:100%;border:0}@media (max-width:700px){.iht-about .iht-cost-table{min-width:0}.iht-about .iht-cost-table thead th,.iht-about .iht-cost-table tbody td{padding:10px 8px;font-size:13px}}.iht-img-ph{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;width:100%;max-height:520px;padding:20px;border:2px dashed #F58220;border-radius:12px;background:#fff7ea;color:#0F1831;text-align:center;font:500 14px/1.4 Inter,sans-serif}.iht-img-ph strong{color:#cc7a06;font-size:15px}.iht-img-ph em{font-style:normal;color:#4b5563;font-size:13px;max-width:320px}.iht-img-wide{margin:0 0 18px}.iht-img-wide .iht-img-ph{max-height:none}.iht-cta-text a{color:#fff!important;text-decoration:underline;text-underline-offset:2px}.celeb-story .iht-img-ph{background:#fff7ea}</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="iht-about">

  <div class="brand-accent" aria-hidden="true"></div>

<section class="page-hero" role="banner" aria-label="Crown Hair Transplant: Restoring Thinning at the Vertex banner">
  <div class="container wrap">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= base_url() ?>">Home</a>
      <span class="sep">›</span>
      <a href="<?= base_url('hair-transplant') ?>">Hair Transplant</a>
      <span class="sep">›</span>
      <span aria-current="page">Crown Hair Transplant: Restoring Thinning at the Vertex</span>
    </nav>

    <h1 class="page-title">Crown Hair Transplant: Restoring Thinning at the Vertex</h1>
    <p class="page-sub">Thinning at the crown? See how a crown hair transplant is planned at IHT, who is suitable, how many grafts it may need and how long growth takes.</p>
    <?= $this->include('partials/hero-consult-cta') ?>
  </div>
</section>

<section class="internal-grey">
  <div class="container">
    <div class="cs-wrap">
      <div class="cs-content">
        <p class="cs-text">
          <strong>Quick answer:</strong> A crown hair transplant moves healthy follicles from the donor area to thinning hair at the top back of the head, known as the crown or vertex. Because the crown has a natural swirl and can keep thinning over time, it needs careful planning of density and direction. Growth at the crown can take up to 12 months to mature.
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
          Thinning at the crown is often noticed late, usually in a photo or a mirror at a barber's. It is a common part of male pattern hair loss, and in some men it is the first area to thin. A transplant can help, but the crown is planned differently from the hairline.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="celeb-story">
  <div class="container">

    <h2 class="results-title">Why is the crown planned differently?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-img">
        <div class="iht-img-ph" style="aspect-ratio:533/610"><strong>Image needed (Lovepreet)</strong><span>crown-swirl-graft-direction.webp</span><span>533 × 610 px</span><em>Top view of the crown showing the natural swirl and graft direction</em></div>
      </div>
      <div class="cs-content">

        <p class="cs-text">
          Three things make the crown more demanding than the front of the scalp:
        </p>
        <ul class="feature-list">
          <li><strong>The swirl:</strong> hair at the crown grows outwards in a circular pattern from a central point, so each graft must follow that direction to look natural.</li>
          <li><strong>Ongoing loss:</strong> the crown can continue to widen for years, so a transplant has to allow for hair that may be lost later.</li>
          <li><strong>Donor priorities:</strong> donor hair is limited. For many men the hairline is the higher priority for the face, so the surgeon plans how grafts are shared between the front and the crown over a lifetime.</li>
        </ul>

      </div>
    </div>

  </div>
</section>

<section class="celeb-story-white">
  <div class="container">

    <h2 class="results-title">Who is suitable for a crown hair transplant?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-img">
        <div class="iht-img-ph" style="aspect-ratio:533/610"><strong>Image needed (Lovepreet)</strong><span>crown-hair-transplant-candidate.webp</span><span>533 × 610 px</span><em>Who is suitable for a crown transplant: stable loss, healthy donor area, realistic expectations</em></div>
      </div>
      <div class="cs-content">

        <p class="cs-text">
          You may be suitable if your hair loss has been stable for a while, your donor area is healthy and your expectations are realistic. Men in their twenties with active crown thinning are often advised to start with medicines first, because transplanting too early into an area that is still changing can leave an uneven result later. A doctor confirms suitability after a hair analysis test.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">How many grafts does the crown need?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          The number depends on the size of the thinning area, how much native hair is still present and your hair characteristics. The surgeon measures the area at your consultation and gives an estimate. For a first idea by stage of hair loss, use the <a href="<?= base_url('hair-transplant-cost-calculator') ?>">graft calculator</a>.
        </p>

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
          The procedure is the same as any FUE or <a href="<?= base_url('bio-fue-hair-transplant') ?>">Bio-FUE</a> transplant: grafts are extracted one at a time under local anaesthesia and placed to follow the crown's natural swirl. It is a day procedure, and most patients go home the same day.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">How long does crown growth take?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <div class="iht-table-wrap" role="region" aria-label="Time after surgery, What usually happens" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Time after surgery</th><th>What usually happens</th></tr></thead>
            <tbody>
                <tr><td>First 2 weeks</td><td>Small crusts form and fall away; the scalp settles</td></tr>
                <tr><td>Weeks 2 to 8</td><td>Transplanted hairs commonly shed, which is expected</td></tr>
                <tr><td>Months 3 to 6</td><td>New hairs begin to grow, often fine at first</td></tr>
                <tr><td>Up to 12 months</td><td>The crown fills in and thickens; it is often the slowest area to mature</td></tr>
            </tbody>
          </table>
        </div>
        <p class="cs-text">
          Results vary between patients, and the final density depends on your hair type, the number of grafts and whether surrounding hair continues to thin.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="iht-cta-strip">
  <div class="container iht-cta-wrap">
    <p class="iht-cta-text">To find out whether your crown can be restored, <a href="<?= base_url('contact-us') ?>">book a consultation</a> with IHT Clinic®.</p>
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
          <span>Can the crown and hairline be done together?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Sometimes, if the donor area allows. The surgeon may suggest treating the front first and the crown in a later session, so donor hair is used where it matters most.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Why does the crown take longer to grow?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Crown growth is often slower to show, and its circular pattern can make thin early growth look sparse. It usually takes up to 12 months to mature.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Will I need medicines after a crown transplant?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Often, yes. Medicines help protect the native hair around the transplanted area, which keeps the result looking even.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>What does a crown hair transplant cost?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Hair transplant at IHT starts from ₹50,000. The cost depends on the number of grafts, which the surgeon confirms after examining your crown. See <a href="<?= base_url('hair-transplant-cost') ?>">hair transplant cost in India</a>.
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
      "@id": "https://indiahairtransplant.com/crown-hair-transplant#webpage",
      "url": "https://indiahairtransplant.com/crown-hair-transplant",
      "name": "Crown Hair Transplant in India | IHT",
      "description": "Thinning at the crown? See how a crown hair transplant is planned at IHT, who is suitable, how many grafts it may need and how long growth takes.",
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
          "name": "Crown Hair Transplant: Restoring Thinning at the Vertex",
          "item": "https://indiahairtransplant.com/crown-hair-transplant"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "Can the crown and hairline be done together?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Sometimes, if the donor area allows. The surgeon may suggest treating the front first and the crown in a later session, so donor hair is used where it matters most."
          }
        },
        {
          "@type": "Question",
          "name": "Why does the crown take longer to grow?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Crown growth is often slower to show, and its circular pattern can make thin early growth look sparse. It usually takes up to 12 months to mature."
          }
        },
        {
          "@type": "Question",
          "name": "Will I need medicines after a crown transplant?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Often, yes. Medicines help protect the native hair around the transplanted area, which keeps the result looking even."
          }
        },
        {
          "@type": "Question",
          "name": "What does a crown hair transplant cost?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Hair transplant at IHT starts from ₹50,000. The cost depends on the number of grafts, which the surgeon confirms after examining your crown. See hair transplant cost in India."
          }
        }
      ]
    }
  ]
}
</script>

<?= $this->endSection() ?>
