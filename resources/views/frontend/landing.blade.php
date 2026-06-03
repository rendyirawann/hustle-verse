<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="HustleVerse - A cozy open world where you can chat, explore, and be yourself. Create memories with people from around the world.">
    <title>HustleVerse | Your World. Your People. Your Story.</title>

    <!-- Google Fonts: Press Start 2P (not available locally) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/hustle-landing.css') }}">
</head>
<body>
    <!-- ============================================
         LOADING SCREEN
         ============================================ -->
    <div class="hv-loading" id="loadingScreen">
        <div class="hv-loading__bg"></div>
        <div class="hv-loading__content">
            <div class="hv-loading__logo">
                <span class="hv-loading__star">✦</span>
                <div class="hv-loading__title">Hustle<span>Verse</span><sup>+</sup></div>
                <div class="hv-loading__subtitle">by Hustle Space</div>
            </div>
            <div class="hv-loading__bar-wrap">
                <div class="hv-loading__bar" id="loadingBar"></div>
            </div>
            <div class="hv-loading__text" id="loadingText">Loading world...</div>
            <div class="hv-loading__enter" id="loadingEnter">
                <span class="hv-loading__enter-text">✦ Click to Enter ✦</span>
            </div>
        </div>
        <div class="hv-loading__particles" aria-hidden="true">
            <span></span><span></span><span></span><span></span><span></span>
            <span></span><span></span><span></span><span></span><span></span>
        </div>
    </div>
    <!-- ============================================
         NAVBAR
         ============================================ -->
    <nav class="hv-navbar" id="navbar">
        <div class="hv-navbar__inner">
            <!-- Logo -->
            <a href="/" class="hv-navbar__logo">
                <span class="hv-navbar__logo-star">✦</span>
                <div>
                    <div class="hv-navbar__logo-text">Hustle<span>Verse</span><sup>+</sup></div>
                    <span class="hv-navbar__logo-sub">by Hustle Space</span>
                </div>
            </a>

            <!-- Navigation -->
            <ul class="hv-navbar__nav" id="navMenu">
                <li>
                    <a href="#hero" class="hv-navbar__nav-link active">
                        <span class="nav-icon">🏠</span>
                        <span>Home</span>
                    </a>
                </li>
                <li>
                    <a href="#world" class="hv-navbar__nav-link">
                        <span class="nav-icon">🌍</span>
                        <span>World</span>
                    </a>
                </li>
                <li>
                    <a href="#customize" class="hv-navbar__nav-link">
                        <span class="nav-icon">😊</span>
                        <span>Avatar</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="hv-navbar__nav-link">
                        <span class="nav-icon">🏪</span>
                        <span>Shop</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="hv-navbar__nav-link">
                        <span class="nav-icon">📅</span>
                        <span>Events</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="hv-navbar__nav-link">
                        <span class="nav-icon">📰</span>
                        <span>Blog</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="hv-navbar__nav-link">
                        <span class="nav-icon">📋</span>
                        <span>About</span>
                    </a>
                </li>
            </ul>

            <!-- Actions -->
            <div class="hv-navbar__actions">
                <a href="/admin/login" class="hv-navbar__login">Login</a>
                <a href="/play" class="hv-navbar__cta">Play Now</a>

                <!-- Mobile Toggle -->
                <button class="hv-navbar__mobile-toggle" id="mobileToggle" aria-label="Toggle menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </nav>

    <!-- ============================================
         HERO SECTION
         ============================================ -->
    <section class="hv-hero" id="hero">
        <div class="hv-hero__bg">
            <img src="{{ asset('assets/hustle-verse/hero.png') }}" alt="HustleVerse World">
            <div class="hv-hero__bg-overlay"></div>
        </div>

        <div class="hv-hero__content">
            <div class="hv-hero__text">
                <h1 class="hv-hero__title">
                    Your World.<br>
                    Your People.<br>
                    Your <span class="highlight">Story.</span> <span class="sparkle">✦</span>
                </h1>
                <p class="hv-hero__desc">
                    A cozy open world where you can chat,<br>
                    explore, and be yourself.<br>
                    Create memories with people<br>
                    from around the world.
                </p>
                <div class="hv-hero__buttons">
                    <a href="/play" class="hv-btn-primary" id="enterBtn">
                        Enter HustleVerse
                        <span class="btn-arrow">→</span>
                    </a>
                    <a href="#" class="hv-btn-secondary" id="tourBtn">
                        Watch Tour
                        <span class="btn-play">▶</span>
                    </a>
                </div>
                <div class="hv-hero__online">
                    <span class="hv-hero__online-dot"></span>
                    <span><strong id="onlineCount">1,324</strong> people are exploring right now!</span>
                </div>
            </div>

            <div class="hv-hero__character">
                <img src="{{ asset('assets/hustle-verse/char_1.png') }}" alt="HustleVerse Character">
            </div>
        </div>
    </section>

    <!-- ============================================
         FEATURES + NEWS SECTION
         ============================================ -->
    <section class="hv-features" id="features">
        <div class="hv-features__grid">
            <!-- Features Main Card (Parchment Style) -->
            <div class="hv-features__main hv-animate">
                <!-- Decorative vine corners -->
                <div class="hv-parchment-corner hv-parchment-corner--tl">🌿</div>
                <div class="hv-parchment-corner hv-parchment-corner--tr">🌿</div>
                <div class="hv-parchment-corner hv-parchment-corner--bl">🌿</div>
                <div class="hv-parchment-corner hv-parchment-corner--br">🌿</div>

                <div class="hv-features__cards">
                    <div class="hv-feature-card hv-animate hv-animate-delay-1">
                        <div class="hv-feature-card__badges">
                            <span class="hv-feature-card__badge">❤️</span>
                        </div>
                        <div class="hv-feature-card__icon">
                            <img src="{{ asset('assets/hustle-verse/feature_explore.png') }}" alt="Explore">
                        </div>
                        <h4 class="hv-feature-card__title">Explore Together</h4>
                        <p class="hv-feature-card__desc">Wander through towns, forests, and hidden places. Every corner has something new to discover.</p>
                    </div>
                    <div class="hv-feature-card hv-animate hv-animate-delay-2">
                        <div class="hv-feature-card__badges">
                            <span class="hv-feature-card__badge">💬</span>
                            <span class="hv-feature-card__badge">😊</span>
                        </div>
                        <div class="hv-feature-card__icon">
                            <img src="{{ asset('assets/hustle-verse/feature_chat.png') }}" alt="Chat">
                        </div>
                        <h4 class="hv-feature-card__title">Chat & Connect</h4>
                        <p class="hv-feature-card__desc">Meet new people, start conversations, and build friendships that matter.</p>
                    </div>
                    <div class="hv-feature-card hv-animate hv-animate-delay-3">
                        <div class="hv-feature-card__badges">
                            <span class="hv-feature-card__badge">❤️</span>
                        </div>
                        <div class="hv-feature-card__icon">
                            <img src="{{ asset('assets/hustle-verse/feature_customize.png') }}" alt="Customize">
                        </div>
                        <h4 class="hv-feature-card__title">Customize Yourself</h4>
                        <p class="hv-feature-card__desc">Design your avatar, decorate your space, and express your unique style.</p>
                    </div>
                    <div class="hv-feature-card hv-animate hv-animate-delay-4">
                        <div class="hv-feature-card__badges">
                            <span class="hv-feature-card__badge">❤️</span>
                        </div>
                        <div class="hv-feature-card__icon">
                            <img src="{{ asset('assets/hustle-verse/feature_events.png') }}" alt="Events">
                        </div>
                        <h4 class="hv-feature-card__title">Join Events</h4>
                        <p class="hv-feature-card__desc">Hang out in concerts, games, and seasonal events with amazing communities.</p>
                    </div>
                </div>
            </div>

            <!-- Latest News Sidebar (Dark Navy) -->
            <div class="hv-features__news hv-animate hv-animate-delay-2">
                <div class="hv-features__news-header">
                    <span class="star">✦</span> Latest News
                </div>

                <div class="hv-news-item">
                    <div class="hv-news-item__thumb">
                        <img src="{{ asset('assets/hustle-verse/feature_events.png') }}" alt="Spring Festival">
                    </div>
                    <div class="hv-news-item__content">
                        <span class="hv-news-item__tag hv-news-item__tag--new">NEW</span>
                        <h5 class="hv-news-item__title">Spring Festival Event</h5>
                        <p class="hv-news-item__desc">Celebrate the season with exclusive quests and rewards!</p>
                        <span class="hv-news-item__date">May 20, 2024</span>
                    </div>
                </div>

                <div class="hv-news-item">
                    <div class="hv-news-item__thumb">
                        <img src="{{ asset('assets/hustle-verse/feature_explore.png') }}" alt="Update">
                    </div>
                    <div class="hv-news-item__content">
                        <span class="hv-news-item__tag hv-news-item__tag--update">UPDATE</span>
                        <h5 class="hv-news-item__title">v0.2.0 Update</h5>
                        <p class="hv-news-item__desc">New region, new quests, and quality of life improvements.</p>
                        <span class="hv-news-item__date">May 15, 2024</span>
                    </div>
                </div>

                <div class="hv-news-item">
                    <div class="hv-news-item__thumb">
                        <img src="{{ asset('assets/hustle-verse/gallery_village.png') }}" alt="Dev Diary">
                    </div>
                    <div class="hv-news-item__content">
                        <span class="hv-news-item__tag hv-news-item__tag--news">NEWS</span>
                        <h5 class="hv-news-item__title">Dev Diary #3</h5>
                        <p class="hv-news-item__desc">Behind the scenes of Aethera's world!</p>
                        <span class="hv-news-item__date">May 10, 2024</span>
                    </div>
                </div>

                <a href="#" class="hv-features__news-more">
                    View All News <span>→</span>
                </a>
            </div>
        </div>
    </section>

    <!-- ============================================
         WORLD SECTION
         ============================================ -->
    <section class="hv-world" id="world">
        <div class="hv-world__inner">
            <!-- Game Screenshot -->
            <div class="hv-world__image hv-animate">
                <img src="{{ asset('assets/hustle-verse/in-game-example.png') }}" alt="In-Game Screenshot">

                <!-- Player HUD overlay -->
                <div class="hv-world__player-hud">
                    <div class="hv-hud__avatar">
                        <img src="{{ asset('assets/hustle-verse/char_1alt.png') }}" alt="Player Avatar">
                    </div>
                    <div class="hv-hud__info">
                        <div class="hv-hud__level">Lv. 23</div>
                        <div class="hv-hud-bar">
                            <span class="hv-hud-bar__label hv-hud-bar__label--hp">HP</span>
                            <div class="hv-hud-bar__track">
                                <div class="hv-hud-bar__fill hv-hud-bar__fill--hp"></div>
                            </div>
                            <span class="hv-hud-bar__value">720/720</span>
                        </div>
                        <div class="hv-hud-bar">
                            <span class="hv-hud-bar__label hv-hud-bar__label--mp">MP</span>
                            <div class="hv-hud-bar__track">
                                <div class="hv-hud-bar__fill hv-hud-bar__fill--mp"></div>
                            </div>
                            <span class="hv-hud-bar__value">340/340</span>
                        </div>
                    </div>
                </div>

                <!-- Chat Bubbles -->
                <div class="hv-world__chat-bubbles">
                    <div class="hv-chat-bubble hv-chat-bubble--1">Hi there! 😊</div>
                    <div class="hv-chat-bubble hv-chat-bubble--2">Nice to meet you!</div>
                    <div class="hv-chat-bubble hv-chat-bubble--3">Let's explore!</div>
                </div>

                <!-- Action button -->
                <div class="hv-world__action-btn">+</div>
            </div>

            <!-- Text Content -->
            <div class="hv-world__text hv-animate hv-animate-delay-2">
                <h2>A World<br>Full of Life <span class="sparkle">✦</span></h2>
                <p>
                    From peaceful villages to mysterious ruins,
                    every corner of HustleVerse is filled with stories
                    waiting to be discovered.
                </p>
                <a href="#" class="hv-btn-outline" id="exploreBtn">
                    Explore the World
                    <span>→</span>
                </a>
            </div>
        </div>
    </section>

    <!-- ============================================
         CUSTOMIZE AVATAR & GALLERY
         ============================================ -->
    <section class="hv-customize-gallery" id="customize">
        <div class="hv-customize-gallery__grid">
            <!-- Customize Avatar -->
            <div class="hv-customize hv-animate">
                <h3>Customize Your Avatar <span class="sparkle">✦</span></h3>
                <p>Create a look that's 100% you.<br>Mix & match, change anytime!</p>
                <div class="hv-customize__avatars">
                    <div class="hv-customize__avatar">
                        <img src="{{ asset('assets/hustle-verse/char_1.png') }}" alt="Avatar 1">
                    </div>
                    <div class="hv-customize__avatar">
                        <img src="{{ asset('assets/hustle-verse/char_1alt.png') }}" alt="Avatar 2">
                    </div>
                    <div class="hv-customize__avatar">
                        <img src="{{ asset('assets/hustle-verse/char_1.png') }}" alt="Avatar 3">
                    </div>
                    <div class="hv-customize__avatar">
                        <img src="{{ asset('assets/hustle-verse/char_1alt.png') }}" alt="Avatar 4">
                    </div>
                    <div class="hv-customize__avatar">
                        <img src="{{ asset('assets/hustle-verse/char_1.png') }}" alt="Avatar 5">
                    </div>
                    <div class="hv-customize__avatar">
                        <img src="{{ asset('assets/hustle-verse/char_1alt.png') }}" alt="Avatar 6">
                    </div>
                </div>
                <a href="#" class="hv-btn-outline" id="customizeBtn">
                    Start Customizing
                    <span>→</span>
                </a>
            </div>

            <!-- Gallery -->
            <div class="hv-gallery hv-animate hv-animate-delay-2">
                <h3>Gallery <span class="sparkle">✦</span></h3>
                <div class="hv-gallery__grid">
                    <div class="hv-gallery__item">
                        <img src="{{ asset('assets/hustle-verse/gallery_village.png') }}" alt="Village">
                        <div class="hv-gallery__item-overlay">✦</div>
                    </div>
                    <div class="hv-gallery__item">
                        <img src="{{ asset('assets/hustle-verse/gallery_forest.png') }}" alt="Forest">
                        <div class="hv-gallery__item-overlay">✦</div>
                    </div>
                    <div class="hv-gallery__item">
                        <img src="{{ asset('assets/hustle-verse/gallery_castle.png') }}" alt="Castle">
                        <div class="hv-gallery__item-overlay">✦</div>
                    </div>
                    <div class="hv-gallery__item">
                        <img src="{{ asset('assets/hustle-verse/gallery_harbor.png') }}" alt="Harbor">
                        <div class="hv-gallery__item-overlay">✦</div>
                    </div>
                </div>
                <a href="#" class="hv-btn-outline" id="galleryBtn">
                    View Full Gallery
                    <span>→</span>
                </a>
            </div>
        </div>
    </section>

    <!-- ============================================
         COMMUNITY CTA
         ============================================ -->
    <section class="hv-community" id="community">
        <div class="hv-community__banner hv-animate">
            <div class="hv-community__banner-bg">
                <img src="{{ asset('assets/hustle-verse/community_banner.png') }}" alt="Community">
            </div>

            <!-- Character on the left -->
            <div class="hv-community__character">
                <img src="{{ asset('assets/hustle-verse/char_1alt.png') }}" alt="Community Character">
            </div>

            <div class="hv-community__content">
                <div class="hv-community__text">
                    <h3>Join Our Community!</h3>
                    <p>Chat with other players, share your adventures,<br>and get the latest updates!</p>
                </div>
                <div class="hv-community__buttons">
                    <a href="#" class="hv-community-btn hv-community-btn--discord" id="discordBtn">
                        <span>🎮</span> Join Discord
                    </a>
                    <a href="#" class="hv-community-btn hv-community-btn--twitter" id="twitterBtn">
                        <span>🐦</span> Follow Twitter
                    </a>
                    <a href="#" class="hv-community-btn hv-community-btn--forums" id="forumsBtn">
                        <span>💬</span> Visit Forums
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================
         FOOTER
         ============================================ -->
    <footer class="hv-footer" id="footer">
        <div class="hv-footer__inner">
            <!-- Brand Column -->
            <div class="hv-footer__brand">
                <div class="hv-footer__logo">
                    <span class="hv-footer__logo-star">✦</span>
                    <div>
                        <div class="hv-footer__logo-text">Hustle<span>Verse</span><sup>+</sup></div>
                        <span class="hv-footer__logo-sub">by Hustle Space</span>
                    </div>
                </div>
                <p class="hv-footer__desc">A cozy open world for chatting,<br>exploring, and being yourself.</p>
                <div class="hv-footer__socials">
                    <a href="#" class="hv-footer__social-link" aria-label="Discord">🎮</a>
                    <a href="#" class="hv-footer__social-link" aria-label="Twitter">🐦</a>
                    <a href="#" class="hv-footer__social-link" aria-label="YouTube">▶</a>
                    <a href="#" class="hv-footer__social-link" aria-label="Instagram">📷</a>
                </div>
            </div>

            <!-- World -->
            <div class="hv-footer__column">
                <h4>World</h4>
                <ul>
                    <li><a href="#">Explore</a></li>
                    <li><a href="#">Places</a></li>
                    <li><a href="#">Events</a></li>
                    <li><a href="#">Map</a></li>
                </ul>
            </div>

            <!-- Avatar -->
            <div class="hv-footer__column">
                <h4>Avatar</h4>
                <ul>
                    <li><a href="#">Customize</a></li>
                    <li><a href="#">Outfits</a></li>
                    <li><a href="#">Emotes</a></li>
                    <li><a href="#">Shop</a></li>
                </ul>
            </div>

            <!-- Community -->
            <div class="hv-footer__column">
                <h4>Community</h4>
                <ul>
                    <li><a href="#">Forums</a></li>
                    <li><a href="#">Communities</a></li>
                    <li><a href="#">Leaderboards</a></li>
                    <li><a href="#">Safety</a></li>
                </ul>
            </div>

            <!-- Support -->
            <div class="hv-footer__column">
                <h4>Support</h4>
                <ul>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Careers</a></li>
                    <li><a href="#">Press Kit</a></li>
                    <li><a href="#">Report</a></li>
                </ul>
            </div>
        </div>

        <div class="hv-footer__bottom">
            © 2024 Hustle Space. All rights reserved. <span class="sparkle">✦</span>
        </div>
    </footer>

    <!-- ============================================
         FALLING PETALS (decorative)
         ============================================ -->
    <div class="hv-petals" aria-hidden="true">
        <div class="hv-petal hv-petal--1">🍃</div>
        <div class="hv-petal hv-petal--2">🌸</div>
        <div class="hv-petal hv-petal--3">🍂</div>
        <div class="hv-petal hv-petal--4">🌸</div>
        <div class="hv-petal hv-petal--5">🍃</div>
        <div class="hv-petal hv-petal--6">🌸</div>
        <div class="hv-petal hv-petal--7">🍂</div>
        <div class="hv-petal hv-petal--8">🌸</div>
    </div>

    <!-- ============================================
         FLOATING MEDIA PLAYER
         ============================================ -->
    <div class="hv-player" id="mediaPlayer">
        <!-- Collapsed state (small pill) -->
        <div class="hv-player__pill" id="playerPill">
            <span class="hv-player__pill-icon" id="pillIcon">♫</span>
            <span class="hv-player__pill-eq" id="pillEq">
                <span></span><span></span><span></span>
            </span>
        </div>

        <!-- Expanded state -->
        <div class="hv-player__expanded" id="playerExpanded">
            <div class="hv-player__header">
                <span class="hv-player__header-icon">♫</span>
                <span class="hv-player__header-title">Now Playing</span>
                <button class="hv-player__collapse" id="playerCollapse" aria-label="Collapse player">─</button>
            </div>

            <div class="hv-player__track-info">
                <div class="hv-player__track-art" id="trackArt">
                    <img src="{{ asset('assets/hustle-verse/hero.png') }}" alt="Track Art">
                    <div class="hv-player__track-art-overlay">🎵</div>
                </div>
                <div class="hv-player__track-meta">
                    <div class="hv-player__track-name" id="trackName">bgm_1</div>
                    <div class="hv-player__track-artist">HustleVerse OST</div>
                </div>
            </div>

            <div class="hv-player__progress">
                <div class="hv-player__progress-bar" id="progressBar">
                    <div class="hv-player__progress-fill" id="progressFill"></div>
                    <div class="hv-player__progress-thumb" id="progressThumb"></div>
                </div>
                <div class="hv-player__time">
                    <span id="currentTime">0:00</span>
                    <span id="totalTime">0:00</span>
                </div>
            </div>

            <div class="hv-player__controls">
                <button class="hv-player__btn hv-player__btn--sm" id="btnPrev" aria-label="Previous track" title="Previous">⏮</button>
                <button class="hv-player__btn hv-player__btn--sm" id="btnStop" aria-label="Stop" title="Stop">⏹</button>
                <button class="hv-player__btn hv-player__btn--play" id="btnPlay" aria-label="Play/Pause" title="Play">
                    <span id="playIcon">▶</span>
                </button>
                <button class="hv-player__btn hv-player__btn--sm" id="btnNext" aria-label="Next track" title="Next">⏭</button>
                <div class="hv-player__volume">
                    <span class="hv-player__volume-icon" id="volumeIcon">🔊</span>
                    <input type="range" class="hv-player__volume-slider" id="volumeSlider" min="0" max="100" value="60" aria-label="Volume">
                </div>
            </div>

            <div class="hv-player__playlist" id="playlistContainer">
                <!-- Populated by JS -->
            </div>
        </div>
    </div>

    <!-- ============================================
         SCRIPTS
         ============================================ -->
    <script>
    (function() {
        'use strict';

        /* ============================================
           LOADING SCREEN
           ============================================ */
        const loadingScreen = document.getElementById('loadingScreen');
        const loadingBar = document.getElementById('loadingBar');
        const loadingText = document.getElementById('loadingText');

        const loadingMessages = [
            'Loading world...',
            'Preparing the village...',
            'Summoning characters...',
            'Planting flowers...',
            'Tuning the music box...',
            'Almost there...',
            'Welcome to HustleVerse!'
        ];

        function showLoadingScreen(callback, isInitial) {
            loadingScreen.classList.remove('hide');
            loadingScreen.classList.add('show');
            document.body.style.overflow = 'hidden';

            const enterBtn = document.getElementById('loadingEnter');
            enterBtn.style.display = 'none';
            loadingBar.style.width = '0%';

            let progress = 0;
            const interval = setInterval(() => {
                progress += Math.random() * 15 + 5;
                if (progress >= 100) progress = 100;
                loadingBar.style.width = progress + '%';

                const msgIndex = Math.min(Math.floor(progress / 16), loadingMessages.length - 1);
                loadingText.textContent = loadingMessages[msgIndex];

                if (progress >= 100) {
                    clearInterval(interval);

                    if (isInitial) {
                        // First load: show "Click to Enter" so user gesture unlocks audio
                        loadingText.style.display = 'none';
                        enterBtn.style.display = 'block';

                        function onEnterClick() {
                            enterBtn.removeEventListener('click', onEnterClick);
                            loadingScreen.removeEventListener('click', onEnterClick);
                            loadingScreen.classList.add('hide');
                            loadingScreen.classList.remove('show');
                            document.body.style.overflow = '';
                            loadingText.style.display = '';
                            if (callback) callback();
                        }

                        enterBtn.addEventListener('click', onEnterClick);
                        loadingScreen.addEventListener('click', onEnterClick);
                    } else {
                        // Subsequent loads (Home click): auto dismiss
                        setTimeout(() => {
                            loadingScreen.classList.add('hide');
                            loadingScreen.classList.remove('show');
                            document.body.style.overflow = '';
                            if (callback) callback();
                        }, 600);
                    }
                }
            }, 200);
        }

        // Show loading on initial page load
        showLoadingScreen(() => {
            // Start playing music — this works because it's inside a user click handler
            if (musicPlayer && !musicPlayer.isPlaying) {
                musicPlayer.play();
            }
        }, true);

        /* ============================================
           NAVBAR
           ============================================ */
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 50);
        });

        const mobileToggle = document.getElementById('mobileToggle');
        const navMenu = document.getElementById('navMenu');
        mobileToggle.addEventListener('click', () => {
            navMenu.classList.toggle('mobile-open');
            mobileToggle.classList.toggle('active');
        });

        /* ============================================
           SCROLL ANIMATIONS
           ============================================ */
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

        document.querySelectorAll('.hv-animate').forEach(el => observer.observe(el));

        /* ============================================
           ONLINE COUNT
           ============================================ */
        (function() {
            const el = document.getElementById('onlineCount');
            const base = 1324, variance = 50;
            setInterval(() => {
                const count = base + Math.floor(Math.random() * variance) - Math.floor(variance / 2);
                el.textContent = count.toLocaleString();
            }, 5000);
        })();

        /* ============================================
           NAV LINKS + HOME LOADING
           ============================================ */
        document.querySelectorAll('.hv-navbar__nav-link').forEach(link => {
            link.addEventListener('click', (e) => {
                const href = link.getAttribute('href');
                const isHome = href === '#hero';

                if (isHome) {
                    e.preventDefault();
                    showLoadingScreen(() => {
                        window.scrollTo({ top: 0, behavior: 'auto' });
                    }, false);
                } else if (href && href !== '#' && href.startsWith('#')) {
                    e.preventDefault();
                    const target = document.querySelector(href);
                    if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }

                navMenu.classList.remove('mobile-open');
                mobileToggle.classList.remove('active');
            });
        });

        // Active nav on scroll
        const sections = document.querySelectorAll('section[id]');
        window.addEventListener('scroll', () => {
            let current = '';
            sections.forEach(s => {
                if (window.scrollY >= s.offsetTop - 100) current = s.getAttribute('id');
            });
            document.querySelectorAll('.hv-navbar__nav-link').forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === '#' + current) link.classList.add('active');
            });
        });

        /* ============================================
           FLOATING MEDIA PLAYER
           ============================================ */
        const playlist = [
            { name: 'bgm_1', src: '{{ asset("assets/hustle-verse/bgm_1.mp3") }}' },
            { name: 'bgm_2', src: '{{ asset("assets/hustle-verse/bgm_2.mp3") }}' }
        ];

        const musicPlayer = {
            audio: new Audio(),
            currentIndex: 0,
            isPlaying: false,
            isStopped: true,

            // DOM
            pill: document.getElementById('playerPill'),
            pillIcon: document.getElementById('pillIcon'),
            pillEq: document.getElementById('pillEq'),
            expanded: document.getElementById('playerExpanded'),
            collapseBtn: document.getElementById('playerCollapse'),
            btnPlay: document.getElementById('btnPlay'),
            playIcon: document.getElementById('playIcon'),
            btnStop: document.getElementById('btnStop'),
            btnPrev: document.getElementById('btnPrev'),
            btnNext: document.getElementById('btnNext'),
            trackName: document.getElementById('trackName'),
            trackArt: document.getElementById('trackArt'),
            progressBar: document.getElementById('progressBar'),
            progressFill: document.getElementById('progressFill'),
            progressThumb: document.getElementById('progressThumb'),
            currentTimeEl: document.getElementById('currentTime'),
            totalTimeEl: document.getElementById('totalTime'),
            volumeSlider: document.getElementById('volumeSlider'),
            volumeIcon: document.getElementById('volumeIcon'),
            playlistContainer: document.getElementById('playlistContainer'),
            playerEl: document.getElementById('mediaPlayer'),

            init() {
                this.audio.volume = 0.6;
                this.audio.preload = 'auto';
                this.shuffle();
                this.loadTrack(0);
                this.buildPlaylist();
                this.bindEvents();
                this.playerEl.classList.add('collapsed');
            },

            shuffle() {
                // Fisher-Yates shuffle
                for (let i = playlist.length - 1; i > 0; i--) {
                    const j = Math.floor(Math.random() * (i + 1));
                    [playlist[i], playlist[j]] = [playlist[j], playlist[i]];
                }
            },

            loadTrack(index) {
                this.currentIndex = index;
                this.audio.src = playlist[index].src;
                this.trackName.textContent = playlist[index].name;
                this.updatePlaylistActive();
            },

            play() {
                this.audio.play().then(() => {
                    this.isPlaying = true;
                    this.isStopped = false;
                    this.playIcon.textContent = '⏸';
                    this.btnPlay.setAttribute('title', 'Pause');
                    this.pillEq.classList.add('playing');
                    this.pillIcon.textContent = '♫';
                    this.playerEl.classList.add('is-playing');
                }).catch(() => {
                    // Autoplay blocked, user must interact
                });
            },

            pause() {
                this.audio.pause();
                this.isPlaying = false;
                this.playIcon.textContent = '▶';
                this.btnPlay.setAttribute('title', 'Play');
                this.pillEq.classList.remove('playing');
                this.playerEl.classList.remove('is-playing');
            },

            stop() {
                this.audio.pause();
                this.audio.currentTime = 0;
                this.isPlaying = false;
                this.isStopped = true;
                this.playIcon.textContent = '▶';
                this.btnPlay.setAttribute('title', 'Play');
                this.pillEq.classList.remove('playing');
                this.playerEl.classList.remove('is-playing');
                this.progressFill.style.width = '0%';
                this.progressThumb.style.left = '0%';
                this.currentTimeEl.textContent = '0:00';
            },

            next() {
                let newIndex;
                if (playlist.length > 1) {
                    // Pick a random track that's not the current one
                    do {
                        newIndex = Math.floor(Math.random() * playlist.length);
                    } while (newIndex === this.currentIndex);
                } else {
                    newIndex = 0;
                }
                this.loadTrack(newIndex);
                if (this.isPlaying || !this.isStopped) this.play();
            },

            prev() {
                // If more than 3 seconds in, restart; otherwise go to previous
                if (this.audio.currentTime > 3) {
                    this.audio.currentTime = 0;
                } else {
                    const newIndex = (this.currentIndex - 1 + playlist.length) % playlist.length;
                    this.loadTrack(newIndex);
                }
                if (this.isPlaying || !this.isStopped) this.play();
            },

            toggleExpand() {
                this.playerEl.classList.toggle('collapsed');
            },

            buildPlaylist() {
                this.playlistContainer.innerHTML = '';
                playlist.forEach((track, i) => {
                    const item = document.createElement('div');
                    item.className = 'hv-player__playlist-item' + (i === this.currentIndex ? ' active' : '');
                    item.innerHTML = `<span class="hv-player__playlist-num">${i + 1}.</span>
                                      <span class="hv-player__playlist-name">${track.name}</span>
                                      <span class="hv-player__playlist-icon">♫</span>`;
                    item.addEventListener('click', () => {
                        this.loadTrack(i);
                        this.play();
                    });
                    this.playlistContainer.appendChild(item);
                });
            },

            updatePlaylistActive() {
                this.playlistContainer.querySelectorAll('.hv-player__playlist-item').forEach((item, i) => {
                    item.classList.toggle('active', i === this.currentIndex);
                });
            },

            formatTime(seconds) {
                const m = Math.floor(seconds / 60);
                const s = Math.floor(seconds % 60);
                return m + ':' + (s < 10 ? '0' : '') + s;
            },

            bindEvents() {
                // Play/Pause
                this.btnPlay.addEventListener('click', () => {
                    this.isPlaying ? this.pause() : this.play();
                });

                // Stop
                this.btnStop.addEventListener('click', () => this.stop());

                // Prev/Next
                this.btnPrev.addEventListener('click', () => this.prev());
                this.btnNext.addEventListener('click', () => this.next());

                // Pill click to expand
                this.pill.addEventListener('click', () => this.toggleExpand());

                // Collapse button
                this.collapseBtn.addEventListener('click', () => this.toggleExpand());

                // Volume
                this.volumeSlider.addEventListener('input', (e) => {
                    const vol = e.target.value / 100;
                    this.audio.volume = vol;
                    if (vol === 0) this.volumeIcon.textContent = '🔇';
                    else if (vol < 0.5) this.volumeIcon.textContent = '🔉';
                    else this.volumeIcon.textContent = '🔊';
                });

                // Time update
                this.audio.addEventListener('timeupdate', () => {
                    if (this.audio.duration) {
                        const pct = (this.audio.currentTime / this.audio.duration) * 100;
                        this.progressFill.style.width = pct + '%';
                        this.progressThumb.style.left = pct + '%';
                        this.currentTimeEl.textContent = this.formatTime(this.audio.currentTime);
                    }
                });

                // Duration loaded
                this.audio.addEventListener('loadedmetadata', () => {
                    this.totalTimeEl.textContent = this.formatTime(this.audio.duration);
                });

                // Auto-next on track end
                this.audio.addEventListener('ended', () => this.next());

                // Progress bar click to seek
                this.progressBar.addEventListener('click', (e) => {
                    const rect = this.progressBar.getBoundingClientRect();
                    const pct = (e.clientX - rect.left) / rect.width;
                    this.audio.currentTime = pct * this.audio.duration;
                });

                // Volume icon click to toggle mute
                this.volumeIcon.addEventListener('click', () => {
                    if (this.audio.volume > 0) {
                        this.audio._prevVol = this.audio.volume;
                        this.audio.volume = 0;
                        this.volumeSlider.value = 0;
                        this.volumeIcon.textContent = '🔇';
                    } else {
                        this.audio.volume = this.audio._prevVol || 0.6;
                        this.volumeSlider.value = this.audio.volume * 100;
                        this.volumeIcon.textContent = '🔊';
                    }
                });
            }
        };

        // Initialize player
        musicPlayer.init();

        // Make globally accessible for loading callback
        window.musicPlayer = musicPlayer;

    })();
    </script>
</body>
</html>
