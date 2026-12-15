/**
 * ========================================================
 * ABOUT DEVELOPER SECTION CONFIGURATION & RENDERER
 * ========================================================
 * Edit this file to update the About Developer section!
 */

window.DEVELOPER_DATA = {
  eyebrow: "DEVELOPER PROFILE",
  heading: "About Developer",
  developerName: "Peninsula Infra Development Pvt. Ltd.",

  paragraphs: [
    "Peninsula Infra Development is a renowned firm established and managed by experts having a rich wealth of knowledge and experience in designing, developing and executing residential projects par excellence. It does not simply build homes, it builds long lasting relationship with their customers. Sustainability, affordability and excellence are the core values the company always abides by. Established and managed by people with decades of experience in designing, developing and delivering villas par excellence Peninsula Infra Development has earned the enviable reputation of a quality property developer."
  ],

  ctaText: "KNOW MORE",
  ctaAction: "KNOW MORE - DEVELOPER",

  formTitle: "Book Site Visit Today",
  formSubtitle: "Register now to get the best deal & book your site visit"
};

window.renderDeveloperSection = function () {
  var data = window.DEVELOPER_DATA;
  if (!data) return;
  var sec = document.getElementById("developer");
  if (!sec) return;

  var eyebrowEl = sec.querySelector(".text-center span");
  if (eyebrowEl && data.eyebrow) eyebrowEl.textContent = data.eyebrow;

  var h2 = sec.querySelector(".text-center h2");
  if (h2 && data.heading) h2.textContent = data.heading;

  var cards = sec.querySelectorAll(".grid.grid-cols-1.lg\\:grid-cols-2 > div");
  if (cards[0]) {
    var devH3 = cards[0].querySelector("h3");
    if (devH3 && data.developerName) devH3.textContent = data.developerName;

    var pWrap = cards[0].querySelector(".space-y-4");
    if (pWrap && data.paragraphs && data.paragraphs.length > 0) {
      var pHtml = "";
      data.paragraphs.forEach(function (text) {
        pHtml += `<p class="m-0 text-left">${text}</p>`;
      });
      pWrap.innerHTML = pHtml;
    }

    var ctaBtn = cards[0].querySelector("button");
    if (ctaBtn && data.ctaText) ctaBtn.textContent = data.ctaText;
  }

  if (cards[1]) {
    var formH3 = cards[1].querySelector("h3");
    if (formH3 && data.formTitle) formH3.textContent = data.formTitle;

    var formSub = cards[1].querySelector("h3 + p");
    if (formSub && data.formSubtitle) formSub.textContent = data.formSubtitle;
  }
};

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", window.renderDeveloperSection);
} else {
  window.renderDeveloperSection();
}
