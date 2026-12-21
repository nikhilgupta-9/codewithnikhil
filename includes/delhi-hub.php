<?php
/**
 * Delhi hub sections for /web-designer-delhi/ only (Dec 2026 SEO plan).
 * Rendered by location-india.php when $page === 'web-designer-delhi'.
 * Prices match the packages in index.php (OfferCatalog) and the pricing page.
 */

if (!function_exists('nw_delhi_hub')) {
  function nw_delhi_hub(string $site): string
  {
    $h = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
    $u = fn($path) => $h(rtrim($site, '/') . '/' . ltrim($path, '/'));

    $packages = [
      ['name' => 'WordPress website', 'price' => '₹7,999', 'for' => 'Shops, clinics, coaching institutes and service businesses that need a clean site they can update themselves.', 'link' => 'service/wordpress/'],
      ['name' => 'Dynamic PHP website with admin panel', 'price' => '₹9,999', 'for' => 'Traders and manufacturers who want a product catalogue, enquiry forms and their own admin.', 'link' => 'service/dynamic-website/'],
      ['name' => 'Web app (React and Node.js)', 'price' => '₹18,999', 'for' => 'Startups and teams that need logins, dashboards or a custom tool.', 'link' => 'service/mern-stack/'],
      ['name' => 'E-commerce store', 'price' => '₹21,999', 'for' => 'Brands selling online with UPI and card payments, GST invoices and order tracking.', 'link' => 'service/ecommerce/'],
    ];

    $work = [
      ['client' => 'PrintMont.com', 'what' => 'Custom merchandise and bulk-order store with GST invoicing and a 1.18s mobile load time.', 'slug' => 'printmont-ecommerce-ecosystem'],
      ['client' => 'Beastline Activewear', 'what' => 'D2C gym apparel store with fast mobile checkout, launched in 3 weeks.', 'slug' => 'beastline-activewear'],
      ['client' => 'Rejuvenate Digital Health', 'what' => 'Healthcare platform with ABHA integration, e-prescriptions and student health portals.', 'slug' => 'rejuvenate-digital-health'],
      ['client' => 'SRB Makeovers & Academy', 'what' => 'Bridal studio and makeup academy in West Delhi, with booking and course enquiry pages, live in 2 weeks.', 'slug' => 'srb-makeover-academy'],
    ];

    $steps = [
      ['t' => 'Free call or meeting', 'd' => 'A video call, or a meeting at your office or shop in Delhi NCR, to understand what the website has to do.'],
      ['t' => 'Fixed written quote', 'd' => 'You get the scope, pages, features and price in writing before any work starts.'],
      ['t' => 'Design you approve', 'd' => 'You see the design for the home page and one inner page and ask for changes before we build the rest.'],
      ['t' => 'Build and test on your phone', 'd' => 'We build the site, connect WhatsApp, UPI or Razorpay where needed, and you test it on your own phone.'],
      ['t' => 'Launch and handover', 'd' => 'We launch, match your details to your Google Business Profile and show you how to update prices, photos and timings.'],
    ];

    $ncr = [
      ['label' => 'Web developer in Gurgaon', 'path' => 'web-developer-gurgaon/'],
      ['label' => 'Web developer in Noida', 'path' => 'web-developer-noida/'],
      ['label' => 'Healthcare website design in Delhi', 'path' => 'healthcare-website-design-delhi/'],
      ['label' => 'Healthcare website design in Gurgaon', 'path' => 'healthcare-website-design-gurgaon/'],
      ['label' => 'Healthcare website design in Noida', 'path' => 'healthcare-website-design-noida/'],
      ['label' => 'Web developer in India', 'path' => 'web-developer-india/'],
    ];

    $services = [
      ['label' => 'Website development company in Delhi', 'path' => 'website-development-company-delhi/'],
      ['label' => 'E-commerce website development in Delhi', 'path' => 'ecommerce-website-development-delhi/'],
      ['label' => 'SEO freelancer in Delhi', 'path' => 'seo-freelancer-delhi/'],
      ['label' => 'Google Ads freelancer in Delhi', 'path' => 'google-ads-freelancer-delhi/'],
      ['label' => 'Business website', 'path' => 'service/business-website/'],
      ['label' => 'Website redesign', 'path' => 'service/website-redesign/'],
      ['label' => 'Website maintenance', 'path' => 'service/website-maintenance-support/'],
      ['label' => 'SEO services', 'path' => 'seo-services-india/'],
      ['label' => 'Google and Meta ads', 'path' => 'ads-management-india/'],
      ['label' => 'AI chatbots and automation', 'path' => 'ai-integration-services/'],
      ['label' => 'Website cost in India', 'path' => 'website-development-cost-india/'],
      ['label' => 'Website cost calculator', 'path' => 'website-cost-calculator/'],
    ];

    $title = 'color:#104041;';
    $text = 'color:#3d5a5b; font-size:16px; line-height:1.7;';
    $card = 'background:#fff; border:1px solid #dbe8e7; border-radius:14px; padding:22px; height:100%;';
    $link = 'color:#104041; font-weight:600; text-decoration:underline;';

    $o = "\n<!--===== DELHI HUB: PACKAGES =====-->\n";
    $o .= '<section class="py-5 nw-delhi-hub" style="background:#f7fbfa;">' . "\n";
    $o .= '  <div class="container py-3">' . "\n";
    $o .= '    <h2 class="fw-bold mb-2 text-center" style="' . $title . '">Website packages and prices for Delhi businesses</h2>' . "\n";
    $o .= '    <p class="text-center mb-4" style="' . $text . '">Starting prices in INR. The final quote depends on the number of pages and features, and you get it in writing before work starts.</p>' . "\n";
    $o .= '    <div class="row g-4">' . "\n";
    foreach ($packages as $p) {
      $o .= '      <div class="col-md-6 col-lg-3"><div style="' . $card . '">';
      $o .= '<h3 class="fw-bold" style="' . $title . ' font-size:19px;">' . $h($p['name']) . '</h3>';
      $o .= '<p class="fw-bold mb-2" style="color:#0f2d2e; font-size:22px;">from ' . $h($p['price']) . '</p>';
      $o .= '<p style="' . $text . ' font-size:15px;">' . $h($p['for']) . '</p>';
      $o .= '<a href="' . $u($p['link']) . '" style="' . $link . '">See what is included</a>';
      $o .= "</div></div>\n";
    }
    $o .= "    </div>\n";
    $o .= '    <p class="text-center mt-4 mb-0" style="' . $text . '">Compare all packages on the <a href="' . $u('pricing/') . '" style="' . $link . '">pricing page</a>, or get a rough number from the <a href="' . $u('website-cost-calculator/') . '" style="' . $link . '">website cost calculator</a>.</p>' . "\n";
    $o .= "  </div>\n</section>\n";

    $o .= "\n<!--===== DELHI HUB: RECENT WORK =====-->\n";
    $o .= '<section class="py-5" style="background:#ffffff;">' . "\n";
    $o .= '  <div class="container py-3">' . "\n";
    $o .= '    <h2 class="fw-bold mb-4 text-center" style="' . $title . '">Recent websites and platforms we built</h2>' . "\n";
    $o .= '    <div class="row g-4">' . "\n";
    foreach ($work as $w) {
      $o .= '      <div class="col-md-6"><div style="' . $card . '">';
      $o .= '<h3 class="fw-bold" style="' . $title . ' font-size:19px;">' . $h($w['client']) . '</h3>';
      $o .= '<p style="' . $text . ' font-size:15px;">' . $h($w['what']) . '</p>';
      $o .= '<a href="' . $u('case-studies/' . $w['slug'] . '/') . '" style="' . $link . '">Read the case study</a>';
      $o .= "</div></div>\n";
    }
    $o .= "    </div>\n";
    $o .= '    <p class="text-center mt-4 mb-0" style="' . $text . '">More projects are in the <a href="' . $u('portfolio/') . '" style="' . $link . '">portfolio</a> and on the <a href="' . $u('case-studies/') . '" style="' . $link . '">case studies page</a>.</p>' . "\n";
    $o .= "  </div>\n</section>\n";

    $o .= "\n<!--===== DELHI HUB: PROCESS + LINKS =====-->\n";
    $o .= '<section class="py-5" style="background:#f7fbfa;">' . "\n";
    $o .= '  <div class="container py-3"><div class="row g-5">' . "\n";
    $o .= '    <div class="col-lg-7">' . "\n";
    $o .= '      <h2 class="fw-bold mb-4" style="' . $title . '">How a Delhi website project runs</h2>' . "\n";
    $o .= '      <ol style="' . $text . ' padding-left:1.2rem;">' . "\n";
    foreach ($steps as $s) {
      $o .= '        <li class="mb-3"><strong style="color:#0f2d2e;">' . $h($s['t']) . ':</strong> ' . $h($s['d']) . "</li>\n";
    }
    $o .= "      </ol>\n    </div>\n";
    $o .= '    <div class="col-lg-5">' . "\n";
    $o .= '      <h2 class="fw-bold mb-3" style="' . $title . ' font-size:1.5rem;">Delhi NCR pages</h2>' . "\n";
    $o .= '      <ul style="' . $text . ' padding-left:1.2rem;">' . "\n";
    foreach ($ncr as $l) {
      $o .= '        <li class="mb-1"><a href="' . $u($l['path']) . '" style="' . $link . '">' . $h($l['label']) . "</a></li>\n";
    }
    $o .= "      </ul>\n";
    $o .= '      <h2 class="fw-bold mt-4 mb-3" style="' . $title . ' font-size:1.5rem;">Other services in Delhi</h2>' . "\n";
    $o .= '      <ul style="' . $text . ' padding-left:1.2rem;">' . "\n";
    foreach ($services as $l) {
      $o .= '        <li class="mb-1"><a href="' . $u($l['path']) . '" style="' . $link . '">' . $h($l['label']) . "</a></li>\n";
    }
    $o .= "      </ul>\n    </div>\n";
    $o .= "  </div></div>\n</section>\n";

    return $o;
  }
}
