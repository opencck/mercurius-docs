<script setup lang="ts">
// spec: BRIEF §4.1 п.5 — как устроено: схема из варианта C. Факты — README Меркурия: Telegram и WebSocket API,
// подтверждение владельцем необратимых действий, песочница, серверы по SSH, интернет, модели
type Node = { title: string, text: string }

defineProps<{
  you: Node
  core: Node
  gate: string
  targets: Node[]
  diagramLabel?: string
}>()
</script>

<template>
  <section
    id="how-it-works"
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

      <div
        class="m-route"
        role="group"
        :aria-label="diagramLabel"
      >
        <div class="m-route__node">
          <p class="m-route__title">
            {{ you.title }}
          </p>
          <p class="m-route__text">
            {{ you.text }}
          </p>
        </div>
        <span
          class="m-route__line"
          aria-hidden="true"
        />
        <div class="m-route__node m-route__node--core">
          <img
            src="/logo-96.webp"
            alt=""
            width="40"
            height="40"
          >
          <div>
            <p class="m-route__title">
              {{ core.title }}
            </p>
            <p class="m-route__text">
              {{ core.text }}
            </p>
          </div>
        </div>
        <span
          class="m-route__line"
          aria-hidden="true"
        />
        <p class="m-route__gate">
          {{ gate }}
        </p>
        <span
          class="m-route__line m-route__line--gold"
          aria-hidden="true"
        />
        <ul class="m-route__targets">
          <li
            v-for="target in targets"
            :key="target.title"
            class="m-route__node"
          >
            <p class="m-route__title">
              {{ target.title }}
            </p>
            <p class="m-route__text">
              {{ target.text }}
            </p>
          </li>
        </ul>
      </div>
    </div>
  </section>
</template>

<style scoped>
.m-route {
  display: flex;
  align-items: center;
}

.m-route__node {
  display: flex;
  flex-direction: column;
  gap: 3pt;
  padding: 10.5pt 13.5pt;
  border: 0.75pt solid var(--ui-border-accented);
  border-radius: 9pt;
  background: var(--ui-bg-elevated);
  min-width: 0;
}

.m-route__node--core {
  flex-direction: row;
  align-items: center;
  gap: 10.5pt;
  border-color: var(--m-accent);
  background: color-mix(in srgb, var(--m-accent) 8%, var(--ui-bg));
}

.m-route__node--core img {
  width: 30pt;
  height: 30pt;
  border-radius: 7.5pt;
}

.m-route__title {
  margin: 0;
  font-size: 12pt;
  font-weight: 600;
  color: var(--ui-text-highlighted);
}

.m-route__text {
  margin: 0;
  font-size: 9.75pt;
  line-height: 1.4;
  color: var(--ui-text-muted);
}

.m-route__line {
  flex: 1 1 18pt;
  min-width: 12pt;
  height: 1.5pt;
  background: var(--m-accent);
  opacity: 0.7;
}

.m-route__line--gold {
  background: var(--m-approve);
}

.m-route__gate {
  margin: 0;
  flex: none;
  padding: 6pt 10.5pt;
  border: 0.75pt dashed var(--m-approve);
  border-radius: 999pt;
  font-size: 9.75pt;
  font-weight: 500;
  color: var(--m-approve-text);
  white-space: nowrap;
}

.m-route__targets {
  list-style: none;
  margin: 0;
  padding: 0;
  flex: 0 1 360pt;
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 7.5pt;
}

/* Уже 980px — схема сверху вниз */
@media (max-width: 979px) {
  .m-route {
    flex-direction: column;
    align-items: stretch;
  }
  .m-route__line {
    flex: none;
    width: 1.5pt;
    height: 18pt;
    min-width: 0;
    align-self: center;
  }
  .m-route__gate {
    align-self: center;
  }
  .m-route__targets {
    flex: none;
  }
}

@media (max-width: 479px) {
  .m-route__targets {
    grid-template-columns: minmax(0, 1fr);
  }
}
</style>
