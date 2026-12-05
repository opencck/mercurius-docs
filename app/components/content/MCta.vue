<script setup lang="ts">
// spec: BRIEF §4.1 п.11 — финальный призыв; фон — крупный план крыльев из references/images (bg1)
type Link = { label: string, to: string }

defineProps<{
  install: Link
  github: Link
  note?: string
}>()
</script>

<template>
  <section
    id="start"
    class="m-cta"
  >
    <div class="m-cta__inner m-wrap">
      <h2 class="m-h2">
        <slot
          name="title"
          mdc-unwrap="p"
        />
      </h2>
      <p class="m-lead">
        <slot
          name="description"
          mdc-unwrap="p"
        />
      </p>
      <div class="m-btns">
        <NuxtLink
          :to="install.to"
          class="m-btn m-btn--primary"
        >
          {{ install.label }}
        </NuxtLink>
        <a
          :href="github.to"
          class="m-btn m-btn--ghost"
          target="_blank"
          rel="noopener"
        >
          {{ github.label }}
        </a>
      </div>
      <p
        v-if="note"
        class="m-cta__note"
      >
        {{ note }}
      </p>
    </div>
  </section>
</template>

<style scoped>
.m-cta {
  position: relative;
  isolation: isolate;
  overflow: hidden;
  border-top: 0.75pt solid var(--ui-border);
  background-color: var(--ui-bg-muted);
}

/* Крылья (bg1) — отдельным слоем справа; края растворяются маской, поэтому шва нет ни в одной теме.
   В светлой теме радиальная маска убирает и чёрный фон самой картинки — остаются только крылья */
.m-cta::after {
  content: '';
  position: absolute;
  inset: 0 0 0 auto;
  z-index: -1;
  height: 100%;
  aspect-ratio: 1;
  background: url('/images/bg-wings.webp') center / cover no-repeat;
  mask-image: linear-gradient(to right, transparent, #000 45%);
}

.dark .m-cta {
  background-color: #070d18;
}

.dark .m-cta::after {
  opacity: 0.85;
}

:root:not(.dark) .m-cta::after {
  opacity: 0.6;
  mask-image: radial-gradient(closest-side at 55% 45%, #000 35%, transparent 100%);
}

.m-cta__inner {
  display: flex;
  flex-direction: column;
  gap: 15pt;
  padding-block: 72pt;
}

.m-cta__inner .m-h2 {
  max-width: 16em;
}

.m-cta__note {
  margin: 0;
  font-size: 10.5pt;
  color: var(--ui-text-muted);
}

@media (max-width: 739px) {
  .m-cta::after {
    display: none;
  }
  .m-cta__inner {
    padding-block: 48pt;
  }
}
</style>
