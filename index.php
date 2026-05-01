<?php
/*
|--------------------------------------------------------------------------
| LOVE ADVENTURE - Game Petualangan Romantis Spesial Ulang Tahun
|--------------------------------------------------------------------------
| Cara edit:
| 1. Ganti $namaPacar dan $namaKamu.
| 2. Ganti pertanyaan, jawaban, pesan surat, doa, dan petunjuk hadiah.
| 3. Ganti foto.jpg dengan foto kalian.
| 4. Ganti lagu.mp3 dengan lagu romantis pilihanmu.
| 5. Ganti gambar di folder assets kalau ingin background sendiri.
*/

$namaPacar = "Indah";
$namaKamu = "Muhammad Akbar Akhmad";

$gameTitle = "Petualangan Menuju Hatimu";

$openingText = "Di hari spesial ini, sebuah dunia kecil terbuka hanya untukmu. Dunia ini dibuat dari kenangan, doa, pesan rahasia, dan rasa sayang yang selama ini ingin aku sampaikan.";

$quiz = [
    [
        "question" => "Di mana pertama kali aku nembak kamu?",
        "choices" => ["Pantai", "Bioskop", "Malino", "Taman"],
        "correct" => "Malino",
        "hint" => "Tempat sederhana, tapi jadi awal cerita yang manis."
    ],
    [
        "question" => "Apa panggilan sayang yang paling sering aku pakai buat kamu?",
        "choices" => ["Bestie", "Sayang", "Kakak", "Bos"],
        "correct" => "Sayang",
        "hint" => "Panggilan yang paling sering muncul di chat kita."
    ],
    [
        "question" => "Apa satu kata yang paling menggambarkan perasaanku ke kamu?",
        "choices" => ["Lapar", "Cinta", "Ngantuk", "Jajan"],
        "correct" => "Cinta",
        "hint" => "Kata sederhana, tapi artinya besar banget."
    ]
];

$letters = [
    [
        "title" => "Surat Senyum",
        "icon" => "💌",
        "message" => "Aku suka caramu membuat hari biasa terasa lebih hangat."
    ],
    [
        "title" => "Surat Terima Kasih",
        "icon" => "🌷",
        "message" => "Terima kasih sudah hadir, bertahan, dan memberi warna di hidupku."
    ],
    [
        "title" => "Surat Rindu",
        "icon" => "🌙",
        "message" => "Kalau ada tempat paling nyaman untuk hatiku pulang, jawabannya adalah kamu."
    ],
    [
        "title" => "Surat Rahasia",
        "icon" => "✨",
        "message" => "Aku mungkin tidak selalu sempurna, tapi aku selalu ingin membuatmu merasa dicintai."
    ]
];

$riddles = [
    [
        "question" => "Aku punya 5 huruf. Aku sederhana, tapi bisa membuat hati hangat. Aku sering kamu dengar dariku. Apakah aku?",
        "answers" => ["cinta"],
        "hint" => "Awal hurufnya C."
    ],
    [
        "question" => "Aku bukan rumah, tapi kamu selalu membuatku merasa pulang. Siapa aku?",
        "answers" => ["kamu", "sayang"],
        "hint" => "Jawabannya adalah orang yang sedang memainkan game ini."
    ]
];

$wishes = [
    [
        "name" => "Bintang Bahagia",
        "icon" => "⭐",
        "message" => "Semoga kamu selalu menemukan alasan untuk tersenyum setiap hari."
    ],
    [
        "name" => "Bintang Sehat",
        "icon" => "🌟",
        "message" => "Semoga kamu selalu diberi kesehatan, kekuatan, dan hati yang tenang."
    ],
    [
        "name" => "Bintang Mimpi",
        "icon" => "💫",
        "message" => "Semoga semua impian yang kamu simpan pelan-pelan menjadi nyata."
    ],
    [
        "name" => "Bintang Cinta",
        "icon" => "✨",
        "message" => "Semoga kamu selalu merasa dicintai, bukan hanya hari ini, tapi setiap hari."
    ],
    [
        "name" => "Bintang Rezeki",
        "icon" => "🌠",
        "message" => "Semoga rezekimu lancar, langkahmu dimudahkan, dan hatimu selalu dikuatkan."
    ]
];

$finalMessage = "Selamat ulang tahun, sayang. Terima kasih sudah menjadi bagian paling indah dari hidupku. Aku bersyukur bisa mengenalmu, menyayangimu, dan melihatmu tumbuh menjadi pribadi yang semakin hebat. Di umur barumu ini, semoga semua hal baik datang kepadamu: kesehatan, kebahagiaan, rezeki yang lancar, mimpi yang tercapai, dan cinta yang selalu hangat. Aku mungkin tidak selalu sempurna, tapi aku selalu ingin menjadi seseorang yang membuatmu merasa dipilih, dihargai, dan dicintai.";

$gameData = [
    "version" => "1.0.0",
    "title" => $gameTitle,
    "namaPacar" => $namaPacar,
    "namaKamu" => $namaKamu,
    "openingText" => $openingText,
    "quiz" => $quiz,
    "letters" => $letters,
    "riddles" => $riddles,
    "wishes" => $wishes,
    "finalMessage" => $finalMessage,
    "photo" => "foto.jpg",
    "music" => "lagu.mp3",
    "heartTarget" => 12,
    "backgrounds" => [
        "gate" => "assets/bg-gerbang-kenangan.png",
        "taman" => "assets/bg-taman-pertemuan.png",
        "hutan" => "assets/bg-hutan-pesan.png",
        "jembatan" => "assets/bg-jembatan-cinta.png",
        "danau" => "assets/bg-danau-bintang.png",
        "catch" => "assets/bg-jembatan-cinta.png",
        "istana" => "assets/bg-istana-cinta.png"
    ]
];

