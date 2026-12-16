<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        poke: {
                            red: '#EE1515',
                            darkred: '#CC0000',
                            yellow: '#FFCB05',
                            blue: '#3B4CCA',
                            navy: '#1F2A6B',
                            ink: '#222224'
                        }
                    }
                }
            }
        };
    </script>
</head>
<body class="min-h-screen bg-slate-100 font-sans text-poke-ink">

    <header class="border-b-8 border-poke-ink bg-poke-red text-white shadow-lg">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-3 px-4 py-6 sm:flex-row sm:px-6">
            <div class="flex items-center gap-4">
                <span class="relative inline-block h-12 w-12 shrink-0 rounded-full border-4 border-poke-ink"
                      style="background: linear-gradient(to bottom, #ffffff 0 46%, #222224 46% 54%, #ffffff 54% 100%);">
                    <span class="absolute left-1/2 top-1/2 h-4 w-4 -translate-x-1/2 -translate-y-1/2 rounded-full border-4 border-poke-ink bg-white"></span>
                </span>
                <div>
                    <h1 class="text-3xl font-extrabold tracking-tight"><?= htmlspecialchars($shopName) ?></h1>
                    <p class="text-sm font-medium text-poke-yellow"><?= htmlspecialchars($shopTagline) ?></p>
                </div>
            </div>
            <nav class="flex gap-6 text-sm font-semibold">
                <a href="#summary" class="hover:text-poke-yellow">Summary</a>
                <a href="#catalog" class="hover:text-poke-yellow">Catalog</a>
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
