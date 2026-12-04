<script setup lang="ts">
// spec: BRIEF §1.2, §4.1 — кому нужен Меркуриус (решение владельца 2026-12-04): четыре рабочие ситуации и честно —
// кому он не подойдёт. Факты в текстах — README Меркуриуса и brief/servers.md, brief/scheduler.md, brief/channels.md
type Item = { icon: string, who: string, title: string, text: string }

defineProps<{
  items: Item[]
  notFor?: { text: string, link?: { label: string, to: string } }
}>()
</script>

<template>
  <section
    id="audience"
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

      <ul class="m-aud">
        <li
          v-for="item in items"
          :key="item.title"
          class="m-aud__item"
        >
          <p class="m-aud__who">
            <UIcon
              :name="item.icon"
              class="m-aud__icon"
              aria-hidden="true"
            />
            {{ item.who }}
          </p>
          <h3 class="m-aud__title">
            {{ item.title }}
          </h3>
          <p class="m-aud__text">
            {{ item.text }}
          </p>
        </li>
      </ul>

      <p
        v-if="notFor"
        class="m-aud__not"
      >
        <UIcon
          name="i-lucide-scale"
          class="m-aud__not-icon"
          aria-hidden="true"
        />
        <span>
          {{ notFor.text }}
          <NuxtLink
            v-if="notFor.link"
            :to="notFor.link.to"
            class="m-aud__link"
          >{{ notFor.link.label }}</NuxtLink>
        </span>
      </p>
    </div>
  </section>
</template>

<style scoped>
/* Не карточки возможностей, а список ситуаций: тонкая линия сверху, без фона — читается как текст, а не как витрина */
.m-aud {
  list-style: none;
  margin: 0;
  padding: 0;
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 30pt 36pt;
}

@media (max-width: 739px) {
  .m-aud {
    grid-template-columns: minmax(0, 1fr);
    gap: 24pt;
  }
}

.m-aud__item {
  display: flex;
  flex-direction: column;
  gap: 7.5pt;
  padding-top: 15pt;
  border-top: 1.5pt solid var(--ui-border);
}

.m-aud__who {
  margin: 0;
  display: inline-flex;
  align-items: center;
  gap: 6pt;
  font-size: 9.75pt;
  font-weight: 600;
  letter-spacing: 0.04em;
  text-transform: uppercase;
  color: var(--m-accent);
}

.m-aud__icon {
  width: 13.5pt;
  height: 13.5pt;
}

.m-aud__title {
  margin: 0;
  font-family: var(--font-display);
  font-size: 15pt;
  font-weight: 600;
  line-height: 1.25;
  color: var(--ui-text-highlighted);
}

.m-aud__text {
  margin: 0;
  font-size: 11.25pt;
  line-height: 1.6;
  color: var(--ui-text);
  max-width: 34em;
}

.m-aud__not {
  margin: 33pt 0 0;
  display: flex;
  gap: 9pt;
  align-items: flex-start;
  padding: 12pt 15pt;
  border: 0.75pt solid var(--ui-border);
  border-radius: 10.5pt;
  font-size: 11.25pt;
  line-height: 1.55;
  color: var(--ui-text-muted);
}

.m-aud__not-icon {
  flex: none;
  width: 15pt;
  height: 15pt;
  margin-top: 1.5pt;
}

.m-aud__link {
  color: var(--ui-text-highlighted);
  text-decoration: underline;
  text-decoration-color: var(--m-accent);
  text-underline-offset: 3pt;
}

.m-aud__link:hover {
  color: var(--m-accent);
}
</style>
