@extends('app')

@section('title', 'Rebranding en cours — Smart Vision')

@section('content')
<style>
    :root {
        --sv-black: #0a0a0a;
        --sv-red: #c51718;
    }

    body {
        background: var(--sv-black);
        color: #fff;
        overflow-x: hidden;
    }

    .coming-wrapper {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        padding: 60px 20px;
        background: radial-gradient(circle at 20% 30%, rgba(197, 23, 24, .18), transparent 45%),
                    radial-gradient(circle at 80% 70%, rgba(197, 23, 24, .12), transparent 45%),
                    var(--sv-black);
        overflow: hidden;
    }

    .coming-inner {
        position: relative;
        z-index: 2;
        max-width: 820px;
        text-align: center;
    }

    /* Badge statut en haut */
    .coming-badge {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 8px 18px;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 50px;
        font-size: .8rem;
        letter-spacing: .15em;
        text-transform: uppercase;
        color: #ddd;
        margin-bottom: 32px;
        background: rgba(255,255,255,.03);
        backdrop-filter: blur(6px);
    }

    .coming-badge .dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--sv-red);
        box-shadow: 0 0 0 0 rgba(197,23,24,.7);
        animation: pulse 1.8s infinite;
    }

    @keyframes pulse {
        0%   { box-shadow: 0 0 0 0 rgba(197,23,24,.6); }
        70%  { box-shadow: 0 0 0 12px rgba(197,23,24,0); }
        100% { box-shadow: 0 0 0 0 rgba(197,23,24,0); }
    }

    /* Logo */
    .coming-logo {
        font-size: clamp(2.2rem, 6vw, 3.4rem);
        font-weight: 800;
        letter-spacing: -0.02em;
        margin-bottom: 12px;
        line-height: 1;
    }

    .coming-logo span {
        color: var(--sv-red);
    }

    .coming-tagline {
        font-size: .95rem;
        letter-spacing: .25em;
        text-transform: uppercase;
        color: #888;
        margin-bottom: 50px;
    }

    /* Compte à rebours */
    .countdown {
        display: flex;
        justify-content: center;
        gap: 16px;
        margin-bottom: 50px;
        flex-wrap: wrap;
    }

    .countdown-item {
        min-width: 88px;
        padding: 18px 12px;
        background: rgba(255,255,255,.04);
        border: 1px solid rgba(255,255,255,.08);
        border-radius: 14px;
        transition: all .3s ease;
    }

    .countdown-item:hover {
        border-color: var(--sv-red);
        transform: translateY(-4px);
    }

    .countdown-number {
        font-size: 2.2rem;
        font-weight: 800;
        line-height: 1;
        color: #fff;
        font-variant-numeric: tabular-nums;
    }

    .countdown-label {
        font-size: .72rem;
        text-transform: uppercase;
        letter-spacing: .15em;
        color: #888;
        margin-top: 8px;
    }

    /* Barre de progression */
    .progress-wrap {
        max-width: 520px;
        margin: 0 auto 45px;
    }

    .progress-info {
        display: flex;
        justify-content: space-between;
        font-size: .8rem;
        color: #999;
        margin-bottom: 10px;
        letter-spacing: .05em;
    }

    .progress-bar {
        height: 6px;
        background: rgba(255,255,255,.08);
        border-radius: 50px;
        overflow: hidden;
        position: relative;
    }

    .progress-fill {
        height: 100%;
        width: 0%;
        background: linear-gradient(90deg, var(--sv-red), #ff5a5b);
        border-radius: 50px;
        transition: width 1.2s ease-out;
        position: relative;
    }

    .progress-fill::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,.4), transparent);
        animation: shimmer 2s infinite;
    }

    @keyframes shimmer {
        0%   { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
    }

    /* Contact / sociaux */
    .coming-contact {
        display: flex;
        justify-content: center;
        gap: 30px;
        flex-wrap: wrap;
        padding-top: 35px;
        border-top: 1px solid rgba(255,255,255,.08);
        font-size: .9rem;
    }

    .coming-contact a {
        color: #ccc;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: color .3s;
    }

    .coming-contact a:hover {
        color: var(--sv-red);
    }

    /* Halos décoratifs */
    .glow-line {
        position: absolute;
        width: 300px;
        height: 300px;
        border-radius: 50%;
        filter: blur(120px);
        opacity: .35;
        z-index: 1;
        pointer-events: none;
    }

    .glow-line.one {
        background: var(--sv-red);
        top: -100px;
        left: -100px;
        animation: float 8s ease-in-out infinite;
    }

    .glow-line.two {
        background: var(--sv-red);
        bottom: -100px;
        right: -100px;
        animation: float 10s ease-in-out infinite reverse;
    }

    @keyframes float {
        0%, 100% { transform: translate(0, 0); }
        50%      { transform: translate(30px, 40px); }
    }

    /* Responsive */
    @media (max-width: 576px) {
        .countdown-item { min-width: 70px; padding: 14px 8px; }
        .countdown-number { font-size: 1.6rem; }
    }
</style>

<section class="coming-wrapper">
    <div class="glow-line one"></div>
    <div class="glow-line two"></div>

    <div class="coming-inner">

        {{-- Badge statut en haut --}}
        <div class="coming-badge">
            <span class="dot"></span>
            Rebranding en cours
        </div>

        {{-- Logo --}}
        <h1 class="coming-logo">Smart<span>Vision</span></h1>
        <p class="coming-tagline">Branding · Communication · Corporate</p>

        {{-- Compte à rebours --}}
        <div class="countdown" id="countdown">
            <div class="countdown-item">
                <div class="countdown-number" id="days">00</div>
                <div class="countdown-label">Jours</div>
            </div>
            <div class="countdown-item">
                <div class="countdown-number" id="hours">00</div>
                <div class="countdown-label">Heures</div>
            </div>
            <div class="countdown-item">
                <div class="countdown-number" id="minutes">00</div>
                <div class="countdown-label">Minutes</div>
            </div>
            <div class="countdown-item">
                <div class="countdown-number" id="seconds">00</div>
                <div class="countdown-label">Secondes</div>
            </div>
        </div>

        {{-- Barre de progression --}}
        <div class="progress-wrap">
            <div class="progress-info">
                <span>Progression du rebranding</span>
                <span id="progressText">0%</span>
            </div>
            <div class="progress-bar">
                <div class="progress-fill" id="progressFill"></div>
            </div>
        </div>

        {{-- Contact --}}
        <div class="coming-contact">
            <a href="mailto:contact@smartvision-ml.com">
                <i class="fa-solid fa-envelope"></i> contact@smartvision-ml.com
            </a>
            <a href="tel:+22378187300">
                <i class="fa-solid fa-phone"></i> +223 78-18-73-00
            </a>
            <a href="https://ml.linkedin.com/company/smarts-vision" target="_blank">
                <i class="fa-brands fa-linkedin"></i> LinkedIn
            </a>
        </div>

    </div>
</section>

<script>
    // === Compte à rebours — date cible du lancement ===
    // ⚠️ Modifiez cette date selon votre planning
    const launchDate = new Date("2026-01-31T00:00:00").getTime();

    function updateCountdown() {
        const now = new Date().getTime();
        const diff = launchDate - now;

        if (diff <= 0) {
            document.getElementById('countdown').innerHTML =
                '<div class="countdown-item" style="min-width:auto;padding:20px 40px;">' +
                '<div class="countdown-number" style="color:var(--sv-red);">Bientôt en ligne</div>' +
                '</div>';
            return;
        }

        const days    = Math.floor(diff / (1000 * 60 * 60 * 24));
        const hours   = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((diff % (1000 * 60)) / 1000);

        document.getElementById('days').textContent    = String(days).padStart(2, '0');
        document.getElementById('hours').textContent   = String(hours).padStart(2, '0');
        document.getElementById('minutes').textContent = String(minutes).padStart(2, '0');
        document.getElementById('seconds').textContent = String(seconds).padStart(2, '0');
    }

    updateCountdown();
    setInterval(updateCountdown, 1000);

    // === Barre de progression animée ===
    // Ajustez le pourcentage selon l'avancement réel
    const progressPercent = 72;
    window.addEventListener('load', () => {
        setTimeout(() => {
            document.getElementById('progressFill').style.width = progressPercent + '%';
            let count = 0;
            const text = document.getElementById('progressText');
            const interval = setInterval(() => {
                count++;
                text.textContent = count + '%';
                if (count >= progressPercent) clearInterval(interval);
            }, 1200 / progressPercent);
        }, 300);
    });
</script>
@endsection
