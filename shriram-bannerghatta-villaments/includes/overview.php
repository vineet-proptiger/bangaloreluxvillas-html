<section id="overview" class="bg-paper py-16 lg:py-24">
  <div class="wrap grid gap-12 lg:grid-cols-[minmax(0,1.1fr)_minmax(0,1fr)] lg:items-center lg:gap-16">
    <div>
      <div class="text-center lg:text-left">
        <p class="ref-label overview-ref-label">
          <?= e($content['overview']['eyebrow']) ?>
        </p>
        <h2 class="tpl-h2 mt-4 text-ink">
          <?= e($content['overview']['title']) ?>
        </h2>
        <div class="overview-divider mt-5 flex items-center justify-center gap-2.5 text-brand" aria-hidden="true">
          <span class="h-px w-16 bg-brand"></span>
          <i class="size-[7px] rotate-45 border border-current"></i>
          <span class="overview-divider-right h-px w-16 bg-brand"></span>
        </div>
      </div>
      <div class="mt-7">
        <div id="overviewTextWrap" class="overview-clamped border-l-2 border-line pl-5 text-[16px] leading-[28px] text-ink-mute">
          <?php foreach ($content['overview']['paragraphs'] as $para): ?>
            <p class="m-0"><?= e($para) ?></p>
          <?php endforeach; ?>
        </div>
        <button type="button" onclick="toggleOverviewText(this)" class="mt-3 inline-flex items-center gap-1 text-[16px] font-semibold text-brand hover:underline" aria-expanded="false" aria-controls="overviewTextWrap">
          Read more
        </button>
      </div>
      <script>
        function toggleOverviewText(btn) {
          var wrap = document.getElementById('overviewTextWrap');
          if (!wrap) return;
          var isClamped = wrap.classList.toggle('overview-clamped');
          btn.textContent = isClamped ? 'Read more' : 'Read less';
          btn.setAttribute('aria-expanded', isClamped ? 'false' : 'true');
        }
      </script>
      <button type="button" class="btn btn-dark mt-8">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-download size-4" aria-hidden="true"><path d="M12 15V3"></path><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><path d="m7 10 5 5 5-5"></path></svg> <?= e($content['overview']['cta']) ?>
      </button>
    </div>
    <div class="relative mx-auto w-full max-w-[480px]">
      <div class="rounded-t-[999px] border border-ink/40 p-4 sm:p-5">
        <figure class="relative aspect-[4/5] overflow-hidden rounded-t-[999px]">
          <img alt="<?= e($content['overview']['title']) ?>" loading="lazy" decoding="async" class="object-cover object-[76%_50%]" style="position:absolute;height:100%;width:100%;left:0;top:0;right:0;bottom:0;color:transparent" src="<?= e(OVERVIEW_IMAGE) ?>"/>
          <?php if (!empty($content['overview']['caption'])): ?>
            <figcaption class="caption">
              <?= e($content['overview']['caption']) ?>
            </figcaption>
          <?php endif; ?>
        </figure>
      </div>
      <div class="absolute left-0 bottom-6 border-t-[3px] border-brand bg-white px-3 py-2.5 text-center shadow-[var(--shadow-card)] sm:-left-8 sm:bottom-14 sm:px-6 sm:py-5">
        <p class="text-[26px] font-semibold leading-none tracking-[-0.03em] text-brand sm:text-[38px]">
          <?= e($content['overview']['stat_num']) ?>
        </p>
        <p class="mt-1 text-[12px] font-medium text-ink-mute sm:mt-2 sm:text-[16px]">
          <?= e($content['overview']['stat_text']) ?>
        </p>
      </div>
    </div>
  </div>
</section>
