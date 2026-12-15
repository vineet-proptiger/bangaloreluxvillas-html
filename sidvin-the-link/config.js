
// ===============================================================
// 1. MASTER THEME COLORS (1 place se poore project ke colors change karein)
// ===============================================================
window.THEME_COLORS = {
  primary: "#2582D6",      // 🔵 Primary / Accent Color
  hover: "#1964AC",        // 🔷 Button Hover Color
  btnText: "#ffffff",      // ⚪ Button & Badge Text Color (White)
  mainHeading: "#0F1B2B",  // ⚫ Main Headings Color
  subHeading: "#2582D6",   // 🔵 Subheadings & Location Color
  heading: "#0F1B2B",      // 🔷 Card Titles, Form Labels & Subtitles
  text: "#475569"          // 📝 Body Content & Paragraph Text Color
};

// ===============================================================
// 2. Backend API & Google Sheet Settings & Project Variables
// ===============================================================
window.PROJECT_ID = "3528549";
window.PROJECT_NAME = "Sidvin The Link";
window.PROJECT_SHORT_NAME = window.PROJECT_NAME;
window.DEVELOPER_NAME = "Sidvin Developers";
window.CITY_ID = "2";
window.CITY_DISPLAY = "Bangalore"; 
window.CITY_SLUG = "bangalore";
window.PROJECT_LOCATION = "OMR x STRR, Hoskote, Bengaluru";
window.PROJECT_PRICE = "₹ 1.2 Cr*";
window.PROJECT_CONFIG = "Signature Plots";
window.PROJECT_STATUS = "Pre-Launch";
window.RERA_NO = "Coming Soon";


window.SHEET_NAME = "bangalore";
window.SECRET_KEY = "6c7f9ad8b2a1e0f4d5a8c0b9f6e2a4d190";

window.SHEET_WEBHOOK = "https://script.google.com/macros/s/AKfycbw2MGrCI0lVGZZD049RrqM52ubNIHHZLzuk7mIg9KMVacJREV9sw05jnPMvT5OeNtWt/exec";
window.PROPTIGER_URL = "https://www.proptiger.com/data/v1/entity/enquiry";

// Unit Configurations (Signature Plots)
window.UNIT_1_TYPE = "PLOT A";
window.UNIT_1_TITLE = "Plot A — Signature Plots";
window.UNIT_1_SIZE = "1200+ Sq.Ft.";
window.UNIT_1_PRICE = "₹ 1.2 Cr*";

window.UNIT_2_TYPE = "PLOT B";
window.UNIT_2_TITLE = "Plot B — Signature Plots";
window.UNIT_2_SIZE = "1350+ Sq.Ft.";
window.UNIT_2_PRICE = "Price on Request";

window.UNIT_3_TYPE = "PLOT C";
window.UNIT_3_TITLE = "Plot C — Signature Plots";
window.UNIT_3_SIZE = "1500+ Sq.Ft.";
window.UNIT_3_PRICE = "Price on Request";

window.UNIT_4_TYPE = "PLOT D";
window.UNIT_4_TITLE = "Plot D — Signature Plots";
window.UNIT_4_SIZE = "1800+ Sq.Ft.";
window.UNIT_4_PRICE = "Price on Request";

window.MAP_EMBED_URL = "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3466.262251558352!2d77.8164567!3d13.082580399999998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bae059cacaaea19%3A0x40819a7708e76397!2sSidvin%20Developers%20Private%20Limited!5e1!3m2!1sen!2sin!4v1797314797153!5m2!1sen!2sin";
window.MAP_LABEL = "OMR x STRR, Hoskote, Bengaluru";


// ===============================================================
// 3. Domain & URLs (Change only DOMAIN_NAME - automatically applies everywhere)
// ===============================================================
window.DOMAIN_NAME = "https://sidvinthelink.co.in";
window.SITE_URL = window.DOMAIN_NAME;
window.BASE_URL = window.DOMAIN_NAME.replace(/\/+$/, "");

