<script setup lang="ts">
// spec: BRIEF §8 (2026-12-05) — шапка: выпадающее меню по сайту (главная, документация, сравнение) и одна ссылка — на код Меркуриуса
// Окно списка не сжимается до ширины самого меню (≈360px): иначе правый край списка шириной 300pt обрезается
// и отступа справа не видно (замечание владельца 2026-12-10)
// Основа — AppHeader из Docus; меняются центр (меню вместо широкого поиска), ссылки справа и мобильное меню
import type { ContentNavigationItem } from '@nuxt/content'
import type { NavigationMenuItem } from '@nuxt/ui'
import { homeSections, labelsFor, MERCURIUS_REPO } from '~/data/nav'

const { forced: forcedColorMode } = useDocusColorMode()
const { isEnabled: isAssistantEnabled } = useAssistant()
const { isEnabled, locale, locales, localePath } = useDocusI18n()

const navigation = inject<Ref<ContentNavigationItem[]>>('navigation')

const home = computed(() => (localePath('/') || '/').replace(/\/$/, '') || '/')
const labels = computed(() => labelsFor(locale.value))

const sections = computed(() => homeSections(locale.value).map(s => ({
  label: s.label,
  description: s.description,
  icon: s.icon,
  to: `${home.value}#${s.id}`,
  // якорь той же страницы Nuxt UI считает активной ссылкой и подсвечивает все пункты — меню выглядело бы иначе,
  // чем «Документация»; один стиль у обоих выпадающих списков (замечание владельца 2026-12-10)
  active: false,
})))

function firstPage(item: ContentNavigationItem): string {
  return item.children?.length ? firstPage(item.children[0]!) : item.path
}

const docs = computed(() => (navigation?.value || []).map(group => ({
  label: group.title,
  description: group.children?.map(c => c.title).join(' · '),
  icon: (group.icon as string | undefined) || (group.children?.[0]?.icon as string | undefined) || 'i-lucide-book-open',
  to: firstPage(group),
})))

const menu = computed<NavigationMenuItem[]>(() => [
  { label: labels.value.product, children: sections.value },
  { label: labels.value.docs, children: docs.value },
  { label: labels.value.compare, to: localePath('/compare/agents') },
])
</script>

<template>
  <UHeader :ui="{ center: 'flex-1 hidden lg:flex justify-center' }">
    <UNavigationMenu
      :items="menu"
      variant="link"
      content-orientation="vertical"
      class="m-nav"
      :ui="{ content: 'w-[300pt]', viewport: 'shrink-0', childList: 'grid gap-1 p-2', childLinkDescription: 'text-pretty' }"
    />

    <template #left>
      <AppHeaderLeft />
    </template>

    <template #right>
      <UContentSearchButton :collapsed="true" />

      <template v-if="isAssistantEnabled">
        <LazyAssistantChat />
      </template>

      <template v-if="isEnabled && locales.length > 1">
        <ClientOnly>
          <LazyLanguageSelect />

          <template #fallback>
            <div class="h-8 w-8 animate-pulse bg-neutral-200 dark:bg-neutral-800 rounded-md" />
          </template>
        </ClientOnly>

        <USeparator
          orientation="vertical"
          class="h-8"
        />
      </template>

      <ClientOnly v-if="!forcedColorMode">
        <UColorModeButton />

        <template #fallback>
          <div class="h-8 w-8 animate-pulse bg-neutral-200 dark:bg-neutral-800 rounded-md" />
        </template>
      </ClientOnly>

      <UButton
        icon="i-simple-icons-github"
        :to="MERCURIUS_REPO"
        target="_blank"
        color="neutral"
        variant="ghost"
        aria-label="GitHub"
      />
    </template>

    <template #toggle="{ open, toggle }">
      <IconMenuToggle
        :open="open"
        class="lg:hidden"
        @click="toggle"
      />
    </template>

    <template #body>
      <p class="m-nav__caption">
        {{ labels.menu }}
      </p>
      <UNavigationMenu
        :items="sections"
        orientation="vertical"
        variant="link"
        class="mb-6"
        :ui="{ linkLabel: 'whitespace-normal' }"
      />

      <p class="m-nav__caption">
        {{ labels.docs }}
      </p>
      <AppHeaderBody />
    </template>
  </UHeader>
</template>

<style scoped>
.m-nav__caption {
  margin: 0 0 6pt;
  font-size: 9pt;
  font-weight: 600;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: var(--ui-text-muted);
}
</style>
