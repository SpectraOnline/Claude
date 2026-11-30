<?php
/**
 * Plugin Name: Spectra Scorecard Mobile Fix
 * Description: Phones only (max 767px) on the Clarity Scorecard page (ID 4868): smaller banner, no breadcrumb, tighter question so the first answers show without scrolling, plus an opener line matching the Meta ads. Added 30 Nov 2026 with Anna's yes. Undo: delete this file and purge caches.
 */
if (!defined('ABSPATH')) { exit; }
add_action('wp_head', function () {
    if (!is_page(4868)) { return; }
    echo "<style id=\"spectra-scorecard-mobile\">\n";
    ?>
/* Clarity Scorecard: phones only. Get Question 1 answers onto the first screen. 30 Nov 2026. */
@media (max-width: 767px) {
  .page-id-4868 .fusion-tb-page-title-bar .so-ptb-wrap { padding-top: 10px !important; padding-bottom: 10px !important; min-height: 0 !important; }
  .page-id-4868 .fusion-tb-page-title-bar ol,
  .page-id-4868 .fusion-tb-page-title-bar .fusion-breadcrumbs { display: none !important; }
  .page-id-4868 .so-ptb-title { font-size: 22px !important; line-height: 1.2 !important; margin: 0 !important; }
  .page-id-4868 .fusion-builder-row-3.fusion-fullwidth { padding-top: 10px !important; }
  .page-id-4868 .so-scorecard .opening .why { font-size: 14px !important; margin: 0 0 6px !important; }
  .page-id-4868 .so-scorecard .step-num .eyebrow { display: none !important; }
  .page-id-4868 .so-scorecard .step-num b { font-size: 18px !important; line-height: 1.2 !important; }
  .page-id-4868 .so-scorecard .step-num, .page-id-4868 .so-scorecard .step { height: auto !important; margin: 0 0 4px !important; }
  .page-id-4868 .so-scorecard .track { margin: 4px 0 10px !important; }
  .page-id-4868 .so-scorecard section.screen > h2 { font-size: 21px !important; line-height: 1.25 !important; margin: 0 0 6px !important; }
  .page-id-4868 .so-scorecard section.screen > p.why { font-size: 14px !important; line-height: 1.4 !important; margin: 0 0 10px !important; }
  .page-id-4868 .so-scorecard .opts .opt { padding-top: 12px !important; padding-bottom: 12px !important; min-height: 0 !important; }

  .page-id-4868 .so-scorecard .opening .why::before { content: "What is admin costing you? Your score and 3 fixes."; display: block; font-weight: 700; color: #22261F; font-size: 16px; line-height: 1.35; margin-bottom: 2px; }
}
    <?php
    echo "</style>\n";
}, 99);
