<template>
  <svg viewBox="0 0 640 280" preserveAspectRatio="xMidYMid slice" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <!-- NFC / QR: placa de acrílico apontando para um destino -->
    <template v-if="name === 'nfc'">
      <rect x="70" y="44" width="170" height="192" rx="22" fill="currentColor" fill-opacity=".1" />
      <rect x="86" y="60" width="138" height="138" rx="12" stroke-opacity=".35" />
      <g fill="currentColor" stroke="none">
        <rect x="100" y="74" width="30" height="30" rx="4" /><rect x="180" y="74" width="30" height="30" rx="4" /><rect x="100" y="154" width="30" height="30" rx="4" />
        <rect x="144" y="74" width="10" height="10" /><rect x="160" y="90" width="10" height="10" /><rect x="144" y="106" width="10" height="10" /><rect x="176" y="122" width="10" height="10" /><rect x="144" y="138" width="10" height="10" /><rect x="190" y="146" width="10" height="10" /><rect x="160" y="162" width="10" height="10" /><rect x="190" y="170" width="10" height="10" /><rect x="104" y="122" width="10" height="10" />
      </g>
      <path d="M130 218c10-8 20-8 30 0M118 212c18-16 42-16 60 0" stroke-opacity=".8" transform="translate(12 0)" />
      <path d="M240 140h110" stroke-dasharray="3 9" stroke-width="3" />
      <path d="m340 130 12 10-12 10" />
      <rect x="372" y="104" width="196" height="72" rx="16" fill="currentColor" fill-opacity=".1" />
      <rect x="392" y="124" width="92" height="9" rx="4.5" fill="currentColor" stroke="none" fill-opacity=".7" />
      <rect x="392" y="146" width="140" height="9" rx="4.5" fill="currentColor" stroke="none" fill-opacity=".3" />
      <circle cx="540" cy="128" r="8" fill="currentColor" stroke="none" />
      <text x="372" y="208" font-family="JetBrains Mono, monospace" font-size="15" fill="currentColor" stroke="none" opacity=".85">/t/{codigo} → 302</text>
    </template>
    <!-- Fluxo de aprovação em etapas -->
    <template v-else-if="name === 'flow'">
      <path d="M96 140h448" stroke-opacity=".4" stroke-dasharray="2 8" stroke-width="3" />
      <path d="M96 140h272" stroke-width="3" />
      <g fill="var(--surface)">
        <circle cx="96" cy="140" r="22" /><circle cx="212" cy="140" r="22" /><circle cx="328" cy="140" r="22" />
      </g>
      <circle cx="444" cy="140" r="22" fill="var(--surface)" stroke-opacity=".5" />
      <circle cx="544" cy="140" r="22" fill="var(--surface)" stroke-opacity=".5" />
      <g fill="currentColor" stroke="none"><circle cx="96" cy="140" r="9" /><circle cx="212" cy="140" r="9" /><circle cx="328" cy="140" r="9" /></g>
      <path d="m533 140 8 8 14-17" stroke-opacity=".7" />
      <rect x="74" y="72" width="120" height="30" rx="15" fill="currentColor" fill-opacity=".14" stroke="none" />
      <rect x="74" y="188" width="200" height="12" rx="6" fill="currentColor" fill-opacity=".25" stroke="none" />
      <rect x="74" y="212" width="140" height="12" rx="6" fill="currentColor" fill-opacity=".14" stroke="none" />
    </template>
    <!-- Evolução de treinos -->
    <template v-else>
      <g fill="currentColor" stroke="none">
        <rect x="90" y="150" width="52" height="80" rx="10" fill-opacity=".25" />
        <rect x="164" y="124" width="52" height="106" rx="10" fill-opacity=".35" />
        <rect x="238" y="138" width="52" height="92" rx="10" fill-opacity=".3" />
        <rect x="312" y="100" width="52" height="130" rx="10" fill-opacity=".5" />
        <rect x="386" y="76" width="52" height="154" rx="10" fill-opacity=".7" />
        <rect x="460" y="46" width="52" height="184" rx="10" />
      </g>
      <path d="M80 244h444" stroke-opacity=".4" />
    </template>
  </svg>
</template>

<script setup>
  defineProps({
    name: { type: String, default: 'bars' },
  })
</script>
