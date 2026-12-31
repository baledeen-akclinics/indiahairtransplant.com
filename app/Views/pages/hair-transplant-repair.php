<?= $this->extend('layouts/app') ?>

<?= $this->section('styles') ?>
<style>.iht-about .internal-grey .cs-text a,.iht-about .internal-grey .feature-list a,.iht-about .celeb-story .cs-text a,.iht-about .celeb-story .feature-list a{color:#fff!important;text-decoration:underline;text-underline-offset:2px}.iht-steps{list-style:none;margin:14px 0 0;padding:0;display:grid;gap:12px;counter-reset:ihtstep}.iht-steps li{position:relative;margin:0;padding:14px 18px 14px 62px;background:#fff;border-radius:12px;box-shadow:0 1px 3px rgba(15,24,49,.10)}.iht-steps li::before{counter-increment:ihtstep;content:counter(ihtstep);position:absolute;left:18px;top:14px;width:30px;height:30px;border-radius:50%;background:var(--cta,#f39c12);color:#fff;font:700 14px/30px Inter,sans-serif;text-align:center}.iht-steps--plain li{padding-left:18px;border-left:4px solid var(--cta,#f39c12)}.iht-steps--plain li::before{content:none}.iht-steps h3{margin:0 0 4px;font:600 16px/1.35 Inter,sans-serif;color:#0F1831}.iht-steps p{margin:0;font-size:14.5px;line-height:1.65;color:#374151}@media (min-width:981px){.iht-about .cs-wrap:has(.iht-steps){align-items:start}}.iht-about .iht-steps{padding:0!important;margin-left:0!important}.iht-about .iht-steps--plain li{padding:14px 18px!important}.iht-about .iht-steps li{list-style:none!important}.iht-about .iht-steps h3{color:#0F1831!important}.iht-video{position:relative;width:100%;aspect-ratio:16/9;border-radius:12px;overflow:hidden;margin:0;background:#000;box-shadow:0 10px 30px rgba(0,0,0,.18)}.iht-video-sec .cs-wrap{display:grid!important;grid-template-columns:minmax(0,1.15fr) minmax(0,1fr)!important;gap:36px!important;align-items:center!important;max-width:1180px;margin-left:auto;margin-right:auto}.iht-video-sec .iht-video-col{width:100%}.iht-video-sec .cs-content{max-width:none!important;margin:0!important}.iht-video-sec .cs-content ul{display:block!important;columns:1!important;grid-template-columns:1fr!important}@media (max-width:980px){.iht-video-sec .cs-wrap{grid-template-columns:1fr!important;gap:18px!important}}.iht-video iframe{position:absolute;inset:0;width:100%;height:100%;border:0}@media (max-width:700px){.iht-about .iht-cost-table{min-width:0}.iht-about .iht-cost-table thead th,.iht-about .iht-cost-table tbody td{padding:10px 8px;font-size:13px}}.iht-img-ph{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;width:100%;max-height:520px;padding:20px;border:2px dashed #F58220;border-radius:12px;background:#fff7ea;color:#0F1831;text-align:center;font:500 14px/1.4 Inter,sans-serif}.iht-img-ph strong{color:#cc7a06;font-size:15px}.iht-img-ph em{font-style:normal;color:#4b5563;font-size:13px;max-width:320px}.iht-img-wide{margin:0 0 18px}.iht-img-wide .iht-img-ph{max-height:none}.iht-cards{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px;margin:16px 0}.iht-cards--3{grid-template-columns:repeat(3,minmax(0,1fr))}.iht-about .iht-card{background:#fff;border-radius:12px;padding:18px 20px;border-top:4px solid #F58220;box-shadow:0 2px 10px rgba(15,24,49,.08)}.iht-about .iht-card h3{margin:0 0 6px;font:600 16.5px/1.35 Inter,sans-serif;color:#0F1831!important}.iht-about .iht-cards .iht-card p{margin:0;font-size:14.5px;line-height:1.65;color:#374151!important}.iht-about .iht-card a{color:#d9661a!important}.iht-about .iht-callout{margin:16px 0;padding:14px 18px;border-left:4px solid #F58220;border-radius:8px;background:#fff7ea;color:#0F1831!important;font-size:15px;line-height:1.65}.iht-about .iht-callout a{color:#d9661a!important}.iht-about .cs-content ol.iht-steps{list-style:none!important;padding:0!important;margin:16px 0!important;display:grid!important;gap:12px;counter-reset:ihtstep}.iht-about .cs-content ol.iht-steps>li{position:relative!important;list-style:none!important;margin:0!important;padding:14px 18px 14px 62px!important;background:#fff!important;border-radius:12px!important;box-shadow:0 1px 3px rgba(15,24,49,.10)!important;color:#374151!important}.iht-about .cs-content ol.iht-steps>li::before{counter-increment:ihtstep!important;content:counter(ihtstep)!important;display:block!important;position:absolute!important;left:18px!important;top:14px!important;width:30px!important;height:30px!important;border-radius:50%!important;background:#F58220!important;color:#fff!important;font:700 14px/30px Inter,sans-serif!important;text-align:center!important}.iht-about .cs-content ol.iht-steps>li h3{margin:0 0 4px!important;font:600 16px/1.35 Inter,sans-serif!important;color:#0F1831!important}.iht-about .cs-content ol.iht-steps>li p{margin:0!important;font-size:14.5px!important;line-height:1.65!important;color:#374151!important}.iht-about .cs-content ol.iht-steps>li a{color:#d9661a!important}.iht-docs{display:grid;grid-template-columns:repeat(auto-fit,minmax(460px,1fr));gap:20px;margin:18px 0}.iht-about .iht-docs .iht-doc{background:#fff;border-radius:14px;overflow:hidden;box-shadow:0 4px 16px rgba(15,24,49,.10);display:grid;grid-template-columns:190px 1fr;min-height:240px}.iht-docs .iht-doc-img{background:#f3f4f6;overflow:hidden}.iht-docs .iht-doc-img img{width:100%;height:100%;object-fit:cover;object-position:top center;display:block}.iht-docs .iht-doc-body{padding:18px 20px}.iht-about .iht-docs .iht-doc h3{margin:0;font:700 18px/1.3 Inter,sans-serif;color:#0F1831!important}.iht-about .iht-docs .iht-doc .iht-doc-role{margin:4px 0 10px;color:#d9661a!important;font-weight:600;font-size:14px}.iht-about .iht-docs .iht-doc .iht-doc-body ul{margin:0 0 12px!important;padding-left:18px!important;display:block!important}.iht-about .iht-docs .iht-doc .iht-doc-body ul li{color:#374151!important;font-size:14px;line-height:1.6;list-style:disc!important;padding:0!important;margin:0 0 2px!important}.iht-about .iht-docs .iht-doc .iht-doc-body ul li::before{content:none!important}.iht-about .iht-docs .iht-doc-link{font-weight:600;color:#d9661a!important;text-decoration:underline}@media (max-width:640px){.iht-docs{grid-template-columns:1fr}.iht-about .iht-docs .iht-doc{grid-template-columns:120px 1fr}}.iht-clinics{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,380px));justify-content:center;gap:18px;margin:18px auto}.iht-about .iht-clinic{background:#fff;border-radius:12px;padding:0;overflow:hidden;box-shadow:0 2px 10px rgba(15,24,49,.08);border-top:4px solid #0F1831}.iht-clinic-info{padding:14px 20px 18px}.iht-clinics-row{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px;margin:18px 0}.iht-about .iht-clinics-row .iht-clinic-mini{background:#fff;border-radius:12px;padding:18px;border-top:4px solid #F58220;box-shadow:0 2px 10px rgba(15,24,49,.08);display:flex;flex-direction:column}.iht-about .iht-clinics-row .iht-clinic-mini h3{margin:0 0 8px;font:700 17px/1.3 Inter,sans-serif;color:#0F1831!important}.iht-about .iht-clinics-row .iht-clinic-mini h3 span{display:block;font-size:14px;font-weight:600;color:#d9661a}.iht-about .iht-clinics-row .iht-clinic-mini .iht-clinic-btn{align-self:flex-start}.iht-about .iht-clinics-row .iht-clinic-mini p{margin:0 0 14px;font-size:14px;line-height:1.55;color:#374151!important;flex:1}@media (max-width:980px){.iht-clinics-row{grid-template-columns:repeat(2,minmax(0,1fr))}}@media (max-width:560px){.iht-clinics-row{grid-template-columns:1fr}}.iht-clinics--one{grid-template-columns:1fr!important}.iht-about .iht-clinics--one .iht-clinic{display:grid;grid-template-columns:340px minmax(0,1fr);align-items:stretch;max-width:860px}.iht-clinics--one .iht-clinic-img{aspect-ratio:auto;height:100%;min-height:210px}.iht-clinics--one .iht-clinic-info{padding:18px 24px}@media (max-width:760px){.iht-about .iht-clinics--one .iht-clinic{grid-template-columns:1fr}}.iht-clinic-img{margin:0;aspect-ratio:16/9;overflow:hidden;background:#f3f4f6}.iht-clinic-img img{width:100%;height:100%;object-fit:cover;display:block;border-radius:0!important;box-shadow:none!important}.iht-about .iht-clinic h3{margin:0 0 8px;font:700 16px/1.3 Inter,sans-serif;color:#0F1831!important}.iht-about .iht-clinic h3 span{display:block;font-weight:600;font-size:14px;color:#d9661a}.iht-about .iht-clinics .iht-clinic p{margin:0 0 4px;font-size:14px;line-height:1.5;color:#374151!important}.iht-about .iht-clinic a{color:#0F1831!important}.iht-about .iht-clinic-near{color:#6b7280!important;font-size:13.5px!important}.iht-about a.iht-clinic-btn{display:inline-block;margin-top:8px;padding:8px 16px;border-radius:999px;background:#F58220;color:#fff!important;font-weight:600;font-size:14px;text-decoration:none}@media (max-width:980px){.iht-cards,.iht-cards--3{grid-template-columns:1fr}}.iht-about .iht-intro .iht-quick{background:#fff;border-left:5px solid #F58220;border-radius:12px;padding:18px 22px;margin:0 0 16px;box-shadow:0 2px 10px rgba(15,24,49,.10)}.iht-about .iht-intro .iht-quick-label{display:inline-block;margin:0 0 6px;font:700 12px/1 Inter,sans-serif;letter-spacing:.08em;text-transform:uppercase;color:#d9661a}.iht-about .iht-intro .iht-quick p{margin:0;color:#0F1831!important;font-size:16px;line-height:1.7}.iht-about .iht-intro .cs-text{font-size:15.5px;line-height:1.75}.iht-norwood{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:14px;margin:18px 0}.iht-about .iht-norwood .iht-nw{background:#fff;border-radius:12px;padding:14px 10px 16px;text-align:center;box-shadow:0 2px 10px rgba(15,24,49,.08);border-bottom:4px solid #F58220}.iht-norwood .iht-nw img{height:110px;width:auto;margin:0 auto 8px;display:block;box-shadow:none!important;border-radius:0!important}.iht-about .iht-norwood .iht-nw h3{margin:0 0 4px;font:700 15px/1.3 Inter,sans-serif;color:#0F1831!important}.iht-about .iht-norwood .iht-nw p{margin:0 0 6px;font-size:13px;line-height:1.4;color:#4b5563!important}.iht-about .iht-norwood .iht-nw span{display:inline-block;font:700 13.5px/1.3 Inter,sans-serif;color:#d9661a}@media (max-width:980px){.iht-norwood{grid-template-columns:repeat(3,minmax(0,1fr))}}@media (max-width:560px){.iht-norwood{grid-template-columns:repeat(2,minmax(0,1fr))}}.iht-cta-text a{color:#fff!important;text-decoration:underline;text-underline-offset:2px}.celeb-story .iht-img-ph{background:#fff7ea}</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="iht-about">

  <div class="brand-accent" aria-hidden="true"></div>

<section class="page-hero" role="banner" aria-label="Hair Transplant Repair: Correcting a Previous Transplant banner">
  <div class="container wrap">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= base_url() ?>">Home</a>
      <span class="sep">›</span>
      <a href="<?= base_url('hair-transplant') ?>">Hair Transplant</a>
      <span class="sep">›</span>
      <span aria-current="page">Hair Transplant Repair: Correcting a Previous Transplant</span>
    </nav>

    <h1 class="page-title">Hair Transplant Repair: Correcting a Previous Transplant</h1>
    <p class="page-sub">An honest assessment first, then a plan built around the donor hair you have left.</p>
    <?= $this->include('partials/hero-consult-cta') ?>
  </div>
</section>

<section class="internal-grey iht-intro">
  <div class="container">
    <div class="cs-wrap">
      <div class="cs-content">
        <div class="iht-quick"><span class="iht-quick-label">Quick answer</span><p>Hair transplant repair corrects the result of an earlier transplant, such as an unnatural or too-low hairline, visible clumps of grafts, low density or a thinned donor area. Repair is planned case by case after a detailed examination, because the options depend on how much donor hair is left and what went wrong the first time.</p></div>
        <p class="cs-text">
          Hair transplant repair, also called a corrective or revision hair transplant, is for patients whose earlier transplant did not turn out as they hoped, from correcting a bad hairline to repairing a failed transplant with poor growth. It can be upsetting to have paid for a procedure and still feel self-conscious. Repair work is usually more complex than a first transplant, because the donor area may already be depleted and the scalp has scar tissue. That is why every repair case starts with an honest assessment of what can and cannot be improved.
        </p>
      </div>
    </div>
  </div>
</section>

<section class="celeb-story-white">
  <div class="container">

    <h2 class="results-title">What problems can repair address?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-img">
        <img loading="lazy" src="<?= base_url('assets/images/hair-transplant-repair-problems.webp') ?>" alt="Common problems: pluggy hairline, wrong angle, over-harvested donor area">
      </div>
      <div class="cs-content">

        <p class="cs-text">
          Most repair cases fall into one or more of these groups:
        </p>
        <ul class="feature-list">
          <li><strong>Unnatural hairline:</strong> too low, too straight, too sharp or the wrong shape for the face.</li>
          <li><strong>Clumped or pluggy grafts:</strong> visible tufts, especially at the front edge.</li>
          <li><strong>Wrong angle or direction:</strong> hair that sticks out or grows against the natural pattern.</li>
          <li><strong>Low density:</strong> thin coverage where more grafts were expected, or poor graft growth.</li>
          <li><strong>Over-harvested donor area:</strong> thinning or patchy hair at the back of the head after excessive extraction.</li>
          <li><strong>Visible scarring:</strong> a wide strip scar or noticeable extraction marks.</li>
        </ul>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">How is a repair case assessed?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <ol class="iht-steps">
          <li><h3>Your history</h3><p>Bring any records from your earlier procedure, such as the graft count, technique and date. If you do not have them, the surgeon can still assess the scalp directly.</p></li>
          <li><h3>Transplanted area</h3><p>The surgeon examines the angle, direction, spacing and growth of the transplanted hair.</p></li>
          <li><h3>Donor area</h3><p>The remaining donor density is measured, because it decides how much can be done now and in future.</p></li>
          <li><h3>A realistic plan</h3><p>You hear what can be improved, what cannot, and whether one session or more will be needed.</p></li>
        </ol>

      </div>
    </div>

  </div>
</section>

<section class="celeb-story-white">
  <div class="container">

    <h2 class="results-title">Hair transplant repair options</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-img">
        <img loading="lazy" src="<?= base_url('assets/images/hair-transplant-repair-options.webp') ?>" alt="Repair options: adding grafts, removing or relocating grafts, grafting into a scar">
      </div>
      <div class="cs-content">

        <p class="cs-text">
          The plan depends on your case and often combines more than one approach:
        </p>
        <ul class="feature-list">
          <li><strong>Adding grafts:</strong> fine single-hair grafts in front of or between existing ones soften a harsh hairline or improve low density.</li>
          <li><strong>Removing or relocating grafts:</strong> badly placed grafts can be extracted and, where suitable, reused in a better position.</li>
          <li><strong>Scar treatment:</strong> grafts can be placed into a strip scar to make it less visible.</li>
          <li><strong>Other donor sources:</strong> where scalp donor hair is limited, <a href="<?= base_url('body-hair-transplant') ?>">body hair transplant</a> may be considered.</li>
          <li><strong>Medical support:</strong> medicines or PRP may be advised to protect native hair and support growth.</li>
        </ul>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Choosing a surgeon for repair work</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Repair needs more planning than a first transplant, so it is worth asking the same questions you would ask any surgeon, and a few more:
        </p>
        <ul class="feature-list">
          <li>Who will assess my case, and who will perform the extraction and implantation?</li>
          <li>How many grafts can my donor area still provide, now and in future?</li>
          <li>Will badly placed grafts be removed, added to, or both?</li>
          <li>How many sessions are likely, and how long between them?</li>
        </ul>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Recovery after repair</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Recovery follows the same pattern as a first transplant. Most people feel mild soreness for a few days, and many with office jobs return within about one to two weeks.
        </p>
        <div class="iht-table-wrap" role="region" aria-label="Time after surgery, What usually happens" tabindex="0">
          <table class="iht-cost-table">
            <thead><tr><th>Time after surgery</th><th>What usually happens</th></tr></thead>
            <tbody>
                <tr><td>First 7 to 10 days</td><td>Mild redness and small crusts that settle; first wash at the clinic around day 7</td></tr>
                <tr><td>Weeks 2 to 6</td><td>Transplanted hairs commonly shed; the follicles remain in place</td></tr>
                <tr><td>Months 3 to 4</td><td>New growth begins, often fine and uneven at first</td></tr>
                <tr><td>Months 6 to 9</td><td>Visible improvement in density and texture</td></tr>
                <tr><td>Months 9 to 12</td><td>Final result for the hairline and mid-scalp; the crown can take up to 12 months</td></tr>
            </tbody>
          </table>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">What are the limits of repair?</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <div class="iht-callout">Repair cannot always achieve the result a first transplant should have. If the donor area has been heavily over-harvested, few grafts may be left, and more than one session may be needed with time to heal in between. The surgeon will tell you plainly what is achievable before you decide.</div>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Signs your hair transplant may need repair</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <ul class="feature-list">
          <li>You can see individual tufts or a sharp line at the front of your hairline</li>
          <li>Transplanted hair grows in a different direction from your natural hair</li>
          <li>Density is much lower than you were told to expect, a full year after surgery</li>
          <li>The back of your head looks thin or patchy where grafts were taken</li>
          <li>A strip scar is visible when you wear your hair short</li>
        </ul>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Risks and side effects of repair surgery</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Like any surgical procedure, repair surgery comes with expected healing responses and a small number of uncommon complications. Most side effects are mild, temporary and settle on their own within the first few weeks. Knowing what is normal in advance makes recovery far less worrying.
        </p>
        <div class="iht-cards iht-cards--3">
          <div class="iht-card"><h3>Swelling</h3><p>Caused by the anaesthetic fluid. It usually builds over the first two days, can move down to the forehead, and clears within seven to ten days.</p></div>
          <div class="iht-card"><h3>Redness and tenderness</h3><p>The donor and recipient areas look red and feel tender at first. Redness in the recipient area usually fades within two to four weeks.</p></div>
          <div class="iht-card"><h3>Itching and scabs</h3><p>Itching is common in the first week as tiny wounds close. Do not scratch; the prescribed saline spray helps. Small scabs usually shed within ten to fourteen days.</p></div>
          <div class="iht-card"><h3>Temporary numbness</h3><p>Reduced sensation at the donor or recipient area usually returns within a few weeks to three months as small nerves recover.</p></div>
          <div class="iht-card"><h3>Shock loss</h3><p>Temporary shedding of transplanted or nearby hair two to six weeks after surgery. The follicles stay in place, and new hair grows back over the following months.</p></div>
          <div class="iht-card"><h3>Folliculitis</h3><p>Small pimple-like bumps can appear as new hairs push through, usually four to eight weeks after surgery. Most settle on their own; persistent cases are treated by the doctor.</p></div>
        </div>
        <div class="iht-callout">Infection, visible donor scarring and poor graft growth are uncommon when a transplant is properly planned, done in a sterile setting and led by a qualified surgeon. Visible donor thinning is usually the result of over-harvesting, which is why IHT plans grafts over your lifetime rather than one session.</div>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Aftercare after hair transplant repair: what to do and avoid</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          The first week after surgery is the most important for graft stability. You will receive written instructions before you leave, and the team is available for questions during recovery.
        </p>
        <div class="iht-cards">
          <div class="iht-card"><h3>Do</h3><p>Follow the prescribed wash routine and saline spray; sleep with your head slightly elevated for the first nights; take medicines as prescribed; eat a balanced diet rich in protein, fruit and vegetables, and drink plenty of water.</p></div>
          <div class="iht-card"><h3>Avoid</h3><p>Touching, scratching or rubbing the grafts; exercise, heavy sweating, smoking and alcohol in the first week; tight caps; direct sun on the scalp; and gym or swimming for about three weeks, as advised.</p></div>
        </div>
        <p class="cs-text">
          After the first month, most surface healing is complete. Light activity can usually resume, but avoid aggressive styling, chemical treatments and heat on the scalp until your doctor advises otherwise.
        </p>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Treatments that support hair transplant repair</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          A transplant restores hair where it has been lost, but pattern hair loss can continue in the native hair around it. Medical treatment helps protect that hair, so the result stays natural as you age. Your doctor may recommend:
        </p>
        <div class="iht-cards">
          <div class="iht-card"><h3><a href="<?= base_url('minoxidil-for-hair-loss') ?>">Minoxidil</a></h3><p>Helps prolong the growth phase of hair and is used by men and women.</p></div>
          <div class="iht-card"><h3><a href="<?= base_url('finasteride-for-hair-loss') ?>">Finasteride</a></h3><p>A prescription tablet for men that lowers DHT and slows pattern hair loss.</p></div>
          <div class="iht-card"><h3><a href="<?= base_url('prp-hair-treatment') ?>">PRP hair treatment</a></h3><p>Platelet-rich plasma from your own blood, given in sessions to support weak follicles.</p></div>
          <div class="iht-card"><h3><a href="<?= base_url('gfc-hair-treatment') ?>">GFC hair treatment</a></h3><p>A growth factor concentrate from your blood, used alone or alongside a transplant.</p></div>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="internal-white">
  <div class="container">

    <h2 class="results-title">Your surgical team</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          Every IHT plan is made and led by experienced hair transplant surgeons, under the clinical leadership of Dr Kapil Dua and Dr Aman Dua, who have each served as president of leading hair restoration bodies and together developed IHT's trademarked Bio-FUE™ technique.
        </p>
        <div class="iht-docs">
          <article class="iht-doc">
            <div class="iht-doc-img"><img loading="lazy" src="<?= base_url('assets/images/dr-kapil-dua.webp') ?>" alt="Dr Kapil Dua, Chairman and Chief Hair Transplant Surgeon, IHT"></div>
            <div class="iht-doc-body">
              <h3>Dr Kapil Dua</h3>
              <p class="iht-doc-role">Chairman and Chief Hair Transplant Surgeon</p>
              <ul><li>MBBS, MS; ABHRS Diplomate</li><li>Past President, ISHRS (2022 to 2023)</li><li>Past President, AAHRS and AHRS India</li><li>Fellow of ISHRS (FISHRS)</li></ul>
              <a class="iht-doc-link" href="<?= base_url('dr-kapil-dua') ?>">View full profile</a>
            </div>
          </article>
          <article class="iht-doc">
            <div class="iht-doc-img"><img loading="lazy" src="<?= base_url('assets/images/dr-aman-dua.webp') ?>" alt="Dr Aman Dua, Chief Dermatologist and Hair Transplant Surgeon, IHT"></div>
            <div class="iht-doc-body">
              <h3>Dr Aman Dua</h3>
              <p class="iht-doc-role">Chief Dermatologist and Hair Transplant Surgeon</p>
              <ul><li>MBBS, MD Dermatology</li><li>Fellow of ISHRS (FISHRS)</li><li>Past President, AHRS India (2023 to 2025)</li><li>Leads hair loss diagnosis, including female hair loss</li></ul>
              <a class="iht-doc-link" href="<?= base_url('dr-aman-dua') ?>">View full profile</a>
            </div>
          </article>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="internal-grey">
  <div class="container">

    <h2 class="results-title">Where you can have hair transplant repair</h2>

    <div class="results-divider" aria-hidden="true">
      <span class="line"></span>
      <span class="cross">✚</span>
      <span class="line"></span>
    </div>

    <div class="cs-wrap">
      <div class="cs-content">

        <p class="cs-text">
          IHT treats patients from its clinics in Delhi, Ludhiana and Bangalore, all open Monday to Sunday, 10:30 am to 6:30 pm. You can start with a video consultation and visit the clinic that suits you for the procedure.
        </p>
        <div class="iht-clinics-row">
          <article class="iht-clinic-mini">
            <h3>Delhi <span>Greater Kailash-I</span></h3>
            <p>M-20, Greater Kailash-I, near M Block Market, New Delhi 110048</p>
            <a class="iht-clinic-btn" href="https://www.google.com/maps/dir//AK+Clinics+-+Hair+Transplant+Delhi+-+Best+Hair+Transplant+Clinic+In+Delhi+NCR+M+20,+Hansraj+Gupta+Rd,+near+M+Block+Market,+Greater+Kailash-1,+M+Block,+Greater+Kailash+I,+Greater+Kailash+New+Delhi,+Delhi+110048/@28.5493619,77.2347296,14z/data=!4m5!4m4!1m0!1m2!1m1!1s0x391a83c5cd3f06e9:0x86a558e406078cfd" target="_blank" rel="noopener">Get directions</a>
          </article>
          <article class="iht-clinic-mini">
            <h3>Ludhiana <span>Sarabha Nagar</span></h3>
            <p>51-E, Sarabha Nagar, opposite Kipps Market, Ludhiana 141001</p>
            <a class="iht-clinic-btn" href="https://maps.app.goo.gl/YVDA7hQoYqQEeLEt7" target="_blank" rel="noopener">Get directions</a>
          </article>
          <article class="iht-clinic-mini">
            <h3>Ludhiana <span>South City</span></h3>
            <p>60, Canal Road, South End, Aggar Nagar, Ludhiana</p>
            <a class="iht-clinic-btn" href="https://maps.app.goo.gl/dm1sDLoYsLvfBfKB8" target="_blank" rel="noopener">Get directions</a>
          </article>
          <article class="iht-clinic-mini">
            <h3>Bangalore <span>Indiranagar</span></h3>
            <p>149, 10th Cross Road, Indiranagar, Bangalore</p>
            <a class="iht-clinic-btn" href="https://maps.app.goo.gl/qgX83P9UfZ3YUXfo9" target="_blank" rel="noopener">Get directions</a>
          </article>
        </div>

      </div>
    </div>

  </div>
</section>

<section class="iht-cta-strip">
  <div class="container iht-cta-wrap">
    <p class="iht-cta-text">To have a previous transplant assessed, <a href="<?= base_url('contact-us') ?>">book a consultation</a> with IHT Clinic®.</p>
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
          <span>How soon after a bad transplant can I have repair?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          The surgeon usually advises waiting until the earlier transplant has fully grown, typically around 12 months, so the final result can be judged properly.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Can a too-low hairline be raised?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Grafts at the front can sometimes be removed, but this needs careful assessment. Ask the surgeon whether it is possible in your case.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Is repair more expensive than a first transplant?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Repair is priced after assessment, because the work varies so much between cases. Hair transplant at IHT starts from ₹50,000. See <a href="<?= base_url('hair-transplant-cost') ?>">hair transplant cost in India</a>.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Do I need records from my first transplant?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          They help, but they are not essential. The surgeon can assess the scalp directly.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Will repair leave more scarring?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          FUE leaves tiny dot-like marks that are usually hard to see once hair grows. The surgeon plans extraction carefully in a donor area that has already been used.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Is a hair transplant painful?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          The part most people feel is the first few minutes of local anaesthetic injections, which sting briefly. Once the scalp is numb, you feel pressure and movement rather than pain. Afterwards, most people have mild soreness for a few days, managed with the painkillers the clinic prescribes.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Can every earlier transplant be repaired?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Not always fully. What can be achieved depends on how much donor hair is left and what was done before. The surgeon explains realistic options after examining your scalp.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Can beard or body hair be used if my donor area is thin?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Sometimes. Where scalp donor hair is limited, beard or body hair can be considered as part of a repair plan.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Who will perform my procedure?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Your procedure is planned and performed by IHT's experienced hair transplant surgeons, under the clinical leadership of Dr Kapil Dua and Dr Aman Dua. The ISHRS states that diagnosis, surgical planning, donor harvesting and recipient incisions should be performed by a licensed physician, so it is worth asking any clinic who performs each step.
        </div>
      </article>

      <article class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span>Can I start with a video consultation?</span>
          <i class="faq-ico" aria-hidden="true"></i>
        </button>
        <div class="faq-a" hidden="">
          Yes. You can begin with a video consultation, share scalp photographs and receive an initial graft estimate before visiting.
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
      "@id": "https://indiahairtransplant.com/hair-transplant-repair#webpage",
      "url": "https://indiahairtransplant.com/hair-transplant-repair",
      "name": "Hair Transplant Repair and Correction | IHT",
      "description": "Unhappy with a previous hair transplant? See how IHT assesses repair cases, from unnatural hairlines and low density to an over-harvested donor area.",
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
          "name": "Hair Transplant Repair: Correcting a Previous Transplant",
          "item": "https://indiahairtransplant.com/hair-transplant-repair"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "How soon after a bad transplant can I have repair?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "The surgeon usually advises waiting until the earlier transplant has fully grown, typically around 12 months, so the final result can be judged properly."
          }
        },
        {
          "@type": "Question",
          "name": "Can a too-low hairline be raised?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Grafts at the front can sometimes be removed, but this needs careful assessment. Ask the surgeon whether it is possible in your case."
          }
        },
        {
          "@type": "Question",
          "name": "Is repair more expensive than a first transplant?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Repair is priced after assessment, because the work varies so much between cases. Hair transplant at IHT starts from ₹50,000. See hair transplant cost in India."
          }
        },
        {
          "@type": "Question",
          "name": "Do I need records from my first transplant?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "They help, but they are not essential. The surgeon can assess the scalp directly."
          }
        },
        {
          "@type": "Question",
          "name": "Will repair leave more scarring?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "FUE leaves tiny dot-like marks that are usually hard to see once hair grows. The surgeon plans extraction carefully in a donor area that has already been used."
          }
        },
        {
          "@type": "Question",
          "name": "Is a hair transplant painful?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "The part most people feel is the first few minutes of local anaesthetic injections, which sting briefly. Once the scalp is numb, you feel pressure and movement rather than pain. Afterwards, most people have mild soreness for a few days, managed with the painkillers the clinic prescribes."
          }
        },
        {
          "@type": "Question",
          "name": "Can every earlier transplant be repaired?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Not always fully. What can be achieved depends on how much donor hair is left and what was done before. The surgeon explains realistic options after examining your scalp."
          }
        },
        {
          "@type": "Question",
          "name": "Can beard or body hair be used if my donor area is thin?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Sometimes. Where scalp donor hair is limited, beard or body hair can be considered as part of a repair plan."
          }
        },
        {
          "@type": "Question",
          "name": "Who will perform my procedure?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Your procedure is planned and performed by IHT's experienced hair transplant surgeons, under the clinical leadership of Dr Kapil Dua and Dr Aman Dua. The ISHRS states that diagnosis, surgical planning, donor harvesting and recipient incisions should be performed by a licensed physician, so it is worth asking any clinic who performs each step."
          }
        },
        {
          "@type": "Question",
          "name": "Can I start with a video consultation?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. You can begin with a video consultation, share scalp photographs and receive an initial graft estimate before visiting."
          }
        }
      ]
    }
  ]
}
</script>

<?= $this->endSection() ?>
