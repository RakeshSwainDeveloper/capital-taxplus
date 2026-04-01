@extends('layouts.app')

@push('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;900&display=swap');

    body, html {
        margin: 0;
        padding: 0;
        background: #020917;
        font-family: 'Inter', sans-serif;
        overflow-x: hidden;
    }

    /* ===== WRAPPER ===== */
    .maintenance-wrapper {
        position: relative;
        min-height: calc(100vh - 80px);
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        padding: 50px 20px;
    }

    /* ===== AMBIENT ORBS ===== */
    .ambient-orb {
        position: absolute;
        border-radius: 50%;
        filter: blur(110px);
        z-index: 0;
        pointer-events: none;
    }
    .orb-1 {
        background: radial-gradient(circle, #00d4ff88, #0044cc44);
        width: 600px; height: 600px;
        top: -200px; left: -200px;
        animation: orbMove 14s ease-in-out infinite alternate;
    }
    .orb-2 {
        background: radial-gradient(circle, #7c3aed66, #0044cc44);
        width: 700px; height: 700px;
        bottom: -250px; right: -200px;
        animation: orbMove 18s ease-in-out infinite alternate-reverse;
    }
    .orb-3 {
        background: radial-gradient(circle, #00ffaa33, #007bff22);
        width: 350px; height: 350px;
        top: 50%; left: 50%;
        transform: translate(-50%, -50%);
        animation: orbMove 10s ease-in-out infinite alternate;
    }
    @keyframes orbMove {
        0%   { transform: translate(0, 0) scale(1); }
        100% { transform: translate(60px, 50px) scale(1.15); }
    }

    /* ===== STAR GRID ===== */
    .star-layer {
        position: absolute;
        inset: 0;
        z-index: 0;
        overflow: hidden;
        pointer-events: none;
    }
    .star {
        position: absolute;
        border-radius: 50%;
        background: white;
        animation: twinkle var(--dur, 4s) ease-in-out infinite alternate;
        opacity: var(--op, 0.3);
    }
    @keyframes twinkle {
        0%   { opacity: var(--op, 0.3); transform: scale(1); }
        100% { opacity: 0.05;           transform: scale(0.5); }
    }

    /* ===== FLOATING PARTICLES ===== */
    .particles {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
    }
    .particle {
        position: absolute;
        border-radius: 50%;
        animation: particleFloat var(--dur, 8s) ease-in-out infinite alternate;
        opacity: 0.5;
    }
    @keyframes particleFloat {
        0%   { transform: translateY(0px)   rotate(0deg); }
        100% { transform: translateY(-70px) rotate(360deg); }
    }

    /* ===== MAIN GLASS CARD ===== */
    .glass-card {
        position: relative;
        z-index: 10;
        background: rgba(6, 18, 52, 0.7);
        backdrop-filter: blur(40px);
        -webkit-backdrop-filter: blur(40px);
        border: 1px solid rgba(0, 212, 255, 0.1);
        border-radius: 32px;
        padding: 60px 56px 52px;
        max-width: 580px;
        width: 92%;
        text-align: center;
        animation: cardEntrance 1.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        transform: translateY(50px);
        opacity: 0;
        box-shadow:
            0 40px 80px rgba(0, 0, 0, 0.6),
            0 0 0 1px rgba(255,255,255,0.04) inset,
            0 1px 0 rgba(255,255,255,0.12) inset;
    }
    /* Rainbow gradient top border */
    .glass-card::before {
        content: '';
        position: absolute;
        top: 0; left: 5%; right: 5%;
        height: 2px;
        background: linear-gradient(90deg, transparent, #00d4ff, #7c3aed, #00d4ff, transparent);
        border-radius: 2px;
        animation: borderShine 3s linear infinite;
        background-size: 200% 100%;
    }
    @keyframes borderShine {
        0%   { background-position: -200% 0; }
        100% { background-position: 200% 0; }
    }
    @keyframes cardEntrance {
        to { transform: translateY(0); opacity: 1; }
    }

    /* ===== CONIC GEAR RING ===== */
    .gear-container {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 40px;
    }
    .gear-outer {
        position: relative;
        width: 120px; height: 120px;
        display: flex; align-items: center; justify-content: center;
    }
    .conic-ring {
        position: absolute;
        inset: -12px;
        border-radius: 50%;
        background: conic-gradient(from 0deg, #00d4ff, #7c3aed, #00d4ff, #007bff, #00d4ff);
        animation: spin 5s linear infinite;
        filter: blur(5px);
        opacity: 0.7;
    }
    .conic-ring-2 {
        position: absolute;
        inset: -4px;
        border-radius: 50%;
        background: rgba(0, 212, 255, 0.12);
        animation: ringPulse 2.5s ease-in-out infinite;
    }
    @keyframes ringPulse {
        0%, 100% { transform: scale(1); opacity: 0.7; }
        50%       { transform: scale(1.2); opacity: 0.2; }
    }
    .icon-wrapper {
        position: relative;
        z-index: 2;
        width: 90px; height: 90px;
        border-radius: 50%;
        background: linear-gradient(135deg, #0052cc, #00c8ff);
        display: flex; align-items: center; justify-content: center;
        box-shadow:
            0 0 40px rgba(0, 180, 255, 0.5),
            0 0 80px rgba(0, 100, 200, 0.25);
    }
    .icon-wrapper svg {
        animation: spin 10s linear infinite;
        stroke: #fff;
    }
    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    /* ===== BADGE ===== */
    .custom-badge {
        display: inline-block;
        background: linear-gradient(135deg, rgba(0,212,255,0.12), rgba(124,58,237,0.12));
        border: 1px solid rgba(0, 212, 255, 0.25);
        color: #67e8f9;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        padding: 7px 22px;
        border-radius: 30px;
        margin-bottom: 24px;
    }

    /* ===== TITLE ===== */
    .custom-title {
        font-size: 3.2rem;
        font-weight: 900;
        letter-spacing: -0.04em;
        line-height: 1.05;
        margin-bottom: 14px;
        background: linear-gradient(90deg, #ffffff 0%, #a5f3fc 50%, #c4b5fd 100%);
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: titleGlow 4s ease-in-out infinite alternate;
    }
    @keyframes titleGlow {
        from { filter: drop-shadow(0 0 10px rgba(0,212,255,0.3)); }
        to   { filter: drop-shadow(0 0 25px rgba(124, 58, 237,0.4)); }
    }
    .custom-subtitle {
        font-size: 1.05rem;
        color: #94a3b8;
        margin-bottom: 0;
        line-height: 1.65;
    }

    /* ===== DIVIDER ===== */
    .card-divider {
        border: none;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(0,212,255,0.2), rgba(124,58,237,0.2), transparent);
        margin: 32px 0;
    }

    /* ===== PROGRESS BAR ===== */
    .progress-section { margin-bottom: 6px; }
    .progress-label {
        display: flex;
        justify-content: space-between;
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #64748b;
        margin-bottom: 10px;
    }
    .progress-label span:last-child { color: #00d4ff; }
    .progress-track {
        background: rgba(255,255,255,0.05);
        border-radius: 9999px;
        height: 10px;
        overflow: hidden;
        border: 1px solid rgba(255,255,255,0.04);
    }
    .progress-fill {
        height: 100%;
        width: 72%;
        border-radius: 9999px;
        background: linear-gradient(90deg, #0066cc, #00d4ff, #7c3aed, #00d4ff);
        background-size: 300% 100%;
        animation: shimmerBar 2.5s linear infinite;
        position: relative;
    }
    .progress-fill::after {
        content: '';
        position: absolute;
        right: 0; top: 50%;
        transform: translateY(-50%);
        width: 14px; height: 14px;
        border-radius: 50%;
        background: #fff;
        box-shadow: 0 0 12px #00d4ff, 0 0 24px #00d4ff;
    }
    @keyframes shimmerBar {
        0%   { background-position: 300% 0; }
        100% { background-position: -300% 0; }
    }

    /* ===== STATUS CHIPS ===== */
    .status-chips {
        display: flex;
        gap: 12px;
        justify-content: center;
        flex-wrap: wrap;
        margin: 28px 0 10px;
    }
    .chip {
        display: flex;
        align-items: center;
        gap: 8px;
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.07);
        border-radius: 30px;
        padding: 8px 16px;
        font-size: 0.8rem;
        color: #94a3b8;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    .chip:hover {
        background: rgba(0,212,255,0.07);
        border-color: rgba(0,212,255,0.2);
        color: #c0e9ff;
    }
    .chip-dot {
        width: 8px; height: 8px;
        border-radius: 50%;
        animation: dotPulse 1.5s ease-in-out infinite;
        flex-shrink: 0;
    }
    .chip-dot.green  { background: #22c55e; box-shadow: 0 0 8px #22c55e; }
    .chip-dot.yellow { background: #f59e0b; box-shadow: 0 0 8px #f59e0b; animation-delay: 0.5s; }
    .chip-dot.blue   { background: #00d4ff; box-shadow: 0 0 8px #00d4ff; animation-delay: 1s; }
    @keyframes dotPulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50%       { opacity: 0.35; transform: scale(0.7); }
    }

    /* ===== RETURN BUTTON ===== */
    .btn-return {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: linear-gradient(135deg, #0052cc, #00c8ff);
        color: #fff !important;
        text-decoration: none;
        padding: 18px 48px;
        border-radius: 9999px;
        font-size: 1rem;
        font-weight: 800;
        letter-spacing: 0.3px;
        box-shadow: 0 8px 30px rgba(0, 120, 255, 0.4), 0 2px 0 rgba(255,255,255,0.15) inset;
        transition: all 0.35s ease;
        position: relative;
        overflow: hidden;
    }
    .btn-return::before {
        content: '';
        position: absolute;
        top: 0; left: -80%;
        width: 60%; height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.25), transparent);
        transform: skewX(-20deg);
        transition: 0.7s ease;
    }
    .btn-return:hover::before { left: 160%; }
    .btn-return:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 40px rgba(0, 150, 255, 0.55);
        color: #fff !important;
    }

    /* ===== FOOTER ===== */
    .custom-footer {
        margin-top: 30px;
        text-align: center;
        font-size: 0.78rem;
        color: #334155;
        font-weight: 500;
        letter-spacing: 0.5px;
        position: relative;
        z-index: 10;
    }
</style>
@endpush

@section('content')
<div class="maintenance-wrapper">

    <!-- Background Orbs -->
    <div class="ambient-orb orb-1"></div>
    <div class="ambient-orb orb-2"></div>
    <div class="ambient-orb orb-3"></div>

    <!-- Star Field -->
    <div class="star-layer">
        <div class="star" style="width:2px;height:2px;top:12%;left:18%;--dur:3s;--op:0.6;"></div>
        <div class="star" style="width:3px;height:3px;top:5%;left:70%;--dur:5s;--op:0.4;"></div>
        <div class="star" style="width:2px;height:2px;top:30%;left:85%;--dur:4s;--op:0.5;"></div>
        <div class="star" style="width:2px;height:2px;top:55%;left:10%;--dur:6s;--op:0.3;"></div>
        <div class="star" style="width:3px;height:3px;top:75%;left:60%;--dur:3.5s;--op:0.5;"></div>
        <div class="star" style="width:2px;height:2px;top:88%;left:30%;--dur:4.5s;--op:0.4;"></div>
        <div class="star" style="width:2px;height:2px;top:20%;left:45%;--dur:7s;--op:0.25;"></div>
        <div class="star" style="width:3px;height:3px;top:65%;left:92%;--dur:5.5s;--op:0.35;"></div>
        <div class="star" style="width:2px;height:2px;top:40%;left:55%;--dur:3s;--op:0.45;"></div>
        <div class="star" style="width:2px;height:2px;top:95%;left:78%;--dur:6s;--op:0.3;"></div>
    </div>

    <!-- Floating Particles -->
    <div class="particles">
        <div class="particle" style="width:6px;height:6px;background:#00d4ff44;top:25%;left:8%;--dur:9s;"></div>
        <div class="particle" style="width:4px;height:4px;background:#7c3aed44;top:60%;left:15%;--dur:12s;"></div>
        <div class="particle" style="width:5px;height:5px;background:#00fff044;top:40%;left:75%;--dur:7s;"></div>
        <div class="particle" style="width:3px;height:3px;background:#00d4ff55;top:70%;left:88%;--dur:10s;"></div>
        <div class="particle" style="width:8px;height:8px;background:#7c3aed33;top:15%;left:90%;--dur:14s;"></div>
    </div>

    <!-- Glass Card -->
    <div class="glass-card">

        <!-- Badge -->
        <div class="custom-badge">⚙&nbsp; Scheduled Maintenance</div>

        <!-- Animated Gear -->
        <div class="gear-container">
            <div class="gear-outer">
                <div class="conic-ring"></div>
                <div class="conic-ring-2"></div>
                <div class="icon-wrapper">
                    <svg xmlns="http://www.w3.org/2000/svg" width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="3"></circle>
                        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06A1.65 1.65 0 0 0 4.74 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Title -->
        <h1 class="custom-title">System Upgrade</h1>
        <p class="custom-subtitle">We are improving your experience. Back online very shortly.</p>

        <hr class="card-divider">

        <!-- Progress -->
        <div class="progress-section">
            <div class="progress-label">
                <span>Upgrade Progress</span>
                <span>72% Complete</span>
            </div>
            <div class="progress-track">
                <div class="progress-fill"></div>
            </div>
        </div>

        <!-- Status Chips -->
        <div class="status-chips">
            <div class="chip"><span class="chip-dot green"></span> Database Updated</div>
            <div class="chip"><span class="chip-dot yellow"></span> Security Patch</div>
            <div class="chip"><span class="chip-dot blue"></span> Performance Boost</div>
        </div>

        <hr class="card-divider">

        <p class="custom-subtitle" style="font-size:0.92rem;color:#475569;margin-bottom:36px;">
            Capital Taxplus is undergoing scheduled maintenance to deliver a faster, more secure tax filing experience. Thank you for your patience!
        </p>

        <!-- Return Button -->
        <a href="{{ url('/') }}" class="btn-return">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"></polyline>
            </svg>
            Return to Homepage
        </a>

    </div>

    <!-- Footer -->
    <div class="custom-footer">
        &copy; {{ date('Y') }} Capital Taxplus &mdash; All rights reserved.
    </div>

</div>
@endsection