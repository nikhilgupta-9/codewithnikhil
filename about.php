<?php
include_once "config/connect.php";
include_once "util/function.php";

// Live numbers, the same sources the homepage and testimonials page use.
$aboutYears = function_exists('years_in_business') ? years_in_business(2022, 8) : 4;
$aboutProjects = function_exists('count_portfolio_projects') ? count_portfolio_projects() : 0;
if ($aboutProjects < 25) $aboutProjects = 25;
$aboutRating = function_exists('average_client_rating') ? average_client_rating() : ['avg' => 0, 'count' => 0];
$aboutReviewCount = ($aboutRating['count'] > 0) ? (int) $aboutRating['count'] : 32;
$aboutAvgRating = ($aboutRating['avg'] > 0) ? number_format((float) $aboutRating['avg'], 1) : '5.0';

// Founder photo: upload a real photo to this path and it shows automatically.
$aboutFounderPhotoPath = 'assets/img/about/nikhil-gupta.jpg';
$aboutFounderPhoto = is_file(__DIR__ . '/' . $aboutFounderPhotoPath) ? $site . $aboutFounderPhotoPath : '';

$aboutTitle = 'About Nikhil Gupta & NikhilWorks | Web & SEO Agency in Delhi';
$aboutDescription = 'NikhilWorks, founded by Nikhil Gupta in 2022, is a Delhi studio for websites, apps, SEO and Google & Meta Ads, serving India, UAE, UK and USA.';

$aboutServices = [
  ['icon' => 'fa-laptop-code', 'title' => 'Website Design & Development', 'url' => 'service/website-design-development/', 'text' => 'Fast, mobile-friendly business websites in WordPress, custom PHP, Laravel or MERN, built to turn visitors into enquiries.'],
  ['icon' => 'fa-mobile-screen-button', 'title' => 'Mobile App Development', 'url' => 'service/mobile-app-development-services/', 'text' => 'Android and cross-platform apps with React Native, connected to your website, dashboard or CRM.'],
  ['icon' => 'fa-magnifying-glass-chart', 'title' => 'SEO Services', 'url' => 'seo-services-india/', 'text' => 'Technical SEO, on-page work, local SEO and content planning so customers find you on Google.'],
  ['icon' => 'fa-bullhorn', 'title' => 'Google & Meta Ads', 'url' => 'ads-management-india/', 'text' => 'Google Ads and Facebook / Instagram ad campaigns set up and managed around leads and sales, not just clicks.'],
  ['icon' => 'fa-cart-shopping', 'title' => 'E-Commerce Websites', 'url' => 'service/e-commerce-website-development/', 'text' => 'Online stores with product catalogues, payments and order management that are easy for you to run.'],
  ['icon' => 'fa-robot', 'title' => 'AI & Workflow Automation', 'url' => 'ai-integration-services/', 'text' => 'Chatbots, API integrations and automations that save your team hours of repetitive work.'],
];

$aboutFaqs = [
  ['q' => 'What does NikhilWorks do?', 'a' => 'NikhilWorks builds websites and mobile apps and grows them with SEO, Google Ads and Meta (Facebook & Instagram) Ads. We also handle e-commerce stores, website redesign, maintenance and AI or workflow automation for businesses.'],
  ['q' => 'Where is NikhilWorks based?', 'a' => 'NikhilWorks is based in Karampura, New Delhi (110015). We work online with businesses across India and with clients in Dubai (UAE), the UK and the USA.'],
  ['q' => 'Who is behind NikhilWorks?', 'a' => 'NikhilWorks was started in August 2022 by Nikhil Gupta, a web developer and SEO specialist with an MA in Political Science from the University of Delhi who is now pursuing an MCA at IGNOU.'],
  ['q' => 'Is the first consultation free?', 'a' => 'Yes. The first discovery call is free. We use it to understand your business, your goals and what you need before suggesting a plan.'],
  ['q' => 'How is the price of a project decided?', 'a' => 'After the first call you get a clear plan with the scope, technology, timeline and price written down, so there are no hidden costs. You can see typical packages on our pricing page.'],
  ['q' => 'Do you help after the website goes live?', 'a' => 'Yes. Every project includes launch support, and we offer ongoing website maintenance, SEO and ad management for businesses that want continued help.'],
];
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-1HVPGR81RL"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-1HVPGR81RL');
    </script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($aboutTitle) ?></title>
  <meta name="description" content="<?= htmlspecialchars($aboutDescription) ?>">
  <meta name="robots" content="index, follow, max-image-preview:large">

  <!-- Canonical URL -->
  <link rel="canonical" href="<?= $site ?>about/" />

  <!-- Open Graph Tags -->
  <meta property="og:title" content="<?= htmlspecialchars($aboutTitle) ?>">
  <meta property="og:description" content="<?= htmlspecialchars($aboutDescription) ?>">
  <meta property="og:image" content="<?= $site ?>assets/img/preview.png">
  <meta property="og:image:alt" content="NikhilWorks - web development and digital marketing, New Delhi">
  <meta property="og:url" content="<?= $site ?>about/">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="en_IN">
  <meta property="og:site_name" content="NikhilWorks">

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:site" content="@Nikhil_Works">
  <meta name="twitter:title" content="<?= htmlspecialchars($aboutTitle) ?>">
  <meta name="twitter:description" content="<?= htmlspecialchars($aboutDescription) ?>">
  <meta name="twitter:image" content="<?= $site ?>assets/img/preview.png">

  <!-- Structured Data: AboutPage + Organization + Person + Breadcrumb + FAQ -->
  <script type="application/ld+json">
