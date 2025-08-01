<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>جميع البطاقات</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-6 font-sans">
    <h1 class="text-2xl font-bold text-blue-700 mb-4">📋 جدول  رقم pincode & serialcode  </h1>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto shadow rounded bg-white">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-blue-100">
                <tr>
                    <th class="px-4 py-2 text-right">#</th>
                    <th class="px-4 py-2 text-right">PIN</th>
                    <th class="px-4 py-2 text-right">Serial</th>
                    <th class="px-4 py-2 text-right">مێژووا داخلکرنێ </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($cards as $card)
                <tr>
                    <td class="px-4 py-2">{{ $loop->iteration }}</td>
                    <td class="px-4 py-2 font-mono">{{ $card->pin }}</td>
                    <td class="px-4 py-2 font-mono">{{ $card->serial }}</td>
                    <td class="px-4 py-2">{{ $card->created_at->format('Y-m-d H:i') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <form method="GET" action="/export" class="mt-6">
        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white py-2 px-6 rounded-lg shadow">
            💾 داگرتن ئێکسل  Excel
        </button>
    </form>
</body>
</html>
