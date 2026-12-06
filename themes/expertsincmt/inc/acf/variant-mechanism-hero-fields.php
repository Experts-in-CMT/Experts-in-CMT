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
 *  ACF: Variant Mechanisms stats fields
 * ------------------------------------------------------------
 *  Three counts for the stats line, rendered by [variant_mechanism_hero].
 *  Shown on the page that hosts [variant_mechanism_table].
 * ============================================================
 */

if (!defined("ABSPATH")) {
    exit();
}

/**
 * ID of the page that hosts [variant_mechanism_table], found by its shortcode
 * rather than a hard-coded ID. Cached in a transient so the lookup runs at most
 * once per TTL, not on every request. Returns 0 until such a page exists.
 */
if (!function_exists("eic_vmech_hero_page_id")) {
    function eic_vmech_hero_page_id(): int
    {
        $cached = get_transient("eic_vmech_hero_page_id");
        if ($cached !== false) {
            return (int) $cached;
        }
        $id = 0;
        $found = get_posts([
            "post_type" => "page",
            "post_status" => ["publish", "draft", "pending", "private"],
            "posts_per_page" => 10,
            "no_found_rows" => true,
            "s" => "variant_mechanism_table",
        ]);
        foreach ($found as $p) {
            if (has_shortcode($p->post_content, "variant_mechanism_table")) {
                $id = (int) $p->ID;
                break;
            }
        }
        set_transient("eic_vmech_hero_page_id", $id, 12 * HOUR_IN_SECONDS);
        return $id;
    }
}

// A page save can move the shortcode to a different page; drop the cache so the
// location re-resolves on the next load.
add_action("save_post_page", function () {
    delete_transient("eic_vmech_hero_page_id");
});

add_action("init", "eic_acf_vmech_hero_fields");
function eic_acf_vmech_hero_fields()
{
    if (!function_exists("acf_add_local_field_group")) {
        return;
    }

    acf_add_local_field_group([
        "key" => "group_eic_vmech_hero",
        "title" => "Variant Mechanism Browser Hero",
        "fields" => [
            [
                "key" => "field_eic_vmech_hero_subtypes_count",
                "label" => "Classified Subtypes Count",
                "name" => "vmech_hero_subtypes_count",
                "type" => "number",
                "instructions" =>
                    'Rendered as "{value}+ classified subtypes" in the stats line (the + is added automatically; enter a plain number). Leave empty to hide this stat.',
                "required" => 0,
                "default_value" => 174,
                "min" => 0,
                "step" => 1,
                "wrapper" => ["width" => "33"],
            ],
            [
                "key" => "field_eic_vmech_hero_categories_count",
                "label" => "Mechanism Categories Count",
                "name" => "vmech_hero_categories_count",
                "type" => "number",
                "instructions" =>
                    'Rendered as "{value} mechanism categories" in the stats line. Leave empty to hide this stat.',
                "required" => 0,
                "default_value" => 5,
                "min" => 0,
                "step" => 1,
                "wrapper" => ["width" => "33"],
            ],
            [
                "key" => "field_eic_vmech_hero_resolved_count",
                "label" => "Resolved Mechanism Count",
                "name" => "vmech_hero_resolved_count",
                "type" => "number",
                "instructions" =>
                    'Rendered as "{value}+ with a resolved mechanism" in the stats line (the + is added automatically; enter a plain number). Leave empty to hide this stat.',
                "required" => 0,
                "default_value" => 154,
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
                    "value" => eic_vmech_hero_page_id(),
                ],
            ],
        ],
        "style" => "seamless",
        "position" => "acf_after_title",
        "menu_order" => 0,
    ]);
}