<?php
  $aboutSchema = [
    '@context' => 'https://schema.org',
    '@graph' => [
      [
        '@type' => 'AboutPage',
        '@id' => $site . 'about/#webpage',
        'url' => $site . 'about/',
        'name' => $aboutTitle,
        'description' => $aboutDescription,
        'inLanguage' => 'en-IN',
        'isPartOf' => ['@type' => 'WebSite', '@id' => $site . '#website', 'url' => $site, 'name' => 'NikhilWorks'],
        'about' => ['@id' => $site . '#organization'],
        'mainEntity' => ['@id' => $site . '#organization'],
        'breadcrumb' => ['@id' => $site . 'about/#breadcrumb'],
      ],
      [
        '@type' => 'BreadcrumbList',
        '@id' => $site . 'about/#breadcrumb',
        'itemListElement' => [
          ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $site],
          ['@type' => 'ListItem', 'position' => 2, 'name' => 'About', 'item' => $site . 'about/'],
        ],
      ],
      [
        '@type' => 'ProfessionalService',
        '@id' => $site . '#organization',
        'name' => 'NikhilWorks',
        'url' => $site,
        'logo' => $site . 'assets/img/logo/preloader4.png',
        'image' => $site . 'assets/img/preview.png',
        'description' => 'Web design and development, mobile apps, SEO, Google Ads and Meta Ads for businesses in India, UAE, UK and USA.',
        'foundingDate' => '2022-08',
        'founder' => ['@id' => $site . '#person'],
        'email' => 'contact@nikhilworks.com',
        'telephone' => '+91-8368552640',
        'priceRange' => '₹₹',
        'address' => [
          '@type' => 'PostalAddress',
          'streetAddress' => 'Karampura',
          'addressLocality' => 'New Delhi',
          'addressRegion' => 'Delhi',
          'postalCode' => '110015',
          'addressCountry' => 'IN',
        ],
        'geo' => ['@type' => 'GeoCoordinates', 'latitude' => '28.6678', 'longitude' => '77.1378'],
        'openingHoursSpecification' => [[
          '@type' => 'OpeningHoursSpecification',
          'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
          'opens' => '10:00',
          'closes' => '19:00',
        ]],
        'areaServed' => [
          ['@type' => 'Country', 'name' => 'India'],
          ['@type' => 'Country', 'name' => 'United Arab Emirates'],
          ['@type' => 'Country', 'name' => 'United Kingdom'],
          ['@type' => 'Country', 'name' => 'United States'],
        ],
        'knowsAbout' => ['Website Development', 'Mobile App Development', 'Search Engine Optimization', 'Google Ads', 'Meta Ads', 'E-Commerce', 'WordPress', 'PHP', 'MERN Stack', 'AI Automation'],
        'sameAs' => [
          'https://www.facebook.com/profile.php?id=61559869365624',
          'https://x.com/Nikhil_Works',
        ],
      ],
      [
        '@type' => 'Person',
        '@id' => $site . '#person',
        'name' => 'Nikhil Gupta',
        'jobTitle' => 'Founder, Web Developer & SEO Specialist',
        'description' => 'Founder of NikhilWorks. Web developer and SEO specialist in New Delhi with a background in Political Science, Economics and International Relations.',
        'url' => $site . 'about/',
        'worksFor' => ['@id' => $site . '#organization'],
        'address' => [
          '@type' => 'PostalAddress',
          'addressLocality' => 'New Delhi',
          'addressRegion' => 'Delhi',
          'addressCountry' => 'IN',
        ],
        'alumniOf' => [
          ['@type' => 'CollegeOrUniversity', 'name' => 'Zakir Husain Delhi College'],
          ['@type' => 'CollegeOrUniversity', 'name' => 'University of Delhi'],
          ['@type' => 'CollegeOrUniversity', 'name' => 'Indira Gandhi National Open University (IGNOU)'],
        ],
        'knowsAbout' => ['Web Development', 'SEO', 'Digital Marketing', 'WordPress', 'MERN Stack', 'PHP', 'JavaScript', 'Economics', 'International Relations', 'Political Science'],
        'sameAs' => [
          'https://www.linkedin.com/in/nikhil-gupta-b30627327/',
          'https://github.com/nikhilgupta-9',
          'https://www.instagram.com/nikhil_gupta_998/',
          'https://dev.to/nikhil_gupta_c55a17d81e36',
          'https://hashnode.com/@nikhilworks',
          'https://www.producthunt.com/@nikhilgupta_9',
        ],
      ],
      [
        '@type' => 'FAQPage',
        '@id' => $site . 'about/#faq',
        'mainEntity' => array_map(function ($f) {
          return ['@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']]];
        }, $aboutFaqs),
      ],
    ],
  ];
  if ($aboutFounderPhoto) {
    $aboutSchema['@graph'][3]['image'] = $aboutFounderPhoto;
  }
  echo json_encode($aboutSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
?>

  </script>

  <!--=====FAB ICON=======-->
  <link rel="shortcut icon" href="<?= $site ?>assets/img/logo/fav-logo5.png" type="image/x-icon">

  <!--===== CSS LINK =======-->
  <link rel="stylesheet" href="<?= $site ?>assets/css/plugins/bootstrap.min.css">
  <link rel="stylesheet" href="<?= $site ?>assets/css/plugins/aos.css">
  <link rel="stylesheet" href="<?= $site ?>assets/css/plugins/fontawesome.css">
  <link rel="stylesheet" href="<?= $site ?>assets/css/plugins/magnific-popup.css">
  <link rel="stylesheet" href="<?= $site ?>assets/css/plugins/mobile.css">
  <link rel="stylesheet" href="<?= $site ?>assets/css/plugins/owlcarousel.min.css">
  <link rel="stylesheet" href="<?= $site ?>assets/css/plugins/sidebar.css">
  <link rel="stylesheet" href="<?= $site ?>assets/css/plugins/slick-slider.css">
  <link rel="stylesheet" href="<?= $site ?>assets/css/plugins/nice-select.css">
  <link rel="stylesheet" href="<?= $site ?>assets/css/main.css">

  <!-- About page styles (scoped with .ab-) -->
  <style>
    .ab-section { padding: 90px 0; }
    .ab-section.ab-tint { background: #f4f8f0; }
    .ab-eyebrow { display: inline-block; font-size: 14px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #104041; background: rgba(173, 255, 28, .35); padding: 6px 14px; border-radius: 30px; margin-bottom: 14px; }
    .ab-title { font-size: 40px; line-height: 1.2; font-weight: 700; color: #090B0E; margin-bottom: 16px; }
    .ab-lead { font-size: 18px; line-height: 1.7; color: #3D4C5E; }
    .ab-section p { color: #3D4C5E; line-height: 1.75; }

    /* Hero */
    .ab-hero { position: relative; background: linear-gradient(135deg, #0A2828 0%, #104041 100%); color: #fff; padding: 170px 0 90px; overflow: hidden; }
    .ab-hero::after { content: ""; position: absolute; right: -120px; top: -120px; width: 420px; height: 420px; border-radius: 50%; background: radial-gradient(circle, rgba(173, 255, 28, .22), transparent 70%); }
    .ab-hero .container { position: relative; z-index: 2; }
    .ab-breadcrumb { font-size: 15px; margin-bottom: 18px; }
    .ab-breadcrumb a { color: #ADFF1C; text-decoration: none; }
    .ab-breadcrumb span { color: rgba(255, 255, 255, .75); }
    .ab-hero h1 { color: #fff; font-size: 52px; line-height: 1.15; font-weight: 800; margin-bottom: 18px; }
    .ab-hero h1 em { font-style: normal; color: #ADFF1C; }
    .ab-hero p { color: rgba(255, 255, 255, .85); font-size: 19px; line-height: 1.7; max-width: 720px; }
    .ab-facts { display: flex; flex-wrap: wrap; gap: 10px; margin: 26px 0 30px; padding: 0; list-style: none; }
    .ab-facts li { background: rgba(255, 255, 255, .08); border: 1px solid rgba(255, 255, 255, .18); color: #fff; padding: 8px 14px; border-radius: 30px; font-size: 15px; }
    .ab-facts li i { color: #ADFF1C; margin-right: 6px; }
    .ab-btns { display: flex; flex-wrap: wrap; gap: 12px; }
    .ab-btn-ghost { display: inline-flex; align-items: center; gap: 8px; padding: 15px 20px; border-radius: 4px; border: 1px solid rgba(255, 255, 255, .5); color: #fff; font-weight: 700; text-decoration: none; transition: all .3s; }
    .ab-btn-ghost:hover { background: #fff; color: #104041; }

    /* Founder card */
    .ab-founder { background: #fff; border-radius: 16px; box-shadow: 0 20px 50px rgba(16, 64, 65, .12); padding: 34px; text-align: center; }
    .ab-founder-photo { width: 150px; height: 150px; border-radius: 50%; object-fit: cover; margin: 0 auto 18px; display: block; border: 5px solid #ADFF1C; }
    .ab-monogram { width: 150px; height: 150px; border-radius: 50%; margin: 0 auto 18px; display: flex; align-items: center; justify-content: center; font-size: 52px; font-weight: 800; color: #ADFF1C; background: #104041; border: 5px solid #ADFF1C; }
    .ab-founder h3 { font-size: 24px; margin-bottom: 4px; color: #090B0E; }
    .ab-founder .ab-role { color: #104041; font-weight: 600; margin-bottom: 16px; }
    .ab-founder ul { list-style: none; padding: 0; margin: 0 0 20px; text-align: left; }
    .ab-founder ul li { padding: 9px 0; border-bottom: 1px dashed #dfe6e6; color: #3D4C5E; font-size: 15px; }
    .ab-founder ul li:last-child { border-bottom: 0; }
    .ab-founder ul li i { color: #104041; width: 22px; }
    .ab-social { display: flex; justify-content: center; gap: 10px; }
    .ab-social a { width: 38px; height: 38px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; background: #f4f8f0; color: #104041; transition: all .3s; }
    .ab-social a:hover { background: #104041; color: #ADFF1C; }

    /* Highlights / cards */
    .ab-point { display: flex; gap: 16px; margin-top: 22px; }
    .ab-point .ab-ico { flex: 0 0 52px; height: 52px; border-radius: 12px; background: #104041; color: #ADFF1C; display: flex; align-items: center; justify-content: center; font-size: 21px; }
    .ab-point h3 { font-size: 19px; margin-bottom: 4px; color: #090B0E; }
    .ab-point p { margin: 0; font-size: 16px; }
    .ab-card { background: #fff; border: 1px solid #e3ebeb; border-radius: 14px; padding: 28px; height: 100%; transition: all .3s; display: flex; flex-direction: column; }
    .ab-card:hover { transform: translateY(-5px); box-shadow: 0 18px 40px rgba(16, 64, 65, .12); border-color: #104041; }
    .ab-card .ab-ico { width: 56px; height: 56px; border-radius: 12px; background: rgba(173, 255, 28, .35); color: #104041; display: flex; align-items: center; justify-content: center; font-size: 22px; margin-bottom: 18px; }
    .ab-card h3 { font-size: 20px; margin-bottom: 10px; }
    .ab-card h3 a { color: #090B0E; text-decoration: none; }
    .ab-card p { font-size: 16px; flex-grow: 1; }
    .ab-card .ab-more { color: #104041; font-weight: 700; text-decoration: none; }
    .ab-card .ab-more i { transition: transform .3s; }
    .ab-card:hover .ab-more i { transform: translateX(4px); }

    /* Stats */
    .ab-stats { background: #104041; border-radius: 18px; padding: 40px 20px; margin-top: -55px; position: relative; z-index: 3; box-shadow: 0 25px 50px rgba(10, 40, 40, .25); }
    .ab-stat { text-align: center; padding: 10px; }
    .ab-stat .ab-num { font-size: 42px; font-weight: 800; color: #ADFF1C; line-height: 1; margin-bottom: 8px; }
    .ab-stat p { color: rgba(255, 255, 255, .85); margin: 0; font-size: 16px; }

    /* Steps */
    .ab-step { position: relative; background: #fff; border-radius: 14px; padding: 30px 24px; height: 100%; border-top: 4px solid #104041; box-shadow: 0 10px 30px rgba(16, 64, 65, .07); }
    .ab-step .ab-step-no { position: absolute; top: 18px; right: 20px; font-size: 38px; font-weight: 800; color: rgba(16, 64, 65, .12); line-height: 1; }
    .ab-step i { font-size: 26px; color: #104041; margin-bottom: 16px; }
    .ab-step h3 { font-size: 19px; margin-bottom: 10px; }
    .ab-step p { font-size: 15.5px; margin: 0; }

    /* Journey timeline */
    .ab-timeline { position: relative; padding-left: 34px; margin: 0; list-style: none; }
    .ab-timeline::before { content: ""; position: absolute; left: 10px; top: 6px; bottom: 6px; width: 2px; background: #cfe0e0; }
    .ab-timeline li { position: relative; padding-bottom: 26px; }
    .ab-timeline li:last-child { padding-bottom: 0; }
    .ab-timeline li::before { content: ""; position: absolute; left: -30px; top: 6px; width: 14px; height: 14px; border-radius: 50%; background: #ADFF1C; border: 3px solid #104041; }
    .ab-timeline .ab-when { font-size: 14px; font-weight: 700; color: #104041; text-transform: uppercase; letter-spacing: .05em; }
    .ab-timeline h3 { font-size: 19px; margin: 4px 0 6px; }
    .ab-timeline p { margin: 0; font-size: 16px; }

    /* Tech chips */
    .ab-chips { display: flex; flex-wrap: wrap; gap: 10px; padding: 0; list-style: none; margin: 0; }
    .ab-chips li { background: #fff; border: 1px solid #d7e3e3; border-radius: 30px; padding: 8px 16px; font-size: 15px; color: #104041; font-weight: 600; }
    .ab-chip-group h3 { font-size: 17px; margin-bottom: 12px; color: #090B0E; }

    /* Proof */
    .ab-proof { display: flex; flex-wrap: wrap; gap: 12px; justify-content: center; margin-top: 24px; }
    .ab-proof a { display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; border-radius: 30px; background: #fff; border: 1px solid #d7e3e3; color: #104041; font-weight: 600; text-decoration: none; }
    .ab-proof a:hover { border-color: #104041; }

    /* FAQ */
    .ab-faq details { background: #fff; border: 1px solid #e3ebeb; border-radius: 12px; padding: 0; margin-bottom: 12px; }
    .ab-faq summary { cursor: pointer; list-style: none; padding: 20px 56px 20px 22px; font-weight: 700; font-size: 17.5px; color: #090B0E; position: relative; }
    .ab-faq summary::-webkit-details-marker { display: none; }
    .ab-faq summary::after { content: "+"; position: absolute; right: 22px; top: 50%; transform: translateY(-50%); font-size: 24px; color: #104041; }
    .ab-faq details[open] summary::after { content: "−"; }
    .ab-faq details[open] { border-color: #104041; }
    .ab-faq .ab-faq-a { padding: 0 22px 20px; }
    .ab-faq .ab-faq-a p { margin: 0; }

    .testimonial-boxarea .list-area .list span { display: inline-block; font-size: 16px; font-weight: 600; line-height: 16px; color: #090B0E; }

    @media (max-width: 991px) {
      .ab-hero { padding: 140px 0 80px; }
      .ab-hero h1 { font-size: 38px; }
      .ab-title { font-size: 32px; }
      .ab-section { padding: 70px 0; }
      .ab-founder { margin-top: 40px; }
    }
    @media (max-width: 575px) {
      .ab-hero h1 { font-size: 31px; }
      .ab-hero p { font-size: 17px; }
      .ab-title { font-size: 27px; }
      .ab-stat .ab-num { font-size: 34px; }
    }
  </style>

  <!--=====  JS SCRIPT LINK =======-->
  <script src="<?= $site ?>assets/js/plugins/jquery-3-6-0.min.js"></script>
</head>

<body class="homepage4-body">

  <?php include_once "includes/header.php" ?>

  <!--===== HERO =======-->
  <section class="ab-hero">
    <div class="container">
      <div class="row">
        <div class="col-lg-10">
          <nav class="ab-breadcrumb" aria-label="Breadcrumb">
            <a href="<?= $site ?>">Home</a> <i class="fa-solid fa-angle-right" style="color:#fff;font-size:12px;"></i> <span>About</span>
          </nav>
          <h1>About NikhilWorks: <em>Websites, SEO &amp; Ads</em> That Grow Your Business</h1>
          <p>NikhilWorks is a digital studio in New Delhi, founded by Nikhil Gupta in 2022. We build websites and mobile apps, then help people find them through SEO, Google Ads and Meta Ads, for businesses across India, Dubai, the UK and the USA.</p>
          <ul class="ab-facts">
            <li><i class="fa-solid fa-calendar-check"></i>Since August 2022</li>
            <li><i class="fa-solid fa-location-dot"></i>Karampura, New Delhi</li>
            <li><i class="fa-solid fa-star"></i><?= $aboutAvgRating ?> on Google from <?= $aboutReviewCount ?> reviews</li>
            <li><i class="fa-solid fa-earth-asia"></i>India, UAE, UK &amp; USA</li>
          </ul>
          <div class="ab-btns">
            <a href="<?= $site ?>contact/" class="header-btn9">Book a Free Consultation <i class="fa-solid fa-arrow-right"></i></a>
            <a href="https://wa.me/918368552640" class="ab-btn-ghost" target="_blank" rel="noopener">Chat on WhatsApp <i class="fa-brands fa-whatsapp"></i></a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!--===== STATS =======-->
  <div class="container">
    <div class="ab-stats">
      <div class="row">
        <div class="col-6 col-lg-3">
          <div class="ab-stat">
            <div class="ab-num"><span class="counter" data-count="<?= (int) $aboutProjects ?>"><?= (int) $aboutProjects ?>+</span></div>
            <p>Projects delivered</p>
          </div>
        </div>
        <div class="col-6 col-lg-3">
          <div class="ab-stat">
            <div class="ab-num"><span class="counter" data-count="<?= (int) $aboutYears ?>"><?= (int) $aboutYears ?>+</span></div>
            <p>Years in business</p>
          </div>
        </div>
        <div class="col-6 col-lg-3">
          <div class="ab-stat">
            <div class="ab-num"><span class="counter" data-count="20">20+</span></div>
            <p>Happy clients</p>
          </div>
        </div>
        <div class="col-6 col-lg-3">
          <div class="ab-stat">
            <div class="ab-num"><?= $aboutAvgRating ?><i class="fa-solid fa-star" style="font-size:26px;margin-left:6px;"></i></div>
            <p>Rating from <?= $aboutReviewCount ?> Google reviews</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!--===== WHO WE ARE =======-->
  <section class="ab-section" id="who-we-are">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-7" data-aos="fade-up">
          <span class="ab-eyebrow">Who we are</span>
          <h2 class="ab-title">A web development &amp; digital marketing partner that thinks about your business first</h2>
          <p class="ab-lead">Most businesses don't need "just a website". They need more enquiries, more sales and a brand people trust online. That is what NikhilWorks is built for.</p>
          <p>NikhilWorks started in August 2022 when Nikhil Gupta moved from years of studying Political Science, Economics and International Relations (including UPSC preparation) into web development. That background still shapes how we work: before writing any code, we look at your market, your competitors and what your customers search for.</p>
          <p>Today we design and build websites, e-commerce stores and mobile apps, and we grow them with SEO, Google Ads and Meta Ads. You get one team for the whole journey, from the first idea to more customers.</p>

          <div class="ab-point">
            <div class="ab-ico"><i class="fa-solid fa-laptop-code"></i></div>
            <div>
              <h3>Full-stack development</h3>
              <p>PHP, Laravel, MySQL, MERN stack, WordPress and custom web apps that are fast, secure and easy to manage. <a href="<?= $site ?>service/website-design-development/">See website development</a></p>
            </div>
          </div>
          <div class="ab-point">
            <div class="ab-ico"><i class="fa-solid fa-chart-line"></i></div>
            <div>
              <h3>SEO &amp; paid ads</h3>
              <p>Technical SEO, on-page optimisation, content strategy, and Google &amp; Meta ad campaigns focused on real leads. <a href="<?= $site ?>seo-services-india/">See SEO services</a></p>
            </div>
          </div>
          <div class="ab-point">
            <div class="ab-ico"><i class="fa-solid fa-chess-knight"></i></div>
            <div>
              <h3>Business-first thinking</h3>
              <p>Every project is planned around your goals, your market and your budget, not around a template.</p>
            </div>
          </div>
        </div>

        <div class="col-lg-5" data-aos="fade-up" data-aos-delay="150">
          <div class="ab-founder">
            <?php if ($aboutFounderPhoto): ?>
              <img src="<?= $aboutFounderPhoto ?>" alt="Nikhil Gupta, founder of NikhilWorks" class="ab-founder-photo" width="150" height="150" loading="lazy">
            <?php else: ?>
              <div class="ab-monogram" aria-hidden="true">NG</div>
            <?php endif; ?>
            <h3>Nikhil Gupta</h3>
            <p class="ab-role">Founder, Web Developer &amp; SEO Specialist</p>
            <ul>
              <li><i class="fa-solid fa-graduation-cap"></i> MA Political Science, University of Delhi</li>
              <li><i class="fa-solid fa-laptop"></i> MCA (pursuing), IGNOU</li>
              <li><i class="fa-solid fa-code"></i> Building websites since August 2022</li>
              <li><i class="fa-solid fa-location-dot"></i> Karampura, New Delhi 110015</li>
              <li><i class="fa-regular fa-clock"></i> Mon to Sat, 10:00 AM to 7:00 PM IST</li>
            </ul>
            <div class="ab-social">
              <a href="https://www.linkedin.com/in/nikhil-gupta-b30627327/" target="_blank" rel="noopener" aria-label="Nikhil Gupta on LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
              <a href="https://github.com/nikhilgupta-9" target="_blank" rel="noopener" aria-label="Nikhil Gupta on GitHub"><i class="fa-brands fa-github"></i></a>
              <a href="https://www.instagram.com/nikhil_gupta_998/" target="_blank" rel="noopener" aria-label="Nikhil Gupta on Instagram"><i class="fa-brands fa-instagram"></i></a>
              <a href="https://x.com/Nikhil_Works" target="_blank" rel="noopener" aria-label="NikhilWorks on X"><i class="fa-brands fa-x-twitter"></i></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!--===== WHAT WE DO =======-->
  <section class="ab-section ab-tint" id="services">
    <div class="container">
      <div class="row">
        <div class="col-lg-8 m-auto text-center" data-aos="fade-up">
          <span class="ab-eyebrow">What we do</span>
          <h2 class="ab-title">Our services</h2>
          <p class="ab-lead">Everything a growing business needs to win customers online, under one roof.</p>
        </div>
      </div>
      <div class="row g-4 mt-2">
        <?php foreach ($aboutServices as $i => $svc): ?>
          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 100 ?>">
            <div class="ab-card">
              <div class="ab-ico"><i class="fa-solid <?= $svc['icon'] ?>"></i></div>
              <h3><a href="<?= $site . $svc['url'] ?>"><?= $svc['title'] ?></a></h3>
              <p><?= $svc['text'] ?></p>
              <a href="<?= $site . $svc['url'] ?>" class="ab-more" aria-label="Learn more about <?= htmlspecialchars($svc['title']) ?>">Learn more <i class="fa-solid fa-arrow-right"></i></a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="text-center mt-5">
        <a href="<?= $site ?>services/" class="header-btn9">View All Services <i class="fa-solid fa-arrow-right"></i></a>
      </div>
    </div>
  </section>

  <!--===== HOW WE WORK =======-->
  <section class="ab-section" id="process">
    <div class="container">
      <div class="row">
        <div class="col-lg-8 m-auto text-center" data-aos="fade-up">
          <span class="ab-eyebrow">How we work</span>
          <h2 class="ab-title">A simple, transparent process</h2>
          <p class="ab-lead">You always know what is happening, what it costs and what comes next.</p>
        </div>
      </div>
      <div class="row g-4 mt-2">
        <div class="col-lg-3 col-md-6" data-aos="fade-up">
          <div class="ab-step">
            <span class="ab-step-no">01</span>
            <i class="fa-solid fa-comments"></i>
            <h3>Free discovery call</h3>
            <p>We learn about your business, goals, customers and what you need from your website or campaign.</p>
          </div>
        </div>
        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
          <div class="ab-step">
            <span class="ab-step-no">02</span>
            <i class="fa-solid fa-pen-ruler"></i>
            <h3>Clear plan &amp; price</h3>
            <p>You get a written roadmap with design approach, technology, timeline and pricing. No hidden costs.</p>
          </div>
        </div>
        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
          <div class="ab-step">
            <span class="ab-step-no">03</span>
            <i class="fa-solid fa-code"></i>
            <h3>Design &amp; development</h3>
            <p>Clean design, solid code and an SEO-friendly structure, with regular progress updates along the way.</p>
          </div>
        </div>
        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
          <div class="ab-step">
            <span class="ab-step-no">04</span>
            <i class="fa-solid fa-rocket"></i>
            <h3>Launch, grow &amp; support</h3>
            <p>Testing, a smooth launch, SEO and ads to bring visitors, and support after go-live to keep things running.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!--===== WHY CHOOSE US =======-->
  <section class="ab-section ab-tint" id="why-choose-us">
    <div class="container">
      <div class="row">
        <div class="col-lg-8 m-auto text-center" data-aos="fade-up">
          <span class="ab-eyebrow">Why NikhilWorks</span>
          <h2 class="ab-title">Why businesses choose us</h2>
        </div>
      </div>
      <div class="row g-4 mt-2">
        <div class="col-lg-4 col-md-6" data-aos="fade-up">
          <div class="ab-card">
            <div class="ab-ico"><i class="fa-solid fa-user-tie"></i></div>
            <h3>Direct access to the founder</h3>
            <p>You talk to Nikhil directly, on call or WhatsApp, so decisions are quick and nothing gets lost in a chain of managers.</p>
          </div>
        </div>
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
          <div class="ab-card">
            <div class="ab-ico"><i class="fa-solid fa-file-invoice"></i></div>
            <h3>Transparent pricing</h3>
            <p>Scope and price are agreed in writing before work starts. See our <a href="<?= $site ?>pricing/">pricing plans</a> for typical packages.</p>
          </div>
        </div>
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
          <div class="ab-card">
            <div class="ab-ico"><i class="fa-solid fa-magnifying-glass"></i></div>
            <h3>SEO built in from day one</h3>
            <p>Every site is built with clean code, fast loading and a search-friendly structure, so it is ready to rank from launch.</p>
          </div>
        </div>
        <div class="col-lg-4 col-md-6" data-aos="fade-up">
          <div class="ab-card">
            <div class="ab-ico"><i class="fa-solid fa-chart-pie"></i></div>
            <h3>Focus on results</h3>
            <p>We plan around what matters to you, more calls, leads and sales, and use your market and competitors as the starting point.</p>
          </div>
        </div>
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
          <div class="ab-card">
            <div class="ab-ico"><i class="fa-solid fa-layer-group"></i></div>
            <h3>One team, end to end</h3>
            <p>Website, app, SEO and ads from the same team, so your brand, tracking and message stay consistent everywhere.</p>
          </div>
        </div>
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
          <div class="ab-card">
            <div class="ab-ico"><i class="fa-solid fa-headset"></i></div>
            <h3>Support after launch</h3>
            <p>Updates, fixes and <a href="<?= $site ?>service/website-maintenance-support/">website maintenance</a> after go-live, so your site keeps performing.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!--===== FOUNDER JOURNEY + TECH =======-->
  <section class="ab-section" id="journey">
    <div class="container">
      <div class="row g-5">
        <div class="col-lg-6" data-aos="fade-up">
          <span class="ab-eyebrow">Founder's journey</span>
          <h2 class="ab-title">From UPSC aspirant to web developer</h2>
          <p>An unusual path, and the reason NikhilWorks looks at the business behind every website.</p>
          <ol class="ab-timeline mt-4">
            <li>
              <span class="ab-when">BA &amp; MA</span>
              <h3>Political Science, University of Delhi</h3>
              <p>BA (Hons) at Zakir Husain Delhi College and MA from the University of Delhi, with years of debate and research.</p>
            </li>
            <li>
              <span class="ab-when">2019 to 2022</span>
              <h3>UPSC preparation</h3>
              <p>Deep study of economics, international relations and current affairs, and how they shape markets and businesses.</p>
            </li>
            <li>
              <span class="ab-when">August 2022</span>
              <h3>NikhilWorks begins</h3>
              <p>Started building websites professionally with PHP and WordPress, then grew into apps, SEO and paid ads.</p>
            </li>
            <li>
              <span class="ab-when">2024 to now</span>
              <h3>MCA at IGNOU</h3>
              <p>Pursuing a Master of Computer Applications while working on live client projects every day.</p>
            </li>
          </ol>
        </div>
        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="150">
          <span class="ab-eyebrow">Tools we use</span>
          <h2 class="ab-title">Technologies &amp; platforms</h2>
          <p>We pick the right tool for your project, not the one we happen to like.</p>
          <div class="ab-chip-group mt-4">
            <h3>Websites &amp; apps</h3>
            <ul class="ab-chips">
              <li>HTML5 &amp; CSS3</li><li>Bootstrap</li><li>JavaScript</li><li>React.js</li><li>React Native</li><li>Node.js &amp; Express</li><li>PHP</li><li>Laravel</li><li>CodeIgniter</li><li>WordPress</li><li>MySQL</li><li>MongoDB</li>
            </ul>
          </div>
          <div class="ab-chip-group mt-4">
            <h3>Marketing &amp; growth</h3>
            <ul class="ab-chips">
              <li>Technical SEO</li><li>Local SEO</li><li>Google Ads</li><li>Meta Ads</li><li>Google Search Console</li><li>Google Analytics</li><li>Content strategy</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!--===== TESTIMONIAL AREA STARTS =======-->
  <div class="testimonial1-section-area sp1 bg2">
    <div class="container">
      <div class="row">
        <div class="col-lg-12 m-auto">
          <div class="testimonial-header heading2 text-center">
            <img src="<?=$site?>assets/img/elements/elements13.png" alt="" class="star2 keyframe5">
            <img src="<?=$site?>assets/img/elements/elements13.png" alt="" class="star3 keyframe5">
            <h5>Client reviews</h5>
            <h2>What our clients say <br class="d-md-block d-none"> on Google</h2>
            <p>Rated <?= $aboutAvgRating ?> out of 5 from <?= $aboutReviewCount ?> Google reviews. Here are a few <br class="d-md-block d-none"> businesses we have built websites for.</p>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-8 m-auto">
          <div class="testimonials-slider-area owl-carousel">
            <div class="testimonial-boxarea">
              <div class="row">
                <div class="col-lg-5">
                  <div class="pera">
                    <p>"NikhilWorks built my business website <a href="https://bestok.in/" target="_blank" rel="noopener">Bestok</a> and handled everything from design to SEO. Very professional and supportive throughout the process. Highly recommended!"</p>
                    <div class="space100"></div>
                    <div class="space30"></div>
                    <div class="list-area">
                      <div class="list">
                        <ul>
                          <li><i class="fa-solid fa-star"></i></li>
                          <li><i class="fa-solid fa-star"></i></li>
                          <li><i class="fa-solid fa-star"></i></li>
                          <li><i class="fa-solid fa-star"></i></li>
                          <li><i class="fa-solid fa-star"></i></li>
                        </ul>
                        <span class="fw-bold">Priya (Noida)</span>
                      </div>
                      <img src="<?=$site?>assets/img/icons/google.svg" alt="Google review">
                    </div>
                  </div>
                </div>
                <div class="col-lg-7">
                  <div class="images">
                    <img src="<?=$site?>assets/img/all-images/testimonials-img4.jpg" alt="Client project built by NikhilWorks" loading="lazy">
                  </div>
                </div>
              </div>
            </div>


            <div class="testimonial-boxarea">
              <div class="row">
                <div class="col-lg-5">
                  <div class="pera">
                    <p>"Sameer here from Saharanpur. NikhilWorks made my business visible online. I got more customers after the website <a href="https://earnova.co.in/" target="_blank" rel="noopener">Earnova</a> launch. SEO work is also great!"</p>
                    <div class="space100"></div>
                    <div class="space30"></div>
                    <div class="list-area">
                      <div class="list">
                        <ul>
                          <li><i class="fa-solid fa-star"></i></li>
                          <li><i class="fa-solid fa-star"></i></li>
                          <li><i class="fa-solid fa-star"></i></li>
                          <li><i class="fa-solid fa-star"></i></li>
                          <li><i class="fa-solid fa-star"></i></li>
                        </ul>
                        <span class="fw-bold">Sameer Gaur (Saharanpur)</span>
                      </div>
                      <img src="<?=$site?>assets/img/icons/google.svg" alt="Google review">
                    </div>
                  </div>
                </div>
                <div class="col-lg-7">
                  <div class="images">
                    <img src="<?=$site?>assets/img/all-images/testimonials-img3.jpg" alt="Client project built by NikhilWorks" loading="lazy">
                  </div>
                </div>
              </div>
            </div>

            <div class="testimonial-boxarea">
              <div class="row">
                <div class="col-lg-5">
                  <div class="pera">
                    <p>"Rohit Kumar here from Delhi. Nikhil helped me design a custom Dashboard website <a href="https://marketmindinsight.com/" target="_blank" rel="noopener">Market Mind Insight</a> and guided me in digital marketing. Excellent communication and support!"</p>
                    <div class="space100"></div>
                    <div class="space30"></div>
                    <div class="list-area">
                      <div class="list">
                        <ul>
                          <li><i class="fa-solid fa-star"></i></li>
                          <li><i class="fa-solid fa-star"></i></li>
                          <li><i class="fa-solid fa-star"></i></li>
                          <li><i class="fa-solid fa-star"></i></li>
                          <li><i class="fa-solid fa-star"></i></li>
                        </ul>
                        <span class="fw-bold">Rohit Kumar (Karampura, Delhi)</span>
                      </div>
                      <img src="<?=$site?>assets/img/icons/google.svg" alt="Google review">
                    </div>
                  </div>
                </div>
                <div class="col-lg-7">
                  <div class="images">
                    <img src="<?=$site?>assets/img/all-images/testimonials-img6.jpg" alt="Client project built by NikhilWorks" loading="lazy">
                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
      <div class="ab-proof" data-aos="fade-up">
        <a href="<?= $site ?>testimonials/"><i class="fa-solid fa-star"></i> Read all <?= $aboutReviewCount ?> reviews</a>
        <a href="<?= $site ?>portfolio/"><i class="fa-solid fa-briefcase"></i> See our portfolio</a>
        <a href="<?= $site ?>case-studies/"><i class="fa-solid fa-chart-line"></i> Read case studies</a>
      </div>
    </div>
  </div>
  <!--===== TESTIMONIAL AREA ENDS =======-->

  <!--===== FAQ =======-->
  <section class="ab-section" id="faq">
    <div class="container">
      <div class="row">
        <div class="col-lg-8 m-auto">
          <div class="text-center" data-aos="fade-up">
            <span class="ab-eyebrow">FAQ</span>
            <h2 class="ab-title">Questions about NikhilWorks</h2>
          </div>
          <div class="ab-faq mt-4">
            <?php foreach ($aboutFaqs as $i => $faq): ?>
              <details<?= $i === 0 ? ' open' : '' ?>>
                <summary><?= htmlspecialchars($faq['q']) ?></summary>
                <div class="ab-faq-a"><p><?= htmlspecialchars($faq['a']) ?></p></div>
              </details>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!--===== CTA AREA STARTS =======-->
  <div class="cta4-section-area">
    <img src="<?= $site ?>assets/img/bg/cta-bg5.png" alt="" class="cta-bg1 aniamtion-key-2">
    <img src="<?= $site ?>assets/img/bg/cta-bg4.png" alt="" class="cta-bg2 aniamtion-key-1">
    <div class="container">
      <div class="row">
        <div class="col-lg-12 m-auto">
          <div class="cta-header-area text-center sp4 heading2">
            <h2 class="text-anime-style-1 text-light">Ready to grow your business online?</h2>
            <p data-aos="fade-up" data-aos-duration="1000">Tell us about your project. Whether you need a new <strong>website</strong>, an <strong>app</strong>, better <strong>Google rankings</strong> or <strong>ads that bring leads</strong>, the first consultation is free. We work with businesses across India, Dubai, the USA and the UK.</p>
            <div class="btn-area text-center" data-aos="fade-up" data-aos-duration="1200">
              <a href="<?= $site ?>contact/" class="header-btn9"> Get Free Consultation <i class="fa-solid fa-arrow-right"></i></a>
              <a href="https://wa.me/918368552640" class="header-btn11 ml-3" target="_blank" rel="noopener"> WhatsApp Now <i class="fa-brands fa-whatsapp"></i></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--===== CTA AREA ENDS =======-->

  <?php include_once "includes/footer.php" ?>

  <!-- Counter Animation Script -->
  <script>
    $(document).ready(function() {
      $('.counter').each(function() {
        const targetCount = parseInt($(this).attr('data-count') || $(this).text(), 10) || 0;
        $(this).prop('Counter', 0).animate({
          Counter: targetCount
        }, {
          duration: 2000,
          easing: 'swing',
          step: function(now) {
            $(this).text(Math.ceil(now) + '+');
          }
        });
      });
    });
  </script>

</body>

</html>
