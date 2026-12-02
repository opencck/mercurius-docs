<script setup lang="ts">
// spec: BRIEF §4.1 п.10 — модули и пакеты: открытые репозитории opencck/mercurius-* (README Меркурия)
type Repo = { name: string, text: string, to: string }
type Group = { title: string, repos: Repo[] }

defineProps<{
  groups: Group[]
}>()
</script>

<template>
  <section class="m-section">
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
      <div class="m-modules">
        <div
          v-for="group in groups"
          :key="group.title"
        >
          <h3 class="m-modules__title">
            {{ group.title }}
          </h3>
          <ul class="m-modules__list">
            <li
              v-for="repo in group.repos"
              :key="repo.name"
            >
              <a
                :href="repo.to"
                target="_blank"
                rel="noopener"
              >{{ repo.name }}</a>
              <span>{{ repo.text }}</span>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </section>
</template>

<style scoped>
.m-modules {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 30pt 42pt;
}

.m-modules__title {
  margin: 0 0 9pt;
  font-size: 12pt;
  font-weight: 600;
  color: var(--ui-text-highlighted);
}

.m-modules__list {
  list-style: none;
  margin: 0;
  padding: 0;
}

.m-modules__list li {
  display: flex;
  flex-direction: column;
  gap: 1.5pt;
  padding-block: 7.5pt;
  border-top: 0.75pt solid var(--ui-border);
  font-size: 10.5pt;
  line-height: 1.45;
  color: var(--ui-text);
}

.m-modules__list a {
  font-family: var(--font-mono);
  font-size: 10pt;
  color: var(--m-accent);
  text-decoration: none;
  overflow-wrap: anywhere;
}

.m-modules__list a:hover {
  text-decoration: underline;
}

@media (max-width: 739px) {
  .m-modules {
    grid-template-columns: minmax(0, 1fr);
  }
}
</style>
