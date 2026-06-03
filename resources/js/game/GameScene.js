/**
 * GameScene — Single-Screen Virtual Chat Platformer
 * Full-screen faded background scenery with invisible colliders.
 * Controls: A/D walk, Shift+A/D run, Space jump, Space×2 double jump, J attack
 */
import Phaser from 'phaser';

const WS_URL = 'ws://localhost:8081/ws';

// Platform layouts scanned from actual background images (percentages of W/H)
// Each: [x%, y%, w%] — x% = left edge, y% = surface top, w% = width
const MAP_PLATFORMS = {
    forest: [
        // Bottom ground strip (full width grass ~77.6%)
        [0, 0.77, 1.0],
        // Left ground ledge (elevated, with tree)
        [0, 0.46, 0.10],
        [0.04, 0.46, 0.13],
        // Right ground ledge (elevated)
        [0.83, 0.46, 0.17],
        // Top-left floating platform
        [0.25, 0.39, 0.22],
        // Top-right floating platform
        [0.58, 0.40, 0.11],
        // Mid-left floating platform
        [0.26, 0.605, 0.08],
        // Mid-right small platform
        [0.69, 0.57, 0.06],
    ],
    town: [
        // Bottom ground (full width ~84%)
        [0, 0.84, 1.0],
        // Left wall ledge
        [0, 0.59, 0.15],
        // Right wall ledge
        [0.88, 0.56, 0.12],
        // Upper right large platform
        [0.76, 0.365, 0.18],
        // Mid-left platforms (stone)
        [0.33, 0.44, 0.13],
        // Center platform
        [0.57, 0.475, 0.08],
        // Lower-center platform
        [0.60, 0.645, 0.13],
        // Center-left lower
        [0.37, 0.705, 0.11],
    ],
};

export default class GameScene extends Phaser.Scene {
    constructor() {
        super({ key: 'GameScene' });
        this.player = null;
        this.otherPlayers = {};
        this.ws = null;
        this.playerName = 'Player_' + Math.floor(Math.random() * 9999);
        this.isConnected = false;
        this.chatBubbles = {};
        this.lastSentPos = { x: 0, y: 0 };
        this.moveThrottle = 0;
        this.isAttacking = false;
        this.currentWorld = 'forest';
        this.bgImage = null;
        this.jumpCount = 0;
        this.maxJumps = 2; // Double jump
    }

