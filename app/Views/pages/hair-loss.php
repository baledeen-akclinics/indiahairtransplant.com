<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<!-- ===== ABOUT US PAGE ===== -->

<!-- Header File Include -->
<!-- Page scope wrapper (needed for .iht-about CSS) -->
<div class="iht-about">

  <div class="brand-accent" aria-hidden="true"></div>

  <!-- ============ BANNER ============ -->
  <section class="page-hero" role="banner" aria-label="About Us Banner">
    <div class="container wrap">
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="<?= base_url() ?>">Home</a>
        <span class="sep">›</span>
        <span aria-current="page">Hair Loss</span>
      </nav>

      <h1 class="page-title">Hair Loss: Causes, Types and Treatment</h1>
      <p class="page-sub">Noticing thinning hair or increased hair fall? Early diagnosis can help protect your existing hair and slow further hair loss. At India Hair Transplant (IHT), our dermatologists evaluate the cause of hair loss and guide patients to the appropriate treatment options.</p>
      <?= $this->include('partials/hero-consult-cta') ?>
    </div>
  </section>

  <!-- ============ MEDIA INTRO (image + text) ============ -->
<section class="internal-white">
  <!-- change to internal-grey if needed -->
  <div class="container">

    <h2 class="results-title">Hair Loss in India</h2>

<div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">
        
         <p class="cs-text">Understanding hair loss is the first step in selecting the most suitable treatment approach. Medically, hair loss is a progressive condition that develops gradually over time, often starting with subtle thinning, decreased hair density, or changes in hair texture well before visible baldness occurs.</p>
         <p class="cs-text">According to the International Society of Hair Restoration Surgery (ISHRS), male pattern baldness alone affects up to 50% of men by age 50. Similar progressive patterns are increasingly seen in women as well, often presenting as diffuse thinning across the scalp rather than clearly defined bald areas patches.</p>
         <p class="cs-text">At India Hair Transplant (IHT), one of India’s top hair restoration clinics with centres in Delhi, Ludhiana, and Bangalore, we acknowledge that hair loss affects more than just appearance. For many people, it influences confidence, social interactions, and overall quality of life.</p>
         <p class="cs-text">Every patient visiting our clinics undergoes a detailed hair and scalp assessment to determine the extent of hair loss and its underlying causes. Factors such as hair loss pattern, stage of progression, scalp health, follicle activity, and future risk are evaluated before recommending treatment. At IHT, hair loss is treated as a personalised medical condition, supported by dermatologist-led care, advanced therapies, and evidence-based treatment protocols.</p>
      </div>
    </div>

  </div>
</section>
<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Understanding Hair Loss</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">Hair loss is a medical condition where hair follicles gradually lose their ability to produce healthy hair fibres. It happens when the balance between hair growth and shedding is disturbed, resulting in a visible decrease in hair density over time.</p>
        <p class="cs-text">Each hair grows from a follicle beneath the scalp and follows a natural growth cycle. When follicles become weakened or sensitive, they start producing finer, shorter hair, a process called follicle miniaturisation. Over time, some follicles may stop producing visible hair entirely.</p>
        <p class="cs-text">It is also important to understand that not all hair fall indicates hair loss. Losing approximately 50–100 strands of hair daily is typically part of the normal hair growth cycle and is called hair shedding.</p>
        <p class="cs-text">However, when hair fall becomes persistent or is accompanied by visible thinning, widening of the hair part, or increased scalp visibility, it may indicate ongoing hair loss and requires proper medical assessment.</p>
      </div>
    </div>

  </div>
</section>

<section class="results-section" aria-labelledby="resultsHeading">
  <div class="container">
    <h2 id="resultsHeading" class="results-title">Hair & Scalp Conditions That Cause Hair Loss</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross" role="img" aria-label="decorative cross">✚</span>
      <span class="line"></span>
    </div>
    <p class="results-text">
