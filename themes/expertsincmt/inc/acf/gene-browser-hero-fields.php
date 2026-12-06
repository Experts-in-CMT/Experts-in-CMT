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
 *  ACF: Gene Browser stats fields
 * ------------------------------------------------------------
 *  Three counts for the stats line, rendered by [gene_browser_hero].
 *  Shown on the page that hosts [gene_browser].
 * ============================================================
 */

if (!defined("ABSPATH")) {
    exit();
}

/**
 * ID of the page that hosts [gene_browser], found by its shortcode rather than
 * a hard-coded ID. Cached in a transient. Returns 0 until such a page exists.
 */
if (!function_exists("eic_gbx_hero_page_id")) {
    function eic_gbx_hero_page_id(): int
    {
        // Use the cache only when it holds a real id; never trust a cached 0,
        // so a miss (page not yet created, or a search plugin suppressing `s`)
        // self-heals on the next load instead of sticking for the full TTL.
        $cached = get_transient("eic_gbx_hero_page_id");
        if ($cached !== false && (int) $cached > 0) {
            return (int) $cached;
        }

        $statuses = ["publish", "draft", "pending", "private"];
        $id = 0;

        // Primary: cheap keyword search.
        $found = get_posts([
            "post_type" => "page",
            "post_status" => $statuses,
            "posts_per_page" => 10,
            "no_found_rows" => true,
            "s" => "gene_browser",
        ]);
        foreach ($found as $p) {
            if (has_shortcode($p->post_content, "gene_browser")) {
                $id = (int) $p->ID;
                break;
            }
        }

        // Fallback: scan pages directly. WP core search can be overridden by a
        // custom/relevance search that won't match raw shortcode text.
        if ($id === 0) {
            $all = get_posts([
                "post_type" => "page",
                "post_status" => $statuses,
                "posts_per_page" => -1,
                "no_found_rows" => true,
            ]);
            foreach ($all as $p) {
                if (has_shortcode($p->post_content, "gene_browser")) {
                    $id = (int) $p->ID;
                    break;
                }
            }
        }

        if ($id > 0) {
            set_transient("eic_gbx_hero_page_id", $id, 12 * HOUR_IN_SECONDS);
        }
        return $id;
    }
}

add_action("save_post_page", function () {
    delete_transient("eic_gbx_hero_page_id");
});

add_action("init", "eic_acf_gbx_hero_fields");
function eic_acf_gbx_hero_fields()
{
    if (!function_exists("acf_add_local_field_group")) {
        return;
    }

    acf_add_local_field_group([
        "key" => "group_eic_gbx_hero",
        "title" => "Gene Browser Hero",
        "fields" => [
            [
                "key" => "field_eic_gbx_hero_genes_count",
                "label" => "Disease Genes Count",
                "name" => "gbx_hero_genes_count",
                "type" => "text",
                "instructions" =>
                    'Rendered as "{value} CMT disease genes cataloged" in the stats line. Leave empty to hide this stat.',
                "required" => 0,
                "default_value" => 140,
                "min" => 0,
                "step" => 1,
                "wrapper" => ["width" => "33"],
            ],
            [
                "key" => "field_eic_gbx_hero_subtypes_count",
                "label" => "Classified Subtypes Count",
                "name" => "gbx_hero_subtypes_count",
                "type" => "text",
                "instructions" =>
                    'Rendered as "{value} classified subtypes" in the stats line. Leave empty to hide this stat.',
                "required" => 0,
                "default_value" => 170,
                "min" => 0,
                "step" => 1,
                "wrapper" => ["width" => "33"],
            ],
            [
                "key" => "field_eic_gbx_hero_chromosomes_count",
                "label" => "Chromosomes Count",
                "name" => "gbx_hero_chromosomes_count",
                "type" => "text",
                "instructions" =>
                    'Rendered as "{value} chromosomes" in the stats line. Leave empty to hide this stat.',
                "required" => 0,
                "min" => 0,
                "step" => 1,
                "wrapper" => ["width" => "33"],
            ],
        ],
        "location" => [
            [
                [
                    "param" => "page",
                    "operator" => "==",
                    "value" => eic_gbx_hero_page_id(),
                ],
            ],
        ],
        "style" => "seamless",
        "position" => "acf_after_title",
        "menu_order" => 0,
    ]);
}
