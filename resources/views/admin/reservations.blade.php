<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Réservations</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8 font-sans">
    <div class="max-w-6xl mx-auto bg-white rounded-2xl shadow-xl p-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-slate-800">Liste des Réservations</h1>
            <a href="{{ route('admin.dashboard') }}" class="text-blue-600 font-bold hover:underline">&larr; Retour au dashboard</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 bg-slate-50">
                        <th class="p-3 text-gray-600 font-semibold">Nom</th>
                        <th class="p-3 text-gray-600 font-semibold">Téléphone</th>
                        <th class="p-3 text-gray-600 font-semibold">Ville</th>
                        <th class="p-3 text-gray-600 font-semibold">Voiture</th>
                        <th class="p-3 text-gray-600 font-semibold">Pack</th>
                        <th class="p-3 text-gray-600 font-semibold">Date</th>
                        <!-- 👇 Nouvelle colonne Total -->
                        <th class="p-3 text-gray-600 font-semibold">Total</th>
                        <th class="p-3 text-gray-600 font-semibold">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reservations as $res)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3 text-sm font-semibold">{{ $res->nom }}</td>
                            <td class="p-3 text-sm">{{ $res->telephone }}</td>
                            <td class="p-3 text-sm">{{ $res->ville }}</td>
                            <td class="p-3 text-sm">{{ $res->voiture }}</td>
                            <td class="p-3 text-sm">{{ $res->pack_id }}</td>
                            <td class="p-3 text-sm">{{ $res->date_souhaitee ?? 'Non spécifiée' }}</td>
                            <!-- 👇 Nouvelle cellule Total -->
                            <td class="p-3 text-sm font-bold text-green-600">{{ $res->total ?? 0 }} DH</td>
                            <td class="p-3 text-sm">
                                <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs font-bold">{{ $res->statut }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <!-- 👇 J'ai passé le colspan de 7 à 8 car on a ajouté une colonne -->
                            <td colspan="8" class="p-3 text-center text-gray-500 italic">Aucune réservation pour le moment.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>