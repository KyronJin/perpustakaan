<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Perpustakaan Digital</title>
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
<body class="bg-primary min-h-screen text-gold">
	<nav class="flex justify-between items-center px-8 py-6 bg-secondary shadow-md">
		<div class="text-2xl font-bold tracking-wider text-gold">Perpustakaan</div>
		<div class="flex gap-4">
			<a href="/login" class="bg-gold text-primary font-semibold px-6 py-2 rounded-full hover:bg-white hover:text-accent border border-transparent hover:border-gold transition">Login</a>
			<a href="/register" class="bg-gold text-primary font-semibold px-6 py-2 rounded-full hover:bg-white hover:text-accent border border-transparent hover:border-gold transition">Daftar</a>
		</div>
	</nav>
	<section class="flex flex-col items-center justify-center min-h-[70vh] text-center px-4">
		<h1 class="text-4xl md:text-5xl font-bold mb-4 text-gold drop-shadow">Selamat Datang di <span class="text-accent">Perpustakaan Digital</span></h1>
		<p class="text-lg md:text-xl text-gold/90 mb-8">Temukan dan pinjam buku favoritmu dengan mudah, cepat, dan praktis.<br>Jelajahi koleksi buku terbaik kami kapan saja, di mana saja.</p>
		<a href="/register" class="bg-gold text-primary font-bold px-8 py-3 rounded-full text-lg hover:bg-white hover:text-accent border border-transparent hover:border-gold transition shadow-lg">Mulai Daftar Sekarang</a>
	</section>
</body>
</html>
