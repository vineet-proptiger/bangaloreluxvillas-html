<section id="floor-plans" class="bg-paper py-16 lg:py-24">
  <div class="wrap">
    <div class="mx-auto max-w-3xl text-center">
      <p class="ref-label">
        <?= e($content['floor_plans']['eyebrow']) ?>
      </p>
      <h2 class="tpl-h2 mt-4 text-ink">
        <?= e($content['floor_plans']['title']) ?>
      </h2>
      <p class="mt-3 text-[16px] leading-[24px] text-ink-mute">
        <?= e($content['floor_plans']['subtitle']) ?>
      </p>
      <div class="ref-divider mt-5" aria-hidden="true">
        <i></i>
      </div>
    </div>
    <div class="mx-auto mt-12 grid max-w-5xl gap-6 sm:grid-cols-2">
      <?php foreach ($content['floor_plans']['cards'] as $idx => $fp): ?>
        <button type="button" class="ref-card group p-2 text-center">
          <div class="ref-frame p-2 pt-5">
            <p class="text-[16px] font-medium text-brand">
              <?= e($fp['eyebrow']) ?>
            </p>
            <h3 class="tpl-h3 mt-1">
              <?= e($fp['title']) ?>
            </h3>
            <span class="mx-auto mt-2 block h-px w-14 bg-ink/40" aria-hidden="true"></span>
            <div class="relative mt-4 aspect-[16/10] overflow-hidden border border-line">
              <div class="absolute -inset-2 blur-[5px] transition duration-500 group-hover:blur-[3px]">
                <?php if ($idx % 2 === 0): ?>
                  <svg viewBox="0 0 400 260" class="h-full w-full" aria-hidden="true"><rect width="400" height="260" fill="#eef1ec"></rect><path d="M0 40 H400 M330 0 V260" stroke="#c9ccc4" stroke-width="22"></path><rect x="40" y="80" width="90" height="140" rx="6" fill="#dfe3e9" stroke="#19499d" stroke-opacity=".5"></rect><rect x="150" y="80" width="90" height="140" rx="6" fill="#dfe3e9" stroke="#19499d" stroke-opacity=".5"></rect><rect x="255" y="70" width="55" height="80" rx="4" fill="#e8dfd2" stroke="#a65a3a" stroke-opacity=".5"></rect><circle cx="285" cy="200" r="28" fill="#cfe3d1"></circle><rect x="60" y="232" width="200" height="14" rx="7" fill="#b9d8e8"></rect></svg>
                <?php else: ?>
                  <svg viewBox="0 0 400 260" class="h-full w-full" aria-hidden="true"><rect width="400" height="260" fill="#fafaf8"></rect><g fill="none" stroke="#7a8496" stroke-width="2"><rect x="60" y="40" width="280" height="180"></rect><path d="M60 120 H200 M200 40 V220 M260 40 V140 M200 140 H340 M120 120 V220"></path></g></svg>
                <?php endif; ?>
              </div>
              <span class="btn btn-dark absolute left-1/2 top-1/2 h-11 -translate-x-1/2 -translate-y-1/2 px-5 text-[16px]">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-download size-4" aria-hidden="true"><path d="M12 15V3"></path><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><path d="m7 10 5 5 5-5"></path></svg>
                <?= e($fp['cta']) ?>
              </span>
            </div>
          </div>
        </button>
      <?php endforeach; ?>
    </div>
  </div>
</section>
