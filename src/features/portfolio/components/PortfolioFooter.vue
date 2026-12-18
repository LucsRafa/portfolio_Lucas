<template>
  <footer>
    <div class="wrap">
      <span>{{ footer.text }}</span>
      <a v-if="footer.email" :href="`mailto:${footer.email}`">{{ footer.email }}</a>
    </div>
  </footer>
</template>

<script setup>
  defineProps({
    footer: { type: Object, default: () => ({ text: '' }) },
  })
</script>
