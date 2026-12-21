<?php
// Extra sections for the four Delhi service pages (Dec 2026 SEO plan).
// Meta lives in data/locations-india.php, intro + FAQs in data/locations-india-content.php,
// rendering in includes/delhi-service.php. Prices match the homepage OfferCatalog,
// pricing.php and data/services-ads.php (ads-management-india).
return [
  'website-development-company-delhi' => [
    'included_heading' => 'What we build for Delhi companies',
    'included' => [
      'Business websites with an admin panel to edit pages, products and prices',
      'Dealer, vendor and customer portals with logins and separate access for each role',
      'Custom CRMs for leads, follow-ups and WhatsApp notifications',
      'Booking and appointment systems for clinics, salons and coaching institutes',
      'Payment, SMS, WhatsApp, shipping and GST integrations',
    ],
    'price_heading' => 'What it costs',
    'price' => 'A dynamic website with an admin panel starts at ₹9,999 and a React and Node.js web app at ₹18,999. Portals and CRMs are quoted after a scoping call, in writing, before any work starts.',
    'proof' => [
      ['client' => 'Rejuvenate Digital Health', 'what' => 'Healthcare platform with ABHA integration, e-prescriptions and student health portals for 30+ institutions.', 'slug' => 'rejuvenate-digital-health'],
      ['client' => 'Bazaar Sync', 'what' => 'Real-time trading and backtesting platform that processes live market feeds in under 85ms.', 'slug' => 'bazaar-sync-trading-engine'],
    ],
    'related' => [
      ['label' => 'Custom PHP development', 'path' => 'service/custom-php-development-/'],
      ['label' => 'CRM development in India', 'path' => 'crm-development-india/'],
      ['label' => 'API integrations', 'path' => 'payment-gateway-integration-india/'],
      ['label' => 'Website redesign', 'path' => 'service/website-redesign/'],
    ],
  ],
  'ecommerce-website-development-delhi' => [
    'included_heading' => 'What every Delhi store gets',
    'included' => [
      'Product catalogue with variants such as size, colour and material',
      'Wholesale options: minimum order quantity, tiered prices and bulk enquiry forms',
      'Razorpay with UPI, cards, net banking and cash on delivery',
      'Automatic GST invoices and order alerts by email or WhatsApp',
      'Shipping and order tracking integration',
      'SEO-ready product and category pages that load fast on mobile',
    ],
    'price_heading' => 'What it costs',
    'price' => 'A custom e-commerce store starts at ₹21,999. Large catalogues, custom product builders or marketplace features are quoted after we see your product list.',
    'proof' => [
      ['client' => 'PrintMont.com', 'what' => 'Custom merchandise and bulk-order store with GST invoicing and a 1.18s mobile load time.', 'slug' => 'printmont-ecommerce-ecosystem'],
      ['client' => 'Beastline Activewear', 'what' => 'D2C gym apparel store with fast mobile checkout, live in 3 weeks.', 'slug' => 'beastline-activewear'],
    ],
    'related' => [
      ['label' => 'E-commerce development service', 'path' => 'service/ecommerce/'],
      ['label' => 'Payment gateway integration', 'path' => 'payment-gateway-integration-india/'],
      ['label' => 'Shipping and logistics API integration', 'path' => 'shipping-logistics-api-integration-india/'],
      ['label' => 'Website maintenance', 'path' => 'service/website-maintenance-support/'],
    ],
  ],
  'seo-freelancer-delhi' => [
    'included_heading' => 'What the SEO work covers',
    'included' => [
      'Google Business Profile setup, categories, services and regular posts',
      'Locality pages for the Delhi areas you serve',
      'Technical fixes: page speed, indexing, redirects and schema',
      'Keyword research in English and Hinglish',
      'Title, heading and content updates on your key pages',
      'Business listings on directories such as Justdial and IndiaMART',
    ],
    'price_heading' => 'How SEO is priced',
    'price' => 'SEO is quoted per month after an audit, because the work depends on your competition and how many areas you target. You can start with the free SEO auditor tool or ask for a manual audit of your website.',
    'proof_links' => [
      ['label' => 'Free SEO auditor tool', 'path' => 'seo-auditor/'],
      ['label' => 'How to rank your website on Google in India', 'path' => 'blog/how-to-rank-your-website-on-google-in-india-in-2026-complete-seo-guide/'],
    ],
    'related' => [
      ['label' => 'SEO services in India', 'path' => 'seo-services-india/'],
      ['label' => 'SEO service details', 'path' => 'service/search-engine-optimization/'],
      ['label' => 'Website redesign', 'path' => 'service/website-redesign/'],
    ],
  ],
  'google-ads-freelancer-delhi' => [
    'included_heading' => 'What the ads work covers',
    'included' => [
      'Google Search and Performance Max campaigns',
      'Location targeting by Delhi area or distance from your shop',
      'Meta ads on Facebook and Instagram',
      'Call, WhatsApp and form conversion tracking',
      'Landing pages built and tested for mobile',
      'Regular checks on search terms to cut wasted spend',
    ],
    'price_heading' => 'What it costs',
    'price' => 'Ads management starts at ₹10,000 a month. Your ad budget is paid to Google or Meta from your own ad account, so you always see the real spend.',
    'proof_links' => [
      ['label' => 'Google and Meta ads management in India', 'path' => 'ads-management-india/'],
      ['label' => 'Landing page design', 'path' => 'service/landing-page-design/'],
    ],
    'related' => [
      ['label' => 'Social media marketing', 'path' => 'service/social-media-marketing/'],
      ['label' => 'SEO freelancer in Delhi', 'path' => 'seo-freelancer-delhi/'],
    ],
  ],
];
