<?= $this->extend('layouts/app') ?>

<?= $this->section('styles') ?>
<style>.iht-about .internal-grey .cs-text a,.iht-about .internal-grey .feature-list a,.iht-about .celeb-story .cs-text a,.iht-about .celeb-story .feature-list a{color:#fff;text-decoration:underline;text-underline-offset:2px}.iht-steps{list-style:none;margin:14px 0 0;padding:0;display:grid;gap:12px;counter-reset:ihtstep}.iht-steps li{position:relative;margin:0;padding:14px 18px 14px 62px;background:#fff;border-radius:12px;box-shadow:0 1px 3px rgba(15,24,49,.10)}.iht-steps li::before{counter-increment:ihtstep;content:counter(ihtstep);position:absolute;left:18px;top:14px;width:30px;height:30px;border-radius:50%;background:var(--cta,#f39c12);color:#fff;font:700 14px/30px Inter,sans-serif;text-align:center}.iht-steps--plain li{padding-left:18px;border-left:4px solid var(--cta,#f39c12)}.iht-steps--plain li::before{content:none}.iht-steps h3{margin:0 0 4px;font:600 16px/1.35 Inter,sans-serif;color:#0F1831}.iht-steps p{margin:0;font-size:14.5px;line-height:1.65;color:#374151}@media (min-width:981px){.iht-about .cs-wrap:has(.iht-steps){align-items:start}}</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="iht-about">

  <div class="brand-accent" aria-hidden="true"></div>

<section class="page-hero" role="banner" aria-label="Seborrheic Dermatitis: Causes and Treatment banner">
  <div class="container wrap">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= base_url() ?>">Home</a>
      <span class="sep">›</span>
      <a href="<?= base_url('hair-loss') ?>">Hair Loss</a>
      <span class="sep">›</span>
      <span aria-current="page">Seborrheic Dermatitis</span>
    </nav>

    <h1 class="page-title">Seborrheic Dermatitis: Causes and Treatment</h1>
    <p class="page-sub">A common, long-term scalp condition that can be controlled well with the right treatment plan.</p>
    <?= $this->include('partials/hero-consult-cta') ?>
  </div>
</section>

<section class="internal-grey">
  <div class="container">
    <div class="cs-wrap">
      <div class="cs-content">
        <p class="cs-text">
          <strong>Quick answer:</strong> Seborrheic dermatitis is a chronic, relapsing inflammatory skin condition that causes greasy white or yellowish flakes, redness and itching on oil-rich areas such as the scalp, eyebrows, sides of the nose and behind the ears. It is linked to skin oil (sebum) and a yeast called Malassezia. It rarely causes permanent hair loss, although heavy scratching and severe inflammation can lead to temporary shedding.
        </p>
      </div>
    </div>
  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">What Is Seborrheic Dermatitis?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Seborrheic dermatitis (also spelt seborrhoeic dermatitis) is a long-term inflammatory skin condition that develops where sebaceous (oil) glands are most active. The scalp is almost always involved. The face, chest, upper back, armpits and groin can also be affected.
        </p>
        <p class="cs-text">
          It usually appears in people who are in good general health and tends to follow a pattern of flare-ups and calmer periods. It has two common age peaks: infancy, where it is known as cradle cap and usually settles without treatment, and adolescence to early adulthood, when rising sebum production after puberty makes the skin more reactive. In adults it is more common in men and often flares in cold, dry weather and during periods of stress.
        </p>
        <p class="cs-text">
          The condition is not an infection, cannot be passed from person to person, and is not a sign of poor hygiene. Because it is chronic, the aim of treatment is control: clearing a flare quickly and then keeping the scalp calm with a simple maintenance routine.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="celeb-story">
  <div class="container">

    <h2 class="results-title">Symptoms of Seborrheic Dermatitis on the Scalp</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-img">
        <img loading="lazy" src="<?= base_url('assets/images/seborrheic-dermatitis-symptoms.png') ?>" alt="Greasy yellowish scalp flakes and redness caused by seborrheic dermatitis">
      </div>

      <div class="cs-content">

        <p class="cs-text">
          In adults and teenagers the condition shows up as flaky, greasy patches with varying degrees of redness and itch. Symptoms can range from fine dandruff-like flaking to thicker, adherent scale.
        </p>
        <p class="cs-text"><strong>Common signs include:</strong></p>
        <ul class="feature-list">
          <li>Greasy white or yellowish flakes that cling to the scalp or fall onto clothing</li>
          <li>Red or pink patches, which can look darker or less obviously red on brown skin</li>
          <li>Itching that is often worse when the scalp is oily or after sweating</li>
          <li>Flaking of the eyebrows, the creases beside the nose and the skin behind the ears</li>
          <li>Thick, crusted scale in more severe flares, sometimes with soreness</li>
        </ul>
        <p class="cs-text">
          Small pus-filled bumps centred on individual hairs point more towards <a href="<?= base_url('scalp-folliculitis') ?>">scalp folliculitis</a>, which is managed differently, so new or painful bumps are worth showing to a doctor.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">What Causes Seborrheic Dermatitis?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          There is no single cause. Seborrheic dermatitis develops when several factors combine on a scalp that is already prone to react. The two most consistent factors are sebum and Malassezia, a yeast that lives harmlessly on most people's skin.
        </p>
        <p class="cs-text">
          Malassezia breaks down skin oils and produces fatty by-products. In susceptible people, these irritate the outer layer of the skin, triggering inflammation, faster skin cell turnover and visible scale. This is why antifungal shampoos, which reduce the yeast load, are the mainstay of scalp treatment.
        </p>
        <div class="iht-acc" data-accordion="multi">
          <div class="iht-acc-shell">
            <div class="iht-acc-cols">
              <div class="iht-acc-col">
                <div class="iht-acc-item">
                  <button class="iht-acc-q" type="button" aria-expanded="false">
                    <span class="iht-acc-title">1. Malassezia yeast</span>
                    <span class="iht-acc-ico" aria-hidden="true"></span>
                  </button>
                  <div class="iht-acc-a" hidden="">
                    <p>The yeast is present on almost everyone. The difference in people with seborrheic dermatitis is the skin's inflammatory response to it, rather than an infection in the usual sense.</p>
                  </div>
                </div>
                <div class="iht-acc-item">
                  <button class="iht-acc-q" type="button" aria-expanded="false">
                    <span class="iht-acc-title">2. Sebum (scalp oil)</span>
                    <span class="iht-acc-ico" aria-hidden="true"></span>
                  </button>
                  <div class="iht-acc-a" hidden="">
                    <p>The condition favours oil-rich areas and becomes more common once sebum production rises after puberty.</p>
                  </div>
                </div>
                <div class="iht-acc-item">
                  <button class="iht-acc-q" type="button" aria-expanded="false">
                    <span class="iht-acc-title">3. Immune factors</span>
                    <span class="iht-acc-ico" aria-hidden="true"></span>
                  </button>
                  <div class="iht-acc-a" hidden="">
                    <p>It is considerably more common in people whose immune system is weakened, including people living with HIV.</p>
                  </div>
                </div>
              </div>
              <div class="iht-acc-col">
                <div class="iht-acc-item">
                  <button class="iht-acc-q" type="button" aria-expanded="false">
                    <span class="iht-acc-title">4. Neurological conditions</span>
                    <span class="iht-acc-ico" aria-hidden="true"></span>
                  </button>
                  <div class="iht-acc-a" hidden="">
                    <p>Higher rates are seen in people with Parkinson disease and after a stroke.</p>
                  </div>
                </div>
                <div class="iht-acc-item">
                  <button class="iht-acc-q" type="button" aria-expanded="false">
                    <span class="iht-acc-title">5. Climate</span>
                    <span class="iht-acc-ico" aria-hidden="true"></span>
                  </button>
                  <div class="iht-acc-a" hidden="">
                    <p>Cold, dry weather is a well-recognised trigger for flares, and many patients notice a seasonal pattern.</p>
                  </div>
                </div>
                <div class="iht-acc-item">
                  <button class="iht-acc-q" type="button" aria-expanded="false">
                    <span class="iht-acc-title">6. Stress and fatigue</span>
                    <span class="iht-acc-ico" aria-hidden="true"></span>
                  </button>
                  <div class="iht-acc-a" hidden="">
                    <p>Emotional stress and lack of sleep commonly precede flare-ups in people who already have the condition.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Who Is More Likely to Develop It?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Seborrheic dermatitis can affect anyone, but it is more likely in certain groups:
        </p>
        <ul class="feature-list">
          <li>Babies in the first year of life (cradle cap)</li>
          <li>Teenagers and young adults, as sebum production increases</li>
          <li>Men, in whom adult seborrheic dermatitis is more common</li>
          <li>People with a weakened immune system</li>
          <li>People with neurological conditions such as Parkinson disease</li>
          <li>Anyone whose flares are set off by stress or cold, dry weather</li>
        </ul>
        <p class="cs-text">
          Population studies estimate that about 1% to 3% of adults have seborrheic dermatitis at any one time, with much higher rates in people with weakened immunity. Milder flaking that never becomes inflamed is far more common still.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Seborrheic Dermatitis vs Dandruff vs Scalp Psoriasis</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          All three cause scalp flaking, which is why they are often confused. <a href="<?= base_url('dandruff') ?>">Dandruff</a> is generally regarded as the mildest form of seborrheic dermatitis, limited to flaking without visible inflammation. Scalp psoriasis is a different disease with its own treatment pathway.
        </p>
        <div class="iht-table-wrap" role="region" aria-label="Seborrheic dermatitis, dandruff and scalp psoriasis compared" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Feature</th><th>Seborrheic dermatitis</th><th>Dandruff</th><th>Scalp psoriasis</th></tr></thead>
            <tbody>
                <tr><td>Scale</td><td>Greasy, white or yellowish</td><td>Fine, white, dry-looking flakes</td><td>Thick, powdery or silvery scale on raised plaques</td></tr>
                <tr><td>Redness</td><td>Present, often patchy</td><td>Little or none</td><td>Well-defined red, purple or brown plaques</td></tr>
                <tr><td>Edges</td><td>Poorly defined</td><td>Not applicable</td><td>Sharp, clearly marked borders</td></tr>
                <tr><td>Beyond the scalp</td><td>Eyebrows, sides of nose, behind ears, chest</td><td>Scalp only</td><td>Often extends past the hairline, onto the forehead, neck and around the ears</td></tr>
                <tr><td>Usual first treatment</td><td>Antifungal medicated shampoo</td><td>Over-the-counter anti-dandruff shampoo</td><td>Topical corticosteroids and scale softeners</td></tr>
            </tbody>
          </table>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="celeb-story">
  <div class="container">

    <h2 class="results-title">Can Seborrheic Dermatitis Cause Hair Loss?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-img">
        <img loading="lazy" src="<?= base_url('assets/images/seborrheic-dermatitis-hair-loss.png') ?>" alt="Temporary hair shedding linked to scalp inflammation in seborrheic dermatitis">
      </div>

      <div class="cs-content">

        <p class="cs-text">
          Not usually. Seborrheic dermatitis inflames the skin around the hair follicles rather than the follicles themselves, so it is not a classic cause of permanent hair loss. When hair loss does happen, it is usually temporary and comes from two sources: hair breakage and loosening from repeated, vigorous scratching, and, less often, shedding during a severe, prolonged flare. Scarring of the follicles is rare.
        </p>
        <p class="cs-text">
          Once the inflammation is controlled and scratching stops, shed hair is expected to grow back. Ongoing scalp inflammation can, however, make other types of hair loss more noticeable, so it is worth treating even when hair fall seems minor.
        </p>
        <p class="cs-text">
          If hair loss is significant, another cause is more likely. Thinning at the temples or crown suggests androgenetic alopecia, while sudden all-over shedding two to three months after an illness, surgery or major stress suggests <a href="<?= base_url('telogen-effluvium') ?>">telogen effluvium</a>. The two conditions can sit alongside seborrheic dermatitis, which is why a proper scalp assessment matters.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">How Is Seborrheic Dermatitis Diagnosed?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Diagnosis is usually clinical. A dermatologist looks at the type of scale, where it appears on the scalp and face, and how the condition has behaved over time. No blood test is needed in typical cases.
        </p>
        <p class="cs-text">
          The doctor will also rule out conditions that can look similar, including <a href="<?= base_url('scalp-psoriasis') ?>">scalp psoriasis</a>, fungal infection of the scalp (tinea capitis), atopic dermatitis and allergic contact dermatitis from hair products. Magnified examination of the scalp (trichoscopy) helps separate these, and a small skin biopsy is reserved for cases where the diagnosis remains uncertain.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Treatment Options for Seborrheic Dermatitis</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Treatment controls symptoms and reduces relapses; it does not permanently cure the tendency. Most people need a short treatment phase to settle a flare, followed by lighter maintenance.
        </p>
        <div class="iht-table-wrap" role="region" aria-label="Seborrheic dermatitis treatment options" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Treatment</th><th>How it helps</th><th>Points to know</th></tr></thead>
            <tbody>
                <tr><td>Medicated shampoos (selenium sulfide, zinc pyrithione, coal tar)</td><td>Reduce yeast, scale and itch in mild cases</td><td>Leave the lather on the scalp for about five minutes before rinsing</td></tr>
                <tr><td>Antifungal shampoos (ketoconazole 2%, ciclopirox 1%)</td><td>The most studied scalp treatments; reduce redness, scale and itch</td><td>Used more often during a flare, then reduced to a maintenance schedule set by your doctor</td></tr>
                <tr><td>Topical corticosteroid lotions or shampoos</td><td>Calm inflammation and itch quickly during a flare</td><td>For short courses only, under medical supervision, because long-term use has side effects</td></tr>
                <tr><td>Maintenance routine</td><td>Weekly use of a medicated shampoo can help prevent relapse</td><td>Usually continued after the scalp has cleared</td></tr>
                <tr><td>Specialist treatment</td><td>For stubborn cases that do not respond</td><td>May involve prescription-only or oral medicines chosen by a dermatologist</td></tr>
            </tbody>
          </table>
        </div>
        <p class="cs-text">
          Avoid using steroid creams bought without a prescription for long periods, and do not pick at or forcibly remove scale. If a flare is not improving after a few weeks of correct shampoo use, a dermatologist can adjust the plan.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Seborrheic Dermatitis and Hair Restoration at IHT</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Many people who come to India Hair Transplant (IHT) for hair fall also have an inflamed, flaky scalp. In these cases the first step is to separate the two problems: controlling the seborrheic dermatitis and identifying what is driving the hair loss.
        </p>
        <p class="cs-text">
          Scalp inflammation is treated with the dermatological approach described above. If an assessment also confirms pattern hair thinning, doctors may discuss options aimed at the hair itself, such as <a href="<?= base_url('prp-hair-treatment') ?>">PRP hair treatment</a>, GFC therapy, low-level laser therapy or medical treatment. These are hair loss treatments, not treatments for seborrheic dermatitis, and active scalp inflammation is usually brought under control before any procedure is planned.
        </p>
        <p class="cs-text">
          Scalp and hair assessments are available at IHT clinics in Delhi, Ludhiana and Bangalore.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="iht-cta-strip">
  <div class="container iht-cta-wrap">
    <p class="iht-cta-text">Flakes, itching or hair fall that will not settle? Book a scalp assessment with the IHT team to find out what is causing it.</p>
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
          Mild flaking often settles with an over-the-counter medicated shampoo. Seek medical advice if:
        </p>
        <ul class="feature-list">
          <li>Flaking and itching continue after several weeks of regular medicated shampoo use</li>
          <li>The scalp becomes crusted, weeps, bleeds or is painful</li>
          <li>The rash spreads to the face, ears or chest</li>
          <li>You notice increased hair fall or thinning patches</li>
          <li>Cradle cap in a baby is spreading or looks inflamed</li>
        </ul>
        <p class="cs-text">
          A <a href="<?= base_url('hair-loss-assessment') ?>">hair and scalp assessment</a> helps confirm whether the problem is seborrheic dermatitis, another scalp condition or a separate type of hair loss.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Keeping Flare-Ups Under Control</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Because seborrheic dermatitis returns, a few consistent habits make a real difference:
        </p>
        <ul class="feature-list">
          <li>Continue the maintenance shampoo your doctor recommends, even when the scalp looks clear</li>
          <li>Let medicated shampoo sit on the scalp for a few minutes rather than rinsing straight away</li>
          <li>Wash more often during oily, humid or sweaty periods</li>
          <li>Avoid scratching and picking; keep nails short if itch is strong</li>
          <li>During a flare, pause heavy oils, styling waxes and products that sting</li>
          <li>Expect more flares in winter or under stress, and restart treatment early</li>
        </ul>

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
          <span>Can seborrheic dermatitis be cured permanently?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Seborrheic dermatitis is a chronic condition, so it tends to come back. It can, however, be controlled well. Most people clear a flare with medicated or antifungal shampoos and then keep it quiet with regular maintenance use.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Does seborrheic dermatitis cause hair loss?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          It does not usually cause permanent hair loss. Temporary shedding can occur from heavy scratching or a severe flare, and hair is expected to regrow once the inflammation is controlled. Significant hair loss usually has another cause that should be assessed.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Is seborrheic dermatitis the same as dandruff?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Dandruff is generally regarded as the mildest form of seborrheic dermatitis. Seborrheic dermatitis adds visible redness, greasy scale and inflammation, and it can affect the face and chest as well as the scalp.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Is seborrheic dermatitis contagious?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          No. It is an inflammatory skin reaction, not an infection, and it cannot spread from one person to another.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>How often should I use an antifungal shampoo?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Follow the schedule your doctor gives you. Antifungal shampoos such as ketoconazole are usually used more often while a flare is being treated and then less often, for example once a week, to help prevent relapse.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Can I have a hair transplant if I have seborrheic dermatitis?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Having seborrheic dermatitis does not by itself rule out a hair transplant. Suitability depends on the type of hair loss and the donor area. Active scalp inflammation is usually treated and settled first, and the doctor will advise on timing after examining the scalp.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Which doctor should I see for seborrheic dermatitis?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          A dermatologist is the right specialist. If you also have hair loss, a clinic that assesses both scalp health and hair loss can address the two together.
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
          <li><a href="https://www.aafp.org/pubs/afp/issues/2015/0201/p185.html" target="_blank" rel="noopener">Clark GW et al. Diagnosis and Treatment of Seborrheic Dermatitis. American Family Physician, 2015</a></li>
          <li><a href="https://pubmed.ncbi.nlm.nih.gov/39310465/" target="_blank" rel="noopener">Ketoconazole Shampoo for Seborrheic Dermatitis of the Scalp: A Narrative Review. Cureus, 2024</a></li>
          <li><a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC4445675" target="_blank" rel="noopener">Seborrhoeic dermatitis of the scalp: evidence review of topical treatments (PubMed Central)</a></li>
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
      "@id": "https://indiahairtransplant.com/seborrheic-dermatitis#webpage",
      "url": "https://indiahairtransplant.com/seborrheic-dermatitis",
      "name": "Seborrheic Dermatitis: Scalp Flakes, Hair Loss & Treatment",
      "description": "Seborrheic dermatitis causes greasy, itchy scalp flakes. Learn its triggers, whether it causes hair loss, how it differs from dandruff, and treatment.",
      "inLanguage": "en-IN",
      "isPartOf": {
        "@id": "https://indiahairtransplant.com/#website"
      },
      "breadcrumb": {
        "@id": "https://indiahairtransplant.com/seborrheic-dermatitis#breadcrumb"
      },
      "primaryImageOfPage": {
        "@id": "https://indiahairtransplant.com/seborrheic-dermatitis#primaryimage"
      },
      "about": {
        "@type": "MedicalCondition",
        "name": "Seborrheic dermatitis",
        "alternateName": "Seborrhoeic dermatitis",
        "signOrSymptom": [
          {
            "@type": "MedicalSignOrSymptom",
            "name": "Greasy scalp scale"
          },
          {
            "@type": "MedicalSignOrSymptom",
            "name": "Scalp redness"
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
      "@id": "https://indiahairtransplant.com/seborrheic-dermatitis#article",
      "isPartOf": {
        "@id": "https://indiahairtransplant.com/seborrheic-dermatitis#webpage"
      },
      "mainEntityOfPage": {
        "@id": "https://indiahairtransplant.com/seborrheic-dermatitis#webpage"
      },
      "headline": "Seborrheic Dermatitis: Causes and Treatment",
      "description": "Seborrheic dermatitis causes greasy, itchy scalp flakes. Learn its triggers, whether it causes hair loss, how it differs from dandruff, and treatment.",
      "image": {
        "@id": "https://indiahairtransplant.com/seborrheic-dermatitis#primaryimage"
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
        "name": "Seborrheic dermatitis"
      }
    },
    {
      "@type": "ImageObject",
      "url": "https://indiahairtransplant.com/assets/images/seborrheic-dermatitis-symptoms.png",
      "width": 533,
      "height": 610,
      "@id": "https://indiahairtransplant.com/seborrheic-dermatitis#primaryimage"
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://indiahairtransplant.com/seborrheic-dermatitis#breadcrumb",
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
          "name": "Seborrheic Dermatitis",
          "item": "https://indiahairtransplant.com/seborrheic-dermatitis"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "@id": "https://indiahairtransplant.com/seborrheic-dermatitis#faq",
      "isPartOf": {
        "@id": "https://indiahairtransplant.com/seborrheic-dermatitis#webpage"
      },
      "mainEntity": [
        {
          "@type": "Question",
          "name": "Can seborrheic dermatitis be cured permanently?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Seborrheic dermatitis is a chronic condition, so it tends to come back. It can, however, be controlled well. Most people clear a flare with medicated or antifungal shampoos and then keep it quiet with regular maintenance use."
          }
        },
        {
          "@type": "Question",
          "name": "Does seborrheic dermatitis cause hair loss?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "It does not usually cause permanent hair loss. Temporary shedding can occur from heavy scratching or a severe flare, and hair is expected to regrow once the inflammation is controlled. Significant hair loss usually has another cause that should be assessed."
          }
        },
        {
          "@type": "Question",
          "name": "Is seborrheic dermatitis the same as dandruff?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Dandruff is generally regarded as the mildest form of seborrheic dermatitis. Seborrheic dermatitis adds visible redness, greasy scale and inflammation, and it can affect the face and chest as well as the scalp."
          }
        },
        {
          "@type": "Question",
          "name": "Is seborrheic dermatitis contagious?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "No. It is an inflammatory skin reaction, not an infection, and it cannot spread from one person to another."
          }
        },
        {
          "@type": "Question",
          "name": "How often should I use an antifungal shampoo?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Follow the schedule your doctor gives you. Antifungal shampoos such as ketoconazole are usually used more often while a flare is being treated and then less often, for example once a week, to help prevent relapse."
          }
        },
        {
          "@type": "Question",
          "name": "Can I have a hair transplant if I have seborrheic dermatitis?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Having seborrheic dermatitis does not by itself rule out a hair transplant. Suitability depends on the type of hair loss and the donor area. Active scalp inflammation is usually treated and settled first, and the doctor will advise on timing after examining the scalp."
          }
        },
        {
          "@type": "Question",
          "name": "Which doctor should I see for seborrheic dermatitis?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "A dermatologist is the right specialist. If you also have hair loss, a clinic that assesses both scalp health and hair loss can address the two together."
          }
        }
      ]
    }
  ]
}
</script>

<?= $this->endSection() ?>
