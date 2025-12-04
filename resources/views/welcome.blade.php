<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | Test Application</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-slate-950 text-gray-200">

    <!-- Navbar -->
    <nav class="bg-slate-900/80 backdrop-blur shadow-sm border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-emerald-400">TestApp</h1>

            <div class="space-x-6">
                <a href="#" class="text-gray-300 hover:text-emerald-400 transition">Home</a>
                <a href="#" class="text-gray-300 hover:text-emerald-400 transition">Features</a>
                <a href="#" class="text-gray-300 hover:text-emerald-400 transition">Contact</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative py-28 bg-gradient-to-br from-slate-900 to-slate-800">
        <div class="absolute inset-0 bg-[url('https://www.toptal.com/designers/subtlepatterns/uploads/dot-grid.png')] opacity-10"></div>

        <div class="max-w-4xl mx-auto text-center px-6 relative z-10">
            <h2 class="text-5xl font-extrabold mb-6 text-emerald-400 drop-shadow-lg">
                Welcome to the Test Application
            </h2>

            <p class="text-lg text-gray-300 mb-8 leading-relaxed max-w-2xl mx-auto">
                This application is built for testing and experimentation only.
                Feel free to explore the UI, try out different components, and learn without limitations.
            </p>

            <a href="#"
               class="inline-block bg-emerald-500 hover:bg-emerald-600 text-gray-900 
               px-8 py-3 rounded-lg font-semibold shadow-xl transition">
                Get Started
            </a>
        </div>
    </section>

    <!-- Info Section -->
    <section class="py-20 bg-slate-950">
        <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-3 gap-10">

            <div class="bg-slate-900 p-6 rounded-xl shadow-lg border border-slate-800 hover:border-emerald-400 transition">
                <h3 class="text-xl font-bold mb-3 text-emerald-400">Fast Setup</h3>
                <p class="text-gray-400">Quickly deploy and test your Laravel features with ease.</p>
            </div>

            <div class="bg-slate-900 p-6 rounded-xl shadow-lg border border-slate-800 hover:border-emerald-400 transition">
                <h3 class="text-xl font-bold mb-3 text-emerald-400">Tailwind Powered</h3>
                <p class="text-gray-400">Enjoy modern UI styling with Tailwind CSS configured for speed.</p>
            </div>

            <div class="bg-slate-900 p-6 rounded-xl shadow-lg border border-slate-800 hover:border-emerald-400 transition">
                <h3 class="text-xl font-bold mb-3 text-emerald-400">Testing-Only</h3>
                <p class="text-gray-400">A safe environment for experiments, demos, and prototyping.</p>
            </div>

        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-900 border-t border-slate-800 py-6">
        <div class="max-w-6xl mx-auto text-center text-gray-500">
            © {{ date('Y') }} TestApp — For testing purposes only.
        </div>
    </footer>

</body>
</html>