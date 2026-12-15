/**
 * ========================================================
 * OVERVIEW SECTION CONFIGURATION & RENDERER
 * ========================================================
 * Edit this file to update the Overview section!
 */

window.OVERVIEW_DATA = {
  eyebrow: "30 ACRES | SARJAPUR | PREMIUM GATED COMMUNITY",
  heading: "OVERVIEW",
  image: "images/about/about.webp",
  imageAlt: "About Peninsula Park Elite",

  paragraphs: [
    "A Legacy of Luxury. An Exclusive New Chapter.",
    "Welcome to Peninsula Park Elite, an exclusive 30-acre villa community in Sarjapur, where refined living meets thoughtfully planned spaces. With Phases 1 & 2 successfully delivered, the next chapter unfolds with just 206 exclusive villas in Phase 3.",
    "Space That Inspires. Design That Elevates.",
    "Discover spacious villas ranging from 1,850 to 4,500 sq. ft., thoughtfully crafted with contemporary architecture, expansive layouts, abundant natural light and excellent ventilation. Every detail is designed to bring comfort, elegance and functionality together. From a refreshing swim and active sporting pursuits to peaceful landscaped gardens and nature-inspired spaces, experience amenities designed for every generation. Complemented by well-planned infrastructure, CCTV surveillance and essential lifestyle conveniences, every day feels more fulfilling. Located just 200 metres from NH-648, Peninsula Park Elite offers convenient access to STRR, prominent IT parks, corporate destinations, leading educational institutions and healthcare facilities.",
    
     "Peninsula Park Elite, Sarjapur.",
    "Where Space, Luxury and Nature Come Together."
  ],
};

window.renderOverviewSection = function () {
  var data = window.OVERVIEW_DATA;
  if (!data) return;
  var sec = document.getElementById("overview");
  if (!sec) return;

  var eyebrowEl = sec.querySelector(".fa-location-dot + span");
  if (eyebrowEl && data.eyebrow) eyebrowEl.textContent = data.eyebrow;

  var h2 = sec.querySelector("h2");
  if (h2 && data.heading) h2.textContent = data.heading;

  var img = sec.querySelector("img");
  if (img) {
    if (data.image) img.src = data.image;
    if (data.imageAlt) img.alt = data.imageAlt;
  }

  var pContainer = sec.querySelector(".lg\\:col-span-7 > div > div");
  if (pContainer && data.paragraphs && data.paragraphs.length > 0) {
    var pHtml = "";
    data.paragraphs.forEach(function (text, idx) {
      var marginClass = idx < data.paragraphs.length - 1 ? "m-0 mb-3 text-justify sm:text-left" : "m-0 text-justify sm:text-left";
      pHtml += `<p class="${marginClass}">${text}</p>`;
    });
    pContainer.innerHTML = pHtml;
  }

  var featGrid = sec.querySelector(".grid.grid-cols-1.sm\\:grid-cols-3");
  if (featGrid && data.features && data.features.length > 0) {
    var fHtml = "";
    data.features.forEach(function (feat, idx) {
      var padClass = "py-2 sm:py-0 sm:px-3 text-left";
      if (idx === 0) padClass = "pb-2 sm:pb-0 sm:pr-3 text-left";
      if (idx === data.features.length - 1) padClass = "pt-2 sm:pt-0 sm:pl-3 text-left";
      fHtml += `
        <div class="${padClass}">
          <span class="text-base sm:text-lg font-black text-[#111827] block">${feat.title}</span>
          <span class="text-xs text-neutral-600 font-medium block mt-0.5">${feat.desc}</span>
        </div>
      `;
    });
    featGrid.innerHTML = fHtml;
  }
};

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", window.renderOverviewSection);
} else {
  window.renderOverviewSection();
}
