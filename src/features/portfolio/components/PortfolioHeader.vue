<template>
  <header class="top">
    <div class="wrap">
      <a class="brand" href="#topo">
        <span class="brand-mark" aria-hidden="true">LL</span>{{ logo }}
      </a>
      <nav class="nav" aria-label="Principal">
        <a
          v-for="item in navigation"
          :key="item.label"
          :href="item.href"
          :target="item.external && !item.href.startsWith('mailto:') ? '_blank' : undefined"
          :rel="item.external ? 'noopener noreferrer' : undefined"
          :aria-label="item.label"
        >
          <i :class="item.icon" aria-hidden="true"></i>
          <span class="label">{{ item.label }}</span>
        </a>
        <button class="icon-btn" type="button" aria-label="Alternar tema" :title="isDark ? 'Tema claro' : 'Tema escuro'" @click="onToggleTheme">
          <i :class="['pi', isDark ? 'pi-sun' : 'pi-moon']" aria-hidden="true"></i>
        </button>
      </nav>
    </div>
  </header>
</template>

<script setup>
  import { ref, onMounted } from 'vue'
  import { toggleTheme } from '@/shared/styles/theme/themeManager.js'

  defineProps({
    logo: { type: String, default: '' },
    navigation: { type: Array, default: () => [] },
  })

  const isDark = ref(false)

  onMounted(() => {
    isDark.value = document.documentElement.classList.contains('dark')
  })

  function onToggleTheme() {
    toggleTheme()
    isDark.value = document.documentElement.classList.contains('dark')
  }
</script>
