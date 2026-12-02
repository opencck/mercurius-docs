<script setup lang="ts">
// spec: BRIEF §4.1 п.3 — главные возможности; факты — BRIEF §2.2 (README Меркурия)
type Item = { icon: string, title: string, text: string, to?: string }

defineProps<{
  items: Item[]
  more?: { label: string, to: string }
}>()
</script>

<template>
  <section
    id="features"
    class="m-section"
  >
    <div class="m-wrap">
      <div class="m-head">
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
      </div>

      <ul class="m-features">
        <li
          v-for="item in items"
          :key="item.title"
          class="m-feature"
        >
          <UIcon
            :name="item.icon"
            class="m-feature__icon"
          />
          <h3 class="m-feature__title">
            <NuxtLink
              v-if="item.to"
              :to="item.to"
            >{{ item.title }}</NuxtLink>
            <template v-else>
              {{ item.title }}
            </template>
          </h3>
          <p class="m-feature__text">
            {{ item.text }}
          </p>
        </li>
      </ul>

      <NuxtLink
        v-if="more"
        :to="more.to"
        class="m-btn m-btn--ghost m-features__more"
      >
        {{ more.label }}
      </NuxtLink>
    </div>
  </section>
</template>

<style scoped>
.m-features {
  list-style: none;
  margin: 0;
  padding: 0;
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 0 30pt;
}

.m-feature {
  display: flex;
  flex-direction: column;
  gap: 7.5pt;
  padding-block: 18pt 24pt;
  border-top: 0.75pt solid var(--ui-border);
}

.m-feature__icon {
  width: 18pt;
  height: 18pt;
  color: var(--m-accent);
}

.m-feature__title {
  margin: 0;
  font-size: 13.5pt;
  font-weight: 600;
  color: var(--ui-text-highlighted);
}

.m-feature__title a {
  color: inherit;
  text-decoration: none;
}

.m-feature__title a:hover {
  color: var(--m-accent);
}

.m-feature__text {
  margin: 0;
  font-size: 11.25pt;
  line-height: 1.55;
  color: var(--ui-text);
}

.m-features__more {
  margin-top: 18pt;
}

@media (max-width: 979px) {
  .m-features {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}

@media (max-width: 559px) {
  .m-features {
    grid-template-columns: minmax(0, 1fr);
  }
}
</style>
