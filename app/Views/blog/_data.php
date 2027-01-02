<?php

helper('url');
/**
 * ================================================================
 *  BLOG DATA — blogs-data.php
 *  Location: /blog/blogs-data.php
 * ================================================================
 *
 *  THIS IS THE ONLY FILE YOU NEED TO EDIT to manage blog posts.
 *
 *  Included by:
 *    - /blog/index.php          (main blog listing)
 *    - /blog/blog-category.php  (all 10 category pages)
 *
 *  HOW TO ADD A NEW POST:
 *  1. Copy any existing post array below
 *  2. Fill in: slug, category_slug, title, desc, img, alt, tag, date, read_time
 *  3. Save the file — post appears instantly on index + category page
 *
 *  HOW TO EDIT A POST:
 *  Just find it below and update any field. Done.
 *
 *  HOW TO MOVE A POST TO A DIFFERENT CATEGORY:
 *  Change its category_slug value to another valid slug.
 *
 * ================================================================
 *
 *  VALID CATEGORY SLUGS:
 *    hair-loss
 *    hair-transplant
 *    hair-transplant-cost
 *    transplant-techniques
 *    recovery-aftercare
 *    non-surgical-treatments
 *    hair-loss-medications
 *    scalp-conditions
 *    womens-hair-loss
 *    results-recovery
 *
 * ================================================================
 */

/* ============================================================
   CATEGORIES — defines slugs, labels, meta, page descriptions
   ============================================================ */
