<script setup lang="ts">
// spec: BRIEF §4.1 п.6 — модели и подписки; список — .env.example Меркурия (research/inventory.md)
type Group = { title: string, names: string[] }

defineProps<{
  groups: Group[]
}>()
</script>

<template>
  <section
    id="models"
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
      <div class="m-providers">
        <div
          v-for="group in groups"
          :key="group.title"
          class="m-providers__group"
        >
          <h3 class="m-providers__title">
            {{ group.title }}
          </h3>
          <ul class="m-providers__list">
            <li
              v-for="name in group.names"
              :key="name"
            >
              {{ name }}
            </li>
          </ul>
        </div>
      </div>
    </div>
  </section>
</template>

<style scoped>
.m-providers {
  display: grid;
  grid-template-columns: minmax(0, 2fr) minmax(0, 1fr);
  gap: 30pt;
}

.m-providers__title {
  margin: 0 0 10.5pt;
  font-size: 12pt;
  font-weight: 600;
  color: var(--ui-text-highlighted);
}

.m-providers__list {
  list-style: none;
  margin: 0;
  padding: 0;
  display: flex;
  flex-wrap: wrap;
  gap: 6pt;
}

.m-providers__list li {
  padding: 4.5pt 9pt;
  border: 0.75pt solid var(--ui-border);
  border-radius: 999pt;
  font-size: 10.5pt;
  color: var(--ui-text);
  background: var(--ui-bg-elevated);
}

@media (max-width: 739px) {
  .m-providers {
    grid-template-columns: minmax(0, 1fr);
  }
}
</style>
