<script setup lang="ts">
// spec: DESIGN.md Overview — в шапке знак (крылатая сандалия) и название; Docus показывает одно из двух, поэтому своё
const appConfig = useAppConfig()
</script>

<template>
  <span class="m-logo">
    <img
      src="/logo.webp"
      alt=""
      width="28"
      height="28"
      class="m-logo__mark"
    >
    <span class="m-logo__name">{{ appConfig.header?.title || 'Mercurius' }}</span>
  </span>
</template>

<style scoped>
.m-logo {
  display: inline-flex;
  align-items: center;
  gap: 7.5pt;
}

.m-logo__mark {
  width: 21pt;
  height: 21pt;
  border-radius: 5.25pt;
}

.m-logo__name {
  font-family: var(--font-display);
  font-weight: 600;
  font-size: 12.75pt;
  letter-spacing: 0.01em;
  color: var(--ui-text-highlighted);
}
</style>

<style scoped>
/* 320–389px: справа в шапке пять кнопок — знак и название ужимаются, чтобы не было горизонтальной прокрутки */
@media (max-width: 389px) {
  .m-logo {
    gap: 4.5pt;
  }
  .m-logo__mark {
    width: 16.5pt;
    height: 16.5pt;
  }
  .m-logo__name {
    font-size: 9.75pt;
    letter-spacing: 0;
  }
}
</style>
