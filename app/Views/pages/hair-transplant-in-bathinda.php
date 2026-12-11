<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<!-- Page scope wrapper (needed for .iht-about CSS) -->
<div class="iht-about">

  <div class="brand-accent" aria-hidden="true"></div>

  <!-- ============ BANNER ============ -->
  <section class="page-hero" role="banner" aria-label="Hair Transplant in Bathinda Banner">
    <div class="container wrap">
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="<?= base_url() ?>">Home</a>
        <span class="sep">›</span>

        <a href="<?= base_url('hair-transplant') ?>">Hair Transplant</a>
        <span class="sep">›</span>

        <span aria-current="page">Hair Transplant in Bathinda</span>
      </nav>

      <h1 class="page-title">Hair Transplant in Bathinda</h1>
      <p class="page-sub">
        Planning a hair transplant in Bathinda? Start with a proper medical assessment where your hair loss pattern, donor strength, and realistic graft requirement are evaluated before any surgery is suggested.
      </p>
      <?= $this->include('partials/hero-consult-cta') ?>
    </div>
  </section>

  <!-- ============ MEDIA INTRO (image + text) ============ -->
  <section class="internal-white">
    <div class="container">

      <h2 class="results-title">Hair Transplant in Bathinda and Nearby Options</h2>

      <div class="results-divider" aria-hidden="true">
        <span class="line"></span>
        <span class="cross">✚</span>
        <span class="line"></span>
      </div>

      <div class="cs-wrap">
        <div class="cs-content">

          <p class="cs-text">
            Bathinda is a growing city in Punjab with a mix of working professionals, students, and young adults, and many people start noticing hair thinning earlier than expected. Common concerns include frontal hairline recession, crown thinning, and gradual loss of overall density. As this progresses, people often begin searching for a hair transplant clinic in Bathinda to understand whether surgery is actually required and what results can be realistically achieved.
          </p>

          <p class="cs-text">
            For patients in Bathinda, the first step should always be a structured consultation where the doctor checks the pattern of hair loss, donor area strength, scalp condition, and the likelihood of future progression. In some cases, treatment planning can be limited within smaller cities due to variations in surgical infrastructure and team setup. That is why many patients compare local options with established centres in Punjab where hair transplant is performed with consistent protocols and direct surgeon involvement.
          </p>

          <p class="cs-text">
            India Hair Transplant (IHT) is associated with <a href="https://akclinics.com/">AK Clinics</a> (founded in 2007) and was founded by Dr. Kapil Dua and Dr. Aman Dua. At IHT, cases are planned with a focus on donor safety, correct graft calculation, natural hairline design, and safe graft handling. Procedures are performed with direct involvement of experienced doctors, and technique selection is decided based on suitability and long term planning. The clinic also offers its proprietary technique Bio-FUE for selected cases where refined extraction and consistent graft handling are required.
          </p>

          <p class="cs-text">
            Patients from Bathinda commonly visit our Ludhiana centre for in-person evaluation and surgical planning. If you are considering a hair transplant in Bathinda, a consultation helps confirm suitability, expected graft range, technique options, healing expectations, and a realistic cost estimate based on your scalp findings.
          </p>

        </div>
      </div>

    </div>
  </section>


  <section class="results-section" id="results" aria-labelledby="resultsHeading">
    <div class="container">
      <h2 id="resultsHeading" class="results-title">Hair Transplant Results Delivered at IHT</h2>

      <div class="results-divider" aria-hidden="true">
        <span class="line"></span>
        <span class="cross" role="img" aria-label="decorative cross">✚</span>
        <span class="line"></span>
      </div>

      <div class="results-carousel" id="resultsCarousel" role="region" aria-roledescription="carousel" aria-label="Before &amp; After Hair Transplant Results for IHT Patients from Bathinda">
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
        These results reflect medical planning, safe graft handling, and realistic density design based on individual scalp and donor findings. Patient reviews and testimonials also help set the right expectations about timelines and the gradual nature of growth.
      </p>

      <div class="results-cta">
        <a class="results-button" href="#results">See More Results</a>
      </div>
    </div>
  </section>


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
            Because it is a medical procedure, outcomes depend on accurate assessment, donor planning, correct graft placement direction, and safe post procedure care. A reliable clinic should explain what coverage is possible based on donor capacity and the stage of hair loss.
          </p>

        </div>
      </div>

    </div>
  </section>


  <section class="internal-white">
    <div class="container">

      <h2 class="results-title">Who Is the Right Candidate for a Hair Transplant?</h2>
      <div class="results-divider" aria-hidden="true">
        <span class="line"></span><span class="cross">✚</span><span class="line"></span>
      </div>

      <div class="cs-wrap">
        <div class="cs-content">

          <p class="cs-text">
            Not every person with hair fall is a suitable candidate for a hair transplant. A detailed medical evaluation is essential before planning surgery. During consultation, your hair loss pattern, donor area strength, scalp condition, and long term progression risk are assessed to decide whether surgery is the right option and what coverage can be achieved realistically.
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
                        <li>Density improvement for hairline, temples, or crown</li>
                        <li>Hair loss due to scars or injury (after medical evaluation)</li>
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


  <section class="results-section videos" id="videos">
    <div class="container">
      <h2 class="results-title">Hair Transplant Videos by the IHT Team</h2>

      <div class="results-divider" aria-hidden="true">
        <span class="line"></span>
        <span class="cross" role="img" aria-label="decorative cross">✚</span>
        <span class="line"></span>
      </div>

      <div class="results-carousel" id="videosCarousel" role="region" aria-roledescription="carousel" aria-label="Hair Transplant Videos Bathinda">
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
                <svg viewBox="0 0 68 48" xmlns="http://www.youtube.com/watch?v=oTBzoRLjaZ4">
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
            👉 From Bathinda, you can book an appointment for in-person scalp assessment and planning at our Ludhiana centre.
          </p>
          <a href="tel:+919780983427" class="iht-cta-btn">Call +91 97809 83427</a>
        </div>
      </section>

    </div>
  </section>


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


  <section class="internal-white">
    <div class="container">

      <h2 class="results-title">Hair Transplant Cost in Bathinda: What You Should Expect</h2>

      <div class="results-divider" aria-hidden="true">
        <span class="line"></span>
        <span class="cross">✚</span>
        <span class="line"></span>
      </div>

      <div class="cs-wrap">
        <div class="cs-content">

          <p class="cs-text">
            If you are researching the hair transplant cost in Bathinda, the overall cost commonly depends on the baldness stage, graft requirement, donor density, and the technique selected. In most cases, patients may see estimates ranging from Rs. 50,000 to Rs. 4,20,000, but the accurate range can only be decided after donor mapping and graft calculation during consultation.
          </p>

          <p class="cs-text">
            When comparing clinics, it is better to focus on whether graft calculation is realistic, whether donor safety is prioritised, and whether the plan is designed for stable long term coverage. The final cost is usually influenced by:
          </p>

          <ul class="cs-text">
            <li>Norwood stage or grade of baldness</li>
            <li>Total area requiring coverage</li>
            <li>Donor density and scalp flexibility</li>
            <li>Technique used such as Standard FUE or Bio-FUE</li>
            <li>Whether single or multi-session planning is required</li>
          </ul>

          <div class="iht-table-wrap" role="region" aria-label="Hair transplant graft-wise cost table Bathinda" tabindex="0">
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
          While comparing hair transplant clinics in Bathinda, do not judge only by per graft pricing. A low quote may not include proper donor planning, clear surgeon involvement, or realistic density planning. A detailed consultation helps prevent overharvesting and sets clear expectations.
        </p>

        <p class="cs-text">
          Below is a general city wise comparison to help patients from Bathinda understand how pricing varies across major Indian cities where dedicated hair transplant centres operate.
        </p>

        <div class="iht-table-wrap" role="region" aria-label="City wise hair transplant cost comparison table excluding Bathinda" tabindex="0">
          <table class="iht-cost-table">
            <thead>
              <tr>
                <th>City</th>
                <th>Estimated Cost Range Rs.</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>
                  <a href="<?= base_url('hair-transplant-in-delhi') ?>" title="Hair Transplant in Delhi">Hair Transplant in Delhi</a>
                </td>
                <td>Rs. 60,000 to Rs. 4,50,000+</td>
              </tr>
              <tr>
                <td>
                  <a href="<?= base_url('hair-transplant-in-chandigarh') ?>" title="Hair Transplant in Chandigarh">Hair Transplant in Chandigarh</a>
                </td>
                <td>Rs. 50,000 to Rs. 3,50,000+</td>
              </tr>
              <tr>
                <td>
                  <a href="<?= base_url('hair-transplant-in-ludhiana') ?>" title="Hair Transplant in Ludhiana">Hair Transplant in Ludhiana</a>
                </td>
                <td>Rs. 50,000 to Rs. 4,50,000+</td>
              </tr>
              <tr>
                <td>
                  <a href="<?= base_url('hair-transplant-in-mumbai') ?>" title="Hair Transplant in Mumbai">Hair Transplant in Mumbai</a>
                </td>
                <td>Rs. 90,000 to Rs. 4,50,000+</td>
              </tr>
              <tr>
                <td>
                  <a href="<?= base_url('hair-transplant-in-bangalore') ?>" title="Hair Transplant in Bangalore">Hair Transplant in Bangalore</a>
                </td>
                <td>Rs. 85,000 to Rs. 4,00,000+</td>
              </tr>
            </tbody>
          </table>
        </div>

        <p class="cs-text">
          <strong>Important:</strong> The above figures are indicative averages. The exact graft requirement and final estimate are determined only after scalp analysis, donor mapping, and a surgical planning consultation.
        </p>

      </div>

    </div>
  </section>


  <?= $this->include('partials/doc') ?>


  <section class="celeb-story-white">
    <div class="container">

      <h2 class="results-title">How to Choose the Right Hair Transplant Clinic in Bathinda or Nearby Cities</h2>

      <div class="results-divider" aria-hidden="true">
        <span class="line"></span>
        <span class="cross">✚</span>
        <span class="line"></span>
      </div>

      <div class="cs-wrap">

        <div class="cs-img">
          <img loading="lazy" src="<?= base_url('assets/images/right-hair-transplant-clinic.webp') ?>" alt="How to choose the right hair transplant clinic in Bathinda or nearby cities">
        </div>

        <div class="cs-content">

          <p class="cs-text">
            If you are searching for a hair transplant clinic in Bathinda, treat it as a medical decision, not a cosmetic purchase. The right clinic should start with diagnosis, donor assessment, and graft calculation, and only then plan the surgery. In smaller cities, patients may find fewer centres that offer consistent planning protocols and a dedicated surgical team for hair restoration.
          </p>

          <p class="cs-text">
            Many patients from Bathinda consider travelling to established centres like Ludhiana for better planning, structured OT protocols, and direct doctor involvement. The key is to choose a clinic based on medical quality and long term donor safety.
          </p>

          <ul class="feature-list">
            <li>Is a detailed scalp and donor assessment performed before deciding graft count or cost?</li>
            <li>Is your hair loss stage and future progression explained clearly?</li>
            <li>Is the plan designed to protect donor area and avoid overharvesting?</li>
            <li>Who performs the critical surgical steps and is surgeon involvement clearly shared?</li>
            <li>Are hairline design and graft direction planning discussed before surgery?</li>
            <li>Are genuine before and after results shown with correct timelines?</li>
            <li>Are post procedure care, medicines, and follow up schedule explained properly?</li>
          </ul>

          <p class="cs-text">
            <strong>Important:</strong> A reliable consultation should be medically guided and realistic. The goal is stable growth with natural appearance, while protecting donor capacity for future needs.
          </p>

        </div>

      </div>

    </div>
  </section>