$iht_categories = [

  'hair-loss' => [
    'label'      => 'Hair Loss',
    'title'      => 'Hair Loss Types, Causes &amp; Diagnosis | IHT Blog',
    'desc'       => 'Expert articles on all types of hair loss — androgenetic alopecia, telogen effluvium, alopecia areata, traction alopecia — causes, patterns, and diagnosis explained.',
    'canonical'  => 'https://indiahairtransplant.com/blog/hair-loss/',
    'heading'    => 'Hair Loss',
    'subheading' => 'Understanding your type of hair loss is the first step to the right treatment. Browse expert articles on causes, patterns, and how different types are diagnosed in India.',
  ],

  'hair-transplant' => [
    'label'      => 'Hair Transplant',
    'title'      => 'Hair Transplant Guides &amp; Articles | IHT Blog',
    'desc'       => 'In-depth articles on hair transplant procedures — candidacy, planning, slit making, graft handling, hairline design, and what to expect before and after surgery.',
    'canonical'  => 'https://indiahairtransplant.com/blog/hair-transplant/',
    'heading'    => 'Hair Transplant',
    'subheading' => 'Everything you need to know about hair transplant procedures — from planning and candidacy to surgical steps, graft handling, and what makes results look natural.',
  ],

  'hair-transplant-cost' => [
    'label'      => 'Hair Transplant Cost',
    'title'      => 'Hair Transplant Cost in India | IHT Blog',
    'desc'       => 'Clear, honest articles on hair transplant cost in India — how graft pricing works, what is included, why prices vary across clinics, and how to avoid unsafe cheap packages.',
    'canonical'  => 'https://indiahairtransplant.com/blog/hair-transplant-cost/',
    'heading'    => 'Hair Transplant Cost',
    'subheading' => 'Transparent, no-jargon articles on how hair transplant pricing actually works in India — graft-wise cost, what is included, and why the cheapest option is rarely the safest.',
  ],

  'transplant-techniques' => [
    'label'      => 'Transplant &amp; Techniques',
    'title'      => 'Hair Transplant Techniques: FUE, DHI, Bio-FUE | IHT Blog',
    'desc'       => 'Detailed guides on FUE, Bio-FUE, DHI, FUT, and unshaven hair transplant techniques — how each works, who it suits, and differences in cost and outcomes.',
    'canonical'  => 'https://indiahairtransplant.com/blog/transplant-techniques/',
    'heading'    => 'Transplant &amp; Techniques',
    'subheading' => 'Not all hair transplant techniques are the same. These articles break down FUE, Bio-FUE, DHI, FUT and unshaven methods — how each works and which suits different hair loss cases.',
  ],

  'recovery-and-aftercare' => [
    'label'      => 'Recovery &amp; Aftercare',
    'title'      => 'Hair Transplant Recovery &amp; Aftercare | IHT Blog',
    'desc'       => 'Week-by-week recovery guides, post-op dos and don\'ts, shock loss, washing instructions, and realistic growth timelines after a hair transplant in India.',
    'canonical'  => 'https://indiahairtransplant.com/blog/recovery-and-aftercare/',
    'heading'    => 'Recovery &amp; Aftercare',
    'subheading' => 'What happens after the procedure matters as much as the surgery itself. Walk through recovery day by day — shedding, growth, and what is normal vs what needs attention.',
  ],

  'non-surgical-treatments' => [
    'label'      => 'Non-Surgical Treatments',
    'title'      => 'PRP, GFC &amp; Non-Surgical Hair Loss Treatments | IHT Blog',
    'desc'       => 'Articles on PRP therapy, GFC treatment, LLLT, minoxidil, and other non-surgical hair loss options — who benefits, how many sessions, and realistic outcomes.',
    'canonical'  => 'https://indiahairtransplant.com/blog/non-surgical-treatments/',
    'heading'    => 'Non-Surgical Treatments',
    'subheading' => 'Surgery is not always the first answer. These articles explain non-surgical hair loss treatments — PRP, GFC, LLLT, minoxidil — who they help and what realistic outcomes look like.',
  ],

  'hair-loss-medications' => [
    'label'      => 'Hair Loss Medications',
    'title'      => 'Hair Loss Medications &amp; Prescription Treatments | IHT Blog',
    'desc'       => 'Evidence-based articles on finasteride, minoxidil, dutasteride, and other hair loss medications — how they work, who they suit, side effects, and when to consult a doctor.',
    'canonical'  => 'https://indiahairtransplant.com/blog/hair-loss-medications/',
    'heading'    => 'Hair Loss Medications',
    'subheading' => 'Prescription and OTC hair loss medications explained honestly — what the clinical evidence says, who they are suitable for, and why self-medicating carries real risks.',
  ],

  'scalp-conditions' => [
    'label'      => 'Scalp Conditions',
    'title'      => 'Scalp Conditions &amp; Scalp Health | IHT Blog',
    'desc'       => 'Articles on dandruff, seborrheic dermatitis, scalp psoriasis, scalp folliculitis, alopecia areata, and other scalp conditions that affect hair health in India.',
    'canonical'  => 'https://indiahairtransplant.com/blog/scalp-conditions/',
    'heading'    => 'Scalp Conditions',
    'subheading' => 'A healthy scalp is the foundation of healthy hair. These articles cover common scalp conditions — what causes them, how they are diagnosed, and what treatment options are available.',
  ],

  'womens-hair-loss' => [
    'label'      => 'Women\'s Hair Loss',
    'title'      => 'Women\'s Hair Loss &amp; Female Hair Transplant | IHT Blog',
    'desc'       => 'Articles on female pattern hair loss, postpartum shedding, PCOS-related hair loss, hormonal causes, PRP for women, and female hair transplant options in India.',
    'canonical'  => 'https://indiahairtransplant.com/blog/womens-hair-loss/',
    'heading'    => 'Women\'s Hair Loss',
    'subheading' => 'Hair loss in women is often different from men — causes, patterns, and treatment options vary. These articles cover hormonal triggers through to female hair transplant suitability.',
  ],

  'results-and-case-studies' => [
    'label'      => 'Results &amp; Recovery',
    'title'      => 'Hair Transplant Results &amp; Before After | IHT Blog',
    'desc'       => 'Honest articles on hair transplant results — what to expect at 3, 6, and 12 months, graft survival rates, success factors, and how to evaluate clinic outcomes.',
    'canonical'  => 'https://indiahairtransplant.com/blog/results-and-case-studies/',
    'heading'    => 'Results &amp; Recovery',
    'subheading' => 'Setting realistic expectations is part of a successful hair transplant. These articles explain what results look like over time and what factors most influence the final outcome.',
  ],

]; // end $iht_categories


