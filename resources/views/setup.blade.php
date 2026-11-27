<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Mode & Pemain - Word Battle</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Nunito:wght@600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/game.css') }}?v=2">
</head>
<body class="setup-body">

    <div class="landing-scene" aria-hidden="true">
        <div class="sky-cloud sky-cloud-1">☁️</div>
        <div class="sky-cloud sky-cloud-2">☁️</div>
        <span class="sparkle sparkle-1">✨</span>
        <span class="sparkle sparkle-3">⭐</span>
    </div>

    <main class="setup-screen">
        <div class="setup-card">
            <div class="setup-topbar">
                <a href="{{ route('home') }}" class="back-link">← Kembali</a>
                <span class="step-pill">Persiapan Duel</span>
            </div>

            <div class="setup-header">
                <div class="setup-logo">⚔️</div>
                <h1>WORD BATTLE</h1>
                <p class="setup-subtitle">
                    Pilih cara bermain, isi nama, dan pilih karakter jagoanmu!
                </p>
            </div>

            <form action="{{ route('game.play') }}" method="GET" id="setupForm">
                <!-- PILIHAN MODE -->
                <div class="form-section">
                    <div class="section-label">1. Pilih Mode Permainan</div>
                    <div class="mode-grid">
                        <label class="mode-option">
                            <input type="radio" name="mode" value="bot" checked>
                            <div class="mode-card">
                                <div class="mode-icon">🧑‍🚀 <span class="mini-vs">vs</span> 🤖</div>
                                <div class="mode-title">Main vs Komputer</div>
                                <div class="mode-desc">1 Pemain melawan bot pintar</div>
                            </div>
                        </label>

                        <label class="mode-option">
                            <input type="radio" name="mode" value="friend">
                            <div class="mode-card">
                                <div class="mode-icon">🧑‍🚀 <span class="mini-vs">vs</span> 🦊</div>
                                <div class="mode-title">Main Berdua (2 Pemain)</div>
                                <div class="mode-desc">Aku &amp; temanku di 1 layar</div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- FORM SINGKAT PEMAIN & KARAKTER -->
                <div class="form-section">
                    <div class="section-label">2. Isi Nama &amp; Pilih Karakter</div>

                    <div class="players-form-grid" id="playersFormGrid">
                        <!-- PEMAIN 1 -->
                        <div class="player-setup player-setup-p1">
                            <div class="player-setup-badge p1-badge">PEMAIN 1</div>

                            <label for="p1_name">Nama Kamu</label>
                            <input
                                type="text"
                                id="p1_name"
                                name="p1_name"
                                placeholder="Contoh: Budi"
                                maxlength="15"
                                autocomplete="off"
                            >

                            <label>Pilih Karakter</label>
                            <div class="char-grid">
                                @foreach ($characters as $key => $char)
                                    <label class="char-option">
                                        <input
                                            type="radio"
                                            name="p1_char"
                                            value="{{ $key }}"
                                            {{ $key === 'astronaut' ? 'checked' : '' }}
                                        >
                                        <div class="char-tile">
                                            <span class="char-emoji">{{ $char['emoji'] }}</span>
                                            <span class="char-name">{{ $char['label'] }}</span>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- PEMAIN 2 (TEMAN) -->
                        <div class="player-setup player-setup-p2 is-hidden" id="friendSetupBox">
                            <div class="player-setup-badge p2-badge">PEMAIN 2 (TEMAN)</div>

                            <label for="p2_name">Nama Temanmu</label>
                            <input
                                type="text"
                                id="p2_name"
                                name="p2_name"
                                placeholder="Contoh: Sari"
                                maxlength="15"
                                autocomplete="off"
                            >

                            <label>Pilih Karakter Teman</label>
                            <div class="char-grid">
                                @foreach ($characters as $key => $char)
                                    <label class="char-option">
                                        <input
                                            type="radio"
                                            name="p2_char"
                                            value="{{ $key }}"
                                            {{ $key === 'fox' ? 'checked' : '' }}
                                        >
                                        <div class="char-tile">
                                            <span class="char-emoji">{{ $char['emoji'] }}</span>
                                            <span class="char-name">{{ $char['label'] }}</span>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- LAWAN KOMPUTER -->
                        <div class="player-setup player-setup-bot" id="botSetupBox">
                            <div class="player-setup-badge bot-badge">LAWAN: KOMPUTER</div>
                            <p class="bot-info-text">
                                Kamu akan bertanding melawan <strong>Komputer</strong> yang menjawab otomatis secara cepat.
                            </p>

                            <label>Pilih Karakter Lawan</label>
                            <div class="char-grid char-grid-bot">
                                @foreach ($botCharacters as $key => $char)
                                    <label class="char-option">
                                        <input
                                            type="radio"
                                            name="bot_char"
                                            value="{{ $key }}"
                                            {{ $key === 'robot' ? 'checked' : '' }}
                                        >
                                        <div class="char-tile">
                                            <span class="char-emoji">{{ $char['emoji'] }}</span>
                                            <span class="char-name">{{ $char['label'] }}</span>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="start-game-button">
                    <span>🚀</span>
                    <span>Lanjut ke Game</span>
                </button>
            </form>
        </div>
    </main>

    <script>
        (function () {
            const modeInputs = document.querySelectorAll('input[name="mode"]');
            const friendBox = document.getElementById('friendSetupBox');
            const botBox = document.getElementById('botSetupBox');

            function syncModeUI() {
                const selected = document.querySelector('input[name="mode"]:checked');
                const isFriend = selected && selected.value === 'friend';

                friendBox.classList.toggle('is-hidden', !isFriend);
                botBox.classList.toggle('is-hidden', isFriend);
            }

            modeInputs.forEach(function (input) {
                input.addEventListener('change', syncModeUI);
            });

            syncModeUI();
        })();
    </script>

</body>
</html>

