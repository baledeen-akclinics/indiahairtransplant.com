<?php
// "Know More" on each clinic card points to the matching city page for the
// type of page it sits on:
//   PRP / GFC pages            -> the same treatment's city page
//   hair loss and scalp pages  -> the PRP city page (non-surgical hair loss care)
//   everything else            -> the hair transplant city page
$clinicPage = trim(uri_string(), '/');
$hairLossPages = [
    'hair-loss', 'causes-of-hair-loss', 'hair-loss-in-men', 'hair-loss-in-women', 'hair-loss-assessment',
    'androgenetic-alopecia', 'alopecia-areata', 'anagen-effluvium', 'telogen-effluvium', 'cicatricial-alopecia',
    'traction-alopecia', 'dandruff', 'seborrheic-dermatitis', 'scalp-psoriasis', 'scalp-folliculitis',
    'low-level-laser-therapy', 'minoxidil-for-hair-loss',
];
if (in_array($clinicPage, ['prp-hair-treatment', 'gfc-hair-treatment'], true)) {
    $clinicLinkPrefix = $clinicPage . '-in-';
    $clinicLinkLabel  = $clinicPage === 'gfc-hair-treatment' ? 'GFC therapy' : 'PRP treatment';
} elseif (in_array($clinicPage, $hairLossPages, true)) {
    $clinicLinkPrefix = 'prp-hair-treatment-in-';
    $clinicLinkLabel  = 'hair loss treatment';
} else {
    $clinicLinkPrefix = 'hair-transplant-in-';
    $clinicLinkLabel  = 'hair transplant';
}
?>
<section class="results-section clinics clinics--white" aria-labelledby="clinicsHeading">
  <div class="container">
    <h2 class="results-title" id="clinicsHeading">Check Your Nearest IHT Clinic</h2>
    <div class="results-divider"><span class="line"></span><span class="cross">+</span><span class="line"></span></div>

    <div class="results-carousel" role="region" aria-roledescription="carousel" aria-label="Clinics">
      <button class="rc-arrow rc-prev" aria-label="Previous">‹</button>
      <button class="rc-arrow rc-next" aria-label="Next">›</button>

      <div class="rc-track" id="clinicsTrack">
        <figure class="rc-slide">
          <article class="clinic-card">
            <header class="clinic-head">
              <h3 class="clinic-title">IHT Clinic, Delhi</h3>
            </header>
            <div class="clinic-body">
              <p class="clinic-row"><span class="ico"><svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" fill="currentColor" />
                  </svg></span>M-20, GK-I, Near M Block Market, Delhi</p>
              <p class="clinic-row"><span class="ico"><svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1.3 1.3 0 0 1 1.3-.3 10.2 10.2 0 0 0 3.3.5 1.3 1.3 0 0 1 1.3 1.3v3.7a1.3 1.3 0 0 1-1.3 1.3A18.7 18.7 0 0 1 3 5.4 1.3 1.3 0 0 1 4.3 4h3.7A1.3 1.3 0 0 1 9.3 5.3c0 1.1.2 2.2.5 3.3.1.4 0 .9-.3 1.3l-2.9 2.9Z" fill="currentColor" />
                  </svg></span><a href="tel:+918699003797">+91 86990 03797</a></p>
              <p class="clinic-row"><span class="ico"><svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2" /><path d="M12 7v5l3.5 2" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                  </svg></span>Mon–Sun: 10:30 AM – 6:30 PM</p>
            </div>
            <footer class="clinic-foot">
              <a class="btn btn--ghost btn--sm" href="<?= base_url($clinicLinkPrefix . 'delhi') ?>" aria-label="<?= esc(ucfirst($clinicLinkLabel)) ?> in Delhi">Know More</a>
              <a class="btn btn--outline btn--sm" target="_blank" href="https://www.google.com/maps/dir//AK+Clinics+-+Hair+Transplant+Delhi+-+Best+Hair+Transplant+Clinic+In+Delhi+NCR+M+20,+Hansraj+Gupta+Rd,+near+M+Block+Market,+Greater+Kailash-1,+M+Block,+Greater+Kailash+I,+Greater+Kailash+New+Delhi,+Delhi+110048/@28.5493619,77.2347296,14z/data=!4m5!4m4!1m0!1m2!1m1!1s0x391a83c5cd3f06e9:0x86a558e406078cfd">Get Direction</a>
            </footer>
          </article>
        </figure>
        <figure class="rc-slide">
          <article class="clinic-card">
            <header class="clinic-head">
              <h3 class="clinic-title">IHT Clinic, Ludhiana (Kips Market)</h3>
            </header>
            <div class="clinic-body">
              <p class="clinic-row"><span class="ico"><svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" fill="currentColor" />
                  </svg></span>51-E, Sarabha Nagar, Opp Kipps Market. </p>
              <p class="clinic-row"><span class="ico"><svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1.3 1.3 0 0 1 1.3-.3 10.2 10.2 0 0 0 3.3.5 1.3 1.3 0 0 1 1.3 1.3v3.7a1.3 1.3 0 0 1-1.3 1.3A18.7 18.7 0 0 1 3 5.4 1.3 1.3 0 0 1 4.3 4h3.7A1.3 1.3 0 0 1 9.3 5.3c0 1.1.2 2.2.5 3.3.1.4 0 .9-.3 1.3l-2.9 2.9Z" fill="currentColor" />
                  </svg></span><a href="tel:+918699003797">+91 86990 03797</a></p>
              <p class="clinic-row"><span class="ico"><svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2" /><path d="M12 7v5l3.5 2" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                  </svg></span>Mon–Sun: 10:30 AM – 6:30 PM</p>
            </div>
            <footer class="clinic-foot">
              <a class="btn btn--ghost btn--sm" href="<?= base_url($clinicLinkPrefix . 'ludhiana') ?>" aria-label="<?= esc(ucfirst($clinicLinkLabel)) ?> in Ludhiana">Know More</a>
              <a class="btn btn--outline btn--sm" target="_blank" href="https://maps.app.goo.gl/YVDA7hQoYqQEeLEt7">Get Direction</a>
            </footer>
          </article>
        </figure>
        <figure class="rc-slide">
          <article class="clinic-card">
            <header class="clinic-head">
              <h3 class="clinic-title">IHT Clinic, Ludhiana (South City)</h3>
            </header>
            <div class="clinic-body">
              <p class="clinic-row"><span class="ico"><svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" fill="currentColor" />
                  </svg></span>60, Canal Rd, South End, Aggar Nagar.</p>
              <p class="clinic-row"><span class="ico"><svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1.3 1.3 0 0 1 1.3-.3 10.2 10.2 0 0 0 3.3.5 1.3 1.3 0 0 1 1.3 1.3v3.7a1.3 1.3 0 0 1-1.3 1.3A18.7 18.7 0 0 1 3 5.4 1.3 1.3 0 0 1 4.3 4h3.7A1.3 1.3 0 0 1 9.3 5.3c0 1.1.2 2.2.5 3.3.1.4 0 .9-.3 1.3l-2.9 2.9Z" fill="currentColor" />
                  </svg></span><a href="tel:+918699003797">+91 86990 03797</a></p>
              <p class="clinic-row"><span class="ico"><svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2" /><path d="M12 7v5l3.5 2" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                  </svg></span>Mon–Sun: 10:30 AM – 6:30 PM</p>
            </div>
            <footer class="clinic-foot">
              <a class="btn btn--ghost btn--sm" href="<?= base_url($clinicLinkPrefix . 'ludhiana') ?>" aria-label="<?= esc(ucfirst($clinicLinkLabel)) ?> in Ludhiana">Know More</a>
              <a class="btn btn--outline btn--sm" target="_blank" href="https://maps.app.goo.gl/dm1sDLoYsLvfBfKB8">Get Direction</a>
            </footer>
          </article>
        </figure>
        <figure class="rc-slide">
          <article class="clinic-card">
            <header class="clinic-head">
              <h3 class="clinic-title">IHT Clinic, Bangalore</h3>
            </header>
            <div class="clinic-body">
              <p class="clinic-row"><span class="ico"><svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" fill="currentColor" />
                  </svg></span>149, 10th Cross Rd, Indira Nagar, Indiranagar</p>
              <p class="clinic-row"><span class="ico"><svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1.3 1.3 0 0 1 1.3-.3 10.2 10.2 0 0 0 3.3.5 1.3 1.3 0 0 1 1.3 1.3v3.7a1.3 1.3 0 0 1-1.3 1.3A18.7 18.7 0 0 1 3 5.4 1.3 1.3 0 0 1 4.3 4h3.7A1.3 1.3 0 0 1 9.3 5.3c0 1.1.2 2.2.5 3.3.1.4 0 .9-.3 1.3l-2.9 2.9Z" fill="currentColor" />
                  </svg></span><a href="tel:+918699003797">+91 86990 03797</a></p>
              <p class="clinic-row"><span class="ico"><svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2" /><path d="M12 7v5l3.5 2" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                  </svg></span>Mon–Sun: 10:30 AM – 6:30 PM</p>
            </div>
            <footer class="clinic-foot">
              <a class="btn btn--ghost btn--sm" href="<?= base_url($clinicLinkPrefix . 'bangalore') ?>" aria-label="<?= esc(ucfirst($clinicLinkLabel)) ?> in Bangalore">Know More</a>
              <a class="btn btn--outline btn--sm" target="_blank" href="https://maps.app.goo.gl/qgX83P9UfZ3YUXfo9">Get Direction</a>
            </footer>
          </article>
        </figure>

      </div>
    </div>
  </div>
</section>