Several hair and scalp conditions can cause hair loss by affecting the health of hair follicles. Inflammation, infection, or chronic scalp irritation can disrupt normal hair growth and contribute to increased hair fall over time, often requiring proper diagnosis and medical hair loss treatment.
    </p>
      
    <div class="benefits-grid">
      <article class="benefit-card">
        <figure class="benefit-media">
          <img loading="lazy" src="<?= base_url('assets/images/permanent-solution-for-baldness.png') ?>" alt="Man touching an itchy, flaky scalp caused by dandruff">
          <figcaption class="benefit-ribbon">
            <span class="ribbon-title">Dandruff</span>
          </figcaption>
        </figure>
        <div class="benefit-content">
         <!-- <h3 class="benefit-sub">Sustained improvement</h3> -->
          <p class="benefit-text">Persistent dandruff can irritate the scalp and trigger inflammation. If left untreated, this irritation may weaken hair roots and contribute to increased hair fall over time.</p>
          <p class="benefit-text">Read the <a href="<?= base_url('dandruff') ?>">dandruff guide</a>.</p>
        </div>
      </article>

      <article class="benefit-card">
        <figure class="benefit-media">
          <img loading="lazy" src="<?= base_url('assets/images/seborrheic-dermatitis-symptoms.png') ?>" alt="Greasy yellowish scalp flakes caused by seborrheic dermatitis">
          <figcaption class="benefit-ribbon">
            <span class="ribbon-title">Seborrheic Dermatitis</span>
          </figcaption>
        </figure>
        <div class="benefit-content">
          <!--  <h3 class="benefit-sub">One-time investment</h3> -->
          <p class="benefit-text">A chronic inflammatory scalp condition causing redness, greasy scales, and itching. Ongoing inflammation can disrupt the hair growth cycle and contribute to gradual hair thinning.</p>
          <p class="benefit-text">Read the <a href="<?= base_url('seborrheic-dermatitis') ?>">seborrheic dermatitis guide</a>.</p>
        </div>
      </article>

      <article class="benefit-card">
        <figure class="benefit-media">
          <img loading="lazy" src="<?= base_url('assets/images/scalp-psoriasis-symptoms.webp') ?>" alt="Scaly plaques of scalp psoriasis along the hairline">
          <figcaption class="benefit-ribbon">
                  <span class="ribbon-title">Scalp Psoriasis</span>
          </figcaption>
        </figure>
        <div class="benefit-content">
           <!-- <h3 class="benefit-sub">Back to routine fast</h3> -->
          <p class="benefit-text">An autoimmune scalp condition that forms thick scaly patches. Inflammation and frequent scratching can stress hair follicles and increase hair shedding.</p>
          <p class="benefit-text">Read the <a href="<?= base_url('scalp-psoriasis') ?>">scalp psoriasis guide</a>.</p>
        </div>
      </article>

      <article class="benefit-card">
        <figure class="benefit-media">
          <img loading="lazy" src="<?= base_url('assets/images/natural-looking.jpg') ?>" alt="Man checking his scalp for irritated hair follicles">
          <figcaption class="benefit-ribbon">
            <span class="ribbon-title">Scalp Folliculitis</span>
          </figcaption>
        </figure>
        <div class="benefit-content">
         <!--   <h3 class="benefit-sub">Designed to suit you</h3> -->
          <p class="benefit-text">Inflammation or infection of hair follicles that appears as small painful bumps. If untreated, it may damage follicles and lead to hair loss in affected areas.</p>
          <p class="benefit-text">Read the <a href="<?= base_url('scalp-folliculitis') ?>">scalp folliculitis guide</a>.</p>
        </div>
      </article>
    </div>
  </div>
</section>

