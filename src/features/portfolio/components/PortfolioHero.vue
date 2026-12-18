<template>
  <div class="hero">
    <div class="wrap">
      <div>
        <h1 class="rise" style="--i: 0">
          {{ hero.greeting }} <span>{{ hero.title }}</span>
        </h1>
        <p v-if="hero.role" class="role rise" style="--i: 1">{{ hero.role }}</p>
        <p
          v-for="(paragraph, index) in hero.description || []"
          :key="index"
          class="bio rise"
          :style="{ '--i': 2 + index }"
        >
          {{ paragraph }}
        </p>
        <div class="cta rise" style="--i: 4">
          <a class="btn primary" href="#projetos"><i class="pi pi-arrow-down" aria-hidden="true"></i>Ver projetos</a>
          <a
            v-for="item in hero.social?.filter((s) => s.label !== 'Email') || []"
            :key="item.label"
            class="btn"
            :href="item.href"
            target="_blank"
            rel="noopener noreferrer"
          >
            <i :class="item.icon" aria-hidden="true"></i>{{ item.label }}
          </a>
        </div>
      </div>
      <div class="portrait rise" style="--i: 2">
        <img :src="hero.avatar?.src" :alt="hero.avatar?.alt" width="400" height="400" />
      </div>
    </div>
  </div>
</template>

<script setup>
  defineProps({
    hero: { type: Object, default: () => ({}) },
  })
</script>
