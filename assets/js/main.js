(function () {
  "use strict";

  var header = document.querySelector("[data-header]");
  if (header) {
    var onScroll = function () {
      header.classList.toggle("is-scrolled", window.scrollY > 24);
    };
    window.addEventListener("scroll", onScroll, { passive: true });
    onScroll();
  }

  /* Mega Menu (Desktop hover + click + keyboard) */
  var megaTrigger = document.querySelector("[data-mega-trigger]");
  var megaPanel = document.querySelector("[data-mega-panel]");
  var megaCloseTimer = null;

  function setMega(open) {
    if (!megaTrigger || !megaPanel) return;
    megaTrigger.setAttribute("aria-expanded", open ? "true" : "false");
    megaPanel.hidden = !open;
    megaPanel.classList.toggle("is-open", open);
  }

  if (megaTrigger && megaPanel) {
    megaTrigger.addEventListener("click", function (e) {
      e.preventDefault();
      var isOpen = megaTrigger.getAttribute("aria-expanded") === "true";
      setMega(!isOpen);
    });

    var canHover = window.matchMedia("(hover: hover) and (min-width: 1025px)");
    var cancelClose = function () {
      if (megaCloseTimer) {
        clearTimeout(megaCloseTimer);
        megaCloseTimer = null;
      }
    };
    var scheduleClose = function () {
      cancelClose();
      megaCloseTimer = setTimeout(function () {
        setMega(false);
      }, 180);
    };

    megaTrigger.addEventListener("mouseenter", function () {
      if (!canHover.matches) return;
      cancelClose();
      setMega(true);
    });
    megaTrigger.addEventListener("mouseleave", function () {
      if (!canHover.matches) return;
      scheduleClose();
    });
    megaPanel.addEventListener("mouseenter", function () {
      if (!canHover.matches) return;
      cancelClose();
    });
    megaPanel.addEventListener("mouseleave", function () {
      if (!canHover.matches) return;
      scheduleClose();
    });

    document.addEventListener("click", function (e) {
      if (!megaPanel.hidden && !megaPanel.contains(e.target) && !megaTrigger.contains(e.target)) {
        setMega(false);
      }
    });
  }

  /* Mobile Drawer */
  var navToggle = document.querySelector("[data-nav-toggle]");
  var drawer = document.querySelector("[data-mobile-drawer]");
  if (navToggle && drawer) {
    navToggle.addEventListener("click", function () {
      var open = navToggle.getAttribute("aria-expanded") !== "true";
      navToggle.setAttribute("aria-expanded", open ? "true" : "false");
      drawer.hidden = !open;
      drawer.classList.toggle("is-open", open);
      document.body.classList.toggle("nav-open", open);
    });
    drawer.querySelectorAll("a").forEach(function (a) {
      a.addEventListener("click", function () {
        navToggle.setAttribute("aria-expanded", "false");
        drawer.hidden = true;
        drawer.classList.remove("is-open");
        document.body.classList.remove("nav-open");
      });
    });
  }

  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") {
      setMega(false);
      if (navToggle && drawer && !drawer.hidden) {
        navToggle.setAttribute("aria-expanded", "false");
        drawer.hidden = true;
        drawer.classList.remove("is-open");
        document.body.classList.remove("nav-open");
      }
    }
  });

  /* "Explore All 15 Services" callout -> open header Services mega-menu (desktop) or mobile drawer */
  var serviceOpeners = document.querySelectorAll("[data-open-services-menu]");
  var desktopNav = window.matchMedia("(min-width: 1025px)");

  function setDrawer(open) {
    if (!navToggle || !drawer) return;
    navToggle.setAttribute("aria-expanded", open ? "true" : "false");
    drawer.hidden = !open;
    drawer.classList.toggle("is-open", open);
    document.body.classList.toggle("nav-open", open);
  }

  serviceOpeners.forEach(function (btn) {
    btn.addEventListener("click", function (e) {
      e.preventDefault();
      e.stopPropagation();
      var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
      if (desktopNav.matches && megaTrigger && megaPanel) {
        setDrawer(false);
        window.scrollTo({ top: 0, behavior: reduceMotion ? "auto" : "smooth" });
        cancelClose();
        setMega(true);
        megaTrigger.classList.remove("is-attention");
        void megaTrigger.offsetWidth;
        megaTrigger.classList.add("is-attention");
        try {
          megaTrigger.focus({ preventScroll: true });
        } catch (err) {
          megaTrigger.focus();
        }
        return;
      }
      setMega(false);
      setDrawer(true);
      if (drawer) {
        var accs = drawer.querySelectorAll("details.mobile-acc");
        accs.forEach(function (d) { d.open = true; });
        var first = drawer.querySelector("details.mobile-acc summary");
        if (first) {
          try { first.focus({ preventScroll: true }); } catch (err) { first.focus(); }
        }
      }
    });
  });

  if (megaTrigger) {
    megaTrigger.addEventListener("animationend", function () {
      megaTrigger.classList.remove("is-attention");
    });
  }

  /* Comparison Tabs (Mobile) */
  document.querySelectorAll("[data-compare]").forEach(function (wrap) {
    wrap.querySelectorAll("[data-col]").forEach(function (btn) {
      if (btn.tagName !== "BUTTON") return;
      btn.addEventListener("click", function () {
        var col = btn.getAttribute("data-col");
        wrap.setAttribute("data-active", col);
        wrap.querySelectorAll("button[data-col]").forEach(function (b) {
          b.setAttribute("aria-selected", b === btn ? "true" : "false");
        });
      });
    });
  });

  /* Shared Quote Pricing Data */
  var dataNode = document.getElementById("quote-data");
  if (!dataNode) return;
  var data = null;
  try {
    data = JSON.parse(dataNode.textContent || "{}");
  } catch (e) {
    return;
  }

  function money(n) {
    return "$" + Number(n).toLocaleString("en-US");
  }

  function fillSelect(select, options, current) {
    var chosen = options.some(function (o) { return o.id === current; }) ? current : (options[0] ? options[0].id : "");
    select.innerHTML = "";
    options.forEach(function (o) {
      var opt = document.createElement("option");
      opt.value = o.id;
      opt.textContent = o.label;
      if (o.id === chosen) opt.selected = true;
      select.appendChild(opt);
    });
    return chosen;
  }

  /* 1. Hero Lead-Capture Form with Live Estimate Badge */
  var heroForm = document.querySelector("[data-hero-quote]");
  if (heroForm) {
    var hService = heroForm.querySelector("[data-hq-service]");
    var hSize = heroForm.querySelector("[data-hq-size]");
    var hLevel = heroForm.querySelector("[data-hq-level]");
    var hProp = heroForm.querySelector("[data-hq-property]");
    var hBadge = heroForm.querySelector("[data-hero-estimate]");

    var getHeroDef = function () {
      return (data.services || {})[hService.value] || null;
    };

    var updateHeroEstimate = function () {
      var def = getHeroDef();
      if (!def || !hBadge) return;
      var band = null;
      def.sizes.forEach(function (item) {
        if (item.id === hSize.value) band = item.range;
      });
      var lvlId = hLevel ? hLevel.value : def.default_level;
      var chosen = def.levels[0] || null;
      def.levels.forEach(function (item) {
        if (item.id === lvlId) chosen = item;
      });
      if (!band || !chosen) return;
      var low = Math.round(band[0] * chosen.multiplier);
      var high = Math.round(band[1] * chosen.multiplier);
      var sizeLabel = ((data.size_labels || {})[def.size_set] || {})[hSize.value] || "";
      var word = data.sample ? "Sample Estimate" : "Estimated Range";
      hBadge.innerHTML = '<div class="hero-est-left">'
        + '<span class="hero-est-kicker">' + word + '</span>'
        + '<span class="hero-est-meta">' + sizeLabel + ' · ' + chosen.label + '</span>'
        + '</div>'
        + '<strong class="hero-est-price">' + money(low) + '–' + money(high) + '</strong>';
    };

    var syncHero = function () {
      var def = getHeroDef();
      if (!def) return;
      var labels = (data.size_labels && data.size_labels[def.size_set]) || {};
      fillSelect(hSize, def.sizes.map(function (item) {
        return { id: item.id, label: labels[item.id] || item.id };
      }), hSize.value);
      if (hLevel) hLevel.value = def.default_level;
      if (hProp && hService.selectedOptions[0]) {
        hProp.value = hService.selectedOptions[0].getAttribute("data-prop") || "home";
      }
      updateHeroEstimate();
    };

    if (hService && hSize) {
      hService.addEventListener("change", syncHero);
      hSize.addEventListener("change", updateHeroEstimate);
      syncHero();
    }
  }

  /* 2. Standard Quote Widget (Service Pages & Contact) */
  var form = document.querySelector("[data-quote]");
  if (!form) return;
  var service = form.querySelector("[name='service']");
  var size = form.querySelector("[name='size']");
  var level = form.querySelector("[name='level']");
  var calc = form.querySelector("[data-quote-calc]");
  var result = form.querySelector("[data-quote-result]");
  var contact = form.querySelector("[data-quote-contact]");
  if (!service || !size || !level || !calc || !result) return;

  function definition() {
    return (data.services || {})[service.value] || null;
  }

  function sync(keepLevel) {
    var def = definition();
    if (!def) return;
    var labels = (data.size_labels && data.size_labels[def.size_set]) || {};
    fillSelect(size, def.sizes.map(function (item) {
      return { id: item.id, label: labels[item.id] || item.id };
    }), size.value);
    fillSelect(level, def.levels.map(function (item) {
      return { id: item.id, label: item.label };
    }), keepLevel ? level.value : def.default_level);
  }

  function calculate(reveal) {
    var def = definition();
    if (!def) return;
    var band = null;
    def.sizes.forEach(function (item) {
      if (item.id === size.value) band = item.range;
    });
    var chosen = null;
    def.levels.forEach(function (item) {
      if (item.id === level.value) chosen = item;
    });
    if (!band || !chosen) return;
    var low = Math.round(band[0] * chosen.multiplier);
    var high = Math.round(band[1] * chosen.multiplier);
    var sizeLabel = ((data.size_labels || {})[def.size_set] || {})[size.value] || "";
    result.hidden = false;
    result.innerHTML = '<p class="quote-kicker">' + (data.sample ? "Sample estimate" : "Estimated range") + "</p>"
      + '<p class="quote-price">' + money(low) + "–" + money(high) + "</p>"
      + '<p class="quote-note">' + sizeLabel + " · " + chosen.label + "</p>"
      + '<p class="fine-print">' + (data.disclaimer || "") + "</p>";
    if (reveal && contact) {
      contact.classList.add("is-open");
      var name = contact.querySelector("[name='name']");
      if (name) name.focus();
    }
  }

  service.addEventListener("change", function () {
    sync(false);
    calculate(false);
  });
  size.addEventListener("change", function () {
    calculate(false);
  });
  level.addEventListener("change", function () {
    calculate(false);
  });
  calc.addEventListener("click", function () {
    calculate(true);
  });
  sync(true);
  calculate(false);
})();

/* GitHub Pages static preview: no PHP backend, so route quote/contact form submits to the thank-you page. */
(function () {
  var host = window.location.hostname || "";
  var isStaticPreview = /(^|\.)github\.io$/i.test(host) || window.location.protocol === "file:";
  if (!isStaticPreview) return;
  var base = window.location.pathname.indexOf("/bayshore-cleaning-co/") === 0 ? "/bayshore-cleaning-co" : "";
  document.addEventListener("submit", function (e) {
    var form = e.target;
    if (!form || !form.getAttribute) return;
    var action = form.getAttribute("action") || "";
    if (action.indexOf("submit-quote") === -1) return;
    e.preventDefault();
    if (typeof form.checkValidity === "function" && !form.checkValidity()) {
      if (typeof form.reportValidity === "function") form.reportValidity();
      return;
    }
    window.location.href = base + "/thank-you/";
  }, true);
})();