<section class="internal-grey"> 
  <div class="container">

    <h2 class="results-title">Different Types of Hair Loss</h2>
    <div class="results-divider" aria-hidden="true">
      <span class="line"></span><span class="cross">✚</span><span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Hair loss is a heterogeneous condition. In some people, it develops slowly over many years, while in others it may appear suddenly or progress more rapidly. This happens because different types of hair loss have different underlying causes and affect hair follicles in unique ways.
        </p>

        <p class="cs-text">
          Understanding the type of hair loss helps determine how it may progress, whether it can be controlled or reversed, and which treatment approach may be most suitable.
        </p>

        <div class="iht-acc" data-accordion="multi">
          <div class="iht-acc-shell">

            <div class="iht-acc-cols">

              <!-- LEFT COLUMN -->
              <div class="iht-acc-col">

                <!-- Androgenetic Alopecia -->
                <div class="iht-acc-item">
                  <button class="iht-acc-q" type="button" aria-expanded="false">
                    <span class="iht-acc-title">Androgenetic Alopecia (Pattern Hair Loss)</span>
                    <span class="iht-acc-ico"></span>
                  </button>
                  <div class="iht-acc-a" hidden>
                    <p>
                      Androgenetic alopecia is a genetically driven form of hair loss caused by increased sensitivity of hair follicles to hormones such as dihydrotestosterone (DHT). It is the most common cause of hair loss in both men and women.
                    </p>

                    <p><strong>How it affects hair loss:</strong></p>
                    <ul>
                      <li>Hair follicles gradually shrink (miniaturisation)</li>
                      <li>Each growth cycle produces thinner, weaker hair</li>
                      <li>Hairline and crown are commonly affected in men</li>
                      <li>Diffuse thinning across the scalp in women</li>
                      <li>Inactive follicles may not regrow hair with medicines alone</li>
                    </ul>
                    <p>Read our full guide to <a href="<?= base_url('androgenetic-alopecia') ?>">androgenetic alopecia</a>.</p>
                  </div>
                </div>

                <!-- Alopecia Areata -->
                <div class="iht-acc-item">
                  <button class="iht-acc-q" type="button" aria-expanded="false">
                    <span class="iht-acc-title">Alopecia Areata</span>
                    <span class="iht-acc-ico"></span>
                  </button>
                  <div class="iht-acc-a" hidden>
                    <p>
                      Alopecia areata is an autoimmune condition in which the immune system mistakenly targets healthy hair follicles, leading to sudden patchy hair loss.
                    </p>

                    <p><strong>How it affects hair loss:</strong></p>
                    <ul>
                      <li>Sudden hair loss in well-defined patches</li>
                      <li>Periods of regrowth followed by renewed thinning</li>
                      <li>Stress and immune triggers often play a role</li>
                    </ul>
                    <p>Read our full guide to <a href="<?= base_url('alopecia-areata') ?>">alopecia areata</a>.</p>
                  </div>
                </div>

                <!-- Telogen Effluvium -->
                <div class="iht-acc-item">
                  <button class="iht-acc-q" type="button" aria-expanded="false">
                    <span class="iht-acc-title">Telogen Effluvium</span>
                    <span class="iht-acc-ico"></span>
                  </button>
                  <div class="iht-acc-a" hidden>
                    <p>
                      Telogen effluvium is usually a temporary form of hair loss triggered by physical or emotional stress such as illness, surgery, childbirth, or nutritional deficiencies.
                    </p>

                    <p><strong>How it affects hair loss:</strong></p>
                    <ul>
                      <li>Excessive diffuse shedding across the scalp</li>
                      <li>Hair volume appears reduced but bald patches do not form</li>
                      <li>Hair follicles usually remain healthy</li>
                      <li>Hair regrowth occurs once the trigger is corrected</li>
                    </ul>
                    <p>Read our full guide to <a href="<?= base_url('telogen-effluvium') ?>">telogen effluvium</a>.</p>
                  </div>
                </div>

              </div>

              <!-- RIGHT COLUMN -->
              <div class="iht-acc-col">

                <!-- Anagen Effluvium -->
                <div class="iht-acc-item">
                  <button class="iht-acc-q" type="button" aria-expanded="false">
                    <span class="iht-acc-title">Anagen Effluvium</span>
                    <span class="iht-acc-ico"></span>
                  </button>
                  <div class="iht-acc-a" hidden>
                    <p>
                      Anagen effluvium occurs when hair growth is abruptly interrupted during the active growth phase of the hair cycle, often associated with chemotherapy or radiation therapy.
                    </p>

                    <p><strong>How it affects hair loss:</strong></p>
                    <ul>
                      <li>Growing hair shafts are directly affected</li>
                      <li>Hair follicles are usually not permanently damaged</li>
                      <li>Hair regrowth begins once the underlying cause is removed</li>
                    </ul>
                    <p>Read our full guide to <a href="<?= base_url('anagen-effluvium') ?>">anagen effluvium</a>.</p>
                  </div>
                </div>

                <!-- Traction Alopecia -->
                <div class="iht-acc-item">
                  <button class="iht-acc-q" type="button" aria-expanded="false">
                    <span class="iht-acc-title">Traction Alopecia</span>
                    <span class="iht-acc-ico"></span>
                  </button>
                  <div class="iht-acc-a" hidden>
                    <p>
                      Traction alopecia develops due to repeated pulling or tension on hair follicles from tight hairstyles or grooming practices.
                    </p>

                    <p><strong>How it affects hair loss:</strong></p>
                    <ul>
                      <li>Continuous pulling weakens hair follicles</li>
                      <li>Early stages may be reversible</li>
                      <li>Long-term traction can permanently damage follicles</li>
                      <li>Hair loss may become irreversible if the cause persists</li>
                    </ul>
                    <p>Read our full guide to <a href="<?= base_url('traction-alopecia') ?>">traction alopecia</a>.</p>
                  </div>
                </div>

                <!-- Scarring Alopecia -->
                <div class="iht-acc-item">
                  <button class="iht-acc-q" type="button" aria-expanded="false">
                    <span class="iht-acc-title">Scarring (Cicatricial) Alopecia</span>
                    <span class="iht-acc-ico"></span>
                  </button>
                  <div class="iht-acc-a" hidden>
                    <p>
                      Scarring alopecia refers to inflammatory conditions that permanently destroy hair follicles and replace them with scar tissue.
                    </p>

                    <p><strong>How it affects hair loss:</strong></p>
                    <ul>
                      <li>Permanent hair loss in affected areas</li>
                      <li>Redness, pain, scaling, or burning may be present</li>
                      <li>Hair cannot regrow once scarring develops</li>
                      <li>Treatment focuses on preventing further follicle damage</li>
                    </ul>
                    <p>Read our full guide to <a href="<?= base_url('cicatricial-alopecia') ?>">scarring (cicatricial) alopecia</a>.</p>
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


