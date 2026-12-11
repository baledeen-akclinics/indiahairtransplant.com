<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<!-- Page scope wrapper (needed for .iht-about CSS) -->
<div class="iht-about">

  <div class="brand-accent" aria-hidden="true"></div>

  <!-- ============ BANNER ============ -->
  <section class="page-hero" role="banner" aria-label="Hair Transplant in Hanumangarh Banner">
    <div class="container wrap">
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="<?= base_url() ?>">Home</a>
        <span class="sep">›</span>

        <a href="<?= base_url('hair-transplant') ?>">Hair Transplant</a>
        <span class="sep">›</span>

        <span aria-current="page">Hair Transplant in Hanumangarh</span>
      </nav>

      <h1 class="page-title">Hair Transplant in Hanumangarh</h1>
      <p class="page-sub">
        Planning a hair transplant in Hanumangarh? Start with a medical evaluation to confirm the hair loss pattern, donor strength, and realistic graft requirement before deciding on surgery.
      </p>
      <?= $this->include('partials/hero-consult-cta') ?>
    </div>
  </section>

  <!-- ============ INTRO ============ -->
  <section class="internal-white">
    <div class="container">

      <h2 class="results-title">Hair Transplant in Hanumangarh and Nearby Options</h2>

      <div class="results-divider" aria-hidden="true">
        <span class="line"></span>
        <span class="cross">✚</span>
        <span class="line"></span>
      </div>

      <div class="cs-wrap">
        <div class="cs-content">

          <p class="cs-text">
            Hanumangarh is a growing district in northern Rajasthan with a mix of working professionals, families, and people travelling for education and business. With increasing awareness, more individuals are now exploring solutions for receding hairlines, crown thinning, and progressive pattern baldness. This is why searches for a reliable hair transplant clinic in Hanumangarh have increased.
          </p>

          <p class="cs-text">
            However, the most important step is not choosing a package—it is understanding whether you actually need a transplant. Many cases of hair fall are linked to treatable causes such as nutritional deficiency, scalp inflammation, stress-related shedding, or early-stage thinning that can respond to medical management. A proper consultation checks your hair loss pattern, shedding activity, scalp health, and donor area strength before planning grafts.
          </p>

          <p class="cs-text">
            In smaller cities, patients may find limited centres offering detailed donor mapping, realistic density planning, and long-term donor management for advanced grades or complex cases. Because of this, some patients from Hanumangarh compare options in nearby larger cities like Jaipur, Delhi, or Chandigarh where dedicated hair transplant teams and structured planning systems are more commonly available.
          </p>

          <p class="cs-text">
            India Hair Transplant (IHT) was founded by Dr. Kapil Dua and Dr. Aman Dua. At IHT, the focus is on scalp assessment, donor preservation, and natural hairline design, with direct involvement of experienced doctors in key surgical steps. The clinic also offers its proprietary technique, Bio-FUE, used in selected cases where refined graft extraction and consistent graft handling are important for natural-looking outcomes. A detailed consultation helps confirm suitability, estimated graft requirement, technique options, recovery expectations, and a realistic cost range based on your scalp findings.
          </p>

        </div>
      </div>

    </div>
  </section>


  <!-- ============ RESULTS ============ -->
  <section class="results-section" id="results" aria-labelledby="resultsHeading">
    <div class="container">
      <h2 id="resultsHeading" class="results-title">Hair Transplant Results Delivered at IHT</h2>

      <div class="results-divider" aria-hidden="true">
        <span class="line"></span>
        <span class="cross" role="img" aria-label="decorative cross">✚</span>
        <span class="line"></span>
      </div>

      <div class="results-carousel" id="resultsCarousel" role="region" aria-roledescription="carousel" aria-label="Before &amp; After Hair Transplant Results for IHT Patients from Hanumangarh">
        <button class="rc-arrow rc-prev" aria-label="Previous results" type="button">‹</button>
        <div class="rc-track" id="rcTrack" aria-live="polite">
          <figure class="rc-slide">
            <div class="rc-card">
              <img loading="lazy" src="<?= base_url('assets/images/iht-result-1.webp') ?>" alt="Hair transplant before and after result at IHT patient 1">
            </div>
          </figure>
          <figure class="rc-slide">
            <div class="rc-card">
              <img loading="lazy" src="<?= base_url('assets/images/iht-result-2.webp') ?>" alt="Hair transplant before and after result at IHT patient 2">
            </div>
          </figure>
          <figure class="rc-slide">
            <div class="rc-card">
              <img loading="lazy" src="<?= base_url('assets/images/iht-result-3.webp') ?>" alt="Hair transplant before and after result at IHT patient 3">
            </div>
          </figure>
          <figure class="rc-slide">
            <div class="rc-card">
              <img loading="lazy" src="<?= base_url('assets/images/iht-result-4.webp') ?>" alt="Hair transplant before and after result at IHT patient 4">
            </div>
          </figure>
          <figure class="rc-slide">
            <div class="rc-card">
              <img loading="lazy" src="<?= base_url('assets/images/iht-result-5.webp') ?>" alt="Hair transplant before and after result at IHT patient 5">
            </div>
          </figure>
          <figure class="rc-slide">
            <div class="rc-card">
              <img loading="lazy" src="<?= base_url('assets/images/iht-result-6.webp') ?>" alt="Hair transplant before and after result at IHT patient 6">
            </div>
          </figure>
        </div>
        <button class="rc-arrow rc-next" aria-label="Next results" type="button">›</button>
      </div>

      <p class="results-text">
        These results reflect careful graft planning, safe graft handling, and realistic density design based on individual scalp and donor findings. New growth typically begins around 3 to 4 months, while final maturity and visible density are commonly assessed between 10 to 12 months.
      </p>

      <div class="results-cta">
        <a class="results-button" href="#results">See More Results</a>
      </div>
    </div>
  </section>



  <!-- ============ WHAT IS HT ============ -->
  <section class="internal-grey">
    <div class="container">

      <h2 class="results-title">What is a Hair Transplant?</h2>

      <div class="results-divider" aria-hidden="true">
        <span class="line"></span>
        <span class="cross">✚</span>
        <span class="line"></span>
      </div>

      <div class="cs-wrap">
        <div class="cs-content">

          <p class="cs-text">
            A hair transplant is a surgical procedure in which healthy hair follicles, usually taken from the back or sides of the scalp, are moved to areas affected by thinning or baldness using precise surgical techniques. Since donor hair is naturally resistant to hair loss, these follicles can continue to grow after transplantation, making the procedure a long-term option for suitable candidates.
          </p>

          <p class="cs-text">
            Hair transplantation is a medical procedure where outcomes depend on accurate assessment, careful planning, and precise execution. A reliable clinic evaluates donor capacity, designs a realistic hairline, and follows safe graft handling protocols to support stable growth and natural-looking coverage.
          </p>

        </div>
      </div>

    </div>
  </section>



  <!-- ============ CANDIDATE ============ -->
  <section class="internal-white">
    <div class="container">

      <h2 class="results-title">Who Is the Right Candidate for a Hair Transplant?</h2>
      <div class="results-divider" aria-hidden="true">
        <span class="line"></span><span class="cross">✚</span><span class="line"></span>
      </div>

      <div class="cs-wrap">
        <div class="cs-content">

          <p class="cs-text">
            Not every person with hair fall is a suitable candidate for a hair transplant. That is why a detailed medical evaluation is essential before planning surgery. During consultation, your hair loss pattern, donor area strength, scalp condition, and long-term progression risk are assessed to decide whether surgery is the right option and what coverage can be achieved realistically.
          </p>

          <p class="cs-text">
            <strong>When a hair transplant may not be advised:</strong> Surgery may be postponed or avoided in cases of active scalp infection, uncontrolled medical conditions affecting healing, ongoing sudden shedding without diagnosis, very weak donor area, or unrealistic expectations about density.
          </p>

          <!-- Accordion -->
          <div class="iht-acc" data-accordion="multi">
            <div class="iht-acc-shell">

              <div class="iht-acc-cols">

                <!-- LEFT COLUMN -->
                <div class="iht-acc-col">

                  <div class="iht-acc-item">
                    <button class="iht-acc-q" type="button" aria-expanded="false">
                      <span class="iht-acc-title">Hair Loss Patterns</span>
                      <span class="iht-acc-ico" aria-hidden="true"></span>
                    </button>
                    <div class="iht-acc-a" hidden="">
                      <ul>
                        <li>Male or female pattern hair loss</li>
                        <li>Receding hairline, temple recession, or crown thinning</li>
                        <li>Relatively stable progression (not sudden or patchy shedding without diagnosis)</li>
                      </ul>
                    </div>
                  </div>

                  <div class="iht-acc-item">
                    <button class="iht-acc-q" type="button" aria-expanded="false">
                      <span class="iht-acc-title">Density &amp; Restoration Needs</span>
                      <span class="iht-acc-ico" aria-hidden="true"></span>
                    </button>
                    <div class="iht-acc-a" hidden="">
                      <ul>
                        <li>Scalp density improvement for hairline, temples, or crown</li>
                        <li>Hair loss due to scars, injury, burns, or previous surgery (after medical evaluation)</li>
                        <li>Beard, moustache, or eyebrow restoration in selected cases</li>
                      </ul>
                    </div>
                  </div>

                </div>

                <!-- RIGHT COLUMN -->
                <div class="iht-acc-col">

                  <div class="iht-acc-item">
                    <button class="iht-acc-q" type="button" aria-expanded="false">
                      <span class="iht-acc-title">Donor Area &amp; Medical Suitability</span>
                      <span class="iht-acc-ico" aria-hidden="true"></span>
                    </button>
                    <div class="iht-acc-a" hidden="">
                      <ul>
                        <li>A stable and adequately dense donor area for safe graft extraction</li>
                        <li>Medical fitness for a minor surgical procedure</li>
                        <li>No active scalp infection or untreated condition affecting healing</li>
                        <li>Realistic expectations about coverage and density</li>
                      </ul>
                      <p>
                        Final suitability can only be decided after an in-person evaluation and scalp analysis by a qualified medical team.
                      </p>
                    </div>
                  </div>

                </div>

              </div><!-- /.iht-acc-cols -->
            </div><!-- /.iht-acc-shell -->
          </div><!-- /.iht-acc -->

        </div>
      </div>

    </div>
  </section>



  <!-- ============ VIDEOS ============ -->
  <section class="results-section videos" id="videos">
    <div class="container">
      <h2 class="results-title">Hair Transplant Videos by the IHT Team</h2>

      <div class="results-divider" aria-hidden="true">
        <span class="line"></span>
        <span class="cross" role="img" aria-label="decorative cross">✚</span>
        <span class="line"></span>
      </div>

      <div class="results-carousel" id="videosCarousel" role="region" aria-roledescription="carousel" aria-label="Hair Transplant Videos Hanumangarh">
        <button class="rc-arrow rc-prev" aria-label="Previous videos" type="button">‹</button>

        <div class="rc-track" id="videosTrack" aria-live="polite">
          <figure class="rc-slide">
            <a class="yt-card" href="https://www.youtube.com/watch?v=THKeJ2Z2YyE" data-yid="THKeJ2Z2YyE" aria-label="Play hair transplant myths video">
              <img loading="lazy" class="yt-thumb" src="<?= base_url('assets/images/hair-transplant-myths-and-facts.jpg') ?>" alt="Hair transplant myths and facts video by IHT team">
              <span class="yt-play" aria-hidden="true">
                <svg viewBox="0 0 68 48" xmlns="http://www.w3.org/2000/svg">
                  <path d="M66.52 7.85a8 8 0 0 0-5.64-5.65C56.1 1 34 1 34 1s-22.1 0-26.88 1.2A8 8 0 0 0 1.48 7.85 83.4 83.4 0 0 0 .28 24a83.4 83.4 0 0 0 1.2 16.15 8 8 0 0 0 5.64 5.65C12.9 47 34 47 34 47s22.1 0 26.88-1.2a8 8 0 0 0 5.64-5.65A83.4 83.4 0 0 0 67.72 24a83.4 83.4 0 0 0-1.2-16.15Z" fill="#212121" opacity=".25"></path>
                  <path d="M45 24 27 14v20z" fill="#fff"></path>
                </svg>
              </span>
            </a>
          </figure>

          <figure class="rc-slide">
            <a class="yt-card" href="https://www.youtube.com/watch?v=Dhm6LF1fYLQ" data-yid="Dhm6LF1fYLQ" aria-label="Play hair transplant podcast video">
              <img loading="lazy" class="yt-thumb" src="<?= base_url('assets/images/hair-transplant-pod-cast-with-anmol-kawtra.jpg') ?>" alt="Hair transplant podcast video by IHT team">
              <span class="yt-play" aria-hidden="true">
                <svg viewBox="0 0 68 48" xmlns="http://www.w3.org/2000/svg">
                  <path d="M66.52 7.85a8 8 0 0 0-5.64-5.65C56.1 1 34 1 34 1s-22.1 0-26.88 1.2A8 8 0 0 0 1.48 7.85 83.4 83.4 0 0 0 .28 24a83.4 83.4 0 0 0 1.2 16.15 8 8 0 0 0 5.64 5.65C12.9 47 34 47 34 47s22.1 0 26.88-1.2a8 8 0 0 0 5.64-5.65A83.4 83.4 0 0 0 67.72 24a83.4 83.4 0 0 0-1.2-16.15Z" fill="#212121" opacity=".25"></path>
                  <path d="M45 24 27 14v20z" fill="#fff"></path>
                </svg>
              </span>
            </a>
          </figure>

          <figure class="rc-slide">
            <a class="yt-card" href="https://www.youtube.com/watch?v=-ZNV5WBHXrI" data-yid="-ZNV5WBHXrI" aria-label="Play video about drinking after hair transplant">
              <img loading="lazy" class="yt-thumb" src="<?= base_url('assets/images/drink-after-hair-transplant.jpg') ?>" alt="Can you drink alcohol after a hair transplant video by IHT team">
              <span class="yt-play" aria-hidden="true">
                <svg viewBox="0 0 68 48" xmlns="http://www.w3.org/2000/svg">
                  <path d="M66.52 7.85a8 8 0 0 0-5.64-5.65C56.1 1 34 1 34 1s-22.1 0-26.88 1.2A8 8 0 0 0 1.48 7.85 83.4 83.4 0 0 0 .28 24a83.4 83.4 0 0 0 1.2 16.15 8 8 0 0 0 5.64 5.65C12.9 47 34 47 34 47s22.1 0 26.88-1.2a8 8 0 0 0 5.64-5.65A83.4 83.4 0 0 0 67.72 24a83.4 83.4 0 0 0-1.2-16.15Z" fill="#212121" opacity=".25"></path>
                  <path d="M45 24 27 14v20z" fill="#fff"></path>
                </svg>
              </span>
            </a>
          </figure>

          <figure class="rc-slide">
            <a class="yt-card" href="https://www.youtube.com/watch?v=oTBzoRLjaZ4" data-yid="oTBzoRLjaZ4" aria-label="Play beard hair transplant video">
              <img loading="lazy" class="yt-thumb" src="<?= base_url('assets/images/beard-hair-transplant.jpg') ?>" alt="Beard hair transplant video by IHT team">
              <span class="yt-play" aria-hidden="true">
                <svg viewBox="0 0 68 48" xmlns="http://www.w3.org/2000/svg">
                  <path d="M66.52 7.85a8 8 0 0 0-5.64-5.65C56.1 1 34 1 34 1s-22.1 0-26.88 1.2A8 8 0 0 0 1.48 7.85 83.4 83.4 0 0 0 .28 24a83.4 83.4 0 0 0 1.2 16.15 8 8 0 0 0 5.64 5.65C12.9 47 34 47 34 47s22.1 0 26.88-1.2a8 8 0 0 0 5.64-5.65A83.4 83.4 0 0 0 67.72 24a83.4 83.4 0 0 0-1.2-16.15Z" fill="#212121" opacity=".25"></path>
                  <path d="M45 24 27 14v20z" fill="#fff"></path>
                </svg>
              </span>
            </a>
          </figure>
        </div>

        <button class="rc-arrow rc-next" aria-label="Next videos" type="button">›</button>
      </div>

      <section class="iht-cta-strip">
        <div class="container iht-cta-wrap">
          <p class="iht-cta-text">
            👉 From Hanumangarh, you can book an appointment for in-person scalp assessment and planning at our Delhi centre.
          </p>
          <a href="tel:+919780983427" class="iht-cta-btn">Call +91 97809 83427</a>
        </div>
      </section>

    </div>
  </section>



  <!-- ============ SERVICES (SAME) ============ -->
  <section class="internal-grey">
    <div class="container">

      <h2 class="results-title">Hair Transplant Services Available at IHT</h2>
      <div class="results-divider" aria-hidden="true">
        <span class="line"></span><span class="cross">✚</span><span class="line"></span>
      </div>

      <div class="cs-wrap">
        <div class="cs-content">

          <p class="cs-text">
            Hair transplant requirements can vary based on hair loss pattern, donor capacity, and the area that needs coverage. At IHT, the treatment plan is decided after evaluation, with a focus on donor safety, proper graft handling, and natural-looking design.
          </p>

          <p class="cs-text">
            Common hair transplant procedures offered include:
          </p>

          <!-- Accordion -->
          <div class="iht-acc" data-accordion="multi">
            <div class="iht-acc-shell">
              <div class="iht-acc-cols">

                <!-- LEFT COLUMN -->
                <div class="iht-acc-col">

                  <div class="iht-acc-item">
                    <button class="iht-acc-q" type="button" aria-expanded="false">
                      <span class="iht-acc-title">Male Hair Transplant</span>
                      <span class="iht-acc-ico" aria-hidden="true"></span>
                    </button>
                    <div class="iht-acc-a" hidden="">
                      <p>
                        Planned for men with pattern hair loss affecting the hairline, temples, or crown. The goal is a natural hairline and balanced density based on donor availability.
                        <a class="iht-readmore" href="<?= base_url('male-hair-transplant') ?>" aria-label="Read more about Male Hair Transplant">Read More</a>
                      </p>
                    </div>
                  </div>

                  <div class="iht-acc-item">
                    <button class="iht-acc-q" type="button" aria-expanded="false">
                      <span class="iht-acc-title">Female Hair Transplant</span>
                      <span class="iht-acc-ico" aria-hidden="true"></span>
                    </button>
                    <div class="iht-acc-a" hidden="">
                      <p>
                        Considered for women with diffuse thinning or reduced volume after evaluation. Grafts are placed carefully between existing hair strands to reduce risk to native hair.
                        <a class="iht-readmore" href="<?= base_url('female-hair-transplant') ?>" aria-label="Read more about Female Hair Transplant">Read More</a>
                      </p>
                    </div>
                  </div>

                  <div class="iht-acc-item">
                    <button class="iht-acc-q" type="button" aria-expanded="false">
                      <span class="iht-acc-title">Body Hair Transplant (BHT)</span>
                      <span class="iht-acc-ico" aria-hidden="true"></span>
                    </button>
                    <div class="iht-acc-a" hidden="">
                      <p>
                        Used in selected cases where scalp donor hair is limited. Beard or body hair may be considered after assessing texture and compatibility.
                        <a class="iht-readmore" href="<?= base_url('body-hair-transplant') ?>" aria-label="Read more about Body Hair Transplant">Read More</a>
                      </p>
                    </div>
                  </div>

                </div>

                <!-- RIGHT COLUMN -->
                <div class="iht-acc-col">

                  <div class="iht-acc-item">
                    <button class="iht-acc-q" type="button" aria-expanded="false">
                      <span class="iht-acc-title">Beard &amp; Moustache Hair Transplant</span>
                      <span class="iht-acc-ico" aria-hidden="true"></span>
                    </button>
                    <div class="iht-acc-a" hidden="">
                      <p>
                        Considered for patchy beard growth, scars, or asymmetry. Correct graft direction is important for a natural beard appearance.
                        <a class="iht-readmore" href="<?= base_url('beard-transplant') ?>" aria-label="Read more about Beard and Moustache Hair Transplant">Read More</a>
                      </p>
                    </div>
                  </div>

                  <div class="iht-acc-item">
                    <button class="iht-acc-q" type="button" aria-expanded="false">
                      <span class="iht-acc-title">Eyebrow Hair Transplant</span>
                      <span class="iht-acc-ico" aria-hidden="true"></span>
                    </button>
                    <div class="iht-acc-a" hidden="">
                      <p>
                        A precision-focused procedure to restore or enhance eyebrow density, planned for symmetry and natural direction.
                        <a class="iht-readmore" href="<?= base_url('eyebrow-hair-transplant') ?>" aria-label="Read more about Eyebrow Hair Transplant">Read More</a>
                      </p>
                    </div>
                  </div>

                  <div class="iht-acc-item">
                    <button class="iht-acc-q" type="button" aria-expanded="false">
                      <span class="iht-acc-title">Revision / Repair Hair Transplant</span>
                      <span class="iht-acc-ico" aria-hidden="true"></span>
                    </button>
                    <div class="iht-acc-a" hidden="">
                      <p>
                        Planned for patients unhappy with prior results such as poor density, unnatural hairline, or low graft survival. Revision requires careful donor reassessment and realistic planning.
                        <a class="iht-readmore" href="<?= base_url('revision-hair-transplant') ?>" aria-label="Read more about Revision or Repair Hair Transplant">Read More</a>
                      </p>
                    </div>
                  </div>

                </div>

              </div><!-- /.iht-acc-cols -->
            </div><!-- /.iht-acc-shell -->
          </div><!-- /.iht-acc -->

        </div>
      </div>

    </div>
  </section>



  <!-- ============ COST (UNIQUE) ============ -->
  <section class="internal-white">
    <div class="container">

      <h2 class="results-title">Hair Transplant Cost in Hanumangarh: What You Should Expect</h2>

      <div class="results-divider" aria-hidden="true">
        <span class="line"></span>
        <span class="cross">✚</span>
        <span class="line"></span>
      </div>

      <div class="cs-wrap">
        <div class="cs-content">

          <p class="cs-text">
            The hair transplant cost in Hanumangarh varies mainly because graft requirement is not the same for every patient. The stage of hair loss, the area to be covered, donor density, hair thickness, and the technique used (such as FUE or Bio-FUE) influence the final estimate. Many patients see an overall range between Rs. 45,000 to Rs. 4,50,000, but an accurate quotation is only possible after scalp examination and donor mapping.
          </p>

          <p class="cs-text">
            In consultation, cost guidance is usually based on:
          </p>

          <ul class="cs-text">
            <li>Hair loss grade and progression risk</li>
            <li>Coverage area (hairline, mid-scalp, crown) and realistic density targets</li>
            <li>Donor capacity and safe extraction limit</li>
            <li>Technique selection and case complexity</li>
            <li>Whether staged sessions are safer for donor and healing</li>
          </ul>

          <div class="iht-table-wrap" role="region" aria-label="Hair transplant graft-wise cost table Hanumangarh" tabindex="0">
            <table class="iht-cost-table">
              <thead>
                <tr>
                  <th>Number of Grafts</th>
                  <th>Estimated Cost Rs.</th>
                  <th>No. of Sittings</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>1000 to 1500 grafts</td>
                  <td>Rs. 40,000 to Rs. 1,20,000</td>
                  <td>1 Sitting</td>
                </tr>
                <tr>
                  <td>1800 to 2200 grafts</td>
                  <td>Rs. 60,000 to Rs. 1,80,000</td>
                  <td>1 Sitting</td>
                </tr>
                <tr>
                  <td>2200 to 2800 grafts</td>
                  <td>Rs. 80,000 to Rs. 2,20,000</td>
                  <td>1 Sitting</td>
                </tr>
                <tr>
                  <td>3500 to 4000 grafts</td>
                  <td>Rs. 1,30,000 to Rs. 3,20,000</td>
                  <td>1 to 2 Sittings</td>
                </tr>
                <tr>
                  <td>4500 to 5500 grafts</td>
                  <td>Rs. 1,70,000 to Rs. 4,50,000</td>
                  <td>2 Sittings</td>
                </tr>
                <tr>
                  <td>5500 plus grafts</td>
                  <td>Final cost decided after detailed medical evaluation</td>
                  <td>2 Sittings</td>
                </tr>
              </tbody>
            </table>
          </div>

        </div>
      </div>

      <div class="cs-content">

        <p class="cs-text">
          If you are comparing clinics, do not judge only by “low per graft rates”. A safe hair transplant plan should explain donor limits and long-term hair loss progression, because donor hair is limited and cannot be replaced once overharvested.
        </p>

        <p class="cs-text">
          Below is a general city wise comparison to help patients from Hanumangarh understand how pricing varies across major Indian cities where advanced hair transplant centres operate.
        </p>

        <div class="iht-table-wrap" role="region" aria-label="City wise hair transplant cost comparison table excluding Hanumangarh" tabindex="0">
          <table class="iht-cost-table">
            <thead>
              <tr>
                <th>City</th>
                <th>Estimated Cost Range Rs.</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><a href="<?= base_url('hair-transplant-in-delhi') ?>" title="Hair Transplant in Delhi">Hair Transplant in Delhi</a></td>
                <td>Rs. 60,000 to Rs. 4,50,000+</td>
              </tr>
              <tr>
                <td><a href="<?= base_url('hair-transplant-in-mumbai') ?>" title="Hair Transplant in Mumbai">Hair Transplant in Mumbai</a></td>
                <td>Rs. 90,000 to Rs. 4,50,000+</td>
              </tr>
              <tr>
                <td><a href="<?= base_url('hair-transplant-in-bangalore') ?>" title="Hair Transplant in Bangalore">Hair Transplant in Bangalore</a></td>
                <td>Rs. 85,000 to Rs. 4,00,000+</td>
              </tr>
              <tr>
                <td><a href="<?= base_url('hair-transplant-in-chandigarh') ?>" title="Hair Transplant in Chandigarh">Hair Transplant in Chandigarh</a></td>
                <td>Rs. 50,000 to Rs. 3,50,000+</td>
              </tr>
              <tr>
                <td><a href="<?= base_url('hair-transplant-in-ludhiana') ?>" title="Hair Transplant in Ludhiana">Hair Transplant in Ludhiana</a></td>
                <td>Rs. 50,000 to Rs. 4,50,000+</td>
              </tr>
            </tbody>
          </table>
        </div>

        <p class="cs-text">
          <strong>Important:</strong> The above figures are indicative averages. Your graft requirement and final estimate should be decided only after scalp analysis, donor mapping, and a medically guided plan.
        </p>

      </div>

    </div>
  </section>



  <?= $this->include('partials/doc') ?>


  <!-- ============ HOW TO CHOOSE (UNIQUE) ============ -->
  <section class="celeb-story-white">
    <div class="container">

      <h2 class="results-title">How to Choose the Right Hair Transplant Clinic in Hanumangarh or Nearby Cities</h2>

      <div class="results-divider" aria-hidden="true">
        <span class="line"></span>
        <span class="cross">✚</span>
        <span class="line"></span>
      </div>

      <div class="cs-wrap">

        <div class="cs-img">
          <img loading="lazy" src="<?= base_url('assets/images/right-hair-transplant-clinic.webp') ?>" alt="How to choose the right hair transplant clinic in Hanumangarh or nearby cities">
        </div>

        <div class="cs-content">

          <p class="cs-text">
            When selecting a hair transplant clinic in Hanumangarh, focus on how the clinic evaluates your case before quoting grafts or cost. A transplant is a surgical procedure, and safe results depend on donor assessment, realistic planning, and correct execution—not on quick promises.
          </p>

          <p class="cs-text">
            If your hair loss is advanced, if you have weak donor density, or if you need revision/repair, some patients prefer travelling to larger centres where structured planning systems and dedicated surgical teams are available. Whether you choose locally or travel, the decision should be based on medical clarity.
          </p>

          <ul class="feature-list">
            <li>Does the doctor evaluate scalp condition and donor density before estimating grafts?</li>
            <li>Is your hair loss stage explained clearly (and not treated as “same for everyone”)?</li>
            <li>Are donor limits and long-term progression discussed to avoid overharvesting?</li>
            <li>Who performs graft extraction and placement, and is doctor involvement defined?</li>
            <li>Are timelines explained properly (shedding phase + gradual regrowth timeline)?</li>
            <li>Are after-care instructions, medicines, and follow-up steps explained in writing?</li>
            <li>Are genuine results shown with proper timelines, not only “immediate photos”?</li>
          </ul>

          <p class="cs-text">
            <strong>Important:</strong> A safe consultation should feel medically guided, not sales-driven. The plan should protect donor hair and set realistic expectations for coverage and density.
          </p>

        </div>

      </div>

    </div>
  </section>



  <!-- ============ ESTIMATOR ============ -->
