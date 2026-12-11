<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<!-- Page scope wrapper (needed for .iht-about CSS) -->
<div class="iht-about">

  <div class="brand-accent" aria-hidden="true"></div>

  <!-- ============ BANNER ============ -->
  <section class="page-hero" role="banner" aria-label="Hair Transplant in Jaipur Banner">
    <div class="container wrap">
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="<?= base_url() ?>">Home</a>
        <span class="sep">›</span>

        <a href="<?= base_url('hair-transplant') ?>">Hair Transplant</a>
        <span class="sep">›</span>

        <span aria-current="page">Hair Transplant in Jaipur</span>
      </nav>

      <h1 class="page-title">Hair Transplant in Jaipur</h1>
      <p class="page-sub">
        Looking for a hair transplant in Jaipur? Start with a proper scalp and donor assessment so graft planning, technique selection, and density targets are decided medically—not as a fixed package.
      </p>
      <?= $this->include('partials/hero-consult-cta') ?>
    </div>
  </section>

  <!-- ============ INTRO ============ -->
  <section class="internal-white">
    <div class="container">

      <h2 class="results-title">Hair Transplant in Jaipur: What Patients Should Know</h2>

      <div class="results-divider" aria-hidden="true">
        <span class="line"></span>
        <span class="cross">✚</span>
        <span class="line"></span>
      </div>

      <div class="cs-wrap">
        <div class="cs-content">

          <p class="cs-text">
            Jaipur is one of Rajasthan’s largest cities, with a high number of working professionals, students, and business owners who actively seek treatment for receding hairlines, crown thinning, and progressive pattern baldness. Because awareness is higher and options are wider, patients often compare multiple hair transplant clinics in Jaipur before making a decision.
          </p>

          <p class="cs-text">
            The most important point is that a hair transplant is not the first step for every case of hair fall. Many people have treatable triggers such as scalp inflammation, nutritional deficiencies, stress-related shedding, or early-stage thinning that can respond to medical management. A medically guided clinic first confirms the diagnosis, checks shedding activity, and evaluates donor strength before suggesting surgery.
          </p>

          <p class="cs-text">
            If surgery is appropriate, planning should be based on donor capacity and long-term progression risk. This includes graft estimation for the hairline, mid-scalp, or crown, deciding realistic density, and protecting the donor area to avoid overharvesting. This planning matters even more for patients with higher grades of baldness or a strong family history.
          </p>

          <p class="cs-text">
            India Hair Transplant (IHT) was founded by Dr. Kapil Dua and Dr. Aman Dua. At IHT, cases are planned with a focus on donor safety, natural hairline design, and consistent graft handling, with direct involvement of experienced doctors in key surgical steps. The clinic also offers its proprietary technique, Bio-FUE, used in selected cases where refined extraction and controlled graft handling support natural-looking outcomes. A detailed consultation helps confirm suitability, estimated graft requirement, technique options, recovery expectations, and a realistic cost range based on scalp findings.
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

      <div class="results-carousel" id="resultsCarousel" role="region" aria-roledescription="carousel" aria-label="Before &amp; After Hair Transplant Results for IHT Patients in Jaipur">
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
        Results depend on accurate graft planning, safe extraction, correct graft placement angle, and disciplined after-care. New growth usually begins around 3 to 4 months, while final density is commonly evaluated between 10 to 12 months.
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
            Because donor hair is limited, planning must protect the donor area while achieving realistic coverage. This is why diagnosis, graft calculation, hairline design, and careful graft handling matter as much as the technique used.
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
            Not every person with hair fall is a suitable candidate for a hair transplant. A proper evaluation checks whether the hair loss is stable pattern baldness, whether the donor area can safely provide grafts, and whether the expected coverage is realistic for your stage.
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
                        <li>Density improvement for hairline, temples, mid-scalp, or crown</li>
                        <li>Scar-related hair loss (after medical evaluation)</li>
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

      <div class="results-carousel" id="videosCarousel" role="region" aria-roledescription="carousel" aria-label="Hair Transplant Videos Jaipur">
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
            👉 Book an appointment for in-person scalp assessment and planning. Call our team for scheduling guidance.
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


  <!-- ============ COST (JAIPUR-SPECIFIC) ============ -->
  <section class="internal-white">
    <div class="container">

      <h2 class="results-title">Hair Transplant Cost in Jaipur: What You Should Expect</h2>

      <div class="results-divider" aria-hidden="true">
        <span class="line"></span>
        <span class="cross">✚</span>
        <span class="line"></span>
      </div>

      <div class="cs-wrap">
        <div class="cs-content">

          <p class="cs-text">
            The hair transplant cost in Jaipur generally depends on graft requirement, donor density, hair thickness, and the technique selected. Many patients see a broad range between Rs. 55,000 to Rs. 4,50,000+ because a small hairline correction and an advanced grade case require very different graft planning. A medically guided clinic will confirm your hair loss pattern and donor capacity first, and then provide a realistic estimate.
          </p>

          <p class="cs-text">
            Cost planning usually considers:
          </p>

          <ul class="cs-text">
            <li>Hair loss grade and size of the area to be covered</li>
            <li>Donor density, hair calibre, and safe extraction limit</li>
            <li>Hairline design complexity and crown requirements</li>
            <li>Technique selection (FUE / Bio-FUE in selected cases)</li>
            <li>Need for staged sessions for higher grades</li>
          </ul>

          <div class="iht-table-wrap" role="region" aria-label="Hair transplant graft-wise cost table Jaipur" tabindex="0">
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
          While comparing clinics in Jaipur, avoid deciding purely on discounts or “per graft” offers. The donor area is limited, and a safe plan should explain graft distribution (hairline vs crown), donor limits, and expected outcomes over 10 to 12 months.
        </p>

        <p class="cs-text">
          Below is a general city wise comparison to help patients in Jaipur understand how pricing varies across major Indian cities where advanced hair transplant centres operate.
        </p>

        <div class="iht-table-wrap" role="region" aria-label="City wise hair transplant cost comparison table excluding Jaipur" tabindex="0">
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
          <strong>Important:</strong> These figures are indicative. Your final estimate should be decided only after scalp analysis, donor mapping, and a medically guided plan.
        </p>

      </div>

    </div>
  </section>


  <?= $this->include('partials/doc') ?>


  <!-- ============ HOW TO CHOOSE (JAIPUR-SPECIFIC) ============ -->
  <section class="celeb-story-white">
    <div class="container">

      <h2 class="results-title">How to Choose the Right Hair Transplant Clinic in Jaipur</h2>

      <div class="results-divider" aria-hidden="true">
        <span class="line"></span>
        <span class="cross">✚</span>
        <span class="line"></span>
      </div>

      <div class="cs-wrap">

        <div class="cs-img">
          <img loading="lazy" src="<?= base_url('assets/images/right-hair-transplant-clinic.webp') ?>" alt="How to choose the right hair transplant clinic in Jaipur">
        </div>

        <div class="cs-content">

          <p class="cs-text">
            Jaipur has many hair transplant clinics, so the real difference comes down to evaluation quality and planning. A safe clinic will first confirm diagnosis, assess donor capacity, and explain realistic outcomes before discussing graft numbers or cost.
          </p>

          <p class="cs-text">
            If you have advanced baldness, crown priority, previous transplant history, or weak donor density, insist on a clinic that explains donor limits and long-term planning clearly. The goal is not maximum graft extraction—it is safe extraction with realistic coverage.
          </p>

          <ul class="feature-list">
            <li>Is scalp and donor evaluation done before quoting graft count or cost?</li>
            <li>Is your hair loss stage explained clearly with realistic coverage planning?</li>
            <li>Are donor limits and overharvesting risks discussed openly?</li>
            <li>Who performs graft extraction and placement, and is doctor involvement defined?</li>
            <li>Are timelines explained properly (shedding + gradual regrowth up to 12 months)?</li>
            <li>Is crown planning explained (it often needs more grafts for visible density)?</li>
            <li>Are after-care steps, medicines, and follow-up plan provided clearly?</li>
          </ul>

          <p class="cs-text">
            <strong>Important:</strong> A medically guided plan should feel clear and realistic. If a consultation sounds “too perfect” or promises instant density, consider it a red flag.
          </p>

        </div>

      </div>

    </div>
  </section>


