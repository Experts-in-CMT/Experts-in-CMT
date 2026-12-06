<?php
/**
 * Copyright (c) 2025-2026 Kenneth Raymond
 * All rights reserved.
 *
 * Part of the Experts in CMT platform.
 * Do not copy, modify, or redistribute without permission.
 */

/**
 * ============================================================
 *  Shortcode: [gene_browser_hero stats="only"]
 * ------------------------------------------------------------
 *  Gene Browser stats line. An empty count hides its stat.
 *
 *  Fields (group_eic_gbx_hero): gbx_hero_genes_count,
 *  gbx_hero_subtypes_count, gbx_hero_chromosomes_count.
 * ============================================================
 */

if (!defined("ABSPATH")) {
    exit();
}

if (shortcode_exists("gene_browser_hero")) {
    return;
}

add_shortcode("gene_browser_hero", function () {
    if (is_admin()) {
        return "";
    }

    $post_id = get_queried_object_id();

    // Text fields, rendered as typed
    $genes_count = trim((string) get_field("gbx_hero_genes_count", $post_id));
    $subtypes_count = trim((string) get_field("gbx_hero_subtypes_count", $post_id));
    $chromosomes_count = trim((string) get_field("gbx_hero_chromosomes_count", $post_id));
    $genes_count = $genes_count !== "" ? $genes_count : null;
    $subtypes_count = $subtypes_count !== "" ? $subtypes_count : null;
    $chromosomes_count = $chromosomes_count !== "" ? $chromosomes_count : null;

    $icon_genes =
        '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">' .
        '<path d="M6 3c0 6 12 6 12 12M18 21c0-6-12-6-12-12M7 6h10M7 18h10" stroke-linecap="round"/>' .
        "</svg>";
    $icon_subtypes =
        '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">' .
        '<path d="M4 5c3-1 6-1 8 1 2-2 5-2 8-1v13c-3-1-6-1-8 1-2-2-5-2-8-1V5z" stroke-linejoin="round"/>' .
        "</svg>";
    $icon_chromosomes =
        '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">' .
        '<path d="M6 3l12 18M18 3L6 21" stroke-linecap="round"/><circle cx="12" cy="12" r="1.8"/>' .
        "</svg>";

    ob_start(); ?>
<div class="gbx-stats">
    <div class="gbx-hero__stats">
      <?php $rendered = 0; ?>

      <?php if ($genes_count !== null): ?>
      <div class="gbx-hero__stat">
        <span class="gbx-hero__stat-icon" aria-hidden="true"><?php echo $icon_genes; ?></span>
        <span class="gbx-hero__stat-text"><strong><?php echo esc_html(
            $genes_count
        ); ?></strong> CMT disease genes cataloged</span>
      </div>
      <?php $rendered++; ?>
      <?php endif; ?>

      <?php if ($subtypes_count !== null): ?>
      <?php if ($rendered > 0): ?><span class="gbx-hero__stat-divider" aria-hidden="true"></span><?php endif; ?>
      <div class="gbx-hero__stat">
        <span class="gbx-hero__stat-icon" aria-hidden="true"><?php echo $icon_subtypes; ?></span>
        <span class="gbx-hero__stat-text"><strong><?php echo esc_html(
            $subtypes_count
        ); ?></strong> classified subtypes</span>
      </div>
      <?php $rendered++; ?>
      <?php endif; ?>

      <?php if ($chromosomes_count !== null): ?>
      <?php if ($rendered > 0): ?><span class="gbx-hero__stat-divider" aria-hidden="true"></span><?php endif; ?>
      <div class="gbx-hero__stat">
        <span class="gbx-hero__stat-icon" aria-hidden="true"><?php echo $icon_chromosomes; ?></span>
        <span class="gbx-hero__stat-text"><strong><?php echo esc_html(
            $chromosomes_count
        ); ?></strong> chromosomes</span>
      </div>
      <?php $rendered++; ?>
      <?php endif; ?>
    </div>
</div>
    <?php return ob_get_clean();
});