<?= $this->include('partials/hair-transplant-cost') ?>



  <!-- ============ PLANNING SECTION (UNIQUE HEADING + SAME ACCORDION STRUCTURE) ============ -->
  <section class="internal-white">
    <div class="container">

      <h2 class="results-title">How Treatment Planning Works for Patients Visiting from Hanumangarh</h2>
      <div class="results-divider" aria-hidden="true">
        <span class="line"></span><span class="cross">✚</span><span class="line"></span>
      </div>

      <div class="cs-wrap">
        <div class="cs-content">

          <p class="cs-text">
            India Hair Transplant (IHT) is a specialised hair restoration centre associated with <a href="https://akclinics.com/">AK Clinics</a> (founded in 2007). For patients travelling from Hanumangarh, consultation is focused on confirming diagnosis, assessing donor capacity, estimating graft requirement, and planning a safe procedure with realistic expectations.
          </p>

          <div class="iht-acc" data-accordion="multi">
            <div class="iht-acc-shell">
              <div class="iht-acc-cols">

                <div class="iht-acc-col">

                  <div class="iht-acc-item">
                    <button class="iht-acc-q" type="button" aria-expanded="false">
                      <span class="iht-acc-title">Scalp &amp; Donor Assessment</span>
                      <span class="iht-acc-ico" aria-hidden="true"></span>
                    </button>
                    <div class="iht-acc-a" hidden="">
                      <p>
                        The consultation includes assessing the hair loss pattern, donor density, hair calibre, scalp condition, and long-term progression risk before deciding whether surgery is appropriate.
                      </p>
                    </div>
                  </div>

                  <div class="iht-acc-item">
                    <button class="iht-acc-q" type="button" aria-expanded="false">
                      <span class="iht-acc-title">Graft Estimation &amp; Coverage Planning</span>
                      <span class="iht-acc-ico" aria-hidden="true"></span>
                    </button>
                    <div class="iht-acc-a" hidden="">
                      <p>
                        Grafts are calculated based on the area to be covered and realistic density targets, while keeping donor limitations in mind to prevent overharvesting.
                      </p>
                    </div>
                  </div>

                  <div class="iht-acc-item">
                    <button class="iht-acc-q" type="button" aria-expanded="false">
                      <span class="iht-acc-title">Hairline &amp; Direction Planning</span>
                      <span class="iht-acc-ico" aria-hidden="true"></span>
                    </button>
                    <div class="iht-acc-a" hidden="">
                      <p>
                        Hairline shape and graft direction are planned to match facial proportions and natural growth patterns for a balanced and natural appearance.
                      </p>
                    </div>
                  </div>

                </div>

                <div class="iht-acc-col">

                  <div class="iht-acc-item">
                    <button class="iht-acc-q" type="button" aria-expanded="false">
                      <span class="iht-acc-title">Technique Selection</span>
                      <span class="iht-acc-ico" aria-hidden="true"></span>
                    </button>
                    <div class="iht-acc-a" hidden="">
                      <p>
                        Technique selection (such as FUE or Bio-FUE) depends on donor characteristics, the extent of hair loss, and the overall plan for safe and natural coverage.
                      </p>
                    </div>
                  </div>

                  <div class="iht-acc-item">
                    <button class="iht-acc-q" type="button" aria-expanded="false">
                      <span class="iht-acc-title">After-Care &amp; Follow-Up Guidance</span>
                      <span class="iht-acc-ico" aria-hidden="true"></span>
                    </button>
                    <div class="iht-acc-a" hidden="">
                      <p>
                        Patients receive clear post-operative instructions and follow-up guidance to understand washing, swelling control, shedding phase, and realistic timelines for growth.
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



  <section class="iht-cta-strip">
    <div class="container iht-cta-wrap">
      <p class="iht-cta-text">
        👉 From Hanumangarh, you can book an appointment for in-person scalp assessment, graft estimation, and technique guidance at our Delhi clinic.
      </p>
      <a href="tel:+919780983427" class="iht-cta-btn">Call +91 97809 83427</a>
    </div>
  </section>


  <?= $this->include('partials/location') ?>


  <!-- ============ FAQ (UNIQUE) ============ -->
  <section class="results-section faq-sec faq--light">
    <div class="container">
      <h2 class="results-title">Hair Transplant FAQs for Patients from Hanumangarh</h2>
      <div class="results-divider">
        <span class="line"></span><span class="cross">+</span><span class="line"></span>
      </div>

      <div class="faq-list" id="faqList">

        <article class="faq-item">
          <button class="faq-q" aria-expanded="false">
            <span>Can a hair transplant fix crown thinning?</span>
            <i class="faq-ico" aria-hidden="true"></i>
          </button>
          <div class="faq-a" hidden="">
            Yes, crown thinning can be treated with a hair transplant in suitable candidates. However, the crown usually needs more grafts for visible density, and outcomes depend on donor strength, hair calibre, and realistic planning.
          </div>
        </article>

        <article class="faq-item">
          <button class="faq-q" aria-expanded="false">
            <span>Do I need a dermatologist evaluation before choosing surgery?</span>
            <i class="faq-ico" aria-hidden="true"></i>
          </button>
          <div class="faq-a" hidden="">
            A medical evaluation is important to confirm whether the hair loss is genetic pattern baldness or another treatable cause. This helps avoid unnecessary surgery and ensures correct timing and graft planning.
          </div>
        </article>

        <article class="faq-item">
          <button class="faq-q" aria-expanded="false">
            <span>How many days should I plan if travelling from Hanumangarh?</span>
            <i class="faq-ico" aria-hidden="true"></i>
          </button>
          <div class="faq-a" hidden="">
            Many patients plan a consultation visit and then schedule surgery on a separate date. Some may combine consultation and procedure depending on suitability and appointment availability. Follow-ups can often be guided remotely.
          </div>
        </article>

        <article class="faq-item">
          <button class="faq-q" aria-expanded="false">
            <span>What is the typical hair transplant cost range for my case?</span>
            <i class="faq-ico" aria-hidden="true"></i>
          </button>
          <div class="faq-a" hidden="">
            Cost is based on graft requirement, donor capacity, technique used, and case complexity. Many patients see ranges between Rs. 45,000 to Rs. 4,50,000, but accurate estimation needs scalp and donor evaluation.
          </div>
        </article>

        <article class="faq-item">
          <button class="faq-q" aria-expanded="false">
            <span>When can I return to work after the procedure?</span>
            <i class="faq-ico" aria-hidden="true"></i>
          </button>
          <div class="faq-a" hidden="">
            Many patients return to desk work within a few days, depending on swelling and comfort. Strenuous activity is usually restricted for at least 10 to 14 days. Your doctor will guide you based on your recovery.
          </div>
        </article>

        <article class="faq-item">
          <button class="faq-q" aria-expanded="false">
            <span>How can I book a consultation from Hanumangarh?</span>
            <i class="faq-ico" aria-hidden="true"></i>
          </button>
          <div class="faq-a" hidden="">
            You can book a consultation by calling <strong><a href="tel:+919780983427">+91 97809 83427</a></strong> or messaging us on <a href="https://wa.akclinics.com/AKC3355" target="_blank" rel="noopener">WhatsApp</a>. Our team will guide you regarding appointment scheduling and the evaluation process.
          </div>
        </article>

      </div>
    </div>
  </section>

  <section>
    <aside class="faq-author faq-author--ak">
      <img loading="lazy" src="<?= base_url('assets/images/dr-kapil-dua-icon.png') ?>" alt="Dr. Kapil Dua icon">
      <div class="fa-meta">
        <p class="fa-row"><strong>Reviewed by:</strong> <a href="<?= base_url('dr-kapil-dua') ?>">Dr. Kapil Dua</a></p>
        <p class="fa-row">MBBS, MS - Chairman &amp; Chief Hair Transplant Surgeon</p>
        <p class="fa-row"><strong>Updated on:</strong> February 18, 2026</p>
      </div>
    </aside>
  </section>

