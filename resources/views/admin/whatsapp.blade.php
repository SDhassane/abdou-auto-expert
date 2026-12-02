<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Historique WhatsApp</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8 font-sans">
    <div class="max-w-6xl mx-auto bg-white rounded-2xl shadow-xl p-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-slate-800">Historique des Clics WhatsApp</h1>
            <a href="{{ route('admin.dashboard') }}" class="text-blue-600 font-bold hover:underline">&larr; Retour au dashboard</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 bg-slate-50">
                        <th class="p-3 text-gray-600 font-semibold">Date</th>
                        <th class="p-3 text-gray-600 font-semibold">Page</th>
                        <th class="p-3 text-gray-600 font-semibold">Pack</th>
                        <th class="p-3 text-gray-600 font-semibold">IP</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($whatsappClicks as $click)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3 text-sm">{{ $click->created_at->format('d/m/Y H:i') }}</td>
                            <td class="p-3 text-sm">{{ $click->page ?? 'Inconnue' }}</td>
                            <td class="p-3 text-sm">{{ $click->pack ?? 'Inconnu' }}</td>
                            <td class="p-3 text-sm">{{ $click->ip_address ?? 'Inconnue' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-3 text-center text-gray-500 italic">Aucun clic WhatsApp pour le moment.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>