// ===============================================================
// 4. Project Images (1 place se sabhi images manage karein)
// ===============================================================
window.LOGO_IMAGE = "images/logo/logo.webp";

window.IMAGES = {
  logo: window.LOGO_IMAGE,
  banner1: "images/hero/banner1.webp",
  banner2: "images/hero/banner2.webp",
  smDevice1: "images/hero/smDevice1.webp",
  smDevice2: "images/hero/smDevice2.webp",
  leafIcon: "images/hero/leaf-transparent.png",
  overview: "images/overview/overview.webp",
  highlightsBg: "images/highlights/highlight.webp",
  developerBg: "images/devloper/dev.webp",
  footerBg: "",
  masterplan: "images/masterplan/masterplan.webp",
  unit1Plan: "images/masterplan/2bhk.webp",
  unit2Plan: "images/masterplan/3bhk.webp",
  unit3Plan: "images/masterplan/3bhk.webp",
  gallery1: "images/gallery/g1.webp",
  gallery2: "images/gallery/g2.webp",
  gallery3: "images/gallery/g3.webp",
  gallery4: "images/gallery/g4.webp",
  gallery5: "images/gallery/g5.webp",
  gallery6: "images/gallery/g6.webp",
  amenity1: "images/amenities/a1.webp",
  amenity2: "images/amenities/a2.webp",
  amenity3: "images/amenities/a3.webp",
  amenity4: "images/amenities/a4.webp",
  amenity5: "images/amenities/a5.webp",
  amenity6: "images/amenities/a6.webp"
};

// Gallery & Amenities Text Labels (1 place se sabhi labels update karein)
window.GALLERY_LABELS = {
  gallery1: "Central Plaza, Fountain & Kids' Play Zone",
  gallery2: "100-Acre Integrated Township Masterview",
  gallery3: "Aerial Masterplan & Lakeside Greenbelt",
  gallery4: "Wide Tree-Lined Avenue Roads & Viewing Tower",
  gallery5: "Flowering Avenue Park & Lounge Pergola",
  gallery6: "Signature Plotted Development"
};

window.AMENITY_LABELS = {
  amenity1: "Outdoor Multi-Sport & Basketball Court",
  amenity2: "Kids' Play Area & Central Lawn",
  amenity3: "Swimming Pool & Leisure Deck",
  amenity4: "Indoor Games & Recreation Lounge",
  amenity5: "State-of-the-Art Fitness Centre",
  amenity6: "Grand Banquet Hall & Lounge"
};






// ===============================================================
// 5. Calling & WhatsApp Details
// ===============================================================
window.CALL_NO = "919718344024";
window.CALL_DISPLAY = "+91 9718344024";
window.WHATSAPP_NO = "919560582493";
window.WHATSAPP_URL = "https://wa.me/" + window.WHATSAPP_NO + "?text=" + encodeURIComponent("Hi i am interested in " + window.PROJECT_NAME);
window._cLink = window.WHATSAPP_URL;

// ===============================================================
// 6. Google Tag Manager (GTM)
// ===============================================================
window.GTM_ID = "GTM-575H8R87";   

// ===============================================================
// 7. Global Buttons (Mobile Sticky Bar)
// ===============================================================
window.GLOBAL_BUTTONS = {
  mobileCall: "Call Now",
  mobileEnquire: "Enquire Now",
  mobileWhatsApp: "WhatsApp"
};



/* ===============================================================
   SYSTEM ENGINES & FUNCTIONS (DO NOT EDIT BELOW THIS LINE)
   ---------------------------------------------------------------
   All automation, theme applying & form binding runs automatically.
=============================================================== */