/* ============================================================
   BLOG POSTS
   ============================================================
   Each post has:
     slug           — URL of the article (e.g. /hair-transplant-recovery-timeline)
     category_slug  — must match a key in $iht_categories above
     title          — article heading shown on cards
     desc           — short description shown on cards
     img            — thumbnail image URL
     alt            — image alt text (describe the image, not the article)
     tag            — small badge shown on the image (short label)
     date           — display date (e.g. Dec 11, 2025)
     read_time      — e.g. 8 min read
   ============================================================ */



$iht_posts = [

  [
    'slug'          => '/blog/why-crown-hair-transplant-is-harder',
    'meta_title'    => 'Crown Hair Transplant: Why the Crown Is Harder to Restore',
    'category_slug' => 'hair-transplant',
    'title'         => 'Crown Hair Transplant: Why the Crown Is Harder to Restore',
    'desc'          => 'Thinking of a crown hair transplant? Learn why the crown is harder to restore than the hairline, how many grafts it needs and when results show.',
    'img'           => '/assets/images/blog/why-crown-hair-transplant-is-harder.webp',
    'alt'           => "Back of a man's head with the crown swirl marked, showing why the crown is harder to restore",
    'tag'           => 'Hair Transplant',
    'date'          => 'Jan 2, 2027',
    'read_time'     => '8 min read',
  ],

  [
    'slug'          => '/blog/is-hair-transplant-painful',
    'meta_title'    => 'Is a Hair Transplant Painful? During and After Surgery',
    'category_slug' => 'hair-transplant',
    'title'         => 'Is a Hair Transplant Painful? What You Feel During and After Surgery',
    'desc'          => 'Worried a hair transplant will hurt? See how local anaesthesia works, what you feel during surgery and how much discomfort to expect afterwards.',
    'img'           => '/assets/images/blog/is-hair-transplant-painful.webp',
    'alt'           => 'Surgeon marking the hairline before a hair transplant under local anaesthesia',
    'tag'           => 'Hair Transplant',
    'date'          => 'Dec 29, 2026',
    'read_time'     => '7 min read',
  ],

  [
    'slug'          => '/blog/medicines-prp-or-hair-transplant',
    'meta_title'    => 'Medicines, PRP or Hair Transplant: What Comes First? | IHT',
    'category_slug' => 'hair-transplant',
    'title'         => 'Medicines, PRP or Hair Transplant: Which Should Come First?',
    'desc'          => 'Not sure whether to start with medicines, PRP or a hair transplant? See what each one does, who it suits and how they work best together.',
    'img'           => '/assets/images/blog/medicines-prp-or-hair-transplant.webp',
    'alt'           => 'Medicines, PRP and hair transplant compared as hair loss treatment options',
    'tag'           => 'Hair Transplant',
    'date'          => 'Dec 29, 2026',
    'read_time'     => '7 min read',
  ],

  [
    'slug'          => '/blog/hair-transplant-for-advanced-baldness',
    'meta_title'    => 'Hair Transplant for Norwood 6 and 7 Baldness | IHT',
    'category_slug' => 'hair-transplant',
    'title'         => 'Hair Transplant for Advanced Baldness (Norwood 6 and 7)',
    'desc'          => 'Yes, a hair transplant is often possible at Norwood 6 or 7. See how surgeons plan limited donor hair, how many sessions it takes and what to expect.',
    'img'           => '/assets/images/blog/hair-transplant-for-advanced-baldness.webp',
    'alt'           => 'Top view of a man with Norwood 6 to 7 advanced baldness',
    'tag'           => 'Hair Transplant',
    'date'          => 'Dec 29, 2026',
    'read_time'     => '8 min read',
  ],

  [
    'slug'          => '/blog/hair-transplant-while-still-losing-hair',
    'meta_title'    => 'Can You Get a Hair Transplant While Losing Hair? | IHT',
    'category_slug' => 'hair-transplant',
    'title'         => 'Can You Get a Hair Transplant While Still Losing Hair?',
    'desc'          => 'Yes, most people are still losing some hair when they have a transplant. Learn when it is safe, how native hair is protected and when to wait.',
    'img'           => '/assets/images/blog/hair-transplant-while-still-losing-hair.webp',
    'alt'           => 'Man checking his thinning hair in a mirror while planning a hair transplant',
    'tag'           => 'Hair Transplant',
    'date'          => 'Dec 29, 2026',
    'read_time'     => '7 min read',
  ],

  [
    'slug'          => '/blog/right-age-for-hair-transplant',
    'category_slug' => 'hair-transplant',
    'title'         => 'What Is the Right Age for a Hair Transplant?',
    'desc'          => 'There is no single right age. See how age changes hair transplant planning, from your early 20s to your 60s, and why young men are asked to wait.',
    'img'           => '/assets/images/blog/right-age-for-hair-transplant.webp',
    'alt'           => 'Young man thinking about the right age for a hair transplant',
    'tag'           => 'Hair Transplant',
    'date'          => 'Dec 29, 2026',
    'read_time'     => '8 min read',
  ],

  [
    'slug'          => '/blog/am-i-a-good-candidate-for-a-hair-transplant',
    'category_slug' => 'hair-transplant',
    'title'         => 'Am I a Good Candidate for a Hair Transplant?',
    'desc'          => 'Your donor hair, the cause and stability of your hair loss, your health and your expectations decide suitability. Here is what surgeons check.',
    'img'           => '/assets/images/blog/am-i-a-good-candidate-for-a-hair-transplant.webp',
    'alt'           => 'Man reading a leaflet about hair transplant suitability',
    'tag'           => 'Hair Transplant',
    'date'          => 'Dec 29, 2026',
    'read_time'     => '8 min read',
  ],

    [
    'slug'          => '/blog/kapil-sharma-hair-transplant',
    'category_slug' => 'results-and-case-studies',
    'title'         => 'Kapil Sharma Hair Transplant: His Hairline Journey and What It Tells Us',
    'desc'          => 'From a thinning frontal hairline to noticeably fuller hair: what Kapil Sharma\'s visible transformation suggests about hair restoration options in India.',
    'img'           => '/assets/images/blog/kapil-sharma-hair-transplant.webp',
    'alt'           => 'Kapil Sharma hair transplant hairline journey',
    'tag'           => 'Celebrity',
    'date'          => 'Jul 10, 2026',
    'modified'      => 'Dec 29, 2026',
    'read_time'     => '8 min read',
  ],

    [
    'slug'          => '/blog/hair-transplant-clinic-in-delhi',
    'category_slug' => 'hair-transplant',
    'title'         => 'Hair Transplant in Delhi: What to Know Before You Choose a Clinic',
    'desc'          => 'Techniques, cost, surgeon credentials to verify, and Delhi-specific aftercare considerations &mdash; everything to evaluate before booking your procedure.',
    'img'           => '/assets/images/blog/hair-transplant-in-delhi.webp',
    'alt'           => 'Hair transplant clinic consultation in Delhi at IHT India',
    'tag'           => 'City Guide',
    'date'          => 'Jul 09, 2026',
    'read_time'     => '12 min read',
  ],

  [
    'slug'          => '/blog/gym-after-hair-transplant',
    'category_slug' => 'recovery-and-aftercare',
    'title'         => 'Gym After Hair Transplant: When Can You Exercise and What to Avoid',
    'desc'          => 'Week-by-week exercise timeline after a hair transplant &mdash; from day 4 walking to full gym clearance. Includes specific guidance for yoga, cricket, heavy lifting and Indian summer heat.',
    'img'           => '/assets/images/blog/gym-after-hair-transplant.webp',
    'alt'           => 'Man at gym touching scalp after hair transplant recovery',
    'tag'           => 'Recovery &amp; Aftercare',
    'date'          => 'Jun 20, 2026',
    'read_time'     => '14 min read',
  ],
  
    [
    'slug'          => '/blog/shock-loss-after-hair-transplant',
    'category_slug' => 'recovery-and-aftercare',
    'title'         => 'Why Your Hair Falls Out After a Transplant: The Shock Loss Phase Explained',
    'desc'          => 'Post-transplant shedding is normal. Understand why shock loss happens, what the month-by-month timeline looks like, and how aftercare reduces it.',
    'img'           => '/assets/images/blog/shock-loss-hair-transplant.png',
    'alt'           => 'Scalp showing temporary hair shedding after hair transplant surgery',
    'tag'           => 'Recovery &amp; Aftercare',
    'date'          => 'Jun 17, 2026',
    'read_time'     => '13 min read',
  ],

]; // end $iht_posts
/* ============================================================
   HELPER FUNCTIONS — used by index.php and blog-category.php
   ============================================================ */

