
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">

    <h1 class="text-2xl font-bold mb-6">
        Statistiques des visiteurs
    </h1>

    <div class="bg-white rounded-lg shadow overflow-x-auto">

        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 border">#</th>
                    <th class="p-3 border">Adresse IP</th>
                    <th class="p-3 border">Navigateur</th>
                    <th class="p-3 border">Page visitée</th>
                    <th class="p-3 border">Date</th>
                </tr>
            </thead>

            <tbody>
                @forelse($visiteurs as $visiteur)
                    <tr class="hover:bg-gray-50">
                        <td class="p-3 border">
                            {{ $visiteur->id }}
                        </td>

                        <td class="p-3 border">
                            {{ $visiteur->ip_address }}
                        </td>

                        <td class="p-3 border">
                            {{ $visiteur->user_agent }}
                        </td>

                        <td class="p-3 border">
                            {{ $visiteur->page }}
                        </td>

                        <td class="p-3 border">
                            {{ $visiteur->created_at->format('d/m/Y H:i') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-4 text-center">
                            Aucun visiteur enregistré.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>
@endsection