<section class="celeb-story-white">
  <div class="container">

    <h2 class="results-title">Causes of Hair Loss</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">

      <div class="cs-img">
        <img loading="lazy" src="<?= base_url('assets/images/causes-of-hair-loss.webp') ?>" alt="Common causes of hair loss affecting hair follicles and hair growth">
      </div>

      <div class="cs-content">
        <p class="cs-text">
          Hair loss can occur due to several underlying factors that affect the health of hair follicles and disturb the natural hair growth cycle. Understanding the <strong>common causes of hair loss</strong> helps identify the right treatment and prevent further progression.
        </p>

        <p class="cs-text"><strong>You might be experiencing hair loss due to:</strong></p>

        <ul class="feature-list">
          <li><strong>Genetic factors</strong> that make hair follicles sensitive to hormones such as DHT.</li>
          <li><strong>Hormonal changes</strong> including thyroid imbalance, PCOS, pregnancy, or menopause.</li>
          <li><strong>Nutritional deficiencies</strong> such as low iron, protein, or essential vitamins.</li>
          <li><strong>Stress or illness</strong> that can trigger temporary hair shedding.</li>
          <li><strong>Medical conditions or medications</strong> that interfere with normal hair growth.</li>
          <li><strong>Lifestyle habits</strong> such as poor diet, lack of sleep, smoking, or excessive hair styling.</li>
        </ul>

        <p class="cs-text">
          In many individuals, hair loss develops due to a combination of these factors, making proper diagnosis important.
        </p>

        <a href="tel:+919780983427" class="btn-cta">Call +91 97809 83427</a>
      </div>

    </div>

  </div>
</section>

