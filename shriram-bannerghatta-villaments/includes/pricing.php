<section id="pricing" class="bg-stone py-16 lg:py-24">
  <div class="wrap">
    <div class="mx-auto max-w-3xl text-center">
      <p class="ref-label">
        <?= e($content['pricing']['eyebrow']) ?>
      </p>
      <h2 class="tpl-h2 mt-4 text-ink">
        <?= e($content['pricing']['title']) ?>
      </h2>
      <p class="mt-3 text-[16px] leading-[24px] text-ink-mute">
        <?= e($content['pricing']['subtitle']) ?>
      </p>
      <div class="ref-divider mt-5" aria-hidden="true">
        <i></i>
      </div>
    </div>
    <div class="mx-auto mt-12 flex max-w-6xl flex-wrap justify-center gap-6">
      <?php foreach ($content['pricing']['cards'] as $card): ?>
        <article data-config="<?= e($card['title']) ?>" class="ref-card w-full p-2 sm:w-[calc(50%-12px)] lg:w-[calc(33.333%-16px)]">
          <div class="ref-frame flex h-full flex-col items-center px-5 pb-6 pt-7 text-center">
            <?php if (!empty($card['badge'])): ?>
              <span class="rounded-full bg-gradient-to-r from-deep to-brand px-4 py-1.5 text-[16px] font-semibold text-white">
                <?= e($card['badge']) ?>
              </span>
            <?php endif; ?>
            <?php if (!empty($card['category'])): ?>
              <p class="mt-4 text-[16px] font-medium text-brand">
                <?= e($card['category']) ?>
              </p>
            <?php endif; ?>
            <h3 class="tpl-h3 mt-2">
              <?= e($card['title']) ?>
            </h3>
            <div class="ref-divider mt-3 w-full" aria-hidden="true">
              <i></i>
            </div>
            <dl class="mt-4 grid w-full grid-cols-2 border-y border-line py-4">
              <div>
                <dt class="text-[16px] text-ink-mute">Price</dt>
                <dd class="mt-1 text-[17px] font-semibold">
                  <?= e($card['price']) ?><span class="text-spark-ink"><?= e($card['suffix']) ?></span>
                </dd>
              </div>
              <div class="border-l border-line">
                <dt class="text-[16px] text-ink-mute">Size</dt>
                <dd class="mt-1 text-[17px] font-semibold">
                  <?= e($card['size']) ?>
                  <span class="text-[16px] font-medium text-ink-mute"><?= e($card['unit']) ?></span>
                </dd>
              </div>
            </dl>
            <button type="button" class="btn btn-secondary mt-6 h-11 border-brand px-7 text-brand hover:bg-brand hover:text-white">
              <?= e($card['cta']) ?>
            </button>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
