<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Word Battle - Game Bahasa Indonesia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Nunito:wght@600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/game.css') }}?v=3">
</head>
<body class="landing-body">

    <div class="landing-scene" aria-hidden="true">
        <div class="sun-glow"></div>
        <div class="sky-cloud sky-cloud-1">☁️</div>
        <div class="sky-cloud sky-cloud-2">☁️</div>
        <div class="sky-cloud sky-cloud-3">☁️</div>

        <span class="sparkle sparkle-1">✨</span>
        <span class="sparkle sparkle-2">⭐</span>
        <span class="sparkle sparkle-3">✨</span>
        <span class="sparkle sparkle-4">🌟</span>

        <span class="floating-word fw-1">Huruf Kapital ✨</span>
        <span class="floating-word fw-2">Penulisan Kalimat Yang Tepat 📚</span>
        <span class="floating-word fw-3">Penulisan Nama Orang  ⚡</span>
        <span class="floating-word fw-4">Juara 🏆</span>
    </div>

    <main class="landing-wrapper">
        <div class="landing-card">
            <div class="landing-badge">
                <span>🇮🇩</span> ARENA KUIS BAHASA INDONESIA
            </div>

            <div class="hero-stage">
                <div class="hero-fighter hero-left">
                    <span class="hero-emoji">🧑‍🚀</span>
                    <span class="hero-shadow"></span>
                </div>

                <div class="hero-vs">VS</div>

                <div class="hero-fighter hero-right">
                    <span class="hero-emoji">🦊</span>
                    <span class="hero-shadow"></span>
                </div>
            </div>

            <h1 class="landing-title">WORD BATTLE</h1>
            <p class="landing-subtitle">
                Adu cepat wawasan kata Bahasa Indonesia! Siap kalahkan Komputer atau tantang temanmu?
            </p>

            <a href="{{ route('game.setup') }}" class="landing-start-btn" id="landingStartBtn">
                <span class="btn-icon">🎮</span>
                <span>Mulai Game</span>
                <span class="btn-arrow">→</span>
            </a>
        </div>
    </main>

</body>
</html>
