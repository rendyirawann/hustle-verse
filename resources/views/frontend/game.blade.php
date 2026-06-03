<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="HustleVerse - Pixel Art Virtual Chat World">
    <title>HustleVerse — Play</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pixelify+Sans:wght@400;500;600;700&family=Nunito:wght@400;600;700&family=Press+Start+2P&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        html, body {
            width: 100%; height: 100%; overflow: hidden;
            background: #0a0a14;
            cursor: url('/assets/hustle-verse/cursor_1_sm.png'), auto;
            font-family: 'Nunito', sans-serif;
        }
        a, button, [role="button"], .clickable {
            cursor: url('/assets/hustle-verse/cursor_2_sm.png'), pointer;
        }

        /* === 3-COLUMN LAYOUT === */
        #game-wrapper {
            width: 100vw; height: 100vh;
            display: grid;
            grid-template-columns: 240px 1fr 220px;
            grid-template-rows: 42px 1fr;
        }

        /* === TOP BAR === */
        .game-topbar {
            grid-column: 1 / -1;
            background: rgba(10,10,20,0.98);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 16px;
            border-bottom: 1px solid rgba(212,160,52,0.12);
            z-index: 50;
        }
        .topbar__logo {
            font-family: 'Pixelify Sans', monospace;
            font-size: 14px; font-weight: 700; color: #d4a034;
            text-decoration: none; display: flex; align-items: center; gap: 4px;
        }
        .topbar__logo span { color: #7eb8da; }
        .topbar__logo:hover { opacity: 0.8; }
        .topbar__center { display: flex; align-items: center; gap: 10px; }
        .topbar__world-name {
            font-family: 'Pixelify Sans', monospace; font-size: 11px; color: #88aacc;
            padding: 3px 10px; background: rgba(68,100,136,0.12);
            border: 1px solid rgba(68,100,136,0.2); border-radius: 10px;
        }
        .topbar__status { font-size: 9px; color: #555577; }
        .topbar__status.connected { color: #44cc66; }
        .topbar__back {
            font-size: 11px; color: #555577; text-decoration: none;
            padding: 3px 10px; border: 1px solid rgba(80,80,100,0.2);
            border-radius: 12px; transition: all 0.2s;
        }
        .topbar__back:hover { color: #d4a034; border-color: rgba(212,160,52,0.3); }

        /* === LEFT: Chat Log === */
        .panel-chat {
            background: rgba(12,12,22,0.96);
            border-right: 1px solid rgba(255,255,255,0.04);
            display: flex; flex-direction: column;
        }
        .panel__header {
            padding: 9px 12px; font-family: 'Pixelify Sans', monospace;
            font-size: 10px; font-weight: 600; color: #777799;
            border-bottom: 1px solid rgba(255,255,255,0.04);
            display: flex; align-items: center; gap: 5px; flex-shrink: 0;
        }
        .panel__header-icon { font-size: 12px; }

        #chat-log {
            flex: 1; overflow-y: auto; padding: 6px 10px;
            display: flex; flex-direction: column; gap: 2px;
            scrollbar-width: thin; scrollbar-color: rgba(212,160,52,0.15) transparent;
        }
        #chat-log::-webkit-scrollbar { width: 3px; }
        #chat-log::-webkit-scrollbar-thumb { background: rgba(212,160,52,0.15); border-radius: 3px; }

        .chat-msg { font-size: 11px; color: #9999bb; line-height: 1.4; padding: 2px 0; animation: fadeIn 0.3s; }
        .chat-msg__name { color: #d4a034; font-weight: 600; }
        .chat-msg__system { color: #4a5566; font-style: italic; font-size: 10px; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(3px); } to { opacity: 1; transform: translateY(0); } }

        .chat-input-area { padding: 6px 10px; border-top: 1px solid rgba(255,255,255,0.04); flex-shrink: 0; }
        #game-chat-input {
            width: 100%; padding: 6px 10px;
            font-family: 'Nunito', sans-serif; font-size: 11px;
            color: #bbbbdd; background: rgba(25,25,45,0.8);
            border: 1px solid rgba(212,160,52,0.15); border-radius: 14px; outline: none;
        }
        #game-chat-input:focus { border-color: rgba(212,160,52,0.4); box-shadow: 0 0 6px rgba(212,160,52,0.08); }
        #game-chat-input::placeholder { color: #333355; }

        /* === CENTER: Game === */
        #game-canvas-area {
            display: flex; align-items: center; justify-content: center;
            overflow: hidden; position: relative; background: #0d0d1a;
        }
        #game-canvas { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; }
        #game-canvas canvas { image-rendering: pixelated; image-rendering: crisp-edges; }
        .controls-hint {
            position: absolute; bottom: 4px; left: 50%; transform: translateX(-50%);
            font-size: 8px; color: rgba(80,90,100,0.4); pointer-events: none; z-index: 30;
        }

        /* Zoom Controls */
        .zoom-controls {
            position: absolute; bottom: 12px; right: 12px; z-index: 35;
            display: flex; flex-direction: column; gap: 4px;
        }
        .zoom-btn {
            width: 32px; height: 32px; border-radius: 8px;
            background: rgba(10,10,20,0.75); border: 1px solid rgba(212,160,52,0.2);
            color: #aabbcc; font-size: 16px; font-weight: 700;
            display: flex; align-items: center; justify-content: center;
            transition: all 0.2s; backdrop-filter: blur(4px);
        }
        .zoom-btn:hover {
            background: rgba(212,160,52,0.15); border-color: rgba(212,160,52,0.4);
            color: #d4a034;
        }
        .zoom-btn.zoom-reset { font-size: 10px; font-family: 'Pixelify Sans', monospace; }

        /* === RIGHT: Players === */
        .panel-right {
            background: rgba(12,12,22,0.96);
            border-left: 1px solid rgba(255,255,255,0.04);
            display: flex; flex-direction: column;
        }
        #player-list {
            flex: 1; overflow-y: auto; padding: 6px 10px;
            display: flex; flex-direction: column; gap: 1px;
        }
        .player-item {
            display: flex; align-items: center; gap: 7px;
            padding: 4px 6px; border-radius: 5px;
            font-size: 11px; color: #9999bb; transition: background 0.2s;
        }
        .player-item:hover { background: rgba(255,255,255,0.02); }
        .player-dot { width: 5px; height: 5px; border-radius: 50%; background: #44cc66; flex-shrink: 0; }
        .player-item__name { flex: 1; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .player-item__you { color: #d4a034; font-size: 8px; font-weight: 700; }

        /* World select BUTTON */
        .world-select-trigger {
            margin: 8px 10px; padding: 8px 0;
            background: linear-gradient(135deg, rgba(212,160,52,0.1), rgba(126,184,218,0.08));
            border: 1px solid rgba(212,160,52,0.2);
            border-radius: 10px; color: #aaaacc;
            font-family: 'Pixelify Sans', monospace; font-size: 11px;
            display: flex; align-items: center; justify-content: center; gap: 6px;
            transition: all 0.25s; flex-shrink: 0;
        }
        .world-select-trigger:hover {
            background: linear-gradient(135deg, rgba(212,160,52,0.18), rgba(126,184,218,0.12));
            border-color: rgba(212,160,52,0.4); color: #d4a034;
        }

        /* === WORLD SELECTOR POPUP === */
        .world-popup-overlay {
            display: none; position: fixed; inset: 0; z-index: 200;
            background: rgba(5,5,12,0.85); backdrop-filter: blur(6px);
            align-items: center; justify-content: center;
        }
        .world-popup-overlay.show { display: flex; }

        .world-popup {
            background: rgba(16,16,30,0.98);
            border: 1px solid rgba(212,160,52,0.25);
            border-radius: 16px; padding: 24px 28px;
            width: 480px; max-width: 90vw;
            box-shadow: 0 20px 60px rgba(0,0,0,0.6);
            animation: popIn 0.25s ease;
        }
        @keyframes popIn { from { opacity: 0; transform: scale(0.92); } to { opacity: 1; transform: scale(1); } }

        .world-popup__title {
            font-family: 'Pixelify Sans', monospace;
            font-size: 16px; color: #d4a034; text-align: center; margin-bottom: 18px;
        }

        .world-popup__grid {
            display: grid; grid-template-columns: 1fr 1fr; gap: 12px;
        }

        .world-card {
            border-radius: 12px; overflow: hidden;
            border: 2px solid rgba(100,100,140,0.15);
            background: rgba(20,20,35,0.8);
            transition: all 0.3s; position: relative;
        }
        .world-card:hover {
            border-color: rgba(212,160,52,0.4);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(212,160,52,0.1);
        }
        .world-card.active {
            border-color: rgba(212,160,52,0.6);
            box-shadow: 0 4px 16px rgba(212,160,52,0.15);
        }
        .world-card.active::after {
            content: '✦ Current';
            position: absolute; top: 8px; right: 8px;
            font-family: 'Pixelify Sans', monospace; font-size: 9px;
            color: #d4a034; background: rgba(0,0,0,0.6);
            padding: 2px 8px; border-radius: 8px;
        }

        .world-card__thumb {
            width: 100%; height: 110px; object-fit: cover;
            display: block; image-rendering: pixelated;
        }
        .world-card__info {
            padding: 10px 12px;
        }
        .world-card__name {
            font-family: 'Pixelify Sans', monospace;
            font-size: 13px; color: #ccccee; margin-bottom: 3px;
        }
        .world-card__desc {
            font-size: 10px; color: #556677; line-height: 1.3;
        }

        .world-popup__close {
            display: block; margin: 16px auto 0;
            padding: 6px 24px; border-radius: 20px;
            background: rgba(60,60,80,0.3); border: 1px solid rgba(100,100,130,0.2);
            color: #777799; font-size: 11px; transition: all 0.2s;
        }
        .world-popup__close:hover { color: #aaaacc; border-color: rgba(150,150,180,0.3); }

        /* Loading */
        .game-loading {
            position: fixed; inset: 0; background: #0a0a14;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            z-index: 300; transition: opacity 0.5s;
        }
        .game-loading.hide { opacity: 0; pointer-events: none; }
        .game-loading__title { font-family: 'Pixelify Sans', monospace; font-size: 26px; font-weight: 700; color: #d4a034; margin-bottom: 18px; }
        .game-loading__title span { color: #7eb8da; }
        .game-loading__spinner { width: 32px; height: 32px; border: 3px solid rgba(212,160,52,0.12); border-top-color: #d4a034; border-radius: 50%; animation: spin 1s linear infinite; }
        .game-loading__text { font-size: 11px; color: #444466; margin-top: 12px; }
        @keyframes spin { to { transform: rotate(360deg); } }
    </style>
</head>
<body>
    <div class="game-loading" id="gameLoading">
        <div class="game-loading__title">Hustle<span>Verse</span></div>
        <div class="game-loading__spinner"></div>
        <div class="game-loading__text">Entering world...</div>
    </div>

    <div id="game-wrapper">
        <!-- Top Bar -->
        <div class="game-topbar">
            <a href="/" class="topbar__logo">✦ Hustle<span>Verse</span></a>
            <div class="topbar__center">
                <span class="topbar__world-name" id="worldName">🌲 Enchanted Forest</span>
                <span class="topbar__status" id="connStatus">⚡ Connecting...</span>
            </div>
            <a href="/" class="topbar__back">← Home</a>
        </div>

        <!-- Left: Chat -->
        <div class="panel-chat">
            <div class="panel__header"><span class="panel__header-icon">💬</span> Chat</div>
            <div id="chat-log">
                <div class="chat-msg"><span class="chat-msg__system">Welcome to HustleVerse! Type below to chat.</span></div>
            </div>
            <div class="chat-input-area">
                <input type="text" id="game-chat-input" placeholder="Say something..." maxlength="200" autocomplete="off">
            </div>
        </div>

        <div id="game-canvas-area">
            <div id="game-canvas"></div>
            <div class="zoom-controls">
                <button class="zoom-btn clickable" onclick="window.zoomIn()" title="Zoom In">+</button>
                <button class="zoom-btn zoom-reset clickable" onclick="window.zoomReset()" title="Reset Zoom">1×</button>
                <button class="zoom-btn clickable" onclick="window.zoomOut()" title="Zoom Out">−</button>
            </div>
            <div class="controls-hint">A/D: Walk · Shift+A/D: Run · Space: Jump (×2) · J: Attack</div>
        </div>

        <!-- Right: Players -->
        <div class="panel-right">
            <div class="panel__header"><span class="panel__header-icon">👤</span> Players <span id="playerCount" style="margin-left:auto;color:#4a5566;font-size:9px;">0</span></div>
            <div id="player-list"></div>
            <button class="world-select-trigger clickable" onclick="document.getElementById('world-popup').classList.add('show')">
                🗺️ Switch World
            </button>
        </div>
    </div>

    <!-- World Selector Popup -->
    <div class="world-popup-overlay" id="world-popup">
        <div class="world-popup">
            <div class="world-popup__title">🗺️ Select World</div>
            <div class="world-popup__grid">
                <div class="world-card active clickable" id="card-forest" onclick="window.switchWorld('forest')">
                    <img class="world-card__thumb" src="/assets/hustle-verse/forest.png" alt="Forest">
                    <div class="world-card__info">
                        <div class="world-card__name">🌲 Enchanted Forest</div>
                        <div class="world-card__desc">A mystical forest filled with glowing mushrooms and ancient trees</div>
                    </div>
                </div>
                <div class="world-card clickable" id="card-town" onclick="window.switchWorld('town')">
                    <img class="world-card__thumb" src="/assets/hustle-verse/town.png" alt="Town">
                    <div class="world-card__info">
                        <div class="world-card__name">🏘️ Peaceful Town</div>
                        <div class="world-card__desc">A cozy medieval village with warm lanterns and cobblestone streets</div>
                    </div>
                </div>
            </div>
            <button class="world-popup__close clickable" onclick="document.getElementById('world-popup').classList.remove('show')">Close</button>
        </div>
    </div>

    @vite(['resources/js/game.js'])

    <script>
        window.addEventListener('load', () => {
            setTimeout(() => {
                const l = document.getElementById('gameLoading');
                if (l) l.classList.add('hide');
            }, 1200);
        });

        // Close popup on overlay click
        document.getElementById('world-popup').addEventListener('click', function(e) {
            if (e.target === this) this.classList.remove('show');
        });
    </script>
</body>
</html>
