/**
 * ========================================================
 * LOCATION SECTION CONFIGURATION & RENDERER
 * ========================================================
 * Edit this file to update the Location & Connectivity section!
 */

window.LOCATION_DATA = {
  eyebrow: "EXCEPTIONAL CONNECTIVITY",
  heading: "Location & Connectivity",

  addressTag: "30 Acres • Sarjapur • NH-648 & STRR",
  address: "Peninsula Park Elite, Sarjapur, Bangalore",
  mapEmbedUrl: "https://www.google.com/maps?q=Peninsula+Park+Elite+Sarjapur+Bangalore&output=embed",
  openMapsBtnText: "Open Maps",

  landmarks: [
    { name: "NH-648 & STRR Access", distance: "200 Metres*", icon: "fa-solid fa-road" },
    { name: "Peninsula Park Elite Bus Stop", distance: "5 Min Walk", icon: "fa-solid fa-bus" },
    { name: "Endeavour's International School", distance: "1.5 Km", icon: "fa-solid fa-graduation-cap" },
    { name: "Ramaiah Cricket Ground (RCG)", distance: "2 Km", icon: "fa-solid fa-baseball-bat-ball" },
    { name: "Avighna Enclave", distance: "3.5 Km", icon: "fa-solid fa-location-dot" },
    { name: "Prestige Tech Park, Ecospace & Wipro SEZ", distance: "IT Corridor", icon: "fa-solid fa-briefcase" }
  ]
};

window.renderLocationSection = function () {
  var data = window.LOCATION_DATA;
  if (!data) return;
  var sec = document.getElementById("location");
  if (!sec) return;

  var eyebrowEl = sec.querySelector(".text-center span");
  if (eyebrowEl && data.eyebrow) eyebrowEl.textContent = data.eyebrow;

  var h2 = sec.querySelector("h2");
  if (h2 && data.heading) h2.textContent = data.heading;

  // Landmarks Grid
  var grid = sec.querySelector(".grid.grid-cols-1.sm\\:grid-cols-2");
  if (grid && data.landmarks && data.landmarks.length > 0) {
    var html = "";
    data.landmarks.forEach(function (lm) {
      html += `
        <div class="bg-white rounded-xl p-3 sm:p-3.5 border border-gray-200/80 hover:border-black shadow-[0_2px_10px_rgba(0,0,0,0.02)] hover:shadow-[0_6px_20px_rgba(0,0,0,0.08)] transition-all duration-200 flex flex-col justify-between group">
          <div class="flex items-center gap-2.5 mb-2">
            <span class="w-7 h-7 rounded-lg bg-gray-50 group-hover:bg-neutral-100 text-gray-500 group-hover:text-black flex items-center justify-center text-xs shrink-0 transition-colors">
              <i class="${lm.icon}"></i>
            </span>
            <h5 class="font-extrabold text-[12.5px] sm:text-[13px] text-gray-800 group-hover:text-black leading-snug m-0 transition-colors">
              ${lm.name}
            </h5>
          </div>
          <div class="pt-2 border-t border-gray-100 flex items-center justify-between">
            <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400">Distance</span>
            <span class="px-2 py-0.5 rounded-md bg-[#f8fafc] group-hover:bg-neutral-100 text-black font-black text-[11px] transition-colors border border-gray-100">
              ${lm.distance}
            </span>
          </div>
        </div>
      `;
    });
    grid.innerHTML = html;
  }

  // Google Map iframe & Directions Dock
  var iframe = sec.querySelector("iframe");
  if (iframe && data.mapEmbedUrl) {
    iframe.src = data.mapEmbedUrl;
    if (data.address) iframe.title = data.address + " Google Maps Location";
  }

  var addressTagEl = sec.querySelector(".backdrop-blur-md span");
  if (addressTagEl && data.addressTag) addressTagEl.textContent = data.addressTag;

  var addressStrong = sec.querySelector(".backdrop-blur-md strong");
  if (addressStrong && data.address) addressStrong.textContent = data.address;

  var openMapsLink = sec.querySelector(".backdrop-blur-md a");
  if (openMapsLink && data.address) {
    openMapsLink.href = "https://maps.google.com/?q=" + encodeURIComponent(data.address);
    var btnSpan = openMapsLink.querySelector("span");
    if (btnSpan && data.openMapsBtnText) btnSpan.textContent = data.openMapsBtnText;
  }
};

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", window.renderLocationSection);
} else {
  window.renderLocationSection();
}
