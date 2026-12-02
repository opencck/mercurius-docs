<script setup lang="ts">
// spec: BRIEF §4.1 п.11 — финальный призыв; фон — крупный план крыльев из references/images (bg1).
// В нижней части картинки нарисована подпись — картинка увеличена и прижата к верху, чтобы подпись ушла за край
type Link = { label: string, to: string }

defineProps<{
  install: Link
  github: Link
  note?: string
}>()
</script>

<template>
  <section class="m-cta">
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
  border-top: 0.75pt solid var(--ui-border);
  background-color: var(--ui-bg-muted);
  background-image: url('/images/bg-wings.webp');
  background-repeat: no-repeat;
  background-size: auto 130%;
  background-position: right top;
}

:root:not(.dark) .m-cta {
  background-image: linear-gradient(90deg, var(--ui-bg-muted) 45%, rgb(238 243 248 / 0.55)), url('/images/bg-wings.webp');
  background-size: auto, auto 130%;
  background-position: 0 0, right top;
}

.dark .m-cta {
  background-image: linear-gradient(90deg, #070d18 40%, rgb(7 13 24 / 0.35)), url('/images/bg-wings.webp');
  background-size: auto, auto 130%;
  background-position: 0 0, right top;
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
  .m-cta,
  .dark .m-cta,
  :root:not(.dark) .m-cta {
    background-image: none;
  }
  .m-cta__inner {
    padding-block: 48pt;
  }
}
</style>
