<?php

namespace App\Tui;

use App\Enums\ThemeMode;
use App\Services\Ffmix\FfmpegEnvironmentService;

class SplashScreen
{
    private const SPLASH_DURATION_MS = 3000;

    private const FRAME_DELAY_MS = 50;

    private string $version;

    public function __construct(
        private FfmpegEnvironmentService $environment,
        string $version = '1.0.0'
    ) {
        $this->version = $version;
    }

    public function show(TerminalScreen $screen): void
    {
        // Don't call enter/restore here - let the caller manage the screen lifecycle
        // Just use the screen's drawFrame directly

        $startTime = microtime(true);
        $frameCount = 0;

        // Get terminal dimensions
        $dims = $screen->size();
        $width = $dims['width'];
        $height = $dims['height'];

        // Calculate centered position
        $logoLines = $this->getLogoLines($width);
        $logoHeight = count($logoLines);
        $logoWidth = $this->calculateMaxWidth($logoLines);

        $centerY = max(0, (int) floor(($height - $logoHeight - 4) / 2));
        $centerX = max(0, (int) floor(($width - $logoWidth) / 2));

        // Clear screen once at start
        $screen->drawFrame('');

        do {
            $elapsed = (microtime(true) - $startTime) * 1000;
            $progress = min(1.0, $elapsed / self::SPLASH_DURATION_MS);

            $frame = $this->buildFrame(
                $logoLines,
                $centerX,
                $centerY,
                $width,
                $height,
                $progress,
                $frameCount
            );

            $screen->drawFrame($frame);
            $frameCount++;

            // Sleep for frame delay
            usleep(self::FRAME_DELAY_MS * 1000);

        } while ($elapsed < self::SPLASH_DURATION_MS);

        // Clear splash before returning
        $screen->drawFrame('');
    }

    private function getLogoLines(int $termWidth): array
    {
        // Dynamic logo based on terminal width
        if ($termWidth >= 100) {
            return $this->getFullLogo();
        } elseif ($termWidth >= 70) {
            return $this->getMediumLogo();
        } else {
            return $this->getCompactLogo();
        }
    }

    private function getFullLogo(): array
    {
        $v = $this->version;

        return [
            '    ███████╗ ██████╗ ██████╗ ██████╗ ██╗     ███████╗ ██████╗  █████╗ ███╗   ██╗',
            '    ██╔════╝██╔═══██╗██╔══██╗██╔══██╗██║     ██╔════╝██╔═══██╗██╔══██╗████╗  ██║',
            '    ███████╗██║   ██║██████╔╝██████╔╝██║     █████╗  ██║   ██║███████║██╔██╗ ██║',
            '    ╚════██║██║   ██║██╔══██╗██╔═══╝ ██║     ██╔══╝  ██║   ██║██╔══██║██║╚██╗██║',
            '    ███████║╚██████╔╝██║  ██║██║     ███████╗███████╗╚██████╔╝██║  ██║██║ ╚████║',
            '    ╚══════╝ ╚═════╝ ╚══╝  ╚═╝╚═╝     ╚══════╝╚══════╝ ╚═════╝ ╚═╝  ╚═╝╚═╝  ╚═══╝',
            '',
            '    ▄▀▀ ▄▀▀ █▄ ▄█ ▀ ▀▄▀    ▄▀▀ ▄▀▀ █▄ ▄█ ▀ ▀▄▀    ▄▀▀ ▄▀▀ █▄ ▄█ ▀ ▀▄▀',
            '    █▀  █▀  █ ▀ █ █  █     █▀  █▀  █ ▀ █ █  █     █▀  █▀  █ ▀ █ █  █ ',
            '    ▀   ▀   ▀   ▀ ▀ ▄▀▄     ▀   ▀   ▀   ▀ ▀ ▄▀▄     ▀   ▀   ▀   ▀ ▀ ▄▀▄',
            '',
            '    ╔═══════════════════════════════════════════════════════════════════════╗',
            '    ║  FaceTime Multiview  •  Broadcast Studio  •  Live Production Suite  ║',
            '    ╚═══════════════════════════════════════════════════════════════════════╝',
            '',
            "    Version: v{$v}  •  FFmpeg: ".($this->environment->inspect()['available'] ? $this->environment->inspect()['version'] : 'unavailable').'  •  '.date('Y-m-d H:i:s'),
        ];
    }

    private function getMediumLogo(): array
    {
        $v = $this->version;

        return [
            '    ███████ ██████  ██████  ██████  ██     ███████ ██████  █████  ███   ██',
            '    ██      ██   ██ ██   ██ ██   ██ ██     ██      ██   ██ ██   ██ ████  ██',
            '    ███████ ██   ██ ██████  ██████  ██     █████   ██   ██ ███████ ██ ██ ██',
            '         ██ ██   ██ ██   ██ ██   ██ ██     ██      ██   ██ ██   ██ ██  ████',
            '    ███████  ██████  ██   ██ ██       ███████ ███████  ██████  ██   ██ ██  ██',
            '',
            '    ▄▀▀ ▄▀▀ █▄ ▄█ ▀ ▀▄▀     █▀ █▀ █ ▀ █ █  █     ▀   ▀   ▀   ▀ ▀ ▄▀▄',
            '',
            '    ╔══════════════════════════════════════════════════════════════════════╗',
            "    ║  ffMix  •  FaceTime Multiview  •  Broadcast Studio  •  v{$v}          ║",
            '    ╚══════════════════════════════════════════════════════════════════════╝',
        ];
    }

