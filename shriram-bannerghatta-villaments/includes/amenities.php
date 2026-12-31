<section id="amenities" class="bg-stone py-16 lg:py-24">
  <div class="wrap">
    <div class="mx-auto max-w-3xl text-center">
      <p class="ref-label">
        Lifestyle
      </p>
      <h2 class="tpl-h2 mt-4 text-ink">
        Amenities
      </h2>
      <p class="mt-3 text-[16px] leading-[24px] text-ink-mute">
        Clubhouse, gym, pool and landscaped greens
      </p>
      <div class="ref-divider mt-5" aria-hidden="true">
        <i>
        </i>
      </div>
    </div>
    <ul class="no-scrollbar mx-auto mt-12 flex max-w-6xl snap-x snap-proximity overscroll-x-contain gap-6 overflow-x-auto pb-8">
      <?php foreach ($amenityImages as $amIdx => $amPath):
            $amCaption = formatImageCaption($amPath, $content['amenities']['captions']);
          ?>
      <li class="w-full shrink-0 snap-center overflow-hidden border border-line bg-white sm:w-[300px] sm:snap-start">
        <figure class="relative aspect-[4/3] sm:aspect-[3/2]">
          <img alt="<?= e($amCaption) ?>" loading="lazy" decoding="async" onclick="openAmenityLightbox(<?= $amIdx ?>)" class="object-cover transition duration-300 hover:scale-105" style="position:absolute;height:100%;width:100%;left:0;top:0;right:0;bottom:0;color:transparent;cursor:pointer" src="<?= e($amPath) ?>"/>
        </figure>
        <p class="flex items-center gap-3 border-t-2 border-brand/70 px-5 py-4 text-[17px] font-medium">
          <span class="size-1.5 rotate-45 bg-brand" aria-hidden="true">
          </span>
          <?= e($amCaption) ?>
        </p>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
  <div class="wrap mt-2 flex items-center justify-center gap-3">
    <button aria-label="Previous amenities" class="grid size-12 place-items-center rounded-full border border-brand text-brand transition hover:bg-brand hover:text-white">
      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-left size-5" aria-hidden="true"><path d="m15 18-6-6 6-6"></path></svg>
    </button>
    <button aria-label="Next amenities" class="grid size-12 place-items-center rounded-full border border-brand text-brand transition hover:bg-brand hover:text-white">
      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right size-5" aria-hidden="true"><path d="m9 18 6-6-6-6"></path></svg>
    </button>
    <button type="button" class="btn btn-dark ml-2">
      Explore amenities
    </button>
  </div>
</section>