/**
 * Get posts for a specific category
 */
if (! function_exists('iht_posts_by_category')) {
function iht_posts_by_category(string $cat_slug, array $posts): array {
  return array_values(array_filter($posts, fn($p) => $p['category_slug'] === $cat_slug));
}
}

/**
 * Get the N most recent posts across all categories
 */
if (! function_exists('iht_latest_posts')) {
function iht_latest_posts(array $posts, int $limit = 8): array {
  $sorted = $posts;
  usort($sorted, fn($a, $b) => strtotime($b['date']) - strtotime($a['date']));
  return array_slice($sorted, 0, $limit);
}
}

/**
 * Render a blog card HTML string
 */
if (! function_exists('iht_render_card')) {
function iht_render_card(array $p, string $extra_class = '', string $cat_label = ''): string {
  $dt = htmlspecialchars(
    strtolower(html_entity_decode(strip_tags($p['title'] . ' ' . $p['desc'] . ' ' . $p['tag']), ENT_QUOTES) . ' ' . $p['category_slug']),
    ENT_QUOTES
  );
  $href   = htmlspecialchars(base_url(ltrim($p['slug'], '/')), ENT_QUOTES);
  $img    = htmlspecialchars(base_url(ltrim($p['img'], '/')), ENT_QUOTES);
  $alt    = htmlspecialchars($p['alt'], ENT_QUOTES);
  $class  = $extra_class ? ' ' . $extra_class : '';
  $badge  = $cat_label !== '' ? $cat_label : $p['tag'];
  $author = $p['author'] ?? 'IHT Medical Team';
  $ts     = strtotime(str_replace(',', '', $p['date']));
  $iso    = $ts ? date('Y-m-d', $ts) : '';
  return '
      <article class="jr-card' . $class . '" data-title="' . $dt . '">
        <a class="jr-thumb" href="' . $href . '" tabindex="-1" aria-hidden="true">
          <img loading="lazy" width="640" height="360" src="' . $img . '" alt="' . $alt . '">
        </a>
        <div class="jr-body">
          <p class="jr-meta">
            <span class="jr-cat">' . $badge . '</span>
            <span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 2v2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-2V2h-2v2H9V2H7Zm12 8v10H5V10h14Z"/></svg><time datetime="' . $iso . '">' . $p['date'] . '</time></span>
            <span class="jr-dot" aria-hidden="true">&bull;</span>
            <span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm0 18a8 8 0 1 1 0-16 8 8 0 0 1 0 16Zm1-13h-2v6l5 3 1-1.7-4-2.3V7Z"/></svg>' . $p['read_time'] . '</span>
          </p>
          <h2 class="jr-title"><a href="' . $href . '">' . $p['title'] . '</a></h2>
          <p class="jr-desc">' . $p['desc'] . '</p>
          <div class="jr-foot">
            <span class="jr-author">By ' . $author . '</span>
            <a class="jr-read" href="' . $href . '" aria-label="Read: ' . htmlspecialchars(html_entity_decode(strip_tags($p['title']), ENT_QUOTES), ENT_QUOTES) . '">Read article <span aria-hidden="true">&rarr;</span></a>
          </div>
        </div>
      </article>';
}
}
