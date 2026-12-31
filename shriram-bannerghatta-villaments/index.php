<?php
// Ensure trailing slash when accessed as a folder without one (prevents broken relative CSS/JS/images)
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$scriptDir   = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
if ($scriptDir !== '' && $requestPath === $scriptDir) {
    $qs = !empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '';
    header('Location: ' . $scriptDir . '/' . $qs, true, 301);
    exit;
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/content.php';
require_once __DIR__ . '/form.php';

// Dynamic folder auto-discovery (like solpp):
// Drop any image into images/amenities/ or images/gallery/ and it reflects automatically!
$amenityImages = getImagesFromFolder('images/amenities');
$galleryImages = getImagesFromFolder('images/gallery');

$amenityData = [];
foreach ($amenityImages as $aPath) {
    $amenityData[] = [
        'src'     => $aPath,
        'caption' => formatImageCaption($aPath, $content['amenities']['captions']),
    ];
}

$galleryData = [];
foreach ($galleryImages as $gPath) {
    $galleryData[] = [
        'src'     => $gPath,
        'caption' => formatImageCaption($gPath, $content['gallery']['captions']),
    ];
}
$firstGallery = $galleryData[0] ?? ['src' => HERO_IMAGE, 'caption' => PROJECT_NAME];
?>
<!DOCTYPE html>
<html lang="en-IN" data-scroll-behavior="smooth">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="theme-color" content="#ffffff" />
  <title><?= e(PROJECT_NAME) ?> | <?= e(PROJECT_TAGLINE) ?> New Launch</title>
  <meta name="description" content="<?= e(PROJECT_NAME) ?>, <?= e(PROJECT_TAGLINE) ?>: <?= e(PROJECT_CONFIG) ?>, expected from <?= e(PROJECT_PRICE) ?>. Price, plans, EOI." />
  <meta name="robots" content="index, follow, max-image-preview:large" />
  <link rel="icon" type="image/webp" href="<?= e(FAVICON_PNG) ?>" />
  <link rel="shortcut icon" href="<?= e(FAVICON_PNG) ?>" />
  <link rel="apple-touch-icon" href="<?= e(APPLE_ICON) ?>" />
  <link rel="preload" href="fonts/Switzer_Variable.woff2" as="font" type="font/woff2" crossorigin />
  <link rel="preload" as="image" href="<?= e(HERO_IMAGE) ?>" fetchpriority="high" />
  <link rel="stylesheet" href="css/global.css?v=6.5" />

  <!-- DataLayer Initialization & JS Config Bridge -->
  <script>
    window.dataLayer = window.dataLayer || [];
    <?= renderJsConfigBridge($GLOBAL_BUTTONS) ?>
  </script>
  <?php include __DIR__ . '/includes/gtm-header.php'; ?>
  <!-- Form Meta Attribution & Cookies (UNTOUCHED) -->
  <script src="formMeta.js?v=3.0"></script>
</head>
<body class="bg-paper text-ink antialiased">
  <?php include __DIR__ . '/includes/gtm-body.php'; ?>

  <?php include __DIR__ . '/includes/header.php'; ?>

  <main id="main" class="pt-[64px] lg:pt-[72px]">
    <?php include __DIR__ . '/includes/hero.php'; ?>
    <?php include __DIR__ . '/includes/overview.php'; ?>
    <?php include __DIR__ . '/includes/pricing.php'; ?>
    <?php include __DIR__ . '/includes/offices.php'; ?>
    <?php include __DIR__ . '/includes/floor-plans.php'; ?>
    <?php include __DIR__ . '/includes/amenities.php'; ?>
    <?php include __DIR__ . '/includes/gallery.php'; ?>
    <?php include __DIR__ . '/includes/location.php'; ?>
    <?php // include __DIR__ . '/includes/virtual-visit.php'; ?>
  </main>

  <?php include __DIR__ . '/includes/footer.php'; ?>

  <!-- Lead Enquiry Modal (Tailwind utilities + reusable form.php) -->
  <div id="leadModal" class="rs-modal-overlay fixed inset-0 hidden items-center justify-center p-4 bg-deep/80 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="leadModalTitle" onclick="if(event.target===this) closeLeadModal()">
    <div class="rs-modal-card relative w-full bg-white text-ink p-6 overflow-y-auto shadow">
      <button type="button" class="rs-modal-close absolute top-4 right-4 grid size-9 place-items-center rounded-full bg-stone text-ink transition" aria-label="Close modal" onclick="closeLeadModal()">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
      </button>
      <div class="mb-2">
        <img src="<?= e(LOGO_DARK) ?>" alt="<?= e(DEVELOPER_NAME) ?>" class="nav-logo" style="height:58px;width:auto;max-width:250px;display:block;object-fit:contain;mix-blend-mode:multiply;" />
        <h2 id="leadModalTitle" class="mt-3 text-[24px] font-semibold tracking-[-0.02em] text-ink">Enquire now</h2>
        <p id="leadModalSubtitle" class="mt-1 text-[16px] text-ink-mute">Share your details for price sheet, floor plans &amp; exclusive launch offers.</p>
      </div>
      <?php renderLeadForm('modalForm', 'Popup Modal', 'modalConsentCheck', 'SUBMIT'); ?>
    </div>
  </div>

  <!-- Lightbox Modal (Tailwind utilities) -->
  <div id="lightboxModal" class="rs-lightbox fixed inset-0 hidden items-center justify-center p-4" onclick="if(event.target===this) closeLightbox()">
    <button type="button" class="rs-lb-btn absolute top-4 right-4 grid size-11 place-items-center rounded-full text-white transition" aria-label="Close gallery" onclick="closeLightbox()">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
    </button>
    <button type="button" class="rs-lb-btn absolute left-4 grid size-11 place-items-center rounded-full text-white transition" style="top:50%;transform:translateY(-50%);" aria-label="Previous image" onclick="prevLightbox()">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
    </button>
    <div class="text-center">
      <img id="lightboxImage" src="" alt="Gallery view" class="object-contain" />
      <p id="lightboxCaption" class="mt-3 text-[16px] text-white/85"></p>
    </div>
    <button type="button" class="rs-lb-btn absolute right-4 grid size-11 place-items-center rounded-full text-white transition" style="top:50%;transform:translateY(-50%);" aria-label="Next image" onclick="nextLightbox()">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
    </button>
  </div>

  <?php include __DIR__ . '/includes/mobile-sticky-cta.php'; ?>

  <!-- Interactive UI Script -->
  <script>
    const galleryItems = <?= json_encode($galleryData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
    const amenityItems = <?= json_encode($amenityData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
    let currentGalleryIdx = 0;
    let activeLightboxMode = "gallery";
    let activeLightboxIdx = 0;

    function setGallerySlide(idx) {
      if (!galleryItems.length) return;
      currentGalleryIdx = (idx + galleryItems.length) % galleryItems.length;
      const mainImg = document.getElementById("galleryMainImg");
      const mainCap = document.getElementById("galleryMainCaption");
      const numEl = document.getElementById("galleryCurrentNum");
      const barEl = document.getElementById("galleryProgressBar");
      if (mainImg) {
        mainImg.src = galleryItems[currentGalleryIdx].src;
        mainImg.alt = galleryItems[currentGalleryIdx].caption;
      }
      if (mainCap) mainCap.textContent = galleryItems[currentGalleryIdx].caption;
      if (numEl) numEl.textContent = String(currentGalleryIdx + 1).padStart(2, "0");
      if (barEl) barEl.style.width = (((currentGalleryIdx + 1) / galleryItems.length) * 100) + "%";
      document.querySelectorAll("[data-gallery-thumb]").forEach((btn, i) => {
        if (i === currentGalleryIdx) {
          btn.classList.add("ring-2", "ring-brand", "ring-offset-2");
          btn.classList.remove("opacity-70");
          btn.scrollIntoView({ behavior: "smooth", inline: "center", block: "nearest" });
        } else {
          btn.classList.remove("ring-2", "ring-brand", "ring-offset-2");
          btn.classList.add("opacity-70");
        }
      });
    }

    function renderLightboxItem(list, idx) {
      if (!list.length) return;
      activeLightboxIdx = (idx + list.length) % list.length;
      const lbImg = document.getElementById("lightboxImage");
      const lbCap = document.getElementById("lightboxCaption");
      if (lbImg) {
        lbImg.src = list[activeLightboxIdx].src;
        lbImg.alt = list[activeLightboxIdx].caption;
      }
      if (lbCap) lbCap.textContent = list[activeLightboxIdx].caption;
      document.getElementById("lightboxModal")?.classList.add("open");
      document.body.style.overflow = "hidden";
    }
    function openLightbox(idx) {
      if (!galleryItems.length) return;
      activeLightboxMode = "gallery";
      setGallerySlide(idx);
      renderLightboxItem(galleryItems, currentGalleryIdx);
    }
    function openAmenityLightbox(idx) {
      if (!amenityItems.length) return;
      activeLightboxMode = "amenities";
      renderLightboxItem(amenityItems, idx);
    }
    function closeLightbox() {
      document.getElementById("lightboxModal")?.classList.remove("open");
      document.body.style.overflow = "";
    }
    function nextLightbox() {
      if (activeLightboxMode === "amenities") {
        renderLightboxItem(amenityItems, activeLightboxIdx + 1);
      } else {
        openLightbox(activeLightboxIdx + 1);
      }
    }
    function prevLightbox() {
      if (activeLightboxMode === "amenities") {
        renderLightboxItem(amenityItems, activeLightboxIdx - 1);
      } else {
        openLightbox(activeLightboxIdx - 1);
      }
    }

    function openLeadModal(title, ctaText, formName) {
      const modal = document.getElementById("leadModal");
      if (!modal) return;
      const titleEl = document.getElementById("leadModalTitle");
      const form = document.getElementById("modalForm");
      if (titleEl && title) titleEl.textContent = title;
      if (form) {
        const fn = form.querySelector('[name="form_name"]');
        if (fn && formName) fn.value = formName;
        const btn = form.querySelector('button[type="submit"]');
        if (btn && ctaText) btn.textContent = ctaText;
      }
      modal.classList.add("open");
      document.body.style.overflow = "hidden";
    }
    function closeLeadModal() {
      const modal = document.getElementById("leadModal");
      if (!modal) return;
      modal.classList.remove("open");
      document.body.style.overflow = "";
    }
    window.openLeadModal = openLeadModal;
    window.closeLeadModal = closeLeadModal;
    window.openEnquireModal = openLeadModal;
    window.closeEnquireModal = closeLeadModal;

    function toggleConsentDetails(btn) {
      const container = btn.closest("div")?.parentElement;
      const details = container ? container.querySelector(".consent-details-box") : null;
      if (!details) return;
      const isHidden = window.getComputedStyle(details).display === "none";
      details.style.display = isHidden ? "block" : "none";
      btn.classList.toggle("is-collapsed", !isHidden);
    }
    window.toggleConsentDetails = toggleConsentDetails;

    function openMobileDrawer() {
      document.getElementById("rsDrawerOverlay")?.classList.add("open");
      document.getElementById("rsDrawerPanel")?.classList.add("open");
      document.body.style.overflow = "hidden";
    }
    function closeMobileDrawer() {
      document.getElementById("rsDrawerOverlay")?.classList.remove("open");
      document.getElementById("rsDrawerPanel")?.classList.remove("open");
      document.body.style.overflow = "";
    }
    document.querySelector('header button[aria-label="Open menu"]')?.addEventListener("click", openMobileDrawer);

    document.addEventListener("DOMContentLoaded", function () {
      document.getElementById("galleryMainImg")?.addEventListener("click", () => openLightbox(currentGalleryIdx));

      // Wire gallery Prev/Next arrow buttons
      const gSec = document.getElementById("gallery");
      if (gSec) {
        const gPrev = gSec.querySelector('button[aria-label*="Prev" i]');
        const gNext = gSec.querySelector('button[aria-label*="Next" i]');
        gPrev?.addEventListener("click", () => setGallerySlide(currentGalleryIdx - 1));
        gNext?.addEventListener("click", () => setGallerySlide(currentGalleryIdx + 1));
      }

      // Wire amenities Prev/Next arrow buttons
      const amSec = document.getElementById("amenities");
      if (amSec) {
        const amTrack = amSec.querySelector("ul");
        const amBtns = Array.from(amSec.querySelectorAll("button")).filter(b => !(b.textContent || "").trim());
        if (amBtns.length >= 2) {
          const getStep = () => ((amTrack?.querySelector("li")?.offsetWidth || 300) + 24);
          amBtns[0].addEventListener("click", () => amTrack?.scrollBy({ left: -getStep(), behavior: "smooth" }));
          amBtns[1].addEventListener("click", () => amTrack?.scrollBy({ left: getStep(), behavior: "smooth" }));
        }
      }

      // Auto-wire ALL section CTA buttons to Lead Modal
      document.querySelectorAll("main section button").forEach(function (btn) {
        if (btn.closest("form")) return;
        if (btn.hasAttribute("data-gallery-thumb") || btn.hasAttribute("onclick")) return;
        const txt = (btn.textContent || "").replace(/\s+/g, " ").trim();
        const aria = (btn.getAttribute("aria-label") || "").toLowerCase();
        if (!txt && (aria.includes("prev") || aria.includes("next") || aria.includes("full screen") || aria.includes("slide"))) return;
        const sec = btn.closest("section");
        const secId = sec ? sec.id : "section";
        if (txt) {
          btn.addEventListener("click", function () {
            const shortTitle = txt.length > 42 ? "Enquire now" : txt;
            openLeadModal(shortTitle, "Submit Details", secId + " - " + shortTitle);
          });
        }
      });
    });

    window.addEventListener("keydown", function (e) {
      if (e.key === "Escape") {
        closeLeadModal();
        closeLightbox();
        closeMobileDrawer();
      } else if (e.key === "ArrowRight" && document.getElementById("lightboxModal")?.classList.contains("open")) {
        nextLightbox();
      } else if (e.key === "ArrowLeft" && document.getElementById("lightboxModal")?.classList.contains("open")) {
        prevLightbox();
      }
    });
  </script>

  <!-- Preserved Original Lead Tracking, Cookies & CRM Integration Scripts (UNTOUCHED) -->
  <script src="dataLayer.js?v=1.0"></script>
  <script src="form-integration.js?v=3.0"></script>
  <script>
    if (window.autoPopulateTrackingForms) {
      window.autoPopulateTrackingForms();
    }
  </script>
</body>
</html>
