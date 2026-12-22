@props(['duration' => 3000, 'version' => config('ffmix.version', '1.0.0')])

<!-- Splash Screen Overlay -->
<div id="splash-screen" 
     class="fixed inset-0 z-[100] flex items-center justify-center"
     style="background: #090b0f;"
     role="img" 
     aria-label="ffMix loading screen"
     data-splash-duration="{{ $duration }}">
    
    <div class="splash-container relative flex flex-col items-center gap-8 px-6">
        
        <!-- Animated Logo Container -->
        <div class="splash-logo relative" aria-hidden="true">
            
            <!-- Ambient glow rings -->
            <div class="splash-rings absolute inset-0 -inset-20 pointer-events-none">
                <div class="ring ring-1 absolute inset-0 rounded-full border-2 border-cyan-500/20"></div>
                <div class="ring ring-2 absolute inset-0 rounded-full border-2 border-cyan-500/15"></div>
                <div class="ring ring-3 absolute inset-0 rounded-full border-2 border-cyan-500/10"></div>
            </div>
            
            <!-- Main Logo -->
            <svg class="splash-logo-svg w-[280px] h-[70px] max-w-[90vw]" 
                 viewBox="0 0 200 50" 
                 fill="none" 
                 xmlns="http://www.w3.org/2000/svg"
                 role="img"
                 aria-label="ffMix v{{ $version }}">
                
                <defs>
                    <linearGradient id="splashBrandGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#22d3ee"/>
                        <stop offset="50%" stop-color="#06b6d4"/>
                        <stop offset="100%" stop-color="#0891b2"/>
                    </linearGradient>
                    
                    <linearGradient id="splashFfGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#67e8f9"/>
                        <stop offset="100%" stop-color="#06b6d4"/>
                    </linearGradient>
                    
                    <filter id="splashGlow" x="-50%" y="-50%" width="200%" height="200%">
                        <feGaussianBlur stdDeviation="4" result="coloredBlur"/>
                        <feMerge>
                            <feMergeNode in="coloredBlur"/>
                            <feMergeNode in="SourceGraphic"/>
                        </feMerge>
                    </filter>
                    
                    <filter id="splashNoise" x="0%" y="0%" width="100%" height="100%">
                        <feTurbulence type="fractalNoise" baseFrequency="0.9" numOctaves="4" stitchTiles="stitch" result="noise"/>
                        <feColorMatrix type="saturate" values="0"/>
                        <feBlend in="SourceGraphic" in2="noise" mode="multiply"/>
                    </filter>
                    
                    <!-- Text reveal mask -->
                    <mask id="textRevealMask">
                        <rect x="0" y="0" width="200" height="50" fill="white"/>
                    </mask>
                </defs>
                
                <!-- Background plate -->
                <rect class="splash-bg" width="200" height="50" rx="12" fill="#0f1419"/>
                <rect class="splash-bg-glow" width="200" height="50" rx="12" fill="url(#splashBrandGradient)" opacity="0.1"/>
                <rect class="splash-top-line" x="1" y="1" width="198" height="1" rx="0.5" fill="rgba(34,211,238,0.4)"/>
                <rect class="splash-left-line" x="1" y="1" width="1" height="48" rx="0.5" fill="rgba(34,211,238,0.25)"/>
                
                <!-- "ff" Mark with draw animation -->
                <g class="splash-ff-group" transform="translate(18, 7)" filter="url(#splashGlow)">
                    <path class="splash-ff-path splash-ff-1" 
                          d="M0 0 L18 0 M9 0 L9 28 M0 14 L14 14" 
                          stroke="url(#splashFfGradient)" 
                          stroke-width="2.8" 
                          stroke-linecap="round" 
                          stroke-linejoin="round"
                          stroke-dasharray="72"
                          stroke-dashoffset="72"
                          fill="none"/>
                    <path class="splash-ff-path splash-ff-2" 
                          d="M22 0 L40 0 M31 0 L31 28 M22 14 L36 14" 
                          stroke="url(#splashFfGradient)" 
                          stroke-width="2.8" 
                          stroke-linecap="round" 
                          stroke-linejoin="round"
                          stroke-dasharray="72"
                          stroke-dashoffset="72"
                          fill="none"/>
                </g>
                
                <!-- Connecting broadcast cue line -->
                <line class="splash-cue-line" 
                      x1="38" y1="20" x2="44" y2="20" 
                      stroke="#22d3ee" 
                      stroke-width="1.5" 
                      stroke-dasharray="3 3" 
                      opacity="0"
                      stroke-dashoffset="0"/>
                
                <!-- "Mix" Wordmark with letter-by-letter reveal -->
                <g class="splash-mix-group" mask="url(#textRevealMask)">
                    <text class="splash-mix-text" 
                          x="56" y="33" 
                          font-family="Instrument Sans, Inter, system-ui, sans-serif" 
                          font-size="26" 
                          font-weight="700" 
                          fill="#f7f8fa" 
                          letter-spacing="-0.03em"
                          opacity="0">Mix</text>
                </g>
                
                <!-- Version Badge with slide-in -->
                <g class="splash-version-group" transform="translate(146, 8)" opacity="0">
                    <rect class="splash-version-bg" width="48" height="34" rx="17" fill="#0a0e12" stroke="#22d3ee" stroke-width="1.5"/>
                    <rect class="splash-version-glow" width="48" height="34" rx="17" fill="url(#splashBrandGradient)" opacity="0.2"/>
                    <text class="splash-version-text" 
                          x="24" y="22" 
                          font-family="JetBrains Mono, 'Fira Code', monospace" 
                          font-size="11" 
                          font-weight="600" 
                          fill="#22d3ee" 
                          text-anchor="middle"
                          dominant-baseline="middle"
                          letter-spacing="0.02em">v{{ $version }}</text>
                    <circle class="splash-pulse-dot" cx="42" cy="17" r="3" fill="#22d3ee" opacity="0.8"/>
                </g>
                
                <!-- Bottom accent line with progress -->
                <rect class="splash-progress-track" x="12" y="44" width="176" height="2" rx="1" fill="rgba(6,182,212,0.15)"/>
                <rect class="splash-progress-bar" x="12" y="44" width="0" height="2" rx="1" fill="url(#splashBrandGradient)"/>
                
            </svg>
            
        </div>
        
        <!-- Loading status text -->
        <div class="splash-status flex flex-col items-center gap-2 text-center">
            <p class="splash-status-main text-sm font-medium text-cyan-400/90 tracking-wide uppercase"
               style="letter-spacing: 0.15em;">Initializing Broadcast Engine</p>
            <p class="splash-status-sub text-xs text-slate-500 font-mono">{{ $version }}</p>
            <div class="splash-dots flex gap-1" aria-hidden="true">
                <span class="dot w-1.5 h-1.5 rounded-full bg-cyan-500/60"></span>
                <span class="dot w-1.5 h-1.5 rounded-full bg-cyan-500/40"></span>
                <span class="dot w-1.5 h-1.5 rounded-full bg-cyan-500/20"></span>
            </div>
        </div>
        
    </div>
    
    <!-- Reduced motion media query handled in CSS -->
    