<section class="internal-grey"> 
  <div class="container">

    <h2 class="results-title">Stages of Hair Loss</h2>
    <div class="results-divider" aria-hidden="true">
      <span class="line"></span><span class="cross">✚</span><span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Hair loss is closely linked to changes in the normal hair growth cycle. Every hair follicle follows a continuous cycle of growth, transition, and rest, which allows old hair to shed and new hair to grow.
        </p>

        <p class="cs-text">
          When this cycle functions normally, hair density is maintained. Hair loss develops when the cycle is repeatedly disturbed over time, affecting how hair grows and regenerates.
        </p>

        <div class="iht-acc" data-accordion="multi">
          <div class="iht-acc-shell">

            <div class="iht-acc-cols">

              <!-- LEFT COLUMN -->
              <div class="iht-acc-col">

                <!-- Anagen Phase -->
                <div class="iht-acc-item">
                  <button class="iht-acc-q" type="button" aria-expanded="false">
                    <span class="iht-acc-title">Anagen Phase (Growth Phase)</span>
                    <span class="iht-acc-ico"></span>
                  </button>
                  <div class="iht-acc-a" hidden>
                    <p><strong>Duration:</strong> Typically 2 to 8 years</p>

                    <p>
                      The anagen phase is the active growth stage during which hair follicles produce strong, thick hair strands. In a healthy scalp, nearly 85–90% of hair follicles remain in this phase.
                    </p>

                    <p>
                      When the anagen phase is shortened due to genetic sensitivity, hormonal imbalance, or nutritional deficiencies, hair may gradually become thinner and weaker with each growth cycle.
                    </p>
                  </div>
                </div>

                <!-- Catagen Phase -->
                <div class="iht-acc-item">
                  <button class="iht-acc-q" type="button" aria-expanded="false">
                    <span class="iht-acc-title">Catagen Phase (Transition Phase)</span>
                    <span class="iht-acc-ico"></span>
                  </button>
                  <div class="iht-acc-a" hidden>
                    <p><strong>Duration:</strong> Around 2–3 weeks</p>

                    <p>
                      The catagen phase is a short transitional stage where hair growth stops and the follicle begins to shrink and detach from its blood supply.
                    </p>

                    <p>
                      Only a small percentage of hair follicles remain in this phase at any given time, but it plays an important role in the natural hair growth cycle.
                    </p>
                  </div>
                </div>

              </div>

              <!-- RIGHT COLUMN -->
              <div class="iht-acc-col">

                <!-- Telogen Phase -->
                <div class="iht-acc-item">
                  <button class="iht-acc-q" type="button" aria-expanded="false">
                    <span class="iht-acc-title">Telogen Phase (Resting & Shedding Phase)</span>
                    <span class="iht-acc-ico"></span>
                  </button>
                  <div class="iht-acc-a" hidden>
                    <p><strong>Duration:</strong> Approximately 2–3 months</p>

                    <p>
                      During the telogen phase, hair follicles rest and hair growth temporarily stops. At the end of this phase, hair strands shed to make way for new growth.
                    </p>

                    <p>
                      Normally about 10–15% of scalp hair is in this phase. When too many follicles enter this stage prematurely, noticeable hair shedding may occur.
                    </p>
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
<section class="celeb-story-white">
  <div class="container">

    <h2 class="results-title">Can Hair Loss Be Reversed?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">

      <div class="cs-img">
        <img loading="lazy" src="<?= base_url('assets/images/androgenetic-alopecia-early-signs.png') ?>" alt="Can hair loss be reversed with proper diagnosis and treatment">
      </div>

      <div class="cs-content">

        <p class="cs-text">
          Hair loss is one of the most commonly managed concerns amongst hair restoration specialists in India. In some cases it can be reversed, but the outcome depends on the cause, stage of hair loss, and follicular health.
        </p>

        <p class="cs-text">
          Clinical studies suggest that <strong>hair loss is more likely to be reversible when:</strong>
        </p>

        <ul class="feature-list">
          <li>Hair follicles are still active</li>
          <li>Hair loss is detected in the early stages</li>
          <li>The underlying cause is identified and treated in time</li>
        </ul>

        <p class="cs-text">
          As hair loss progresses, follicles may gradually lose their ability to regenerate hair, making reversal limited or sometimes no longer possible.
        </p>

        <p class="cs-text">
          At <a href="<?= base_url() ?>">India Hair Transplant (IHT)</a>, dermatologists assess the hair growth cycle, follicle activity, and progression risk to determine whether hair loss is reversible, controllable, or permanent. This evaluation helps guide treatment decisions that focus on long-term hair health.
        </p>

      </div>

    </div>

  </div>
