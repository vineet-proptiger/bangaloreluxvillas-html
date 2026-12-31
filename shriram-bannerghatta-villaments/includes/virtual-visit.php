<section id="virtual-visit" class="bg-paper py-16 lg:py-24">
  <div class="wrap">
    <div class="mx-auto max-w-3xl text-center">
      <p class="ref-label">
        <?= e($content['virtual_visit']['eyebrow']) ?>
      </p>
      <h2 class="tpl-h2 mt-4 text-ink">
        <?= e($content['virtual_visit']['title']) ?>
      </h2>
      <p class="mt-3 text-[15px] leading-[22px] sm:text-[16px] text-ink-mute">
        <?= e($content['virtual_visit']['subtitle']) ?>
      </p>
      <div class="ref-divider mt-5" aria-hidden="true">
        <i></i>
      </div>
    </div>
    <div class="ref-card mx-auto mt-12 grid max-w-6xl overflow-hidden lg:grid-cols-[1.4fr_1fr]">
      <button type="button" aria-label="Book a virtual site visit" class="group relative block aspect-[4/3] lg:aspect-auto lg:min-h-[440px]">
        <img alt="<?= e($content['virtual_visit']['heading']) ?>" loading="lazy" decoding="async" class="object-cover" style="position:absolute;height:100%;width:100%;left:0;top:0;right:0;bottom:0;color:transparent" src="<?= e(VIRTUAL_VISIT_IMAGE) ?>"/>
        <span class="absolute inset-3 border border-white/40" aria-hidden="true"></span>
        <span class="absolute left-1/2 top-1/2 grid size-20 -translate-x-1/2 -translate-y-1/2 place-items-center rounded-full bg-deep/80 text-white ring-8 ring-white/15 transition group-hover:scale-105">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-play size-7 translate-x-0.5 fill-current" aria-hidden="true"><path d="M5 5a2 2 0 0 1 3.008-1.728l11.997 6.998a2 2 0 0 1 .003 3.458l-12 7A2 2 0 0 1 5 19z"></path></svg>
        </span>
        <span class="absolute bottom-6 left-6 border border-white/60 bg-deep/50 px-3 py-1.5 text-[12px] font-medium text-white">
          <?= e($content['virtual_visit']['badge']) ?>
        </span>
      </button>
      <div class="bg-[linear-gradient(180deg,#fff,var(--color-stone))] p-7 sm:p-10">
        <p class="text-[12px] font-semibold text-brand">
          <?= e($content['virtual_visit']['caption']) ?>
        </p>
        <h3 class="tpl-h3 mt-2">
          <?= e($content['virtual_visit']['heading']) ?>
        </h3>
        <p class="mt-1 text-[15px] text-ink-mute">
          <?= e($content['virtual_visit']['sub']) ?>
        </p>
        <ol class="mt-6 border-t border-line">
          <?php foreach ($content['virtual_visit']['points'] as $vp): ?>
            <li class="flex gap-5 border-b border-line py-4 text-[15px] leading-[22px]">
              <span class="w-6 shrink-0 font-semibold tabular-nums text-brand">
                <?= e($vp['num']) ?>
              </span>
              <?= e($vp['text']) ?>
            </li>
          <?php endforeach; ?>
        </ol>
        <button type="button" class="btn btn-dark mt-7">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-house lucide-home size-4" aria-hidden="true"><path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"></path><path d="M3 10a2 2 0 0 1 .709-1.528l7-6a2 2 0 0 1 2.582 0l7 6A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path></svg> <?= e($content['virtual_visit']['cta']) ?>
        </button>
      </div>
    </div>
  </div>
</section>