</div>

<!-- Splash Screen Styles & Animation Logic -->
<style>
/* ============================================================
   SPLASH SCREEN - Keyframes & Animations
   ============================================================ */

@keyframes splashRingPulse {
    0% { transform: scale(0.8); opacity: 0.4; }
    50% { transform: scale(1.1); opacity: 0.1; }
    100% { transform: scale(1.4); opacity: 0; }
}

@keyframes splashDotBounce {
    0%, 80%, 100% { transform: scale(0.8); opacity: 0.4; }
    40% { transform: scale(1.2); opacity: 1; }
}

@keyframes splashFadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes splashFadeOut {
    from { opacity: 1; }
    to { opacity: 0; visibility: hidden; }
}

@keyframes splashScaleIn {
    from { opacity: 0; transform: scale(0.92); }
    to { opacity: 1; transform: scale(1); }
}

/* ============================================================
   Splash Container
   ============================================================ */
#splash-screen {
    transition: opacity 0.6s cubic-bezier(0.4, 0, 0.2, 1), 
                visibility 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    pointer-events: none;
}

#splash-screen.splash-hidden {
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
}

/* ============================================================
   Ring Animations
   ============================================================ */
.splash-rings .ring {
    animation: splashRingPulse 2.5s cubic-bezier(0.4, 0, 0.2, 1) infinite;
}
.splash-rings .ring-1 { animation-delay: 0s; }
.splash-rings .ring-2 { animation-delay: 0.5s; }
.splash-rings .ring-3 { animation-delay: 1s; }

/* ============================================================
   Logo Draw Animations
   ============================================================ */
.splash-ff-path {
    animation: splashDrawPath 1.2s cubic-bezier(0.4, 0, 0.2, 1) forwards;
}
.splash-ff-1 { animation-delay: 0.3s; }
.splash-ff-2 { animation-delay: 0.5s; }

@keyframes splashDrawPath {
    from { stroke-dashoffset: 72; opacity: 0; }
    20% { opacity: 1; }
    to { stroke-dashoffset: 0; opacity: 1; }
}

/* Cue line animation */
.splash-cue-line {
    animation: splashCueLine 0.6s ease-out 1.6s forwards;
}

@keyframes splashCueLine {
    from { opacity: 0; stroke-dashoffset: 10; transform: translateX(-5px); }
    to { opacity: 0.7; stroke-dashoffset: 0; transform: translateX(0); }
}

