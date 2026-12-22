# ffMix Logo Regeneration Prompt

Use this prompt with any AI image generator (Midjourney, DALL-E, Stable Diffusion, etc.) to recreate the ffMix logo as **both PNG and SVG**.

---

## Master Prompt (Copy-Paste Ready)

> **Professional broadcast-grade logo for "ffMix" — a FaceTime multiview live production suite.**
>
> **Composition:** Horizontal lockup (200×50 safe area). Dark rounded-rectangle background (#0F1419) with subtle cyan gradient edge glow (#06B6D4 → #0891B2 at 8% opacity). Fine fractal noise texture (3% opacity) for premium depth.
>
> **Left mark — "ff" monogram:** Two identical lowercase "f" glyphs, built from three strokes each (top crossbar, vertical stem, middle crossbar). Strokes use a cyan linear gradient (#22D3EE → #06B6D4), 2.8 px weight, round caps/joins. Glyphs spaced with a subtle broadcast cue line (dashed cyan, 1.5 px, 30% opacity) connecting the crossbars — evokes timecode sync.
>
> **Right wordmark — "Mix":** Single word, Instrument Sans / Inter / system-ui, 26 pt, weight 700, tracking −0.03 em, white (#F7F8FA) with micro black stroke (0.5 px) for contrast. Paint-order: stroke then fill.
>
> **Version badge (far right):** Rounded pill (48×34 px, 17 px radius). Dark fill (#0A0E12) with cyan border (1.5 px) + inner gradient highlight (15% opacity). Text: "v1.0.0" in JetBrains Mono / Fira Code, 11 pt, weight 600, cyan (#22D3EE), centered. Live indicator dot (3 px radius, #22D3EE) at top-right of pill, pulsing at 0.5 Hz (opacity 0.6→1→0.6).
>
> **Bottom accent:** Full-width hairline (176×2 px) centered, filled with the brand gradient at 40% opacity.
>
> **Color palette (exact):**
> - Background: #0F1419
> - Cyan primary: #06B6D4
> - Cyan bright: #22D3EE
> - Cyan deep: #0891B2
> - Cyan darker: #0E7490
> - Text white: #F7F8FA
> - Muted text: #8D98AA
> - Badge bg: #0A0E12
>
> **Style keywords:** Broadcast graphics, NAB-show ready, clean vector, scalable, professional, high-contrast dark mode, motion-design ready, "on-air" aesthetic.
>
> **Deliverables:**
> 1. **SVG** — 200×50 viewBox, all gradients/filters in `<defs>`, text as live `<text>` elements (not outlines), version number as editable text node.
> 2. **PNG** — 4× export (800×200 px) transparent background, plus 2× (400×100) and 1× (200×50) variants.
> 3. **Dark-mode only** (logo is designed for dark backgrounds).
> 4. **Reduced-motion safe** — no auto-playing animation in static files; animation specs provided separately for web implementation.

---

## Technical Specs for SVG

```xml
<svg width="200" height="50" viewBox="0 0 200 50" xmlns="http://www.w3.org/2000/svg">
  <defs>
    <!-- Gradients, filters, masks go here -->
    <linearGradient id="brandGradient" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#22D3EE"/>
      <stop offset="50%" stop-color="#06B6D4"/>
      <stop offset="100%" stop-color="#0891B2"/>
    </linearGradient>
    <linearGradient id="ffGradient" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#22D3EE"/>
      <stop offset="100%" stop-color="#06B6D4"/>
    </linearGradient>
    <filter id="glow"><feGaussianBlur stdDeviation="3"/><feMerge><feMergeNode in="coloredBlur"/><feMergeNode in="SourceGraphic"/></feMerge></filter>
    <filter id="noise"><feTurbulence type="fractalNoise" baseFrequency="0.9" numOctaves="4"/><feColorMatrix type="saturate" values="0"/><feBlend in="SourceGraphic" mode="multiply"/></filter>
  </defs>
  <!-- Background plate -->
  <rect width="200" height="50" rx="12" fill="#0F1419"/>
  <rect width="200" height="50" rx="12" fill="url(#brandGradient)" opacity="0.08"/>
  <rect width="200" height="50" rx="12" fill="url(#noise)" opacity="0.03"/>
  <!-- "ff" mark at x≈18, y≈7 -->
  <g transform="translate(18, 7)" filter="url(#glow)">
    <path d="M0 0 L18 0 M9 0 L9 28 M0 14 L14 14" stroke="url(#ffGradient)" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
    <path d="M22 0 L40 0 M31 0 L31 28 M22 14 L36 14" stroke="url(#ffGradient)" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
  </g>
  <!-- Cue line -->
  <line x1="38" y1="20" x2="44" y2="20" stroke="#06B6D4" stroke-width="1.5" stroke-dasharray="3 3" opacity="0.6"/>
  <!-- "Mix" wordmark -->
  <text x="56" y="33" font-family="Instrument Sans, Inter, system-ui" font-size="26" font-weight="700" fill="#F7F8FA" letter-spacing="-0.03em" paint-order="stroke fill" stroke="rgba(0,0,0,0.5)" stroke-width="0.5">Mix</text>
  <!-- Version badge at x≈146, y≈8 -->
  <g transform="translate(146, 8)">
    <rect width="48" height="34" rx="17" fill="#0A0E12" stroke="#06B6D4" stroke-width="1.5" opacity="0.9"/>
    <rect width="48" height="34" rx="17" fill="url(#brandGradient)" opacity="0.15"/>
    <text x="24" y="22" font-family="JetBrains Mono, Fira Code, monospace" font-size="11" font-weight="600" fill="#22D3EE" text-anchor="middle" dominant-baseline="middle" letter-spacing="0.02em">v1.0.0</text>
    <circle cx="42" cy="17" r="3" fill="#22D3EE" opacity="0.8"/>
  </g>
  <!-- Bottom accent -->
  <rect x="12" y="44" width="176" height="2" rx="1" fill="url(#brandGradient)" opacity="0.4"/>
</svg>
```

---

## Animation Specs (for web implementation)

| Element | Animation | Duration | Easing | Delay |
|---------|-----------|----------|--------|-------|
| Ambient rings | Scale 0.8→1.4, opacity 0.4→0 | 2.5s | cubic-bezier(0.4,0,0.2,1) | Staggered 0s, 0.5s, 1s |
| "ff" paths | Stroke-dashoffset 72→0 | 1.2s | cubic-bezier(0.4,0,0.2,1) | 0.3s, 0.5s |
| Cue line | Opacity 0→0.7, translateX -5→0 | 0.6s | ease-out | 1.6s |
| "Mix" text | Opacity 0→1, translateX -20→0, blur 4→0 | 0.8s | cubic-bezier(0.4,0,0.2,1) | 1.4s |
| Version badge | Opacity 0→1, translateX 30→0, scale 0.85→1 | 0.7s | cubic-bezier(0.34,1.56,0.64,1) | 1.8s |
| Pulse dot | Opacity 0.6→1, scale 1→1.3 | 1.5s | ease-in-out | 2.5s, infinite |
| Progress bar | Width 0%→100% | 3000ms | linear | 0s |

**Respects `prefers-reduced-motion`** — all animations instant-complete.

---

## Version Token

The version string (`v1.0.0`) is sourced from `config('ffmix.version')` in Laravel. Update the config or pass a new version to regenerate.

---

## Quick Test Checklist

- [ ] SVG renders crisp at 16×16 (favicon) and 800×200 (hero)
- [ ] All gradients/filters survive SVG optimizer (SVGO)
- [ ] Text remains editable (not outlined) in source SVG
- [ ] Version badge text node is a single `<text>v1.0.0</text>`
- [ ] PNG exports have clean alpha (no fringe)
- [ ] Logo reads clearly on pure black (#000) and dark slate (#090B0F)
- [ ] "ff" mark is recognizable at 24×24 standalone (app icon)

---

*Generated for ffMix v1.0.0 — FaceTime Multiview Broadcast Studio*