<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Verlauf</title>
  <script src="https://cdn.tailwindcss.com"></script>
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
            },
            slate: {
              850: '#15202b',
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
        <img src="/public/LogoTransparent.png" alt="Logo" class="h-12 ">
      </div>
      <div>
        <p class="text-xs uppercase tracking-wider text-ocean-300/80">Dashboard</p>
        <h2 class="text-lg font-semibold leading-tight text-white">Übersicht</h2>
      </div>
    </div>

    <nav class="space-y-1.5 text-sm font-medium">
      <a href="startseite.php"
         class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-ocean-200 hover:bg-ocean-800/90 hover:text-white transition">
        <span>Startseite</span>
      </a>
      <a href="verlauf.php"
         class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-ocean-700/80 text-white border border-ocean-500/30 transition">
        <span>Verlauf</span>
      </a>
      <a href="empfehlungen.php"
         class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-ocean-200 hover:bg-ocean-800/90 hover:text-white transition">
        <span>Empfehlungen</span>
      </a>
    </nav>

    <div class="mt-auto pt-4 border-t border-ocean-800/80 text-xs text-ocean-300/70">
      Status: Live-Ansicht
    </div>
  </aside>

  <!-- Hauptbereich -->
  <main class="ml-64 p-6 lg:p-8 max-w-7xl">
    <!-- Kopfzeile -->
    <header class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-2 mb-8">
      <div>
        <p class="text-xs uppercase tracking-widest text-ocean-300/80 mb-1">Auswertung</p>
        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-white">
          Ihr Verlauf
        </h1>
      </div>
      <div class="text-xs text-ocean-200/80 bg-ocean-900/80 border border-ocean-800 px-3 py-1.5 rounded-lg self-start sm:self-auto">
        Zeitraum filtern
      </div>
    </header>

    <!-- Filter-Karte -->
    <section aria-label="Zeitraumfilter" class="rounded-2xl bg-ocean-900/80 border border-ocean-800/90 p-6 shadow-lg shadow-ocean-950/40 mb-6">
      <form action="" method="post" class="flex flex-col md:flex-row md:items-end gap-4">
        <div class="flex-1">
          <label for="startdatum" class="block text-xs font-medium uppercase tracking-wider text-ocean-300 mb-2">
            Startdatum
          </label>
          <input type="date" id="startdatum" name="startdatum"
                 class="w-full rounded-xl bg-ocean-950/80 border border-ocean-700/80 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-ocean-400 focus:ring-2 focus:ring-ocean-500/30 transition">
        </div>

        <div class="flex-1">
          <label for="enddatum" class="block text-xs font-medium uppercase tracking-wider text-ocean-300 mb-2">
            Enddatum
          </label>
          <input type="date" id="enddatum" name="enddatum"
                 class="w-full rounded-xl bg-ocean-950/80 border border-ocean-700/80 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-ocean-400 focus:ring-2 focus:ring-ocean-500/30 transition">
        </div>

        <div class="flex gap-2">
          <button type="submit"
                  class="rounded-xl bg-ocean-500 hover:bg-ocean-400 text-ocean-950 font-semibold px-5 py-2.5 text-sm transition cursor-pointer">
            Filtern
          </button>
          <a href="verlauf.php"
             class="rounded-xl bg-ocean-800/80 hover:bg-ocean-700 text-ocean-100 font-medium px-4 py-2.5 text-sm border border-ocean-700 transition">
            Zurücksetzen
          </a>
        </div>
      </form>
    </section>

    <!-- Ergebnis- / Diagrammbereich -->
    <section aria-label="Verlaufsdaten" class="rounded-2xl bg-ocean-900/80 border border-ocean-800/90 p-6 shadow-lg shadow-ocean-950/40">
      <div class="flex items-center justify-between mb-4">
        <h2 class="text-base font-semibold text-white">Verlaufsübersicht</h2>
        <span class="text-xs text-ocean-300/80">Diagramm / Tabelle</span>
      </div>
      <div class="h-72 rounded-xl bg-ocean-950/60 border border-dashed border-ocean-700/70 flex items-center justify-center text-sm text-ocean-300/70">
        Hier Verlauf-Diagramm oder Tabelle einfügen
      </div>
    </section>
  </main>

</body>
</html>