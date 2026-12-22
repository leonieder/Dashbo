<!doctype html>
<html lang="de">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard – Startseite</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            ocean: {
              50: '#f0f7f9',
              100: '#e1eff3',
              200: '#c3dfeb',
              300: '#95c6db',
              400: '#5ea5c4',
              500: '#3c88a8',
              600: '#2d6d8a',
              700: '#285871',
              800: '#254a5d',
              900: '#1b3443',
              950: '#0f202b',
            }
          }
        }
      }
    }
  </script>
</head>
<body class="bg-ocean-950 text-ocean-50 antialiased min-h-screen">

  <!-- Navigation -->
  <aside class="fixed top-0 left-0 z-30 flex flex-col w-64 h-screen bg-ocean-900/95 border-r border-ocean-800/80 p-5">
    <div class="flex items-center gap-3 px-2 mb-8">
      <div class="flex items-center justify-center">
        <img src="/LogoTransparent.png" alt="Logo" class="h-12">
      </div>
      <div>
        <p class="text-xs uppercase tracking-wider text-ocean-300/80">Dashboard</p>
        <h2 class="text-lg font-semibold leading-tight text-white">Übersicht</h2>
      </div>
    </div>

    <nav class="space-y-1.5 text-sm font-medium">
      <a href="startseite.php"
         class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-ocean-700/80 text-white border border-ocean-500/30 transition">
        <span>Startseite</span>
      </a>
      <a href="verlauf.php"
         class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-ocean-200 hover:bg-ocean-800/90 hover:text-white transition">
        <span>Verlauf</span>
      </a>
      <a href="empfehlungen.php"
         class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-ocean-200 hover:bg-ocean-800/90 hover:text-white transition">
        <span>Empfehlungen</span>
      </a>
    </nav>
  </aside>

  <!-- Hauptbereich -->
  <main class="ml-64 p-6 lg:p-8 max-w-7xl">
    <header class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-2 mb-8">
      <div>
        <p class="text-xs uppercase tracking-widest text-ocean-300/80 mb-1">Startseite</p>
        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-white">
          Willkommen, <span class="text-ocean-300">USER</span>
        </h1>
      </div>
    </header>

    <!-- KPI-Karten -->
    <section aria-label="Kennzahlen" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-8">
      <div class="rounded-2xl bg-ocean-900/80 border border-ocean-800/90 p-5 shadow-lg shadow-ocean-950/40">
        <p class="text-xs font-medium uppercase tracking-wider text-ocean-300">Aktuelle Gäste</p>
        <p id="kpi-gaeste" class="text-3xl font-bold text-white mt-2">–</p>
        <p class="text-xs text-ocean-200/70 mt-2">Belegte Stellplätze / Einheiten</p>
      </div>

      <div class="rounded-2xl bg-ocean-900/80 border border-ocean-800/90 p-5 shadow-lg shadow-ocean-950/40">
        <p class="text-xs font-medium uppercase tracking-wider text-ocean-300">Aktuelle Hunde</p>
        <p id="kpi-hunde" class="text-3xl font-bold text-white mt-2">–</p>
        <p class="text-xs text-ocean-200/70 mt-2">Registrierte Vierbeiner</p>
      </div>

      <div class="rounded-2xl bg-ocean-900/80 border border-ocean-800/90 p-5 shadow-lg shadow-ocean-950/40">
        <p class="text-xs font-medium uppercase tracking-wider text-ocean-300">Ø Aufenthaltsdauer</p>
        <p class="text-3xl font-bold text-white mt-2"><span id="kpi-dauer">–</span> <span class="text-base font-normal text-ocean-300">Nächte</span></p>
        <p class="text-xs text-ocean-200/70 mt-2">Aktueller Zeitraum</p>
      </div>

      <div class="rounded-2xl bg-ocean-900/80 border border-ocean-800/90 p-5 shadow-lg shadow-ocean-950/40">
        <p class="text-xs font-medium uppercase tracking-wider text-ocean-300">Frühstücksbestellungen</p>
        <p id="kpi-fruehstueck" class="text-3xl font-bold text-white mt-2">–</p>
        <p class="text-xs text-ocean-200/70 mt-2">Für morgen vorgemerkt</p>
      </div>
    </section>

    <!-- Diagramm-Grid -->
    <section aria-label="Auswertungen" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <article class="rounded-2xl bg-ocean-900/80 border border-ocean-800/90 p-6 shadow-lg shadow-ocean-950/40">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-base font-semibold text-white">Aktuelle Gäste</h3>
          <span class="text-xs text-ocean-300/80">Verlauf</span>
        </div>
        <div id="chart-gaeste" class="h-64"></div>
      </article>

      <article class="rounded-2xl bg-ocean-900/80 border border-ocean-800/90 p-6 shadow-lg shadow-ocean-950/40">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-base font-semibold text-white">Woher kommen Ihre Kunden?</h3>
          <span class="text-xs text-ocean-300/80">Herkunft</span>
        </div>
        <div id="chart-herkunft" class="h-64"></div>
      </article>

      <article class="rounded-2xl bg-ocean-900/80 border border-ocean-800/90 p-6 shadow-lg shadow-ocean-950/40">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-base font-semibold text-white">Aktuelle Auslastung</h3>
          <span class="text-xs text-ocean-300/80">In %</span>
        </div>
        <div id="chart-auslastung" class="h-64"></div>
      </article>

      <article class="rounded-2xl bg-ocean-900/80 border border-ocean-800/90 p-6 shadow-lg shadow-ocean-950/40">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-base font-semibold text-white">An- und Abreisen</h3>
          <span class="text-xs text-ocean-300/80">Tagesübersicht</span>
        </div>
        <div id="chart-anabreise" class="h-64"></div>
      </article>
    </section>
  </main>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      if (typeof ApexCharts === 'undefined') {
        console.error('ApexCharts wurde nicht geladen.');
        return;
      }

      const commonTheme = { mode: 'dark' };

      new ApexCharts(document.querySelector('#chart-gaeste'), {
        theme: commonTheme,
        chart: { type: 'area', height: 250, background: 'transparent', toolbar: { show: false } },
        series: [{ name: 'Gäste', data: [24, 31, 29, 38, 45, 42, 50] }],
        xaxis: { categories: ['Mo', 'Di', 'Mi', 'Do', 'Fr', 'Sa', 'So'] },
        colors: ['#5ea5c4'],
        stroke: { curve: 'smooth', width: 2 }
      }).render();

      new ApexCharts(document.querySelector('#chart-herkunft'), {
        theme: commonTheme,
        chart: { type: 'donut', height: 250, background: 'transparent' },
        series: [45, 25, 18, 12],
        labels: ['Deutschland', 'Österreich', 'Schweiz', 'Sonstige'],
        colors: ['#5ea5c4', '#3c88a8', '#95c6db', '#254a5d']
      }).render();

      new ApexCharts(document.querySelector('#chart-auslastung'), {
        theme: commonTheme,
        chart: { type: 'radialBar', height: 250, background: 'transparent' },
        series: [78],
        labels: ['Auslastung'],
        colors: ['#5ea5c4']
      }).render();

      new ApexCharts(document.querySelector('#chart-anabreise'), {
        theme: commonTheme,
        chart: { type: 'bar', height: 250, background: 'transparent', toolbar: { show: false } },
        series: [
          { name: 'Anreisen', data: [6, 4, 8, 12, 15, 9] },
          { name: 'Abreisen', data: [3, 5, 4, 7, 10, 14] }
        ],
        xaxis: { categories: ['Mo', 'Di', 'Mi', 'Do', 'Fr', 'Sa'] },
        colors: ['#5ea5c4', '#95c6db']
      }).render();
    });
  </script>
</body>
</html>