    create() {
        const W = this.scale.width;
        const H = this.scale.height;

        this.physics.world.setBounds(0, 0, W, H);
        this.cameras.main.setBounds(0, 0, W, H);
        this.cameras.main.setBackgroundColor('#0a0e14');

        // === Background — FULL SCREEN, faded scenery ===
        this.bgImage = this.add.image(W / 2, H / 2, 'map_forest')
            .setDisplaySize(W, H)
            .setDepth(0)
            .setAlpha(0.55); // Faded

        // === Platforms (invisible colliders matching the bg image) ===
        this.platforms = this.physics.add.staticGroup();
        this.buildPlatforms(W, H);

        // === Player ===
        this.player = this.physics.add.sprite(W * 0.15, H * 0.60, 'idle_0');
        this.player.setScale(0.55);
        this.player.setCollideWorldBounds(true);
        this.player.setDepth(10);
        this.player.play('char_idle');
        this.player.body.setSize(40, 110);
        this.player.body.setOffset(45, 50);
        this.player.setBounce(0.02);
        this.player.setMaxVelocity(280, 600);

        this.physics.add.collider(this.player, this.platforms, () => {
            if (this.player.body.blocked.down) this.jumpCount = 0;
        });

        // Player name
        this.playerLabel = this.add.text(0, 0, this.playerName, {
            fontFamily: '"Pixelify Sans", monospace',
            fontSize: '9px', color: '#d4a034',
            stroke: '#000', strokeThickness: 3,
        }).setOrigin(0.5, 1).setDepth(20);

        // === Input ===
        this.cursors = this.input.keyboard.createCursorKeys();
        this.wasd = this.input.keyboard.addKeys({
            left: Phaser.Input.Keyboard.KeyCodes.A,
            right: Phaser.Input.Keyboard.KeyCodes.D,
            attack: Phaser.Input.Keyboard.KeyCodes.J,
            crouch: Phaser.Input.Keyboard.KeyCodes.S,
        });
        this.spaceKey = this.input.keyboard.addKey(Phaser.Input.Keyboard.KeyCodes.SPACE);
        this.shiftKey = this.input.keyboard.addKey(Phaser.Input.Keyboard.KeyCodes.SHIFT);

        // === Camera zoom + follow ===
        this.zoomLevel = 1;
        this.cameras.main.startFollow(this.player, true, 0.1, 0.1);
        this.cameras.main.setFollowOffset(0, 0);

        // Zoom buttons via DOM
        window.zoomIn = () => {
            this.zoomLevel = Math.min(this.zoomLevel + 0.25, 2.5);
            this.cameras.main.zoomTo(this.zoomLevel, 200);
        };
        window.zoomOut = () => {
            this.zoomLevel = Math.max(this.zoomLevel - 0.25, 0.5);
            this.cameras.main.zoomTo(this.zoomLevel, 200);
        };
        window.zoomReset = () => {
            this.zoomLevel = 1;
            this.cameras.main.zoomTo(1, 200);
        };

        // === Connect ===
        this.connectWebSocket();
        this.setupChatInput();

        // === World Switch ===
        window.switchWorld = (worldName) => {
            this.currentWorld = worldName;
            const names = { forest: '🌲 Enchanted Forest', town: '🏘️ Peaceful Town' };
            const el = document.getElementById('worldName');
            if (el) el.textContent = names[worldName] || worldName;

            // Switch bg
            const W = this.scale.width, H = this.scale.height;
            this.bgImage.setTexture(`map_${worldName}`);
            this.bgImage.setDisplaySize(W, H);

            // Rebuild platforms for new map
            this.platforms.clear(true, true);
            this.buildPlatforms(W, H);
            this.physics.add.collider(this.player, this.platforms, () => {
                if (this.player.body.blocked.down) this.jumpCount = 0;
            });
            // Reposition player
            this.player.setPosition(W * 0.12, H * 0.65);
            this.player.setVelocity(0, 0);

            // Recollide other players
            Object.values(this.otherPlayers).forEach(({ sprite }) => {
                this.physics.add.collider(sprite, this.platforms);
            });

            this.addChatMessage(null, `Moved to ${names[worldName]}`, true);

            // Update cards
            document.querySelectorAll('.world-card').forEach(c => c.classList.remove('active'));
            const card = document.getElementById(`card-${worldName}`);
            if (card) card.classList.add('active');

            document.getElementById('world-popup')?.classList.remove('show');
        };
    }

    buildPlatforms(W, H) {
        const layout = MAP_PLATFORMS[this.currentWorld] || MAP_PLATFORMS.forest;
        layout.forEach(([xPct, yPct, wPct]) => {
            const px = xPct * W + (wPct * W) / 2;
            const py = yPct * H;
            const pw = wPct * W;
            const ph = 14;
            const plat = this.add.rectangle(px, py, pw, ph, 0x000000, 0);
            this.physics.add.existing(plat, true);
            this.platforms.add(plat);
        });
    }

    // === Chat ===
    addChatMessage(sender, message, isSystem = false) {
        const log = document.getElementById('chat-log');
        if (!log) return;
        const div = document.createElement('div');
        div.className = 'chat-msg';
        div.innerHTML = isSystem
            ? `<span class="chat-msg__system">${message}</span>`
            : `<span class="chat-msg__name">${sender}:</span> ${message}`;
        log.appendChild(div);
        log.scrollTop = log.scrollHeight;
        while (log.children.length > 100) log.removeChild(log.firstChild);
    }

    updatePlayerList() {
        const list = document.getElementById('player-list');
        const count = document.getElementById('playerCount');
        if (!list) return;
        list.innerHTML = '';
        const s = document.createElement('div');
        s.className = 'player-item';
        s.innerHTML = `<span class="player-dot"></span><span class="player-item__name">${this.playerName}</span><span class="player-item__you">YOU</span>`;
        list.appendChild(s);
        Object.values(this.otherPlayers).forEach(({ name }) => {
            const d = document.createElement('div');
            d.className = 'player-item';
            d.innerHTML = `<span class="player-dot"></span><span class="player-item__name">${name || '???'}</span>`;
            list.appendChild(d);
        });
        if (count) count.textContent = Object.keys(this.otherPlayers).length + 1;
    }

