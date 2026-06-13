<script setup>
// Komponen khusus Logo 8-Bit
</script>

<template>
  <div class="flex items-center gap-2.5 group">
    <!-- 8-Bit Gamepad Mini -->
    <svg 
      viewBox="0 0 20 14" 
      class="w-8 h-6 group-hover:scale-110 group-hover:-translate-y-0.5 transition-transform duration-200 drop-shadow-[0_0_8px_rgba(232,208,0,0.5)]" 
      shape-rendering="crispEdges" 
      xmlns="http://www.w3.org/2000/svg"
    >
      <path fill="#e8d000" d="M3 1h14v1h2v6h-1v2h-1v2h-3v1H6v-1H3v-2H2V9H1V2h2V1z" />
      <path fill="#23252b" d="M3 2h14v6h-1v2h-1v1h-2v-1H7v1H5V9H4V8H3V2z" />
      <path fill="#a8a5a0" d="M6 4h2v1h1v2H8v1H6V7H5V5h1V4z" />
      <rect x="13" y="6" width="2" height="2" fill="#e8d000" />
      <rect x="15" y="4" width="2" height="2" fill="#e04040" />
      <rect x="9" y="7" width="1" height="1" fill="#a8a5a0" />
      <rect x="11" y="7" width="1" height="1" fill="#a8a5a0" />
    </svg>
    
    <!-- Teks GAMEFY Pixelated -->
    <span class="text-game-yellow font-mono font-black tracking-[0.2em] text-lg uppercase drop-shadow-[2px_2px_0_rgba(0,0,0,1)]">
      GAMEFY
    </span>
  </div>
</template>