<?= $this->include('partials/hair-transplant-cost') ?>


  <section class="internal-white">
    <div class="container">

      <h2 class="results-title">Why Patients from Bathinda Choose IHT</h2>
      <div class="results-divider" aria-hidden="true">
        <span class="line"></span><span class="cross">✚</span><span class="line"></span>
      </div>

      <div class="cs-wrap">
        <div class="cs-content">

          <p class="cs-text">
            India Hair Transplant (IHT) is a specialised hair restoration centre associated with <a href="https://akclinics.com/">AK Clinics</a> (founded in 2007). Patients from Bathinda often visit IHT Ludhiana for structured evaluation, realistic graft planning, and medically guided technique selection aimed at natural looking outcomes and long term donor safety.
          </p>

          <!-- Accordion -->
          <div class="iht-acc" data-accordion="multi">
            <div class="iht-acc-shell">
              <div class="iht-acc-cols">

                <!-- LEFT COLUMN (3 ITEMS) -->
                <div class="iht-acc-col">

                  <div class="iht-acc-item">
                    <button class="iht-acc-q" type="button" aria-expanded="false">
                      <span class="iht-acc-title">Structured Consultation and Planning</span>
                      <span class="iht-acc-ico" aria-hidden="true"></span>
                    </button>
                    <div class="iht-acc-a" hidden="">
                      <p>
                        Every case starts with scalp and donor evaluation, followed by a graft plan based on realistic coverage goals and donor safety.
                      </p>
                    </div>
                  </div>

                  <div class="iht-acc-item">
                    <button class="iht-acc-q" type="button" aria-expanded="false">
                      <span class="iht-acc-title">Technique Selection Based on Suitability</span>
                      <span class="iht-acc-ico" aria-hidden="true"></span>
                    </button>
                    <div class="iht-acc-a" hidden="">
                      <p>
                        Options such as FUE and Bio-FUE are selected based on donor capacity, scalp findings, and stability of hair loss pattern.
                      </p>
                    </div>
                  </div>

                  <div class="iht-acc-item">
                    <button class="iht-acc-q" type="button" aria-expanded="false">
                      <span class="iht-acc-title">Natural Looking Hairline Design</span>
                      <span class="iht-acc-ico" aria-hidden="true"></span>
                    </button>
                    <div class="iht-acc-a" hidden="">
                      <p>
                        Hairline design and graft direction are planned to match facial proportions and natural growth patterns for a realistic appearance.
                      </p>
                    </div>
                  </div>

                </div>

                <!-- RIGHT COLUMN (2 ITEMS) -->
                <div class="iht-acc-col">

                  <div class="iht-acc-item">
                    <button class="iht-acc-q" type="button" aria-expanded="false">
                      <span class="iht-acc-title">Transparent Cost Guidance</span>
                      <span class="iht-acc-ico" aria-hidden="true"></span>
                    </button>
                    <div class="iht-acc-a" hidden="">
                      <p>
                        Cost guidance is explained after evaluation based on graft requirement, technique, and case complexity.
                      </p>
                    </div>
                  </div>

                  <div class="iht-acc-item">
                    <button class="iht-acc-q" type="button" aria-expanded="false">
                      <span class="iht-acc-title">After Care and Follow Up Support</span>
                      <span class="iht-acc-ico" aria-hidden="true"></span>
                    </button>
                    <div class="iht-acc-a" hidden="">
                      <p>
                        Clear post procedure instructions and follow up guidance help patients understand healing, shedding phases, and realistic timelines for growth.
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


  <section class="iht-cta-strip">
    <div class="container iht-cta-wrap">
      <p class="iht-cta-text">
        👉 From Bathinda, you can book an appointment for in-person scalp assessment, graft estimation, and technique guidance at our Ludhiana clinic.
      </p>
      <a href="tel:+919780983427" class="iht-cta-btn">Call +91 97809 83427</a>
    </div>
  </section>


  <?= $this->include('partials/location') ?>


  <section class="results-section faq-sec faq--light">
    <div class="container">
      <h2 class="results-title">Hair Transplant FAQs for Patients from Bathinda</h2>
      <div class="results-divider">
        <span class="line"></span><span class="cross">+</span><span class="line"></span>
      </div>

      <div class="faq-list" id="faqList">

        <article class="faq-item">
          <button class="faq-q" aria-expanded="false">
            <span>Is a hair transplant painful?</span>
            <i class="faq-ico" aria-hidden="true"></i>
          </button>
          <div class="faq-a" hidden="">
            Hair transplant surgery is performed under local anaesthesia, so the procedure is generally well tolerated. Patients may experience mild soreness, tightness, or swelling for a few days, which improves with prescribed medication and proper after care.
          </div>
        </article>

        <article class="faq-item">
          <button class="faq-q" aria-expanded="false">
            <span>Do patients from Bathinda travel for hair transplant?</span>
            <i class="faq-ico" aria-hidden="true"></i>
          </button>
          <div class="faq-a" hidden="">
            Many patients prefer visiting established centres like Ludhiana for structured evaluation, consistent OT protocols, and direct surgeon involvement. The best option depends on your case complexity and comfort with available facilities.
          </div>
        </article>

        <article class="faq-item">
          <button class="faq-q" aria-expanded="false">
            <span>What is the hair transplant cost for patients from Bathinda?</span>
            <i class="faq-ico" aria-hidden="true"></i>
          </button>
          <div class="faq-a" hidden="">
            The cost typically depends on graft requirement, baldness stage, donor density, and technique used. Many patients may see estimates ranging from Rs. 50,000 to Rs. 4,20,000, but an accurate range is shared only after scalp and donor assessment.
          </div>
        </article>

        <article class="faq-item">
          <button class="faq-q" aria-expanded="false">
            <span>How many visits are required if I am travelling from Bathinda?</span>
            <i class="faq-ico" aria-hidden="true"></i>
          </button>
          <div class="faq-a" hidden="">
            Many patients plan one visit for in-person evaluation and a separate visit for surgery. Follow up guidance is often managed remotely, while scheduled reviews are advised as per the doctor.
          </div>
        </article>

        <article class="faq-item">
          <button class="faq-q" aria-expanded="false">
            <span>When will I see visible hair transplant results?</span>
            <i class="faq-ico" aria-hidden="true"></i>
          </button>
          <div class="faq-a" hidden="">
            Hair growth after transplant is gradual. New growth typically begins around 3 to 4 months. Noticeable improvement develops progressively, and final density is commonly seen between 10 to 12 months.
          </div>
        </article>

        <article class="faq-item">
          <button class="faq-q" aria-expanded="false">
            <span>Is consultation important before choosing a clinic in Bathinda?</span>
            <i class="faq-ico" aria-hidden="true"></i>
          </button>
          <div class="faq-a" hidden="">
            Yes. A proper consultation confirms whether you are a suitable candidate, estimates graft requirement, evaluates donor capacity, and explains realistic expectations. This step helps prevent overharvesting and unrealistic promises.
          </div>
        </article>

        <article class="faq-item">
          <button class="faq-q" aria-expanded="false">
            <span>What precautions should I follow during the first 7 days after surgery?</span>
            <i class="faq-ico" aria-hidden="true"></i>
          </button>
          <div class="faq-a" hidden="">
            During the first week, avoid scratching the grafted area, heavy workouts, swimming, tight helmets or caps, smoking, alcohol, and direct sun exposure. Follow the personalised post operative instructions shared during discharge.
          </div>
        </article>

        <article class="faq-item">
          <button class="faq-q" aria-expanded="false">
            <span>How can I book a consultation if I am coming from Bathinda?</span>
            <i class="faq-ico" aria-hidden="true"></i>
          </button>
          <div class="faq-a" hidden="">
            You can book a consultation by calling <strong><a href="tel:+919780983427">+91 97809 83427</a></strong> or messaging us on <a href="https://wa.akclinics.com/AKC3355" target="_blank" rel="noopener">WhatsApp</a>. Our team will guide you regarding evaluation steps and appointment scheduling.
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
      "url": "https://indiahairtransplant.com/hair-transplant-in-bathinda",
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
          "name": "Is a hair transplant painful?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Hair transplant surgery is performed under local anaesthesia, so the procedure is generally well tolerated. Patients may experience mild soreness, tightness, or swelling for a few days, which improves with prescribed medication and proper after care."
          }
        },
        {
          "@type": "Question",
          "name": "Do patients from Bathinda travel for hair transplant?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Many patients prefer visiting established centres like Ludhiana for structured evaluation, consistent OT protocols, and direct surgeon involvement. The best option depends on your case complexity and comfort with available facilities."
          }
        },
        {
          "@type": "Question",
          "name": "What is the hair transplant cost for patients from Bathinda?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "The cost typically depends on graft requirement, baldness stage, donor density, and technique used. Many patients may see estimates ranging from Rs. 50,000 to Rs. 4,20,000, but an accurate range is shared only after scalp and donor assessment."
          }
        },
        {
          "@type": "Question",
          "name": "How many visits are required if I am travelling from Bathinda?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Many patients plan one visit for in-person evaluation and a separate visit for surgery. Follow up guidance is often managed remotely, while scheduled reviews are advised as per the doctor."
          }
        },
        {
          "@type": "Question",
          "name": "When will I see visible hair transplant results?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Hair growth after transplant is gradual. New growth typically begins around 3 to 4 months. Noticeable improvement develops progressively, and final density is commonly seen between 10 to 12 months."
          }
        },
        {
          "@type": "Question",
          "name": "Is consultation important before choosing a clinic in Bathinda?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. A proper consultation confirms whether you are a suitable candidate, estimates graft requirement, evaluates donor capacity, and explains realistic expectations. This step helps prevent overharvesting and unrealistic promises."
          }
        },
        {
          "@type": "Question",
          "name": "What precautions should I follow during the first 7 days after surgery?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "During the first week, avoid scratching the grafted area, heavy workouts, swimming, tight helmets or caps, smoking, alcohol, and direct sun exposure. Follow the personalised post operative instructions shared during discharge."
          }
        },
        {
          "@type": "Question",
          "name": "How can I book a consultation if I am coming from Bathinda?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "You can book a consultation by calling or WhatsApping +91-97799-44207 . Our team will guide you regarding evaluation steps and appointment scheduling."
          }
        }
      ]
    }
  ]
}
</script>

<!-- Footer File Include -->

<?= $this->endSection() ?>
