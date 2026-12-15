
// ===============================================================
// 1. MASTER THEME COLORS (1 place se poore project ke colors change karein)
// ===============================================================
window.THEME_COLORS = {
  primary: "#0E6B3A",      // 🟢 Primary / Accent Color (Deep Forest Green from PeninsulaPark logo)
  hover: "#073D21",        // 🌲 Button Hover Color (Dark Pine Green)
  btnText: "#ffffff",      // ⚪ Button & Badge Text Color (White)
  mainHeading: "#14241B",  // ⚫ Main Headings Color (Deep Charcoal-Pine)
  subHeading: "#0E6B3A",   // 🟢 Subheadings & Location Color (Deep Forest Green)
  heading: "#14241B",      // 🔷 Card Titles, Form Labels & Subtitles
  text: "#222B26"          // 📝 Body Content & Paragraph Text Color
};

// ===============================================================
// 2. Backend API & Google Sheet Settings & Project Variables
// ===============================================================
window.PROJECT_ID = "3244260";
window.PROJECT_NAME = "Peninsula Park Elite Villas";
window.DEVELOPER_NAME = "Peninsula Infra Development Pvt. Ltd.";
window.CITY_ID = "1";
window.CITY_DISPLAY = "Bangalore";
window.CITY_SLUG = "bangalore";
window.PROJECT_LOCATION = "NH-648 & STRR Road, Sarjapur, Bangalore";
window.PROJECT_PRICE = "₹ 1.6 Cr*";
window.PROJECT_CONFIG = "3 BHK Independent Villas";
window.PROJECT_LAND_AREA = "30 Acres";
window.PROJECT_LAUNCH_DATE = "Phase 3";
window.PROJECT_TOWERS = "206 Exclusive Villas";
window.PROJECT_STATUS = "New Launch / Phase 3";
window.RERA_NO = "PRM/KA/RERA/1251/308/PR/230522/004899";

// Unit Configurations (Pricing & Floor Plans)
window.UNIT_1_TYPE = "3 BHK";
window.UNIT_1_TITLE = "3 BHK Independent Villas";
window.UNIT_1_SIZE = "On Request";
window.UNIT_1_PRICE = window.PROJECT_PRICE;

window.UNIT_2_TYPE = "3 BHK + Terrace";
window.UNIT_2_TITLE = "3 BHK Independent + Terrace Garden";
window.UNIT_2_SIZE = "On Request";
window.UNIT_2_PRICE = "On Request";

window.MAP_EMBED_URL = "https://www.google.com/maps?q=Peninsula+Park+Elite+Sarjapur+Bangalore&output=embed";
window.MAP_LABEL = "Sarjapur, Bangalore";

window.SHEET_NAME = "bangalore";
window.SECRET_KEY = "6c7f9ad8b2a1e0f4d5a8c0b9f6e2a4d190";

window.SHEET_WEBHOOK = "https://script.google.com/macros/s/AKfycbw2MGrCI0lVGZZD049RrqM52ubNIHHZLzuk7mIg9KMVacJREV9sw05jnPMvT5OeNtWt/exec";
window.PROPTIGER_URL = "https://www.proptiger.com/data/v1/entity/enquiry";

// ===============================================================
// 3. Domain & URLs (Change only DOMAIN_NAME - automatically applies everywhere)
// ===============================================================
window.DOMAIN_NAME = "https://bangaloreluxuryvillas.co.in/penisula-park-elite";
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
  footerBg: "images/footer/footer.webp",
  masterplan: "images/masterplan/masterplan.webp",
  unit1Plan: "images/masterplan/2bhk.webp",
  unit2Plan: "images/masterplan/3bhk.webp",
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
  gallery1: "Independent Villas with Covered Parking",
  gallery2: "Private Terrace Garden & Sit-Out",
  gallery3: "Resort-Style Poolside & Villa Views",
  gallery4: "Spacious 3-Level Independent Villa",
  gallery5: "Landscaped Villa Avenue & Streetscape",
  gallery6: "30-Acre Gated Villa Community"
};

