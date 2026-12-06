<?php
/**
 * Copyright (c) 2025-2026 Kenneth Raymond
 * All rights reserved.
 *
 * Part of the Experts in CMT platform.
 * Do not copy, modify, or redistribute without permission.
 */

/*
 * ------------------------------------------------------------
 * Shortcode: [eic_dataset_download]
 * ------------------------------------------------------------
 * Ungated download button for the current gene-resolved CMT dataset.
 * Links the newest zip produced by the CMT Dataset Export tool
 * (uploads/eic-datasets/eic-cmt-genes-v*.zip), which bundles the JSON,
 * CSV, README, and license. No email capture, no gate — a direct link,
 * matching the open CC BY 4.0 release.
 *
 * Renders nothing if no build exists yet. Optional attributes:
 *   label="Download the dataset"   button text.
 *   card="on"                      card layout; enclosed text is the citation.
 *   title="CMT Gene Browser"       card title.
 *
 * Auto-loaded via the inc/shortcodes glob; styles are inline (printed
 * once) so no separate stylesheet is needed.
 * ------------------------------------------------------------
 */

if (!defined("ABSPATH")) {
    exit();
}

add_shortcode("eic_dataset_download", function ($atts = [], $content = "") {
    $atts = shortcode_atts(
        [
            "label" => "Download the dataset",
            "card" => "off",
            "title" => "CMT Gene Browser",
        ],
        $atts,
        "eic_dataset_download"
    );
    $is_card = strtolower(trim((string) $atts["card"])) === "on";
    $cite = trim(wp_kses_post((string) $content));

    $up = wp_upload_dir();
    $dir = trailingslashit($up["basedir"]) . "eic-datasets";
    $zips = glob(trailingslashit($dir) . "eic-cmt-genes-v*.zip");
    if (empty($zips)) {
        return "";
    }

    // Newest build wins.
    usort($zips, fn($a, $b) => filemtime($b) <=> filemtime($a));
    $latest = $zips[0];
    $file = basename($latest);
    $ver = preg_match('/v([0-9A-Za-z._-]+)\.zip$/', $file, $m) ? $m[1] : "";
    $built = date_i18n(get_option("date_format"), (int) filemtime($latest));
    $size = size_format((int) filesize($latest), 1);
    $url = trailingslashit($up["baseurl"]) . "eic-datasets/" . rawurlencode($file);

    static $css_done = false;
    $style = "";
    if (!$css_done) {
        $css_done = true;
        $style =
            "<style>" .
            ".eic-dl{margin:1.5rem 0}" .
            ".eic-dl__btn.button{text-transform:none;letter-spacing:normal}" .
            ".eic-dl__meta{margin:.6rem 0 0;font-size:13px;color:var(--muted,#6b7480)}" .
            /* Mobile: opt out of the main.css 18px floor. p.eic-dl__meta
               (0,1,1) ties the floor's `.wp-site-blocks p` and wins on
               source order (this block renders after main.css). */
            "@media (max-width:600px){p.eic-dl__meta{font-size:13px !important}}" .
            ".eic-dl__hint{margin:.35rem 0 0;font-size:12px;color:var(--muted,#6b7480)}" .
            ".eic-dl-card:hover,.eic-dl-card:focus-within{transform:none;outline:0;box-shadow:var(--gl-card-shadow,0 8px 24px rgb(14 42 84 / 5%));border-color:var(--gl-card-border,var(--border,#e5e7eb))}" .
            ".eic-dl-card__cite{margin:0 0 1rem}" .
            ".eic-dl-card__cite p{margin:.15rem 0 0;font-size:.9rem;line-height:1.55;overflow-wrap:anywhere}" .
            ".eic-dl-card{--h2-mt:0}" .
            ".eic-dl-card .eic-dr-spotlight__head{flex-wrap:wrap;gap:.75rem .55rem}" .
            ".eic-dl-card .eic-dr-spotlight__main{position:relative}" .
            ".eic-dl-card .eic-dl__btn{position:absolute;top:0;right:0}" .
            ".eic-dl-card__cite:last-child{margin-bottom:0}" .
            ".eic-dl-card .eic-dr-spotlight__summary{display:none;margin-top:0}" .
            "@media (max-width:767px){.eic-dl-card .eic-dr-spotlight__summary{display:flex}.eic-dl-card .eic-dl__btn{position:static}}" .
            "</style>";
    }

    if ($is_card) {
        $facts = [
            ["Version", $ver],
            ["Updated", $built],
            ["Format", "ZIP: JSON, CSV"],
            ["License", "CC BY 4.0"],
        ];
        ob_start();
        ?>
    <?php echo $style; ?>
    <article class="eic-dr-spotlight eic-dr-spotlight--compact eic-dl-card">
      <div class="eic-dr-spotlight__main">
        <p class="eic-dr-spotlight__eyebrow">Dataset</p>
        <div class="eic-dr-spotlight__head">
          <span class="eic-dr-spotlight__dot" aria-hidden="true"></span>
          <h2 class="eic-dr-spotlight__title"><?php echo esc_html(
              $atts["title"]
          ); ?></h2>
          <a class="eic-dl__btn button btn-filled" href="<?php echo esc_url(
              $url
          ); ?>" download="<?php echo esc_attr($file); ?>"><?php echo esc_html(
    $atts["label"]
); ?></a>
        </div>
        <div class="eic-dr-spotlight__attrs">
          <?php foreach ($facts as $f): ?>
            <div class="eic-dr-spotlight__attr">
              <span class="eic-dr-spotlight__label"><?php echo esc_html(
                  $f[0]
              ); ?></span>
              <span class="eic-dr-spotlight__value"><?php echo esc_html(
                  $f[1]
              ); ?></span>
            </div>
          <?php endforeach; ?>
        </div>
        <?php if ($cite !== ""): ?>
          <div class="eic-dl-card__cite">
            <span class="eic-dr-spotlight__label">How to Cite</span>
            <p><?php echo $cite; ?></p>
          </div>
        <?php endif; ?>
      </div>
      <div class="eic-dr-spotlight__summary">
        <p class="eic-dl__hint">Trouble downloading? Some in-app browsers (Instagram, Facebook) block file downloads; open this page in Safari or Chrome instead.</p>
      </div>
    </article>
        <?php return ob_get_clean();
    }

    ob_start();
    ?>
    <?php echo $style; ?>
    <div class="eic-dl">
      <a class="eic-dl__btn button btn-filled" href="<?php echo esc_url($url); ?>" download="<?php echo esc_attr(
          $file
      ); ?>"><?php echo esc_html($atts["label"]); ?></a>
      <p class="eic-dl__meta">Version <?php echo esc_html($ver); ?> &middot; <?php echo esc_html(
          $built
      ); ?> &middot; ZIP <?php echo esc_html(
          $size
      ); ?> &middot; JSON, CSV, README, license &middot; CC BY 4.0</p>
      <p class="eic-dl__hint">Trouble downloading? Some in-app browsers (Instagram, Facebook) block file downloads; open this page in Safari or Chrome instead.</p>
    </div>
    <?php
    return ob_get_clean();
});
