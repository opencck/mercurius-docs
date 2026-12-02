<script setup lang="ts">
// spec: BRIEF §4.1 п.10 — что встроено, а что опционально (решение владельца 2026-12-02): слева ядро и всё, что
// работает сразу после установки; справа модули — свои контейнеры в профилях compose, по умолчанию выключены.
// Факты — README Меркурия («Модули», «Репозитории»), brief/skills-mcp.md (Модули: сервисы, MCP и скиллы)
type BuiltIn = { icon: string, title: string, text: string }
type Module = { name: string, text: string, profile: string, to: string }
type Package = { name: string, to: string }

defineProps<{
  builtIn: { title: string, note: string, items: BuiltIn[] }
  optional: { title: string, note: string, how: string, offLabel: string, items: Module[] }
  packages?: { title: string, items: Package[] }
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
              name="i-lucide-toggle-left"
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
                <a
                  :href="mod.to"
                  target="_blank"
                  rel="noopener"
                  class="m-mod__name"
                >{{ mod.name }}</a>
                <span
                  class="m-mod__switch"
                  role="img"
                  :aria-label="optional.offLabel"
                />
              </div>
              <p class="m-mod__text">
                {{ mod.text }}
              </p>
              <code class="m-mod__profile">{{ mod.profile }}</code>
            </li>
          </ul>
          <p class="m-mods__how">
            <UIcon
              name="i-lucide-info"
              class="m-mods__how-icon"
            />
            <span>{{ optional.how }}</span>
          </p>
        </div>
      </div>

      <div
        v-if="packages?.items.length"
        class="m-pkgs"
      >
        <h3 class="m-pkgs__title">
          {{ packages.title }}
        </h3>
        <ul class="m-pkgs__list">
          <li
            v-for="pkg in packages.items"
            :key="pkg.name"
          >
            <a
              :href="pkg.to"
              target="_blank"
              rel="noopener"
            >{{ pkg.name }}</a>
          </li>
        </ul>
      </div>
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
  justify-content: space-between;
  gap: 9pt;
}

.m-mod__name {
  font: 500 10pt var(--font-mono);
  color: var(--ui-text-highlighted);
  text-decoration: none;
  overflow-wrap: anywhere;
}

.m-mod__name:hover {
  color: var(--m-accent);
}

/* Переключатель в положении «выключен» — так модуль выглядит после установки */
.m-mod__switch {
  position: relative;
  flex: none;
  width: 24pt;
  height: 13.5pt;
  border-radius: 999pt;
  background: var(--ui-border-accented);
}

.m-mod__switch::after {
  content: '';
  position: absolute;
  top: 2.25pt;
  left: 2.25pt;
  width: 9pt;
  height: 9pt;
  border-radius: 50%;
  background: var(--ui-bg);
}

.m-mod__text {
  margin: 0;
  flex: 1;
  font-size: 10.5pt;
  line-height: 1.45;
  color: var(--ui-text);
}

.m-mod__profile {
  align-self: flex-start;
  padding: 1.5pt 6pt;
  border-radius: 4.5pt;
  background: var(--m-code-bg);
  font: 400 9pt var(--font-mono);
  color: var(--ui-text-muted);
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

.m-pkgs {
  margin-top: 24pt;
}

.m-pkgs__title {
  margin: 0 0 9pt;
  font-size: 12pt;
  font-weight: 600;
  color: var(--ui-text-highlighted);
}

.m-pkgs__list {
  list-style: none;
  margin: 0;
  padding: 0;
  display: flex;
  flex-wrap: wrap;
  gap: 6pt;
}

.m-pkgs__list a {
  display: inline-block;
  padding: 3pt 9pt;
  border: 0.75pt solid var(--ui-border);
  border-radius: 999pt;
  font: 400 9.75pt var(--font-mono);
  color: var(--ui-text);
  text-decoration: none;
  background: var(--ui-bg-elevated);
}

.m-pkgs__list a:hover {
  border-color: var(--m-accent);
  color: var(--m-accent);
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
