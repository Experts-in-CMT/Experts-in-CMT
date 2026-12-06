/**
 * Copyright (c) 2025-2026 Kenneth Raymond
 * All rights reserved.
 *
 * Part of the Experts in CMT platform.
 * Do not copy, modify, or redistribute without permission.
 */

/*!
 * ------------------------------------------------------------
 * READ MORE
 * ------------------------------------------------------------
 */
(function () {
  "use strict";

  var blocks = document.querySelectorAll(".eic-more");
  if (!blocks.length) {
    return;
  }

  function setOpen(block, btn, open) {
    block.classList.toggle("is-collapsed", !open);
    btn.setAttribute("aria-expanded", open ? "true" : "false");
    if (!btn.hasAttribute("data-fixed-label")) {
      btn.textContent = open ? "Read less" : "Read more";
    }
  }

  Array.prototype.forEach.call(blocks, function (block, i) {
    if (block.children.length < 1) {
      return;
    }
    if (!block.id) {
      block.id = "eic-more-" + (i + 1);
    }

    var btn = document.createElement("button");
    btn.type = "button";
    btn.className = "eic-more__btn button";
    btn.setAttribute("aria-controls", block.id);
    btn.addEventListener("click", function () {
      setOpen(block, btn, block.classList.contains("is-collapsed"));
    });

    // Button-only
    var heading = block.previousElementSibling;
    if (
      block.classList.contains("eic-more--button") &&
      heading &&
      /^H[2-6]$/.test(heading.tagName)
    ) {
      btn.textContent = heading.textContent.trim();
      btn.setAttribute("data-fixed-label", "");
      heading.textContent = "";
      heading.classList.add("eic-more__heading");
      heading.appendChild(btn);
      setOpen(block, btn, false);
      return;
    }

    var actions = document.createElement("div");
    actions.className = "eic-more__actions";
    actions.appendChild(btn);

    // Short blocks stay open
    var fullHeight = block.offsetHeight;
    block.classList.add("is-collapsed");
    var hidden = fullHeight - block.offsetHeight;
    var line = parseFloat(getComputedStyle(block.children[0]).lineHeight) || 24;
    if (hidden < line * 3) {
      block.classList.remove("is-collapsed");
      block.classList.add("is-short");
      return;
    }

    block.insertAdjacentElement("afterend", actions);
    setOpen(block, btn, false);
  });

  // Open the block holding the linked anchor
  function openForHash() {
    var id = decodeURIComponent(location.hash.slice(1));
    if (!id) {
      return;
    }
    var target = document.getElementById(id);
    var block = target && target.closest(".eic-more.is-collapsed");
    if (!block) {
      return;
    }
    var btn = document.querySelector(
      '.eic-more__btn[aria-controls="' + block.id + '"]'
    );
    if (btn) {
      setOpen(block, btn, true);
      target.scrollIntoView();
    }
  }

  openForHash();
  window.addEventListener("hashchange", openForHash);
})();
