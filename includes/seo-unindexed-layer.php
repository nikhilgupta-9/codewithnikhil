<?php
/**
 * Extra content layer for pages Google has NOT indexed yet (Search Console
 * URL Inspection, 19 Dec 2026). Each file in data/seo-unindexed/ returns
 * [slug => entry]. Only slugs listed there are affected; every other page
 * (including all 429 indexed pages) renders exactly as before, because
 * nw_unindexed_apply() returns its input unchanged and
 * nw_unindexed_section() returns an empty string when a slug has no entry.
 *
 * Entry keys (all optional except paragraphs):
 *   title, description  -> replace <title> / meta description for that page
 *   heading             -> H2 of the extra section
 *   paragraphs          -> list of plain-text paragraphs
 *   points_heading, points -> short checklist
 *   faqs                -> [['q'=>..,'a'=>..]] appended to the page's FAQ list (and FAQ schema)
 *
 * Once a page is indexed, leave its entry in place: removing it would change
 * an indexed page.
 */

if (!function_exists('nw_unindexed_entry')) {
  function nw_unindexed_entry(string $slug): ?array
  {
    static $all = null;
    if ($all === null) {
      $all = [];
      foreach (glob(__DIR__ . '/../data/seo-unindexed/*.php') ?: [] as $file) {
        $rows = include $file;
        if (is_array($rows)) {
          $all += $rows;
        }
      }
    }
    return $all[$slug] ?? null;
  }

  /** Returns [$c, $u] with this page's meta and FAQs updated, or unchanged. */
  function nw_unindexed_apply(array $c, array $u, string $slug): array
  {
    $e = nw_unindexed_entry($slug);
    if ($e === null) {
      return [$c, $u];
    }
    if (!empty($e['title'])) {
      $c['title'] = $e['title'];
    }
    if (!empty($e['description'])) {
      $c['description'] = $e['description'];
    }
    if (!empty($e['faqs']) && is_array($e['faqs'])) {
      $u['faqs'] = array_merge($u['faqs'] ?? [], $e['faqs']);
    }
    return [$c, $u];
  }

  /** HTML for the extra section, or '' when the page has no entry. */
  function nw_unindexed_section(string $slug): string
  {
    $e = nw_unindexed_entry($slug);
    if ($e === null || empty($e['paragraphs'])) {
      return '';
    }
    $h = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
    $out = "\n<!--===== LOCAL GUIDE SECTION =====-->\n";
    $out .= '<section class="py-5 nw-local-guide" style="background:#f7fbfa;">' . "\n";
    $out .= '  <div class="container py-3"><div class="row justify-content-center"><div class="col-lg-9">' . "\n";
    if (!empty($e['heading'])) {
      $out .= '    <h2 class="fw-bold mb-4" style="color:#104041;">' . $h($e['heading']) . "</h2>\n";
    }
    foreach ($e['paragraphs'] as $p) {
      $out .= '    <p style="color:#3d5a5b; font-size:16px; line-height:1.75;">' . $h($p) . "</p>\n";
    }
    if (!empty($e['points'])) {
      if (!empty($e['points_heading'])) {
        $out .= '    <h3 class="fw-bold mt-4 mb-3" style="color:#104041; font-size:20px;">' . $h($e['points_heading']) . "</h3>\n";
      }
      $out .= '    <ul style="color:#3d5a5b; font-size:16px; line-height:1.75; padding-left:1.2rem;">' . "\n";
      foreach ($e['points'] as $pt) {
        $out .= '      <li class="mb-2">' . $h($pt) . "</li>\n";
      }
      $out .= "    </ul>\n";
    }
    $out .= "  </div></div></div>\n</section>\n";
    return $out;
  }
}
