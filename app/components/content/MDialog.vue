<script setup lang="ts">
// spec: BRIEF §4.1 п.2 — «как это выглядит»: живой диалог в Telegram из варианта B с карточкой подтверждения;
// DESIGN.md Components — approval-card, chat-bubble; Motion — сообщения появляются по очереди при прокрутке
type Approval = { title: string, command: string, allow: string, always: string, deny: string }

defineProps<{
  bot: { name: string, status: string }
  task: string
  plan: string
  approval: Approval
  result: string
  points?: string[]
  chatLabel?: string
}>()

const root = ref<HTMLElement | null>(null)
const stage = ref<'static' | 'armed' | 'playing'>('static')

onMounted(() => {
  if (!root.value || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return
  const rect = root.value.getBoundingClientRect()
  if (rect.top < window.innerHeight) return
  stage.value = 'armed'
  const observer = new IntersectionObserver((entries) => {
    if (entries.some(e => e.isIntersecting)) {
      stage.value = 'playing'
      observer.disconnect()
    }
  }, { threshold: 0.35 })
  observer.observe(root.value)
})
</script>

<template>
  <section class="m-section">
    <div class="m-dialog m-wrap">
      <div class="m-dialog__text">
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
          v-if="points?.length"
          class="m-dialog__points"
        >
          <li
            v-for="point in points"
            :key="point"
          >
            <UIcon
              name="i-lucide-check"
              class="m-dialog__tick"
            />
            <span>{{ point }}</span>
          </li>
        </ul>
      </div>

      <div
        ref="root"
        class="m-chat"
        :class="`is-${stage}`"
        role="group"
        :aria-label="chatLabel"
      >
        <div class="m-chat__head">
          <img
            src="/logo.webp"
            alt=""
            width="30"
            height="30"
          >
          <div>
            <p class="m-chat__name">
              {{ bot.name }}
            </p>
            <p class="m-chat__status">
              {{ bot.status }}
            </p>
          </div>
        </div>

        <p
          class="m-chat__msg m-chat__msg--out"
          data-step="1"
        >
          {{ task }}
        </p>
        <p
          class="m-chat__msg m-chat__msg--in"
          data-step="2"
        >
          {{ plan }}
        </p>
        <div
          class="m-chat__msg m-approval"
          data-step="3"
        >
          <p class="m-approval__title">
            {{ approval.title }}
          </p>
          <code class="m-approval__cmd">{{ approval.command }}</code>
          <div class="m-approval__btns">
            <span class="m-approval__btn m-approval__btn--allow">{{ approval.allow }}</span>
            <span class="m-approval__btn m-approval__btn--always">{{ approval.always }}</span>
            <span class="m-approval__btn">{{ approval.deny }}</span>
          </div>
        </div>
        <p
          class="m-chat__msg m-chat__msg--in"
          data-step="4"
        >
          {{ result }}
        </p>
      </div>
    </div>
  </section>
</template>

<style scoped>
.m-dialog {
  display: grid;
  grid-template-columns: minmax(0, 1fr) minmax(0, 1.05fr);
  gap: 48pt;
  align-items: center;
}

.m-dialog__text {
  display: flex;
  flex-direction: column;
  gap: 15pt;
}

.m-dialog__points {
  list-style: none;
  margin: 6pt 0 0;
  padding: 0;
  display: flex;
  flex-direction: column;
  gap: 9pt;
  font-size: 12pt;
  color: var(--ui-text);
}

.m-dialog__points li {
  display: flex;
  gap: 9pt;
  align-items: flex-start;
}

.m-dialog__tick {
  flex: none;
  width: 13.5pt;
  height: 13.5pt;
  margin-top: 2.25pt;
  color: var(--m-accent);
}

.m-chat {
  display: flex;
  flex-direction: column;
  gap: 10.5pt;
  padding: 16.5pt;
  border: 0.75pt solid var(--ui-border);
  border-radius: 16.5pt;
  background: var(--ui-bg-elevated);
  min-width: 0;
}

.dark .m-chat {
  background-image: linear-gradient(rgb(7 13 24 / 0.86), rgb(7 13 24 / 0.93)), url('/images/bg-crystal.webp');
  background-size: cover;
  background-position: center;
}

.m-chat__head {
  display: flex;
  align-items: center;
  gap: 9pt;
  padding-bottom: 9pt;
  border-bottom: 0.75pt solid var(--ui-border);
}

.m-chat__head img {
  width: 30pt;
  height: 30pt;
  border-radius: 50%;
}

.m-chat__name {
  margin: 0;
  font-weight: 600;
  font-size: 11.25pt;
  color: var(--ui-text-highlighted);
}

.m-chat__status {
  margin: 0;
  font-size: 9.75pt;
  color: var(--m-accent);
}

.m-chat__msg {
  margin: 0;
  max-width: 86%;
  padding: 9pt 10.5pt;
  font-size: 11.25pt;
  line-height: 1.5;
  color: var(--ui-text-highlighted);
}

.m-chat__msg--out {
  align-self: flex-end;
  background: var(--m-bubble-out);
  border-radius: 12pt 12pt 3pt 12pt;
}

.m-chat__msg--in {
  align-self: flex-start;
  background: var(--m-bubble-in);
  border-radius: 12pt 12pt 12pt 3pt;
}

.m-approval {
  align-self: flex-start;
  width: 90%;
  max-width: 90%;
  box-sizing: border-box;
  display: flex;
  flex-direction: column;
  gap: 7.5pt;
  border: 0.75pt solid var(--m-approve);
  border-radius: 10.5pt;
  background: var(--m-approval-surface);
}

.m-approval__title {
  margin: 0;
  font-weight: 600;
  font-size: 10.5pt;
  color: var(--m-approve-text);
}

.m-approval__cmd {
  display: block;
  padding: 7pt 8pt;
  border-radius: 6pt;
  background: var(--m-code-bg);
  font: 400 9.75pt/1.5 var(--font-mono);
  color: var(--ui-text-highlighted);
  overflow-wrap: anywhere;
}

.m-approval__btns {
  display: flex;
  flex-wrap: wrap;
  gap: 6pt;
}

.m-approval__btn {
  display: inline-flex;
  align-items: center;
  min-height: 30pt;
  padding: 0 12pt;
  border-radius: 4.5pt;
  border: 0.75pt solid var(--ui-border-accented);
  font-size: 10.5pt;
  font-weight: 500;
  color: var(--ui-text);
}

.m-approval__btn--allow {
  background: var(--m-approve);
  border-color: var(--m-approve);
  color: var(--m-on-approve);
  font-weight: 600;
}

.m-approval__btn--always {
  border-color: var(--m-approve);
  color: var(--m-approve-text);
}

/* Сообщения появляются по очереди, когда чат попадает в экран (только с JS и без reduced motion) */
.m-chat.is-armed .m-chat__msg {
  opacity: 0;
  transform: translateY(6pt);
}

.m-chat.is-playing .m-chat__msg {
  animation: m-msg 420ms cubic-bezier(0.2, 0.8, 0.2, 1) both;
}
.m-chat.is-playing [data-step='2'] { animation-delay: 700ms; }
.m-chat.is-playing [data-step='3'] { animation-delay: 1400ms; }
.m-chat.is-playing [data-step='4'] { animation-delay: 2300ms; }

@keyframes m-msg {
  from {
    opacity: 0;
    transform: translateY(6pt);
  }
}

@media (max-width: 979px) {
  .m-dialog {
    grid-template-columns: minmax(0, 1fr);
    gap: 30pt;
  }
}

@media (max-width: 479px) {
  .m-chat {
    padding: 12pt;
  }
  .m-chat__msg,
  .m-approval {
    max-width: 100%;
    width: auto;
  }
}
</style>