// A. Dynamic Brand Name Extractor Engine
window.getDomainBrand = function (domainInput) {
  var defaultFallback = "";
  if (window.PROJECT_SLUG) {
    defaultFallback = window.PROJECT_SLUG.toLowerCase().replace(/[^a-z0-9_-]/g, "");
  } else if (window.PROJECT_NAME) {
    defaultFallback = window.PROJECT_NAME.toLowerCase().replace(/\s+/g, "").replace(/[^a-z0-9]/g, "");
  }

  var raw = domainInput ? domainInput : (window.DOMAIN_NAME ? window.DOMAIN_NAME : (typeof window !== "undefined" && window.location ? window.location.hostname : ""));
  if (!raw) {
    return defaultFallback;
  } 
  var str = raw.replace(/^(?:https?:)?\/\//i, "");
  str = str.split("/")[0].split("?")[0].split("#")[0].split(":")[0].trim().toLowerCase();
  str = str.replace(/^(?:www|m|lp)\./i, "");

  var isLocal = false;
  if (str === "localhost") {
    isLocal = true;
  } else if (/^[0-9.]+$/.test(str)) { 
    isLocal = true;
  }

  if (isLocal) {
    if (window.DOMAIN_NAME) {
      if (window.DOMAIN_NAME.indexOf("localhost") === -1 && window.DOMAIN_NAME.indexOf("127.0.0.1") === -1) {
        return window.getDomainBrand(window.DOMAIN_NAME);
      }
    }
    return defaultFallback;
  }

  var parts = str.split(".");
  if (parts.length >= 2) {
    return parts[0];
  }
  return str ? str : defaultFallback;
};
window.DOMAIN_BRAND = window.getDomainBrand();

// B. Apply Theme Colors Engine
window.applyThemeColors = function () {
  const c = window.THEME_COLORS;
  if (!c) return;

  const primary = c.primary ? c.primary : "#b95734";
  const hover = c.hover ? c.hover : "#09223f";
  const btnText = c.btnText ? c.btnText : "#ffffff";
  const mainHeading = c.mainHeading ? c.mainHeading : (c.heading ? c.heading : "#111111");
  const subHeading = c.subHeading ? c.subHeading : "#666666";
  const heading = c.heading ? c.heading : "#111111";
  const text = c.text ? c.text : "#444444";

  // 1. Set CSS root variables
  const root = document.documentElement;
  if (root && root.style) {
    root.style.setProperty("--theme-primary", primary);
    root.style.setProperty("--theme-hover", hover);
    root.style.setProperty("--theme-btn-text", btnText);
    root.style.setProperty("--theme-main-heading", mainHeading);
    root.style.setProperty("--theme-sub-heading", subHeading);
    root.style.setProperty("--theme-heading", heading);
    root.style.setProperty("--theme-text", text);

    root.style.setProperty("--gold", primary);
    root.style.setProperty("--green", primary);
    root.style.setProperty("--brand-purple", primary);
    root.style.setProperty("--birla-blue", primary);
    root.style.setProperty("--blue", heading);
    root.style.setProperty("--color-gold", primary);
    root.style.setProperty("--color-border-gold", primary);
    root.style.setProperty("--color-brand", heading);
    root.style.setProperty("--color-brand-hover", hover);
    root.style.setProperty("--color-primary", heading);
    root.style.setProperty("--color-primary-dark", hover);
    root.style.setProperty("--color-heading-brown", mainHeading);
  }
};

// Run immediately
if (typeof window.applyThemeColors === "function") {
  window.applyThemeColors();
}

// Helper to build config key -> value map (shared between early observer & applyProjectConfig)
window._getConfigMap = function () {
  const pName = window.PROJECT_NAME || "";
  const map = {
    PROJECT_NAME: pName,
    PROJECT_SHORT_NAME: window.PROJECT_SHORT_NAME || pName,
    DEVELOPER_NAME: window.DEVELOPER_NAME || "",
    PROJECT_LOCATION: window.PROJECT_LOCATION || "",
    PROJECT_PRICE: window.PROJECT_PRICE || "",
    PROJECT_CONFIG: window.PROJECT_CONFIG || "",
    PROJECT_STATUS: window.PROJECT_STATUS || "",
    RERA_NO: window.RERA_NO || "",
    MAP_LABEL: window.MAP_LABEL || ""
  };
  for (let i = 1; i <= 4; i++) {
    map["UNIT_" + i + "_TYPE"] = window["UNIT_" + i + "_TYPE"] || "";
    map["UNIT_" + i + "_TITLE"] = window["UNIT_" + i + "_TITLE"] || "";
    map["UNIT_" + i + "_SIZE"] = window["UNIT_" + i + "_SIZE"] || "";
    map["UNIT_" + i + "_PRICE"] = window["UNIT_" + i + "_PRICE"] || "";
  }
  for (let i = 1; i <= 6; i++) {
    map["GALLERY_" + i + "_LABEL"] = (window.GALLERY_LABELS && window.GALLERY_LABELS["gallery" + i]) || "";
    map["AMENITY_" + i + "_LABEL"] = (window.AMENITY_LABELS && window.AMENITY_LABELS["amenity" + i]) || "";
  }
  return map;
};

// Helper to build image alt map (shared between early observer & applyProjectConfig)
window._getImageAlts = function () {
  const pName = window.PROJECT_NAME || "";
  const alts = {
    logo: pName,
    banner1: pName + " Banner 1",
    banner2: pName + " Banner 2",
    smDevice1: pName + " Mobile Banner 1",
    smDevice2: pName + " Mobile Banner 2",
    overview: pName + " - Elevation",
    masterplan: pName + " — Site Master Plan Layout",
    unit1Plan: window.UNIT_1_TITLE || (pName + " Floor Plan 1"),
    unit2Plan: window.UNIT_2_TITLE || (pName + " Floor Plan 2"),
    unit3Plan: window.UNIT_3_TITLE || (pName + " Floor Plan 3")
  };
  for (let i = 1; i <= 6; i++) {
    alts["gallery" + i] = (window.GALLERY_LABELS && window.GALLERY_LABELS["gallery" + i]) || pName;
    alts["amenity" + i] = (window.AMENITY_LABELS && window.AMENITY_LABELS["amenity" + i]) || pName;
  }
  return alts;
};

// Shared node binder for config attributes, backgrounds & map iframe
window._bindConfigNode = function (el, imgs, map, alts, pName) {
  if (el.hasAttribute("data-config-src")) {
    const k = el.getAttribute("data-config-src");
    if (k && imgs[k] && el.getAttribute("src") !== imgs[k]) el.src = imgs[k];
  }
  if (el.hasAttribute("data-config-alt")) {
    const k = el.getAttribute("data-config-alt");
    el.alt = (k && alts[k]) ? alts[k] : pName;
  }
  if (el.hasAttribute("data-config")) {
    const k = el.getAttribute("data-config");
    if (k && Object.prototype.hasOwnProperty.call(map, k) && el.textContent !== (map[k] || "")) {
      el.textContent = map[k] || "";
    }
  }
  if (el.id === "developer" && imgs.developerBg) el.style.backgroundImage = `url('${imgs.developerBg}')`;
  else if (el.id === "privacyHeroBanner" && imgs.banner1) el.style.backgroundImage = `url('${imgs.banner1}')`;
  else if (el.tagName === "FOOTER" && imgs.footerBg) el.style.backgroundImage = `url('${imgs.footerBg}')`;
  else if (el.tagName === "IFRAME" && window.MAP_EMBED_URL && el.closest && el.closest("#location") && el.getAttribute("src") !== window.MAP_EMBED_URL) {
    el.src = window.MAP_EMBED_URL;
  }
};

// B. Auto-bind Call, WhatsApp, RERA & Global Buttons across UI
window.applyProjectConfig = function () {
  if (typeof window.applyThemeColors === "function") {
    window.applyThemeColors();
  }

  // Update WhatsApp links
  const waUrl = window.WHATSAPP_URL || ("https://wa.me/" + window.WHATSAPP_NO + "?text=" + encodeURIComponent("Hi interested in " + window.PROJECT_NAME));
  document.querySelectorAll("#mobileStickyWhatsapp, #mobile-whatsapp, .whatsapp-link, a[href*='wa.me']").forEach((btn) => {
    btn.href = waUrl;
  });

  // Update Calling links & display text
  const callTel = "tel:+" + String(window.CALL_NO).replace(/^\+/, "");
  const callShort = String(window.CALL_NO).replace(/^\+?91/, "");
  document.querySelectorAll("#mobileStickyCall, #mobile-call, .call-link, .phone-btn, #popupMenu .drawer-phone-btn, a[href^='tel:']").forEach((btn) => {
    btn.href = callTel;
    if (btn.classList.contains("phone-btn") || btn.closest("#popupMenu")) {
      const svg = btn.querySelector("svg");
      btn.innerHTML = (svg ? svg.outerHTML : "") + " " + callShort;
    }
  });

  document.querySelectorAll(".call-display, .header-phone-display").forEach((el) => {
    if (window.CALL_DISPLAY) el.textContent = window.CALL_DISPLAY;
  });

  if (window.LOGO_IMAGE) {
    document.querySelectorAll(".nav-logo, .header-wrap img, #leadModal .logo img, .privacy-nav-logo").forEach((img) => {
      img.src = window.LOGO_IMAGE;
      if (window.PROJECT_NAME) img.alt = window.PROJECT_NAME;
    });
  }

  const domainBrand = typeof window.getDomainBrand === "function" ? window.getDomainBrand() : (window.PROJECT_SLUG ? window.PROJECT_SLUG.toLowerCase().replace(/[^a-z0-9_-]/g, "") : "");
  document.querySelectorAll(".dynamic-domain-brand").forEach((el) => {
    el.textContent = domainBrand;
  });

  // Bind all config nodes, images, backgrounds & map
  const imgs = window.IMAGES || {};
  const map = window._getConfigMap();
  const alts = window._getImageAlts();
  const pName = window.PROJECT_NAME || "";
  document.querySelectorAll("[data-config], [data-config-src], [data-config-alt], #developer, #privacyHeroBanner, footer, #location iframe").forEach((el) => {
    window._bindConfigNode(el, imgs, map, alts, pName);
  });

  // Update Global Buttons
  const btns = window.GLOBAL_BUTTONS;
  if (btns) {
    const btnMap = [
      ["#mobileStickyCall span, #mobile-call span", btns.mobileCall],
      ["#mobileStickyEnquire span, .mobile-cta .enquire span", btns.mobileEnquire],
      ["#mobileStickyWhatsapp span, .mobile-cta .whatsapp span", btns.mobileWhatsApp]
    ];
    btnMap.forEach(([sel, label]) => {
      const el = document.querySelector(sel);
      if (el && label) el.textContent = label;
    });
  }

  if (typeof window.autoPopulateTrackingForms === "function") {
    window.autoPopulateTrackingForms();
  }
};

if (typeof document !== "undefined") {
  if (document.readyState === "loading" && typeof MutationObserver !== "undefined" && document.documentElement) {
    const _earlyImgs = window.IMAGES || {};
    const _earlyMap = window._getConfigMap();
    const _earlyAlts = window._getImageAlts();
    const _earlyPName = window.PROJECT_NAME || "";
    const _earlySelector = "[data-config-src], [data-config-alt], [data-config], #developer, #privacyHeroBanner, footer, #location iframe";

    const _earlyObserver = new MutationObserver(function (mutations) {
      for (let i = 0; i < mutations.length; i++) {
        const added = mutations[i].addedNodes;
        for (let j = 0; j < added.length; j++) {
          const node = added[j];
          if (node.nodeType !== 1) continue;
          window._bindConfigNode(node, _earlyImgs, _earlyMap, _earlyAlts, _earlyPName);
          if (node.querySelectorAll) {
            const nested = node.querySelectorAll(_earlySelector);
            for (let m = 0; m < nested.length; m++) {
              window._bindConfigNode(nested[m], _earlyImgs, _earlyMap, _earlyAlts, _earlyPName);
            }
          }
        }
      }
    });
    _earlyObserver.observe(document.documentElement, { childList: true, subtree: true });
    document.addEventListener("DOMContentLoaded", function () {
      _earlyObserver.disconnect();
      window.applyProjectConfig();
    });
  } else if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", window.applyProjectConfig);
  } else {
    window.applyProjectConfig();
  }
}
