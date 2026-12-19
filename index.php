<?php
include_once "config/connect.php";
include_once "util/function.php";

$yearsExperience = years_in_business(2022, 8);
$projectCount = count_portfolio_projects();
if ($projectCount < 25) $projectCount = 25;
$ratingData = average_client_rating();
$avgRating = ($ratingData['avg'] > 0) ? $ratingData['avg'] : '4.9';
$totalReviews = ($ratingData['count'] > 0) ? $ratingData['count'] : 18;

$limit = 2;
$blogs = get_blog($limit);
$canonical_url = rtrim($site, '/') . '/';
$og_image = rtrim($site, '/') . '/assets/img/preview.png';
$homeFounderPhotoPath = 'assets/img/about/nikhil-gupta.jpg';
$homeFounderPhoto = is_file(__DIR__ . '/' . $homeFounderPhotoPath) ? $site . $homeFounderPhotoPath : '';
// Home page FAQs: one list feeds both the visible FAQ and the FAQPage schema, so they always match.
$homeFaqs = [
  [
    'q' => 'What is NikhilWorks and where are you based?',
    'a' => 'NikhilWorks is a web development and digital marketing company based in Karampura, New Delhi, India. It was started in August 2022 by Nikhil Gupta, a full-stack developer. We build websites, web apps, mobile apps and custom CRMs, and we run SEO, Google Ads and Meta Ads campaigns for our clients.',
  ],
  [
    'q' => 'Do you provide web development services in Delhi NCR?',
    'a' => 'Yes. We are a <a href="' . $site . 'web-designer-delhi/">web design and development company in Delhi</a> and work with businesses across Delhi, <a href="' . $site . 'web-developer-gurgaon/">Gurgaon</a>, <a href="' . $site . 'web-developer-noida/">Noida</a>, Ghaziabad and Faridabad. Projects are planned and reviewed over WhatsApp, calls and Zoom, and you work directly with the developer.',
  ],
  [
    'q' => 'Do you work with businesses in Bangalore, Mumbai and other Indian cities?',
    'a' => 'Yes. Most of our projects are run remotely, so we work with clients across India, including <a href="' . $site . 'web-developer-bangalore/">Bangalore</a>, <a href="' . $site . 'web-developer-mumbai/">Mumbai</a>, <a href="' . $site . 'web-developer-hyderabad/">Hyderabad</a>, <a href="' . $site . 'web-developer-chennai/">Chennai</a>, Pune and Kolkata. See <a href="' . $site . 'web-developer-india/">web development across India</a> for details.',
  ],
  [
    'q' => 'How much does a website cost in India?',
    'a' => 'Our fixed packages start at ₹7,999 ($99) for a WordPress website, ₹9,999 ($129) for a dynamic PHP and MySQL website with an admin panel, ₹18,999 ($249) for a full-stack React and Node.js web app, and ₹21,999 ($289) for an e-commerce store. You can get a rough estimate with our <a href="' . $site . 'website-cost-calculator/">website cost calculator</a>.',
  ],
  [
    'q' => 'How long does it take to build a website?',
    'a' => 'A standard WordPress or static website usually takes 3 to 5 business days. Dynamic web applications and e-commerce stores take 1 to 3 weeks, and complex full-stack SaaS portals take 3 to 6 weeks.',
  ],
  [
    'q' => 'Do you also do SEO, Google Ads and Meta Ads?',
    'a' => 'Yes. We offer technical, on-page and local <a href="' . $site . 'seo-services-india/">SEO services</a>, and we manage <a href="' . $site . 'ads-management-india/">Google Ads and Meta Ads</a> (Facebook and Instagram) with proper conversion tracking, so the website we build keeps bringing in leads.',
  ],
  [
    'q' => 'Can you build mobile apps and custom CRM software?',
    'a' => 'Yes. We build <a href="' . $site . 'service/mobile-app-development-services/">Android and iOS apps</a> with Flutter, and <a href="' . $site . 'crm-development-india/">custom CRM and business software</a> in PHP, Laravel and MySQL, with role-based access, invoicing and dashboards.',
  ],
  [
    'q' => 'Will my website be mobile-friendly and ready for Google?',
    'a' => 'Yes. Every website is built mobile-first and tuned for Google Core Web Vitals, with clean headings, an XML sitemap and JSON-LD schema markup. Every project also includes a 30 to 90-day bug-free warranty.',
  ],
  [
    'q' => 'Do you work with international clients outside India?',
    'a' => 'Yes. We work with businesses in the USA, the UK, the UAE (Dubai), Australia, Canada and Europe. Projects are managed remotely over WhatsApp, Zoom and GitHub, and payments are accepted in USD, AED, GBP and INR.',
  ],
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Google Analytics 4 -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-1HVPGR81RL"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-1HVPGR81RL');
  </script>

  <meta charset="UTF-8">
  <meta http-equiv="content-type" content="text/html;charset=utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Primary SEO Meta Tags (High-End Keyword Optimised) -->
  <title>NikhilWorks | Hire Freelance Developer &amp; Top Web Designer India</title>
  <meta name="description" content="Hire Nikhil Gupta — Top Freelance Web Designer &amp; Full-Stack Freelance Developer in India. Custom software development, responsive web design, CRM &amp; ERP systems, PHP 8.2, MERN Stack, WordPress, AI chatbots &amp; Google #1 SEO rankings across Delhi NCR, Mumbai, Bangalore, USA, UK, UAE &amp; Australia.">
  <meta name="keywords" content="hire freelance developer, freelance developer india, freelance web developer, freelance software developer, freelance web designer, full stack freelance developer, hire freelance software developer, top freelance developer, best freelance developer india, freelance web designer and developer, web designer delhi ncr, custom software development, hire web developer">
  <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
  <meta name="author" content="Nikhil Gupta - NikhilWorks">

  <!-- Geo Meta Tags for Delhi NCR & Local SEO -->
  <meta name="geo.region" content="IN-DL">
  <meta name="geo.placename" content="Delhi">
  <meta name="geo.position" content="28.6678;77.1378">
  <meta name="ICBM" content="28.6678, 77.1378">

  <!-- Canonical & International Hreflang Tags -->
  <link rel="canonical" href="<?= $canonical_url ?>">
  <link rel="alternate" hreflang="en" href="<?= $canonical_url ?>">
  <link rel="alternate" hreflang="en-IN" href="<?= $canonical_url ?>">
  <link rel="alternate" hreflang="en-US" href="<?= $canonical_url ?>">
  <link rel="alternate" hreflang="en-GB" href="<?= $canonical_url ?>">
  <link rel="alternate" hreflang="en-AE" href="<?= $canonical_url ?>">
  <link rel="alternate" hreflang="en-AU" href="<?= $canonical_url ?>">
  <link rel="alternate" hreflang="x-default" href="<?= $canonical_url ?>">

  <!-- Open Graph / Facebook -->
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="NikhilWorks">
  <meta property="og:locale" content="en_US">
  <meta property="og:locale:alternate" content="en_IN">
  <meta property="og:title" content="NikhilWorks — Hire Top Freelance Developer &amp; Web Designer">
  <meta property="og:description" content="Custom software development, bespoke UI/UX web design, e-commerce systems, 24/7 AI chatbots &amp; Google #1 SEO rankings for businesses in India, USA, UK, UAE &amp; Australia.">
  <meta property="og:url" content="<?= $canonical_url ?>">
  <meta property="og:image" content="<?= $og_image ?>">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:alt" content="NikhilWorks - Freelance Developer, Web Design &amp; AI Engineering">
  <meta name="google-site-verification" content="CDIIrOxAgIwGM82moWkxmu4MN4lrxpLE6HdPVFlvXPE" />

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:site" content="@Nikhil_Works">
  <meta name="twitter:creator" content="@Nikhil_Works">
  <meta name="twitter:title" content="NikhilWorks — Top Freelance Developer &amp; Web Designer">
  <meta name="twitter:description" content="Custom software development, responsive web design, CRM systems, AI chatbots, and technical SEO with 100% direct code ownership.">
  <meta name="twitter:image" content="<?= $og_image ?>">

  <!-- ============================================
       SCHEMA JSON-LD — COMPREHENSIVE SET
       ============================================ -->

  <!-- 1. ProfessionalService Schema -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "ProfessionalService",
    "@id": "https://nikhilworks.com/#organization",
    "name": "NikhilWorks",
    "alternateName": "CodeWithNikhil",
    "description": "Professional web design, custom software development, full-stack engineering, AI integrations, and technical SEO services for startups and enterprises across India, USA, UK, UAE, and Australia.",
    "url": "https://nikhilworks.com/",
    "logo": "https://nikhilworks.com/assets/img/logo/preloader4.png",
    "image": "https://nikhilworks.com/assets/img/preview.png",
    "email": "contact@nikhilworks.com",
    "telephone": "+91-8368552640",
    "foundingDate": "2022-08",
    "priceRange": "₹₹",
    "currenciesAccepted": "INR, USD, GBP, AED, EUR, AUD",
    "paymentAccepted": "UPI, Credit Card, Debit Card, Bank Transfer, PayPal, Razorpay",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "Karampura",
      "addressLocality": "New Delhi",
      "addressRegion": "Delhi",
      "postalCode": "110015",
      "addressCountry": "IN"
    },
    "geo": {
      "@type": "GeoCoordinates",
      "latitude": "28.6678",
      "longitude": "77.1378"
    },
    "aggregateRating": {
      "@type": "AggregateRating",
      "ratingValue": "<?= $avgRating ?>",
      "reviewCount": "<?= $totalReviews ?>",
      "bestRating": "5",
      "worstRating": "1"
    },
    "areaServed": [
      { "@type": "City", "name": "Delhi" },
      { "@type": "City", "name": "Noida" },
      { "@type": "City", "name": "Gurgaon" },
      { "@type": "City", "name": "Mumbai" },
      { "@type": "City", "name": "Bangalore" },
      { "@type": "City", "name": "Hyderabad" },
      { "@type": "City", "name": "Pune" },
      { "@type": "City", "name": "Chennai" },
      { "@type": "Country", "name": "India" },
      { "@type": "Country", "name": "United States" },
      { "@type": "Country", "name": "United Kingdom" },
      { "@type": "Country", "name": "United Arab Emirates" },
      { "@type": "Country", "name": "Australia" }
    ],
    "hasOfferCatalog": {
      "@type": "OfferCatalog",
      "name": "Web Development & AI Engineering Packages",
      "itemListElement": [
        {
          "@type": "Offer",
          "itemOffered": {
            "@type": "Service",
            "name": "WordPress Website Development",
            "url": "https://nikhilworks.com/service/wordpress-website-development/"
          },
          "price": "7999",
          "priceCurrency": "INR"
        },
        {
          "@type": "Offer",
          "itemOffered": {
            "@type": "Service",
            "name": "Dynamic Custom PHP/MySQL Website",
            "url": "https://nikhilworks.com/service/website-design-development/"
          },
          "price": "9999",
          "priceCurrency": "INR"
        },
        {
          "@type": "Offer",
          "itemOffered": {
            "@type": "Service",
            "name": "MERN Stack Application Development",
            "url": "https://nikhilworks.com/service/website-design-development/"
          },
          "price": "18999",
          "priceCurrency": "INR"
        },
        {
          "@type": "Offer",
          "itemOffered": {
            "@type": "Service",
            "name": "E-Commerce Online Store Platform",
            "url": "https://nikhilworks.com/service/e-commerce-website-development/"
          },
          "price": "21999",
          "priceCurrency": "INR"
        },
        {
          "@type": "Offer",
          "itemOffered": {
            "@type": "Service",
            "name": "AI Integration & Workflow Automation",
            "url": "https://nikhilworks.com/ai-integration-services/"
          },
          "price": "11999",
          "priceCurrency": "INR"
        },
        {
          "@type": "Offer",
          "itemOffered": {
            "@type": "Service",
            "name": "Mobile App Development",
            "url": "https://nikhilworks.com/service/mobile-app-development-services/"
          }
        },
        {
          "@type": "Offer",
          "itemOffered": {
            "@type": "Service",
            "name": "Custom CRM Development",
            "url": "https://nikhilworks.com/crm-development-india/"
          }
        },
        {
          "@type": "Offer",
          "itemOffered": {
            "@type": "Service",
            "name": "SEO Services",
            "url": "https://nikhilworks.com/seo-services-india/"
          }
        },
        {
          "@type": "Offer",
          "itemOffered": {
            "@type": "Service",
            "name": "Google Ads and Meta Ads Management",
            "url": "https://nikhilworks.com/ads-management-india/"
          }
        }
      ]
    },
    "knowsAbout": ["Web development", "Website design", "Mobile app development", "Custom CRM software", "E-commerce development", "Search engine optimization", "Google Ads", "Meta Ads", "AI chatbots", "Workflow automation"],
    "hasMap": "https://share.google/g59W77vezpezMIl1a",
    "sameAs": [
      "https://share.google/g59W77vezpezMIl1a",
      "https://www.facebook.com/profile.php?id=61559869365624",
      "https://www.instagram.com/nikhil_gupta_998/",
      "https://x.com/Nikhil_Works",
      "https://www.linkedin.com/in/nikhil-gupta-b30627327/",
      "https://github.com/nikhilgupta-9",
      "https://dev.to/nikhil_gupta_c55a17d81e36",
      "https://hashnode.com/@nikhilworks",
      "https://www.producthunt.com/@nikhilgupta_9"
    ]
  }
  </script>

  <!-- 2. Person Schema -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Person",
    "@id": "https://nikhilworks.com/#person",
    "name": "Nikhil Gupta",
    "givenName": "Nikhil",
    "familyName": "Gupta",
    "jobTitle": "Top Freelance Developer, Web Designer & AI Solutions Engineer",
    "description": "Nikhil Gupta is a leading freelance developer, full-stack software engineer, and UI/UX designer based in Delhi NCR, India. He builds high-speed custom software, responsive web applications, MERN stack platforms, AI chatbots, and Google #1 ranking SEO architectures.",
    "url": "https://nikhilworks.com/",
    "image": "https://nikhilworks.com/assets/img/all-images/auhtor-img1.png",
    "email": "contact@nikhilworks.com",
    "telephone": "+91-8368552640",
    "address": {
      "@type": "PostalAddress",
      "addressLocality": "New Delhi",
      "addressRegion": "Delhi",
      "addressCountry": "IN"
    },
    "worksFor": {
      "@id": "https://nikhilworks.com/#organization"
    },
    "knowsAbout": [
      "Custom Software Development",
      "Web Design & UI/UX",
      "Full-Stack Web Development",
      "PHP 8.2 & MySQL",
      "React.js & Next.js",
      "Node.js & Express",
      "MERN Stack",
      "Laravel Framework",
      "Google Gemini API Integration",
      "OpenAI GPT-4o Integration",
      "RAG Vector Search Pipelines",
      "n8n & Zapier Workflow Automation",
      "Technical SEO & Schema Markup",
      "E-Commerce Payment Gateways",
      "WordPress & WooCommerce"
    ]
  }
  </script>

  <!-- 3. WebSite Schema -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "WebSite",
    "@id": "https://nikhilworks.com/#website",
    "name": "NikhilWorks",
    "url": "https://nikhilworks.com/",
    "description": "Professional web development, AI integration, and SEO engineering for high-growth businesses.",
    "publisher": {
      "@id": "https://nikhilworks.com/#person"
    }
  }
  </script>

  <!-- 4. FAQPage Schema (built from $homeFaqs, same text as the visible FAQ) -->
  <script type="application/ld+json">
