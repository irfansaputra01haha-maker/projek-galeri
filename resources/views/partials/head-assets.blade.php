<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,800&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
<script>
/* Terapkan tema sebelum halaman tampil agar tidak berkedip */
(function () {
  try {
    var t = localStorage.getItem('theme');
    if (t === 'dark' || (!t && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
      document.documentElement.classList.add('dark');
    }
  } catch (e) {}
})();
</script>
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
<script>
tailwind.config = {
  darkMode: 'class',
  theme: { extend: {
    fontFamily: { display: ['"Bricolage Grotesque"', 'system-ui', 'sans-serif'], sans: ['Figtree', 'system-ui', 'sans-serif'] },
    colors: { ink: '#101828', cobalt: { DEFAULT: '#2446D8', dark: '#1B36AA', soft: '#E8EDFD' }, signal: '#FFC93C', mist: '#F3F5FA' }
  } }
}
</script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
<style>html.dark{color-scheme:dark}
.dark body{background:#0b0f19;color:#e6e9f2}
.dark .bg-mist{background:#0b0f19}
.dark .bg-white{background:#151b29}
.dark .bg-white\/90{background:rgba(15,20,32,.92)}
.dark .bg-slate-50{background:#1a2133}
.dark .bg-slate-100{background:#1c2438}
.dark .bg-slate-200{background:#242c3f}
.dark .bg-ink{background:#1b2438}
.dark .bg-cobalt-soft{background:#1b2547}
.dark .text-cobalt{color:#8fa6ff}
.dark .text-slate-400{color:#7f8aa3}
.dark .text-slate-500{color:#9aa4bc}
.dark .text-slate-600{color:#b0b9cd}
.dark .text-slate-700{color:#c8cfdf}
.dark .hover\:text-ink:hover{color:#fff}
.dark .bg-signal.text-ink{color:#101828}
.dark .ring-slate-200{--tw-ring-color:#262e42}
.dark .ring-ink{--tw-ring-color:#3b4560}
.dark .border-slate-200,.dark .border-slate-300{border-color:#2a3348}
.dark .border-slate-100{border-color:#232b3d}
.dark .divide-slate-100>:not([hidden])~:not([hidden]){border-color:#232b3d}
.dark input:not([type=checkbox]):not([type=file]),.dark select,.dark textarea{background:#0f1420;color:#e6e9f2;border-color:#2a3348}
.dark .bg-green-100{background:#12301f}.dark .text-green-800{color:#86efac}
.dark .bg-red-100{background:#3a1d1d}.dark .text-red-800,.dark .text-red-600{color:#fca5a5}
.dark .hover\:bg-red-50:hover{background:#3a1d1d}
.dark .text-amber-600{color:#fbbf24}
.dark .bg-pink-50{background:#3a1a2a}
[x-cloak]{display:none!important}:focus-visible{outline:3px solid #FFC93C;outline-offset:2px}@media (prefers-reduced-motion:reduce){*{transition:none!important;animation:none!important}}</style>
