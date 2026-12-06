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
 *  Shortcode: [variant_mechanism_hero stats="only"]
 * ------------------------------------------------------------
 *  Variant Mechanisms stats line. An empty count hides its stat.
 *
 *  Fields (group_eic_vmech_hero): vmech_hero_subtypes_count,
 *  vmech_hero_categories_count, vmech_hero_resolved_count.
 * ============================================================
 */

if (!defined("ABSPATH")) {
    exit();
}

if (shortcode_exists("variant_mechanism_hero")) {
    return;
}

add_shortcode("variant_mechanism_hero", function () {
    if (is_admin()) {
        return "";
    }

    $post_id = get_queried_object_id();

    $subtypes_count = get_field("vmech_hero_subtypes_count", $post_id);
    $categories_count = get_field("vmech_hero_categories_count", $post_id);
    $resolved_count = get_field("vmech_hero_resolved_count", $post_id);
    $subtypes_count = is_numeric($subtypes_count) ? (int) $subtypes_count : null;
    $categories_count = is_numeric($categories_count)
        ? (int) $categories_count
        : null;
    $resolved_count = is_numeric($resolved_count) ? (int) $resolved_count : null;

    $icon_subtypes =
        '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">' .
        '<path d="M4 5c3-1 6-1 8 1 2-2 5-2 8-1v13c-3-1-6-1-8 1-2-2-5-2-8-1V5z" stroke-linejoin="round"/>' .
        "</svg>";
    $icon_categories =
        '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">' .
        '<path d="M5 3v6a3 3 0 0 0 3 3h8a3 3 0 0 1 3 3v3M5 12v9" stroke-linecap="round" stroke-linejoin="round"/>' .
        '<circle cx="5" cy="4" r="1.6"/><circle cx="19" cy="20" r="1.6"/><circle cx="5" cy="20" r="1.6"/>' .
        "</svg>";
    $icon_resolved =
        '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">' .
        '<path d="M9 12l2 2 4-4M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18z" stroke-linecap="round" stroke-linejoin="round"/>' .
        "</svg>";

    ob_start(); ?>
<div class="vmech-stats">
    <div class="vmech-hero__stats">
      <?php $stats_rendered = 0; ?>

      <?php if ($subtypes_count !== null): ?>
      <div class="vmech-hero__stat">
        <span class="vmech-hero__stat-icon" aria-hidden="true"><?php echo $icon_subtypes; ?></span>
        <span class="vmech-hero__stat-text"><strong><?php echo esc_html(
            $subtypes_count
        ); ?>+</strong> classified subtypes</span>
      </div>
      <?php $stats_rendered++; ?>
      <?php endif; ?>

      <?php if ($categories_count !== null): ?>
      <?php if ($stats_rendered > 0): ?><span class="vmech-hero__stat-divider" aria-hidden="true"></span><?php endif; ?>
      <div class="vmech-hero__stat">
        <span class="vmech-hero__stat-icon" aria-hidden="true"><?php echo $icon_categories; ?></span>
        <span class="vmech-hero__stat-text"><strong><?php echo esc_html(
            $categories_count
        ); ?></strong> mechanism categories</span>
      </div>
      <?php $stats_rendered++; ?>
      <?php endif; ?>

      <?php if ($resolved_count !== null): ?>
      <?php if ($stats_rendered > 0): ?><span class="vmech-hero__stat-divider" aria-hidden="true"></span><?php endif; ?>
      <div class="vmech-hero__stat">
        <span class="vmech-hero__stat-icon" aria-hidden="true"><?php echo $icon_resolved; ?></span>
        <span class="vmech-hero__stat-text"><strong><?php echo esc_html(
            $resolved_count
        ); ?>+</strong> with a resolved mechanism</span>
      </div>
      <?php $stats_rendered++; ?>
      <?php endif; ?>
    </div>
</div>
    <?php return ob_get_clean();
});
