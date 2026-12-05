<script setup lang="ts">
// spec: BRIEF §8 (2026-12-05) — в подвале одна ссылка: на код Меркуриуса
import { MERCURIUS_REPO } from '~/data/nav'

const { forced: forcedColorMode } = useDocusColorMode()
</script>

<template>
  <UButton
    icon="i-simple-icons-github"
    :to="MERCURIUS_REPO"
    target="_blank"
    size="sm"
    color="neutral"
    variant="ghost"
    aria-label="GitHub"
  />
  <UColorModeButton v-if="!forcedColorMode" />
</template>