</div>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "WebPage",
      "url": "https://indiahairtransplant.com/hair-transplant-in-hanumangarh",
      "isPartOf": {
        "@type": "WebSite",
        "url": "https://indiahairtransplant.com/"
      }
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "Can a hair transplant fix crown thinning?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, crown thinning can be treated with a hair transplant in suitable candidates. However, the crown usually needs more grafts for visible density, and outcomes depend on donor strength, hair calibre, and realistic planning."
          }
        },
        {
          "@type": "Question",
          "name": "Do I need a dermatologist evaluation before choosing surgery?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "A medical evaluation is important to confirm whether the hair loss is genetic pattern baldness or another treatable cause. This helps avoid unnecessary surgery and ensures correct timing and graft planning."
          }
        },
        {
          "@type": "Question",
          "name": "How many days should I plan if travelling from Hanumangarh?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Many patients plan a consultation visit and then schedule surgery on a separate date. Some may combine consultation and procedure depending on suitability and appointment availability. Follow-ups can often be guided remotely."
          }
        },
        {
          "@type": "Question",
          "name": "What is the typical hair transplant cost range for my case?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Cost is based on graft requirement, donor capacity, technique used, and case complexity. Many patients see ranges between Rs. 45,000 to Rs. 4,50,000, but accurate estimation needs scalp and donor evaluation."
          }
        },
        {
          "@type": "Question",
          "name": "When can I return to work after the procedure?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Many patients return to desk work within a few days, depending on swelling and comfort. Strenuous activity is usually restricted for at least 10 to 14 days. Your doctor will guide you based on your recovery."
          }
        },
        {
          "@type": "Question",
          "name": "How can I book a consultation from Hanumangarh?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "You can book a consultation by calling or WhatsApping +91-97799-44207 . Our team will guide you regarding appointment scheduling and the evaluation process."
          }
        }
      ]
    }
  ]
}
</script>

<!-- Footer File Include -->

<?= $this->endSection() ?>
