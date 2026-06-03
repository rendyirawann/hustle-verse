/**
 * HustleVerse Game - Main Entry Point
 * Single-screen virtual chat platformer.
 */
import Phaser from 'phaser';
import BootScene from './game/BootScene';
import GameScene from './game/GameScene';

// Wait for DOM to get the canvas container size
const container = document.getElementById('game-canvas');
const w = container?.clientWidth || 960;
const h = container?.clientHeight || 540;

const config = {
    type: Phaser.AUTO,
    parent: 'game-canvas',
    width: w,
    height: h,
    pixelArt: true,
    roundPixels: true,
    antialias: false,
    backgroundColor: '#0d0d1a',
    scale: {
        mode: Phaser.Scale.RESIZE,
        autoCenter: Phaser.Scale.CENTER_BOTH,
    },
    physics: {
        default: 'arcade',
        arcade: {
            gravity: { y: 800 },
            debug: false,
        },
    },
    scene: [BootScene, GameScene],
};

const game = new Phaser.Game(config);
window.__HUSTLE_GAME = game;
