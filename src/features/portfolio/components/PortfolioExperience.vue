<template>
  <section id="experiencia">
    <div class="wrap">
      <div class="sec-head">
        <h2>Experiência e outros projetos</h2>
        <p>Sistemas em que atuei no trabalho e projetos anteriores.</p>
      </div>
      <div class="rows">
        <article v-for="item in items" :key="item.title" class="row">
          <div class="when">{{ item.when }}</div>
          <div>
            <h3>{{ item.title }}</h3>
            <p>{{ item.description }}</p>
            <div class="tags">
              <span v-for="tag in item.tags" :key="tag" class="tag">{{ tag }}</span>
            </div>
          </div>
          <div class="links">
            <a
              v-for="link in item.links"
              :key="link.label"
              class="link"
              :href="link.href"
              target="_blank"
              rel="noopener noreferrer"
            >
              <i :class="link.kind === 'github' ? 'pi pi-github' : 'pi pi-external-link'" aria-hidden="true"></i>{{ link.label }}
            </a>
          </div>
        </article>
      </div>
    </div>
  </section>
</template>

<script setup>
  defineProps({
    items: { type: Array, default: () => [] },
  })
</script>
