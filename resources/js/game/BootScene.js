/**
 * BootScene - Loads forest.png and town.png backgrounds + character frames
 */
import Phaser from 'phaser';

const FRAME_DEFS = {
    idle: 4, walk: 4, run: 4, jump: 3,
    attack: 4, crouch: 4, sit: 2, hurt: 4, dead: 4,
};

export default class BootScene extends Phaser.Scene {
    constructor() { super({ key: 'BootScene' }); }

    preload() {
        const { width, height } = this.cameras.main;
        const cx = width / 2, cy = height / 2;
        this.cameras.main.setBackgroundColor('#0d0d1a');

        this.add.text(cx, cy - 50, '⚔ HustleVerse ⚔', {
            fontFamily: '"Pixelify Sans", monospace',
            fontSize: '28px', color: '#d4a034', fontStyle: 'bold',
        }).setOrigin(0.5);

        this.add.rectangle(cx, cy, 260, 8, 0x222244).setOrigin(0.5);
        const bar = this.add.rectangle(cx - 128, cy, 0, 5, 0xd4a034).setOrigin(0, 0.5);
        const txt = this.add.text(cx, cy + 24, 'Loading...', {
            fontFamily: '"Nunito", sans-serif', fontSize: '11px', color: '#555577',
        }).setOrigin(0.5);

        this.load.on('progress', v => { bar.width = 256 * v; });
        this.load.on('complete', () => { txt.setText('Ready!'); });

        // Character frames
        const base = '/assets/hustle-verse/sprites';
        for (const [anim, count] of Object.entries(FRAME_DEFS)) {
            for (let i = 0; i < count; i++) {
                this.load.image(`${anim}_${i}`, `${base}/${anim}_${i}.png`);
            }
        }

        // Map backgrounds — the actual platformer images
        this.load.image('map_forest', '/assets/hustle-verse/forest.png');
        this.load.image('map_town', '/assets/hustle-verse/town.png');
    }

    create() {
        const rates = { idle: 6, walk: 8, run: 10, jump: 8, attack: 10, crouch: 6, sit: 4, hurt: 8, dead: 6 };
        const once = { jump: true, attack: true, hurt: true, dead: true };
        for (const [anim, count] of Object.entries(FRAME_DEFS)) {
            const frames = [];
            for (let i = 0; i < count; i++) frames.push({ key: `${anim}_${i}` });
            this.anims.create({
                key: `char_${anim}`, frames,
                frameRate: rates[anim] || 8,
                repeat: once[anim] ? 0 : -1,
            });
        }
        this.time.delayedCall(300, () => this.scene.start('GameScene'));
    }
}
