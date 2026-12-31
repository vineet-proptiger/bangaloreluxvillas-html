<section id="top" class="relative bg-white lg:bg-deep lg:min-h-[calc(100svh-72px)]">
  <div class="relative aspect-square sm:aspect-[16/9] overflow-hidden lg:absolute lg:inset-0 lg:aspect-auto">
    <picture class="contents">
      <source media="(max-width: 1023px)" srcset="<?= e(HERO_IMAGE_MOBILE) ?>" />
      <img alt="<?= e(PROJECT_NAME) ?>" fetchpriority="high" decoding="async" class="hero-zoom object-cover object-center lg:object-[85%_50%]" style="position:absolute;height:100%;width:100%;left:0;top:0;right:0;bottom:0;color:transparent" src="<?= e(HERO_IMAGE) ?>"/>
    </picture>
    <div aria-hidden="true" class="absolute inset-0 bg-[linear-gradient(180deg,transparent_72%,rgb(255_255_255)_100%)] lg:hidden">
    </div>
    <div aria-hidden="true" class="absolute inset-0 hidden bg-[linear-gradient(90deg,rgb(12_29_56/0.88)_0%,rgb(12_29_56/0.7)_32%,rgb(12_29_56/0.2)_60%,rgb(12_29_56/0.35)_100%)] lg:block">
    </div>
    <?php if (!empty($content['hero']['caption'])): ?>
      <span class="caption">
        <?= e($content['hero']['caption']) ?>
      </span>
    <?php endif; ?>
  </div>
  <div class="wrap relative z-10 grid gap-6 pb-10 pt-2 text-left lg:min-h-[calc(100svh-72px)] lg:grid-cols-[minmax(0,1fr)_380px] lg:items-center lg:gap-12 lg:py-16 lg:text-left">

    <!-- MOBILE HERO CARD (< lg only) — Matches screenshot layout using our typography, colors & content -->
    <div class="lg:hidden rounded-[14px] border border-line bg-white pt-5 text-center" style="margin-top:-24px;padding-left:3px;padding-right:3px;padding-bottom:3px;">
      <div class="flex justify-center">
        <span class="inline-flex items-center justify-center rounded-full bg-brand px-4 py-1.5 text-[16px] font-semibold text-white">
          <?= e($content['hero']['badge']) ?>
        </span>
      </div>

      <h1 class="tpl-h1 mt-3 text-ink" style="font-size:clamp(28px,7.5vw,38px);line-height:1.15;letter-spacing:-0.025em;">
        <?= e(PROJECT_NAME) ?>
      </h1>

      <p class="mt-2 text-[16px] leading-[24px] text-ink-mute">
        <?= e(PROJECT_LOCATION) ?>
      </p>

      <p class="mt-3 text-[16px] font-medium text-ink-mute">
        <strong class="text-brand">RERA:</strong> <?= e(RERA_NO) ?>
      </p>

      <!-- Inner Stats + Highlights + Price Card -->
      <div class="mt-4 rounded-[12px] border border-line bg-stone px-3 py-4 text-left">
        <dl class="divide-y divide-line">
          <?php foreach ($content['hero']['stats'] as $stat): ?>
            <div class="flex items-center justify-between gap-3 py-2.5">
              <dt class="text-[16px] font-semibold uppercase tracking-[0.04em] text-brand"><?= e($stat['label']) ?></dt>
              <dd class="text-[16px] font-medium text-ink"><?= e($stat['value']) ?></dd>
            </div>
          <?php endforeach; ?>
        </dl>

        <div class="mt-3 overflow-hidden rounded-[8px] border border-white/20">
          <?php foreach ($content['hero']['check_points'] as $idx => $point): ?>
            <div class="bg-brand text-center text-[16px] font-medium text-white <?= $idx > 0 ? 'border-t border-white/20' : '' ?>" style="padding:8px 10px;line-height:1.4;">
              <?= strip_tags($point) ?>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="mt-5 text-center">
          <p class="text-[16px] font-medium text-ink"><?= e(PROJECT_CONFIG) ?></p>
          <?php
            $priceParts = preg_split('/\s+(?=onwards\b)/i', PROJECT_PRICE, 2);
            $priceAmount = $priceParts[0] ?? PROJECT_PRICE;
            $priceSuffix = $priceParts[1] ?? '';
          ?>
          <p class="mt-1 text-[28px] font-semibold leading-tight text-brand"><span class="price-blink"><?= e($priceAmount) ?></span><?= $priceSuffix !== '' ? ' ' . e($priceSuffix) : '' ?></p>
          <p class="mt-0.5 text-[16px] text-ink-mute">Expected Starting Price</p>
        </div>

        <div class="mt-4 grid grid-cols-1 gap-2.5">
          <button type="button" onclick="openLeadModal('<?= e($content['hero']['primary_cta']) ?>', 'Submit Details', 'Mobile Hero - <?= e($content['hero']['primary_cta']) ?>')" class="btn bg-brand text-white w-full px-4 text-[16px] font-semibold" style="min-height:46px;border-radius:10px;border:1px solid var(--color-brand);gap:8px;white-space:nowrap;">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;" aria-hidden="true"><path d="M12 15V3"></path><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><path d="m7 10 5 5 5-5"></path></svg>
            <?= e($content['hero']['primary_cta']) ?>
          </button>
          <button type="button" onclick="openLeadModal('<?= e($content['hero']['secondary_cta']) ?>', 'Submit Details', 'Mobile Hero - <?= e($content['hero']['secondary_cta']) ?>')" class="btn bg-white text-brand w-full px-4 text-[16px] font-semibold" style="min-height:46px;border-radius:10px;border:1px solid var(--color-brand);white-space:nowrap;">
            <?= e($content['hero']['secondary_cta']) ?>
          </button>
        </div>

        <p class="mt-3 flex items-center justify-center gap-1.5 text-[16px] font-medium text-brand">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/><circle cx="7" cy="17" r="2"/><path d="M9 17h6"/><circle cx="17" cy="17" r="2"/></svg>
          Free cab facility for site visit
        </p>
      </div>
    </div>

    <!-- DESKTOP HERO CONTENT (lg+ only — dynamically driven from config.php & content.php) -->
    <div class="fade-up hidden lg:block">
      <p class="hidden items-center gap-2 rounded-full border border-white/30 bg-white/10 px-3.5 py-1.5 text-[16px] font-semibold text-white backdrop-blur-sm lg:inline-flex lg:rounded-none lg:px-4 lg:py-2">
        <span class="size-1.5 rotate-45 bg-spark" aria-hidden="true">
        </span>
        <?= e($content['hero']['badge']) ?>
      </p>
      <p class="text-[16px] leading-[24px] text-white/75 lg:mt-4">
        <?= e($content['hero']['tagline']) ?>
      </p>
      <h1 class="tpl-h1 mt-2 text-white">
        <?= e($content['hero']['title']) ?>
      </h1>
      <p class="mt-2 text-[17px] font-medium leading-[25px] text-spark-light sm:text-[22px]">
        <?= e($content['hero']['subtitle']) ?>
      </p>
      <dl class="mt-6 grid max-w-[460px] grid-cols-3 overflow-hidden rounded-[12px] border border-white/20 bg-white/[0.07] backdrop-blur-md lg:rounded-none lg:bg-white/5">
        <?php foreach ($content['hero']['stats'] as $idx => $stat): ?>
          <div class="px-3 py-3 sm:px-4 <?= $idx > 0 ? 'border-l border-white/20' : '' ?>">
            <dt class="text-[16px] leading-[20px] text-white/60">
              <?= e($stat['label']) ?>
            </dt>
            <?php $isPriceStat = stripos($stat['label'], 'price') !== false; ?>
            <dd class="mt-1 text-[16px] font-semibold leading-[20px] text-white <?= $isPriceStat ? 'price-blink' : '' ?>" <?= $isPriceStat ? 'style="font-size:21px;line-height:24px;white-space:nowrap;"' : '' ?>>
              <?= e($stat['value']) ?>
            </dd>
          </div>
        <?php endforeach; ?>
      </dl>
      <ul class="mt-5 max-w-[460px] space-y-2.5 text-[16px] leading-[24px] text-white/85">
        <?php foreach ($content['hero']['check_points'] as $point): ?>
          <li class="flex items-baseline gap-3">
            <span class="size-1.5 shrink-0 -translate-y-0.5 rotate-45 bg-spark" aria-hidden="true">
            </span>
            <span>
              <?= str_replace(['<strong>', '</strong>'], ['<span class="font-semibold text-spark-light">', '</span>'], $point) ?>
            </span>
          </li>
        <?php endforeach; ?>
      </ul>
      <div class="mt-7 grid grid-cols-2 gap-3 sm:flex">
        <button type="button" class="btn btn-gold w-full px-4 text-[16px] sm:w-auto sm:px-6">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-download size-4" aria-hidden="true"><path d="M12 15V3"></path><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><path d="m7 10 5 5 5-5"></path></svg> <?= e($content['hero']['primary_cta']) ?>
        </button>
        <button type="button" class="btn btn-secondary w-full border-white/60 bg-transparent px-4 text-[16px] text-white hover:border-white hover:bg-white/10 sm:w-auto sm:px-6">
          <?= e($content['hero']['secondary_cta']) ?>
        </button>
      </div>
    </div>
    <div id="enquire" class="form-compact fade-up rounded-[14px] border border-line bg-white p-5 lg:rounded-[4px] lg:shadow-none text-left sm:p-7 lg:border-white/25 lg:bg-deep/55 lg:backdrop-blur-md lg:[&amp;_a]:text-white lg:[&amp;_label]:text-white/75" style="animation-delay:160ms">
      <h2 class="text-center text-[22px] font-semibold leading-[28px] tracking-[-0.02em] text-ink lg:text-white">
        <?= e($content['hero']['form_title']) ?>
      </h2>
      <p class="mt-1 text-center text-[16px] text-ink-mute lg:text-white/70">
        <?= e($content['hero']['form_subtitle']) ?>
      </p>
      <?php renderLeadForm('heroForm', 'Hero Form', 'heroConsentCheck', 'Submit Now'); ?>
    </div>
  </div>
</section>