$musicPath = "audio/" . implode("/", array_map("rawurlencode", explode("/", $gameData["music"])));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($gameTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        :root {
            --pink: #ff6f91;
            --deep-pink: #d6336c;
            --soft-pink: #fff0f6;
            --cream: #fffaf3;
            --purple: #7b2cbf;
            --text: #542437;
            --card: rgba(255, 255, 255, 0.82);
            --shadow: rgba(84, 36, 55, 0.22);
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            font-family: Arial, sans-serif;
            color: var(--text);
            background:
                linear-gradient(135deg, rgba(255, 224, 236, 0.92), rgba(255, 250, 243, 0.8)),
                radial-gradient(circle at top left, #ffe0ec, transparent 35%),
                radial-gradient(circle at bottom right, #f3d9ff, transparent 35%);
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            overflow-x: hidden;
            transition: background-image 0.6s ease;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background:
                radial-gradient(circle at 15% 20%, rgba(255, 255, 255, 0.45), transparent 22%),
                radial-gradient(circle at 85% 10%, rgba(255, 225, 236, 0.55), transparent 25%),
                radial-gradient(circle at 50% 90%, rgba(255, 255, 255, 0.28), transparent 30%);
            pointer-events: none;
            z-index: 0;
        }

        body[data-scene="gate"]::before,
        body[data-scene="taman"]::before,
        body[data-scene="hutan"]::before,
        body[data-scene="jembatan"]::before,
        body[data-scene="istana"]::before,
        body[data-scene="danau"]::before,
        body[data-scene="catch"]::before {
            background:
                radial-gradient(circle at 15% 20%, rgba(255, 255, 255, 0.18), transparent 20%),
                radial-gradient(circle at 85% 10%, rgba(255, 225, 236, 0.22), transparent 23%),
                radial-gradient(circle at 50% 90%, rgba(255, 255, 255, 0.14), transparent 28%);
        }

        .floating-hearts,
        .confetti-layer {
            position: fixed;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
            z-index: 1;
        }

        .floating-heart {
            position: absolute;
            bottom: -50px;
            font-size: 22px;
            opacity: 0.75;
            animation: floatUp linear forwards;
        }

        @keyframes floatUp {
            0% {
                transform: translateY(0) rotate(0deg);
                opacity: 0;
            }

            10% {
                opacity: 0.8;
            }

            100% {
                transform: translateY(-112vh) rotate(360deg);
                opacity: 0;
            }
        }

        .app {
            position: relative;
            z-index: 2;
            width: 100%;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .shell {
            width: 100%;
            max-width: 1020px;
            display: grid;
            grid-template-columns: 270px 1fr;
            gap: 18px;
        }

        .panel,
        .game-card {
            background: var(--card);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.75);
            border-radius: 30px;
            box-shadow: 0 22px 65px var(--shadow);
        }

        body[data-scene="gate"] .panel,
        body[data-scene="taman"] .panel,
        body[data-scene="hutan"] .panel,
        body[data-scene="jembatan"] .panel,
        body[data-scene="istana"] .panel,
        body[data-scene="danau"] .panel,
        body[data-scene="catch"] .panel {
            background: rgba(255, 255, 255, 0.56);
            backdrop-filter: blur(10px);
            border-color: rgba(255, 255, 255, 0.55);
        }

        body[data-scene="gate"] .game-card,
        body[data-scene="taman"] .game-card,
        body[data-scene="hutan"] .game-card,
        body[data-scene="jembatan"] .game-card,
        body[data-scene="istana"] .game-card,
        body[data-scene="danau"] .game-card,
        body[data-scene="catch"] .game-card {
            background: rgba(255, 255, 255, 0.28);
            backdrop-filter: blur(10px);
            border-color: rgba(255, 255, 255, 0.55);
        }

        .panel {
            padding: 20px;
            align-self: start;
        }

        .game-card {
            min-height: 620px;
            padding: 26px;
            position: relative;
            overflow: hidden;
        }

        .brand {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 18px;
        }

        .brand-title {
            font-weight: 800;
            color: var(--deep-pink);
            line-height: 1.2;
        }

        .music-btn,
        .tiny-btn {
            border: none;
            background: #fff;
            color: var(--deep-pink);
            border-radius: 999px;
            padding: 10px 13px;
            cursor: pointer;
            font-weight: 700;
            box-shadow: 0 8px 20px rgba(214, 51, 108, 0.12);
        }

        .tiny-btn {
            font-size: 12px;
            padding: 8px 11px;
        }

        .hearts-box {
            background: linear-gradient(135deg, #fff5f8, #fff);
            border-radius: 22px;
            padding: 15px;
            margin: 14px 0;
            border: 1px solid #ffd3e2;
        }

        .hearts-title {
            font-size: 13px;
            color: #8a3d58;
            margin-bottom: 8px;
            font-weight: 700;
        }

        .heart-slots {
            font-size: 24px;
            letter-spacing: 4px;
            line-height: 1.4;
        }

        .map {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 14px;
        }

        .map-node {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 12px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.65);
            border: 1px solid rgba(255, 211, 226, 0.9);
            color: #734052;
            font-size: 14px;
        }

        .map-node.active {
            background: linear-gradient(135deg, #ff6f91, #d6336c);
            color: white;
            box-shadow: 0 10px 22px rgba(214, 51, 108, 0.25);
        }

        .map-node.done {
            background: #f0fff4;
            color: #2b8a3e;
            border-color: #b2f2bb;
        }

        .map-icon {
            width: 28px;
            height: 28px;
            display: grid;
            place-items: center;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.65);
        }

        .top-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-bottom: 6px;
        }

        .screen {
            min-height: 520px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            animation: fadeIn 0.4s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .center {
            text-align: center;
        }

        .scene-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #fff0f6;
            color: var(--deep-pink);
            border-radius: 999px;
            padding: 8px 14px;
            font-weight: 800;
            margin-bottom: 14px;
        }

        h1,
        h2 {
            color: var(--deep-pink);
            margin-top: 0;
            line-height: 1.17;
        }

        h1 {
            font-size: clamp(32px, 6vw, 56px);
            margin-bottom: 14px;
        }

        h2 {
            font-size: clamp(25px, 4vw, 36px);
            margin-bottom: 12px;
        }

        p {
            font-size: 17px;
            line-height: 1.75;
        }

        .lead {
            max-width: 680px;
            margin-left: auto;
            margin-right: auto;
            font-size: 18px;
        }

        .hero-icon {
            font-size: 70px;
            margin-bottom: 14px;
            animation: pulse 1.15s ease-in-out infinite alternate;
        }

        @keyframes pulse {
            from {
                transform: scale(1);
            }

            to {
                transform: scale(1.11);
            }
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: none;
            background: linear-gradient(135deg, var(--pink), var(--deep-pink));
            color: white;
            padding: 13px 22px;
            border-radius: 999px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 800;
            box-shadow: 0 12px 28px rgba(214, 51, 108, 0.28);
            transition: transform 0.2s ease, box-shadow 0.2s ease, opacity 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 32px rgba(214, 51, 108, 0.35);
        }

        .btn:disabled {
            opacity: 0.45;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .btn.secondary {
            background: #fff;
            color: var(--deep-pink);
            border: 1px solid #ffd3e2;
            box-shadow: 0 8px 20px rgba(214, 51, 108, 0.12);
        }

        .choice-grid,
        .letter-grid,
        .wish-grid {
            display: grid;
            gap: 14px;
            margin: 22px 0;
        }

        .choice-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .letter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .wish-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .choice,
        .letter,
        .wish {
            border: 1px solid #ffd3e2;
            background: rgba(255, 255, 255, 0.82);
            border-radius: 22px;
            padding: 18px;
            min-height: 98px;
            cursor: pointer;
            text-align: left;
            color: var(--text);
            box-shadow: 0 10px 24px rgba(84, 36, 55, 0.08);
            transition: transform 0.22s ease, border-color 0.22s ease, background 0.22s ease;
        }

        .choice:hover,
        .letter:hover,
        .wish:hover {
            transform: translateY(-4px);
            border-color: var(--pink);
        }

        .choice strong,
        .letter strong,
        .wish strong {
            display: block;
            color: var(--deep-pink);
            font-size: 18px;
            margin-bottom: 8px;
        }

        .letter .icon,
        .wish .icon {
            display: block;
            font-size: 40px;
            margin-bottom: 8px;
        }

        .letter.opened,
        .wish.selected {
            background: #fff7fb;
            border-color: var(--pink);
        }

        .feedback {
            min-height: 50px;
            margin-top: 10px;
        }

        .message-box {
            border-radius: 20px;
            padding: 14px 16px;
            line-height: 1.6;
            border: 1px solid transparent;
        }

        .message-box.good {
            background: #f0fff4;
            color: #2b8a3e;
            border-color: #b2f2bb;
        }

        .message-box.bad {
            background: #fff0f3;
            color: #c9184a;
            border-color: #ffc9d5;
        }

        .message-box.info {
            background: #fff7fb;
            color: #8a3d58;
            border-color: #ffd3e2;
        }

        .input-row {
            display: flex;
            gap: 10px;
            margin-top: 18px;
        }

        .input {
            width: 100%;
            flex: 1;
            border: 2px solid #ffd3e2;
            background: #fff9fc;
            border-radius: 999px;
            padding: 14px 18px;
            outline: none;
            font-size: 16px;
            color: var(--text);
        }

        .input:focus {
            border-color: var(--pink);
        }

        .riddle-card,
        .final-message,
        .gift-card {
            background: rgba(255, 255, 255, 0.78);
            border: 1px solid #ffd3e2;
            border-radius: 24px;
            padding: 20px;
            box-shadow: 0 10px 24px rgba(84, 36, 55, 0.08);
        }

        .wish-counter {
            font-weight: 800;
            color: var(--deep-pink);
        }

        .catch-arena {
            position: relative;
            height: 330px;
            margin-top: 18px;
            overflow: hidden;
            border-radius: 28px;
            border: 2px dashed #ffabc2;
            background:
                radial-gradient(circle at top left, rgba(255, 255, 255, 0.9), transparent 35%),
                linear-gradient(135deg, rgba(255, 240, 246, 0.9), rgba(236, 214, 255, 0.85));
        }

        .catch-heart {
            position: absolute;
            border: none;
            background: transparent;
            font-size: 38px;
            cursor: pointer;
            filter: drop-shadow(0 8px 8px rgba(84, 36, 55, 0.16));
            animation: pop 0.25s ease;
        }

        @keyframes pop {
            from {
                transform: scale(0);
            }

            to {
                transform: scale(1);
            }
        }

        .score {
            font-weight: 900;
            color: var(--deep-pink);
        }

        .photo {
            width: 100%;
            max-height: 320px;
            object-fit: cover;
            border-radius: 26px;
            margin: 14px 0 18px;
            box-shadow: 0 18px 36px rgba(84, 36, 55, 0.2);
            border: 5px solid rgba(255, 255, 255, 0.78);
        }

        .final-message {
            text-align: left;
        }

        .gift-card {
            margin-top: 16px;
            background: linear-gradient(135deg, #fff0f6, #fff);
            color: var(--deep-pink);
            font-weight: 800;
        }

        .confetti {
            position: absolute;
            top: -24px;
            width: 11px;
            height: 18px;
            border-radius: 3px;
            animation: confettiFall linear forwards;
        }

        @keyframes confettiFall {
            to {
                transform: translateY(112vh) rotate(800deg);
                opacity: 0;
            }
        }

        .toast {
            position: fixed;
            left: 50%;
            bottom: 22px;
            transform: translateX(-50%) translateY(18px);
            z-index: 100;
            background: #542437;
            color: white;
            padding: 12px 18px;
            border-radius: 999px;
            opacity: 0;
            transition: 0.25s ease;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.22);
            max-width: calc(100vw - 32px);
            text-align: center;
        }

        .toast.show {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }

        .music-unlock {
            position: fixed;
            right: 18px;
            bottom: 22px;
            z-index: 101;
            border: none;
            border-radius: 999px;
            padding: 12px 16px;
            background: linear-gradient(135deg, #ff6f91, #d6336c);
            color: white;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 12px 30px rgba(214, 51, 108, 0.3);
            opacity: 0;
            transform: translateY(12px);
            pointer-events: none;
            transition: 0.25s ease;
        }

        .music-unlock.show {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }

        @media (max-width: 860px) {
            .shell {
                grid-template-columns: 1fr;
            }

            .panel {
                order: 2;
            }

            .game-card {
                min-height: auto;
                order: 1;
            }

            .map {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 620px) {
            .app {
                padding: 14px;
                align-items: flex-start;
            }

            .game-card,
            .panel {
                border-radius: 24px;
                padding: 18px;
            }

            .screen {
                min-height: 560px;
            }

            .choice-grid,
            .letter-grid,
            .wish-grid {
                grid-template-columns: 1fr;
            }

            .input-row {
                flex-direction: column;
            }

            .map {
                grid-template-columns: 1fr;
            }

            p {
                font-size: 16px;
            }

            .music-unlock {
                right: 14px;
                bottom: 18px;
                max-width: calc(100vw - 28px);
            }
        }
    </style>
</head>

<body>
    <div class="floating-hearts" id="floatingHearts"></div>
    <div class="confetti-layer" id="confettiLayer"></div>

    <audio id="bgm" loop preload="auto" playsinline webkit-playsinline autoplay muted>
        <source src="<?= htmlspecialchars($musicPath, ENT_QUOTES, 'UTF-8'); ?>" type="audio/mpeg">
    </audio>

    <main class="app">
        <div class="shell">
            <aside class="panel">
                <div class="brand">
                    <div>
                        <div class="brand-title"><?= htmlspecialchars($gameTitle, ENT_QUOTES, 'UTF-8'); ?></div>
                        <small>Birthday Love Quest</small>
                    </div>
                    <button class="music-btn" id="musicBtn" type="button">🎵</button>
                </div>

                <div class="hearts-box">
                    <div class="hearts-title">Keping Hati Terkumpul</div>
                    <div class="heart-slots" id="heartSlots">🤍 🤍 🤍 🤍 🤍</div>
                </div>

                <button class="tiny-btn" id="resetBtn" type="button">Mulai Ulang</button>

                <div class="map" id="map"></div>
            </aside>

            <section class="game-card">
                <div class="top-actions">
                    <button class="tiny-btn" id="homeBtn" type="button">Peta</button>
                </div>
                <div class="screen" id="screen"></div>
            </section>
        </div>
    </main>

    <div class="toast" id="toast"></div>
    <button class="music-unlock" id="musicUnlockPrompt" type="button" hidden>Aktifkan musik</button>

    <script>
        const game = <?= json_encode(
            $gameData,
            JSON_UNESCAPED_UNICODE |
            JSON_UNESCAPED_SLASHES |
            JSON_HEX_TAG |
            JSON_HEX_APOS |
            JSON_HEX_AMP |
            JSON_HEX_QUOT
        ); ?>;

        const screen = document.getElementById("screen");
        const mapEl = document.getElementById("map");
        const heartSlots = document.getElementById("heartSlots");
        const floatingHearts = document.getElementById("floatingHearts");
        const confettiLayer = document.getElementById("confettiLayer");
        const toast = document.getElementById("toast");
        const bgm = document.getElementById("bgm");
        const musicBtn = document.getElementById("musicBtn");
        const musicUnlockPrompt = document.getElementById("musicUnlockPrompt");
        const resetBtn = document.getElementById("resetBtn");
        const homeBtn = document.getElementById("homeBtn");

        const storageKey = "love-adventure-state-" + game.version;
        const musicPreferenceKey = "love-adventure-music-consent";

        const scenes = [
            { key: "gate", label: "Gerbang Kenangan", icon: "🚪" },
            { key: "taman", label: "Taman Pertemuan", icon: "🌷" },
            { key: "hutan", label: "Hutan Pesan", icon: "💌" },
            { key: "jembatan", label: "Jembatan Cinta", icon: "🌉" },
            { key: "danau", label: "Danau Bintang", icon: "🌙" },
            { key: "istana", label: "Istana Hati", icon: "🏰" }
        ];

        const heartKeys = ["gate", "taman", "hutan", "jembatan", "danau"];

        let state = loadState();
        let musicPlaying = false;
        let autoplayAttempted = false;
        let heartTimer = null;
        let currentToastTimer = null;

        function defaultState() {
            return {
                scene: "gate",
                hearts: [],
                quizIndex: 0,
                openedLetters: [],
                riddleIndex: 0,
                selectedWishes: [],
                catchScore: 0,
                finalUnlocked: false
            };
        }

        function loadState() {
            try {
                const saved = localStorage.getItem(storageKey);
                return saved ? { ...defaultState(), ...JSON.parse(saved) } : defaultState();
            } catch (error) {
                return defaultState();
            }
        }

        function saveState() {
            localStorage.setItem(storageKey, JSON.stringify(state));
        }

        function hasMusicConsent() {
            try {
                return localStorage.getItem(musicPreferenceKey) === "1";
            } catch (error) {
                return false;
            }
        }

        function saveMusicConsent(enabled) {
            try {
                if (enabled) {
                    localStorage.setItem(musicPreferenceKey, "1");
                } else {
                    localStorage.removeItem(musicPreferenceKey);
                }
            } catch (error) {
                return;
            }
        }

        function resetGame() {
            stopHeartTimer();
            state = defaultState();
            saveState();
            render();
            showToast("Petualangan dimulai dari awal lagi.");
        }

        function escapeHtml(value) {
            return String(value ?? "")
                .replaceAll("&", "&amp;")
                .replaceAll("<", "&lt;")
                .replaceAll(">", "&gt;")
                .replaceAll('"', "&quot;")
                .replaceAll("'", "&#039;");
        }

        function normalize(value) {
            return String(value ?? "")
                .toLowerCase()
                .normalize("NFD")
                .replace(/[\u0300-\u036f]/g, "")
                .replace(/[^\w\s]/g, "")
                .replace(/\s+/g, " ")
                .trim();
        }

        function setScene(sceneKey) {
            state.scene = sceneKey;
            saveState();
            render();
        }

        function collectHeart(key) {
            if (!state.hearts.includes(key)) {
                state.hearts.push(key);
                showToast("Keping hati baru terkumpul! ❤️");
            }
            saveState();
        }

        function hasHeart(key) {
            return state.hearts.includes(key);
        }

        function isSceneDone(key) {
            if (key === "istana") return state.finalUnlocked;
            return hasHeart(key);
        }

        function isSceneUnlocked(key) {
            const order = scenes.map(scene => scene.key);
            const index = order.indexOf(key);

            if (key === "gate") return true;
            if (key === "istana") return state.finalUnlocked;

            const previous = order[index - 1];
            return previous === "gate" ? hasHeart("gate") : isSceneDone(previous);
        }

        function updateBackground(sceneKey) {
            const bg = game.backgrounds[sceneKey] || "";
            document.body.dataset.scene = sceneKey;

            if (bg) {
                const overlay = ["gate", "taman", "hutan", "jembatan", "istana", "danau", "catch"].includes(sceneKey)
                    ? "linear-gradient(135deg, rgba(255, 224, 236, 0.34), rgba(255, 250, 243, 0.18))"
                    : "linear-gradient(135deg, rgba(255, 224, 236, 0.86), rgba(255, 250, 243, 0.72))";

                document.body.style.backgroundImage = `
                    ${overlay},
                    url("${bg}")
                `;
                document.body.style.backgroundPosition = ["gate", "taman", "hutan", "jembatan", "istana", "danau", "catch"].includes(sceneKey) ? "center top" : "center";
            } else {
                document.body.style.backgroundImage = `
                    linear-gradient(135deg, rgba(255, 224, 236, 0.92), rgba(255, 250, 243, 0.8)),
                    radial-gradient(circle at top left, #ffe0ec, transparent 35%),
                    radial-gradient(circle at bottom right, #f3d9ff, transparent 35%)
                `;
                document.body.style.backgroundPosition = "center";
            }
        }

        function updateHearts() {
            const filled = state.hearts.length;
            let html = "";

            for (let i = 0; i < heartKeys.length; i++) {
                html += i < filled ? "❤️ " : "🤍 ";
            }

            heartSlots.textContent = html.trim();
        }

        function renderMap() {
            mapEl.innerHTML = scenes.map(scene => {
                const active = state.scene === scene.key;
                const done = isSceneDone(scene.key);
                const unlocked = isSceneUnlocked(scene.key);
                const lockIcon = unlocked ? scene.icon : "🔒";

                return `
                    <div class="map-node ${active ? "active" : ""} ${done && !active ? "done" : ""}">
                        <span class="map-icon">${lockIcon}</span>
                        <span>${escapeHtml(scene.label)}</span>
                    </div>
                `;
            }).join("");
        }

        function render() {
            updateBackground(state.scene);
            updateHearts();
            renderMap();

            if (state.scene !== "catch") {
                stopHeartTimer();
            }

            const renderers = {
                gate: renderGate,
                taman: renderTaman,
                hutan: renderHutan,
                jembatan: renderJembatan,
                danau: renderDanau,
                catch: renderCatchHeart,
                istana: renderIstana
            };

            const renderer = renderers[state.scene] || renderGate;
            renderer();
        }

        function showToast(message) {
            if (currentToastTimer) {
                clearTimeout(currentToastTimer);
            }

            toast.textContent = message;
            toast.classList.add("show");

            currentToastTimer = setTimeout(() => {
                toast.classList.remove("show");
            }, 2200);
        }

        function typeText(element, text, speed = 24) {
            element.textContent = "";
            let index = 0;

            const timer = setInterval(() => {
                element.textContent += text.charAt(index);
                index++;

                if (index >= text.length) {
                    clearInterval(timer);
                }
            }, speed);
        }

        /*
        |--------------------------------------------------------------------------
        | AUTO PLAY MUSIK
        |--------------------------------------------------------------------------
        | Catatan:
        | Browser modern sering memblokir autoplay audio yang bersuara.
        | Karena itu kode ini melakukan 3 cara:
        | 1. Mencoba autoplay saat halaman dibuka.
        | 2. Memutar musik saat tombol "Mulai Petualangan" diklik.
        | 3. Memutar musik pada klik/tap pertama di halaman.
        */

        function syncMusicState() {
            musicPlaying = !bgm.paused && !bgm.ended;
            updateMusicButton();
        }

        function updateMusicButton() {
            if (!musicPlaying) {
                musicBtn.textContent = "🎵";
                return;
            }

            musicBtn.textContent = bgm.muted || bgm.volume === 0 ? "🔇" : "⏸️";
        }

        function showMusicUnlockPrompt() {
            if (!musicUnlockPrompt || (musicPlaying && !bgm.muted)) {
                return;
            }

            musicUnlockPrompt.hidden = false;
            musicUnlockPrompt.classList.add("show");
        }

        function hideMusicUnlockPrompt() {
            if (!musicUnlockPrompt) {
                return;
            }

            musicUnlockPrompt.classList.remove("show");
            musicUnlockPrompt.hidden = true;
        }

        async function playBackgroundMusic({
            showMessage = false,
            unmute = true,
            silentFailure = false
        } = {}) {
            try {
                bgm.volume = 0.75;
                bgm.defaultMuted = !unmute;

                if (unmute) {
                    bgm.muted = false;
                } else {
                    bgm.muted = true;
                }

                await bgm.play();

                syncMusicState();

                if (unmute) {
                    saveMusicConsent(true);
                    hideMusicUnlockPrompt();
                }

                if (showMessage) {
                    showToast(unmute ? "Musik diputar." : "Musik dimuat otomatis.");
                }

                return true;
            } catch (error) {
                syncMusicState();

                 if (unmute) {
                    showMusicUnlockPrompt();
                }

                if (showMessage && !silentFailure) {
                    showToast("Browser menunggu interaksi pengguna untuk menyalakan musik.");
                }

                return false;
            }
        }

        function pauseBackgroundMusic() {
            bgm.pause();
            syncMusicState();
            showToast("Musik dijeda.");
        }

        async function primeBackgroundMusic(showMessage = false) {
            if (!bgm.paused && !bgm.muted) {
                hideMusicUnlockPrompt();
                return true;
            }

            const success = await playBackgroundMusic({
                showMessage,
                unmute: true,
                silentFailure: !showMessage
            });

            if (success) {
                return true;
            }

            bgm.defaultMuted = true;
            bgm.muted = true;

            await playBackgroundMusic({
                unmute: false,
                silentFailure: true
            });

            showMusicUnlockPrompt();
            return false;
        }

        async function tryAutoplayMusic() {
            if (autoplayAttempted) {
                return;
            }

            autoplayAttempted = true;
            bgm.load();

            if (hasMusicConsent()) {
                const unlocked = await playBackgroundMusic({
                    unmute: true,
                    silentFailure: true
                });

                if (unlocked) {
                    return;
                }
            }

            bgm.defaultMuted = true;
            bgm.muted = true;
            await playBackgroundMusic({
                unmute: false,
                silentFailure: true
            });

            showMusicUnlockPrompt();
        }

        function unlockMusicOnFirstInteraction() {
            const unlock = () => {
                window.removeEventListener("pointerdown", unlock, true);
                window.removeEventListener("touchstart", unlock, true);
                window.removeEventListener("touchend", unlock, true);
                window.removeEventListener("keydown", unlock, true);

                void primeBackgroundMusic();
            };

            window.addEventListener("pointerdown", unlock, { once: true, capture: true });
            window.addEventListener("touchstart", unlock, { once: true, capture: true, passive: true });
            window.addEventListener("touchend", unlock, { once: true, capture: true, passive: true });
            window.addEventListener("keydown", unlock, { once: true, capture: true });
        }


        function renderGate() {
            screen.innerHTML = `
                <div class="center">
                    <div class="hero-icon">🎂💖</div>
                    <span class="scene-badge">🚪 Gerbang Dunia Kenangan</span>
                    <h1>Hai, ${escapeHtml(game.namaPacar)}!</h1>
                    <p class="lead" id="typedOpening"></p>
                    <p class="lead">
                        Untuk membuka hadiah ulang tahunmu, kamu harus mengumpulkan 5 keping hati dan melewati beberapa tempat romantis.
                    </p>
                    <button class="btn" type="button" onpointerdown="primeBackgroundMusic()" onclick="startAdventure()">
                        Mulai Petualangan
                    </button>
                </div>
            `;

            typeText(document.getElementById("typedOpening"), game.openingText);
        }

        function startAdventure() {
            void primeBackgroundMusic();
            collectHeart("gate");
            state.quizIndex = 0;
            saveState();
            setScene("taman");
        }

        function renderTaman() {
            if (!hasHeart("gate")) {
                setScene("gate");
                return;
            }

            const quizItem = game.quiz[state.quizIndex] || game.quiz[0];
            const choices = quizItem.choices.map(choice => {
                const choiceArg = escapeHtml(JSON.stringify(choice));
                return `
                    <button class="choice" type="button" onclick="answerQuiz(${choiceArg})">
                        <strong>${escapeHtml(choice)}</strong>
                        <span>Pilih jawaban ini</span>
                    </button>
                `;
            }).join("");

            screen.innerHTML = `
                <div>
                    <span class="scene-badge">🌷 Taman Pertemuan Pertama</span>
                    <h2>Bunga di taman ini tumbuh dari kenangan kita.</h2>
                    <p>
                        Jawab pertanyaan kecil ini untuk membuka jalan berikutnya.
                        Pertanyaan <strong>${state.quizIndex + 1}</strong> dari <strong>${game.quiz.length}</strong>.
                    </p>

                    <div class="riddle-card">
                        <p><strong>${escapeHtml(quizItem.question)}</strong></p>
                        <div class="choice-grid">
                            ${choices}
                        </div>
                        <div class="feedback" id="quizFeedback"></div>
                    </div>
                </div>
            `;
        }

        function answerQuiz(choice) {
            const quizItem = game.quiz[state.quizIndex];
            const feedback = document.getElementById("quizFeedback");

            if (normalize(choice) === normalize(quizItem.correct)) {
                feedback.innerHTML = `<div class="message-box good">Benar! Satu kenangan manis berhasil kamu buka. 💖</div>`;

                setTimeout(() => {
                    state.quizIndex++;

                    if (state.quizIndex >= game.quiz.length) {
                        collectHeart("taman");
                        state.quizIndex = game.quiz.length - 1;
                        saveState();
                        setScene("hutan");
                    } else {
                        saveState();
                        renderTaman();
                    }
                }, 900);
            } else {
                feedback.innerHTML = `
                    <div class="message-box bad">
                        Belum tepat, sayang. Petunjuk: ${escapeHtml(quizItem.hint)}
                    </div>
                `;
            }
        }

        function renderHutan() {
            if (!hasHeart("taman")) {
                setScene("taman");
                return;
            }

            const lettersHtml = game.letters.map((letter, index) => {
                const opened = state.openedLetters.includes(index);
                return `
                    <button class="letter ${opened ? "opened" : ""}" type="button" onclick="openLetter(${index})">
                        <span class="icon">${escapeHtml(letter.icon)}</span>
                        <strong>${escapeHtml(letter.title)}</strong>
                        <span>${opened ? escapeHtml(letter.message) : "Klik untuk membuka pesan rahasia."}</span>
                    </button>
                `;
            }).join("");

            const completed = state.openedLetters.length >= game.letters.length;

            screen.innerHTML = `
                <div>
                    <span class="scene-badge">💌 Hutan Pesan Rahasia</span>
                    <h2>Di hutan ini ada surat-surat kecil untukmu.</h2>
                    <p>
                        Buka semua suratnya. Setiap surat adalah bagian dari isi hatiku yang mungkin jarang aku ucapkan langsung.
                    </p>

                    <div class="letter-grid">
                        ${lettersHtml}
                    </div>

                    <div class="center">
                        <button class="btn" type="button" onclick="finishHutan()" ${completed ? "" : "disabled"}>
                            Lanjut ke Jembatan Cinta
                        </button>
                    </div>
                </div>
            `;
        }

        function openLetter(index) {
            if (!state.openedLetters.includes(index)) {
                state.openedLetters.push(index);
                saveState();
                renderHutan();
            }
        }

        function finishHutan() {
            if (state.openedLetters.length < game.letters.length) {
                showToast("Buka semua surat dulu ya.");
                return;
            }

            collectHeart("hutan");
            setScene("jembatan");
        }

        function renderJembatan() {
            if (!hasHeart("hutan")) {
                setScene("hutan");
                return;
            }

            const riddle = game.riddles[state.riddleIndex] || game.riddles[0];

            screen.innerHTML = `
                <div>
                    <span class="scene-badge">🌉 Jembatan Teka-Teki Cinta</span>
                    <h2>Jembatan ini dikunci oleh gembok berbentuk hati.</h2>
                    <p>
                        Jawab teka-teki cinta untuk membuka jalan.
                        Teka-teki <strong>${state.riddleIndex + 1}</strong> dari <strong>${game.riddles.length}</strong>.
                    </p>

                    <div class="riddle-card">
                        <p><strong>${escapeHtml(riddle.question)}</strong></p>

                        <form id="riddleForm" class="input-row">
                            <input class="input" id="riddleInput" type="text" placeholder="Tulis jawabanmu..." autocomplete="off" required>
                            <button class="btn" type="submit">Jawab</button>
                        </form>

                        <div class="feedback" id="riddleFeedback"></div>
                    </div>
                </div>
            `;

            document.getElementById("riddleInput").focus();

            document.getElementById("riddleForm").addEventListener("submit", event => {
                event.preventDefault();
                checkRiddle();
            });
        }

        function checkRiddle() {
            const riddle = game.riddles[state.riddleIndex];
            const answer = normalize(document.getElementById("riddleInput").value);
            const accepted = riddle.answers.map(value => normalize(value));
            const feedback = document.getElementById("riddleFeedback");

            if (accepted.includes(answer)) {
                feedback.innerHTML = `<div class="message-box good">Benar! Gembok hati mulai terbuka. 🔓</div>`;

                setTimeout(() => {
                    state.riddleIndex++;

                    if (state.riddleIndex >= game.riddles.length) {
                        collectHeart("jembatan");
                        state.riddleIndex = game.riddles.length - 1;
                        saveState();
                        setScene("danau");
                    } else {
                        saveState();
                        renderJembatan();
                    }
                }, 900);
            } else {
                feedback.innerHTML = `
                    <div class="message-box bad">
                        Belum tepat. Petunjuk: ${escapeHtml(riddle.hint)}
                    </div>
                `;
            }
        }

        function renderDanau() {
            if (!hasHeart("jembatan")) {
                setScene("jembatan");
                return;
            }

            const wishesHtml = game.wishes.map((wish, index) => {
                const selected = state.selectedWishes.includes(index);
                return `
                    <button class="wish ${selected ? "selected" : ""}" type="button" onclick="toggleWish(${index})">
                        <span class="icon">${escapeHtml(wish.icon)}</span>
                        <strong>${escapeHtml(wish.name)}</strong>
                        <span>${selected ? escapeHtml(wish.message) : "Klik untuk memilih bintang ini."}</span>
                    </button>
                `;
            }).join("");

            const completed = state.selectedWishes.length >= 3;

            screen.innerHTML = `
                <div>
                    <span class="scene-badge">🌙 Danau Bintang Harapan</span>
                    <h2>Setiap bintang membawa doa untuk umur barumu.</h2>
                    <p>
                        Pilih <span class="wish-counter">3 bintang</span> dari langit.
                        Terpilih: <span class="wish-counter">${state.selectedWishes.length}/3</span>
                    </p>

                    <div class="wish-grid">
                        ${wishesHtml}
                    </div>

                    <div class="center">
                        <button class="btn" type="button" onclick="finishDanau()" ${completed ? "" : "disabled"}>
                            Kirim Harapan ke Langit
                        </button>
                    </div>
                </div>
            `;
        }

        function toggleWish(index) {
            const exists = state.selectedWishes.includes(index);

            if (exists) {
                state.selectedWishes = state.selectedWishes.filter(value => value !== index);
            } else {
                if (state.selectedWishes.length >= 3) {
                    showToast("Pilih maksimal 3 bintang dulu ya.");
                    return;
                }
                state.selectedWishes.push(index);
            }

            saveState();
            renderDanau();
        }

        function finishDanau() {
            if (state.selectedWishes.length < 3) {
                showToast("Pilih 3 bintang dulu.");
                return;
            }

            collectHeart("danau");
            state.catchScore = 0;
            saveState();
            setScene("catch");
        }

        function renderCatchHeart() {
            if (!hasHeart("danau")) {
                setScene("danau");
                return;
            }

            screen.innerHTML = `
                <div>
                    <span class="scene-badge">💖 Misi Terakhir Sebelum Istana</span>
                    <h2>Tangkap hati yang muncul untuk membuka Istana Hati.</h2>
                    <p>
                        Kumpulkan <strong>${game.heartTarget}</strong> hati kecil.
                        Skor: <span class="score" id="catchScore">${state.catchScore}/${game.heartTarget}</span>
                    </p>

                    <button class="btn" id="startCatchBtn" type="button" onclick="startCatchGame()">
                        Mulai Tangkap Hati
                    </button>

                    <div class="catch-arena" id="catchArena"></div>
                </div>
            `;
        }

        function startCatchGame() {
            const button = document.getElementById("startCatchBtn");
            button.disabled = true;
            button.textContent = "Tangkap semua hatinya!";

            stopHeartTimer();

            heartTimer = setInterval(() => {
                spawnCatchHeart();
            }, 430);
        }

        function spawnCatchHeart() {
            const arena = document.getElementById("catchArena");

            if (!arena || state.catchScore >= game.heartTarget) {
                return;
            }

            const icons = ["💖", "💕", "💗", "💘", "❤️"];
            const heart = document.createElement("button");

            heart.type = "button";
            heart.className = "catch-heart";
            heart.textContent = icons[Math.floor(Math.random() * icons.length)];
            heart.style.left = Math.floor(Math.random() * 82) + "%";
            heart.style.top = Math.floor(Math.random() * 72) + "%";

            heart.addEventListener("click", () => {
                state.catchScore++;
                saveState();
                updateCatchScore();
                heart.remove();

                if (state.catchScore >= game.heartTarget) {
                    finishCatchGame();
                }
            });

            arena.appendChild(heart);

            setTimeout(() => {
                heart.remove();
            }, 1600);
        }

        function updateCatchScore() {
            const score = document.getElementById("catchScore");
            if (score) {
                score.textContent = `${state.catchScore}/${game.heartTarget}`;
            }
        }

        function finishCatchGame() {
            stopHeartTimer();

            state.finalUnlocked = true;
            saveState();

            const arena = document.getElementById("catchArena");
            if (arena) {
                arena.innerHTML = `
                    <div class="message-box good center" style="margin: 70px 20px 0;">
                        <h2>Istana Hati Terbuka! 🏰</h2>
                        <p>Semua hati sudah terkumpul. Kejutan utama siap dibuka.</p>
                        <button class="btn" type="button" onclick="setScene('istana')">
                            Masuk ke Istana Hati
                        </button>
                    </div>
                `;
            }

            showToast("Pintu Istana Hati terbuka!");
            launchConfetti();
        }

        function stopHeartTimer() {
            if (heartTimer) {
                clearInterval(heartTimer);
                heartTimer = null;
            }
        }

        function renderIstana() {
            if (!state.finalUnlocked) {
                setScene("catch");
                return;
            }

            screen.innerHTML = `
                <div class="center">
                    <div class="hero-icon">🏰🎂💖</div>
                    <span class="scene-badge">🏰 Istana Hati</span>
                    <h1>Selamat Ulang Tahun, ${escapeHtml(game.namaPacar)}!</h1>

                    <img src="${escapeHtml(game.photo)}" class="photo" alt="Foto kenangan" onerror="this.style.display='none'">

                    <div class="final-message">
                        <p>${escapeHtml(game.finalMessage)}</p>
                        <p>Dari: <strong>${escapeHtml(game.namaKamu)}</strong></p>
                    </div>

                    <br>
                    <button class="btn secondary" type="button" onclick="launchConfetti()">
                        Rayakan Lagi 🎉
                    </button>
                </div>
            `;

            launchConfetti();
        }

        function createFloatingHeart() {
            const heart = document.createElement("span");
            const hearts = ["💖", "💕", "💗", "💘", "🤍"];

            heart.className = "floating-heart";
            heart.textContent = hearts[Math.floor(Math.random() * hearts.length)];
            heart.style.left = Math.floor(Math.random() * 100) + "%";
            heart.style.fontSize = (16 + Math.random() * 22) + "px";
            heart.style.animationDuration = (4 + Math.random() * 4) + "s";

            floatingHearts.appendChild(heart);

            setTimeout(() => {
                heart.remove();
            }, 8200);
        }

        function launchConfetti() {
            confettiLayer.innerHTML = "";

            const colors = ["#ff6f91", "#d6336c", "#ffd166", "#9b5de5", "#00bbf9", "#f15bb5", "#ffffff"];

            for (let i = 0; i < 95; i++) {
                const confetti = document.createElement("span");

                confetti.className = "confetti";
                confetti.style.left = Math.floor(Math.random() * 100) + "%";
                confetti.style.background = colors[Math.floor(Math.random() * colors.length)];
                confetti.style.animationDelay = Math.random() * 1.1 + "s";
                confetti.style.animationDuration = (2.6 + Math.random() * 2.2) + "s";
                confetti.style.transform = `rotate(${Math.random() * 360}deg)`;

                confettiLayer.appendChild(confetti);

                setTimeout(() => {
                    confetti.remove();
                }, 5200);
            }
        }

        bgm.addEventListener("play", syncMusicState);
        bgm.addEventListener("pause", syncMusicState);
        bgm.addEventListener("ended", syncMusicState);
        bgm.addEventListener("volumechange", updateMusicButton);

        musicUnlockPrompt.addEventListener("click", async () => {
            const success = await primeBackgroundMusic(true);

            if (!success) {
                showToast("Ketuk tombol ini lagi setelah browser memberi izin musik.");
            }
        });

        musicBtn.addEventListener("click", async () => {
            if (bgm.paused) {
                const success = await primeBackgroundMusic(true);

                if (!success) {
                    showToast("File audio belum ada, path salah, atau browser memblokir musik.");
                }
            } else if (bgm.muted) {
                bgm.muted = false;
                bgm.volume = 0.75;
                saveMusicConsent(true);
                hideMusicUnlockPrompt();
                syncMusicState();
                showToast("Musik aktif.");
            } else {
                pauseBackgroundMusic();
            }
        });

        resetBtn.addEventListener("click", resetGame);

        homeBtn.addEventListener("click", () => {
            showToast("Ikuti petualangan dari tempat yang sedang aktif ya.");
            renderMap();
        });

        setInterval(createFloatingHeart, 700);

        updateMusicButton();
        unlockMusicOnFirstInteraction();
        tryAutoplayMusic();

        render();
    </script>
</body>
</html>
