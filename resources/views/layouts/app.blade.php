<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AGesP - CCI-BF</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-800 text-white p-4 shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">AGesP | CCI-BF</h1>
            <div class="space-x-4">
                <a href="/candidats" class="hover:underline">Candidats</a>
                <a href="#" class="hover:underline">Inscriptions</a>
                <a href="#" class="hover:underline">Sessions</a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto mt-10 p-6 bg-white shadow-md rounded-lg">
        {{ $slot }}
    </main>
</body>
</html>