window.AMENITY_LABELS = {
  amenity1: "Kids' Play Area",
  amenity2: "Fully Equipped Gymnasium",
  amenity3: "Swimming Pool",
  amenity4: "Outdoor Sports Court",
  amenity5: "Indoor Community & Banquet Hall",
  amenity6: "Reflexology Pathway & Landscaped Park"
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
  const devName = window.DEVELOPER_NAME || "";
  const pPrice = window.PROJECT_PRICE || "";
  const pLoc = window.PROJECT_LOCATION || "";
  const pCfg = window.PROJECT_CONFIG || "";
  const pCity = window.CITY_DISPLAY || "";
  const pStatus = window.PROJECT_STATUS || "";
  return {
    PROJECT_NAME: pName,
    PROJECT_NAME_UPPER: pName.toUpperCase(),
    PROJECT_NAME_FIRST_CHAR: pName.charAt(0),
    PROJECT_NAME_REST: pName.slice(1),
    OVERVIEW_HEADING: "WELCOME TO " + pName.toUpperCase(),
    DEVELOPER_NAME: devName,
    CITY_DISPLAY: pCity,
    PROJECT_LOCATION: pLoc,
    PROJECT_PRICE: pPrice,
    PROJECT_CONFIG: pCfg,
    PROJECT_LAND_AREA: window.PROJECT_LAND_AREA || "",
    PROJECT_LAUNCH_DATE: window.PROJECT_LAUNCH_DATE || "",
    PROJECT_TOWERS: window.PROJECT_TOWERS || "",
    PROJECT_STATUS: pStatus,
    RERA_NO: window.RERA_NO || "",
    UNIT_1_TYPE: window.UNIT_1_TYPE || "",
    UNIT_1_TITLE: window.UNIT_1_TITLE || "",
    UNIT_1_SIZE: window.UNIT_1_SIZE || "",
    UNIT_1_PRICE: window.UNIT_1_PRICE || "",
    UNIT_2_TYPE: window.UNIT_2_TYPE || "",
    UNIT_2_TITLE: window.UNIT_2_TITLE || "",
    UNIT_2_SIZE: window.UNIT_2_SIZE || "",
    UNIT_2_PRICE: window.UNIT_2_PRICE || "",
    MAP_LABEL: window.MAP_LABEL || "",
    ORIGIN_LABEL: "📍 Origin: " + pName,
    HERO_PRICE_PREFIX: "Premium " + pCfg + " Starting at",
    FOOTER_SUBTITLE: "Premium " + pCfg + " — " + (window.MAP_LABEL || pCity),
    FOOTER_COPYRIGHT: "© 2026 " + pName + ". All rights reserved.",
    CALL_DISPLAY: window.CALL_DISPLAY || "",
    BASE_URL: window.BASE_URL || "",
    GALLERY_1_LABEL: (window.GALLERY_LABELS && window.GALLERY_LABELS.gallery1) || "",
    GALLERY_2_LABEL: (window.GALLERY_LABELS && window.GALLERY_LABELS.gallery2) || "",
    GALLERY_3_LABEL: (window.GALLERY_LABELS && window.GALLERY_LABELS.gallery3) || "",
    GALLERY_4_LABEL: (window.GALLERY_LABELS && window.GALLERY_LABELS.gallery4) || "",
    GALLERY_5_LABEL: (window.GALLERY_LABELS && window.GALLERY_LABELS.gallery5) || "",
    GALLERY_6_LABEL: (window.GALLERY_LABELS && window.GALLERY_LABELS.gallery6) || "",
    AMENITY_1_LABEL: (window.AMENITY_LABELS && window.AMENITY_LABELS.amenity1) || "",
    AMENITY_2_LABEL: (window.AMENITY_LABELS && window.AMENITY_LABELS.amenity2) || "",
    AMENITY_3_LABEL: (window.AMENITY_LABELS && window.AMENITY_LABELS.amenity3) || "",
    AMENITY_4_LABEL: (window.AMENITY_LABELS && window.AMENITY_LABELS.amenity4) || "",
    AMENITY_5_LABEL: (window.AMENITY_LABELS && window.AMENITY_LABELS.amenity5) || "",
    AMENITY_6_LABEL: (window.AMENITY_LABELS && window.AMENITY_LABELS.amenity6) || ""
  };
};

