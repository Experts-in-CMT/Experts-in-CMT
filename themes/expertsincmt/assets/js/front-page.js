/**
 * Copyright (c) 2025-2026 Kenneth Raymond
 * All rights reserved.
 *
 * Part of the Experts in CMT platform.
 * Do not copy, modify, or redistribute without permission.
 */

/*! Front page: sticky highlight for button groups */
(function () {
  "use strict";

  var groups = document.querySelectorAll(
    ".eic-front__path, .eic-front__btnrow"
  );

  function clear(group) {
    group.classList.remove("has-current");
    group.querySelectorAll(".is-current").forEach(function (button) {
      button.classList.remove("is-current");
    });
  }

  function setCurrent(group, button) {
    clear(group);
    group.classList.add("has-current");
    button.classList.add("is-current");
  }

  groups.forEach(function (group) {
    group.querySelectorAll(".eic-front__btn").forEach(function (button) {
      button.addEventListener("mouseenter", function () {
        setCurrent(group, button);
      });
      button.addEventListener("focus", function () {
        setCurrent(group, button);
      });
      button.addEventListener("click", function () {
        clear(group);
      });
    });
  });

  window.addEventListener("pageshow", function (event) {
    if (event.persisted) {
      groups.forEach(clear);
    }
  });
})();
