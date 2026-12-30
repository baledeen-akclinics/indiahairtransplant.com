<?= $this->extend('layouts/app') ?>

<?= $this->section('styles') ?>
<style>.iht-about .internal-grey .cs-text a,.iht-about .internal-grey .feature-list a,.iht-about .celeb-story .cs-text a,.iht-about .celeb-story .feature-list a{color:#fff;text-decoration:underline;text-underline-offset:2px}.iht-steps{list-style:none;margin:14px 0 0;padding:0;display:grid;gap:12px;counter-reset:ihtstep}.iht-steps li{position:relative;margin:0;padding:14px 18px 14px 62px;background:#fff;border-radius:12px;box-shadow:0 1px 3px rgba(15,24,49,.10)}.iht-steps li::before{counter-increment:ihtstep;content:counter(ihtstep);position:absolute;left:18px;top:14px;width:30px;height:30px;border-radius:50%;background:var(--cta,#f39c12);color:#fff;font:700 14px/30px Inter,sans-serif;text-align:center}.iht-steps--plain li{padding-left:18px;border-left:4px solid var(--cta,#f39c12)}.iht-steps--plain li::before{content:none}.iht-steps h3{margin:0 0 4px;font:600 16px/1.35 Inter,sans-serif;color:#0F1831}.iht-steps p{margin:0;font-size:14.5px;line-height:1.65;color:#374151}@media (min-width:981px){.iht-about .cs-wrap:has(.iht-steps){align-items:start}}</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="iht-about">

  <div class="brand-accent" aria-hidden="true"></div>

<section class="page-hero" role="banner" aria-label="Scalp Psoriasis: Symptoms and Treatment banner">
  <div class="container wrap">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= base_url() ?>">Home</a>
      <span class="sep">›</span>
      <a href="<?= base_url('hair-loss') ?>">Hair Loss</a>
      <span class="sep">›</span>
      <span aria-current="page">Scalp Psoriasis</span>
    </nav>

    <h1 class="page-title">Scalp Psoriasis: Symptoms and Treatment</h1>
    <p class="page-sub">Thick, itchy scalp plaques can usually be controlled, and hair that falls out tends to grow back.</p>
    <?= $this->include('partials/hero-consult-cta') ?>
  </div>
</section>

<section class="internal-grey">
  <div class="container">
    <div class="cs-wrap">
      <div class="cs-content">
        <p class="cs-text">
          <strong>Quick answer:</strong> Scalp psoriasis is psoriasis that affects the scalp, causing raised, well-defined plaques covered in powdery or silvery scale, often with intense itching. It commonly extends past the hairline onto the forehead, neck and around the ears. It is not contagious. Hair loss is uncommon and usually temporary, caused mainly by scratching or forcibly removing scale, and hair tends to regrow once the scalp clears.
        </p>
      </div>
    </div>
  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">What Is Scalp Psoriasis?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Psoriasis is a long-term inflammatory skin disease in which skin cells build up faster than they are shed, forming thickened, scaly plaques. When it affects the scalp, it is called scalp psoriasis. The scalp is one of the most commonly involved sites: between about half and four-fifths of people with psoriasis develop scalp psoriasis at some point.
        </p>
        <p class="cs-text">
          It can appear as one or two small patches or cover the whole scalp, and it frequently spreads beyond the hairline to the forehead, the back of the neck and the skin around the ears. Dermatologists treat the scalp as a high-impact site because visible flaking and constant itch can affect sleep, work and confidence even when only a small area is involved.
        </p>
        <p class="cs-text">
          The exact cause of psoriasis is not fully understood. What is clear is that it is not an infection, it is not caused by poor hygiene, and it cannot be caught from another person.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="celeb-story">
  <div class="container">

    <h2 class="results-title">Symptoms of Scalp Psoriasis</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-img">
        <img loading="lazy" src="<?= base_url('assets/images/scalp-psoriasis-symptoms.webp') ?>" alt="Raised scaly plaques of scalp psoriasis extending to the hairline">
      </div>

      <div class="cs-content">

        <p class="cs-text">
          Symptoms vary from mild, dandruff-like scaling to thick, crusted plaques. Common signs include:
        </p>
        <ul class="feature-list">
          <li>Raised plaques with sharp edges and powdery or silvery-white scale</li>
          <li>Plaques that look red, purple or brown depending on skin colour; on brown skin they often appear darker rather than red</li>
          <li>Persistent itching, which can disturb sleep</li>
          <li>Soreness, a burning feeling or bleeding when scale is scratched or picked</li>
          <li>Scaling along the hairline, behind the ears and on the back of the neck</li>
          <li>Temporary hair shedding in more severe or heavily scratched areas</li>
        </ul>
        <p class="cs-text">
          Scratching or injuring the skin can make psoriasis worse at that spot, a response known as the Koebner phenomenon. Controlling itch is therefore part of treatment, not just a comfort measure.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Scalp Psoriasis vs Seborrheic Dermatitis vs Dandruff</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          These conditions can look alike, and some people have features of both psoriasis and <a href="<?= base_url('seborrheic-dermatitis') ?>">seborrheic dermatitis</a>. The differences below help, but a dermatologist's examination is the reliable way to tell them apart.
        </p>
        <div class="iht-table-wrap" role="region" aria-label="Scalp psoriasis, seborrheic dermatitis and dandruff compared" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Feature</th><th>Scalp psoriasis</th><th>Seborrheic dermatitis</th><th>Dandruff</th></tr></thead>
            <tbody>
                <tr><td>Appearance</td><td>Thick, raised plaques with powdery or silvery scale</td><td>Greasy, yellowish scale on pink or red skin</td><td>Fine, loose white flakes</td></tr>
                <tr><td>Edges</td><td>Sharply defined</td><td>Poorly defined</td><td>No distinct patches</td></tr>
                <tr><td>Spread</td><td>Often past the hairline, onto forehead, neck and ears</td><td>Eyebrows, sides of nose, behind ears</td><td>Scalp only</td></tr>
                <tr><td>Other body sites</td><td>Elbows, knees, lower back, nails may be affected</td><td>Chest and upper back possible</td><td>None</td></tr>
                <tr><td>Typical first treatment</td><td>Topical corticosteroids, scale softeners</td><td>Antifungal medicated shampoo</td><td>Anti-dandruff shampoo</td></tr>
            </tbody>
          </table>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="celeb-story">
  <div class="container">

    <h2 class="results-title">Can Scalp Psoriasis Cause Hair Loss?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-img">
        <img loading="lazy" src="<?= base_url('assets/images/scalp-psoriasis-hair-loss.png') ?>" alt="Patch of thinning hair on the scalp">
      </div>

      <div class="cs-content">

        <p class="cs-text">
          Scalp psoriasis does not usually destroy hair follicles, and significant hair loss is uncommon. When it happens, it is typically temporary and linked to scratching, picking at plaques, forceful removal of scale, harsh treatments or the stress of a bad flare. Inflammation can also leave hair roots fragile, so hair comes away more easily.
        </p>
        <p class="cs-text">
          Once the psoriasis clears, hair usually grows back. If hair loss continues even when the plaques are controlled, the cause may be something else entirely, such as pattern hair loss or <a href="<?= base_url('telogen-effluvium') ?>">telogen effluvium</a>, and should be assessed separately.
        </p>
        <p class="cs-text"><strong>Ways to reduce hair loss during a flare:</strong></p>
        <ul class="feature-list">
          <li>Loosen scale gently with a scale softener before combing it away; never pull it off</li>
          <li>Use a soft brush and keep nails short to limit damage from scratching</li>
          <li>Apply medicine to the scalp skin itself, lifting the hair aside, rather than onto the hair</li>
          <li>Alternate a medicated shampoo with a mild one if your scalp or hair feels dry</li>
          <li>Tell your dermatologist if a treatment feels too strong; alcohol-based lotions can make hair brittle</li>
        </ul>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">How Is Scalp Psoriasis Diagnosed?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          A dermatologist usually diagnoses scalp psoriasis by examining the scalp, hairline, nails and other common psoriasis sites such as the elbows and knees. You may be asked when the symptoms started, how itchy or painful they are, whether they come and go, what treatments you have tried and what medicines you take.
        </p>
        <p class="cs-text">
          If the appearance is not typical, a small skin sample (biopsy) may be taken to rule out look-alike conditions, most commonly seborrheic dermatitis. At IHT, scalp conditions are assessed under the care of the clinic's dermatology team, led by <a href="<?= base_url('dr-aman-dua') ?>">Chief Dermatologist Dr. Aman Dua</a>.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Treatment Options for Scalp Psoriasis</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Treatment is tailored to how thick and widespread the plaques are, and plans often combine more than one approach. Some people manage with over-the-counter medicated shampoos, while others need prescription treatment.
        </p>
        <div class="iht-table-wrap" role="region" aria-label="Scalp psoriasis treatment options" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Treatment</th><th>Role</th><th>Points to know</th></tr></thead>
            <tbody>
                <tr><td>Topical corticosteroids (lotions, foams, shampoos)</td><td>The most commonly prescribed scalp treatment; reduce redness, itch and scale quickly</td><td>Used as directed by a dermatologist, often combined with other treatments to limit long-term side effects</td></tr>
                <tr><td>Clobetasol propionate shampoo</td><td>For stubborn scalp psoriasis</td><td>Prescription only</td></tr>
                <tr><td>Vitamin D-based topicals such as calcipotriene</td><td>Slow skin cell build-up</td><td>Often paired with a corticosteroid</td></tr>
                <tr><td>Scale softeners (salicylic acid)</td><td>Soften and lift thick scale so other treatments can reach the skin</td><td>Applied before medicated treatment</td></tr>
                <tr><td>Coal tar shampoos</td><td>Reduce itching, scaling and inflammation</td><td>Used less often today; can be helpful for itch</td></tr>
                <tr><td>Phototherapy</td><td>Targeted ultraviolet light, including excimer laser or handheld UV devices</td><td>Usually two to three clinic sessions a week</td></tr>
                <tr><td>Oral medicines and biologics</td><td>For severe or resistant psoriasis</td><td>Prescribed and monitored by a dermatologist</td></tr>
            </tbody>
          </table>
        </div>
        <p class="cs-text">
          Finding the right combination can take time because people respond differently. With a dermatologist's plan, it is unusual for scalp psoriasis to remain uncontrolled for long.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Scalp Psoriasis and Hair Restoration at IHT</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          People with scalp psoriasis may also have pattern hair loss, and the two need to be assessed separately. At India Hair Transplant (IHT), the first priority is to control the psoriasis and protect the existing hair. Hair restoration options are discussed only once the scalp has settled and the type of hair loss has been confirmed, so that any procedure is planned on healthy skin.
        </p>
        <p class="cs-text">
          If you are concerned about hair fall alongside a scaly scalp, a <a href="<?= base_url('hair-loss-assessment') ?>">hair and scalp assessment</a> can help work out which problem is driving it. Consultations are available at IHT clinics in Delhi, Ludhiana and Bangalore.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="iht-cta-strip">
  <div class="container iht-cta-wrap">
    <p class="iht-cta-text">Thick scale, itching or hair fall from a flaky scalp? Book a scalp assessment with the IHT team for a clear diagnosis.</p>
    <a href="tel:+919780983427" class="iht-cta-btn">Call +91 97809 83427</a>
  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">When Should You See a Doctor?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          See a dermatologist if:
        </p>
        <ul class="feature-list">
          <li>Over-the-counter medicated shampoos have not helped after a few weeks</li>
          <li>Plaques are thick, painful, cracked or bleeding</li>
          <li>Itching is affecting your sleep or daily life</li>
          <li>Scaling has spread beyond the hairline or to other parts of the body</li>
          <li>You notice hair loss, or nail changes such as pitting</li>
        </ul>
        <p class="cs-text">
          Joint pain or stiffness alongside psoriasis should also be mentioned to your doctor, as psoriasis can be associated with joint problems that need separate assessment.
        </p>

      </div>
    </div>

  </div>
</section>

<?= $this->include('partials/location') ?>

<section class="results-section faq-sec faq--light">
  <div class="container">
    <h2 class="results-title">Frequently Asked Questions</h2>
    <div class="results-divider">
      <span class="line"></span><span class="cross">+</span><span class="line"></span>
    </div>

    <div class="faq-list" id="faqList">

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Is scalp psoriasis contagious?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          No. Scalp psoriasis is an inflammatory skin disease, not an infection, and it cannot be passed on through contact, combs or shared pillows.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Will my hair grow back after scalp psoriasis?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          In most cases, yes. Hair loss from scalp psoriasis is usually temporary and caused by scratching or forceful scale removal. Hair generally regrows once the psoriasis is controlled. If it does not, another cause of hair loss should be considered.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>How can I tell scalp psoriasis from dandruff?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Dandruff causes loose, fine white flakes without raised patches. Scalp psoriasis forms thick, sharply defined plaques with silvery or powdery scale that often extend past the hairline. A dermatologist can confirm which one you have.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Can scalp psoriasis be cured?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Psoriasis is a long-term condition that tends to come and go, so it cannot be permanently cured. It can usually be controlled well with a treatment plan from a dermatologist, and many people have long clear periods.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>What is the best shampoo for scalp psoriasis?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Useful ingredients include salicylic acid to soften scale and coal tar to reduce itch and scaling. Stubborn psoriasis may need a prescription corticosteroid shampoo such as clobetasol. Ask a dermatologist which combination suits your scalp.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Can I have a hair transplant if I have scalp psoriasis?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Scalp psoriasis does not automatically rule out a hair transplant, but surgery is not planned while plaques are active. The psoriasis needs to be well controlled first, and suitability depends on the type of hair loss and the donor area. A doctor will advise after examining your scalp.
        </div>
      </article>

    </div>
  </div>
</section>

<section class="internal-white">
  <div class="container">
    <div class="cs-wrap">
      <div class="cs-content">
        <p class="cs-text"><strong>Medical references</strong></p>
        <ul class="feature-list">
          <li><a href="https://www.aad.org/public/diseases/psoriasis/treatment/genitals/scalp-hair-loss" target="_blank" rel="noopener">American Academy of Dermatology. Scalp psoriasis: 10 ways to reduce hair loss</a></li>
          <li><a href="https://www.aad.org/public/diseases/hair-and-scalp-problems/scalp-psoriasis/diagnosis-and-treatment/shampoos-scale-softeners-and-other-treatments" target="_blank" rel="noopener">American Academy of Dermatology. Scalp psoriasis: shampoos, scale softeners and other treatments</a></li>
          <li><a href="https://www.psoriasis.org/scalp/" target="_blank" rel="noopener">National Psoriasis Foundation. Scalp Psoriasis</a></li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section>
    <aside class="faq-author faq-author--ak">
      <img loading="lazy" src="<?= base_url('assets/images/dr-aman-dua-icon.png') ?>" alt="Dr. Aman Dua, Dermatologist">
      <div class="fa-meta">
        <p class="fa-row"><strong>Reviewed by:</strong> <a href="<?= base_url('dr-aman-dua') ?>">Dr. Aman Dua</a></p>
        <p class="fa-row">MBBS, MD, Past President AHRS India</p>
        <p class="fa-row"><strong>Updated on:</strong> December 10, 2026</p>
      </div>
    </aside>
</section>

</div>


<!-- JSON-LD: MedicalWebPage, Article, BreadcrumbList, FAQPage, reviewer and publisher -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "MedicalOrganization",
      "@id": "https://indiahairtransplant.com/#organization",
      "name": "India Hair Transplant (IHT)",
      "url": "https://indiahairtransplant.com/",
      "logo": {
        "@type": "ImageObject",
        "url": "https://indiahairtransplant.com/assets/images/iht-logo.png",
        "width": 584,
        "height": 164
      },
      "telephone": "+91-97809-83427"
    },
    {
      "@type": "WebSite",
      "@id": "https://indiahairtransplant.com/#website",
      "url": "https://indiahairtransplant.com/",
      "name": "India Hair Transplant (IHT)",
      "publisher": {
        "@id": "https://indiahairtransplant.com/#organization"
      },
      "inLanguage": "en-IN"
    },
    {
      "@type": "Person",
      "@id": "https://indiahairtransplant.com/dr-aman-dua#person",
      "name": "Dr. Aman Dua",
      "honorificPrefix": "Dr.",
      "jobTitle": "Dermatologist and Hair Restoration Specialist",
      "description": "MBBS, MD, Past President AHRS India",
      "url": "https://indiahairtransplant.com/dr-aman-dua",
      "image": "https://indiahairtransplant.com/assets/images/dr-aman-dua.webp",
      "worksFor": {
        "@id": "https://indiahairtransplant.com/#organization"
      }
    },
    {
      "@type": "MedicalWebPage",
      "@id": "https://indiahairtransplant.com/scalp-psoriasis#webpage",
      "url": "https://indiahairtransplant.com/scalp-psoriasis",
      "name": "Scalp Psoriasis: Symptoms, Hair Loss & Treatment Options",
      "description": "Scalp psoriasis causes thick, silvery scale, itching and sometimes temporary hair loss. Learn the signs, how it differs from dandruff, and treatments.",
      "inLanguage": "en-IN",
      "isPartOf": {
        "@id": "https://indiahairtransplant.com/#website"
      },
      "breadcrumb": {
        "@id": "https://indiahairtransplant.com/scalp-psoriasis#breadcrumb"
      },
      "primaryImageOfPage": {
        "@id": "https://indiahairtransplant.com/scalp-psoriasis#primaryimage"
      },
      "about": {
        "@type": "MedicalCondition",
        "name": "Scalp psoriasis",
        "signOrSymptom": [
          {
            "@type": "MedicalSignOrSymptom",
            "name": "Scalp plaques"
          },
          {
            "@type": "MedicalSignOrSymptom",
            "name": "Silvery scale"
          },
          {
            "@type": "MedicalSignOrSymptom",
            "name": "Itching"
          }
        ]
      },
      "datePublished": "2026-07-28",
      "dateModified": "2026-12-10",
      "reviewedBy": {
        "@id": "https://indiahairtransplant.com/dr-aman-dua#person"
      },
      "lastReviewed": "2026-12-10"
    },
    {
      "@type": "Article",
      "@id": "https://indiahairtransplant.com/scalp-psoriasis#article",
      "isPartOf": {
        "@id": "https://indiahairtransplant.com/scalp-psoriasis#webpage"
      },
      "mainEntityOfPage": {
        "@id": "https://indiahairtransplant.com/scalp-psoriasis#webpage"
      },
      "headline": "Scalp Psoriasis: Symptoms and Treatment",
      "description": "Scalp psoriasis causes thick, silvery scale, itching and sometimes temporary hair loss. Learn the signs, how it differs from dandruff, and treatments.",
      "image": {
        "@id": "https://indiahairtransplant.com/scalp-psoriasis#primaryimage"
      },
      "datePublished": "2026-07-28",
      "dateModified": "2026-12-10",
      "inLanguage": "en-IN",
      "author": {
        "@type": "Organization",
        "name": "India Hair Transplant (IHT)",
        "url": "https://indiahairtransplant.com/"
      },
      "publisher": {
        "@id": "https://indiahairtransplant.com/#organization"
      },
      "about": {
        "@type": "MedicalCondition",
        "name": "Scalp psoriasis"
      }
    },
    {
      "@type": "ImageObject",
      "url": "https://indiahairtransplant.com/assets/images/scalp-psoriasis-symptoms.webp",
      "width": 533,
      "height": 610,
      "@id": "https://indiahairtransplant.com/scalp-psoriasis#primaryimage"
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://indiahairtransplant.com/scalp-psoriasis#breadcrumb",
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
          "name": "Hair Loss",
          "item": "https://indiahairtransplant.com/hair-loss"
        },
        {
          "@type": "ListItem",
          "position": 3,
          "name": "Scalp Psoriasis",
          "item": "https://indiahairtransplant.com/scalp-psoriasis"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "@id": "https://indiahairtransplant.com/scalp-psoriasis#faq",
      "isPartOf": {
        "@id": "https://indiahairtransplant.com/scalp-psoriasis#webpage"
      },
      "mainEntity": [
        {
          "@type": "Question",
          "name": "Is scalp psoriasis contagious?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "No. Scalp psoriasis is an inflammatory skin disease, not an infection, and it cannot be passed on through contact, combs or shared pillows."
          }
        },
        {
          "@type": "Question",
          "name": "Will my hair grow back after scalp psoriasis?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "In most cases, yes. Hair loss from scalp psoriasis is usually temporary and caused by scratching or forceful scale removal. Hair generally regrows once the psoriasis is controlled. If it does not, another cause of hair loss should be considered."
          }
        },
        {
          "@type": "Question",
          "name": "How can I tell scalp psoriasis from dandruff?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Dandruff causes loose, fine white flakes without raised patches. Scalp psoriasis forms thick, sharply defined plaques with silvery or powdery scale that often extend past the hairline. A dermatologist can confirm which one you have."
          }
        },
        {
          "@type": "Question",
          "name": "Can scalp psoriasis be cured?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Psoriasis is a long-term condition that tends to come and go, so it cannot be permanently cured. It can usually be controlled well with a treatment plan from a dermatologist, and many people have long clear periods."
          }
        },
        {
          "@type": "Question",
          "name": "What is the best shampoo for scalp psoriasis?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Useful ingredients include salicylic acid to soften scale and coal tar to reduce itch and scaling. Stubborn psoriasis may need a prescription corticosteroid shampoo such as clobetasol. Ask a dermatologist which combination suits your scalp."
          }
        },
        {
          "@type": "Question",
          "name": "Can I have a hair transplant if I have scalp psoriasis?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Scalp psoriasis does not automatically rule out a hair transplant, but surgery is not planned while plaques are active. The psoriasis needs to be well controlled first, and suitability depends on the type of hair loss and the donor area. A doctor will advise after examining your scalp."
          }
        }
      ]
    }
  ]
}
</script>

<?= $this->endSection() ?>
