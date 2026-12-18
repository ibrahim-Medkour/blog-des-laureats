<!DOCTYPE html>

<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculatrice de somme</title>

    
    @vite(['resources/css/app.css', 'resources/js/app.js'])


</head>

<body class="min-h-screen bg-slate-100 flex items-center justify-center p-6">


    <main class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">

        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-slate-800">
                Calculatrice de somme
            </h1>

            <p class="text-slate-500 mt-2">
                Calculer la somme de deux nombres
            </p>
        </div>

        <div class="space-y-4">

            <div class="bg-blue-50 rounded-xl p-4">
                <p class="text-sm text-blue-600 font-medium">Valeur de X</p>
                <p class="text-2xl font-bold text-slate-800">{{ $x }}</p>
            </div>

            <div class="bg-blue-50 rounded-xl p-4">
                <p class="text-sm text-blue-600 font-medium">Valeur de Y</p>
                <p class="text-2xl font-bold text-slate-800">{{ $y }}</p>
            </div>

            <div class="bg-green-50 border border-green-200 rounded-xl p-5 text-center">
                <p class="text-sm text-green-700 font-medium">
                    Résultat de la somme
                </p>

                <p class="text-4xl font-bold text-green-700 mt-2">
                    {{ $somme }}
                </p>
            </div>

        </div>

    </main>


</body>

</html>