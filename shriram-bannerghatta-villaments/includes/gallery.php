<section id="gallery" class="bg-paper py-16 lg:py-24">
  <div class="wrap">
    <div class="mx-auto max-w-3xl text-center">
      <p class="ref-label">
        <?= e($content['gallery']['eyebrow']) ?>
      </p>
      <h2 class="tpl-h2 mt-4 text-ink">
        <?= e($content['gallery']['title']) ?>
      </h2>
      <p class="mt-3 text-[16px] leading-[24px] text-ink-mute">
        <?= e($content['gallery']['subtitle']) ?>
      </p>
      <div class="ref-divider mt-5" aria-hidden="true">
        <i>
        </i>
      </div>
    </div>
    <div class="mx-auto mt-12 max-w-6xl overflow-hidden rounded-[12px] border border-line bg-white">
      <div class="relative aspect-[4/3] bg-sand sm:aspect-[16/7]">
        <img id="galleryMainImg" alt="<?= e($firstGallery['caption']) ?>" loading="lazy" decoding="async" class="fade-up object-cover" style="position:absolute;height:100%;width:100%;left:0;top:0;right:0;bottom:0;color:transparent;cursor:pointer" src="<?= e($firstGallery['src']) ?>"/>
        <button aria-label="View full screen" onclick="openLightbox(currentGalleryIdx)" class="absolute right-4 top-4 grid size-11 place-items-center rounded-full bg-white/90 text-ink shadow">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-maximize-2 size-4" aria-hidden="true"><path d="M15 3h6v6"></path><path d="m21 3-7 7"></path><path d="m3 21 7-7"></path><path d="M9 21H3v-6"></path></svg>
        </button>
        <span id="galleryMainCaption" class="caption">
          <?= e($firstGallery['caption']) ?>
        </span>
      </div>
      <div class="no-scrollbar relative flex gap-3 overflow-x-auto px-4 pb-1 pt-4 sm:px-6 sm:pt-5">
        <?php foreach ($galleryData as $idx => $gItem): ?>
        <button type="button" aria-label="Show <?= e($gItem['caption']) ?>" data-gallery-thumb="<?= $idx ?>" onclick="setGallerySlide(<?= $idx ?>)" class="relative aspect-[4/3] w-[110px] shrink-0 overflow-hidden rounded-[6px] transition sm:w-[180px] <?= $idx === 0 ? 'ring-2 ring-brand ring-offset-2' : 'opacity-70 hover:opacity-100' ?>">
          <img alt="" loading="lazy" decoding="async" class="object-cover" style="position:absolute;height:100%;width:100%;left:0;top:0;right:0;bottom:0;color:transparent" src="<?= e($gItem['src']) ?>"/>
        </button>
        <?php endforeach; ?>
      </div>
      <div class="flex items-center gap-5 px-4 py-5 sm:px-6">
        <p class="shrink-0 text-ink-mute">
          <span id="galleryCurrentNum" class="text-[30px] font-semibold tabular-nums text-brand">
            01
          </span>
          <span id="galleryTotalNum" class="text-[16px]">
            / <?= str_pad((string)count($galleryData), 2, '0', STR_PAD_LEFT) ?>
          </span>
        </p>
        <div class="h-px flex-1 bg-line">
          <div id="galleryProgressBar" class="h-[2px] -translate-y-px bg-brand transition-all duration-500" style="width:<?= count($galleryData) ? round(100 / count($galleryData), 4) : 100 ?>%">
          </div>
        </div>
        <button aria-label="Previous image" class="grid size-11 place-items-center rounded-full border border-brand text-brand hover:bg-brand hover:text-white">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-left size-5" aria-hidden="true"><path d="m15 18-6-6 6-6"></path></svg>
        </button>
        <button aria-label="Next image" class="grid size-11 place-items-center rounded-full border border-brand text-brand hover:bg-brand hover:text-white">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right size-5" aria-hidden="true"><path d="m9 18 6-6-6-6"></path></svg>
        </button>
      </div>
    </div>
  </div>
</section>