// B. Auto-bind Call, WhatsApp, RERA & Global Buttons across UI
window.applyProjectConfig = function () {
  // Apply master theme colors
  if (typeof window.applyThemeColors === "function") {
    window.applyThemeColors();
  }

  // Update WhatsApp links (respects window.WHATSAPP_URL defined at top of config.js)
  const waUrl = window.WHATSAPP_URL || ("https://wa.me/" + window.WHATSAPP_NO + "?text=" + encodeURIComponent("Hi interested in " + window.PROJECT_NAME));
  const waBtns = document.querySelectorAll(
    "#mobileStickyWhatsapp, #mobile-whatsapp, .whatsapp-link, a[href*='wa.me']"
  );
  waBtns.forEach((btn) => {
    btn.href = waUrl;
  });

  // Update Calling links & display text
  const callTel = "tel:+" + String(window.CALL_NO).replace(/^\+/, "");
  const callShort = String(window.CALL_NO).replace(/^\+?91/, "");
  const callBtns = document.querySelectorAll(
    "#mobileStickyCall, #mobile-call, .call-link, .phone-btn, #popupMenu li:last-child a, a[href^='tel:']"
  );
  callBtns.forEach((btn) => {
    btn.href = callTel;
    if (btn.classList.contains("phone-btn") || btn.closest("#popupMenu")) {
      const svg = btn.querySelector("svg");
      btn.innerHTML = (svg ? svg.outerHTML : "") + " " + callShort;
    }
  });

  // Update Call display text
  const callDisplays = document.querySelectorAll(
    ".call-display, .header-phone-display"
  );
  callDisplays.forEach((el) => {
    if (window.CALL_DISPLAY) el.textContent = window.CALL_DISPLAY;
  });

  // Update Logo across UI (Navbar, Header, Lead Modal, Privacy Policy)
  if (window.LOGO_IMAGE) {
    const logoEls = document.querySelectorAll(".nav-logo, .header-wrap img, #leadModal .logo img, .privacy-nav-logo");
    logoEls.forEach((img) => {
      img.src = window.LOGO_IMAGE;
      if (window.PROJECT_NAME) img.alt = window.PROJECT_NAME;
    });
  }

  // Update Dynamic Domain Brand across site & Privacy Policy
  const domainBrand = typeof window.getDomainBrand === "function" ? window.getDomainBrand() : (window.PROJECT_SLUG ? window.PROJECT_SLUG.toLowerCase().replace(/[^a-z0-9_-]/g, "") : "");
  const domainBrandEls = document.querySelectorAll(".dynamic-domain-brand");
  domainBrandEls.forEach((el) => {
    el.textContent = domainBrand;
  });

  // Bind all [data-config="KEY"], [data-config-src="KEY"], [data-config-alt="KEY"] elements
  const pName = window.PROJECT_NAME || "";
  const configMap = window._getConfigMap();

  document.querySelectorAll("[data-config]").forEach((el) => {
    const key = el.getAttribute("data-config");
    if (key && Object.prototype.hasOwnProperty.call(configMap, key)) {
      el.textContent = configMap[key] || "";
    }
  });

  if (window.IMAGES) {
    document.querySelectorAll("[data-config-src]").forEach((el) => {
      const key = el.getAttribute("data-config-src");
      if (key && window.IMAGES[key]) {
        el.src = window.IMAGES[key];
      }
    });

    const imageAlts = {
      logo: pName,
      banner1: pName + " Banner 1",
      banner2: pName + " Banner 2",
      smDevice1: pName + " Mobile Banner 1",
      smDevice2: pName + " Mobile Banner 2",
      overview: pName + " - Elevation",
      masterplan: pName + " — Site Master Plan Layout",
      unit1Plan: window.UNIT_1_TITLE || (pName + " Floor Plan 1"),
      unit2Plan: window.UNIT_2_TITLE || (pName + " Floor Plan 2"),
      gallery1: (window.GALLERY_LABELS && window.GALLERY_LABELS.gallery1) || pName,
      gallery2: (window.GALLERY_LABELS && window.GALLERY_LABELS.gallery2) || pName,
      gallery3: (window.GALLERY_LABELS && window.GALLERY_LABELS.gallery3) || pName,
      gallery4: (window.GALLERY_LABELS && window.GALLERY_LABELS.gallery4) || pName,
      gallery5: (window.GALLERY_LABELS && window.GALLERY_LABELS.gallery5) || pName,
      gallery6: (window.GALLERY_LABELS && window.GALLERY_LABELS.gallery6) || pName,
      amenity1: (window.AMENITY_LABELS && window.AMENITY_LABELS.amenity1) || pName,
      amenity2: (window.AMENITY_LABELS && window.AMENITY_LABELS.amenity2) || pName,
      amenity3: (window.AMENITY_LABELS && window.AMENITY_LABELS.amenity3) || pName,
      amenity4: (window.AMENITY_LABELS && window.AMENITY_LABELS.amenity4) || pName,
      amenity5: (window.AMENITY_LABELS && window.AMENITY_LABELS.amenity5) || pName,
      amenity6: (window.AMENITY_LABELS && window.AMENITY_LABELS.amenity6) || pName
    };
    document.querySelectorAll("[data-config-alt]").forEach((img) => {
      const key = img.getAttribute("data-config-alt");
      if (key && imageAlts[key]) {
        img.alt = imageAlts[key];
      } else if (pName) {
        img.alt = pName;
      }
    });

    const devSec = document.getElementById("developer");
    if (devSec && window.IMAGES.developerBg) devSec.style.backgroundImage = `url('${window.IMAGES.developerBg}')`;
    const footerEl = document.querySelector("footer");
    if (footerEl && window.IMAGES.footerBg) footerEl.style.backgroundImage = `url('${window.IMAGES.footerBg}')`;
    const ppBanner = document.getElementById("privacyHeroBanner");
    if (ppBanner && window.IMAGES.banner1) ppBanner.style.backgroundImage = `url('${window.IMAGES.banner1}')`;
  }

  // Sync Google Map Embed URL
  if (window.MAP_EMBED_URL) {
    const mapFrame = document.querySelector("#location iframe");
    if (mapFrame && mapFrame.getAttribute("src") !== window.MAP_EMBED_URL) {
      mapFrame.src = window.MAP_EMBED_URL;
    }
  }

  // Update Global Buttons
  const btns = window.GLOBAL_BUTTONS;
  if (btns) {
    // 1. Mobile Call Button
    const mCallSpan = document.querySelector("#mobileStickyCall span, #mobile-call span");
    if (mCallSpan && btns.mobileCall) {
      mCallSpan.textContent = btns.mobileCall;
    }

    // 3. Mobile Enquire Button
    const mEnquireSpan = document.querySelector("#mobileStickyEnquire span, .mobile-cta .enquire span");
    if (mEnquireSpan && btns.mobileEnquire) {
      mEnquireSpan.textContent = btns.mobileEnquire;
    }

    // 4. Mobile WhatsApp Button
    const mWaSpan = document.querySelector("#mobileStickyWhatsapp span, .mobile-cta .whatsapp span");
    if (mWaSpan && btns.mobileWhatsApp) {
      mWaSpan.textContent = btns.mobileWhatsApp;
    }
  }

  // Sync hidden form inputs dynamically from config
  if (typeof window.autoPopulateTrackingForms === "function") {
    window.autoPopulateTrackingForms();
  }
};

