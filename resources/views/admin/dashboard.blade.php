<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Super Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .sidebar-link.active {
            background-color: #1e293b;
            border-left: 4px solid #3b82f6;
            color: white;
        }
    </style>
</head>
<body class="bg-slate-900 text-gray-200 font-sans min-h-screen flex">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-slate-950 border-r border-slate-800 flex flex-col fixed h-full z-10">
        <div class="h-20 flex items-center justify-center border-b border-slate-800">
            <h1 class="text-xl font-extrabold text-white tracking-wider">🚗 expert auto</h1>
        </div>

        <nav class="flex-1 py-6 space-y-2">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-6 py-3 text-gray-400 hover:text-white hover:bg-slate-800 transition {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                Dashboard
            </a>
            
            <a href="{{ route('admin.reservations') }}" class="flex items-center gap-3 px-6 py-3 text-gray-400 hover:text-white hover:bg-slate-800 transition {{ request()->routeIs('admin.reservations') ? 'active' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                Réservations
            </a>

            <a href="{{ route('admin.visiteurs') }}" class="flex items-center gap-3 px-6 py-3 text-gray-400 hover:text-white hover:bg-slate-800 transition {{ request()->routeIs('admin.visiteurs') ? 'active' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                Visiteurs du Site
            </a>

            <a href="{{ route('admin.whatsapp') }}" class="flex items-center gap-3 px-6 py-3 text-gray-400 hover:text-white hover:bg-slate-800 transition {{ request()->routeIs('admin.whatsapp') ? 'active' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                Visiteurs WhatsApp
            </a>

            <a href="#admins" class="flex items-center gap-3 px-6 py-3 text-gray-400 hover:text-white hover:bg-slate-800 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                Gérer les Admins
            </a>
        </nav>

        <div class="p-4 border-t border-slate-800">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 bg-red-600 hover:bg-red-500 text-white font-bold py-3 rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Déconnexion
                </button>
            </form>
        </div>
    </aside>

    <!-- CONTENU PRINCIPAL -->
    <main class="ml-64 flex-1 p-8">
        
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-white">Tableau de bord</h1>
                <p class="text-gray-400 mt-1">Bienvenue, <span class="text-blue-400 font-semibold">{{ Auth::user()->name }}</span></p>
            </div>
            <div class="text-sm text-gray-400 bg-slate-800 px-4 py-2 rounded-lg border border-slate-700">
                Rôle : <span class="text-purple-400 font-bold uppercase">{{ Auth::user()->role }}</span>
            </div>
        </div>

        <!-- Cartes de statistiques (4 cartes maintenant) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Réservations -->
            <div class="bg-slate-800 p-6 rounded-2xl shadow-lg border border-slate-700 relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-24 h-24 bg-blue-500/10 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
                <p class="text-gray-400 text-sm font-semibold uppercase tracking-wider relative z-10">Réservations</p>
                <p class="text-4xl font-extrabold text-white mt-2 relative z-10">{{ $totalReservations }}</p>
                <a href="{{ route('admin.reservations') }}" class="inline-block text-blue-400 text-sm font-bold hover:text-blue-300 mt-4 relative z-10">Voir la liste &rarr;</a>
            </div>

            <!-- Visiteurs du Site (NOUVEAU) -->
            <div class="bg-slate-800 p-6 rounded-2xl shadow-lg border border-slate-700 relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-24 h-24 bg-orange-500/10 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
                <p class="text-gray-400 text-sm font-semibold uppercase tracking-wider relative z-10">Visiteurs (24h)</p>
                <p class="text-4xl font-extrabold text-white mt-2 relative z-10">{{ $visiteurs24h }}</p>
                <a href="{{ route('admin.visiteurs') }}" class="inline-block text-orange-400 text-sm font-bold hover:text-orange-300 mt-4 relative z-10">Voir la liste &rarr;</a>
            </div>

            <!-- WhatsApp -->
            <div class="bg-slate-800 p-6 rounded-2xl shadow-lg border border-slate-700 relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-24 h-24 bg-green-500/10 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
                <p class="text-gray-400 text-sm font-semibold uppercase tracking-wider relative z-10">Clics WhatsApp</p>
                <p class="text-4xl font-extrabold text-white mt-2 relative z-10">{{ $totalWhatsapp }}</p>
                <a href="{{ route('admin.whatsapp') }}" class="inline-block text-green-400 text-sm font-bold hover:text-green-300 mt-4 relative z-10">Voir l'historique &rarr;</a>
            </div>

            <!-- Admins -->
            <div class="bg-slate-800 p-6 rounded-2xl shadow-lg border border-slate-700 relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-24 h-24 bg-purple-500/10 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
                <p class="text-gray-400 text-sm font-semibold uppercase tracking-wider relative z-10">Admins</p>
                <p class="text-4xl font-extrabold text-white mt-2 relative z-10">{{ $totalAdmins }}</p>
                <a href="#admins" class="inline-block text-purple-400 text-sm font-bold hover:text-purple-300 mt-4 relative z-10">Gérer les admins &rarr;</a>
            </div>
        </div>

        <!-- Formulaire de création d'admin -->
        <div id="admins" class="bg-slate-800 rounded-2xl shadow-xl p-8 border border-slate-700 mb-8">
            <h2 class="text-xl font-bold text-white mb-6 flex items-center gap-2">
                <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                Créer un nouvel Admin
            </h2>
            <form action="{{ route('admin.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                @csrf
                <input type="text" name="name" placeholder="Nom complet" required class="p-3 bg-slate-900 border border-slate-700 rounded-lg text-white placeholder-gray-500 focus:ring-2 focus:ring-blue-500 outline-none">
                <input type="email" name="email" placeholder="Email" required class="p-3 bg-slate-900 border border-slate-700 rounded-lg text-white placeholder-gray-500 focus:ring-2 focus:ring-blue-500 outline-none">
                <input type="password" name="password" placeholder="Mot de passe" required class="p-3 bg-slate-900 border border-slate-700 rounded-lg text-white placeholder-gray-500 focus:ring-2 focus:ring-blue-500 outline-none">
                <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-bold py-3 rounded-lg transition">Créer</button>
            </form>
        </div>

        <!-- Tableau des derniers visiteurs WhatsApp -->
        <div class="bg-slate-800 rounded-2xl shadow-xl p-8 border border-slate-700">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-white">Derniers visiteurs (WhatsApp)</h2>
                <a href="{{ route('admin.whatsapp') }}" class="text-sm font-bold text-blue-400 hover:text-blue-300">Tout voir &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-700">
                            <th class="p-3 text-gray-400 font-semibold uppercase text-xs">Date</th>
                            <th class="p-3 text-gray-400 font-semibold uppercase text-xs">Page</th>
                            <th class="p-3 text-gray-400 font-semibold uppercase text-xs">Pack</th>
                            <th class="p-3 text-gray-400 font-semibold uppercase text-xs">IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($whatsappClicks as $click)
                            <tr class="border-b border-slate-700 hover:bg-slate-700/50 transition">
                                <td class="p-3 text-sm text-gray-300">{{ $click->created_at->format('d/m/Y H:i') }}</td>
                                <td class="p-3 text-sm text-gray-300">{{ $click->page ?? 'Inconnue' }}</td>
                                <td class="p-3 text-sm text-gray-300">{{ $click->pack ?? 'Inconnu' }}</td>
                                <td class="p-3 text-sm text-gray-300">{{ $click->ip_address ?? 'Inconnue' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-6 text-center text-gray-500 italic">Aucun visiteur pour le moment.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</body>
</html>