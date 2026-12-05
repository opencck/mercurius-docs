<script setup lang="ts">
// spec: BRIEF §12.5 — встроенное и подключаемое: модули — информационные карточки (вариант B, решение владельца
// 2026-12-04), без вида переключателей и без переменных; как подключить — ссылкой на документацию. Список пакетов
// ядра с главной убран (§12.6) — одна ссылка на код. Факты — README Меркуриуса («Модули»), brief/skills-mcp.md
type BuiltIn = { icon: string, title: string, text: string }
type Module = { icon: string, name: string, text: string, to: string }
type Link = { label: string, to: string }

defineProps<{
  builtIn: { title: string, note: string, items: BuiltIn[] }
  optional: { title: string, note: string, how: string, howLink?: Link, items: Module[] }
  code?: Link
}>()
</script>

<template>
  <section
    id="modules"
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

      <div class="m-mods">
        <div class="m-mods__core">
          <div class="m-mods__label">
            <UIcon
              name="i-lucide-circle-check"
              class="m-mods__label-icon"
            />
            <div>
              <h3 class="m-mods__title">
                {{ builtIn.title }}
              </h3>
              <p class="m-mods__note">
                {{ builtIn.note }}
              </p>
            </div>
          </div>
          <ul class="m-mods__core-list">
            <li
              v-for="item in builtIn.items"
              :key="item.title"
            >
              <UIcon
                :name="item.icon"
                class="m-mods__core-icon"
              />
              <div>
                <p class="m-mods__core-title">
                  {{ item.title }}
                </p>
                <p class="m-mods__core-text">
                  {{ item.text }}
                </p>
              </div>
            </li>
          </ul>
        </div>

        <div class="m-mods__opt">
          <div class="m-mods__label">
            <UIcon
              name="i-lucide-package-plus"
              class="m-mods__label-icon m-mods__label-icon--off"
            />
            <div>
              <h3 class="m-mods__title">
                {{ optional.title }}
              </h3>
              <p class="m-mods__note">
                {{ optional.note }}
              </p>
            </div>
          </div>
          <ul class="m-mods__grid">
            <li
              v-for="mod in optional.items"
              :key="mod.name"
              class="m-mod"
            >
              <div class="m-mod__top">
                <UIcon
                  :name="mod.icon"
                  class="m-mod__icon"
                />
                <a
                  :href="mod.to"
                  target="_blank"
                  rel="noopener"
                  class="m-mod__name"
                >{{ mod.name }}</a>
              </div>
              <p class="m-mod__text">
                {{ mod.text }}
              </p>
            </li>
          </ul>
          <p class="m-mods__how">
            <UIcon
              name="i-lucide-info"
              class="m-mods__how-icon"
            />
            <span>
              {{ optional.how }}
              <NuxtLink
                v-if="optional.howLink"
                :to="optional.howLink.to"
                class="m-mods__how-link"
              >{{ optional.howLink.label }}</NuxtLink>
            </span>
          </p>
        </div>
      </div>

      <a
        v-if="code"
        :href="code.to"
        target="_blank"
        rel="noopener"
        class="m-btn m-btn--ghost m-mods__code"
      >
        <UIcon name="i-simple-icons-github" />
        {{ code.label }}
      </a>
    </div>
  </section>
</template>

<style scoped>
.m-mods {
  display: grid;
  grid-template-columns: minmax(0, 0.9fr) minmax(0, 1.3fr);
  gap: 18pt;
  align-items: start;
}

.m-mods__core,
.m-mods__opt {
  padding: 18pt;
  border-radius: 13.5pt;
  border: 0.75pt solid var(--ui-border);
}

/* Встроенное — с бирюзовой рамкой и подложкой: «уже есть» */
.m-mods__core {
  border-color: color-mix(in srgb, var(--m-accent) 55%, transparent);
  background: color-mix(in srgb, var(--m-accent) 6%, var(--ui-bg));
}

/* Опциональное — пунктирная рамка: «можно добавить» */
.m-mods__opt {
  border-style: dashed;
  border-color: var(--ui-border-accented);
  background: var(--ui-bg);
}

.m-mods__label {
  display: flex;
  gap: 9pt;
  align-items: flex-start;
  margin-bottom: 15pt;
}

.m-mods__label-icon {
  flex: none;
  width: 18pt;
  height: 18pt;
  margin-top: 1.5pt;
  color: var(--m-accent);
}

.m-mods__label-icon--off {
  color: var(--ui-text-muted);
}

.m-mods__title {
  margin: 0;
  font-size: 13.5pt;
  font-weight: 600;
  color: var(--ui-text-highlighted);
}

.m-mods__note {
  margin: 2.25pt 0 0;
  font-size: 10.5pt;
  color: var(--ui-text-muted);
}

.m-mods__core-list {
  list-style: none;
  margin: 0;
  padding: 0;
  display: flex;
  flex-direction: column;
  gap: 10.5pt;
}

.m-mods__core-list li {
  display: flex;
  gap: 9pt;
  align-items: flex-start;
}

.m-mods__core-icon {
  flex: none;
  width: 15pt;
  height: 15pt;
  margin-top: 1.5pt;
  color: var(--m-accent);
}

.m-mods__core-title {
  margin: 0;
  font-size: 11.25pt;
  font-weight: 600;
  color: var(--ui-text-highlighted);
}

.m-mods__core-text {
  margin: 1.5pt 0 0;
  font-size: 10.5pt;
  line-height: 1.45;
  color: var(--ui-text);
}

.m-mods__grid {
  list-style: none;
  margin: 0;
  padding: 0;
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 9pt;
}

.m-mod {
  display: flex;
  flex-direction: column;
  gap: 6pt;
  padding: 10.5pt 12pt;
  border: 0.75pt solid var(--ui-border);
  border-radius: 9pt;
  background: var(--ui-bg-elevated);
}

.m-mod__top {
  display: flex;
  align-items: center;
  gap: 7.5pt;
}

.m-mod__icon {
  flex: none;
  width: 15pt;
  height: 15pt;
  color: var(--ui-text-muted);
}

.m-mod__name {
  font-size: 11.25pt;
  font-weight: 600;
  color: var(--ui-text-highlighted);
  text-decoration: none;
  overflow-wrap: anywhere;
}

.m-mod__name:hover {
  color: var(--m-accent);
}


.m-mod__text {
  margin: 0;
  flex: 1;
  font-size: 10.5pt;
  line-height: 1.45;
  color: var(--ui-text);
}


.m-mods__how {
  display: flex;
  gap: 6pt;
  align-items: flex-start;
  margin: 12pt 0 0;
  font-size: 10.5pt;
  line-height: 1.5;
  color: var(--ui-text-muted);
}

.m-mods__how-icon {
  flex: none;
  width: 13.5pt;
  height: 13.5pt;
  margin-top: 1.5pt;
}


.m-mods__how-link {
  color: var(--ui-text-highlighted);
  text-decoration: underline;
  text-decoration-color: var(--m-accent);
  text-underline-offset: 3pt;
}

.m-mods__how-link:hover {
  color: var(--m-accent);
}

.m-mods__code {
  margin-top: 24pt;
}

@media (max-width: 979px) {
  .m-mods {
    grid-template-columns: minmax(0, 1fr);
  }
}

@media (max-width: 559px) {
  .m-mods__grid {
    grid-template-columns: minmax(0, 1fr);
  }
  .m-mods__core,
  .m-mods__opt {
    padding: 13.5pt;
  }
}
</style>
