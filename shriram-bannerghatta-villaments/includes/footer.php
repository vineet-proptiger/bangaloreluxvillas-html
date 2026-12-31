<footer class="bg-deep text-deep-mute sm:m-2.5 sm:rounded-[20px]">
  <div class="wrap pb-[calc(100px+env(safe-area-inset-bottom))] pt-14 lg:py-16">
    <span class="inline-flex items-center" style="background:#fff;padding:6px 12px;border-radius:8px;">
      <img alt="<?= e(DEVELOPER_NAME) ?>" loading="lazy" width="560" height="145" decoding="async" class="w-auto object-contain" style="height:56px;mix-blend-mode:multiply;" src="<?= e(LOGO_LIGHT) ?>"/>
    </span>

    <?php
      $hasDisclaimer = !empty($content['footer']['disclaimer']);
      $hasNotice     = !empty($content['footer']['notice']);
      $hasPriceNote  = !empty($content['footer']['price_note']);
      $hasRightCol   = $hasDisclaimer || $hasNotice || $hasPriceNote;
    ?>
    <div class="mt-10 grid gap-8 border-t border-white/10 pt-10 text-[16px] leading-[24px] <?= $hasRightCol ? 'lg:grid-cols-[1fr_2fr]' : '' ?>">
      <div class="space-y-1 text-[16px]">
        <?php if (defined('CALL_NUMBER') && CALL_NUMBER !== ''): ?>
          <p>Sales: <a href="tel:+<?= e(CALL_NUMBER) ?>" class="font-semibold text-white call-link call-display"><?= e(CALL_DISPLAY) ?></a></p>
        <?php endif; ?>
        <?php if (defined('RERA_NO') && RERA_NO !== ''): ?>
          <p class="pt-2">RERA No: <span class="font-semibold text-white"><?= e(RERA_NO) ?></span></p>
        <?php endif; ?>
      </div>
      <?php if ($hasRightCol): ?>
        <div class="space-y-3">
          <?php if ($hasDisclaimer): ?>
            <p><strong class="text-white">Disclaimer:</strong> <?= e($content['footer']['disclaimer']) ?></p>
          <?php endif; ?>
          <?php if ($hasNotice): ?>
            <p><strong class="text-white">Pre-registration notice:</strong> <?= e($content['footer']['notice']) ?></p>
          <?php endif; ?>
          <?php if ($hasPriceNote): ?>
            <p><?= e($content['footer']['price_note']) ?></p>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>

    <div class="mt-10 flex flex-wrap items-center justify-between gap-4 border-t border-white/15 pt-6 text-[16px]">
      <p><?= e($content['footer']['copyright']) ?></p>
      <div class="flex gap-5">
        <?php foreach ($content['footer']['links'] as $fl): ?>
          <a class="hover:text-white" href="<?= e($fl['href']) ?>"><?= e($fl['label']) ?></a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</footer>
