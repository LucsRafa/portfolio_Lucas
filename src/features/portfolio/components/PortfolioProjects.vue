<template>
  <section id="projetos">
    <div class="wrap">
      <div class="sec-head">
        <h2>Projetos</h2>
        <p>Três projetos do meu GitHub, dois deles no ar, em Java, Laravel, Vue e Next.js.</p>
      </div>

      <div class="bento">
        <article
          v-for="project in projects"
          :key="project.id"
          class="proj"
          :class="project.size"
          :style="{ '--hue': project.hue }"
        >
          <div v-if="project.image" class="cover shot">
            <img :src="project.image" :alt="project.imageAlt" width="1907" height="883" loading="lazy" />
          </div>
          <div v-else class="cover" aria-hidden="true">
            <PortfolioCover :name="project.cover" />
          </div>

          <div class="body">
            <div class="meta">
              <span class="pill"><i></i>{{ project.status }}</span>
              <span>{{ project.meta }}</span>
            </div>
            <h3>{{ project.title }}</h3>
            <p class="desc">{{ project.description }}</p>
            <ul class="facts">
              <li v-for="fact in project.facts" :key="fact">{{ fact }}</li>
            </ul>
            <div class="tags">
              <span v-for="tag in project.tags" :key="tag" class="tag">{{ tag }}</span>
            </div>
            <div class="links">
              <template v-for="link in project.links" :key="link.label">
                <span v-if="link.kind === 'private'" class="link off"><i class="pi pi-lock" aria-hidden="true"></i>{{ link.label }}</span>
                <a v-else class="link" :href="link.href" target="_blank" rel="noopener noreferrer">
                  <i :class="link.kind === 'github' ? 'pi pi-github' : 'pi pi-external-link'" aria-hidden="true"></i>{{ link.label }}
                </a>
              </template>
            </div>
          </div>
        </article>
      </div>
    </div>
  </section>
</template>

<script setup>
  import PortfolioCover from './PortfolioCover.vue'

  defineProps({
    projects: { type: Array, default: () => [] },
  })
</script>
