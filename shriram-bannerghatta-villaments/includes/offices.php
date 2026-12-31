<section id="offices" class="bg-paper py-16 lg:py-24">
  <div class="wrap">
    <div class="mx-auto max-w-3xl text-center">
      <p class="ref-label">
        <?= e($content['offices']['eyebrow']) ?>
      </p>
      <h2 class="tpl-h2 mt-4 text-ink">
        <?= e($content['offices']['title']) ?>
      </h2>
      <p class="mt-3 text-[16px] leading-[24px] text-ink-mute">
        <?= e($content['offices']['subtitle']) ?>
      </p>
      <div class="ref-divider mt-5" aria-hidden="true">
        <i></i>
      </div>
    </div>
    <div class="ref-card mx-auto mt-12 grid max-w-6xl overflow-hidden lg:grid-cols-[1.15fr_1fr]">
      <figure class="relative aspect-[4/3] lg:aspect-auto">
        <img alt="<?= e($content['offices']['heading']) ?>" loading="lazy" decoding="async" class="object-cover object-[80%_100%]" style="position:absolute;height:100%;width:100%;left:0;top:0;right:0;bottom:0;color:transparent" src="<?= e(OFFICES_IMAGE) ?>"/>
        <?php if (!empty($content['offices']['caption'])): ?>
          <figcaption class="caption">
            <?= e($content['offices']['caption']) ?>
          </figcaption>
        <?php endif; ?>
      </figure>
      <div class="p-7 sm:p-10">
        <p class="text-[16px] font-medium text-brand">
          <?= e($content['offices']['badge']) ?>
        </p>
        <h3 class="tpl-h3 mt-2">
          <?= e($content['offices']['heading']) ?>
        </h3>
        <ol class="mt-6 border-t border-line">
          <?php foreach ($content['offices']['specs'] as $spec): ?>
            <li class="flex items-baseline gap-4 border-b border-line py-3.5 text-[16px] leading-[24px] text-ink">
              <span class="w-6 shrink-0 text-[16px] font-semibold tabular-nums text-spark-ink">
                <?= e($spec['num']) ?>
              </span>
              <span><?= e($spec['text']) ?></span>
            </li>
          <?php endforeach; ?>
        </ol>
        <button type="button" class="btn btn-dark mt-7">
          <?= e($content['offices']['cta']) ?>
        </button>
      </div>
    </div>
  </div>
</section>