if (typeof document !== "undefined") {
  if (document.readyState === "loading" && typeof MutationObserver !== "undefined" && document.documentElement) {
    const _earlyImgs = window.IMAGES || {};
    const _earlyMap = window._getConfigMap();
    const _earlyPName = window.PROJECT_NAME || "";
    const _earlyAlts = {
      logo: _earlyPName,
      banner1: _earlyPName + " Banner 1",
      banner2: _earlyPName + " Banner 2",
      smDevice1: _earlyPName + " Mobile Banner 1",
      smDevice2: _earlyPName + " Mobile Banner 2",
      overview: _earlyPName + " - Elevation",
      masterplan: _earlyPName + " — Site Master Plan Layout",
      unit1Plan: window.UNIT_1_TITLE || (_earlyPName + " Floor Plan 1"),
      unit2Plan: window.UNIT_2_TITLE || (_earlyPName + " Floor Plan 2"),
      gallery1: (window.GALLERY_LABELS && window.GALLERY_LABELS.gallery1) || _earlyPName,
      gallery2: (window.GALLERY_LABELS && window.GALLERY_LABELS.gallery2) || _earlyPName,
      gallery3: (window.GALLERY_LABELS && window.GALLERY_LABELS.gallery3) || _earlyPName,
      gallery4: (window.GALLERY_LABELS && window.GALLERY_LABELS.gallery4) || _earlyPName,
      gallery5: (window.GALLERY_LABELS && window.GALLERY_LABELS.gallery5) || _earlyPName,
      gallery6: (window.GALLERY_LABELS && window.GALLERY_LABELS.gallery6) || _earlyPName,
      amenity1: (window.AMENITY_LABELS && window.AMENITY_LABELS.amenity1) || _earlyPName,
      amenity2: (window.AMENITY_LABELS && window.AMENITY_LABELS.amenity2) || _earlyPName,
      amenity3: (window.AMENITY_LABELS && window.AMENITY_LABELS.amenity3) || _earlyPName,
      amenity4: (window.AMENITY_LABELS && window.AMENITY_LABELS.amenity4) || _earlyPName,
      amenity5: (window.AMENITY_LABELS && window.AMENITY_LABELS.amenity5) || _earlyPName,
      amenity6: (window.AMENITY_LABELS && window.AMENITY_LABELS.amenity6) || _earlyPName
    };
    function _bindEarlyNode(el) {
      if (el.hasAttribute("data-config-src")) {
        const k = el.getAttribute("data-config-src");
        if (k && _earlyImgs[k] && el.getAttribute("src") !== _earlyImgs[k]) el.src = _earlyImgs[k];
      }
      if (el.hasAttribute("data-config-alt")) {
        const k = el.getAttribute("data-config-alt");
        el.alt = (k && _earlyAlts[k]) ? _earlyAlts[k] : _earlyPName;
      }
      if (el.hasAttribute("data-config")) {
        const k = el.getAttribute("data-config");
        if (k && Object.prototype.hasOwnProperty.call(_earlyMap, k) && el.textContent !== (_earlyMap[k] || "")) {
          el.textContent = _earlyMap[k] || "";
        }
      }
      if (el.id === "developer" && _earlyImgs.developerBg) el.style.backgroundImage = `url('${_earlyImgs.developerBg}')`;
      else if (el.id === "privacyHeroBanner" && _earlyImgs.banner1) el.style.backgroundImage = `url('${_earlyImgs.banner1}')`;
      else if (el.tagName === "FOOTER" && _earlyImgs.footerBg) el.style.backgroundImage = `url('${_earlyImgs.footerBg}')`;
      else if (el.tagName === "IFRAME" && window.MAP_EMBED_URL && el.closest && el.closest("#location") && el.getAttribute("src") !== window.MAP_EMBED_URL) {
        el.src = window.MAP_EMBED_URL;
      }
    }
    const _earlyObserver = new MutationObserver(function (mutations) {
      for (let i = 0; i < mutations.length; i++) {
        const added = mutations[i].addedNodes;
        for (let j = 0; j < added.length; j++) {
          const node = added[j];
          if (node.nodeType !== 1) continue;
          _bindEarlyNode(node);
          if (node.querySelectorAll) {
            const nested = node.querySelectorAll("[data-config-src], [data-config-alt], [data-config], #developer, #privacyHeroBanner, footer, #location iframe");
            for (let m = 0; m < nested.length; m++) {
              _bindEarlyNode(nested[m]);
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