    private function getCompactLogo(): array
    {
        $v = $this->version;

        return [
            '    ▄▀▀ ▄▀▀ █▄ ▄█ ▀ ▀▄▀    █▀ █▀ █ ▀ █ █  █     ▀   ▀   ▀   ▀ ▀ ▄▀▄',
            '',
            "    ffMix FaceTime Multiview  •  Broadcast Studio  •  v{$v}",
            '',
            '    FFmpeg: '.($this->environment->inspect()['available'] ? $this->environment->inspect()['version'] : 'unavailable').'  •  '.date('H:i:s'),
        ];
    }

    private function calculateMaxWidth(array $lines): int
    {
        $max = 0;
        foreach ($lines as $line) {
            $len = strlen($line);
            if ($len > $max) {
                $max = $len;
            }
        }

        return $max;
    }

    private function buildFrame(
        array $logoLines,
        int $centerX,
        int $centerY,
        int $width,
        int $height,
        float $progress,
        int $frameCount
    ): string {
        $theme = new Theme(ThemeMode::Dark);
        $lines = [];

        // Fill with empty lines up to centerY
        for ($i = 0; $i < $centerY; $i++) {
            $lines[] = str_repeat(' ', $width);
        }

        // Animated logo lines with progressive reveal
        foreach ($logoLines as $idx => $line) {
            $revealProgress = $this->calculateLineReveal($progress, $idx, count($logoLines));
            $visibleChars = (int) floor(strlen($line) * $revealProgress);

            $visiblePart = substr($line, 0, $visibleChars);

            // Add animation effects based on line type
            $styledLine = $this->styleLogoLine($visiblePart, $idx, $frameCount, $progress);

            $padding = str_repeat(' ', max(0, $centerX));
            $lineContent = $padding.$styledLine;
            // Pad to full terminal width
            if (Ansi::width($lineContent) < $width) {
                $lineContent .= str_repeat(' ', $width - Ansi::width($lineContent));
            }
            $lines[] = $lineContent;
        }

        // Progress bar area
        $progressY = $centerY + count($logoLines) + 1;
        if ($progressY < $height) {
            $barWidth = min(60, $width - 4);
            $filled = (int) floor($barWidth * $progress);
            $bar = '['.str_repeat('█', $filled).str_repeat('░', $barWidth - $filled).']';
            $percent = (int) ($progress * 100);

            $statusLine = $this->getStatusText($progress, $frameCount);
            $statusPad = str_repeat(' ', max(0, $centerX));

            // Add empty lines to reach progress bar position
            while (count($lines) < $progressY) {
                $lines[] = str_repeat(' ', $width);
            }

            $line1 = $statusPad.$theme->accent($bar)." {$percent}%";
            $line2 = $statusPad.$theme->muted($statusLine);
            // Pad to full terminal width
            if (Ansi::width($line1) < $width) {
                $line1 .= str_repeat(' ', $width - Ansi::width($line1));
            }
            if (Ansi::width($line2) < $width) {
                $line2 .= str_repeat(' ', $width - Ansi::width($line2));
            }
            $lines[] = $line1;
            $lines[] = $line2;
        }

        // Fill remaining lines
        while (count($lines) < $height) {
            $lines[] = str_repeat(' ', $width);
        }

        return implode("\n", $lines);
    }

    private function calculateLineReveal(float $progress, int $lineIndex, int $totalLines): float
    {
        // Staggered reveal: each line starts slightly after the previous
        $lineDelay = $lineIndex * 0.05;
        $lineDuration = 0.4;
        $lineProgress = ($progress - $lineDelay) / $lineDuration;

        return max(0, min(1, $lineProgress));
    }

    private function styleLogoLine(string $line, int $lineIndex, int $frameCount, float $progress): string
    {
        $theme = new Theme(ThemeMode::Dark);

        // Color different parts of the logo differently
        if (str_contains($line, '██')) {
            // Large ASCII art - cyan gradient
            return $theme->accent($line);
        } elseif (str_contains($line, '▄▀▀') || str_contains($line, '█▀') || str_contains($line, '▀')) {
            // ff logo - bright cyan
            return $theme->success($line);
        } elseif (str_contains($line, '╔') || str_contains($line, '║') || str_contains($line, '╚')) {
            // Box drawing - accent
            return $theme->accent($line);
        } elseif (str_contains($line, 'Version:') || str_contains($line, 'v1.0') || str_contains($line, 'FFmpeg:')) {
            // Version/info - muted
            return $theme->muted($line);
        } elseif (str_contains($line, 'FaceTime') || str_contains($line, 'Broadcast') || str_contains($line, 'ffMix')) {
            // Title - bold
            return $theme->bold($line);
        }

        // Pulsing effect for certain lines
        if ($lineIndex >= 6 && $lineIndex <= 8) {
            $pulse = (sin($frameCount * 0.2) + 1) / 2;
            if ($pulse > 0.7) {
                return $theme->success($line);
            }
        }

        return $theme->text($line);
    }

    private function getStatusText(float $progress, int $frameCount): string
    {
        $messages = [
            'Initializing broadcast engine...',
            'Loading FFmpeg pipelines...',
            'Preparing DSK templates...',
            'Calibrating audio mixer...',
            'Syncing timecode generators...',
            'Ready for transmission...',
        ];

        $msgIndex = min((int) floor($progress * count($messages)), count($messages) - 1);
        $baseMsg = $messages[$msgIndex];

        // Add animated dots
        $dots = str_repeat('.', ($frameCount % 4));

        return $baseMsg.$dots;
    }
}
