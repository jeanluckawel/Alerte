<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Liste des alertes</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center p-8">

<div class="w-full max-w-5xl bg-white shadow-lg rounded-2xl p-6">
    <h1 class="text-2xl font-bold text-gray-700 mb-6 border-b pb-3">
        📢 Liste des alertes
    </h1>

    <div class="overflow-x-auto">
        <table class="table-auto w-full border-collapse">
            <thead>
            <tr class="bg-gray-200 text-gray-700 text-left">
                <th class="px-4 py-3">#</th>
                <th class="px-4 py-3">Note</th>
                <th class="px-4 py-3">Type</th>
                <th class="px-4 py-3">Adresse</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
            @foreach($alertes as $alerte)
                @php
                    $typeColors = [
                        'info' => 'bg-blue-100 text-blue-700',
                        'warning' => 'bg-yellow-100 text-yellow-700',
                        'danger' => 'bg-red-100 text-red-700',
                    ];
                    $typeClass = $typeColors[$alerte->type] ?? 'bg-gray-100 text-gray-700';
                @endphp
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 font-medium text-gray-600">{{ $alerte->id }}</td>
                    <td class="px-4 py-3 text-gray-800">{{ $alerte->note }}</td>
                    <td class="px-4 py-3">
                                <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $typeClass }}">
                                    {{ ucfirst($alerte->type) }}
                                </span>
                    </td>
                    <td class="px-4 py-3 text-gray-600">{{ $alerte->address }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