</section>


<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Hair Loss Treatments We Offer at IHT Clinic</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
         Hair loss does not progress the same way in every individual, which is why treatment needs to be medically planned rather than standardised. 

        </p>

        <p class="cs-text">
         At India Hair Transplant (IHT), hair loss treatment is guided by clinical outcomes, long-term results, and real patient success stories. Led by some of the best dermatologists in India with extensive experience in hair loss management, our team has helped thousands of patients achieve visible improvement in hair density, hair quality, and scalp health. We offer advanced hair restoration therapies such as <a href="<?= base_url('prp-hair-treatment') ?>">PRP therapy</a>, <a href="<?= base_url('gfc-hair-treatment') ?>">GFC therapy</a>, <a href="<?= base_url('hair-transplant') ?>">hair transplant</a> and other customised medical hair loss treatments, supported by modern diagnostic tools and internationally recognised protocols.

        </p>

        <p class="cs-text">
        Each treatment is planned after a detailed hair and scalp analysis, evaluation of follicle activity, and assessment of progression risk. This structured approach ensures therapies are chosen for safety, effectiveness, and realistic outcomes, with a clear focus on long-term hair and scalp health.

        </p>

     
      </div>
    </div>

  </div>
</section>

<section class="iht-cta-strip">
  <div class="container iht-cta-wrap">
    <p class="iht-cta-text">
      Consult our hair specialists to evaluate your hair loss and discover the most suitable treatment plan for your condition.
    </p>
    <a href="tel:+919780983427" class="iht-cta-btn">Call +91 97809 83427</a>
  </div>
</section>
    




<?= $this->include('partials/location') ?>


<section class="results-section faq-sec faq--light">
  <div class="container">
    <h2 class="results-title">Frequently Asked Questions – Hair Loss Treatment</h2>
    <div class="results-divider">
      <span class="line"></span><span class="cross">+</span><span class="line"></span>
    </div>

    <div class="faq-list" id="faqList">

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>What is the best hair loss treatment in India?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          The best hair loss treatment in India depends on the cause and severity of hair loss. Medical treatments such as PRP therapy, GFC therapy, and dermatologist-guided therapies are commonly used to control hair loss and improve hair quality.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Can minoxidil cure hair loss permanently?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Minoxidil does not cure hair loss permanently. It helps slow hair loss and support regrowth in certain conditions while it is being used consistently. Stopping treatment may lead to a return of hair fall, which is why dermatologist guidance is important before starting or continuing therapy.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>How do I choose the right dermatologist for hair loss treatment?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          The right dermatologist looks beyond visible hair fall and focuses on the actual cause of hair loss. A proper medical evaluation ensures treatment is safe, personalised, and effective. A qualified dermatologist will:
          <ul>
            <li>Identify the root cause, not just symptoms</li>
            <li>Assess hair loss pattern, stage, and follicle health</li>
            <li>Create a customised treatment plan</li>
            <li>Use evidence-based medical therapies</li>
            <li>Set realistic expectations for results</li>
          </ul>
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>How is hair loss different in men and women?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Hair loss in men commonly follows a patterned progression involving the hairline and crown, while hair loss in women usually presents as diffuse thinning and reduced volume. The causes, progression, and treatment approach can differ, making proper diagnosis essential for effective management.
        </div>
      </article>

    </div>
  </div>
</section>

<section>
    <aside class="faq-author faq-author--ak">
      <img loading="lazy" src="<?= base_url('assets/images/dr-kapil-dua-icon.png') ?>" alt="Dr. Kapil Dua">
      <div class="fa-meta">
        <p class="fa-row"><strong>Reviewed by:</strong> <a href="<?= base_url('dr-kapil-dua') ?>">Dr. Kapil Dua</a></p>
        <p class="fa-row">MBBS, MS - Chairman &amp; Chief Hair Transplant Surgeon</p>
        <p class="fa-row"><strong>Updated on:</strong> March 14, 2026</p>
      </div>
    </aside>
  
</section>

</div>

<!-- Footer File Include -->

<?= $this->endSection() ?>