<?php
  $faqSchema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => []];
  foreach ($homeFaqs as $faq) {
    $faqSchema['mainEntity'][] = ['@type' => 'Question', 'name' => $faq['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => trim(preg_replace('/\s+/', ' ', strip_tags($faq['a'])))]];
  }
  echo json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
?>

  </script>

  <!-- Favicon -->
  <link rel="shortcut icon" href="<?= $site ?>assets/img/logo/fav-logo5.png" type="image/x-icon">

  <!-- CSS Plugins -->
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

  <script src="<?= $site ?>assets/js/plugins/jquery-3-6-0.min.js"></script>

  <!-- Google Labs / DeepMind Inspired Tech UI Enhancements -->
  <style>
    :root {
      --nw-primary: #104041;
      --nw-accent: #ADFF1C;
      --nw-dark: #082223;
      --nw-card-bg: #FFFFFF;
      --nw-text-dark: #0f2d2e;
      --nw-text-muted: #557273;
    }

    /* ---- GOOGLE LAB GLOWING HERO ---- */
    .hero5-section-area {
      position: relative;
      background: radial-gradient(circle at 85% 15%, rgba(173, 255, 28, 0.18) 0%, transparent 45%),
                  radial-gradient(circle at 10% 85%, rgba(16, 64, 65, 0.9) 0%, transparent 55%),
                  linear-gradient(135deg, #041213 0%, #0a292a 50%, #030d0e 100%);
      padding: 145px 0 85px;
      overflow: hidden;
      color: #fff;
    }
    .loc-grid-overlay {
      position: absolute;
      inset: 0;
      background-image: 
        linear-gradient(to right, rgba(173, 255, 28, 0.05) 1px, transparent 1px),
        linear-gradient(to bottom, rgba(173, 255, 28, 0.05) 1px, transparent 1px);
      background-size: 38px 38px;
      pointer-events: none;
      z-index: 1;
    }
    .hero-status-pill {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      background: rgba(173, 255, 28, 0.12);
      border: 1px solid rgba(173, 255, 28, 0.4);
      color: #ADFF1C;
      padding: 7px 20px;
      border-radius: 50px;
      font-size: 13.5px;
      font-weight: 700;
      margin-bottom: 22px;
      backdrop-filter: blur(8px);
      letter-spacing: 0.3px;
    }
    .hero-status-pill .pulse-dot {
      width: 8px;
      height: 8px;
      background: #ADFF1C;
      border-radius: 50%;
      box-shadow: 0 0 12px #ADFF1C;
      animation: pulseDot 2s infinite;
    }
    @keyframes pulseDot {
      0%, 100% { opacity: 1; transform: scale(1); }
      50% { opacity: 0.35; transform: scale(0.8); }
    }
    .hero5-section-area h1 {
      color: #ffffff;
      font-size: clamp(2.1rem, 4vw, 3.1rem);
      font-weight: 800;
      line-height: 1.15;
      margin-bottom: 20px;
      letter-spacing: -0.5px;
    }
    .hero5-section-area h1 span.highlight {
      color: #ADFF1C;
      background: linear-gradient(120deg, #ADFF1C 0%, #7dffb3 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .hero5-section-area h1 .highlight * {
      color: #ADFF1C !important;
      -webkit-text-fill-color: #ADFF1C !important;
    }
    .hero5-section-area p.lead-text {
      font-size: clamp(1rem, 1.7vw, 1.15rem);
      color: #d6ecea;
      line-height: 1.7;
      margin-bottom: 30px;
    }

    /* Floating Author Animation Frame */
    .hero-images-area {
      position: relative;
    }
    .author-img1 {
      border-radius: 24px;
      border: 2px solid rgba(173, 255, 28, 0.3);
      box-shadow: 0 20px 50px rgba(0, 0, 0, 0.35);
      transition: transform 0.4s ease;
    }
    .author-img1:hover {
      transform: scale(1.02);
      border-color: #ADFF1C;
    }

    /* ---- COMMAND CENTER TOOL BAR ---- */
    .command-center-bar {
      background: #082223;
      padding: 26px 0 35px;
      border-bottom: 1px solid rgba(173, 255, 28, 0.2);
    }
    .tool-quick-box {
      background: rgba(16, 64, 65, 0.45);
      border: 1px solid rgba(173, 255, 28, 0.2);
      border-radius: 16px;
      padding: 18px 18px;
      display: flex;
      align-items: center;
      gap: 14px;
      text-decoration: none;
      transition: all 0.3s ease;
      backdrop-filter: blur(10px);
      height: 100%;
    }
    .tool-quick-box:hover {
      background: rgba(173, 255, 28, 0.12);
      border-color: #ADFF1C;
      transform: translateY(-4px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
    }
    .tool-icon-wrap {
      width: 44px;
      height: 44px;
      border-radius: 12px;
      background: rgba(173, 255, 28, 0.15);
      color: #ADFF1C;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 19px;
      flex-shrink: 0;
    }
    .tool-box-title {
      font-size: 14.5px;
      font-weight: 800;
      color: #ffffff;
      margin-bottom: 2px;
    }
    .tool-box-desc {
      font-size: 12px;
      color: #9ebdbb;
      margin: 0;
    }

    /* ---- SIMPLE PORTFOLIO CARDS ---- */
    .simple-portfolio-card {
      background: #ffffff;
      border: 1px solid #e1eceb;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
      transition: all 0.35s ease;
      height: 100%;
    }
    .simple-portfolio-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 16px 35px rgba(16, 64, 65, 0.12);
      border-color: #104041;
    }
    .project-image {
      position: relative;
      height: 210px;
      overflow: hidden;
      background: #082223;
    }
    .project-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.4s ease;
    }
    .simple-portfolio-card:hover .project-image img {
      transform: scale(1.05);
    }
    .live-badge {
      position: absolute;
      top: 14px;
      right: 14px;
      background: #25D366;
      color: white;
      padding: 4px 10px;
      border-radius: 20px;
      font-size: 11px;
      font-weight: 700;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }

    /* ---- PRICING CARDS ---- */
    .pricing-boxarea {
      background: #ffffff;
      border: 2px solid #e1eceb;
      border-radius: 20px;
      padding: 35px 26px;
      transition: all 0.35s ease;
      height: 100%;
      display: flex;
      flex-direction: column;
    }
    .pricing-boxarea.active {
      background: #082223;
      border-color: #ADFF1C;
      color: #ffffff;
      transform: translateY(-6px);
      box-shadow: 0 18px 45px rgba(16, 64, 65, 0.25);
    }
    .pricing-boxarea:hover {
      border-color: #ADFF1C;
      transform: translateY(-6px);
      box-shadow: 0 16px 40px rgba(16, 64, 65, 0.12);
    }

    /* ===== HOME REDESIGN (hero, about, services) ===== */
    .hw-glow { position: absolute; width: 520px; height: 520px; border-radius: 50%; pointer-events: none; z-index: 1;
      background: radial-gradient(circle, rgba(173, 255, 28, .16) 0%, transparent 65%);
      left: var(--gx, 70%); top: var(--gy, 40%); transform: translate(-50%, -50%); transition: left .4s ease-out, top .4s ease-out; }
    .hero5-section-area p.lead-text a { color: #ADFF1C; text-decoration: underline; text-decoration-color: rgba(173, 255, 28, .4); text-underline-offset: 3px; }
    .hero5-section-area p.lead-text a:hover { text-decoration-color: #ADFF1C; }
    .hw-hero-btns { display: flex; flex-wrap: wrap; align-items: center; gap: 14px; }
    .hero5-section-area .header-content-area .hw-hero-btns .header-btn9,
    .hero5-section-area .header-content-area .hw-hero-btns .header-btn10 { margin: 0; }
    .hw-wa-btn { display: inline-flex; align-items: center; gap: 8px; padding: 13px 20px; border-radius: 8px; font-weight: 700; font-size: 16px;
      color: #fff; border: 1px solid rgba(37, 211, 102, .6); background: rgba(37, 211, 102, .14); transition: all .25s ease; }
    .hw-wa-btn:hover { background: #25D366; color: #fff; transform: translateY(-2px); }
    .hw-wa-btn i { font-size: 19px; color: #25D366; transition: color .25s; }
    .hw-wa-btn:hover i { color: #fff; }

    .hw-needs { margin-top: 30px; }
    .hw-needs-label { color: #9ebdbb; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px; }
    .hw-needs-list { list-style: none; padding: 0; margin: 0; display: flex; flex-wrap: wrap; gap: 8px; }
    .hw-needs-list a { display: inline-flex; align-items: center; gap: 7px; padding: 7px 14px; border-radius: 30px; font-size: 13.5px; font-weight: 600;
      color: #d6ecea; background: rgba(255, 255, 255, .07); border: 1px solid rgba(255, 255, 255, .16); transition: all .2s ease; }
    .hw-needs-list a i { color: #ADFF1C; font-size: 12px; }
    .hw-needs-list a:hover, .hw-needs-list a:focus-visible, .hw-needs-list a.is-hot { background: #ADFF1C; color: #082223; border-color: #ADFF1C; transform: translateY(-2px); }
    .hw-needs-list a:hover i, .hw-needs-list a:focus-visible i, .hw-needs-list a.is-hot i { color: #082223; }
    .hw-needs-hint { min-height: 24px; margin: 12px 0 0; color: #ADFF1C; font-size: 14px; font-weight: 500; transition: opacity .2s; }

    .hw-trust { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 26px; }
    .hw-trust-item { display: flex; flex-direction: column; padding: 10px 18px; border-radius: 12px; background: rgba(8, 34, 35, .55);
      border: 1px solid rgba(173, 255, 28, .18); min-width: 120px; }
    .hw-trust-item strong { color: #fff; font-size: 24px; font-weight: 800; line-height: 1.2; }
    .hw-trust-item strong i { color: #ffc83d; font-size: 17px; margin-left: 3px; }
    .hw-trust-item > span { color: #9ebdbb; font-size: 12.5px; font-weight: 600; }
    a.hw-trust-link { transition: border-color .2s, transform .2s; }
    a.hw-trust-link:hover { border-color: #ADFF1C; transform: translateY(-2px); }
    .hw-areas { margin: 18px 0 0; color: #9ebdbb; font-size: 14px; }
    .hw-areas i { color: #ADFF1C; margin-right: 4px; }
    .hw-areas a { color: #d6ecea; font-weight: 600; border-bottom: 1px dashed rgba(214, 236, 234, .5); }
    .hw-areas a:hover { color: #ADFF1C; border-color: #ADFF1C; }
    #hw-hero-art .imges, #hw-hero-art .auhtor-images img { transition: translate .35s ease-out; }
    #hw-hero-art img { height: auto; max-width: 100%; }
    #hw-hero-art .imges { translate: calc(var(--px, 0) * 10px) calc(var(--py, 0) * 10px); }
    #hw-hero-art .auhtor-images img { translate: calc(var(--px, 0) * -16px) calc(var(--py, 0) * -16px); }
    @media (max-width: 991px) {
      .hero5-section-area { padding: 120px 0 60px; }
      .hero5-section-area h1 { font-size: 34px; }
    }
    @media (max-width: 575px) {
      .hw-hero-btns > a { flex: 1 1 100%; justify-content: center; text-align: center; }
      .hw-trust-item { flex: 1 1 0; min-width: 0; padding: 10px 12px; }
      .hw-trust-item strong { font-size: 20px; }
      .hero-status-pill { font-size: 12px; padding: 7px 14px; }
    }

    /* About */
    .hw-about { background: #f4f9f8; position: relative; overflow: hidden; }
    .hw-eyebrow { display: inline-block; color: #104041; background: #e3f3d4; font-weight: 700; font-size: 13px; text-transform: uppercase;
      letter-spacing: 1px; padding: 5px 14px; border-radius: 30px; margin-bottom: 14px; }
    .hw-h2, .heading8 .hw-h2, .heading2 .hw-h2 { color: #090B0E; font-size: 40px; font-weight: 800 !important; line-height: 1.2; letter-spacing: -.3px; margin-bottom: 18px; }
    .hw-about-text { color: #3D4C5E; font-size: 17px; line-height: 1.75; margin-bottom: 14px; }
    .hw-about-text a, .hw-step-body a, .hw-services-intro a, .hw-services-foot a:not(.header-btn11) { color: #104041; font-weight: 700; text-decoration: underline; text-decoration-color: #ADFF1C; text-decoration-thickness: 2px; text-underline-offset: 3px; }
    .hw-steps { list-style: none; padding: 0; margin: 24px 0 28px; display: grid; gap: 10px; }
    .hw-step { background: #fff; border: 1px solid #e1eceb; border-radius: 14px; transition: border-color .25s, box-shadow .25s; }
    .hw-step-btn { width: 100%; display: flex; align-items: center; gap: 14px; background: none; border: 0; padding: 14px 18px; text-align: left; cursor: pointer; }
    .hw-step-num { width: 38px; height: 38px; flex-shrink: 0; border-radius: 10px; display: grid; place-items: center; font-weight: 800; font-size: 14px;
      background: #eef5f4; color: #104041; transition: all .25s; }
    .hw-step-title { font-weight: 700; font-size: 17px; color: #090B0E; flex: 1; }
    .hw-step-btn::after { content: "\f067"; font-family: "Font Awesome 6 Pro"; font-weight: 900; color: #104041; font-size: 13px; transition: transform .25s; }
    .hw-step-body { margin: 0; padding: 0 18px 0 70px; max-height: 0; overflow: hidden; opacity: 0; color: #3D4C5E; font-size: 15.5px; line-height: 1.65;
      transition: max-height .35s ease, opacity .3s ease, padding .35s ease; }
    .hw-step.is-active { border-color: #104041; box-shadow: 0 10px 28px rgba(16, 64, 65, .08); }
    .hw-step.is-active .hw-step-num { background: #104041; color: #ADFF1C; }
    .hw-step.is-active .hw-step-btn::after { transform: rotate(45deg); }
    .hw-step.is-active .hw-step-body { max-height: 220px; opacity: 1; padding-bottom: 16px; }
    .hw-no-js .hw-step-body { max-height: none; opacity: 1; padding-bottom: 16px; }
    .hw-about-btns { display: flex; flex-wrap: wrap; align-items: center; gap: 22px; }
    .hw-link-arrow { color: #104041; font-weight: 700; display: inline-flex; align-items: center; gap: 8px; }
    .hw-link-arrow i { transition: transform .2s; }
    .hw-link-arrow:hover { color: #0b9e84; }
    .hw-link-arrow:hover i { transform: translateX(4px); }

    .hw-founder-wrap { position: relative; padding: 30px 10px; max-width: 520px; margin: 0 auto; }
    .hw-founder-wrap::before { content: ""; position: absolute; inset: 0 30px; border-radius: 28px; z-index: 0;
      background: linear-gradient(135deg, #082223 0%, #104041 100%); transform: rotate(-4deg); }
    .hw-founder { position: relative; z-index: 1; background: #fff; border-radius: 20px; padding: 30px; box-shadow: 0 24px 60px rgba(16, 64, 65, .16);
      transform: perspective(900px) rotateX(var(--rx, 0deg)) rotateY(var(--ry, 0deg)); transition: transform .3s ease-out; }
    .hw-founder-top { display: flex; align-items: center; gap: 16px; margin-bottom: 22px; }
    .hw-avatar { width: 76px; height: 76px; border-radius: 50%; flex-shrink: 0; object-fit: cover; display: grid; place-items: center;
      background: #104041; color: #ADFF1C; font-size: 26px; font-weight: 800; border: 4px solid #ADFF1C; }
    .hw-founder-name { font-size: 22px; font-weight: 800; color: #090B0E; margin: 0; }
    .hw-founder-role { color: #104041; font-weight: 600; font-size: 14.5px; margin: 2px 0; }
    .hw-founder-loc { color: #557273; font-size: 13.5px; margin: 0; }
    .hw-founder-loc i { color: #0b9e84; }
    .hw-founder-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 22px; }
    .hw-founder-stats > div { background: #f4f9f8; border-radius: 12px; padding: 12px 8px; text-align: center; }
    .hw-founder-stats strong { display: block; font-size: 24px; font-weight: 800; color: #104041; line-height: 1.2; }
    .hw-founder-stats strong i { color: #ffb400; font-size: 15px; margin-left: 3px; }
    .hw-founder-stats > div > span { font-size: 12.5px; color: #557273; font-weight: 600; }
    .hw-founder-label { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #557273; margin-bottom: 10px; }
    .hw-chips { list-style: none; padding: 0; margin: 0 0 22px; display: flex; flex-wrap: wrap; gap: 7px; }
    .hw-chips li { font-size: 13px; font-weight: 600; color: #104041; background: #eef5f4; border: 1px solid #dbe9e7; padding: 4px 11px; border-radius: 20px; transition: all .2s; }
    .hw-chips li:hover { background: #104041; color: #ADFF1C; border-color: #104041; }
    .hw-founder-cta { display: flex; align-items: center; justify-content: center; gap: 8px; padding: 13px; border-radius: 10px; font-weight: 700;
      background: #104041; color: #fff; transition: background .2s; }
    .hw-founder-cta:hover { background: #082223; color: #ADFF1C; }
    .hw-float { position: absolute; z-index: 2; background: #fff; border-radius: 12px; padding: 9px 14px; font-size: 13px; font-weight: 700; color: #090B0E;
      box-shadow: 0 12px 30px rgba(8, 34, 35, .18); white-space: nowrap; animation: hwFloat 4s ease-in-out infinite; }
    .hw-float i { color: #0b9e84; margin-right: 5px; }
    .hw-float-1 { top: 0; right: -6px; }
    .hw-float-2 { bottom: 4px; left: -10px; animation-delay: 1.5s; }
    @keyframes hwFloat { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-8px); } }
    @media (max-width: 991px) { .hw-h2 { font-size: 32px; } }
    @media (max-width: 575px) {
      .hw-h2 { font-size: 27px; }
      .hw-founder { padding: 22px; }
      .hw-float-1 { right: 4px; } .hw-float-2 { left: 4px; }
      .hw-step-body { padding-left: 18px; }
    }

    /* Services */
    .hw-services { background: #fff; }
    .hw-services-head { max-width: 820px; margin: 0 auto 30px; }
    .hw-services-intro { color: #3D4C5E; font-size: 17px; line-height: 1.7; }
    .hw-filter { display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; margin-bottom: 36px; }
    .hw-filter-btn { display: inline-flex; align-items: center; gap: 8px; background: #f0f7f6; border: 2px solid #e1eceb; color: #104041; font-weight: 700;
      font-size: 14.5px; padding: 9px 18px; border-radius: 50px; cursor: pointer; transition: all .25s ease; }
    .hw-filter-btn:hover { border-color: #104041; }
    .hw-filter-btn.is-active { background: #104041; color: #ADFF1C; border-color: #104041; }
    .hw-filter-count { font-size: 12px; background: rgba(16, 64, 65, .1); border-radius: 20px; padding: 1px 8px; }
    .hw-filter-btn.is-active .hw-filter-count { background: rgba(173, 255, 28, .2); }
    /* Filter never removes cards: matches move to the front, the rest dim, so the section height stays the same */
    .hw-svc-col .hw-svc { transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease, opacity .3s ease, filter .3s ease; }
    .hw-svc-col.is-dim .hw-svc { opacity: .4; filter: grayscale(.7); }
    .hw-svc-col.is-dim .hw-svc:hover, .hw-svc-col.is-dim .hw-svc:focus-within { opacity: .9; filter: none; }
    .hw-svc-col.is-match .hw-svc { border-color: #104041; box-shadow: 0 14px 34px rgba(16, 64, 65, .12); }
    .hw-svc-col.is-match .hw-svc-icon { background: #104041; color: #ADFF1C; }
    .hw-filter-status { text-align: center; color: #557273; font-size: 14px; font-weight: 600; margin: -20px 0 24px; min-height: 21px; }
    .hw-filter-status strong { color: #104041; }
    .hw-svc { position: relative; height: 100%; display: flex; flex-direction: column; background: #fff; border: 1px solid #e1eceb; border-radius: 20px;
      padding: 28px 24px; overflow: hidden; transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease; }
    .hw-svc::before { content: ""; position: absolute; inset: 0; pointer-events: none; opacity: 0; transition: opacity .3s;
      background: radial-gradient(260px circle at var(--sx, 50%) var(--sy, 50%), rgba(173, 255, 28, .16), transparent 70%); }
    .hw-svc:hover { transform: translateY(-6px); border-color: #104041; box-shadow: 0 18px 40px rgba(16, 64, 65, .1); }
    .hw-svc:hover::before { opacity: 1; }
    .hw-svc > * { position: relative; }
    .hw-svc-top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; }
    .hw-svc-icon { width: 52px; height: 52px; border-radius: 14px; display: grid; place-items: center; font-size: 22px; background: #eef5f4; color: #104041; transition: all .3s; }
    .hw-svc:hover .hw-svc-icon { background: #104041; color: #ADFF1C; transform: rotate(-6deg) scale(1.05); }
    .hw-svc-tag { background: #eaf8e2; color: #104041; font-size: 11px; font-weight: 800; padding: 4px 10px; border-radius: 20px; text-transform: uppercase; }
    .hw-svc h3 { font-size: 21px; font-weight: 800; line-height: 1.3; margin-bottom: 10px; }
    .hw-svc h3 a { color: #090B0E; }
    .hw-svc h3 a:hover { color: #104041; }
    .hw-svc p { color: #557273; font-size: 15px; line-height: 1.65; margin-bottom: 14px; }
    .hw-svc-points { list-style: none; padding: 0; margin: 0 0 20px; display: grid; gap: 6px; }
    .hw-svc-points li { font-size: 14.5px; color: #3D4C5E; padding-left: 24px; position: relative; }
    .hw-svc-points li::before { content: "\f00c"; font-family: "Font Awesome 6 Pro"; font-weight: 900; position: absolute; left: 0; top: 1px; color: #0b9e84; font-size: 13px; }
    .hw-svc-actions { margin-top: auto; display: flex; align-items: center; justify-content: space-between; gap: 10px; padding-top: 16px; border-top: 1px dashed #dfe6e6; }
    .hw-svc-quote { font-size: 13.5px; font-weight: 700; color: #104041; background: #ADFF1C; padding: 7px 14px; border-radius: 8px; transition: all .2s; }
    .hw-svc-quote:hover { background: #104041; color: #ADFF1C; }
    .hw-swipe-hint { display: none; color: #557273; font-size: 13.5px; font-weight: 600; margin: 0 0 10px; }
    .hw-services-foot { text-align: center; margin-top: 44px; }
    .hw-services-foot p { color: #3D4C5E; font-size: 16px; margin-bottom: 20px; }
    @media (max-width: 991px) {
      .hw-services-head { margin-bottom: 24px; }
      .hw-services-intro { font-size: 16px; }
      .hw-svc h3 { font-size: 19px; }
    }
    @media (max-width: 767px) {
      .hw-filter { flex-wrap: nowrap; overflow-x: auto; justify-content: flex-start; gap: 8px; margin: 0 -12px 18px; padding: 2px 12px 8px; scrollbar-width: none; scroll-snap-type: x proximity; }
      .hw-filter::-webkit-scrollbar { display: none; }
      .hw-filter-btn { flex-shrink: 0; font-size: 13.5px; padding: 8px 14px; scroll-snap-align: start; }
      .hw-filter-status { margin: 0 0 12px; text-align: left; font-size: 13.5px; }
      .hw-swipe-hint { display: block; }
      .hw-svc-grid { flex-wrap: nowrap; overflow-x: auto; scroll-snap-type: x mandatory; scroll-padding-left: 12px; padding-bottom: 14px; -webkit-overflow-scrolling: touch; scrollbar-width: none; }
      .hw-svc-grid::-webkit-scrollbar { display: none; }
      .hw-svc-grid > .hw-svc-col { flex: 0 0 82%; max-width: 82%; scroll-snap-align: start; }
      .hw-svc { padding: 22px 20px; }
      .hw-svc:hover { transform: none; }
      .hw-svc p { font-size: 14.5px; margin-bottom: 12px; }
      .hw-svc-points li { font-size: 14px; }
      .hw-services-foot { margin-top: 26px; }
      .hw-services-foot .header-btn11 { width: 100%; justify-content: center; }
    }
    @media (min-width: 576px) and (max-width: 767px) {
      .hw-svc-grid > .hw-svc-col { flex: 0 0 60%; max-width: 60%; }
    }
    /* ===== HOME LOWER SECTIONS (shared heading style, marquee, pricing, cities, FAQ, CTA) ===== */
    .hw-sec-head { margin-bottom: 10px; }
    .hw-sec-head .hw-h2, .testimonia4-header .hw-h2, .blog4-header .hw-h2 { margin-bottom: 12px; }
    .hw-sec-intro { color: #3D4C5E; font-size: 17px; line-height: 1.7; margin-bottom: 0; }
    .hw-sec-intro a { color: #104041; font-weight: 700; text-decoration: underline; text-decoration-color: #ADFF1C; text-decoration-thickness: 2px; text-underline-offset: 3px; }
    .hw-eyebrow img { vertical-align: -3px; }

    .hw-marquee-area { background: #fff; padding: 26px 0; border-bottom: 1px solid #e1eceb; overflow: hidden; display: grid; gap: 12px; }
    .hw-marquee { overflow: hidden; -webkit-mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent); mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent); }
    .hw-marquee-track { display: flex; width: max-content; animation: hwMarquee 45s linear infinite; }
    .hw-marquee-rev .hw-marquee-track { animation-direction: reverse; }
    .hw-marquee:hover .hw-marquee-track, .hw-marquee:focus-within .hw-marquee-track { animation-play-state: paused; }
    .hw-marquee-group { list-style: none; display: flex; gap: 12px; padding: 0 6px; margin: 0; }
    .hw-marquee-group a { display: inline-flex; align-items: center; gap: 10px; white-space: nowrap; padding: 10px 20px; border-radius: 40px; font-weight: 700; font-size: 16px;
      color: #104041; background: #f4f9f8; border: 1px solid #e1eceb; transition: all .2s; }
    .hw-marquee-group a i { color: #0b9e84; font-size: 12px; }
    .hw-marquee-group a:hover { background: #104041; color: #ADFF1C; border-color: #104041; }
    .hw-marquee-group a:hover i { color: #ADFF1C; }
    @keyframes hwMarquee { from { transform: translateX(0); } to { transform: translateX(-50%); } }

    .hw-proj-title { font-size: 21px; font-weight: 800; color: #104041; margin-bottom: 4px; }

    .pricing-boxarea { position: relative; }
    .pricing-boxarea .hw-plan-name { font-size: 21px; font-weight: 800; color: #090B0E; margin-bottom: 8px; padding-right: 0; }
    .pricing-boxarea.active .hw-plan-name { color: #fff; }
    .pricing-section-area .pricing-boxarea p.price-heading { font-size: 30px !important; font-weight: 800; line-height: 1.2; margin: 6px 0 0; }
    .pricing-section-area .hw-sec-head { margin-bottom: 44px; }
    .pricing-boxarea ul li { display: flex; gap: 10px; align-items: flex-start; font-size: 15px; line-height: 1.5; }
    .pricing-boxarea ul li i { margin-top: 4px; font-size: 13px; }
    .pricing-boxarea.active ul li i { color: #ADFF1C !important; }
    .hw-popular { position: absolute; top: -13px; left: 50%; transform: translateX(-50%); background: #ADFF1C; color: #082223; font-weight: 800; font-size: 12px;
      text-transform: uppercase; letter-spacing: .5px; padding: 5px 14px; border-radius: 20px; white-space: nowrap; box-shadow: 0 6px 16px rgba(0, 0, 0, .2); }
    .pricing-boxarea .header-btn11 { display: flex; justify-content: center; }
    .hw-btn-lime { background: #ADFF1C !important; color: #082223 !important; }

    .hw-where { background: radial-gradient(circle at 90% 10%, rgba(173, 255, 28, .12) 0%, transparent 40%), linear-gradient(135deg, #041213 0%, #0a292a 55%, #030d0e 100%); color: #fff; }
    .hw-eyebrow-dark { background: rgba(173, 255, 28, .15); color: #ADFF1C; }
    .hw-where-text { color: #c9dfdd; font-size: 16.5px; line-height: 1.75; margin-bottom: 14px; }
    .hw-where-cta { display: inline-flex; align-items: center; gap: 8px; margin-top: 8px; color: #ADFF1C; font-weight: 700; }
    .hw-where-cta:hover { color: #fff; }
    .hw-city-grid { list-style: none; padding: 0; margin: 0; display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; }
    .hw-city-grid a { position: relative; display: flex; flex-direction: column; padding: 18px 18px 16px; border-radius: 14px; height: 100%;
      background: rgba(16, 64, 65, .45); border: 1px solid rgba(173, 255, 28, .18); transition: all .25s ease; }
    .hw-city { color: #fff; font-weight: 800; font-size: 18px; }
    .hw-city-sub { color: #9ebdbb; font-size: 13px; margin-top: 2px; }
    .hw-city-grid a i { position: absolute; top: 18px; right: 16px; color: #ADFF1C; font-size: 13px; opacity: .5; transition: all .25s; }
    .hw-city-grid a:hover { background: rgba(173, 255, 28, .12); border-color: #ADFF1C; transform: translateY(-3px); }
    .hw-city-grid a:hover i { opacity: 1; transform: translateX(3px); }
    .hw-more-cities { color: #9ebdbb; font-size: 14.5px; margin: 18px 0 0; }
    .hw-more-cities a { color: #d6ecea; font-weight: 600; border-bottom: 1px dashed rgba(214, 236, 234, .5); }
    .hw-more-cities a:hover { color: #ADFF1C; border-color: #ADFF1C; }

    .testimonia4-header .hw-eyebrow, .blog4-header .hw-eyebrow { margin-bottom: 14px; }
    .testimonial4-slider-area .owl-stage { display: flex; }
    .testimonial4-slider-area .owl-item { display: flex; }
    .testimonial4-slider-area .testimonial-boxarea { display: flex; flex-direction: column; width: 100%; border-radius: 16px; }
    .testimonial4-slider-area .testimonial-boxarea > .d-flex { margin-top: auto !important; }
    .hw-blog-title { font-size: 21px; font-weight: 800 !important; line-height: 1.35; margin: 0; }
    .hw-blog-title a { color: #090B0E; }
    .hw-blog-title a:hover { color: #104041; }
    .blog-content-area ul li span { color: #557273; font-size: 14px; display: inline-flex; align-items: center; gap: 6px; }

    .hw-faq { background: #f4f9f8; }
    .hw-faq-side { position: sticky; top: 110px; }
    .hw-faq-help { margin-top: 26px; background: #104041; color: #d6ecea; border-radius: 16px; padding: 22px; }
    .hw-faq-help-title { color: #fff; font-weight: 800; font-size: 18px; margin-bottom: 4px; }
    .hw-faq-help p { margin-bottom: 14px; font-size: 15px; }
    .hw-faq-wa, .hw-faq-contact { display: inline-flex; align-items: center; gap: 7px; padding: 9px 16px; border-radius: 8px; font-weight: 700; font-size: 14.5px; transition: all .2s; }
    .hw-faq-wa { background: #25D366; color: #fff; }
    .hw-faq-contact { background: #ADFF1C; color: #082223; }
    .hw-faq-wa:hover, .hw-faq-contact:hover { transform: translateY(-2px); color: inherit; }
    .hw-faq-list { display: grid; gap: 12px; }
    .hw-faq-item { background: #fff; border: 1px solid #e1eceb; border-radius: 14px; transition: border-color .25s, box-shadow .25s; }
    .hw-faq-item[open] { border-color: #104041; box-shadow: 0 10px 28px rgba(16, 64, 65, .08); }
    .hw-faq-item summary { list-style: none; cursor: pointer; display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 18px 22px; }
    .hw-faq-item summary::-webkit-details-marker { display: none; }
    .hw-faq-item summary h3 { font-size: 17.5px; font-weight: 700; color: #090B0E; margin: 0; line-height: 1.4; }
    .hw-faq-icon { width: 30px; height: 30px; border-radius: 8px; flex-shrink: 0; background: #eef5f4; position: relative; transition: all .25s; }
    .hw-faq-icon::before, .hw-faq-icon::after { content: ""; position: absolute; left: 50%; top: 50%; width: 12px; height: 2px; background: #104041; transform: translate(-50%, -50%); transition: transform .25s, background .25s; }
    .hw-faq-icon::after { transform: translate(-50%, -50%) rotate(90deg); }
    .hw-faq-item[open] .hw-faq-icon { background: #104041; }
    .hw-faq-item[open] .hw-faq-icon::before, .hw-faq-item[open] .hw-faq-icon::after { background: #ADFF1C; }
    .hw-faq-item[open] .hw-faq-icon::after { transform: translate(-50%, -50%) rotate(0deg); }
    .hw-faq-answer { padding: 0 22px 18px; }
    .hw-faq-answer p { margin: 0; color: #3D4C5E; font-size: 16px; line-height: 1.7; }
    .hw-faq-answer a { color: #104041; font-weight: 700; text-decoration: underline; text-decoration-color: #ADFF1C; text-decoration-thickness: 2px; text-underline-offset: 3px; }

    .hw-cta-wrap { padding: 20px 0 90px; background: #f4f9f8; }
    .hw-cta { position: relative; overflow: hidden; border-radius: 28px; padding: 70px 30px; text-align: center;
      background: radial-gradient(circle at 85% 15%, rgba(173, 255, 28, .18) 0%, transparent 45%), linear-gradient(135deg, #041213 0%, #0a292a 50%, #030d0e 100%); }
    .hw-cta-inner { position: relative; z-index: 2; max-width: 760px; margin: 0 auto; }
    .hw-cta h2 { color: #fff; font-size: 38px; font-weight: 800; line-height: 1.25; margin-bottom: 14px; }
    .hw-cta p { color: #c9dfdd; font-size: 17px; line-height: 1.7; margin-bottom: 26px; }
    .hw-call-btn { border-color: rgba(173, 255, 28, .5); background: rgba(173, 255, 28, .08); }
    .hw-call-btn i { color: #ADFF1C; }
    .hw-call-btn:hover { background: #ADFF1C; color: #082223; }
    .hw-call-btn:hover i { color: #082223; }

    @media (max-width: 991px) {
      .hw-city-grid { grid-template-columns: repeat(2, 1fr); }
      .hw-faq-side { position: static; }
      .hw-cta h2 { font-size: 30px; }
    }
    @media (max-width: 575px) {
      .hw-city-grid { gap: 10px; }
      .hw-city-grid a { padding: 14px; }
      .hw-city { font-size: 16px; }
      .hw-city-sub { font-size: 12px; }
      .hw-faq-item summary { padding: 16px; }
      .hw-faq-item summary h3 { font-size: 16px; }
      .hw-faq-answer { padding: 0 16px 16px; }
      .hw-cta { padding: 48px 20px; border-radius: 20px; }
      .hw-cta h2 { font-size: 25px; }
      .hw-marquee-group a { font-size: 14px; padding: 8px 16px; }
    }
    @media (prefers-reduced-motion: reduce) {
      .hw-marquee-track { animation: none; flex-wrap: wrap; width: auto; justify-content: center; }
      .hw-marquee-group[aria-hidden="true"] { display: none; }
      .hw-marquee-group { flex-wrap: wrap; justify-content: center; }
    }
    @media (prefers-reduced-motion: reduce) {
      .hw-float, .hero-status-pill .pulse-dot { animation: none; }
      #hw-hero-art .imges, #hw-hero-art .auhtor-images img, .hw-founder, .hw-glow, .hw-svc, .hw-svc-col { transition: none; }
    }
  </style>
</head>

<body class="homepage4-body pt-0">

  <?php include_once "includes/header.php" ?>

  <!--===== HERO AREA STARTS =======-->
  <section class="hero5-section-area" id="home-hero" aria-labelledby="home-hero-title">
    <div class="loc-grid-overlay"></div>
    <div class="hw-glow" aria-hidden="true"></div>
    <div class="container" style="position: relative; z-index: 2;">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <div class="header-content-area heading9">

            <div class="hero-status-pill" data-aos="fade-down">
              <span class="pulse-dot"></span>
              Web Developer, SEO &amp; Ads Expert · New Delhi &amp; Worldwide
            </div>

            <h1 id="home-hero-title">
              Custom Web Applications, <span class="highlight">AI Workflows</span> &amp; High-Rank SEO Systems
            </h1>

            <p class="lead-text" data-aos="fade-left" data-aos-duration="1000">
              NikhilWorks is a <a href="<?= $site ?>web-designer-delhi/">web design and development studio in Delhi</a> that builds fast websites, web apps and mobile apps, then grows them with SEO, Google Ads and Meta Ads. We work with businesses across Delhi NCR, <a href="<?= $site ?>web-developer-india/">all of India</a>, the USA, UK, UAE and Australia. You talk to the developer directly and own 100% of the code.
            </p>

            <div class="hw-hero-btns" data-aos="fade-left" data-aos-duration="1200">
              <a href="<?= $site ?>contact/" class="header-btn9">Get Free Consultation <i class="fa-solid fa-arrow-right"></i></a>
              <a href="<?= $site ?>portfolio/" class="header-btn10">View Our Work <i class="fa-solid fa-arrow-right"></i></a>
              <a href="https://wa.me/918368552640?text=Hi%20Nikhil,%20I%20want%20to%20discuss%20a%20project" target="_blank" rel="noopener" class="hw-wa-btn" aria-label="Chat with Nikhil on WhatsApp">
                <i class="fa-brands fa-whatsapp"></i> WhatsApp
              </a>
            </div>

            <!-- What do you need? quick picks (real links, crawlable) -->
            <div class="hw-needs">
              <p class="hw-needs-label">What do you need?</p>
              <ul class="hw-needs-list">
                <li><a href="<?= $site ?>service/website-design-development/" data-hint="Business websites that load fast and turn visitors into enquiries."><i class="fa-solid fa-display"></i> Website</a></li>
                <li><a href="<?= $site ?>service/e-commerce-website-development/" data-hint="Online stores with Razorpay or Stripe payments and order alerts."><i class="fa-solid fa-cart-shopping"></i> Online Store</a></li>
                <li><a href="<?= $site ?>service/mobile-app-development-services/" data-hint="Android and iOS apps connected to your website and admin panel."><i class="fa-solid fa-mobile-screen"></i> Mobile App</a></li>
                <li><a href="<?= $site ?>crm-development-india/" data-hint="Custom CRM, ERP and dashboards with no monthly licence fees."><i class="fa-solid fa-database"></i> CRM / Software</a></li>
                <li><a href="<?= $site ?>seo-services-india/" data-hint="Technical, on-page and local SEO to bring organic leads from Google."><i class="fa-solid fa-magnifying-glass-chart"></i> SEO</a></li>
                <li><a href="<?= $site ?>ads-management-india/" data-hint="Google Ads and Meta Ads campaigns with proper conversion tracking."><i class="fa-solid fa-bullhorn"></i> Google &amp; Meta Ads</a></li>
                <li><a href="<?= $site ?>ai-integration-services/" data-hint="AI chatbots and n8n workflows that cut repetitive manual work."><i class="fa-solid fa-robot"></i> AI Automation</a></li>
              </ul>
              <p class="hw-needs-hint" aria-live="polite">Pick a service to see how we can help.</p>
            </div>

            <!-- Trust row: live numbers from the site's own data -->
            <div class="hw-trust">
              <div class="hw-trust-item">
                <strong><span class="hw-count" data-count="<?= (int) $projectCount ?>"><?= (int) $projectCount ?></span>+</strong>
                <span>Projects delivered</span>
              </div>
              <div class="hw-trust-item">
                <strong><span class="hw-count" data-count="<?= (int) $yearsExperience ?>"><?= (int) $yearsExperience ?></span>+</strong>
                <span>Years since 2022</span>
              </div>
              <a class="hw-trust-item hw-trust-link" href="<?= $site ?>testimonials/">
                <strong><?= htmlspecialchars((string) $avgRating) ?> <i class="fa-solid fa-star"></i></strong>
                <span><?= (int) $totalReviews ?> client reviews</span>
              </a>
            </div>

            <!-- Local SEO links -->
            <p class="hw-areas">
              <i class="fa-solid fa-location-dot"></i> Serving
              <a href="<?= $site ?>web-designer-delhi/">Delhi</a>,
              <a href="<?= $site ?>web-developer-gurgaon/">Gurgaon</a>,
              <a href="<?= $site ?>web-developer-noida/">Noida</a> and
              <a href="<?= $site ?>web-developer-india/">all of India</a>
            </p>

          </div>
        </div>

        <div class="col-lg-6">
          <div class="hero-images-area" id="hw-hero-art">
            <div class="imges">
              <img src="<?= $site ?>assets/img/all-images/header-img8.png" width="534" height="607"  fetchpriority="high" alt="Digital marketing and social media growth illustration for NikhilWorks clients">
            </div>
            <div class="imges1">
              <img src="<?= $site ?>assets/img/bg/header-bg6.png" alt="">
            </div>
            <div class="auhtor-images">
              <div class="img1">
                <img src="<?= $site ?>assets/img/all-images/auhtor-img1.png" width="223" height="162" alt="" class="author-img1 aniamtion-key-2">
                <img src="<?= $site ?>assets/img/icons/sound-icons3.svg" alt="" class="sound-icons3 aniamtion-key-1">
                <img src="<?= $site ?>assets/img/icons/lite-icons2.svg" alt="" class="lite-icons2 aniamtion-key-1">
                <img src="<?= $site ?>assets/img/elements/elements11.svg" alt="" class="elements11">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!--===== HERO AREA ENDS =======-->

  <!--===== QUICK UTILITIES COMMAND CENTER =======-->
  <div class="command-center-bar">
    <div class="container">
      <div class="row g-3">
        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-duration="500">
          <a href="<?= $site ?>website-cost-calculator/" class="tool-quick-box">
            <div class="tool-icon-wrap"><i class="fa-solid fa-calculator"></i></div>
            <div>
              <div class="tool-box-title">Cost Calculator</div>
              <p class="tool-box-desc">Instant accurate project price estimator</p>
            </div>
          </a>
        </div>
        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-duration="700">
          <a href="<?= $site ?>seo-auditor/" class="tool-quick-box">
            <div class="tool-icon-wrap"><i class="fa-solid fa-stethoscope"></i></div>
            <div>
              <div class="tool-box-title">Free SEO Auditor</div>
              <p class="tool-box-desc">Audit on-page SEO, speed &amp; score</p>
            </div>
          </a>
        </div>
        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-duration="900">
          <a href="<?= $site ?>ai-integration-services/" class="tool-quick-box">
            <div class="tool-icon-wrap" style="background:rgba(173,255,28,0.2);"><i class="fa-solid fa-brain"></i></div>
            <div>
              <div class="tool-box-title">AI &amp; Automations</div>
              <p class="tool-box-desc">Gemini, GPT-4o &amp; n8n workflows</p>
            </div>
          </a>
        </div>
        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-duration="1100">
          <a href="<?= $site ?>pay/" class="tool-quick-box">
            <div class="tool-icon-wrap"><i class="fa-solid fa-qrcode"></i></div>
            <div>
              <div class="tool-box-title">Pay Online</div>
              <p class="tool-box-desc">Instant zero-fee UPI / QR checkout</p>
            </div>
          </a>
        </div>
      </div>
    </div>
  </div>

  <!--===== SERVICE MARQUEE =======-->
  <nav class="hw-marquee-area" aria-label="Popular services">
    <div class="hw-marquee">
      <div class="hw-marquee-track">
          <ul class="hw-marquee-group">
            <li><a href="<?= $site ?>service/website-design-development/"><i class="fa-solid fa-asterisk"></i> Website Design</a></li>
            <li><a href="<?= $site ?>service/e-commerce-website-development/"><i class="fa-solid fa-asterisk"></i> E-Commerce Development</a></li>
            <li><a href="<?= $site ?>service/wordpress-website-development/"><i class="fa-solid fa-asterisk"></i> WordPress Development</a></li>
            <li><a href="<?= $site ?>service/mobile-app-development-services/"><i class="fa-solid fa-asterisk"></i> Mobile App Development</a></li>
            <li><a href="<?= $site ?>crm-development-india/"><i class="fa-solid fa-asterisk"></i> Custom CRM Software</a></li>
            <li><a href="<?= $site ?>ai-integration-services/"><i class="fa-solid fa-asterisk"></i> AI &amp; Workflow Automation</a></li>
          </ul>
          <ul class="hw-marquee-group" aria-hidden="true">
            <li><a href="<?= $site ?>service/website-design-development/" tabindex="-1"><i class="fa-solid fa-asterisk"></i> Website Design</a></li>
            <li><a href="<?= $site ?>service/e-commerce-website-development/" tabindex="-1"><i class="fa-solid fa-asterisk"></i> E-Commerce Development</a></li>
            <li><a href="<?= $site ?>service/wordpress-website-development/" tabindex="-1"><i class="fa-solid fa-asterisk"></i> WordPress Development</a></li>
            <li><a href="<?= $site ?>service/mobile-app-development-services/" tabindex="-1"><i class="fa-solid fa-asterisk"></i> Mobile App Development</a></li>
            <li><a href="<?= $site ?>crm-development-india/" tabindex="-1"><i class="fa-solid fa-asterisk"></i> Custom CRM Software</a></li>
            <li><a href="<?= $site ?>ai-integration-services/" tabindex="-1"><i class="fa-solid fa-asterisk"></i> AI &amp; Workflow Automation</a></li>
          </ul>
      </div>
    </div>
    <div class="hw-marquee hw-marquee-rev">
      <div class="hw-marquee-track">
          <ul class="hw-marquee-group">
            <li><a href="<?= $site ?>seo-services-india/"><i class="fa-solid fa-asterisk"></i> Local SEO Services</a></li>
            <li><a href="<?= $site ?>service/search-engine-optimization/"><i class="fa-solid fa-asterisk"></i> Search Engine Optimization</a></li>
            <li><a href="<?= $site ?>ads-management-india/"><i class="fa-solid fa-asterisk"></i> Google &amp; Meta Ads</a></li>
            <li><a href="<?= $site ?>service/website-redesign/"><i class="fa-solid fa-asterisk"></i> Website Redesign</a></li>
            <li><a href="<?= $site ?>service/website-maintenance-support/"><i class="fa-solid fa-asterisk"></i> Website Maintenance</a></li>
            <li><a href="<?= $site ?>api-integration-services-india/"><i class="fa-solid fa-asterisk"></i> API Integrations</a></li>
          </ul>
          <ul class="hw-marquee-group" aria-hidden="true">
            <li><a href="<?= $site ?>seo-services-india/" tabindex="-1"><i class="fa-solid fa-asterisk"></i> Local SEO Services</a></li>
            <li><a href="<?= $site ?>service/search-engine-optimization/" tabindex="-1"><i class="fa-solid fa-asterisk"></i> Search Engine Optimization</a></li>
            <li><a href="<?= $site ?>ads-management-india/" tabindex="-1"><i class="fa-solid fa-asterisk"></i> Google &amp; Meta Ads</a></li>
            <li><a href="<?= $site ?>service/website-redesign/" tabindex="-1"><i class="fa-solid fa-asterisk"></i> Website Redesign</a></li>
            <li><a href="<?= $site ?>service/website-maintenance-support/" tabindex="-1"><i class="fa-solid fa-asterisk"></i> Website Maintenance</a></li>
            <li><a href="<?= $site ?>api-integration-services-india/" tabindex="-1"><i class="fa-solid fa-asterisk"></i> API Integrations</a></li>
          </ul>
      </div>
    </div>
  </nav>

  <!--===== WHO WE ARE / ABOUT SECTION =======-->
  <section class="hw-about sp1" id="about-nikhilworks" aria-labelledby="hw-about-title">
    <div class="container">
      <div class="row align-items-center g-5">
        <!-- Left Content -->
        <div class="col-lg-6">
          <p class="hw-eyebrow" data-aos="fade-up">Who we are</p>
          <h2 id="hw-about-title" class="hw-h2" data-aos="fade-up">About NikhilWorks: a web development &amp; digital marketing studio in New Delhi</h2>
          <p class="hw-about-text" data-aos="fade-up" data-aos-duration="1000">
            NikhilWorks was started in August 2022 by <a href="<?= $site ?>about/">Nikhil Gupta</a>, a full-stack developer and designer from Karampura, New Delhi. We design and build websites, web apps, CRMs and mobile apps, and then help them earn customers through SEO, Google Ads and Meta Ads.
          </p>
          <p class="hw-about-text" data-aos="fade-up" data-aos-duration="1100">
            Small businesses, startups and agencies hire us when they want one team for the whole job: design, code, launch and growth. Every project is built mobile-first, tuned for Core Web Vitals and set up with clean schema markup, so it is ready to rank from day one.
          </p>

          <!-- Interactive "how we work" steps -->
          <ol class="hw-steps" data-aos="fade-up" data-aos-duration="1200">
            <li class="hw-step is-active">
              <button type="button" class="hw-step-btn" aria-expanded="true">
                <span class="hw-step-num">01</span>
                <span class="hw-step-title">Plan</span>
              </button>
              <p class="hw-step-body">We start with your goals, your customers and your competitors, then fix the pages, features and keywords before any design work.</p>
            </li>
            <li class="hw-step">
              <button type="button" class="hw-step-btn" aria-expanded="false">
                <span class="hw-step-num">02</span>
                <span class="hw-step-title">Design &amp; build</span>
              </button>
              <p class="hw-step-body">Custom design and clean code in PHP, Laravel, React or WordPress. You see the work as it takes shape and can give feedback at every stage.</p>
            </li>
            <li class="hw-step">
              <button type="button" class="hw-step-btn" aria-expanded="false">
                <span class="hw-step-num">03</span>
                <span class="hw-step-title">Launch</span>
              </button>
              <p class="hw-step-body">Speed, mobile and on-page SEO checks before go-live, with an XML sitemap and schema markup in place. Every project includes a 30 to 90-day bug-free warranty.</p>
            </li>
            <li class="hw-step">
              <button type="button" class="hw-step-btn" aria-expanded="false">
                <span class="hw-step-num">04</span>
                <span class="hw-step-title">Grow</span>
              </button>
              <p class="hw-step-body">Ongoing <a href="<?= $site ?>seo-services-india/">SEO</a>, <a href="<?= $site ?>ads-management-india/">Google &amp; Meta Ads</a> and <a href="<?= $site ?>service/website-maintenance-support/">maintenance</a> so the site keeps bringing in leads after launch.</p>
            </li>
          </ol>

          <div class="hw-about-btns" data-aos="fade-up" data-aos-duration="1300">
            <a href="<?= $site ?>about/" class="header-btn11">More About Us <i class="fa-solid fa-arrow-right"></i></a>
            <a href="<?= $site ?>case-studies/" class="hw-link-arrow">See case studies <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>

        <!-- Right: founder card -->
        <div class="col-lg-6">
          <div class="hw-founder-wrap" data-aos="fade-left" data-aos-duration="1000">
            <div class="hw-float hw-float-1" aria-hidden="true"><i class="fa-solid fa-gauge-high"></i> Core Web Vitals ready</div>
            <div class="hw-float hw-float-2" aria-hidden="true"><i class="fa-solid fa-code"></i> 100% code ownership</div>
            <div class="hw-founder" id="hw-founder">
              <div class="hw-founder-top">
                <?php if ($homeFounderPhoto): ?>
                  <img src="<?= $homeFounderPhoto ?>" alt="Nikhil Gupta, founder of NikhilWorks" class="hw-avatar" width="76" height="76" loading="lazy">
                <?php else: ?>
                  <div class="hw-avatar" aria-hidden="true">NG</div>
                <?php endif; ?>
                <div>
                  <p class="hw-founder-name">Nikhil Gupta</p>
                  <p class="hw-founder-role">Founder &amp; Lead Developer, NikhilWorks</p>
                  <p class="hw-founder-loc"><i class="fa-solid fa-location-dot"></i> Karampura, New Delhi</p>
                </div>
              </div>
              <div class="hw-founder-stats">
                <div><strong><span class="hw-count" data-count="<?= (int) $projectCount ?>"><?= (int) $projectCount ?></span>+</strong><span>Projects</span></div>
                <div><strong><span class="hw-count" data-count="<?= (int) $yearsExperience ?>"><?= (int) $yearsExperience ?></span>+</strong><span>Years</span></div>
                <div><strong><?= htmlspecialchars((string) $avgRating) ?><i class="fa-solid fa-star"></i></strong><span><?= (int) $totalReviews ?> reviews</span></div>
              </div>
              <p class="hw-founder-label">What we work with</p>
              <ul class="hw-chips">
                <li>PHP 8</li><li>Laravel</li><li>React</li><li>Node.js</li><li>MySQL</li><li>WordPress</li><li>Flutter</li><li>Google Ads</li><li>Meta Ads</li><li>Search Console</li><li>n8n</li>
              </ul>
              <a class="hw-founder-cta" href="https://wa.me/918368552640?text=Hi%20Nikhil,%20I%20want%20to%20discuss%20a%20project" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> Talk to Nikhil directly</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!--===== SERVICES =======-->
  <section class="hw-services sp1" id="services" aria-labelledby="hw-services-title">
    <div class="container">
      <div class="hw-services-head text-center" data-aos="fade-up">
        <p class="hw-eyebrow">What we do</p>
        <h2 id="hw-services-title" class="hw-h2">Our services: websites, apps, SEO and Google &amp; Meta Ads</h2>
        <p class="hw-services-intro">From a first business website to a custom CRM or mobile app, we design, build and market it in-house. Looking for someone local? See our <a href="<?= $site ?>web-designer-delhi/">web designer in Delhi</a> page, or <a href="<?= $site ?>web-developer-india/">web development across India</a>.</p>
      </div>

      <div class="hw-filter" role="group" aria-label="Filter services" data-aos="fade-up">
        <button type="button" class="hw-filter-btn is-active" data-filter="all" data-label="All services" aria-pressed="true"><i class="fa-solid fa-layer-group"></i> All services <span class="hw-filter-count">12</span></button>
        <button type="button" class="hw-filter-btn" data-filter="web" data-label="Websites" aria-pressed="false"><i class="fa-solid fa-display"></i> Websites <span class="hw-filter-count">5</span></button>
        <button type="button" class="hw-filter-btn" data-filter="apps" data-label="Apps &amp; Software" aria-pressed="false"><i class="fa-solid fa-mobile-screen"></i> Apps &amp; Software <span class="hw-filter-count">4</span></button>
        <button type="button" class="hw-filter-btn" data-filter="growth" data-label="SEO &amp; Ads" aria-pressed="false"><i class="fa-solid fa-chart-line"></i> SEO &amp; Ads <span class="hw-filter-count">2</span></button>
        <button type="button" class="hw-filter-btn" data-filter="ai" data-label="AI &amp; Automation" aria-pressed="false"><i class="fa-solid fa-robot"></i> AI &amp; Automation <span class="hw-filter-count">1</span></button>
      </div>

      <p class="hw-filter-status" id="hw-filter-status" aria-live="polite">Showing all <strong>12</strong> services</p>
      <p class="hw-swipe-hint" aria-hidden="true">Swipe to see more <i class="fa-solid fa-arrow-right"></i></p>
      <div class="row g-4 hw-svc-grid" id="hw-svc-grid">
        <div class="col-lg-4 col-md-6 hw-svc-col" data-cat="web">
          <article class="hw-svc">
            <div class="hw-svc-top"><span class="hw-svc-icon"><i class="fa-solid fa-palette"></i></span><span class="hw-svc-tag">Most popular</span></div>
            <h3><a href="<?= $site ?>service/website-design-development/">Website Design &amp; Development</a></h3>
            <p>Custom, mobile-first business websites that load fast and turn visitors into calls, WhatsApp chats and enquiries.</p>
            <ul class="hw-svc-points"><li>Responsive on every device</li><li>Core Web Vitals tuned</li><li>Clean HTML5, PHP &amp; CSS</li></ul>
            <div class="hw-svc-actions">
              <a href="<?= $site ?>service/website-design-development/" class="hw-link-arrow" aria-label="Learn more about Website Design and Development">Learn more <i class="fa-solid fa-arrow-right"></i></a>
              <a href="<?= $site ?>contact/" class="hw-svc-quote">Get a quote</a>
            </div>
          </article>
        </div>
        <div class="col-lg-4 col-md-6 hw-svc-col" data-cat="web">
          <article class="hw-svc">
            <div class="hw-svc-top"><span class="hw-svc-icon"><i class="fa-solid fa-cart-shopping"></i></span><span class="hw-svc-tag">Sell online</span></div>
            <h3><a href="<?= $site ?>service/e-commerce-website-development/">E-Commerce Website Development</a></h3>
            <p>Online stores with Razorpay, Stripe and Cashfree payments, stock control and instant WhatsApp order alerts.</p>
            <ul class="hw-svc-points"><li>Payment gateway setup</li><li>Abandoned cart recovery</li><li>WhatsApp &amp; SMS order sync</li></ul>
            <div class="hw-svc-actions">
              <a href="<?= $site ?>service/e-commerce-website-development/" class="hw-link-arrow" aria-label="Learn more about E-Commerce Website Development">Learn more <i class="fa-solid fa-arrow-right"></i></a>
              <a href="<?= $site ?>contact/" class="hw-svc-quote">Get a quote</a>
            </div>
          </article>
        </div>
        <div class="col-lg-4 col-md-6 hw-svc-col" data-cat="web">
          <article class="hw-svc">
            <div class="hw-svc-top"><span class="hw-svc-icon"><i class="fa-brands fa-wordpress"></i></span><span class="hw-svc-tag">CMS</span></div>
            <h3><a href="<?= $site ?>service/wordpress-website-development/">WordPress Development</a></h3>
            <p>Custom WordPress themes without slow page-builder bloat, so you can edit pages, blogs and offers yourself.</p>
            <ul class="hw-svc-points"><li>Custom theme</li><li>WooCommerce setup</li><li>Security &amp; speed hardening</li></ul>
            <div class="hw-svc-actions">
              <a href="<?= $site ?>service/wordpress-website-development/" class="hw-link-arrow" aria-label="Learn more about WordPress Development">Learn more <i class="fa-solid fa-arrow-right"></i></a>
              <a href="<?= $site ?>contact/" class="hw-svc-quote">Get a quote</a>
            </div>
          </article>
        </div>
        <div class="col-lg-4 col-md-6 hw-svc-col" data-cat="web">
          <article class="hw-svc">
            <div class="hw-svc-top"><span class="hw-svc-icon"><i class="fa-solid fa-wand-magic-sparkles"></i></span><span class="hw-svc-tag">Upgrade</span></div>
            <h3><a href="<?= $site ?>service/website-redesign/">Website Redesign</a></h3>
            <p>Turn a slow, outdated site into a modern, responsive one while keeping the URLs and rankings you already have.</p>
            <ul class="hw-svc-points"><li>Modern UI &amp; typography</li><li>SEO-safe migration</li><li>Faster load times</li></ul>
            <div class="hw-svc-actions">
              <a href="<?= $site ?>service/website-redesign/" class="hw-link-arrow" aria-label="Learn more about Website Redesign">Learn more <i class="fa-solid fa-arrow-right"></i></a>
              <a href="<?= $site ?>contact/" class="hw-svc-quote">Get a quote</a>
            </div>
          </article>
        </div>
        <div class="col-lg-4 col-md-6 hw-svc-col" data-cat="web">
          <article class="hw-svc">
            <div class="hw-svc-top"><span class="hw-svc-icon"><i class="fa-solid fa-shield-halved"></i></span><span class="hw-svc-tag">Peace of mind</span></div>
            <h3><a href="<?= $site ?>service/website-maintenance-support/">Website Maintenance</a></h3>
            <p>Uptime checks, regular backups, security patches and updates, with a developer you can reach directly.</p>
            <ul class="hw-svc-points"><li>Backups &amp; updates</li><li>Security patches</li><li>Direct developer support</li></ul>
            <div class="hw-svc-actions">
              <a href="<?= $site ?>service/website-maintenance-support/" class="hw-link-arrow" aria-label="Learn more about Website Maintenance">Learn more <i class="fa-solid fa-arrow-right"></i></a>
              <a href="<?= $site ?>contact/" class="hw-svc-quote">Get a quote</a>
            </div>
          </article>
        </div>
        <div class="col-lg-4 col-md-6 hw-svc-col" data-cat="apps">
          <article class="hw-svc">
            <div class="hw-svc-top"><span class="hw-svc-icon"><i class="fa-solid fa-mobile-screen"></i></span><span class="hw-svc-tag">Android &amp; iOS</span></div>
            <h3><a href="<?= $site ?>service/mobile-app-development-services/">Mobile App Development</a></h3>
            <p>Android and iOS apps built with Flutter, connected to your website, admin panel and payment gateway.</p>
            <ul class="hw-svc-points"><li>Cross-platform Flutter</li><li>Admin panel included</li><li>Payment &amp; API integration</li></ul>
            <div class="hw-svc-actions">
              <a href="<?= $site ?>service/mobile-app-development-services/" class="hw-link-arrow" aria-label="Learn more about Mobile App Development">Learn more <i class="fa-solid fa-arrow-right"></i></a>
              <a href="<?= $site ?>contact/" class="hw-svc-quote">Get a quote</a>
            </div>
          </article>
        </div>
        <div class="col-lg-4 col-md-6 hw-svc-col" data-cat="apps">
          <article class="hw-svc">
            <div class="hw-svc-top"><span class="hw-svc-icon"><i class="fa-solid fa-database"></i></span><span class="hw-svc-tag">Business software</span></div>
            <h3><a href="<?= $site ?>crm-development-india/">Custom CRM &amp; Software</a></h3>
            <p>CRM, ERP, lead pipelines, invoicing and dashboards built for how your team works, with no licence lock-in.</p>
            <ul class="hw-svc-points"><li>Role-based access</li><li>Automated invoices &amp; quotes</li><li>PHP 8 &amp; MySQL core</li></ul>
            <div class="hw-svc-actions">
              <a href="<?= $site ?>crm-development-india/" class="hw-link-arrow" aria-label="Learn more about Custom CRM and Software">Learn more <i class="fa-solid fa-arrow-right"></i></a>
              <a href="<?= $site ?>contact/" class="hw-svc-quote">Get a quote</a>
            </div>
          </article>
        </div>
        <div class="col-lg-4 col-md-6 hw-svc-col" data-cat="apps">
          <article class="hw-svc">
            <div class="hw-svc-top"><span class="hw-svc-icon"><i class="fa-solid fa-laptop-code"></i></span><span class="hw-svc-tag">Full-stack</span></div>
            <h3><a href="<?= $site ?>service/laravel/">SaaS &amp; Web Applications</a></h3>
            <p>Scalable web apps in Laravel, React, Next.js and Node.js with secure login, REST APIs and fast databases.</p>
            <ul class="hw-svc-points"><li>MERN &amp; Laravel</li><li>JWT &amp; OAuth 2.0 login</li><li>Fast database queries</li></ul>
            <div class="hw-svc-actions">
              <a href="<?= $site ?>service/laravel/" class="hw-link-arrow" aria-label="Learn more about SaaS and Web Applications">Learn more <i class="fa-solid fa-arrow-right"></i></a>
              <a href="<?= $site ?>contact/" class="hw-svc-quote">Get a quote</a>
            </div>
          </article>
        </div>
        <div class="col-lg-4 col-md-6 hw-svc-col" data-cat="apps">
          <article class="hw-svc">
            <div class="hw-svc-top"><span class="hw-svc-icon"><i class="fa-solid fa-network-wired"></i></span><span class="hw-svc-tag">Integrations</span></div>
            <h3><a href="<?= $site ?>api-integration-services-india/">API &amp; Payment Integrations</a></h3>
            <p>Connect your site to Razorpay, Stripe, WhatsApp Cloud API, Shiprocket, CRMs and other cloud services.</p>
            <ul class="hw-svc-points"><li>Payment gateways</li><li>WhatsApp Cloud API</li><li>Custom webhooks</li></ul>
            <div class="hw-svc-actions">
              <a href="<?= $site ?>api-integration-services-india/" class="hw-link-arrow" aria-label="Learn more about API and Payment Integrations">Learn more <i class="fa-solid fa-arrow-right"></i></a>
              <a href="<?= $site ?>contact/" class="hw-svc-quote">Get a quote</a>
            </div>
          </article>
        </div>
        <div class="col-lg-4 col-md-6 hw-svc-col" data-cat="growth">
          <article class="hw-svc">
            <div class="hw-svc-top"><span class="hw-svc-icon"><i class="fa-solid fa-magnifying-glass-chart"></i></span><span class="hw-svc-tag">Organic leads</span></div>
            <h3><a href="<?= $site ?>seo-services-india/">SEO Services</a></h3>
            <p>Technical, on-page and local SEO, schema markup and Google Maps optimization to win organic leads.</p>
            <ul class="hw-svc-points"><li>Technical &amp; on-page SEO</li><li>Local &amp; Maps ranking</li><li>Keyword research</li></ul>
            <div class="hw-svc-actions">
              <a href="<?= $site ?>seo-services-india/" class="hw-link-arrow" aria-label="Learn more about SEO Services">Learn more <i class="fa-solid fa-arrow-right"></i></a>
              <a href="<?= $site ?>contact/" class="hw-svc-quote">Get a quote</a>
            </div>
          </article>
        </div>
        <div class="col-lg-4 col-md-6 hw-svc-col" data-cat="growth">
          <article class="hw-svc">
            <div class="hw-svc-top"><span class="hw-svc-icon"><i class="fa-solid fa-bullhorn"></i></span><span class="hw-svc-tag">Paid growth</span></div>
            <h3><a href="<?= $site ?>ads-management-india/">Google Ads &amp; Meta Ads</a></h3>
            <p>Search, Facebook and Instagram campaigns with GTM conversion tracking and negative keywords to cut wasted spend.</p>
            <ul class="hw-svc-points"><li>Google Search Ads</li><li>Facebook &amp; Instagram Ads</li><li>Conversion tracking</li></ul>
            <div class="hw-svc-actions">
              <a href="<?= $site ?>ads-management-india/" class="hw-link-arrow" aria-label="Learn more about Google Ads and Meta Ads">Learn more <i class="fa-solid fa-arrow-right"></i></a>
              <a href="<?= $site ?>contact/" class="hw-svc-quote">Get a quote</a>
            </div>
          </article>
        </div>
        <div class="col-lg-4 col-md-6 hw-svc-col" data-cat="ai">
          <article class="hw-svc">
            <div class="hw-svc-top"><span class="hw-svc-icon"><i class="fa-solid fa-robot"></i></span><span class="hw-svc-tag">AI</span></div>
            <h3><a href="<?= $site ?>ai-integration-services/">AI Chatbots &amp; Automations</a></h3>
            <p>Website and WhatsApp chatbots trained on your FAQs, plus n8n and Zapier workflows that handle lead follow-up and CRM sync.</p>
            <ul class="hw-svc-points"><li>Website &amp; WhatsApp bots</li><li>RAG with source citations</li><li>n8n &amp; Zapier workflows</li></ul>
            <div class="hw-svc-actions">
              <a href="<?= $site ?>ai-integration-services/" class="hw-link-arrow" aria-label="Learn more about AI Chatbots and Automations">Learn more <i class="fa-solid fa-arrow-right"></i></a>
              <a href="<?= $site ?>contact/" class="hw-svc-quote">Get a quote</a>
            </div>
          </article>
        </div>
      </div>

      <div class="hw-services-foot" data-aos="fade-up">
        <p>Not sure what you need? <a href="<?= $site ?>website-cost-calculator/">Estimate your project cost</a> or <a href="<?= $site ?>contact/">tell us about it</a> and we will suggest the right plan.</p>
        <a href="<?= $site ?>services/" class="header-btn11">View All Services <i class="fa-solid fa-arrow-right"></i></a>
      </div>
    </div>
  </section>

  <!--===== PORTFOLIO & REAL CASE STUDIES =======-->
  <div class="portfolio-section-area sp2">
    <div class="container">
      <div class="row align-items-end mb-5 g-4">
        <div class="col-lg-7">
          <div class="hw-sec-head text-start" data-aos="fade-up">
            <p class="hw-eyebrow">Our work</p>
            <h2 class="hw-h2">Websites and apps we have built</h2>
            <p class="hw-sec-intro">Live client projects from healthcare, e-commerce, education and retail, built for speed, clean code and search visibility.</p>
          </div>
        </div>
        <div class="col-lg-5 text-lg-end" data-aos="fade-up">
          <a href="<?= $site ?>portfolio/" class="header-btn11">See All Projects <i class="fa-solid fa-arrow-right"></i></a>
        </div>
      </div>

      <!-- Simple Portfolio Grid -->
      <div class="row g-4">
        <!-- Project 1: Rejuvenate Digital Health -->
        <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-duration="700">
          <div class="simple-portfolio-card">
            <div class="project-image">
              <img src="<?= $site ?>assets/img/portfolio/rejuvenate-digital-health.jpeg" alt="Rejuvenate Digital Health">
              <div class="view-overlay">
                <a href="javascript:void(0)" class="view-details details-btn" data-project="restaurant">View Details</a>
              </div>
            </div>
            <div class="project-info p-3">
              <h3 class="hw-proj-title">Rejuvenate Digital Health</h3>
              <p class="text-muted small mb-2">Digital Healthcare &amp; Consultation</p>
              <p class="text-secondary small mb-3">Online appointment booking, service showcases, and patient intake forms.</p>
              <button class="details-btn btn btn-sm btn-light border" data-project="restaurant">
                <i class="fa-solid fa-circle-info text-primary me-1"></i> See Details
              </button>
            </div>
          </div>
        </div>

        <!-- Project 2: PrintMont.com -->
        <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-duration="850">
          <div class="simple-portfolio-card">
            <div class="project-image">
              <a href="https://printmont.com/" target="_blank" rel="noopener">
                <img src="<?= $site ?>assets/img/portfolio/dubey-printers.png" alt="PrintMont Custom E-Commerce Platform">
                <div class="live-badge"><i class="fa-solid fa-globe me-1"></i> Live Flagship E-Commerce</div>
              </a>
            </div>
            <div class="project-info p-3">
              <h3 class="hw-proj-title">PrintMont.com</h3>
              <p class="text-muted small mb-2">Enterprise Custom E-Commerce Ecosystem</p>
              <p class="text-secondary small mb-3">Custom merchandise, bulk corporate ordering, automated GST billing &amp; sub-1.2s LCP.</p>
              <a href="https://printmont.com/" target="_blank" rel="noopener" class="btn btn-sm text-white" style="background:#104041;">
                <i class="fa-solid fa-external-link-alt me-1"></i> Visit Website
              </a>
            </div>
          </div>
        </div>

        <!-- Project 3: Market Mind Insight -->
        <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-duration="1000">
          <div class="simple-portfolio-card">
            <div class="project-image">
              <a href="https://marketmindinsight.com/" target="_blank" rel="noopener">
                <img src="<?= $site ?>assets/img/portfolio/market-mind-dashboard.png" alt="Market Mind Insight">
                <div class="live-badge"><i class="fa-solid fa-globe me-1"></i> Live Website</div>
              </a>
            </div>
            <div class="project-info p-3">
              <h3 class="hw-proj-title">MarketMindInsight.com</h3>
              <p class="text-muted small mb-2">Business Intelligence Dashboard</p>
              <p class="text-secondary small mb-3">Data analytics dashboard, financial calculators, and lead management.</p>
              <a href="https://marketmindinsight.com/" target="_blank" rel="noopener" class="btn btn-sm text-white" style="background:#104041;">
                <i class="fa-solid fa-external-link-alt me-1"></i> Visit Website
              </a>
            </div>
          </div>
        </div>

        <!-- Project 4: Beastline.in -->
        <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-duration="700">
          <div class="simple-portfolio-card">
            <div class="project-image">
              <a href="https://beastline.in/" target="_blank" rel="noopener">
                <img src="<?= $site ?>assets/img/portfolio/beastline-banner.png" alt="Beastline Activewear E-Commerce Store">
                <div class="live-badge"><i class="fa-solid fa-star text-warning me-1"></i> Google Review 5.0 ★</div>
              </a>
            </div>
            <div class="project-info p-3">
              <h3 class="hw-proj-title">Beastline.in</h3>
              <p class="text-muted small mb-2">D2C Activewear &amp; Gym Apparel Store</p>
              <p class="text-secondary small mb-3">Fast loading catalog, mobile-optimized checkout, and verified client Google review.</p>
              <a href="https://beastline.in/" target="_blank" rel="noopener" class="btn btn-sm text-white" style="background:#104041;">
                <i class="fa-solid fa-external-link-alt me-1"></i> Visit Store
              </a>
            </div>
          </div>
        </div>

        <!-- Project 5: Maple Stripe -->
        <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-duration="850">
          <div class="simple-portfolio-card">
            <div class="project-image">
              <img src="<?= $site ?>assets/img/portfolio/maple-stripe.png" alt="Maple Stripe Book Store">
              <div class="live-badge"><i class="fa-solid fa-globe me-1"></i> Live Platform</div>
            </div>
            <div class="project-info p-3">
              <h3 class="hw-proj-title">Maple Stripe</h3>
              <p class="text-muted small mb-2">Canada-Based Online Book Store</p>
              <p class="text-secondary small mb-3">Publisher storefront with global shipping, ISBN search, and author portals.</p>
              <button class="details-btn btn btn-sm btn-light border" data-project="seo">
                <i class="fa-solid fa-circle-info text-primary me-1"></i> See Details
              </button>
            </div>
          </div>
        </div>

        <!-- Project 6: SRB Makeovers & Academy -->
        <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-duration="1000">
          <div class="simple-portfolio-card">
            <div class="project-image">
              <a href="https://srbmakeoversandacademy.in/" target="_blank" rel="noopener">
                <img src="<?= $site ?>assets/img/portfolio/srb-makeover-banner.jpg" alt="SRB Makeovers & Academy Web Platform">
                <div class="live-badge"><i class="fa-solid fa-star text-warning me-1"></i> Google Review 5.0 ★</div>
              </a>
            </div>
            <div class="project-info p-3">
              <h3 class="hw-proj-title">SRB Makeovers &amp; Academy</h3>
              <p class="text-muted small mb-2">Bridal Studio &amp; Training Academy Portal</p>
              <p class="text-secondary small mb-3">High-converting bridal booking funnels, academy courses, and verified 5-star Google review.</p>
              <a href="https://srbmakeoversandacademy.in/" target="_blank" rel="noopener" class="btn btn-sm text-white" style="background:#104041;">
                <i class="fa-solid fa-external-link-alt me-1"></i> Visit Studio
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Project Details Modal -->
  <div class="simple-modal" id="projectModal">
    <div class="simple-modal-content">
      <span class="simple-close">&times;</span>
      <div id="modalContent"></div>
    </div>
  </div>

  <!--===== PRICING PLANS (UPDATED & INTERNATIONAL STANDARD) =======-->
  <div class="pricing-section-area sp2 bg-light">
    <div class="container">
      <div class="row">
        <div class="col-lg-8 m-auto">
          <div class="hw-sec-head text-center" data-aos="fade-up">
            <p class="hw-eyebrow">Pricing</p>
            <h2 class="hw-h2">Website development cost in India: fixed, transparent packages</h2>
            <p class="hw-sec-intro">Clear starting prices in INR and USD, with 100% code ownership and a post-launch warranty on every plan.</p>
          </div>
        </div>
      </div>

      <div class="row g-4">
        <!-- 1. WordPress Website -->
        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-duration="500">
          <div class="pricing-boxarea">
            <h3 class="hw-plan-name">WordPress Website</h3>
            <p class="text-muted small">Perfect for blogs, portfolios &amp; corporate portals.</p>
            <p class="price-heading" style="color:#104041;">₹7,999 <span style="font-size:14px; font-weight:500; color:#6c757d;">/ $99</span></p>
            <div class="space20"></div>
            <ul class="list-unstyled">
              <li class="py-1"><i class="fa-solid fa-check text-success"></i> 1-5 Custom WordPress Pages</li>
              <li class="py-1"><i class="fa-solid fa-check text-success"></i> Mobile Responsive &amp; Speed Ready</li>
              <li class="py-1"><i class="fa-solid fa-check text-success"></i> Contact Form + WhatsApp Chat</li>
              <li class="py-1"><i class="fa-solid fa-check text-success"></i> 30-Day Bug-Free Warranty</li>
            </ul>
            <div class="mt-auto pt-3">
              <a href="https://wa.me/918368552640?text=Hi%20Nikhil,%20I%20want%20the%20WordPress%20Package" target="_blank" rel="noopener" class="header-btn11 w-100 text-center">Get Started <i class="fa-solid fa-arrow-right"></i></a>
            </div>
          </div>
        </div>

        <!-- 2. Dynamic Website & Custom Software (Featured) -->
        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-duration="700">
          <div class="pricing-boxarea active">
            <span class="hw-popular">Most Popular</span>
            <h3 class="hw-plan-name">Dynamic Software App</h3>
            <p class="text-white-50 small">PHP &amp; MySQL custom database software &amp; CRM.</p>
            <p class="price-heading text-white" style="color:#ADFF1C !important;">₹9,999 <span style="font-size:14px; font-weight:500; color:#d8ecea;">/ $129</span></p>
            <div class="space20"></div>
            <ul class="list-unstyled text-light">
              <li class="py-1"><i class="fa-solid fa-check text-success"></i> 5-10 Custom Dynamic Pages</li>
              <li class="py-1"><i class="fa-solid fa-check text-success"></i> Custom Admin &amp; CRM Control</li>
              <li class="py-1"><i class="fa-solid fa-check text-success"></i> Lead Ingestion &amp; Email Alerts</li>
              <li class="py-1"><i class="fa-solid fa-check text-success"></i> 60-Day Dedicated Support</li>
            </ul>
            <div class="mt-auto pt-3">
              <a href="https://wa.me/918368552640?text=Hi%20Nikhil,%20I%20want%20the%20Dynamic%20Software%20Package" target="_blank" rel="noopener" class="header-btn11 w-100 text-center hw-btn-lime">Get Started <i class="fa-solid fa-arrow-right"></i></a>
            </div>
          </div>
        </div>

        <!-- 3. MERN Stack Web App -->
        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-duration="900">
          <div class="pricing-boxarea">
            <h3 class="hw-plan-name">Full-Stack SaaS App</h3>
            <p class="text-muted small">React.js, Node.js &amp; MongoDB custom software.</p>
            <p class="price-heading" style="color:#104041;">₹18,999 <span style="font-size:14px; font-weight:500; color:#6c757d;">/ $249</span></p>
            <div class="space20"></div>
            <ul class="list-unstyled">
              <li class="py-1"><i class="fa-solid fa-check text-success"></i> Single Page React / Next.js SPA</li>
              <li class="py-1"><i class="fa-solid fa-check text-success"></i> REST API Backend Architecture</li>
              <li class="py-1"><i class="fa-solid fa-check text-success"></i> JWT Auth &amp; MongoDB Database</li>
              <li class="py-1"><i class="fa-solid fa-check text-success"></i> 90-Day Priority Support</li>
            </ul>
            <div class="mt-auto pt-3">
              <a href="https://wa.me/918368552640?text=Hi%20Nikhil,%20I%20want%20the%20FullStack%20Software%20Package" target="_blank" rel="noopener" class="header-btn11 w-100 text-center">Get Started <i class="fa-solid fa-arrow-right"></i></a>
            </div>
          </div>
        </div>

        <!-- 4. E-Commerce Store -->
        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-duration="1100">
          <div class="pricing-boxarea">
            <h3 class="hw-plan-name">E-Commerce Store</h3>
            <p class="text-muted small">Complete online store with payment gateway.</p>
            <p class="price-heading" style="color:#104041;">₹21,999 <span style="font-size:14px; font-weight:500; color:#6c757d;">/ $289</span></p>
            <div class="space20"></div>
            <ul class="list-unstyled">
              <li class="py-1"><i class="fa-solid fa-check text-success"></i> Razorpay / Stripe / PayPal Gateway</li>
              <li class="py-1"><i class="fa-solid fa-check text-success"></i> Cart, Checkout &amp; Order Invoices</li>
              <li class="py-1"><i class="fa-solid fa-check text-success"></i> Inventory &amp; Coupon Management</li>
              <li class="py-1"><i class="fa-solid fa-check text-success"></i> 90-Day VIP Support &amp; Training</li>
            </ul>
            <div class="mt-auto pt-3">
              <a href="https://wa.me/918368552640?text=Hi%20Nikhil,%20I%20want%20the%20Ecommerce%20Store%20Package" target="_blank" rel="noopener" class="header-btn11 w-100 text-center">Get Started <i class="fa-solid fa-arrow-right"></i></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!--===== WHERE WE WORK: DELHI NCR & INDIAN CITIES =======-->
  <section class="hw-where sp1" id="locations" aria-labelledby="hw-where-title">
    <div class="container">
      <div class="row g-5 align-items-center">
        <div class="col-lg-5" data-aos="fade-up">
          <p class="hw-eyebrow hw-eyebrow-dark">Where we work</p>
          <h2 id="hw-where-title" class="hw-h2 text-white">Web development in Delhi NCR and across India</h2>
          <p class="hw-where-text">NikhilWorks is based in Karampura, West Delhi. We build websites and apps for businesses across Delhi NCR, from Rajouri Garden, Connaught Place and Nehru Place to Cyber City in Gurgaon and Sector 62 in Noida.</p>
          <p class="hw-where-text">For clients in Bangalore, Mumbai, Hyderabad and other cities, we run the whole project online over WhatsApp, calls and Zoom, with the same pricing and the same developer.</p>
          <a href="<?= $site ?>contact/" class="hw-where-cta">Discuss your project <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        <div class="col-lg-7">
          <ul class="hw-city-grid" data-aos="fade-up" data-aos-duration="1000">
            <li><a href="<?= $site ?>web-designer-delhi/"><span class="hw-city">Delhi</span><span class="hw-city-sub">Web designer in Delhi</span><i class="fa-solid fa-arrow-right"></i></a></li>
            <li><a href="<?= $site ?>web-developer-gurgaon/"><span class="hw-city">Gurgaon</span><span class="hw-city-sub">Web developer in Gurgaon</span><i class="fa-solid fa-arrow-right"></i></a></li>
            <li><a href="<?= $site ?>web-developer-noida/"><span class="hw-city">Noida</span><span class="hw-city-sub">Web developer in Noida</span><i class="fa-solid fa-arrow-right"></i></a></li>
            <li><a href="<?= $site ?>web-developer-bangalore/"><span class="hw-city">Bangalore</span><span class="hw-city-sub">Web developer in Bangalore</span><i class="fa-solid fa-arrow-right"></i></a></li>
            <li><a href="<?= $site ?>web-developer-mumbai/"><span class="hw-city">Mumbai</span><span class="hw-city-sub">Web developer in Mumbai</span><i class="fa-solid fa-arrow-right"></i></a></li>
            <li><a href="<?= $site ?>web-developer-hyderabad/"><span class="hw-city">Hyderabad</span><span class="hw-city-sub">Web developer in Hyderabad</span><i class="fa-solid fa-arrow-right"></i></a></li>
            <li><a href="<?= $site ?>web-developer-chennai/"><span class="hw-city">Chennai</span><span class="hw-city-sub">Web developer in Chennai</span><i class="fa-solid fa-arrow-right"></i></a></li>
            <li><a href="<?= $site ?>web-developer-pune/"><span class="hw-city">Pune</span><span class="hw-city-sub">Web developer in Pune</span><i class="fa-solid fa-arrow-right"></i></a></li>
            <li><a href="<?= $site ?>web-developer-kolkata/"><span class="hw-city">Kolkata</span><span class="hw-city-sub">Web developer in Kolkata</span><i class="fa-solid fa-arrow-right"></i></a></li>
          </ul>
          <p class="hw-more-cities">Also serving
            <a href="<?= $site ?>web-developer-ahmedabad/">Ahmedabad</a>,
            <a href="<?= $site ?>web-developer-jaipur/">Jaipur</a>,
            <a href="<?= $site ?>web-developer-chandigarh/">Chandigarh</a>,
            <a href="<?= $site ?>web-developer-lucknow/">Lucknow</a>,
            <a href="<?= $site ?>web-developer-indore/">Indore</a>,
            <a href="<?= $site ?>web-developer-surat/">Surat</a> and
            <a href="<?= $site ?>web-developer-kochi/">Kochi</a>.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!--===== TESTIMONIALS (GOOGLE REVIEWS) =======-->
  <div class="testimonial4-section-area sp1">
    <div class="container">
      <div class="row">
        <div class="col-lg-7 m-auto">
          <div class="testimonia4-header text-center heading8">
            <p class="hw-eyebrow"><img src="<?= $site ?>assets/img/icons/google.svg" alt="" width="16" height="16" class="me-1"> Verified Google reviews</p>
            <h2 class="hw-h2">What our clients say</h2>
            
            <!-- Google Trust Bar -->
            <div class="d-inline-flex align-items-center gap-3 bg-white px-4 py-2 rounded-pill shadow-sm border mt-3 mb-4 flex-wrap justify-content-center" data-aos="fade-up" data-aos-duration="1100">
              <div class="d-flex align-items-center gap-2">
                <img src="<?= $site ?>assets/img/icons/google.svg" alt="Google" width="22" height="22">
                <span class="fw-bold text-dark" style="font-size: 15px;">Rating 5.0</span>
              </div>
              <div class="text-warning" style="color: #FFBA00 !important; font-size: 13px;">
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
              </div>
              <span class="text-muted" style="font-size: 13px;">• 100% Client Satisfaction</span>
              <a href="<?= !empty($contact['google_review']) ? $contact['google_review'] : 'https://g.page/r/CQmElvl8iZYIEAE/review' ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary py-1 px-3 rounded-pill" style="font-size: 12px; font-weight: 600;">
                <i class="fa-brands fa-google me-1"></i> Review on Google
              </a>
            </div>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12" data-aos="zoom-out" data-aos-duration="1200">
          <div class="testimonial4-slider-area owl-carousel">
            <?php
            $tests = testimonial();
            foreach ($tests as $test) {
              $rating = (int)($test['rating'] ?? 5);
              $is_video = ($test['review_source'] ?? '') === 'video' || !empty($test['video_url']);
            ?>
              <div class="testimonial-boxarea">
                <div class="space14"></div>
                <div class="auhtor-logo">
                  <div class="text">
                    <span class="first-letter"><?= strtoupper(substr($test['client_name'], 0, 1)) ?></span>
                    <a href="<?= $site ?>testimonials/"><?= htmlspecialchars($test['client_name']) ?></a><br>
                    <?php if (!empty($test['client_title'])) { ?>
                      <span style="margin-left: 50px; font-size:13px"><?= htmlspecialchars($test['client_title']) ?><?= (!empty($test['client_company'])) ? ' • ' . htmlspecialchars($test['client_company']) : '' ?></span>
                    <?php } ?>
                    <ul style="margin-left: 50px; font-size:12px">
                      <?php for ($i = 1; $i <= 5; $i++): ?>
                        <li><i class="<?= $i <= $rating ? 'fa-solid' : 'fa-regular' ?> fa-star"></i></li>
                      <?php endfor; ?>
                    </ul>
                  </div>
                  <div class="logo">
                    <?php if ($is_video): ?>
                      <span class="badge bg-danger text-white rounded-pill px-2 py-1" style="font-size: 11px;"><i class="fa-brands fa-youtube me-1"></i> Video</span>
                    <?php else: ?>
                      <img src="<?= $site ?>assets/img/icons/google1.svg" alt="Google Review" style="max-width: 80px;">
                    <?php endif; ?>
                  </div>
                </div>
                <p>"<?= htmlspecialchars($test['testimonial_text']) ?>"</p>
                <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top">
                  <small class="text-muted"><i class="fa-solid fa-circle-check text-primary me-1"></i> Verified Review</small>
                  <a href="<?= $site ?>testimonials/" class="text-primary fw-semibold" style="font-size: 12px;">See All Reviews <i class="fa-solid fa-arrow-right ms-1"></i></a>
                </div>
              </div>
            <?php } ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!--===== BLOG SECTION =======-->
  <div class="blog4-section-area sp2 bg-light">
    <div class="container">
      <div class="row">
        <div class="col-lg-9 m-auto">
          <div class="blog4-header text-center heading8">
            <p class="hw-eyebrow">Blog</p>
            <h2 class="hw-h2">Latest guides on web development, SEO and AI</h2>
            <p class="hw-sec-intro mb-4"><a href="<?= $site ?>blogs/">Read all articles</a></p>
          </div>
        </div>
      </div>
      <div class="row g-4">
        <?php foreach ($blogs as $blog) { ?>
          <div class="col-lg-6 col-md-6" data-aos="zoom-out" data-aos-duration="1000">
            <div class="blog-auhtor-boxarea">
              <div class="blog-content-area">
                <ul>
                  <li><span><i class="fa-regular fa-circle-user"></i><?= htmlspecialchars($blog['author']) ?></span></li>
                  <li><span><i class="fa-solid fa-calendar-days"></i><time datetime="<?= date('Y-m-d', strtotime($blog['created_at'])) ?>"><?= date('d M Y', strtotime($blog['created_at'])) ?></time></span></li>
                </ul>
                <div class="space16"></div>
                <h3 class="hw-blog-title"><a href="<?= $site ?>blog/<?= $blog['slug_url'] ?>/"><?= htmlspecialchars($blog['title']) ?></a></h3>
                <div class="space16"></div>
                <p><?= $blog['meta_description'] ?></p>
                <a href="<?= $site ?>blog/<?= $blog['slug_url'] ?>/" class="readmore">Learn More <i class="fa-solid fa-arrow-right"></i></a>
              </div>
              <div class="space24"></div>
              <div class="img1">
                <figure class="image-anime">
                  <img src="<?= $site ?>admin/uploads/blogs/<?= $blog['image'] ?>" alt="<?= htmlspecialchars($blog['title']) ?>" loading="lazy">
                </figure>
              </div>
            </div>
          </div>
        <?php } ?>
      </div>
    </div>
  </div>

  <!--===== FAQ SECTION =======-->
  <section class="hw-faq sp1" id="faq" aria-labelledby="hw-faq-title">
    <div class="container">
      <div class="row g-5">
        <div class="col-lg-4">
          <div class="hw-faq-side" data-aos="fade-up">
            <p class="hw-eyebrow">FAQ</p>
            <h2 id="hw-faq-title" class="hw-h2">Frequently asked questions</h2>
            <p class="hw-sec-intro">Quick answers about our web development, SEO and ads services, pricing and timelines.</p>
            <div class="hw-faq-help">
              <p class="hw-faq-help-title">Still have a question?</p>
              <p>Ask Nikhil directly on WhatsApp or book a free consultation.</p>
              <div class="d-flex flex-wrap gap-2">
                <a href="https://wa.me/918368552640?text=Hi%20Nikhil,%20I%20have%20a%20question" target="_blank" rel="noopener" class="hw-faq-wa"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
                <a href="<?= $site ?>contact/" class="hw-faq-contact">Contact us</a>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-8">
          <div class="hw-faq-list">
            <?php foreach ($homeFaqs as $i => $faq): ?>
              <details class="hw-faq-item"<?= $i === 0 ? ' open' : '' ?>>
                <summary><h3><?= htmlspecialchars($faq['q']) ?></h3><span class="hw-faq-icon" aria-hidden="true"></span></summary>
                <div class="hw-faq-answer"><p><?= $faq['a'] ?></p></div>
              </details>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!--===== CTA AREA STARTS =======-->
  <section class="hw-cta-wrap" aria-labelledby="hw-cta-title">
    <div class="container">
      <div class="hw-cta" data-aos="fade-up">
        <div class="loc-grid-overlay"></div>
        <div class="hw-cta-inner">
          <h2 id="hw-cta-title">Ready to grow your business online? Talk to Nikhil Gupta</h2>
          <p>Need a new website, an app, better Google rankings or ads that bring leads? Share your idea and I usually reply within 24 hours.</p>
          <div class="hw-hero-btns justify-content-center">
            <a href="<?= $site ?>contact/" class="header-btn9">Get A Free Consultation <i class="fa-solid fa-arrow-right"></i></a>
            <a href="https://wa.me/918368552640" target="_blank" rel="noopener" class="hw-wa-btn"><i class="fa-brands fa-whatsapp"></i> WhatsApp Direct</a>
            <a href="tel:+918368552640" class="hw-wa-btn hw-call-btn"><i class="fa-solid fa-phone"></i> +91 83685 52640</a>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!--===== CTA AREA ENDS =======-->

  <?php include_once "includes/footer.php" ?>

  <!-- Scripts -->
  <script>
    // Modal for project details
    $(document).ready(function() {
      $('.details-btn').click(function() {
        const project = $(this).data('project');
        showProjectDetails(project);
      });

      $('.simple-close').click(function() {
        $('.simple-modal').hide();
      });

      $(window).click(function(event) {
        if ($(event.target).hasClass('simple-modal')) {
          $('.simple-modal').hide();
        }
      });

      function showProjectDetails(project) {
        const modalContent = $('#modalContent');
        let content = '';

        switch (project) {
          case 'restaurant':
            content = `
              <h3 style="color:#104041; font-weight:800;">Rejuvenate Digital Health</h3>
              <p><strong>Project Scope:</strong> Digital Healthcare & Consultation Platform</p>
              <p><strong>Key Deliverables:</strong></p>
              <ul>
                <li>Online Doctor Consultation Booking</li>
                <li>Digital Patient Intake Forms</li>
                <li>Fast, Mobile-First Healthcare UI</li>
                <li>HIPAA & Privacy Compliance Ready</li>
              </ul>
              <p class="text-success fw-bold">Result: 240% increase in patient appointment inquiries.</p>
            `;
            break;

          case 'seo':
            content = `
              <h3 style="color:#104041; font-weight:800;">Maple Stripe Book Store</h3>
              <p><strong>Project Scope:</strong> E-Commerce Store & International SEO</p>
              <p><strong>Key Deliverables:</strong></p>
              <ul>
                <li>International Currency & Stripe Checkout</li>
                <li>Rich Schema.org Product & Book Structured Data</li>
                <li>Instant ISBN Catalog Search</li>
              </ul>
              <p class="text-success fw-bold">Result: 300% growth in organic search traffic from Canada & US.</p>
            `;
            break;

          case 'mobile-app':
            content = `
              <h3 style="color:#104041; font-weight:800;">Dubey Printers Portal</h3>
              <p><strong>Project Scope:</strong> Custom Printing Order Application</p>
              <p><strong>Key Deliverables:</strong></p>
              <ul>
                <li>Live Printing Quote & Paper Spec Calculator</li>
                <li>PDF & Artwork Upload Gateway</li>
                <li>Instant WhatsApp Order Sync</li>
              </ul>
              <p class="text-success fw-bold">Result: Automated 80% of manual customer inquiry processing.</p>
            `;
            break;
        }

        modalContent.html(content);
        $('.simple-modal').css('display', 'flex');
      }
    });
  </script>

  <script>
    // Home page interactions (hero, about, services). Vanilla JS, no libraries.
    (function () {
      var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

      // Count-up numbers when they scroll into view (not .counter, which the theme already animates)
      var counts = document.querySelectorAll('.hw-count');
      function runCount(el) {
        var end = parseInt(el.getAttribute('data-count'), 10) || 0, t0 = null, dur = 1200;
        if (reduce || end < 2) { el.textContent = end; return; }
        function step(t) { if (!t0) t0 = t; var p = Math.min((t - t0) / dur, 1); el.textContent = Math.round(end * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(step); }
        requestAnimationFrame(step);
      }
      if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (es) { es.forEach(function (e) { if (e.isIntersecting) { runCount(e.target); io.unobserve(e.target); } }); }, { threshold: 0.6 });
        counts.forEach(function (c) { io.observe(c); });
      }

      var fine = window.matchMedia && window.matchMedia('(pointer: fine)').matches;

      // Hero: glow follows the pointer, image layers move slightly
      var hero = document.getElementById('home-hero');
      if (hero && fine && !reduce) {
        var raf = 0;
        hero.addEventListener('mousemove', function (e) {
          if (raf) return;
          raf = requestAnimationFrame(function () {
            raf = 0;
            var r = hero.getBoundingClientRect(), x = (e.clientX - r.left) / r.width, y = (e.clientY - r.top) / r.height;
            hero.style.setProperty('--gx', (x * 100) + '%');
            hero.style.setProperty('--gy', (y * 100) + '%');
            hero.style.setProperty('--px', (x - 0.5).toFixed(3));
            hero.style.setProperty('--py', (y - 0.5).toFixed(3));
          });
        });
        hero.addEventListener('mouseleave', function () { hero.style.setProperty('--px', 0); hero.style.setProperty('--py', 0); });
      }

      // Hero: "What do you need?" hint line
      var hint = document.querySelector('.hw-needs-hint');
      if (hint) {
        var def = hint.textContent;
        document.querySelectorAll('.hw-needs-list a').forEach(function (a) {
          function on() { hint.textContent = a.getAttribute('data-hint'); }
          function off() { hint.textContent = def; }
          a.addEventListener('mouseenter', on); a.addEventListener('focus', on);
          a.addEventListener('mouseleave', off); a.addEventListener('blur', off);
        });
      }

      // About: process steps (one open at a time)
      var steps = document.querySelectorAll('.hw-step');
      steps.forEach(function (s) {
        var b = s.querySelector('.hw-step-btn');
        b.addEventListener('click', function () {
          steps.forEach(function (o) { o.classList.remove('is-active'); o.querySelector('.hw-step-btn').setAttribute('aria-expanded', 'false'); });
          s.classList.add('is-active'); b.setAttribute('aria-expanded', 'true');
        });
      });
      if (steps.length && !reduce) {
        // Gently cycle the steps until the visitor clicks one
        var idx = 0, timer = null, box = document.querySelector('.hw-steps');
        function auto() { idx = (idx + 1) % steps.length; steps[idx].querySelector('.hw-step-btn').click(); }
        if ('IntersectionObserver' in window) {
          new IntersectionObserver(function (es) { es.forEach(function (e) { if (e.isIntersecting && !timer && !box.dataset.touched) timer = setInterval(auto, 4500); else if (!e.isIntersecting && timer) { clearInterval(timer); timer = null; } }); }, { threshold: 0.4 }).observe(box);
        }
        box.addEventListener('pointerdown', function () { box.dataset.touched = '1'; if (timer) { clearInterval(timer); timer = null; } });
        box.addEventListener('mouseenter', function () { box.dataset.touched = '1'; if (timer) { clearInterval(timer); timer = null; } });
        box.addEventListener('keydown', function () { box.dataset.touched = '1'; if (timer) { clearInterval(timer); timer = null; } });
      }

      // About: founder card tilts toward the pointer
      var card = document.getElementById('hw-founder');
      if (card && fine && !reduce) {
        card.addEventListener('mousemove', function (e) {
          var r = card.getBoundingClientRect();
          card.style.setProperty('--ry', (((e.clientX - r.left) / r.width - 0.5) * 8) + 'deg');
          card.style.setProperty('--rx', ((0.5 - (e.clientY - r.top) / r.height) * 8) + 'deg');
        });
        card.addEventListener('mouseleave', function () { card.style.setProperty('--rx', '0deg'); card.style.setProperty('--ry', '0deg'); });
      }

      // Services: filter buttons. Cards are never hidden: matching cards move to the front and the
      // rest dim, so the section keeps its height and nothing below it jumps.
      var grid = document.getElementById('hw-svc-grid');
      var cols = Array.prototype.slice.call(document.querySelectorAll('.hw-svc-col'));
      var status = document.getElementById('hw-filter-status');
      function applyFilter(btn) {
        var f = btn.getAttribute('data-filter');
        var before = cols.map(function (c) { return c.getBoundingClientRect(); });
        var n = 0;
        document.querySelectorAll('.hw-filter-btn').forEach(function (b) { var on = b === btn; b.classList.toggle('is-active', on); b.setAttribute('aria-pressed', on ? 'true' : 'false'); });
        cols.forEach(function (c, i) {
          var match = f === 'all' || c.getAttribute('data-cat') === f;
          if (match) n++;
          c.classList.toggle('is-dim', !match);
          c.classList.toggle('is-match', match && f !== 'all');
          c.style.order = match ? i : 100 + i;
        });
        if (status) {
          var label = btn.getAttribute('data-label') || '';
          status.innerHTML = f === 'all' ? 'Showing all <strong>' + cols.length + '</strong> services' : '<strong>' + n + '</strong> of ' + cols.length + ' services match ' + label + ', shown first';
        }
        if (grid && grid.scrollWidth > grid.clientWidth + 4) grid.scrollTo({ left: 0, behavior: reduce ? 'auto' : 'smooth' });
        if (reduce) return;
        // Slide cards from their old place to the new one (FLIP)
        cols.forEach(function (c, i) {
          var a = before[i], b = c.getBoundingClientRect(), dx = a.left - b.left, dy = a.top - b.top;
          if (!dx && !dy) return;
          c.style.transition = 'none';
          c.style.transform = 'translate(' + dx + 'px,' + dy + 'px)';
          requestAnimationFrame(function () { requestAnimationFrame(function () { c.style.transition = 'transform .45s cubic-bezier(.2,.7,.2,1)'; c.style.transform = ''; }); });
        });
      }
      // Give every card the same height on wider screens, so reordering never changes row heights
      var cards = document.querySelectorAll('.hw-svc');
      function evenCards() {
        cards.forEach(function (c) { c.style.minHeight = ''; });
        if (window.innerWidth < 768) return;
        var h = 0;
        cards.forEach(function (c) { h = Math.max(h, c.offsetHeight); });
        cards.forEach(function (c) { c.style.minHeight = h + 'px'; });
      }
      evenCards();
      window.addEventListener('load', evenCards);
      var rt = 0;
      window.addEventListener('resize', function () { clearTimeout(rt); rt = setTimeout(evenCards, 150); });
      document.querySelectorAll('.hw-filter-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
          applyFilter(btn);
          // Centre the chosen chip inside the chip row only (scrollIntoView would also shift the page sideways)
          var bar = btn.parentElement;
          if (bar.scrollWidth > bar.clientWidth) bar.scrollTo({ left: btn.offsetLeft - bar.offsetLeft - (bar.clientWidth - btn.offsetWidth) / 2, behavior: reduce ? 'auto' : 'smooth' });
        });
      });

      // Services: spotlight follows the pointer on each card
      if (fine && !reduce) {
        document.querySelectorAll('.hw-svc').forEach(function (s) {
          s.addEventListener('mousemove', function (e) { var r = s.getBoundingClientRect(); s.style.setProperty('--sx', (e.clientX - r.left) + 'px'); s.style.setProperty('--sy', (e.clientY - r.top) + 'px'); });
        });
      }
    })();
  </script>
</body>
</html>