    // === WebSocket ===
    connectWebSocket() {
        try {
            this.ws = new WebSocket(WS_URL);
            this.ws.onopen = () => {
                this.isConnected = true;
                const el = document.getElementById('connStatus');
                if (el) { el.textContent = '🟢 Connected'; el.className = 'topbar__status connected'; }
                this.sendWS('join', { name: this.playerName });
                this.addChatMessage(null, 'Connected!', true);
                this.updatePlayerList();
            };
            this.ws.onmessage = (e) => { try { this.handleServerMessage(JSON.parse(e.data)); } catch {} };
            this.ws.onclose = () => {
                this.isConnected = false;
                const el = document.getElementById('connStatus');
                if (el) { el.textContent = '🔴 Disconnected'; el.className = 'topbar__status'; }
                this.addChatMessage(null, 'Disconnected. Reconnecting...', true);
                this.time.delayedCall(3000, () => this.connectWebSocket());
            };
            this.ws.onerror = () => {
                const el = document.getElementById('connStatus');
                if (el) { el.textContent = '🔴 No Server'; el.className = 'topbar__status'; }
            };
        } catch {
            const el = document.getElementById('connStatus');
            if (el) { el.textContent = '🔴 No Server'; el.className = 'topbar__status'; }
        }
    }

    sendWS(type, data = {}) {
        if (this.ws?.readyState === WebSocket.OPEN) this.ws.send(JSON.stringify({ type, data }));
    }

    handleServerMessage(msg) {
        switch (msg.type) {
            case 'player_joined':
                this.addOtherPlayer(msg.data);
                this.addChatMessage(null, `${msg.data.name || 'Someone'} joined`, true);
                this.updatePlayerList(); break;
            case 'player_list':
                msg.data?.forEach(p => this.addOtherPlayer(p));
                this.updatePlayerList(); break;
            case 'player_moved': this.moveOtherPlayer(msg.data); break;
            case 'player_chat':
                this.addChatMessage(msg.data.name || msg.data.id, msg.data.message);
                this.showChatBubble(msg.data.id, msg.data.message); break;
            case 'player_left':
                const n = this.otherPlayers[msg.data.id]?.name || 'Someone';
                this.removeOtherPlayer(msg.data.id);
                this.addChatMessage(null, `${n} left`, true);
                this.updatePlayerList(); break;
        }
    }

    addOtherPlayer(data) {
        if (this.otherPlayers[data.id]) return;
        const W = this.scale.width, H = this.scale.height;
        const sp = this.physics.add.sprite(data.x || W / 2, data.y || H * 0.65, 'idle_0');
        sp.setScale(0.55).setDepth(9);
        sp.play('char_idle');
        sp.setCollideWorldBounds(true);
        this.physics.add.collider(sp, this.platforms);
        const lb = this.add.text(0, 0, data.name || '???', {
            fontFamily: '"Pixelify Sans", monospace', fontSize: '7px',
            color: '#88aaff', stroke: '#000', strokeThickness: 3,
        }).setOrigin(0.5, 1).setDepth(20);
        this.otherPlayers[data.id] = { sprite: sp, label: lb, name: data.name };
    }

    moveOtherPlayer(data) {
        const o = this.otherPlayers[data.id]; if (!o) return;
        if (data.x > o.sprite.x + 2) o.sprite.setFlipX(true);
        else if (data.x < o.sprite.x - 2) o.sprite.setFlipX(false);
        this.tweens.add({ targets: o.sprite, x: data.x, y: data.y, duration: 100 });
        if (o.sprite.anims.currentAnim?.key !== 'char_walk') o.sprite.play('char_walk');
        if (o._t) clearTimeout(o._t);
        o._t = setTimeout(() => { if (o.sprite.active) o.sprite.play('char_idle'); }, 300);
    }

    removeOtherPlayer(id) {
        const o = this.otherPlayers[id]; if (!o) return;
        o.sprite.destroy(); o.label.destroy();
        if (this.chatBubbles[id]) { this.chatBubbles[id].destroy(); delete this.chatBubbles[id]; }
        delete this.otherPlayers[id];
    }

