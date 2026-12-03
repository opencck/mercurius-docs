<script setup lang="ts">
// spec: BRIEF §7 (SEO) — разметка schema.org для главной: открытое ПО (SoftwareApplication) с лицензией MIT и ценой 0
const props = defineProps<{
  name: string
  description: string
  url: string
}>()

useSchemaOrg([
  defineSoftwareApp({
    name: props.name,
    description: props.description,
    url: props.url,
    applicationCategory: 'DeveloperApplication',
    operatingSystem: 'Linux, Docker Compose',
    license: 'https://opensource.org/licenses/MIT',
    codeRepository: 'https://github.com/opencck/mercurius',
    image: '/logo.webp',
    offers: { price: 0, priceCurrency: 'USD' },
  }),
])
</script>

<template>
  <span hidden />
</template>
