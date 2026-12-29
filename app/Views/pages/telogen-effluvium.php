<?= $this->extend('layouts/app') ?>

<?= $this->section('styles') ?>
<style>.iht-about .internal-grey .cs-text a,.iht-about .internal-grey .feature-list a,.iht-about .celeb-story .cs-text a,.iht-about .celeb-story .feature-list a{color:#fff;text-decoration:underline;text-underline-offset:2px}.iht-steps{list-style:none;margin:14px 0 0;padding:0;display:grid;gap:12px;counter-reset:ihtstep}.iht-steps li{position:relative;margin:0;padding:14px 18px 14px 62px;background:#fff;border-radius:12px;box-shadow:0 1px 3px rgba(15,24,49,.10)}.iht-steps li::before{counter-increment:ihtstep;content:counter(ihtstep);position:absolute;left:18px;top:14px;width:30px;height:30px;border-radius:50%;background:var(--cta,#f39c12);color:#fff;font:700 14px/30px Inter,sans-serif;text-align:center}.iht-steps--plain li{padding-left:18px;border-left:4px solid var(--cta,#f39c12)}.iht-steps--plain li::before{content:none}.iht-steps h3{margin:0 0 4px;font:600 16px/1.35 Inter,sans-serif;color:#0F1831}.iht-steps p{margin:0;font-size:14.5px;line-height:1.65;color:#374151}@media (min-width:981px){.iht-about .cs-wrap:has(.iht-steps){align-items:start}}</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="iht-about">

  <div class="brand-accent" aria-hidden="true"></div>

<section class="page-hero" role="banner" aria-label="Telogen Effluvium: Causes and Treatment banner">
  <div class="container wrap">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= base_url() ?>">Home</a>
      <span class="sep">›</span>
      <a href="<?= base_url('hair-loss') ?>">Hair Loss</a>
      <span class="sep">›</span>
      <span aria-current="page">Telogen Effluvium</span>
    </nav>

    <h1 class="page-title">Telogen Effluvium: Causes and Treatment</h1>
    <p class="page-sub">Sudden, heavy shedding is usually temporary. Learn what triggers it and how long recovery takes.</p>
    <?= $this->include('partials/hero-consult-cta') ?>
  </div>
</section>

<section class="internal-grey">
  <div class="container">
    <div class="cs-wrap">
      <div class="cs-content">
        <p class="cs-text">
          <strong>Quick answer:</strong> Telogen effluvium is temporary, diffuse hair shedding that happens when a physical or emotional stress pushes more hairs than usual into the resting (telogen) phase at once. Shedding typically starts about six weeks to three months after the trigger, such as a high fever, surgery, childbirth or a crash diet. Acute telogen effluvium usually settles within six months and does not cause baldness.
        </p>
      </div>
    </div>
  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">What Is Telogen Effluvium?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Every hair follicle cycles through a growth phase (anagen), a short transition phase (catagen) and a resting phase (telogen), after which the hair falls out and a new one starts to grow. At any time, around 85% to 90% of scalp hairs are growing and only a small share are resting.
        </p>
        <p class="cs-text">
          In telogen effluvium, a shock to the body causes a large number of growing hairs to switch into the resting phase early and at the same time. A few weeks later these resting hairs are pushed out together, so shedding rises sharply. The follicles themselves remain alive, which is why the condition is reversible.
        </p>
        <div class="iht-table-wrap" role="region" aria-label="Normal hair shedding compared with telogen effluvium" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th></th><th>Normal shedding</th><th>Telogen effluvium</th></tr></thead>
            <tbody>
                <tr><td>Hairs lost per day</td><td>Up to about 100</td><td>Can reach about 300</td></tr>
                <tr><td>Pattern</td><td>Not noticeable</td><td>Diffuse thinning, often most visible on top of the head</td></tr>
                <tr><td>Scalp</td><td>Healthy</td><td>Healthy, without rash, itch or scaling</td></tr>
                <tr><td>Follicles</td><td>Cycling normally</td><td>Alive, temporarily resting</td></tr>
            </tbody>
          </table>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Common Triggers of Telogen Effluvium</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Doctors look at events in the six to twelve months before shedding began, with particular attention to the two or three months immediately before. Recognised triggers include:
        </p>
        <div class="iht-acc" data-accordion="multi">
          <div class="iht-acc-shell">
            <div class="iht-acc-cols">
              <div class="iht-acc-col">
                <div class="iht-acc-item">
                  <button class="iht-acc-q" type="button" aria-expanded="false">
                    <span class="iht-acc-title">1. Illness and high fever</span>
                    <span class="iht-acc-ico" aria-hidden="true"></span>
                  </button>
                  <div class="iht-acc-a" hidden="">
                    <p>Severe infections and illnesses with high fever are among the most common triggers.</p>
                  </div>
                </div>
                <div class="iht-acc-item">
                  <button class="iht-acc-q" type="button" aria-expanded="false">
                    <span class="iht-acc-title">2. Surgery and general anaesthesia</span>
                    <span class="iht-acc-ico" aria-hidden="true"></span>
                  </button>
                  <div class="iht-acc-a" hidden="">
                    <p>Major operations and the physical stress around them can set off shedding.</p>
                  </div>
                </div>
                <div class="iht-acc-item">
                  <button class="iht-acc-q" type="button" aria-expanded="false">
                    <span class="iht-acc-title">3. Childbirth</span>
                    <span class="iht-acc-ico" aria-hidden="true"></span>
                  </button>
                  <div class="iht-acc-a" hidden="">
                    <p>Shedding after pregnancy (postpartum hair loss) is a form of telogen effluvium.</p>
                  </div>
                </div>
                <div class="iht-acc-item">
                  <button class="iht-acc-q" type="button" aria-expanded="false">
                    <span class="iht-acc-title">4. Emotional stress</span>
                    <span class="iht-acc-ico" aria-hidden="true"></span>
                  </button>
                  <div class="iht-acc-a" hidden="">
                    <p>Bereavement, relationship breakdown, exam or work pressure, anxiety and depression can all act as triggers.</p>
                  </div>
                </div>
              </div>
              <div class="iht-acc-col">
                <div class="iht-acc-item">
                  <button class="iht-acc-q" type="button" aria-expanded="false">
                    <span class="iht-acc-title">5. Diet and nutrition</span>
                    <span class="iht-acc-ico" aria-hidden="true"></span>
                  </button>
                  <div class="iht-acc-a" hidden="">
                    <p>Crash diets, rapid weight loss, low protein intake and deficiencies such as low iron stores (ferritin), vitamin D or zinc.</p>
                  </div>
                </div>
                <div class="iht-acc-item">
                  <button class="iht-acc-q" type="button" aria-expanded="false">
                    <span class="iht-acc-title">6. Thyroid and hormonal change</span>
                    <span class="iht-acc-ico" aria-hidden="true"></span>
                  </button>
                  <div class="iht-acc-a" hidden="">
                    <p>An overactive or underactive thyroid, menopause, and stopping hormonal contraceptive pills.</p>
                  </div>
                </div>
                <div class="iht-acc-item">
                  <button class="iht-acc-q" type="button" aria-expanded="false">
                    <span class="iht-acc-title">7. Medicines</span>
                    <span class="iht-acc-ico" aria-hidden="true"></span>
                  </button>
                  <div class="iht-acc-a" hidden="">
                    <p>Some medicines, including certain retinoids, beta-blockers, anticonvulsants, anticoagulants and antidepressants. Never stop a prescribed medicine without talking to your doctor.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <p class="cs-text">
          In about a third of cases, no clear trigger can be identified even after careful questioning and tests.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="celeb-story-white">
  <div class="container">

    <h2 class="results-title">Signs and Symptoms</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-img">
        <img loading="lazy" src="<?= base_url('assets/images/hair-loss-symptoms-women.png') ?>" alt="Hands holding a comb and strands of shed hair, a typical sign of telogen effluvium">
      </div>

      <div class="cs-content">

        <p class="cs-text">
          The main sign is a sudden increase in hair fall rather than a bald patch. People usually notice:
        </p>
        <ul class="feature-list">
          <li>Far more hair in the shower drain, on the pillow or in the brush</li>
          <li>Hair coming out in clumps when washed or combed</li>
          <li>Thinner-feeling hair, a smaller ponytail or a wider-looking parting</li>
          <li>Shed hairs with a small white bulb at the root (resting, or club, hairs)</li>
          <li>Sometimes thinning of the eyebrows, which tends to recover faster than the scalp</li>
        </ul>
        <p class="cs-text">
          The scalp itself should look healthy. Itching, pain, redness or scaling point towards another condition, such as <a href="<?= base_url('seborrheic-dermatitis') ?>">seborrheic dermatitis</a>, and should be checked.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">How Long Does Telogen Effluvium Last?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          The timeline follows the hair cycle, which explains why shedding starts weeks after the trigger and why fullness takes longer to return than the shedding takes to stop.
        </p>
        <div class="iht-table-wrap" role="region" aria-label="Typical telogen effluvium timeline" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Stage</th><th>Typical timing</th><th>What is happening</th></tr></thead>
            <tbody>
                <tr><td>Trigger</td><td>Day 0</td><td>Illness, surgery, childbirth, stress or any other form of shock to the body</td></tr>
                <tr><td>Shedding begins</td><td>About 6 weeks to 3 months later</td><td>Hairs pushed into the resting phase start to fall out</td></tr>
                <tr><td>Shedding continues</td><td>For 2 to 3 months after the trigger has passed</td><td>Hairs that had already switched to resting finish shedding</td></tr>
                <tr><td>Shedding settles</td><td>Within about 6 months in acute cases</td><td>Most acute cases resolve once the cause is removed</td></tr>
                <tr><td>Fullness returns</td><td>Often 12 to 18 months or more</td><td>New hairs grow roughly 1 cm a month, so length and volume take time</td></tr>
            </tbody>
          </table>
        </div>
        <p class="cs-text">
          Short new hairs along the hairline and parting are an encouraging sign of recovery, even while shedding is still tapering off.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Acute vs Chronic Telogen Effluvium</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <div class="iht-table-wrap" role="region" aria-label="Acute and chronic telogen effluvium compared" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th></th><th>Acute telogen effluvium</th><th>Chronic telogen effluvium</th></tr></thead>
            <tbody>
                <tr><td>Duration</td><td>Less than 6 months</td><td>More than 6 months, sometimes with ups and downs over years</td></tr>
                <tr><td>Trigger</td><td>Usually identifiable</td><td>Often unclear</td></tr>
                <tr><td>Who is affected</td><td>Anyone</td><td>More often women aged roughly 30 to 60</td></tr>
                <tr><td>Outlook</td><td>Resolves in the large majority of cases</td><td>Does not cause baldness, but needs a fuller medical work-up</td></tr>
            </tbody>
          </table>
        </div>
        <p class="cs-text">
          Shedding that continues beyond about six months should be investigated properly, both to look for an ongoing trigger and to check whether a second type of hair loss is developing alongside it.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Telogen Effluvium vs Other Types of Hair Loss</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Telogen effluvium is often confused with genetic thinning. The two can also occur together, which is why the pattern and history matter.
        </p>
        <div class="iht-table-wrap" role="region" aria-label="Telogen effluvium compared with pattern hair loss and alopecia areata" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Feature</th><th>Telogen effluvium</th><th>Androgenetic alopecia</th><th>Alopecia areata</th></tr></thead>
            <tbody>
                <tr><td>Onset</td><td>Sudden, weeks after a trigger</td><td>Gradual over years</td><td>Sudden</td></tr>
                <tr><td>Pattern</td><td>Diffuse, all over</td><td>Temples and crown in men; widening parting in women</td><td>Round, smooth bald patches</td></tr>
                <tr><td>Hair shafts</td><td>Normal thickness</td><td>Progressively finer (miniaturised)</td><td>Short broken hairs at patch edges</td></tr>
                <tr><td>Outlook</td><td>Usually recovers fully</td><td>Progressive without treatment</td><td>Variable; often regrows</td></tr>
            </tbody>
          </table>
        </div>
        <p class="cs-text">
          If thinning remains after the shedding has settled, <a href="<?= base_url('androgenetic-alopecia') ?>">androgenetic alopecia</a> may have been present underneath and needs its own treatment plan.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="celeb-story-white">
  <div class="container">

    <h2 class="results-title">How Is Telogen Effluvium Diagnosed?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-img">
        <img loading="lazy" src="<?= base_url('assets/images/hair-loss-consultation-women.png') ?>" alt="Doctor discussing the cause of sudden hair shedding with a patient">
      </div>

      <div class="cs-content">

        <p class="cs-text">
          Most cases are diagnosed from a careful history and scalp examination. A doctor will typically:
        </p>
        <ul class="feature-list">
          <li>Ask about illness, surgery, childbirth, diet, stress and medicines over the previous six to twelve months</li>
          <li>Perform a gentle hair pull test to see how many resting hairs come away</li>
          <li>Examine the scalp under magnification (trichoscopy) to look for miniaturisation or other conditions</li>
          <li>Order blood tests where relevant, such as ferritin, thyroid function, vitamin D, vitamin B12 and folate</li>
          <li>Consider a scalp biopsy only in unclear or long-standing cases</li>
        </ul>
        <p class="cs-text">
          A structured <a href="<?= base_url('hair-loss-assessment') ?>">hair loss assessment</a> brings these steps together so that the trigger, and any second cause, can be identified.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Treatment and Recovery</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Because the follicles are intact, the most important treatment is finding and removing the trigger. Many people need reassurance and time more than medicines. Depending on the cause, a doctor may recommend:
        </p>
        <ul class="feature-list">
          <li>Correcting a proven deficiency, such as low iron stores or vitamin D, under medical guidance</li>
          <li>Adequate protein and overall calorie intake, especially after crash dieting</li>
          <li>Treating an underlying thyroid problem or reviewing a medicine with the prescribing doctor</li>
          <li>Stress management and sleep support where emotional stress is the driver</li>
          <li>Topical <a href="<?= base_url('minoxidil-for-hair-loss') ?>">minoxidil</a> if shedding is prolonged or regrowth is slow (not used during pregnancy or breastfeeding)</li>
        </ul>
        <p class="cs-text">
          Supplements are only useful when a deficiency is present. Taking high doses without testing does not speed up recovery and can cause harm.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Can a Hair Transplant Help Telogen Effluvium?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          No. Telogen effluvium is temporary and the follicles are not lost, so a hair transplant is not a treatment for it. Surgery is only considered if a separate, permanent type of hair loss, such as androgenetic alopecia, is confirmed after the shedding has settled and the hair has had time to recover.
        </p>
        <p class="cs-text">
          At India Hair Transplant (IHT), the focus with sudden shedding is on diagnosis: confirming telogen effluvium, looking for the trigger and checking for coexisting conditions. In prolonged cases, supportive options such as <a href="<?= base_url('prp-hair-treatment') ?>">PRP hair treatment</a> or low-level laser therapy may be discussed alongside correcting the cause. Assessments are available at IHT clinics in Delhi, Ludhiana and Bangalore.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="iht-cta-strip">
  <div class="container iht-cta-wrap">
    <p class="iht-cta-text">Noticing sudden, heavy hair fall? Book a hair loss assessment at IHT to identify the cause before choosing a treatment.</p>
    <a href="tel:+919780983427" class="iht-cta-btn">Call +91 97809 83427</a>
  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">When to See a Specialist</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          It is reasonable to seek advice as soon as heavy shedding starts, particularly if it is causing distress. Make sure you are assessed if:
        </p>
        <ul class="feature-list">
          <li>Shedding continues for more than six months</li>
          <li>You notice bald patches rather than overall thinning</li>
          <li>The scalp is itchy, painful, red or scaly</li>
          <li>Thinning is concentrated at the temples, crown or parting</li>
          <li>You have other symptoms, such as tiredness, weight change or irregular periods</li>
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
          <span>How long does telogen effluvium last?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Acute telogen effluvium usually lasts less than six months, and most cases resolve once the trigger is removed. Shedding stops first; regaining previous fullness can take a year or longer because new hair grows slowly. Shedding beyond six months is called chronic telogen effluvium and should be investigated.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Will my hair grow back after telogen effluvium?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          In most cases, yes. The follicles stay alive and start producing new hairs once the cycle resets. Recovery can be incomplete if another type of hair loss, such as androgenetic alopecia, is present at the same time.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Can stress cause telogen effluvium?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Yes. Significant emotional stress, such as bereavement, exam pressure or anxiety, is a recognised trigger. Shedding usually starts weeks to a few months after the stressful period, which is why the link is often missed.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Can a fever or infection cause hair fall weeks later?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Yes. High fever and severe infections are common triggers. Shedding typically appears around two to three months after the illness and then gradually settles.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Is hair fall after pregnancy telogen effluvium?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Shedding after childbirth is a form of telogen effluvium linked to the hormonal changes of pregnancy and delivery. It usually settles on its own, but persistent shedding should be checked for causes such as low iron stores or thyroid problems.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Does telogen effluvium cause bald patches?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          No. It causes diffuse thinning across the scalp. Distinct round bald patches suggest a different condition, such as alopecia areata, and need a medical assessment.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Should I take biotin or hair supplements?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Supplements help only when a deficiency has been confirmed. It is better to have relevant blood tests and follow your doctor's advice than to take high-dose supplements without testing.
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
          <li><a href="https://ishrs.org/telogen-effluvium/" target="_blank" rel="noopener">International Society of Hair Restoration Surgery. Telogen Effluvium: A Guide to Temporary Hair Loss</a></li>
          <li><a href="https://my.clevelandclinic.org/health/diseases/24486-telogen-effluvium" target="_blank" rel="noopener">Cleveland Clinic. Telogen Effluvium</a></li>
          <li><a href="https://www.health.harvard.edu/a-to-z/telogen-effluvium-a-to-z" target="_blank" rel="noopener">Harvard Health Publishing. Telogen effluvium</a></li>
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
      "@id": "https://indiahairtransplant.com/telogen-effluvium#webpage",
      "url": "https://indiahairtransplant.com/telogen-effluvium",
      "name": "Telogen Effluvium: Causes, Shedding Timeline & Recovery",
      "description": "Sudden heavy hair shedding after illness, stress or childbirth? Learn how telogen effluvium works, how long it lasts, tests doctors use, and what helps.",
      "inLanguage": "en-IN",
      "isPartOf": {
        "@id": "https://indiahairtransplant.com/#website"
      },
      "breadcrumb": {
        "@id": "https://indiahairtransplant.com/telogen-effluvium#breadcrumb"
      },
      "primaryImageOfPage": {
        "@id": "https://indiahairtransplant.com/telogen-effluvium#primaryimage"
      },
      "about": {
        "@type": "MedicalCondition",
        "name": "Telogen effluvium",
        "signOrSymptom": [
          {
            "@type": "MedicalSignOrSymptom",
            "name": "Diffuse hair shedding"
          },
          {
            "@type": "MedicalSignOrSymptom",
            "name": "Hair thinning"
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
      "@id": "https://indiahairtransplant.com/telogen-effluvium#article",
      "isPartOf": {
        "@id": "https://indiahairtransplant.com/telogen-effluvium#webpage"
      },
      "mainEntityOfPage": {
        "@id": "https://indiahairtransplant.com/telogen-effluvium#webpage"
      },
      "headline": "Telogen Effluvium: Causes and Treatment",
      "description": "Sudden heavy hair shedding after illness, stress or childbirth? Learn how telogen effluvium works, how long it lasts, tests doctors use, and what helps.",
      "image": {
        "@id": "https://indiahairtransplant.com/telogen-effluvium#primaryimage"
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
        "name": "Telogen effluvium"
      }
    },
    {
      "@type": "ImageObject",
      "url": "https://indiahairtransplant.com/assets/images/hair-loss-symptoms-women.png",
      "width": 533,
      "height": 610,
      "@id": "https://indiahairtransplant.com/telogen-effluvium#primaryimage"
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://indiahairtransplant.com/telogen-effluvium#breadcrumb",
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
          "name": "Telogen Effluvium",
          "item": "https://indiahairtransplant.com/telogen-effluvium"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "@id": "https://indiahairtransplant.com/telogen-effluvium#faq",
      "isPartOf": {
        "@id": "https://indiahairtransplant.com/telogen-effluvium#webpage"
      },
      "mainEntity": [
        {
          "@type": "Question",
          "name": "How long does telogen effluvium last?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Acute telogen effluvium usually lasts less than six months, and most cases resolve once the trigger is removed. Shedding stops first; regaining previous fullness can take a year or longer because new hair grows slowly. Shedding beyond six months is called chronic telogen effluvium and should be investigated."
          }
        },
        {
          "@type": "Question",
          "name": "Will my hair grow back after telogen effluvium?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "In most cases, yes. The follicles stay alive and start producing new hairs once the cycle resets. Recovery can be incomplete if another type of hair loss, such as androgenetic alopecia, is present at the same time."
          }
        },
        {
          "@type": "Question",
          "name": "Can stress cause telogen effluvium?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. Significant emotional stress, such as bereavement, exam pressure or anxiety, is a recognised trigger. Shedding usually starts weeks to a few months after the stressful period, which is why the link is often missed."
          }
        },
        {
          "@type": "Question",
          "name": "Can a fever or infection cause hair fall weeks later?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. High fever and severe infections are common triggers. Shedding typically appears around two to three months after the illness and then gradually settles."
          }
        },
        {
          "@type": "Question",
          "name": "Is hair fall after pregnancy telogen effluvium?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Shedding after childbirth is a form of telogen effluvium linked to the hormonal changes of pregnancy and delivery. It usually settles on its own, but persistent shedding should be checked for causes such as low iron stores or thyroid problems."
          }
        },
        {
          "@type": "Question",
          "name": "Does telogen effluvium cause bald patches?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "No. It causes diffuse thinning across the scalp. Distinct round bald patches suggest a different condition, such as alopecia areata, and need a medical assessment."
          }
        },
        {
          "@type": "Question",
          "name": "Should I take biotin or hair supplements?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Supplements help only when a deficiency has been confirmed. It is better to have relevant blood tests and follow your doctor's advice than to take high-dose supplements without testing."
          }
        }
      ]
    }
  ]
}
</script>

<?= $this->endSection() ?>
