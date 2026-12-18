<template>
  <section id="toolkit">
    <div class="wrap">
      <div class="sec-head">
        <h2>Competências e stack</h2>
        <p>Tecnologias que usei nos projetos acima e no trabalho, e a distribuição do meu dia a dia.</p>
      </div>

      <div v-if="skills.length" class="skills">
        <div v-for="group in skills" :key="group.title">
          <h3>{{ group.title }}</h3>
          <p>{{ group.description }}</p>
          <div class="tags">
            <span v-for="item in group.items" :key="item" class="tag">{{ item }}</span>
          </div>
        </div>
      </div>

      <div class="stack" role="img" :aria-label="summary">
        <b v-for="tech in technologies" :key="tech.label" :style="{ flex: tech.value, background: tech.color }"></b>
      </div>
      <ul class="tech">
        <li v-for="tech in technologies" :key="tech.label" :style="{ '--c': tech.color }">
          <i></i><strong>{{ tech.label }}</strong><span class="pct">{{ tech.value }}%</span>
          <span class="d">{{ tech.description }}</span>
        </li>
      </ul>
    </div>
  </section>

  <section id="dia-a-dia">
    <div class="wrap">
      <div class="sec-head"><h2>No dia a dia</h2></div>
      <ul class="daily">
        <li v-for="item in activities" :key="item">{{ item }}</li>
      </ul>
    </div>
  </section>
</template>

<script setup>
  import { computed } from 'vue'

  const props = defineProps({
    technologies: { type: Array, default: () => [] },
    skills: { type: Array, default: () => [] },
    activities: { type: Array, default: () => [] },
  })

  const summary = computed(
    () => 'Distribuição: ' + props.technologies.map((t) => `${t.label} ${t.value}%`).join(', ')
  )
</script>
