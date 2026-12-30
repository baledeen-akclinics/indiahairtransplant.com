<?php

$path = service('uri')->getPath();
$url = trim($path, '/');
if ($url === '' || $url === 'index.php') {
    $url = null;
} else {
    $url = preg_replace('/\.[^.\/]+$/', '', $url);
}

$metaHtml = '';

switch ($url) {
    case 'hair-transplant':
        $metaHtml  = '<title>Hair Transplant in India | Cost, Techniques & Planning at IHT</title>';
        $metaHtml .= '<meta name="description" content="Hair transplant in India explained in detail. Learn about cost, techniques, planning, recovery, and who is suitable for a safe, long-term result at IHT.">';
        $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/hair-transplant">';
        break;

    case 'about-us':
        $metaHtml  = '<title>About IHT Clinics | India Hair Transplant (IHT)</title>';
        $metaHtml .= '<meta name="description" content="Discover the team, values, and clinical approach behind India Hair Transplant (IHT) and how we deliver structured, ethical hair restoration.">';
        $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/about-us" />';
        break;

    case 'male-hair-transplant':
        $metaHtml  = '<title>Male Hair Transplant in India | Natural Results by IHT Clinic</title>';
        $metaHtml .= '<meta name="description" content="Male hair transplant at IHT: doctor-led planning, natural hairline design, FUE and Bio-FUE techniques, recovery guidance and realistic long-term results.">';
        $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/male-hair-transplant" />';
        break;

    case 'female-hair-transplant':
        $metaHtml  = '<title>Female Hair Transplant in India: Suitability &amp; Results | IHT</title>';
        $metaHtml .= '<meta name="description" content="Not every woman with thinning hair suits surgery. Learn who can have a female hair transplant, how IHT plans it, recovery and realistic results.">';
        $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/female-hair-transplant" />';
        break;

    case 'hair-transplant-cost':
        $metaHtml  = '<title>Hair Transplant Cost in India: Per-Graft Price Guide | IHT</title>';
        $metaHtml .= '<meta name="description" content="Hair transplant cost in India explained: per-graft pricing, graft count, technique and other factors, and how IHT confirms your cost after a scalp check.">';
        $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/hair-transplant-cost" />';
        break;

    case 'terms-and-conditions':
        $metaHtml  = '<title>Terms & Conditions | India Hair Transplant (IHT)</title>';
        $metaHtml .= '<meta name="description" content="Terms and conditions for using the India Hair Transplant (IHT) website, consultations, appointments, treatments, pricing and cancellations.">';
        $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/terms-and-conditions" />';
        break;

    case 'privacy-policy':
        $metaHtml  = '<title>Privacy Policy | India Hair Transplant (IHT)</title>';
        $metaHtml .= '<meta name="description" content="How India Hair Transplant (IHT) collects, uses and protects the personal information you share through our website, consultations and messages.">';
        $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/privacy-policy" />';
        break;

    case 'prp-hair-treatment':
        $metaHtml  = '<title>PRP Hair Treatment in India | Cost &amp; Benefits | IHT</title>';
        $metaHtml .= '<meta name="description" content="PRP hair treatment in India: cost, procedure, candidacy, and realistic results, explained by IHT\'s dermatologists.">';
        $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/prp-hair-treatment" />';
        break;

    case 'prp-hair-treatment-in-delhi':
        $metaHtml  = '<title>PRP Hair Treatment in Delhi | Cost | IHT</title>';
        $metaHtml .= '<meta name="description" content="PRP hair treatment at IHT\'s Delhi clinic (GK-I): cost, candidacy, and what to expect. Book a consultation.">';
        $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/prp-hair-treatment-in-delhi" />';
        break;

    case 'prp-hair-treatment-in-ludhiana':
        $metaHtml  = '<title>PRP Hair Treatment in Ludhiana | Cost | IHT</title>';
        $metaHtml .= '<meta name="description" content="PRP hair treatment at IHT\'s Ludhiana clinics (Sarabha Nagar &amp; South City): cost, candidacy, and what to expect.">';
        $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/prp-hair-treatment-in-ludhiana" />';
        break;

    case 'prp-hair-treatment-in-bangalore':
        $metaHtml  = '<title>PRP Hair Treatment in Bangalore | Cost | IHT</title>';
        $metaHtml .= '<meta name="description" content="PRP hair treatment at IHT\'s Bangalore clinic (Indiranagar): cost, candidacy, and what to expect. Book a consultation.">';
        $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/prp-hair-treatment-in-bangalore" />';
        break;

    case 'beard-transplant':
        $metaHtml  = '<title>Beard Transplant in India: Procedure, Results &amp; Cost | IHT</title>';
        $metaHtml .= '<meta name="description" content="Beard hair transplant for patchy or absent growth: who is suitable, how grafts are placed, the growth timeline, risks and how IHT works out cost.">';
        $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/beard-transplant" />';
        break;

    case 'faqs':
        $metaHtml  = '<title>FAQs on Hair Transplant</title>';
        $metaHtml .= '<meta name="description" content="Answers to common hair transplant questions: success rate, grafts needed, donor safety, recovery, cost planning, results and aftercare at IHT.">';
        $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/faqs" />';
        break;

    case 'eyebrow-hair-transplant':
        $metaHtml  = '<title>Eyebrow Hair Transplant in India | Permanent, Natural Brow Restoration</title>';
        $metaHtml .= '<meta name="description" content="Permanent eyebrow hair transplant in India for fuller, natural-looking brows. Surgeon-led graft placement at IHT with real, long-term hair growth.">';
        $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/eyebrow-hair-transplant" />';
        break;

    case 'moustache-transplant':
        $metaHtml  = '<title>Moustache Hair Transplant in India | Cost, Grafts & Experienced Surgeons</title>';
        $metaHtml .= '<meta name="description" content="Permanent moustache hair transplant in India for a fuller, natural look. Surgeon-led planning at IHT with precise graft placement and clear costs.">';
        $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/moustache-transplant" />';
        break;

    case 'body-hair-transplant':
        $metaHtml  = '<title>Body Hair Transplant in India | Cost, Techniques & Experienced Surgeons</title>';
        $metaHtml .= '<meta name="description" content="Body hair transplant in India for advanced baldness with limited scalp donor hair. Surgeon-led FUE and Bio-FUE planning at IHT with clear costs.">';
        $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/body-hair-transplant" />';
        break;
     case 'contact-us':
        $metaHtml  = '<title>Contact India Hair Transplant (IHT) | Book Consultation with Hair Experts</title>';
        $metaHtml .= '<meta name="description" content="Contact India Hair Transplant (IHT) to book a consultation, ask a question or speak with our hair transplant team in Delhi, Ludhiana or Bangalore.">';
        $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/contact-us" />';
        break;
            
      case 'fue-hair-transplant':
        $metaHtml  = '<title>FUE Hair Transplant in India | Cost, Procedure & Natural Results at IHT</title>';
        $metaHtml .= '<meta name="description" content="FUE hair transplant in India at IHT: how the procedure works, cost, recovery timeline, risks and who is a good candidate for surgeon-led treatment.">';
        $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/fue-hair-transplant" />';
        break;
        case 'fut-hair-transplant':
        $metaHtml  = '<title>FUT Hair Transplant in India | Cost, Strip Method & Long-Term Results at IHT</title>';
        $metaHtml .= '<meta name="description" content="FUT (strip) hair transplant in India at IHT: how it works, cost, recovery, scarring and who may suit it, with surgeon-led planning and honest outcomes.">';
        $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/fut-hair-transplant" />';
        break;
        case 'hair-transplant-in-bangalore':
            $metaHtml  = '<title>Hair Transplant in Bangalore | IHT Indiranagar</title>';
            $metaHtml .= '<meta name="description" content="Hair transplant in Bangalore at IHT Indiranagar: FUE and Bio-FUE, crown, beard and female treatment, led by Dr Kapil Dua. Open seven days a week.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/hair-transplant-in-bangalore" />';
            break;
        
        case 'hair-transplant-in-delhi':
            $metaHtml  = '<title>Hair Transplant in Delhi | IHT Greater Kailash-I</title>';
            $metaHtml .= '<meta name="description" content="Hair transplant in Delhi at IHT Greater Kailash-I: FUE and Bio-FUE, crown, beard and female treatment, led by Dr Kapil Dua. Open seven days a week.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/hair-transplant-in-delhi" />';
            break;
        
        case 'hair-transplant-in-ludhiana':
            $metaHtml  = '<title>Hair Transplant in Ludhiana | Two IHT Clinics</title>';
            $metaHtml .= '<meta name="description" content="Hair transplant in Ludhiana at IHT\'s two clinics: FUE and Bio-FUE, crown, beard and female treatment, led by Dr Kapil Dua. Open seven days a week.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/hair-transplant-in-ludhiana" />';
            break;
        
        case 'hair-transplant-in-noida':
            $metaHtml  = '<title>Hair Transplant Cost in Noida: Per-Graft Price | IHT</title>';
            $metaHtml .= '<meta name="description" content="Hair transplant cost in Noida: ₹40 to ₹120 per graft, cost by graft count, no-cost EMI and expert care at IHT Delhi.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/hair-transplant-in-noida" />';
            break;
        
        case 'hair-transplant-in-gurgaon':
            $metaHtml  = '<title>Hair Transplant Cost in Gurgaon: Per-Graft Price | IHT</title>';
            $metaHtml .= '<meta name="description" content="Hair transplant cost in Gurgaon: ₹40 to ₹120 per graft, cost by graft count, no-cost EMI and expert care at IHT Delhi.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/hair-transplant-in-gurgaon" />';
            break;
        
        case 'hair-transplant-in-chandigarh':
            $metaHtml  = '<title>Hair Transplant Cost in Chandigarh: Per-Graft Price | IHT</title>';
            $metaHtml .= '<meta name="description" content="Hair transplant cost in Chandigarh: ₹40 to ₹120 per graft, cost by graft count, no-cost EMI and expert care at IHT Ludhiana.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/hair-transplant-in-chandigarh" />';
            break;
        
        case 'hair-transplant-in-jalandhar':
            $metaHtml  = '<title>Hair Transplant Cost in Jalandhar: Per-Graft Price | IHT</title>';
            $metaHtml .= '<meta name="description" content="Hair transplant cost in Jalandhar: ₹40 to ₹120 per graft, cost by graft count, no-cost EMI and expert care at IHT Ludhiana.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/hair-transplant-in-jalandhar" />';
            break;
        
        case 'hair-transplant-in-amritsar':
            $metaHtml  = '<title>Hair Transplant Cost in Amritsar: Per-Graft Price | IHT</title>';
            $metaHtml .= '<meta name="description" content="Hair transplant cost in Amritsar: ₹40 to ₹120 per graft, cost by graft count, no-cost EMI and expert care at IHT Ludhiana.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/hair-transplant-in-amritsar" />';
            break;
        
        case 'hair-transplant-in-bathinda':
            $metaHtml  = '<title>Hair Transplant Cost in Bathinda: Per-Graft Price | IHT</title>';
            $metaHtml .= '<meta name="description" content="Hair transplant cost in Bathinda: ₹40 to ₹120 per graft, cost by graft count, no-cost EMI and expert care at IHT Ludhiana.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/hair-transplant-in-bathinda" />';
            break;
        
        case 'hair-transplant-in-patiala':
            $metaHtml  = '<title>Hair Transplant Cost in Patiala: Per-Graft Price | IHT</title>';
            $metaHtml .= '<meta name="description" content="Hair transplant cost in Patiala: ₹40 to ₹120 per graft, cost by graft count, no-cost EMI and expert care at IHT Ludhiana.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/hair-transplant-in-patiala" />';
            break;
        
        case 'hair-transplant-in-fazilka':
            $metaHtml  = '<title>Hair Transplant Cost in Fazilka: Per-Graft Price | IHT</title>';
            $metaHtml .= '<meta name="description" content="Hair transplant cost in Fazilka: ₹40 to ₹120 per graft, cost by graft count, no-cost EMI and expert care at IHT Ludhiana.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/hair-transplant-in-fazilka" />';
            break;
        
        case 'hair-transplant-in-shri-muktsar-sahib':
            $metaHtml  = '<title>Hair Transplant Cost in Shri Muktsar Sahib | IHT</title>';
            $metaHtml .= '<meta name="description" content="Hair transplant cost in Shri Muktsar Sahib: ₹40 to ₹120 per graft, cost by graft count, no-cost EMI and expert care at IHT Ludhiana.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/hair-transplant-in-shri-muktsar-sahib" />';
            break;
        
        case 'hair-transplant-in-sri-ganganagar':
            $metaHtml  = '<title>Hair Transplant Cost in Sri Ganganagar | IHT</title>';
            $metaHtml .= '<meta name="description" content="Hair transplant cost in Sri Ganganagar: ₹40 to ₹120 per graft, cost by graft count, no-cost EMI and expert care at IHT Ludhiana.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/hair-transplant-in-sri-ganganagar" />';
            break;
        
        case 'hair-transplant-in-hanumangarh':
            $metaHtml  = '<title>Hair Transplant Cost in Hanumangarh: Per-Graft Price | IHT</title>';
            $metaHtml .= '<meta name="description" content="Hair transplant cost in Hanumangarh: ₹40 to ₹120 per graft, cost by graft count, no-cost EMI and expert care at IHT Ludhiana.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/hair-transplant-in-hanumangarh" />';
            break;
        
        case 'hair-transplant-in-kota':
            $metaHtml  = '<title>Hair Transplant Cost in Kota: Per-Graft Price | IHT</title>';
            $metaHtml .= '<meta name="description" content="Hair transplant cost in Kota: ₹40 to ₹120 per graft, cost by graft count, no-cost EMI and expert care at IHT Delhi.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/hair-transplant-in-kota" />';
            break;
        
        case 'hair-transplant-in-jaipur':
            $metaHtml  = '<title>Hair Transplant Cost in Jaipur: Per-Graft Price | IHT</title>';
            $metaHtml .= '<meta name="description" content="Hair transplant cost in Jaipur: ₹40 to ₹120 per graft, cost by graft count, no-cost EMI and expert care at IHT Delhi.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/hair-transplant-in-jaipur" />';
            break;
        
        case 'hair-transplant-in-agra':
            $metaHtml  = '<title>Hair Transplant Cost in Agra: Per-Graft Price | IHT</title>';
            $metaHtml .= '<meta name="description" content="Hair transplant cost in Agra: ₹40 to ₹120 per graft, cost by graft count, no-cost EMI and expert care at IHT Delhi.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/hair-transplant-in-agra" />';
            break;
        
        case 'hair-transplant-in-meerut':
            $metaHtml  = '<title>Hair Transplant Cost in Meerut: Per-Graft Price | IHT</title>';
            $metaHtml .= '<meta name="description" content="Hair transplant cost in Meerut: ₹40 to ₹120 per graft, cost by graft count, no-cost EMI and expert care at IHT Delhi.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/hair-transplant-in-meerut" />';
            break;
        
        case 'hair-transplant-in-mohali':
            $metaHtml  = '<title>Hair Transplant Cost in Mohali: Per-Graft Price | IHT</title>';
            $metaHtml .= '<meta name="description" content="Hair transplant cost in Mohali: ₹40 to ₹120 per graft, cost by graft count, no-cost EMI and expert care at IHT Ludhiana.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/hair-transplant-in-mohali" />';
            break;
        
        case 'hair-transplant-in-panchkula':
            $metaHtml  = '<title>Hair Transplant Cost in Panchkula: Per-Graft Price | IHT</title>';
            $metaHtml .= '<meta name="description" content="Hair transplant cost in Panchkula: ₹40 to ₹120 per graft, cost by graft count, no-cost EMI and expert care at IHT Ludhiana.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/hair-transplant-in-panchkula" />';
            break;
        
        /* NOTE: "Punjab" is a state-level page; spelling is correct. */
        case 'hair-transplant-in-punjab':
            $metaHtml  = '<title>Hair Transplant Clinic in Punjab – Cost & Expert Surgeons</title>';
            $metaHtml .= '<meta name="description" content="Hair transplant in Punjab at IHT\'s Ludhiana clinics. FUE and Bio-FUE by experienced surgeons, transparent graft costs and personalised planning.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/hair-transplant-in-punjab" />';
            break;
        
        /* Correct spelling: Zirakpur (not zirkpur) */
        case 'hair-transplant-in-zirakpur':
            $metaHtml  = '<title>Hair Transplant Cost in Zirakpur: Per-Graft Price | IHT</title>';
            $metaHtml .= '<meta name="description" content="Hair transplant cost in Zirakpur: ₹40 to ₹120 per graft, cost by graft count, no-cost EMI and expert care at IHT Ludhiana.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/hair-transplant-in-zirakpur" />';
            break;
        
        case 'hair-transplant-in-morinda':
            $metaHtml  = '<title>Hair Transplant Cost in Morinda: Per-Graft Price | IHT</title>';
            $metaHtml .= '<meta name="description" content="Hair transplant cost in Morinda: ₹40 to ₹120 per graft, worked examples by hair loss stage, no-cost EMI and expert care at IHT Ludhiana.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/hair-transplant-in-morinda" />';
            break;

        case 'gfc-hair-treatment':
            $metaHtml  = '<title>GFC Therapy for Hair Loss in India | Cost | IHT</title>';
            $metaHtml .= '<meta name="description" content="GFC therapy for hair loss: how it works, cost, candidacy, and what results to realistically expect at IHT.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/gfc-hair-treatment" />';
            break;

        case 'gfc-hair-treatment-in-delhi':
            $metaHtml  = '<title>GFC Therapy in Delhi | Cost | IHT</title>';
            $metaHtml .= '<meta name="description" content="GFC therapy at IHT\'s Delhi clinic (GK-I): cost, candidacy, and what to expect. Book a consultation.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/gfc-hair-treatment-in-delhi" />';
            break;

        case 'gfc-hair-treatment-in-ludhiana':
            $metaHtml  = '<title>GFC Therapy in Ludhiana | Cost | IHT</title>';
            $metaHtml .= '<meta name="description" content="GFC therapy at IHT\'s Ludhiana clinics (Sarabha Nagar &amp; South City): cost, candidacy, and what to expect.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/gfc-hair-treatment-in-ludhiana" />';
            break;

        case 'gfc-hair-treatment-in-bangalore':
            $metaHtml  = '<title>GFC Therapy in Bangalore | Cost | IHT</title>';
            $metaHtml .= '<meta name="description" content="GFC therapy at IHT\'s Bangalore clinic (Indiranagar): cost, candidacy, and what to expect. Book a consultation.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/gfc-hair-treatment-in-bangalore" />';
            break;
        case 'unshaven-hair-transplant':
            $metaHtml  = '<title>Unshaven FUE Hair Transplant | No-Shave & Long Hair Transplant – IHT Clinic</title>';
            $metaHtml .= '<meta name="description" content="Unshaven FUE hair transplant restores hair without shaving your head. Learn the procedure, cost, benefits, recovery and whether no-shave FUE suits you.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/unshaven-hair-transplant" />';
            break;
        case 'hair-loss':
            $metaHtml  = '<title>Hair Loss in India: Causes, Types, Stages & Treatment Options | IHT Clinics</title>';
            $metaHtml .= '<meta name="description" content="Understand the causes of hair loss, different types, stages of hair loss, and available treatments. Learn when hair loss can be controlled or reversed.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/hair-loss" />';
            break;
        case 'hair-loss-in-men':
            $metaHtml  = '<title>Hair Loss in Men: Causes, Male Pattern Baldness & Treatment Options</title>';
            $metaHtml .= '<meta name="description" content="Causes of hair loss in men, including male pattern baldness, early signs to watch for, and treatments such as medication, PRP and hair transplant.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/hair-loss-in-men" />';
            break;
        case 'hair-loss-in-women':
            $metaHtml  = '<title>Hair Loss in Women: Causes, Female Pattern Hair Loss & Treatments</title>';
            $metaHtml .= '<meta name="description" content="Causes of hair loss in women, from hormones and genetics to stress, and the treatment options that help manage thinning and improve hair density.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/hair-loss-in-women" />';
            break;
                    case 'scalp-folliculitis':
            $metaHtml  = '<title>Scalp Folliculitis: Causes, Symptoms, Hair Loss & Treatment</title>';
            $metaHtml .= '<meta name="description" content="Scalp folliculitis causes, symptoms and treatment. Learn how early diagnosis and good scalp care reduce inflammation and support healthy hair growth.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/scalp-folliculitis" />';
            break;

        case 'dandruff':
            $metaHtml  = '<title>Dandruff: Causes, Symptoms, Hair Fall & Treatment</title>';
            $metaHtml .= '<meta name="description" content="Dandruff causes, symptoms and treatment options. Learn how a proper scalp evaluation helps manage flakes, itching, hair fall and overall scalp health.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/dandruff" />';
            break;

        case 'seborrheic-dermatitis':
            $metaHtml  = '<title>Seborrheic Dermatitis: Scalp Flakes, Hair Loss &amp; Treatment</title>';
            $metaHtml .= '<meta name="description" content="Seborrheic dermatitis causes greasy, itchy scalp flakes. Learn its triggers, whether it causes hair loss, how it differs from dandruff, and treatment.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/seborrheic-dermatitis" />';
            break;

        case 'scalp-psoriasis':
            $metaHtml  = '<title>Scalp Psoriasis: Symptoms, Hair Loss &amp; Treatment Options</title>';
            $metaHtml .= '<meta name="description" content="Scalp psoriasis causes thick, silvery scale, itching and sometimes temporary hair loss. Learn the signs, how it differs from dandruff, and treatments.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/scalp-psoriasis" />';
            break;
        case 'androgenetic-alopecia':
            $metaHtml  = '<title>Androgenetic Alopecia: Causes, Symptoms, Pattern Hair Loss & Treatment</title>';
            $metaHtml .= '<meta name="description" content="Androgenetic alopecia is the most common cause of pattern hair loss in men and women. Learn the causes, early signs, patterns and treatment options.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/androgenetic-alopecia" />';
            break;
                case 'alopecia-areata':
            $metaHtml  = '<title>Alopecia Areata: Causes, Symptoms, Patchy Hair Loss & Treatment</title>';
            $metaHtml .= '<meta name="description" content="Alopecia areata is an autoimmune condition that causes patchy hair loss. Learn the causes, early signs, diagnosis and treatment options for regrowth.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/alopecia-areata" />';
            break;

        case 'telogen-effluvium':
            $metaHtml  = '<title>Telogen Effluvium: Causes, Shedding Timeline &amp; Recovery</title>';
            $metaHtml .= '<meta name="description" content="Sudden heavy hair shedding after illness, stress or childbirth? Learn how telogen effluvium works, how long it lasts, tests doctors use, and what helps.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/telogen-effluvium" />';
            break;
        
        case 'anagen-effluvium':
            $metaHtml  = '<title>Anagen Effluvium: Rapid Hair Loss Causes, Symptoms & Treatment</title>';
            $metaHtml .= '<meta name="description" content="Anagen effluvium causes rapid hair loss during the growth phase, often after chemotherapy. Learn the causes, symptoms and options for recovery.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/anagen-effluvium" />';
            break;
        
        case 'traction-alopecia':
            $metaHtml  = '<title>Traction Alopecia: Hair Loss from Tight Hairstyles, Causes & Treatment</title>';
            $metaHtml .= '<meta name="description" content="Traction alopecia is hair loss from tight hairstyles, braids or extensions. Learn the early signs, hairline thinning patterns and treatment options.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/traction-alopecia" />';
            break;
        
        case 'cicatricial-alopecia':
            $metaHtml  = '<title>Scarring (Cicatricial) Alopecia: Permanent Hair Loss Causes & Treatment</title>';
            $metaHtml .= '<meta name="description" content="Scarring alopecia causes permanent hair loss through follicle damage. Learn the symptoms, causes and treatment options that help control progression.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/cicatricial-alopecia" />';
            break;
            
        case 'dr-kapil-dua':
            $metaHtml  = '<title>Dr. Kapil Dua &mdash; Hair Transplant Surgeon | IHT India</title>';
            $metaHtml .= '<meta name="description" content="Dr. Kapil Dua is Chairman and Chief Hair Transplant Surgeon at IHT and a Past President of ISHRS, AAHRS Asia and AHRS India.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/dr-kapil-dua" />';
            break;
        case 'dr-aman-dua':
            $metaHtml  = '<title>Dr. Aman Dua &mdash; Dermatologist &amp; Hair Restoration Specialist | IHT</title>';
            $metaHtml .= '<meta name="description" content="Dr. Aman Dua, Co-Founder of IHT, is a dermatologist (MD) and Past President of AHRS India, focused on hair loss diagnosis, PRP, GFC and hair restoration.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/dr-aman-dua" />';
            break;
            
        case 'blog':
            $metaHtml  = '<title>Hair Loss &amp; Hair Transplant Blog | Expert Guides | IHT</title>';
            $metaHtml .= '<meta name="description" content="Practical, doctor-reviewed articles on hair loss causes, hair transplant procedures, recovery, cost, PRP, and non-surgical treatments — by IHT specialists.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/blog/" />';
            break;

        case 'blog/hair-loss':
            $metaHtml  = '<title>Hair Loss Types, Causes &amp; Diagnosis | IHT Blog</title>';
            $metaHtml .= '<meta name="description" content="Articles on androgenetic alopecia, telogen effluvium, alopecia areata and other hair loss types: causes, patterns and diagnosis for Indian patients.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/blog/hair-loss/" />';
            break;

        case 'blog/hair-transplant':
            $metaHtml  = '<title>Hair Transplant Guides &amp; Articles | IHT Blog</title>';
            $metaHtml .= '<meta name="description" content="In-depth hair transplant guides on candidacy, slit making, graft handling, hairline design and what to expect before and after surgery in India.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/blog/hair-transplant/" />';
            break;

        case 'blog/hair-transplant-cost':
            $metaHtml  = '<title>Hair Transplant Cost in India | Honest Pricing Guide | IHT Blog</title>';
            $metaHtml .= '<meta name="description" content="Honest articles on hair transplant cost in India: graft-wise pricing, what is included, why prices vary and how to avoid unsafe cheap packages.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/blog/hair-transplant-cost/" />';
            break;

        case 'blog/transplant-techniques':
            $metaHtml  = '<title>FUE, Bio-FUE, DHI &amp; Hair Transplant Techniques | IHT Blog</title>';
            $metaHtml .= '<meta name="description" content="Detailed guides on FUE, Bio-FUE, DHI, FUT and unshaven hair transplant techniques — how each works, who it suits, and differences in cost and outcomes.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/blog/transplant-techniques/" />';
            break;

        case 'blog/recovery-and-aftercare':
            $metaHtml  = '<title>Hair Transplant Recovery &amp; Aftercare Guide | IHT Blog</title>';
            $metaHtml .= '<meta name="description" content="Week-by-week hair transplant recovery guides: shock loss, washing, dos and don\'ts, and realistic growth timelines after your procedure in India.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/blog/recovery-and-aftercare/" />';
            break;

        case 'blog/non-surgical-treatments':
            $metaHtml  = '<title>PRP, GFC &amp; Non-Surgical Hair Loss Treatments | IHT Blog</title>';
            $metaHtml .= '<meta name="description" content="Articles on PRP, GFC, LLLT, minoxidil and other non-surgical hair loss treatments: who benefits, how many sessions and realistic outcomes.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/blog/non-surgical-treatments/" />';
            break;

        case 'blog/hair-loss-medications':
            $metaHtml  = '<title>Hair Loss Medications &amp; Prescription Treatments | IHT Blog</title>';
            $metaHtml .= '<meta name="description" content="Articles on finasteride, minoxidil, dutasteride and other hair loss medicines: how they work, who they suit, side effects and when to see a doctor.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/blog/hair-loss-medications/" />';
            break;

        case 'blog/scalp-conditions':
            $metaHtml  = '<title>Scalp Conditions &amp; Scalp Health | IHT Blog</title>';
            $metaHtml .= '<meta name="description" content="Articles on dandruff, seborrheic dermatitis, scalp psoriasis, folliculitis and other scalp conditions that affect hair: causes and treatment.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/blog/scalp-conditions/" />';
            break;

        case 'blog/womens-hair-loss':
            $metaHtml  = '<title>Women\'s Hair Loss &amp; Female Hair Transplant | IHT Blog</title>';
            $metaHtml .= '<meta name="description" content="Articles on female pattern hair loss, postpartum shedding, PCOS, hormonal causes, PRP for women and female hair transplant options in India.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/blog/womens-hair-loss/" />';
            break;

        case 'blog/results-and-case-studies':
            $metaHtml  = '<title>Hair Transplant Results &amp; Before After | IHT Blog</title>';
            $metaHtml .= '<meta name="description" content="Honest articles on hair transplant results: what to expect at 3, 6 and 12 months, graft survival, success factors and how to judge clinic outcomes.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/blog/results-and-case-studies/" />';
            break;
            
        case 'blog/shock-loss-after-hair-transplant':
            $metaHtml  = '<title>Shock Loss After Hair Transplant: Causes, Timeline & What to Expect</title>';
            $metaHtml .= '<meta name="description" content="Hair falling out after your transplant? Shock loss is usually temporary. Learn why it happens, the month-by-month timeline and aftercare that helps.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/blog/shock-loss-after-hair-transplant" />';
            break;
        case 'blog/gym-after-hair-transplant':
            $metaHtml  = '<title>Gym After Hair Transplant: When Can You Exercise and What to Avoid</title>';
            $metaHtml .= '<meta name="description" content="When can you go back to the gym after a hair transplant? A week-by-week exercise timeline, activities to avoid and extra care in Indian weather.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/blog/gym-after-hair-transplant" />';
            break;
        case 'blog/kapil-sharma-hair-transplant':
            $metaHtml  = '<title>Kapil Sharma Hair Transplant: His Hairline Journey and What It Tells Us</title>';
            $metaHtml .= '<meta name="description" content="Fans have noticed Kapil Sharma\'s changing hairline for years. What his transformation suggests and the hair restoration options available in India.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/blog/kapil-sharma-hair-transplant" />';
            break;
        
        case 'blog/hair-transplant-clinic-in-delhi':
            $metaHtml  = '<title>Hair Transplant in Delhi: What to Know Before You Choose a Clinic</title>';
            $metaHtml .= '<meta name="description" content="Planning a hair transplant in Delhi? Candidacy, techniques, cost, surgeon credentials to check and Delhi-specific aftercare tips before you book.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/blog/hair-transplant-clinic-in-delhi" />';
            break;
                            

        case 'causes-of-hair-loss':
            $metaHtml  = '<title>Causes of Hair Loss | Genetic, Hormonal &amp; Medical Factors | IHT</title>';
            $metaHtml .= '<meta name="description" content="The main causes of hair loss, including genetics, hormonal changes, stress, nutritional deficiencies and underlying medical conditions, explained.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/causes-of-hair-loss" />';
            break;

        case 'hair-loss-assessment':
            $metaHtml  = '<title>Norwood Scale &amp; Hair Loss Assessment | IHT Clinic</title>';
            $metaHtml .= '<meta name="description" content="Assess your stage of male pattern baldness using the Norwood Scale. Understand what each grade means for graft requirement and suitable treatment planning.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/hair-loss-assessment" />';
            break;

        case 'hair-transplant-cost-calculator':
            $metaHtml  = '<title>Hair Transplant Cost Calculator | Get an Indicative Estimate | IHT</title>';
            $metaHtml .= '<meta name="description" content="Select your baldness grade, preferred technique, and IHT clinic city to get a transparent, indicative hair transplant cost range in seconds.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/hair-transplant-cost-calculator" />';
            break;

        case 'hair-transplant-safety-and-recovery':
            $metaHtml  = '<title>Hair Transplant Safety &amp; Recovery Guide | IHT Clinic</title>';
            $metaHtml .= '<meta name="description" content="Learn how surgical safety standards and structured post-operative recovery care at IHT support predictable healing and long-term hair transplant results.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/hair-transplant-safety-and-recovery" />';
            break;

        case 'hair-transplant-side-effects':
            $metaHtml  = '<title>Hair Transplant Side Effects: Common Risks, Recovery &amp; What to Expect | IHT</title>';
            $metaHtml .= '<meta name="description" content="Worried about hair transplant side effects? IHT explains common risks such as swelling, shock loss and itching, and how careful planning reduces them.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/hair-transplant-side-effects" />';
            break;

        case 'low-level-laser-therapy':
            $metaHtml  = '<title>Low-Level Laser Therapy (LLLT) for Hair Loss in India | IHT Clinic</title>';
            $metaHtml .= '<meta name="description" content="How Low-Level Laser Therapy (LLLT) uses controlled red light to stimulate the scalp as a non-invasive option for hair loss, and who it may suit.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/low-level-laser-therapy" />';
            break;

        case 'minoxidil-for-hair-loss':
            $metaHtml  = '<title>Minoxidil for Hair Loss | Dosage, Benefits &amp; How It Works | IHT</title>';
            $metaHtml .= '<meta name="description" content="How minoxidil works for hair loss, the formulations available, expected results, and why correct diagnosis and dosage matter for safe outcomes.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/minoxidil-for-hair-loss" />';
            break;

        case 'sitemap':
            $metaHtml  = '<title>Sitemap | India Hair Transplant (IHT)</title>';
            $metaHtml .= '<meta name="description" content="Browse a full list of India Hair Transplant (IHT) pages, including services, clinic locations, hair loss conditions, and treatment guides.">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/sitemap" />';
            break;

    default:
        // Pages added in the site expansion keep their title and description in
        // pages/_meta.php, with a self-referencing canonical.
        $ihtNewMeta = (static fn () => require APPPATH . 'Views/pages/_meta.php')();
        if ($url !== null && isset($ihtNewMeta[$url])) {
            $e = static fn ($s) => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
            $metaHtml  = '<title>' . $e($ihtNewMeta[$url][0]) . '</title>';
            $metaHtml .= '<meta name="description" content="' . $e($ihtNewMeta[$url][1]) . '">';
            $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/' . $e($url) . '" />';
            break;
        }
        // Blog posts without their own case above take title, description and
        // canonical from the post list in blog/_data.php, so a new post never
        // falls back to the homepage meta.
        if ($url !== null && strpos($url, 'blog/') === 0) {
            $ihtBlogPost = (static function (string $slug) {
                require APPPATH . 'Views/blog/_data.php';
                foreach ($iht_posts ?? [] as $p) {
                    if (($p['slug'] ?? '') === $slug) {
                        return $p;
                    }
                }
                return null;
            })('/' . $url);
            if ($ihtBlogPost !== null) {
                $e = static fn ($s) => htmlspecialchars(html_entity_decode($s, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8');
                $metaHtml  = '<title>' . $e($ihtBlogPost['meta_title'] ?? $ihtBlogPost['title']) . '</title>';
                $metaHtml .= '<meta name="description" content="' . $e($ihtBlogPost['desc']) . '">';
                $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com' . $e($ihtBlogPost['slug']) . '" />';
                break;
            }
        }
        $metaHtml  = '<title>Hair Transplant Clinic in India | IHT Clinics</title>';
        $metaHtml .= '<meta name="description" content="Doctor-led hair transplant clinic in India offering FUE and Bio-FUE procedures with personalised planning and experienced surgeons.">';
        // Self-referencing canonical: a page without its own case above must
        // never declare itself a copy of the homepage.
        $metaHtml .= '<link rel="canonical" href="https://indiahairtransplant.com/' . ($url === null ? '' : htmlspecialchars($url, ENT_QUOTES, 'UTF-8')) . '" />';
        break;
}

// Open Graph and Twitter Card tags, derived from this page's own title,
// description and canonical so every page gets correct link previews
// (WhatsApp, Facebook, LinkedIn, X) without a second copy to maintain.
$ogAttr = static fn (string $s): string => htmlspecialchars(html_entity_decode($s, ENT_QUOTES | ENT_HTML5, 'UTF-8'), ENT_QUOTES, 'UTF-8');
$ogTitle = preg_match('~<title>(.*?)</title>~s', $metaHtml, $m) ? trim($m[1]) : '';
$ogDesc  = preg_match('~<meta name="description" content="(.*?)"~s', $metaHtml, $m) ? trim($m[1]) : '';
$ogUrl   = preg_match('~<link rel="canonical" href="(.*?)"~s', $metaHtml, $m) ? trim($m[1]) : 'https://indiahairtransplant.com/';
$ogImage = 'https://indiahairtransplant.com/assets/images/og-default.jpg';

$metaHtml .= '<meta property="og:type" content="website">';
$metaHtml .= '<meta property="og:site_name" content="India Hair Transplant (IHT)">';
$metaHtml .= '<meta property="og:locale" content="en_IN">';
$metaHtml .= '<meta property="og:url" content="' . $ogAttr($ogUrl) . '">';
if ($ogTitle !== '') {
    $metaHtml .= '<meta property="og:title" content="' . $ogAttr($ogTitle) . '">';
    $metaHtml .= '<meta name="twitter:title" content="' . $ogAttr($ogTitle) . '">';
}
if ($ogDesc !== '') {
    $metaHtml .= '<meta property="og:description" content="' . $ogAttr($ogDesc) . '">';
    $metaHtml .= '<meta name="twitter:description" content="' . $ogAttr($ogDesc) . '">';
}
$metaHtml .= '<meta property="og:image" content="' . $ogImage . '">';
$metaHtml .= '<meta property="og:image:width" content="1200">';
$metaHtml .= '<meta property="og:image:height" content="630">';
$metaHtml .= '<meta property="og:image:alt" content="India Hair Transplant (IHT) logo">';
$metaHtml .= '<meta name="twitter:card" content="summary_large_image">';
$metaHtml .= '<meta name="twitter:image" content="' . $ogImage . '">';

echo $metaHtml;