<?= $this->include('partials/hair-transplant-cost') ?>


  <!-- ============ PLANNING SECTION ============ -->
  <section class="internal-white">
    <div class="container">

      <h2 class="results-title">Why Patients in Jaipur Prefer Medically Planned Hair Transplants</h2>
      <div class="results-divider" aria-hidden="true">
        <span class="line"></span><span class="cross">✚</span><span class="line"></span>
      </div>

      <div class="cs-wrap">
        <div class="cs-content">

          <p class="cs-text">
            India Hair Transplant (IHT) is a specialised hair restoration centre associated with <a href="https://akclinics.com/">AK Clinics</a> (founded in 2007). Treatment planning focuses on diagnosis, donor mapping, realistic graft distribution, and safe execution so results look natural and the donor area remains protected long-term.
          </p>

          <div class="iht-acc" data-accordion="multi">
            <div class="iht-acc-shell">
              <div class="iht-acc-cols">

                <div class="iht-acc-col">

                  <div class="iht-acc-item">
                    <button class="iht-acc-q" type="button" aria-expanded="false">
                      <span class="iht-acc-title">Diagnosis Before Surgery</span>
                      <span class="iht-acc-ico" aria-hidden="true"></span>
                    </button>
                    <div class="iht-acc-a" hidden="">
                      <p>
                        Evaluation confirms whether the hair loss is stable pattern baldness or another treatable cause, so surgery is advised only when appropriate.
                      </p>
                    </div>
                  </div>

                  <div class="iht-acc-item">
                    <button class="iht-acc-q" type="button" aria-expanded="false">
                      <span class="iht-acc-title">Donor Mapping &amp; Safe Limits</span>
                      <span class="iht-acc-ico" aria-hidden="true"></span>
                    </button>
                    <div class="iht-acc-a" hidden="">
                      <p>
                        Donor area is assessed for density and safe extraction capacity to reduce the risk of thinning, patchiness, or overharvesting.
                      </p>
                    </div>
                  </div>

                  <div class="iht-acc-item">
                    <button class="iht-acc-q" type="button" aria-expanded="false">
                      <span class="iht-acc-title">Graft Distribution Planning</span>
                      <span class="iht-acc-ico" aria-hidden="true"></span>
                    </button>
                    <div class="iht-acc-a" hidden="">
                      <p>
                        Grafts are planned for hairline, mid-scalp, and crown based on priority areas and realistic density, not “maximum graft” targets.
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
                        Technique selection (FUE / Bio-FUE in selected cases) is based on donor characteristics, case complexity, and planning needs.
                      </p>
                    </div>
                  </div>

                  <div class="iht-acc-item">
                    <button class="iht-acc-q" type="button" aria-expanded="false">
                      <span class="iht-acc-title">After-Care &amp; Growth Timeline</span>
                      <span class="iht-acc-ico" aria-hidden="true"></span>
                    </button>
                    <div class="iht-acc-a" hidden="">
                      <p>
                        Patients receive clear after-care instructions and follow-up guidance to manage healing, swelling, shedding phase, and growth expectations up to 12 months.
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
        👉 To book your consultation, call or WhatsApp our team for appointment scheduling.
      </p>
      <a href="tel:+919780983427" class="iht-cta-btn">Call +91 97809 83427</a>
    </div>
  </section>


  <?= $this->include('partials/location') ?>


  <!-- ============ FAQ (JAIPUR-SPECIFIC) ============ -->
  <section class="results-section faq-sec faq--light">
    <div class="container">
      <h2 class="results-title">Hair Transplant FAQs for Patients in Jaipur</h2>
      <div class="results-divider">
        <span class="line"></span><span class="cross">+</span><span class="line"></span>
      </div>

      <div class="faq-list" id="faqList">

        <article class="faq-item">
          <button class="faq-q" aria-expanded="false">
            <span>How do I know if I need a hair transplant or medical treatment?</span>
            <i class="faq-ico" aria-hidden="true"></i>
          </button>
          <div class="faq-a" hidden="">
            A consultation helps confirm the diagnosis. Some hair fall causes (like inflammation, deficiency, or stress-related shedding) may improve with medical treatment, while stable pattern baldness with adequate donor hair may be suitable for transplant.
          </div>
        </article>

        <article class="faq-item">
          <button class="faq-q" aria-expanded="false">
            <span>Is FUE suitable for most patients in Jaipur?</span>
            <i class="faq-ico" aria-hidden="true"></i>
          </button>
          <div class="faq-a" hidden="">
            FUE is commonly used, but suitability depends on donor density, hair calibre, scalp condition, and the area to be covered. Technique choice should be based on evaluation, not on what is “most advertised”.
          </div>
        </article>

        <article class="faq-item">
          <button class="faq-q" aria-expanded="false">
            <span>What is the typical cost range for a hair transplant in Jaipur?</span>
            <i class="faq-ico" aria-hidden="true"></i>
          </button>
          <div class="faq-a" hidden="">
            Many patients see broad ranges between Rs. 55,000 to Rs. 4,50,000+ depending on graft requirement, baldness stage, technique used, and case complexity. An exact estimate needs scalp and donor assessment.
          </div>
        </article>

        <article class="faq-item">
          <button class="faq-q" aria-expanded="false">
            <span>When will I see visible results after surgery?</span>
            <i class="faq-ico" aria-hidden="true"></i>
          </button>
          <div class="faq-a" hidden="">
            Hair growth is gradual. New growth commonly starts around 3 to 4 months, improves steadily, and final density is typically assessed around 10 to 12 months.
          </div>
        </article>

        <article class="faq-item">
          <button class="faq-q" aria-expanded="false">
            <span>Can a hair transplant fail?</span>
            <i class="faq-ico" aria-hidden="true"></i>
          </button>
          <div class="faq-a" hidden="">
            Poor planning, improper graft handling, weak donor assessment, and non-compliance with after-care can affect outcomes. Choosing a clinic that follows medical planning and explains limitations reduces risk.
          </div>
        </article>

        <article class="faq-item">
          <button class="faq-q" aria-expanded="false">
            <span>How can I book a consultation in Jaipur?</span>
            <i class="faq-ico" aria-hidden="true"></i>
          </button>
          <div class="faq-a" hidden="">
            You can book a consultation by calling <strong><a href="tel:+919780983427">+91 97809 83427</a></strong> or messaging us on <a href="https://wa.akclinics.com/AKC3355" target="_blank" rel="noopener">WhatsApp</a>. Our team will guide you regarding appointment scheduling and evaluation steps.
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
      "url": "https://indiahairtransplant.com/hair-transplant-in-jaipur",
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
          "name": "How do I know if I need a hair transplant or medical treatment?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "A consultation helps confirm the diagnosis. Some hair fall causes (like inflammation, deficiency, or stress-related shedding) may improve with medical treatment, while stable pattern baldness with adequate donor hair may be suitable for transplant."
          }
        },
        {
          "@type": "Question",
          "name": "Is FUE suitable for most patients in Jaipur?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "FUE is commonly used, but suitability depends on donor density, hair calibre, scalp condition, and the area to be covered. Technique choice should be based on evaluation, not on what is “most advertised”."
          }
        },
        {
          "@type": "Question",
          "name": "What is the typical cost range for a hair transplant in Jaipur?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Many patients see broad ranges between Rs. 55,000 to Rs. 4,50,000+ depending on graft requirement, baldness stage, technique used, and case complexity. An exact estimate needs scalp and donor assessment."
          }
        },
        {
          "@type": "Question",
          "name": "When will I see visible results after surgery?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Hair growth is gradual. New growth commonly starts around 3 to 4 months, improves steadily, and final density is typically assessed around 10 to 12 months."
          }
        },
        {
          "@type": "Question",
          "name": "Can a hair transplant fail?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Poor planning, improper graft handling, weak donor assessment, and non-compliance with after-care can affect outcomes. Choosing a clinic that follows medical planning and explains limitations reduces risk."
          }
        },
        {
          "@type": "Question",
          "name": "How can I book a consultation in Jaipur?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "You can book a consultation by calling or WhatsApping +91-97799-44207 . Our team will guide you regarding appointment scheduling and evaluation steps."
          }
        }
      ]
    }
  ]
}
</script>

<!-- Footer File Include -->

<?= $this->endSection() ?>
