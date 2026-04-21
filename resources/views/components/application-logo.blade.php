<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" width="40" height="40" fill="currentColor" class="text-primary">
  <!-- Livre ouvert -->
  <path d="M2 12 L32 28 L62 12 L62 48 L32 64 L2 48 Z" fill="#4a90e2" />
  <path d="M32 28 L32 64" stroke="#fff" stroke-width="2" />

  <!-- Chapeau de diplômé -->
  <polygon points="32,4 44,12 20,12" fill="#333" />
  <rect x="26" y="12" width="12" height="4" fill="#333" />
  <line x1="44" y1="12" x2="52" y2="16" stroke="#333" stroke-width="2" />
</svg>
<div class="logo-wrapper">
    <!-- Ton SVG ici -->
    <svg>...</svg>

    <!-- Contenu inséré via le slot -->
    {{ $slot }}
</div>