    showChatBubble(id, msg) {
        const t = id === 'self' ? this.player : this.otherPlayers[id]?.sprite;
        if (this.chatBubbles[id]) this.chatBubbles[id].destroy();
        if (t) {
            const b = this.add.text(t.x, t.y - 38, msg, {
                fontFamily: '"Nunito", sans-serif', fontSize: '8px',
                color: '#fff', backgroundColor: '#222244dd',
                padding: { x: 4, y: 2 }, wordWrap: { width: 120 },
            }).setOrigin(0.5, 1).setDepth(50);
            this.chatBubbles[id] = b;
            this.time.delayedCall(5000, () => {
                if (b.active) b.destroy();
                if (this.chatBubbles[id] === b) delete this.chatBubbles[id];
            });
        }
    }

    setupChatInput() {
        const ci = document.getElementById('game-chat-input');
        if (!ci) return;
        ci.addEventListener('keydown', (e) => {
            e.stopPropagation();
            if (e.key === 'Enter' && ci.value.trim()) {
                const m = ci.value.trim();
                this.sendWS('chat', { message: m });
                this.addChatMessage(this.playerName, m);
                this.showChatBubble('self', m);
                ci.value = '';
            }
        });
        ci.addEventListener('focus', () => { this.input.keyboard.enabled = false; });
        ci.addEventListener('blur', () => { this.input.keyboard.enabled = true; });
    }

    update(time, delta) {
        if (!this.player) return;

        const onGround = this.player.body.blocked.down || this.player.body.touching.down;
        if (onGround) this.jumpCount = 0;

        const isShift = this.shiftKey.isDown;
        const walkSpeed = 140;
        const runSpeed = 240;
        const speed = isShift ? runSpeed : walkSpeed;
        let moving = false;

        // === Left / Right ===
        if (this.cursors.left.isDown || this.wasd.left.isDown) {
            this.player.setVelocityX(-speed);
            this.player.setFlipX(false);
            moving = true;
        } else if (this.cursors.right.isDown || this.wasd.right.isDown) {
            this.player.setVelocityX(speed);
            this.player.setFlipX(true);
            moving = true;
        } else {
            this.player.setVelocityX(0);
        }

        // === Jump (Space) — double jump ===
        if (Phaser.Input.Keyboard.JustDown(this.spaceKey)) {
            if (this.jumpCount < this.maxJumps) {
                const jumpForce = this.jumpCount === 0 ? -380 : -320;
                this.player.setVelocityY(jumpForce);
                this.jumpCount++;
            }
        }

        // === Attack (J) ===
        if (Phaser.Input.Keyboard.JustDown(this.wasd.attack) && !this.isAttacking) {
            this.isAttacking = true;
            this.player.play('char_attack', true);
            this.player.once('animationcomplete-char_attack', () => { this.isAttacking = false; });
        }

        // === Crouch (S) ===
        if (this.wasd.crouch.isDown && onGround && !this.isAttacking) {
            this.player.setVelocityX(0);
            if (this.player.anims.currentAnim?.key !== 'char_crouch') this.player.play('char_crouch');
        }
        // === Animation ===
        else if (!this.isAttacking) {
            if (!onGround) {
                if (this.player.anims.currentAnim?.key !== 'char_jump') this.player.play('char_jump', true);
            } else if (moving && isShift) {
                if (this.player.anims.currentAnim?.key !== 'char_run') this.player.play('char_run');
            } else if (moving) {
                if (this.player.anims.currentAnim?.key !== 'char_walk') this.player.play('char_walk');
            } else {
                if (this.player.anims.currentAnim?.key !== 'char_idle') this.player.play('char_idle');
            }
        }

        // === Labels + Bubbles ===
        this.playerLabel.setPosition(this.player.x, this.player.y - 42);
        Object.values(this.otherPlayers).forEach(({ sprite, label }) => {
            if (sprite.active && label.active) label.setPosition(sprite.x, sprite.y - 42);
        });
        Object.entries(this.chatBubbles).forEach(([id, b]) => {
            if (!b.active) return;
            const t = id === 'self' ? this.player : this.otherPlayers[id]?.sprite;
            if (t) b.setPosition(t.x, t.y - 55);
        });

        // === Send pos ===
        this.moveThrottle += delta;
        if (this.moveThrottle > 50 && this.isConnected) {
            this.moveThrottle = 0;
            const px = Math.round(this.player.x), py = Math.round(this.player.y);
            if (px !== this.lastSentPos.x || py !== this.lastSentPos.y) {
                this.sendWS('move', { x: px, y: py });
                this.lastSentPos = { x: px, y: py };
            }
        }
    }
}
