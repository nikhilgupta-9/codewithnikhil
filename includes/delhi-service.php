<?php
/**
 * Sections for the four Delhi service pages (data/delhi-services.php).
 * Rendered by location-india.php in place of the generic "Core Digital
 * Services" tiles, so each page shows only its own service.
 */

if (!function_exists('nw_delhi_service')) {
  function nw_delhi_service(string $site, string $slug, array $d): string
  {
    $h = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
    $u = fn($path) => $h(rtrim($site, '/') . '/' . ltrim($path, '/'));

    $siblings = [
      'web-designer-delhi' => 'Web designer in Delhi',
      'website-development-company-delhi' => 'Website development company in Delhi',
      'ecommerce-website-development-delhi' => 'E-commerce website development in Delhi',
      'seo-freelancer-delhi' => 'SEO freelancer in Delhi',
      'google-ads-freelancer-delhi' => 'Google Ads freelancer in Delhi',
    ];
    unset($siblings[$slug]);

    $title = 'color:#104041;';
    $text = 'color:#3d5a5b; font-size:16px; line-height:1.7;';
    $card = 'background:#fff; border:1px solid #dbe8e7; border-radius:14px; padding:22px; height:100%;';
    $link = 'color:#104041; font-weight:600; text-decoration:underline;';

    $o = "\n<!--===== DELHI SERVICE: INCLUDED + PRICE =====-->\n";
    $o .= '<section class="py-5 nw-delhi-service" style="background:#f7fbfa;">' . "\n";
    $o .= '  <div class="container py-3"><div class="row g-5">' . "\n";
    $o .= '    <div class="col-lg-7">' . "\n";
    $o .= '      <h2 class="fw-bold mb-4" style="' . $title . '">' . $h($d['included_heading']) . "</h2>\n";
    $o .= '      <ul style="' . $text . ' padding-left:1.2rem;">' . "\n";
    foreach ($d['included'] as $i) {
      $o .= '        <li class="mb-2">' . $h($i) . "</li>\n";
    }
    $o .= "      </ul>\n    </div>\n";
    $o .= '    <div class="col-lg-5"><div style="' . $card . '">' . "\n";
    $o .= '      <h2 class="fw-bold mb-3" style="' . $title . ' font-size:1.5rem;">' . $h($d['price_heading']) . "</h2>\n";
    $o .= '      <p style="' . $text . '">' . $h($d['price']) . "</p>\n";
    $o .= '      <p class="mb-0" style="' . $text . '"><a href="' . $u('pricing/') . '" style="' . $link . '">See all packages</a> or <a href="' . $u('contact/') . '" style="' . $link . '">ask for a written quote</a>.</p>' . "\n";
    $o .= "    </div></div>\n";
    $o .= "  </div></div>\n</section>\n";

    if (!empty($d['proof'])) {
      $o .= "\n<!--===== DELHI SERVICE: WORK =====-->\n";
      $o .= '<section class="py-5" style="background:#ffffff;">' . "\n";
      $o .= '  <div class="container py-3">' . "\n";
      $o .= '    <h2 class="fw-bold mb-4 text-center" style="' . $title . '">Work we have delivered</h2>' . "\n";
      $o .= '    <div class="row g-4">' . "\n";
      foreach ($d['proof'] as $w) {
        $o .= '      <div class="col-md-6"><div style="' . $card . '">';
        $o .= '<h3 class="fw-bold" style="' . $title . ' font-size:19px;">' . $h($w['client']) . '</h3>';
        $o .= '<p style="' . $text . ' font-size:15px;">' . $h($w['what']) . '</p>';
        $o .= '<a href="' . $u('case-studies/' . $w['slug'] . '/') . '" style="' . $link . '">Read the case study</a>';
        $o .= "</div></div>\n";
      }
      $o .= "    </div>\n  </div>\n</section>\n";
    }

    $o .= "\n<!--===== DELHI SERVICE: LINKS =====-->\n";
    $o .= '<section class="py-5" style="background:#f7fbfa;">' . "\n";
    $o .= '  <div class="container py-3"><div class="row g-5">' . "\n";
    $groups = [];
    if (!empty($d['proof_links'])) {
      $groups[] = ['Useful resources', $d['proof_links']];
    }
    $groups[] = ['Related services', $d['related']];
    $sib = [];
    foreach ($siblings as $s => $label) {
      $sib[] = ['label' => $label, 'path' => $s . '/'];
    }
    $groups[] = ['More Delhi services', $sib];
    $col = (int) (12 / count($groups));
    foreach ($groups as [$heading, $items]) {
      $o .= '    <div class="col-md-' . $col . '">' . "\n";
      $o .= '      <h2 class="fw-bold mb-3" style="' . $title . ' font-size:1.35rem;">' . $h($heading) . "</h2>\n";
      $o .= '      <ul style="' . $text . ' padding-left:1.2rem;">' . "\n";
      foreach ($items as $l) {
        $o .= '        <li class="mb-1"><a href="' . $u($l['path']) . '" style="' . $link . '">' . $h($l['label']) . "</a></li>\n";
      }
      $o .= "      </ul>\n    </div>\n";
    }
    $o .= "  </div></div>\n</section>\n";

    return $o;
  }
}
