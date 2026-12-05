<script setup lang="ts">
// spec: BRIEF §4.1 п.2 — «как это выглядит»: диалог с ботом в виде переписки Telegram (решение владельца 2026-12-02):
// шапка чата, обои, пузыри с хвостиками, время и галочки, inline-кнопки подтверждения, строка ввода.
// DESIGN.md — золото только у решения владельца; Motion — сообщения появляются по очереди при прокрутке
type Approval = { title: string, command: string, allow: string, always: string, deny: string }

const props = withDefaults(defineProps<{
  bot: { name: string, status: string }
  task: string
  plan: string
  approval: Approval
  result: string
  points?: string[]
  chatLabel?: string
  dateLabel?: string
  inputLabel?: string
}>(), {
  dateLabel: 'Today',
  inputLabel: 'Message',
})

// Команда в плане и в карточке показывается моноширинной, как `code` в Telegram
const planParts = computed(() => props.plan.split(/(`[^`]+`)/).map(part => ({
  code: part.startsWith('`') && part.endsWith('`'),
  text: part.replace(/^`|`$/g, ''),
})))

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
  <section
    id="approvals"
    class="m-section"
  >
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
        class="tg"
        :class="`is-${stage}`"
        role="group"
        :aria-label="chatLabel"
      >
        <div
          class="tg__head"
          aria-hidden="true"
        >
          <UIcon
            name="i-lucide-arrow-left"
            class="tg__head-icon"
          />
          <img
            src="/logo-96.webp"
            alt=""
            width="38"
            height="38"
            class="tg__avatar"
          >
          <div class="tg__who">
            <p class="tg__name">
              {{ bot.name }}
            </p>
            <p class="tg__status">
              {{ bot.status }}
            </p>
          </div>
          <UIcon
            name="i-lucide-ellipsis-vertical"
            class="tg__head-icon"
          />
        </div>

        <div class="tg__feed">
          <p
            class="tg__date"
            aria-hidden="true"
          >
            {{ dateLabel }}
          </p>

          <div
            class="tg__msg tg__msg--out"
            data-step="1"
          >
            <p class="tg__text">
              {{ task }}
            </p>
            <span class="tg__meta">12:41
              <svg
                class="tg__checks"
                viewBox="0 0 18 10"
                aria-hidden="true"
              ><path
                d="M1 5.5 4.5 9 11 1.5M7 8.2 7.8 9 14.3 1.5"
                fill="none"
                stroke="currentColor"
                stroke-width="1.4"
                stroke-linecap="round"
                stroke-linejoin="round"
              /></svg>
            </span>
          </div>

          <div
            class="tg__msg tg__msg--in"
            data-step="2"
          >
            <p class="tg__text">
              <template
                v-for="(part, i) in planParts"
                :key="i"
              >
                <code
                  v-if="part.code"
                  class="tg__code"
                >{{ part.text }}</code>
                <template v-else>
                  {{ part.text }}
                </template>
              </template>
            </p>
            <span class="tg__meta">12:41</span>
          </div>

          <div
            class="tg__group"
            data-step="3"
          >
            <div class="tg__msg tg__msg--in tg__msg--card">
              <p class="tg__card-title">
                {{ approval.title }}
              </p>
              <pre class="tg__pre">{{ approval.command }}</pre>
              <span class="tg__meta">12:42</span>
            </div>
            <div class="tg__keyboard">
              <span class="tg__key tg__key--allow">{{ approval.allow }}</span>
              <span class="tg__key">{{ approval.always }}</span>
              <span class="tg__key tg__key--wide">{{ approval.deny }}</span>
            </div>
          </div>

          <div
            class="tg__msg tg__msg--in"
            data-step="4"
          >
            <p class="tg__text">
              {{ result }}
            </p>
            <span class="tg__meta">12:44</span>
          </div>
        </div>

        <div
          class="tg__input"
          aria-hidden="true"
        >
          <UIcon
            name="i-lucide-smile"
            class="tg__input-icon"
          />
          <span class="tg__placeholder">{{ inputLabel }}</span>
          <UIcon
            name="i-lucide-paperclip"
            class="tg__input-icon"
          />
          <UIcon
            name="i-lucide-mic"
            class="tg__input-icon"
          />
        </div>
      </div>
    </div>
  </section>
</template>

<style scoped>
.m-dialog {
  display: grid;
  grid-template-columns: minmax(0, 1fr) minmax(0, 1.05fr);
  gap: clamp(24pt, 4vw, 48pt);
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

/* Telegram: цвета тёмной и светлой тем клиента; второстепенный текст чуть светлее/темнее оригинала ради контраста 4,5:1 */
.tg {
  --tg-bg: #dbe4d0;
  --tg-pattern: rgb(80 120 70 / 0.12);
  --tg-head: #ffffff;
  --tg-head-text: #000000;
  --tg-muted: #66778a;
  --tg-in: #ffffff;
  --tg-out: #effdde;
  --tg-text: #000000;
  --tg-meta-in: #a0acb6;
  --tg-meta-out: #5fa857;
  --tg-link: #2481cc;
  --tg-code: #c0392b;
  --tg-code-bg: rgb(0 0 0 / 0.05);
  --tg-date: rgb(0 0 0 / 0.22);
  --tg-key: rgb(0 0 0 / 0.2);
  --tg-key-text: #ffffff;
  --tg-input: #ffffff;

  position: relative;
  display: flex;
  flex-direction: column;
  min-width: 0;
  max-width: 375pt;
  width: 100%;
  justify-self: center;
  border-radius: 16.5pt;
  overflow: hidden;
  border: 0.75pt solid var(--ui-border);
  box-shadow: 0 18pt 42pt -18pt rgb(7 13 24 / 0.35);
  font-family: -apple-system, 'SF Pro Text', 'Segoe UI', Roboto, 'Onest', sans-serif;
}

.dark .tg {
  --tg-bg: #0e1621;
  --tg-pattern: rgb(98 140 190 / 0.07);
  --tg-head: #17212b;
  --tg-head-text: #f5f5f5;
  --tg-muted: #8a9bab;
  --tg-in: #182533;
  --tg-out: #2b5278;
  --tg-text: #f5f5f5;
  --tg-meta-in: #6d7f8f;
  --tg-meta-out: #7da8d3;
  --tg-link: #6ab3f3;
  --tg-code: #6ab3f3;
  --tg-code-bg: rgb(255 255 255 / 0.06);
  --tg-date: rgb(255 255 255 / 0.12);
  --tg-key: rgb(255 255 255 / 0.1);
  --tg-key-text: #f5f5f5;
  --tg-input: #17212b;
}

.tg__head {
  display: flex;
  align-items: center;
  gap: 10.5pt;
  padding: 7.5pt 10.5pt;
  background: var(--tg-head);
  color: var(--tg-head-text);
}

.tg__head-icon {
  flex: none;
  width: 15pt;
  height: 15pt;
  color: var(--tg-muted);
}

.tg__avatar {
  flex: none;
  width: 28.5pt;
  height: 28.5pt;
  border-radius: 50%;
  object-fit: cover;
}

.tg__who {
  flex: 1;
  min-width: 0;
}

.tg__name {
  margin: 0;
  font-size: 11.25pt;
  font-weight: 600;
  line-height: 1.25;
}

.tg__status {
  margin: 0;
  font-size: 9.75pt;
  color: var(--tg-muted);
}

/* Обои: мелкий повторяющийся узор, как у фона чата Telegram */
.tg__feed {
  display: flex;
  flex-direction: column;
  gap: 4.5pt;
  padding: 10.5pt 9pt 12pt;
  background-color: var(--tg-bg);
  background-image:
    radial-gradient(circle at 25% 25%, var(--tg-pattern) 0 1.5pt, transparent 1.6pt),
    radial-gradient(circle at 75% 70%, var(--tg-pattern) 0 2.25pt, transparent 2.4pt),
    radial-gradient(circle at 60% 20%, var(--tg-pattern) 0 0.9pt, transparent 1pt);
  background-size: 33pt 33pt, 45pt 45pt, 24pt 24pt;
}

.tg__date {
  align-self: center;
  margin: 0 0 4.5pt;
  padding: 2.25pt 9pt;
  border-radius: 999pt;
  background: var(--tg-date);
  color: #ffffff;
  font-size: 9.75pt;
  font-weight: 500;
}

.tg__msg {
  position: relative;
  max-width: 84%;
  padding: 5.25pt 8.25pt 4.5pt;
  border-radius: 12pt;
  color: var(--tg-text);
  box-shadow: 0 0.75pt 1.5pt rgb(0 0 0 / 0.13);
}

/* Хвостик пузыря — у последнего сообщения в серии, как в Telegram */
.tg__msg::after {
  content: '';
  position: absolute;
  bottom: 0;
  width: 9pt;
  height: 12pt;
}

.tg__msg--out {
  align-self: flex-end;
  background: var(--tg-out);
  border-bottom-right-radius: 3pt;
  margin-right: 6pt;
}

.tg__msg--out::after {
  right: -6pt;
  background: var(--tg-out);
  clip-path: path('M0 0 C0 7 3 11 8 12 L0 12 Z');
}

.tg__msg--in {
  align-self: flex-start;
  background: var(--tg-in);
  border-bottom-left-radius: 3pt;
  margin-left: 6pt;
}

.tg__msg--in::after {
  left: -6pt;
  background: var(--tg-in);
  clip-path: path('M8 0 C8 7 5 11 0 12 L8 12 Z');
}

.tg__text {
  margin: 0;
  font-size: 11.25pt;
  line-height: 1.38;
  overflow-wrap: anywhere;
}

.tg__code {
  padding: 0 2.25pt;
  border-radius: 3pt;
  background: var(--tg-code-bg);
  color: var(--tg-code);
  font: 400 10.25pt var(--font-mono);
}

.tg__meta {
  float: right;
  display: inline-flex;
  align-items: center;
  gap: 2.25pt;
  margin: 4.5pt 0 -1.5pt 9pt;
  font-size: 8.25pt;
  line-height: 1;
  color: var(--tg-meta-in);
}

.tg__msg--out .tg__meta {
  color: var(--tg-meta-out);
}

.tg__checks {
  width: 12pt;
  height: 7pt;
}

/* Карточка подтверждения: сообщение бота с inline-кнопками; золото — только у решения владельца */
.tg__group {
  display: flex;
  flex-direction: column;
  gap: 3pt;
  align-self: flex-start;
  max-width: 90%;
  margin-left: 6pt;
}

.tg__msg--card {
  max-width: none;
  margin-left: 0;
  border-bottom-left-radius: 12pt;
}

.tg__msg--card::after {
  display: none;
}

.tg__card-title {
  margin: 0 0 4.5pt;
  font-size: 11.25pt;
  font-weight: 600;
  color: var(--m-approve-text);
}

.tg__pre {
  margin: 0;
  padding: 6pt 7.5pt;
  border-left: 2.25pt solid var(--m-approve);
  border-radius: 4.5pt;
  background: var(--tg-code-bg);
  font: 400 9.75pt/1.5 var(--font-mono);
  color: var(--tg-text);
  white-space: pre-wrap;
  overflow-wrap: anywhere;
}

.tg__keyboard {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 3pt;
}

.tg__key {
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 27pt;
  padding: 0 7.5pt;
  border-radius: 7.5pt;
  background: var(--tg-key);
  color: var(--tg-key-text);
  font-size: 10.5pt;
  font-weight: 500;
  text-align: center;
  backdrop-filter: blur(6px);
}

.tg__key--allow {
  background: var(--m-approve);
  color: var(--m-on-approve);
  font-weight: 600;
}

.tg__key--wide {
  grid-column: 1 / -1;
}

.tg__input {
  display: flex;
  align-items: center;
  gap: 10.5pt;
  padding: 9pt 12pt;
  background: var(--tg-input);
  border-top: 0.75pt solid rgb(0 0 0 / 0.08);
}

.tg__input-icon {
  flex: none;
  width: 15pt;
  height: 15pt;
  color: var(--tg-muted);
}

.tg__placeholder {
  flex: 1;
  font-size: 11.25pt;
  color: var(--tg-muted);
}

/* Сообщения появляются по очереди, когда чат попадает в экран (только с JS и без reduced motion) */
.tg.is-armed [data-step] {
  opacity: 0;
  transform: translateY(6pt);
}

.tg.is-playing [data-step] {
  animation: m-msg 420ms cubic-bezier(0.2, 0.8, 0.2, 1) both;
}
.tg.is-playing [data-step='2'] { animation-delay: 700ms; }
.tg.is-playing [data-step='3'] { animation-delay: 1400ms; }
.tg.is-playing [data-step='4'] { animation-delay: 2300ms; }

@keyframes m-msg {
  from {
    opacity: 0;
    transform: translateY(6pt);
  }
}

@media (max-width: 979px) {
  .m-dialog {
    grid-template-columns: minmax(0, 1fr);
  }
}

@media (max-width: 479px) {
  .tg__msg {
    max-width: 90%;
  }
  .tg__group {
    max-width: 94%;
  }
}
</style>
