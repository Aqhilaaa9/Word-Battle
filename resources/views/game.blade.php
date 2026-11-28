<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Word Battle - Arena Pertandingan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Nunito:wght@600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/game.css') }}?v=4">
</head>
<body class="game-body">

<div class="game-container mode-{{ $gameConfig['mode'] }}">

    <!-- HEADER -->
    <header class="game-header">
        <div class="logo">
            <span class="logo-icon">⚔️</span>
            <div>
                <h1>WORD BATTLE</h1>
                <p>
                    {{ $gameConfig['mode'] === 'friend' ? 'Mode Duel 2 Pemain' : 'Mode Lawan Komputer' }}
                </p>
            </div>
        </div>

        <div class="header-actions">
            <a href="{{ route('game.setup') }}" class="header-link-btn" title="Ganti Mode atau Pemain">
                ⚙️ Ganti Mode
            </a>
            <div class="timer-box">
                <span>⏱️</span>
                <span id="timer">20</span>
            </div>
        </div>
    </header>

    <!-- SCOREBOARD -->
    <section class="scoreboard">
        <div class="score-card player-score">
            <div class="score-avatar" id="avatarPlayer1">{{ $gameConfig['player1Character'] }}</div>
            <div class="score-meta">
                <h3 id="namePlayer1">{{ $gameConfig['player1Name'] }}</h3>
                <p>PEMAIN 1</p>
            </div>
            <div class="score" id="scoreP1">0</div>
        </div>

        <div class="vs">VS</div>

        <div class="score-card bot-score">
            <div class="score-avatar" id="avatarPlayer2">{{ $gameConfig['player2Character'] }}</div>
            <div class="score-meta">
                <h3 id="namePlayer2">{{ $gameConfig['player2Name'] }}</h3>
                <p id="labelPlayer2">{{ $gameConfig['mode'] === 'bot' ? 'KOMPUTER' : 'PEMAIN 2' }}</p>
            </div>
            <div class="score" id="scoreP2">0</div>
        </div>
    </section>

    <!-- ARENA -->
    <section class="arena">
        <div class="cloud cloud-one">☁️</div>
        <div class="cloud cloud-two">☁️</div>
        <div class="arena-sparkles" id="arenaSparkles"></div>

        <div class="character-slot character-player">
            <div class="character" id="characterP1">{{ $gameConfig['player1Character'] }}</div>
            <span class="character-tag tag-p1">{{ $gameConfig['player1Name'] }}</span>
        </div>

        <div class="character-slot character-bot">
            <div class="character" id="characterP2">{{ $gameConfig['player2Character'] }}</div>
            <span class="character-tag tag-p2">{{ $gameConfig['player2Name'] }}</span>
        </div>

        <div class="arena-ground"></div>
    </section>

        <!-- PAPAN PANDUAN KEYBOARD (1 LAPTOP) -->
        @php
        $p1GuideMap = ['Q' => 'A', 'W' => 'B', 'E' => 'C', 'R' => 'D'];
        $p2GuideMap = ['U' => 'A', 'I' => 'B', 'O' => 'C', 'P' => 'D'];
    @endphp
    <section class="keyboard-guide-area" id="keyboardGuideArea" aria-label="Papan Panduan Tombol 1 Laptop">
        <div class="keyboard-guide-card guide-p1">
            <div class="guide-card-header">
                <span class="guide-card-title">⌨️ Papan Panduan {{ $gameConfig['player1Name'] }}</span>
                <span class="guide-card-badge">1 Laptop • Q W E R</span>
            </div>
            <div class="guide-keys-grid">
                @foreach ($p1GuideMap as $key => $choice)
                    <div class="guide-key-item">
                        <kbd class="guide-kbd">{{ $key }}</kbd>
                        <span class="guide-arrow">→</span>
                        <span class="guide-choice">Pilihan {{ $choice }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        @if ($gameConfig['mode'] === 'friend')
            <div class="keyboard-guide-card guide-p2">
                <div class="guide-card-header">
                    <span class="guide-card-title">⌨️ Papan Panduan {{ $gameConfig['player2Name'] }}</span>
                    <span class="guide-card-badge">1 Laptop • U I O P</span>
                </div>
                <div class="guide-keys-grid">
                    @foreach ($p2GuideMap as $key => $choice)
                        <div class="guide-key-item">
                            <kbd class="guide-kbd">{{ $key }}</kbd>
                            <span class="guide-arrow">→</span>
                            <span class="guide-choice">Pilihan {{ $choice }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="keyboard-guide-card guide-bot">
                <div class="guide-card-header">
                    <span class="guide-card-title">🤖 Lawan {{ $gameConfig['player2Name'] }}</span>
                    <span class="guide-card-badge">Otomatis (Bot)</span>
                </div>
                <p class="guide-bot-note">
                    Komputer menjawab otomatis. Di 1 laptop kamu bisa klik pilihan atau tekan tombol <strong>Q W E R</strong>.
                </p>
            </div>
        @endif
    </section>

    <!-- QUESTION -->
    <section class="question-card" id="questionCard">
        <div class="question-number" id="questionNumber">SOAL 1 / 8</div>
        <h2 id="questionText">Bersiaplah!</h2>
        <p class="question-description" id="questionDescription">
            Pilih jawaban yang paling tepat sebelum waktu habis!
        </p>
    </section>

    <!-- ANSWER AREA -->
    <section class="answer-area" id="answerArea">
        <!-- PEMAIN 1 -->
        <div class="answer-panel player-panel" id="panelP1">
            <div class="panel-header">
                <div class="panel-title">
                    <span>{{ $gameConfig['player1Character'] }}</span>
                    <h3>{{ $gameConfig['player1Name'] }}</h3>
                </div>
                <span class="panel-hint" id="hintP1">
                    {{ $gameConfig['mode'] === 'friend' ? 'Tombol: Q W E R' : 'Klik / Q W E R' }}
                </span>
            </div>
            <div class="answer-buttons" id="answersP1"></div>
        </div>

        <!-- PEMAIN 2 / KOMPUTER -->
        <div class="answer-panel bot-panel" id="panelP2">
            <div class="panel-header">
                <div class="panel-title">
                    <span>{{ $gameConfig['player2Character'] }}</span>
                    <h3>{{ $gameConfig['player2Name'] }}</h3>
                </div>
                <span class="panel-hint" id="hintP2">
                    {{ $gameConfig['mode'] === 'friend' ? 'Tombol: U I O P' : 'Otomatis (Bot)' }}
                </span>
            </div>
            <div class="answer-buttons" id="answersP2"></div>
        </div>
    </section>


    <!-- MESSAGE -->
    <div class="message" id="message">
        Siapakah yang akan menang?
    </div>

    <!-- HASIL AKHIR (MUNCUL SAAT GAME SELESAI) -->
    <section class="result-banner is-hidden" id="resultBanner">
        <div class="result-trophy" id="resultTrophy">🏆</div>
        <h2 id="resultTitle">Permainan Selesai!</h2>
        <p id="resultSubtitle"></p>
        <div class="result-actions">
            <button type="button" class="action-btn primary-btn" id="restartButton">
                🔄 Main Lagi
            </button>
            <a href="{{ route('game.setup') }}" class="action-btn secondary-btn">
                ⚙️ Ganti Mode / Pemain
            </a>
            <a href="{{ route('home') }}" class="action-btn ghost-btn">
                🏠 Beranda
            </a>
        </div>
    </section>

    <!-- TOMBOL ULANG SAAT BERMAIN -->
    <div class="game-footer-actions" id="footerRestartWrap">
        <button type="button" class="restart-button" id="inlineRestartButton">
            🔄 Mulai Ulang Pertandingan
        </button>
    </div>

</div>

<script>
    const gameConfig = @json($gameConfig);

    const questionBank = [
        {
            question: "Huruf kapital digunakan pada ....",
            answers: ["akhir kalimat ", "awal kalimat", "tengah kata", "semua huruf dalam kalimat"],
            correct: 1
        },
        {
            question: "Penulisan nama orang yang tepat terdapat pada ....",
            answers: ["siti aminah", "Siti aminah", "siti Aminah", "Siti Aminah"],
            correct: 3
        },
        {
            question: "Kalimat yang menggunakan huruf kapital pada nama hari dengan benar adalah ....",
            answers: ["Kami bermain bola pada hari senin.", "Kami bermain bola pada Hari Senin.", "Kami bermain bola pada hari Senin.", "kami bermain bola pada hari Senin."],
            correct: 2
        },
        {
            question: "Kalimat yang penulisan nama bulannya benar adalah ....",
            answers: ["Wesley lahir pada bulan januari.", "Wesley lahir pada Bulan Januari.", "Wesley lahir pada bulan Januari.", "wesley lahir pada bulan Januari."],
            correct: 2
        },
        {
            question: "Kalimat yang menggunakan huruf kapital pada nama geografi dengan tepat adalah ....",
            answers: ["Kami berlibur ke pulau Lombok.", "Kami berlibur ke Pulau lombok.", "Kami berlibur ke Pulau Lombok.", "kami berlibur ke Pulau Lombok."],
            correct: 2
        },
        {
            question: "Rina ingin menulis kalimat tentang suku Sasak. Penulisan yang tepat adalah ....",
            answers: ["Rina berasal dari suku sasak.", "Rina berasal dari Suku sasak.", "Rina berasal dari suku Sasak.", "d.	rina berasal dari suku Sasak."],
            correct: 2
        },
        {
            question: `Perhatikan kalimat berikut!
            “budi pergi ke rumah nenek pada hari minggu.” 
            Kesalahan penggunaan huruf kapital pada kalimat tersebut terdapat pada ....`,
                answers: [
                    "kata pergi dan rumah",
                    "kata budi dan minggu",
                    "kata budi dan minggu pada nama hari",
                    "kata rumah dan nenek"
                ],
                correct: 2
        },
        {
            question: `Perhatikan kalimat berikut! 
                        1)	Dinda pergi ke sekolah pada hari Senin. 
                        2)	Ayah membeli buah pada bulan april. 
                        3)	Rudi tinggal di Kota Mataram. 
                        4)	Siti berasal dari suku Sasak. 
                        Kalimat yang masih memiliki kesalahan penggunaan huruf kapital adalah ....`,
            answers: ["Kalimat 1 dan 2", "Kalimat 2 dan 3", "Kalimat 1 dan 4", "Kalimat 3 dan 4"],
            correct: 0
        },
        {
            question: `Perhatikan paragraf berikut! 
                        Pada hari minggu, rani pergi berlibur ke pantai senggigi. Ia pergi bersama ayah dan ibu. Mereka berangkat dari kota mataram. 
                        Perbaikan penggunaan huruf kapital yang tepat pada paragraf tersebut adalah ....`,
            answers: [
                "Pada hari Minggu, Rani pergi berlibur ke Pantai Senggigi. Ia pergi bersama ayah dan ibu. Mereka berangkat dari Kota Mataram.",
                "Pada Hari Minggu, Rani pergi berlibur ke pantai Senggigi. Ia pergi bersama Ayah dan Ibu. Mereka berangkat dari kota Mataram.",
                "Pada hari minggu, Rani pergi berlibur ke Pantai Senggigi. Ia pergi bersama ayah dan ibu. Mereka berangkat dari Kota Mataram.",
                "Pada hari Minggu, rani pergi berlibur ke Pantai Senggigi. Ia pergi bersama ayah dan ibu. Mereka berangkat dari Kota mataram."
            ],
            correct: 0
        },
        {
            question: `Andi menulis kalimat berikut pada buku tugasnya. 
            “Pada hari senin, saya pergi ke lombok bersama teman saya, siti.” 
            Guru meminta Andi memilih perbaikan yang paling tepat. Perbaikan yang benar adalah ....`,
            answers: ["Pada Hari Senin, saya pergi ke Lombok bersama teman saya, Siti.", 
                    "Pada hari Senin, saya pergi ke Lombok bersama teman saya, Siti.", 
                    "Pada hari senin, Saya pergi ke Lombok bersama teman saya, Siti.", 
                    "Pada hari Senin, saya pergi ke lombok bersama teman saya, siti."],
            correct: 1
        }
    ];

    const TOTAL_QUESTIONS = questionBank.length;
    const QUESTION_TIME = 20;
    const COOLDOWN_MS = 1400;

    const p1Keys = ["Q", "W", "E", "R"];
    const p2Keys = ["U", "I", "O", "P"];

    let matchQuestions = [];
    let currentQuestion = 0;
    let scoreP1 = 0;
    let scoreP2 = 0;
    let timeLeft = QUESTION_TIME;

    let timerInterval = null;
    let botTimeout = null;
    let nextQuestionTimeout = null;
    let cooldownTimeout = { p1: null, p2: null };

    let playerLocked = { p1: false, p2: false };
    let wrongAttempts = { p1: new Set(), p2: new Set() };

    let questionFinished = false;
    let gameFinished = false;

    const timerElement = document.getElementById("timer");
    const questionText = document.getElementById("questionText");
    const questionNumber = document.getElementById("questionNumber");
    const questionDescription = document.getElementById("questionDescription");

    const answersP1 = document.getElementById("answersP1");
    const answersP2 = document.getElementById("answersP2");
    const panelP1 = document.getElementById("panelP1");
    const panelP2 = document.getElementById("panelP2");
    const hintP2 = document.getElementById("hintP2");

    const scoreP1Element = document.getElementById("scoreP1");
    const scoreP2Element = document.getElementById("scoreP2");
    const messageElement = document.getElementById("message");

    const characterP1 = document.getElementById("characterP1");
    const characterP2 = document.getElementById("characterP2");
    const arenaSparkles = document.getElementById("arenaSparkles");

    const answerArea = document.getElementById("answerArea");
    const keyboardGuideArea = document.getElementById("keyboardGuideArea");
    const resultBanner = document.getElementById("resultBanner");
    const resultTrophy = document.getElementById("resultTrophy");
    const resultTitle = document.getElementById("resultTitle");
    const resultSubtitle = document.getElementById("resultSubtitle");
    const footerRestartWrap = document.getElementById("footerRestartWrap");

    const restartButton = document.getElementById("restartButton");
    const inlineRestartButton = document.getElementById("inlineRestartButton");

    function shuffleQuestions() {
        const copy = questionBank.slice();
        for (let i = copy.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [copy[i], copy[j]] = [copy[j], copy[i]];
        }
        return copy.slice(0, TOTAL_QUESTIONS);
    }

    function showQuestion() {
        if (currentQuestion >= matchQuestions.length) {
            finishGame();
            return;
        }

        questionFinished = false;
        timeLeft = QUESTION_TIME;
        playerLocked = { p1: false, p2: false };
        wrongAttempts = { p1: new Set(), p2: new Set() };
        clearTimeout(cooldownTimeout.p1);
        clearTimeout(cooldownTimeout.p2);

        panelP1.classList.remove("panel-cooldown");
        panelP2.classList.remove("panel-cooldown");

        timerElement.textContent = timeLeft;
        timerElement.parentElement.classList.remove("timer-warning");

        const question = matchQuestions[currentQuestion];
        questionNumber.textContent = "SOAL " + (currentQuestion + 1) + " / " + matchQuestions.length;
        questionText.textContent = question.question;
        questionDescription.textContent = gameConfig.mode === "friend"
            ? "Siapa paling cepat dan tepat menjawab, dia yang dapat poin!"
            : "Cepat! Jawab dengan benar sebelum Komputer mendahuluimu!";

        messageElement.textContent = gameConfig.mode === "friend"
            ? "Ayo adu cepat! Klik jawabanmu atau tekan tombol keyboard!"
            : "Cepat! Pilih jawaban yang paling tepat!";

        characterP1.classList.remove("jump", "shake");
        characterP2.classList.remove("jump", "shake");

        if (gameConfig.mode === "bot") {
            hintP2.textContent = "Sedang berpikir...";
        }

        createAnswers();
        startTimer();

        if (gameConfig.mode === "bot") {
            scheduleBotAttempt();
        }
    }

    function createAnswerButton(answer, index, side) {
        const button = document.createElement("button");
        button.type = "button";
        button.className = "answer-button";

        const letter = String.fromCharCode(65 + index);
        const keyHint = side === "p1"
            ? p1Keys[index]
            : (gameConfig.mode === "friend" ? p2Keys[index] : "");

        const labelSpan = document.createElement("span");
        labelSpan.className = "answer-text";
        labelSpan.textContent = letter + ". " + answer;
        button.appendChild(labelSpan);

        if (keyHint) {
            const keyBadge = document.createElement("span");
            keyBadge.className = "key-badge";
            keyBadge.textContent = keyHint;
            button.appendChild(keyBadge);
        }

        if (side === "p1" || gameConfig.mode === "friend") {
            button.classList.add("interactive-answer");
            button.addEventListener("click", function () {
                answerQuestion(index, side);
            });
        } else {
            button.classList.add("bot-answer");
            button.disabled = true;
        }

        return button;
    }

    function createAnswers() {
        const question = matchQuestions[currentQuestion];
        answersP1.innerHTML = "";
        answersP2.innerHTML = "";

        question.answers.forEach(function (answer, index) {
            answersP1.appendChild(createAnswerButton(answer, index, "p1"));
            answersP2.appendChild(createAnswerButton(answer, index, "p2"));
        });
    }

    function spawnArenaBurst(side) {
        const burst = document.createElement("div");
        burst.className = "arena-burst " + (side === "p1" ? "burst-left" : "burst-right");
        burst.textContent = "✨ +1 ✨";
        arenaSparkles.appendChild(burst);
        setTimeout(function () {
            burst.remove();
        }, 1000);
    }

    function answerQuestion(answerIndex, side) {
        if (questionFinished || gameFinished || timeLeft <= 0) {
            return;
        }

        if (playerLocked[side] || wrongAttempts[side].has(answerIndex)) {
            return;
        }

        const question = matchQuestions[currentQuestion];
        const isCorrect = answerIndex === question.correct;

        const answerContainer = side === "p1" ? answersP1 : answersP2;
        const character = side === "p1" ? characterP1 : characterP2;
        const panel = side === "p1" ? panelP1 : panelP2;
        const playerName = side === "p1" ? gameConfig.player1Name : gameConfig.player2Name;
        const otherName = side === "p1" ? gameConfig.player2Name : gameConfig.player1Name;

        const buttons = answerContainer.querySelectorAll(".answer-button");
        const chosenBtn = buttons[answerIndex];
        if (!chosenBtn) {
            return;
        }

        chosenBtn.classList.add(isCorrect ? "correct" : "wrong");

        if (!isCorrect) {
            wrongAttempts[side].add(answerIndex);
            chosenBtn.disabled = true;

            character.classList.remove("shake");
            void character.offsetWidth;
            character.classList.add("shake");

            // MODE 2 PEMAIN & LAWAN KOMPUTER: jika kedua pihak sudah pernah menjawab salah,
            // soal langsung dilewati tanpa menunggu sampai ada jawaban benar.
            if (wrongAttempts.p1.size > 0 && wrongAttempts.p2.size > 0) {
                questionFinished = true;
                clearInterval(timerInterval);
                clearTimeout(botTimeout);
                clearTimeout(nextQuestionTimeout);
                clearTimeout(cooldownTimeout.p1);
                clearTimeout(cooldownTimeout.p2);

                panelP1.classList.remove("panel-cooldown");
                panelP2.classList.remove("panel-cooldown");

                if (gameConfig.mode === "bot") {
                    hintP2.textContent = "Sama-sama salah!";
                }

                questionDescription.textContent =
                    "Jawaban yang benar: " +
                    String.fromCharCode(65 + question.correct) +
                    ". " + question.answers[question.correct];
                messageElement.textContent = gameConfig.mode === "friend"
                    ? "Kedua pemain salah menjawab! Lanjut ke soal berikutnya."
                    : gameConfig.player1Name + " dan " + gameConfig.player2Name + " sama-sama salah! Lanjut ke soal berikutnya.";
                disableAllAnswers();

                nextQuestionTimeout = setTimeout(function () {
                    currentQuestion++;
                    showQuestion();
                }, 1300);

                return;
            }

            messageElement.textContent =
                playerName + " salah pilih! " + otherName + " masih berkesempatan menjawab.";

            if (side === "p2" && gameConfig.mode === "bot") {
                hintP2.textContent = "Salah, mencoba lagi...";
                scheduleBotAttempt();
            } else {
                // Cegah spam klik dengan jeda singkat 1.4 detik
                playerLocked[side] = true;
                panel.classList.add("panel-cooldown");
                clearTimeout(cooldownTimeout[side]);
                cooldownTimeout[side] = setTimeout(function () {
                    playerLocked[side] = false;
                    panel.classList.remove("panel-cooldown");
                }, COOLDOWN_MS);
            }
            return;
        }

        // JAWABAN BENAR
        questionFinished = true;
        clearInterval(timerInterval);
        clearTimeout(botTimeout);
        clearTimeout(nextQuestionTimeout);
        clearTimeout(cooldownTimeout.p1);
        clearTimeout(cooldownTimeout.p2);
        panelP1.classList.remove("panel-cooldown");
        panelP2.classList.remove("panel-cooldown");

        if (side === "p1") {
            scoreP1++;
            scoreP1Element.textContent = scoreP1;
        } else {
            scoreP2++;
            scoreP2Element.textContent = scoreP2;
        }

        if (gameConfig.mode === "bot") {
            hintP2.textContent = side === "p2" ? "Berhasil menjawab!" : "Kalah cepat!";
        }

        messageElement.textContent = "🎉 Hebat! " + playerName + " menjawab benar (+1 poin)!";

        character.classList.remove("jump");
        void character.offsetWidth;
        character.classList.add("jump");
        spawnArenaBurst(side);

        disableAllAnswers();

        nextQuestionTimeout = setTimeout(function () {
            currentQuestion++;
            showQuestion();
        }, 1700);
    }

    function scheduleBotAttempt() {
        if (questionFinished || gameFinished || timeLeft <= 0 || gameConfig.mode !== "bot") {
            return;
        }

        clearTimeout(botTimeout);

        const delay = Math.floor(Math.random() * 2500) + 1800;

        botTimeout = setTimeout(function () {
            if (questionFinished || gameFinished || timeLeft <= 0) {
                return;
            }

            const question = matchQuestions[currentQuestion];
            const availableWrong = question.answers
                .map(function (_, idx) { return idx; })
                .filter(function (idx) {
                    return idx !== question.correct && !wrongAttempts.p2.has(idx);
                });

            let selectedAnswer;
            if (Math.random() < 0.72 || availableWrong.length === 0) {
                selectedAnswer = question.correct;
            } else {
                selectedAnswer = availableWrong[Math.floor(Math.random() * availableWrong.length)];
            }

            answerQuestion(selectedAnswer, "p2");
        }, delay);
    }

    function startTimer() {
        clearInterval(timerInterval);

        timerInterval = setInterval(function () {
            if (questionFinished || gameFinished) {
                clearInterval(timerInterval);
                return;
            }

            timeLeft--;
            timerElement.textContent = timeLeft;

            if (timeLeft <= 10) {
                timerElement.parentElement.classList.add("timer-warning");
            }

            if (timeLeft <= 0) {
                clearInterval(timerInterval);
                clearTimeout(botTimeout);
                clearTimeout(cooldownTimeout.p1);
                clearTimeout(cooldownTimeout.p2);
                panelP1.classList.remove("panel-cooldown");
                panelP2.classList.remove("panel-cooldown");
                questionFinished = true;

                const question = matchQuestions[currentQuestion];
                const correctLetter = String.fromCharCode(65 + question.correct);
                const correctText = question.answers[question.correct];

                if (gameConfig.mode === "bot") {
                    hintP2.textContent = "Waktu habis!";
                }

                questionDescription.textContent =
                    "Jawaban yang benar: " + correctLetter + ". " + correctText;
                messageElement.textContent =
                    "⏰ Waktu habis! Kedua pemain tidak mendapat poin.";
                disableAllAnswers();

                nextQuestionTimeout = setTimeout(function () {
                    currentQuestion++;
                    showQuestion();
                }, 1800);
            }
        }, 1000);
    }

    function disableAllAnswers() {
        document.querySelectorAll(".answer-button").forEach(function (button) {
            button.disabled = true;
        });
    }

    function finishGame() {
        gameFinished = true;

        clearInterval(timerInterval);
        clearTimeout(botTimeout);
        clearTimeout(nextQuestionTimeout);
        clearTimeout(cooldownTimeout.p1);
        clearTimeout(cooldownTimeout.p2);

        questionNumber.textContent = "HASIL AKHIR";
        questionText.textContent = "Pertandingan Selesai!";
        questionDescription.textContent = "Terima kasih sudah bermain Word Battle!";

        timerElement.textContent = "🏁";
        timerElement.parentElement.classList.remove("timer-warning");

        answerArea.classList.add("is-hidden");
        keyboardGuideArea.classList.add("is-hidden");
        footerRestartWrap.classList.add("is-hidden");
        resultBanner.classList.remove("is-hidden");

        if (scoreP1 > scoreP2) {
            resultTrophy.textContent = gameConfig.player1Character;
            resultTitle.textContent = "🏆 " + gameConfig.player1Name + " Menang!";
            resultSubtitle.textContent =
                "Skor akhir: " + scoreP1 + " - " + scoreP2 + " melawan " + gameConfig.player2Name + ".";
            messageElement.textContent =
                "Selamat " + gameConfig.player1Name + "! Kamu juara Word Battle!";
        } else if (scoreP2 > scoreP1) {
            resultTrophy.textContent = gameConfig.player2Character;
            resultTitle.textContent = "🏆 " + gameConfig.player2Name + " Menang!";
            resultSubtitle.textContent =
                "Skor akhir: " + scoreP2 + " - " + scoreP1 + " melawan " + gameConfig.player1Name + ".";
            messageElement.textContent =
                gameConfig.mode === "bot"
                    ? gameConfig.player2Name + " menang kali ini! Ayo coba balas lagi!"
                    : "Selamat " + gameConfig.player2Name + "! Kamu juara Word Battle!";
        } else if (scoreP1 === 0 && scoreP2 === 0) {
            resultTrophy.textContent = "⏳";
            resultTitle.textContent = "Belum Ada Pemenang!";
            resultSubtitle.textContent =
                "Skor akhir: " + gameConfig.player1Name + " (0) vs " + gameConfig.player2Name + " (0).";
            messageElement.textContent =
                "Belum ada soal yang berhasil dijawab. Yuk coba bertanding lagi!";
        } else {
            resultTrophy.textContent = "🤝";
            resultTitle.textContent = "Hasil Seri!";
            resultSubtitle.textContent =
                gameConfig.player1Name + " (" + scoreP1 + ") vs " + gameConfig.player2Name + " (" + scoreP2 + ") sama kuat!";
            messageElement.textContent = "Pertandingan yang sangat sengit! Kalian sama-sama hebat!";
        }
    }

    function restartGame() {
        clearInterval(timerInterval);
        clearTimeout(botTimeout);
        clearTimeout(nextQuestionTimeout);
        clearTimeout(cooldownTimeout.p1);
        clearTimeout(cooldownTimeout.p2);

        matchQuestions = shuffleQuestions();
        currentQuestion = 0;
        scoreP1 = 0;
        scoreP2 = 0;
        timeLeft = QUESTION_TIME;

        questionFinished = false;
        gameFinished = false;

        scoreP1Element.textContent = "0";
        scoreP2Element.textContent = "0";

        answerArea.classList.remove("is-hidden");
        keyboardGuideArea.classList.remove("is-hidden");
        footerRestartWrap.classList.remove("is-hidden");
        resultBanner.classList.add("is-hidden");

        showQuestion();
    }

    document.addEventListener("keydown", function (event) {
        if (questionFinished || gameFinished) {
            return;
        }

        const key = event.key.toUpperCase();
        const p1Index = p1Keys.indexOf(key);
        if (p1Index !== -1) {
            event.preventDefault();
            answerQuestion(p1Index, "p1");
            return;
        }

        if (gameConfig.mode === "friend") {
            const p2Index = p2Keys.indexOf(key);
            if (p2Index !== -1) {
                event.preventDefault();
                answerQuestion(p2Index, "p2");
            }
        }
    });

    restartButton.addEventListener("click", restartGame);
    inlineRestartButton.addEventListener("click", restartGame);

    restartGame();
</script>

</body>
</html>
