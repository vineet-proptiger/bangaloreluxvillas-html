<header class="fixed inset-x-0 top-0 z-50 transition-[background-color,box-shadow,backdrop-filter] duration-300 bg-paper shadow-[0_1px_0_var(--color-line)]">
  <div class="wrap flex h-[64px] items-center justify-between gap-6 lg:h-[72px] lg:max-w-none">
    <a aria-label="<?= e(PROJECT_NAME) ?>, home" href="#top" class="inline-flex items-center">
      <img alt="<?= e(DEVELOPER_NAME) ?>" width="560" height="145" decoding="async" class="nav-logo w-auto object-contain" style="height:54px;max-height:62px;mix-blend-mode:multiply;transform:scale(1.05);transform-origin:left center;" src="<?= e(LOGO_DARK) ?>"/>
    </a>

    <nav aria-label="Primary" class="relative hidden items-center gap-5 lg:flex xl:gap-7">
      <?php foreach ($content['nav'] as $link): ?>
        <a class="whitespace-nowrap text-[16px] font-medium transition text-ink/80 hover:text-ink <?= e($link['class']) ?>" href="<?= e($link['href']) ?>"><?= e($link['label']) ?></a>
      <?php endforeach; ?>
    </nav>

    <div class="flex items-center gap-2 sm:gap-5">
      <a href="tel:+<?= e(CALL_NUMBER) ?>" class="btn hidden h-11 px-5 text-[16px] sm:inline-flex btn-dark call-link">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
        Call now
      </a>
      <button type="button" aria-label="Open menu" aria-expanded="false" class="grid size-10 place-items-center rounded-full lg:hidden bg-stone text-ink">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
      </button>
    </div>
  </div>
</header>

<!-- Mobile Navigation Drawer (Tailwind utilities) -->
<div id="rsDrawerOverlay" class="rs-drawer-overlay fixed inset-0 z-50 hidden bg-deep/50 backdrop-blur-sm" onclick="closeMobileDrawer()"></div>
<aside id="rsDrawerPanel" class="rs-drawer-panel fixed inset-y-0 right-0 z-50 flex flex-col bg-white p-6 text-ink shadow transition duration-300" style="width:min(320px,86vw);" aria-label="Mobile Navigation">
  <div class="flex items-center justify-between border-b border-line pb-4">
    <img src="<?= e(LOGO_DARK) ?>" alt="<?= e(DEVELOPER_NAME) ?>" class="nav-logo w-auto object-contain" style="height:56px;mix-blend-mode:multiply;" />
    <button type="button" onclick="closeMobileDrawer()" aria-label="Close menu" class="grid size-9 place-items-center rounded-full bg-stone text-ink">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
    </button>
  </div>
  <nav class="mt-6 flex flex-col gap-1 text-[16px] font-medium">
    <?php foreach ($content['nav'] as $link): ?>
      <a href="<?= e($link['href']) ?>" onclick="closeMobileDrawer()" class="rounded-xl px-3 py-3 hover:bg-stone"><?= e($link['label']) ?></a>
    <?php endforeach; ?>
  </nav>
  <div class="mt-auto pt-6 border-t border-line flex flex-col gap-3">
    <button type="button" onclick="closeMobileDrawer(); openLeadModal('Enquire Now', 'Submit Details', 'Mobile Menu Enquire');" class="btn btn-primary w-full">Enquire Now</button>
    <a href="tel:+<?= e(CALL_NUMBER) ?>" class="btn btn-dark w-full call-link">Call Now</a>
  </div>
</aside>