/* Mix text reveal */
.splash-mix-text {
    animation: splashMixReveal 0.8s cubic-bezier(0.4, 0, 0.2, 1) 1.4s forwards;
}

@keyframes splashMixReveal {
    from { opacity: 0; transform: translateX(-20px) scale(0.9); filter: blur(4px); }
    to { opacity: 1; transform: translateX(0) scale(1); filter: blur(0); }
}

/* Version badge slide in */
.splash-version-group {
    animation: splashVersionSlide 0.7s cubic-bezier(0.34, 1.56, 0.64, 1) 1.8s forwards;
}

@keyframes splashVersionSlide {
    from { opacity: 0; transform: translateX(30px) scale(0.85); }
    to { opacity: 1; transform: translateX(0) scale(1); }
}

/* Pulse dot on version badge */
.splash-pulse-dot {
    animation: splashPulseDot 1.5s ease-in-out 2.5s infinite;
}

@keyframes splashPulseDot {
    0%, 100% { opacity: 0.6; transform: scale(1); }
    50% { opacity: 1; transform: scale(1.3); }
}

/* Progress bar - tied to duration */
.splash-progress-bar {
    animation: splashProgress var(--splash-duration, 3s) linear forwards;
}

@keyframes splashProgress {
    from { width: 0%; }
    to { width: 100%; }
}

/* Status text animations */
.splash-status-main {
    animation: splashFadeIn 0.6s ease-out 2s forwards;
    opacity: 0;
}

.splash-status-sub {
    animation: splashFadeIn 0.6s ease-out 2.2s forwards;
    opacity: 0;
}

.splash-dots .dot {
    animation: splashDotBounce 1.2s ease-in-out 2.4s infinite;
}
.splash-dots .dot:nth-child(2) { animation-delay: 2.5s; }
.splash-dots .dot:nth-child(3) { animation-delay: 2.6s; }

/* ============================================================
   Reduced Motion
   ============================================================ */
@media (prefers-reduced-motion: reduce) {
    #splash-screen *,
    #splash-screen *::before,
    #splash-screen *::after {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
    }
    
    .splash-ff-path { stroke-dashoffset: 0; opacity: 1; }
    .splash-cue-line { opacity: 0.7; }
    .splash-mix-text { opacity: 1; transform: none; filter: none; }
    .splash-version-group { opacity: 1; transform: none; }
    .splash-progress-bar { width: 100%; }
    .splash-status-main,
    .splash-status-sub { opacity: 1; }
}

/* ============================================================
   Dark mode adjustments (handled by base bg)
   ============================================================ */
@media (prefers-color-scheme: dark) {
    #splash-screen { background: #090b0f; }
}
</style>

<!-- Splash Screen Controller Script -->
<script>
// Splash Screen Controller - Handles timed dismissal and cleanup
(function() {
    'use strict';
    
    const splashScreen = document.getElementById('splash-screen');
    if (!splashScreen) return;
    
    const duration = parseInt(splashScreen.dataset.splashDuration, 10) || 3000;
    const minDisplayTime = 3000; // Minimum 3 seconds as requested
    const actualDuration = Math.max(duration, minDisplayTime);
    
    // Set CSS custom property for progress bar animation
    splashScreen.style.setProperty('--splash-duration', actualDuration + 'ms');
    
    // Track if page is actually loaded (for faster dismissal if needed)
    let pageLoaded = false;
    let minTimeElapsed = false;
    
    // Mark minimum time elapsed
    setTimeout(() => {
        minTimeElapsed = true;
        tryDismiss();
    }, minDisplayTime);
    
    // Listen for page load completion
    if (document.readyState === 'complete') {
        pageLoaded = true;
    } else {
        window.addEventListener('load', () => {
            pageLoaded = true;
            tryDismiss();
        });
    }
    
    // Also listen for Livewire ready if present
    document.addEventListener('livewire:load', () => {
        pageLoaded = true;
        tryDismiss();
    });
    
    function tryDismiss() {
        // Only dismiss if both conditions met: min time elapsed AND page loaded
        if (minTimeElapsed && pageLoaded) {
            dismissSplash();
        }
        // Otherwise, the remaining condition will trigger dismiss when ready
    }
    
    function dismissSplash() {
        // Add hidden class for CSS transition
        splashScreen.classList.add('splash-hidden');
        
        // Remove from DOM after transition
        setTimeout(() => {
            if (splashScreen.parentNode) {
                splashScreen.parentNode.removeChild(splashScreen);
            }
            // Dispatch custom event for any listeners
            document.dispatchEvent(new CustomEvent('splash:dismissed', { 
                detail: { version: '{{ $version }}' } 
            }));
        }, 600); // Match CSS transition duration
    }
    
    // Expose for manual control if needed
    window.ffMixSplash = {
        dismiss: dismissSplash,
        isVisible: () => !splashScreen.classList.contains('splash-hidden')
    };
})();
</script>