<section id="location" class="bg-stone py-16 lg:py-24">
  <div class="wrap">
    <div class="mx-auto max-w-3xl text-center">
      <p class="ref-label">
        <?= e($content['location']['eyebrow']) ?>
      </p>
      <h2 class="tpl-h2 mt-4 text-ink">
        <?= e($content['location']['title']) ?>
      </h2>
      <p class="mt-3 text-[16px] leading-[24px] text-ink-mute">
        <?= e($content['location']['subtitle']) ?>
      </p>
      <div class="ref-divider mt-5" aria-hidden="true">
        <i></i>
      </div>
    </div>
    <div class="mx-auto mt-12 grid max-w-6xl gap-10 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)] lg:items-center">
      <figure class="relative border border-line bg-white p-3 sm:p-4">
        <div class="aspect-square overflow-hidden bg-sand">
          <?php if (!empty($content['location']['map_embed_url'])): ?>
            <iframe
              src="<?= e($content['location']['map_embed_url']) ?>"
              title="<?= e(PROJECT_NAME) ?> — <?= e(PROJECT_LOCATION) ?>"
              class="h-full w-full border-0"
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade"
              allowfullscreen>
            </iframe>
          <?php else: ?>
            <svg viewBox="0 0 520 520" class="h-full w-full" role="img" aria-label="Schematic map: <?= e(PROJECT_NAME) ?> on <?= e(PROJECT_LOCATION) ?>"><rect width="520" height="520" fill="#efe9df"></rect><g fill="#dfe6d3"><ellipse cx="110" cy="300" rx="70" ry="110"></ellipse><ellipse cx="470" cy="470" rx="90" ry="60"></ellipse><ellipse cx="80" cy="60" rx="60" ry="40"></ellipse></g><g stroke="#e2d8c8" stroke-width="2" fill="none"><path d="M0 140 H520 M0 260 H520 M0 390 H520 M120 0 V520 M400 0 V520"></path></g><path d="M330 0 L190 500" stroke="#c9b99f" stroke-width="14" stroke-linecap="round"></path><path d="M330 0 L190 500" stroke="#fffaf2" stroke-width="2" stroke-dasharray="10 8"></path><path d="M520 100 L190 500" stroke="#c9b99f" stroke-width="12" stroke-linecap="round"></path><text x="0" y="0" transform="translate(236 330) rotate(-74)" font-size="11.5" fill="#7d6d55" font-weight="600">BANNERGHATTA ROAD</text><text x="0" y="0" transform="translate(262 452) rotate(-50)" font-size="12" fill="#7d6d55" font-weight="600">NICE ROAD</text><g><circle cx="300" cy="46" r="5" fill="#fff" stroke="#5d6577" stroke-width="2"></circle><text x="310" y="50" text-anchor="start" font-size="13" fill="#3d4658">Outer Ring Road</text></g><g><circle cx="196" cy="104" r="5" fill="#fff" stroke="#5d6577" stroke-width="2"></circle><text x="186" y="108" text-anchor="end" font-size="13" fill="#3d4658">IIM Bangalore</text></g><g><circle cx="452" cy="40" r="5" fill="#fff" stroke="#5d6577" stroke-width="2"></circle><text x="452" y="60" text-anchor="middle" font-size="13" fill="#3d4658">Koramangala</text></g><g><circle cx="384" cy="128" r="5" fill="#fff" stroke="#5d6577" stroke-width="2"></circle><text x="394" y="132" text-anchor="start" font-size="13" fill="#3d4658">Fortis Hospital</text></g><g><circle cx="318" cy="214" r="5" fill="#fff" stroke="#5d6577" stroke-width="2"></circle><text x="328" y="218" text-anchor="start" font-size="13" fill="#3d4658">Apollo Hospital</text></g><g><circle cx="446" cy="214" r="5" fill="#fff" stroke="#5d6577" stroke-width="2"></circle><text x="456" y="218" text-anchor="start" font-size="13" fill="#3d4658">Bannerghatta IT</text></g><g><circle cx="430" cy="352" r="5" fill="#fff" stroke="#5d6577" stroke-width="2"></circle><text x="440" y="356" text-anchor="start" font-size="13" fill="#3d4658">Electronic City</text></g><g><circle cx="196" cy="496" r="5" fill="#fff" stroke="#5d6577" stroke-width="2"></circle><text x="206" y="500" text-anchor="start" font-size="13" fill="#3d4658">Kanakapura Road</text></g><g transform="translate(282 170)"><path d="M0 0 C-14 -18 -16 -26 -16 -32 A16 16 0 0 1 16 -32 C16 -26 14 -18 0 0 Z" fill="#19499d"></path><circle cx="0" cy="-32" r="6" fill="#fff"></circle><rect x="-166" y="-30" width="144" height="40" rx="6" fill="#0f2240"></rect><text x="-94" y="-13" text-anchor="middle" font-size="12" font-weight="700" fill="#fff"><?= e(DEVELOPER_NAME) ?></text><text x="-94" y="3" text-anchor="middle" font-size="11" fill="#f9b26b"><?= e(PROJECT_SHORT_NAME) ?></text></g></svg>
          <?php endif; ?>
        </div>
        <figcaption class="mt-2 text-center text-[16px] text-ink-mute">
          <span><?= e($content['location']['map_note']) ?></span>
          <?php if (!empty($content['location']['map_url'])): ?>
            <span style="margin:0 6px;" aria-hidden="true">&middot;</span>
            <a href="<?= e($content['location']['map_url']) ?>" target="_blank" rel="noopener noreferrer" class="font-semibold text-brand underline underline-offset-2">Open in Google Maps</a>
          <?php endif; ?>
        </figcaption>
      </figure>
      <div>
        <?php foreach ($content['location']['groups'] as $group): ?>
          <div class="mb-6">
            <p class="border-b border-ink/20 pb-2 text-[16px] font-semibold text-brand">
              <?= e($group['title']) ?>
            </p>
            <ul>
              <?php foreach ($group['items'] as $loc): ?>
                <li class="flex items-center gap-4 border-b border-ink/10 py-3">
                  <span class="grid size-9 shrink-0 place-items-center rounded-full border border-ink/20 text-brand">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pin size-4" aria-hidden="true"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"></path><circle cx="12" cy="10" r="3"></circle></svg>
                  </span>
                  <span class="text-[16px]">
                    <?= e($loc['name']) ?>
                  </span>
                  <span class="ml-auto shrink-0 text-[22px] font-semibold tabular-nums text-ink">
                    <?= e($loc['time']) ?>
                    <span class="ml-1 text-[16px] font-semibold text-ink-mute">min</span>
                  </span>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endforeach; ?>
        <?php if (!empty($content['location']['disclaimer'])): ?>
          <p class="text-[16px] leading-[24px] text-ink-mute">
            <?= e($content['location']['disclaimer']) ?>
          </p>
        <?php endif; ?>
        <button type="button" class="btn btn-dark mt-6">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pin size-4" aria-hidden="true"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"></path><circle cx="12" cy="10" r="3"></circle></svg> <?= e($content['location']['cta']) ?>
        </button>
      </div>
    </div>
  </div>
</section>
