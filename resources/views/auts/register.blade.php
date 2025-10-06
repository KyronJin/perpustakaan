<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Perpustakaan Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#000B58',
                        secondary: '#003161',
                        accent: '#006A67',
                        gold: '#FDEB9E'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-primary min-h-screen flex items-center justify-center text-gold relative">
    <a href="/" class="absolute top-6 left-6 bg-gold text-primary font-semibold px-4 py-2 rounded-full hover:bg-white hover:text-accent border border-transparent hover:border-gold transition z-10">Keluar</a>
    <div class="w-full max-w-md bg-secondary rounded-xl shadow-lg p-8 border border-secondary">
        <h2 class="text-3xl font-bold mb-6 text-center text-gold">Daftar Akun</h2>
        <form method="POST" action="/register">
            @csrf
            <div class="mb-4">
                <label class="block mb-2 text-gold" for="name">Nama Lengkap</label>
                <input class="w-full px-4 py-2 rounded bg-primary text-gold border border-gold focus:outline-none focus:ring-2 focus:ring-accent" type="text" name="name" id="name" required>
            </div>
            <div class="mb-4">
                <label class="block mb-2 text-gold" for="email">Email</label>
                <input class="w-full px-4 py-2 rounded bg-primary text-gold border border-gold focus:outline-none focus:ring-2 focus:ring-accent" type="email" name="email" id="email" required>
            </div>
            <div class="mb-6">
                <label class="block mb-2 text-gold" for="password">Password</label>
                <input class="w-full px-4 py-2 rounded bg-primary text-gold border border-gold focus:outline-none focus:ring-2 focus:ring-accent" type="password" name="password" id="password" required>
            </div>
            <button type="submit" class="w-full bg-gold text-primary font-bold py-2 rounded hover:bg-white hover:text-accent transition">Daftar</button>
        </form>
        <p class="mt-6 text-center text-gold">Sudah punya akun? <a href="/login" class="text-accent font-semibold hover:underline">Login</a></p>
    </div>
</body>
</html>
