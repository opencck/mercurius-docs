<script setup lang="ts">
// spec: BRIEF §4.1 п.9, §6.3 — документация для агентов: MCP /mcp (list-pages, get-page, search-docs) и llms.txt
type Command = { label: string, cmd: string }
type Link = { label: string, to: string }

defineProps<{
  commands: Command[]
  links?: Link[]
}>()
</script>

<template>
  <section class="m-section">
    <div class="m-agents m-wrap">
      <div class="m-head m-agents__head">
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
        <ul
          v-if="links?.length"
          class="m-agents__links"
        >
          <li
            v-for="link in links"
            :key="link.to"
          >
            <a :href="link.to">{{ link.label }}</a>
          </li>
        </ul>
      </div>
      <div class="m-agents__cmds">
        <div
          v-for="command in commands"
          :key="command.label"
          class="m-agents__cmd"
        >
          <p class="m-agents__label">
            {{ command.label }}
          </p>
          <pre class="m-code"><span class="m-prompt">$ </span>{{ command.cmd }}</pre>
        </div>
      </div>
    </div>
  </section>
</template>

<style scoped>
.m-agents {
  display: grid;
  grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
  gap: 42pt;
  align-items: start;
}

.m-agents__head {
  margin-bottom: 0;
}

.m-agents__links {
  list-style: none;
  margin: 0;
  padding: 0;
  display: flex;
  flex-wrap: wrap;
  gap: 6pt 18pt;
  font-size: 11.25pt;
}

.m-agents__links a {
  color: var(--m-accent);
  font-family: var(--font-mono);
}

.m-agents__cmds {
  display: flex;
  flex-direction: column;
  gap: 15pt;
  min-width: 0;
}

.m-agents__label {
  margin: 0 0 6pt;
  font-size: 10.5pt;
  font-weight: 600;
  color: var(--ui-text-highlighted);
}

.m-agents__cmd .m-code {
  border: 0.75pt solid var(--ui-border);
  border-radius: 10.5pt;
}

@media (max-width: 979px) {
  .m-agents {
    grid-template-columns: minmax(0, 1fr);
    gap: 24pt;
  }
}
</style>
