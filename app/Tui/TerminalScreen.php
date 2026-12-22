<?php

namespace App\Tui;

class TerminalScreen
{
    private ?string $savedStty = null;

    private bool $active = false;

    public function enter(): void
    {
        if ($this->active) {
            return;
        }

        if (function_exists('posix_isatty') && posix_isatty(STDIN)) {
            $state = shell_exec('stty -g 2>/dev/null');
            if (is_string($state) && trim($state) !== '') {
                $this->savedStty = trim($state);
            }
            @system('stty -icanon -echo -isig min 0 time 0 2>/dev/null');
        }

        $this->active = true;
        register_shutdown_function(function (): void {
            $this->restore();
        });

        // Alternate screen buffer + hide cursor
        fwrite(STDOUT, "\e[?1049h\e[?25l\e[2J\e[H");
        fflush(STDOUT);
    }

    public function restore(): void
    {
        if (! $this->active) {
            return;
        }

        $this->active = false;
        fwrite(STDOUT, "\e[0m\e[?25h\e[?1049l");
        fflush(STDOUT);

        if ($this->savedStty !== null) {
            @system('stty '.escapeshellarg($this->savedStty).' 2>/dev/null');
            $this->savedStty = null;
        }
    }

    /**
     * @return array{width: int, height: int}
     */
    public function size(): array
    {
        $sttySize = shell_exec('stty size 2>/dev/null');
        if (is_string($sttySize) && preg_match('/^(\d+)\s+(\d+)$/', trim($sttySize), $m) === 1) {
            return [
                'width' => max(80, (int) $m[2]),
                'height' => max(24, (int) $m[1]),
            ];
        }

        $cols = (int) (getenv('COLUMNS') ?: 120);
        $lines = (int) (getenv('LINES') ?: 36);

        return [
            'width' => max(80, $cols),
            'height' => max(24, $lines),
        ];
    }

    public function drawFrame(string $frame): void
    {
        // Move cursor to home position WITHOUT clearing screen
        // This prevents flickering/jumping. The frame must be full-screen height.
        fwrite(STDOUT, "\e[H".$frame);
        fflush(STDOUT);
    }

    public function readKey(int $timeoutUs = 80000): ?string
    {
        $read = [STDIN];
        $write = null;
        $except = null;

        $changed = @stream_select($read, $write, $except, 0, $timeoutUs);
        if ($changed === false || $changed === 0) {
            return null;
        }

        $bytes = fread(STDIN, 16);
        if ($bytes === false || $bytes === '') {
            return null;
        }

        return match ($bytes) {
            "\e[A", "\eOA" => 'UP',
            "\e[B", "\eOB" => 'DOWN',
            "\e[C", "\eOC" => 'RIGHT',
            "\e[D", "\eOD" => 'LEFT',
            "\r", "\n" => 'ENTER',
            "\t" => 'TAB',
            "\177", "\b" => 'BACKSPACE',
            ' ' => 'SPACE',
            'q', 'Q' => 'Q',
            'w', 'W' => 'W',
            'e', 'E' => 'E',
            'r', 'R' => 'R',
            't', 'T' => 'T',
            'y', 'Y' => 'Y',
            'u', 'U' => 'U',
            'i', 'I' => 'I',
            'o', 'O' => 'O',
            'p', 'P' => 'P',
            'a', 'A' => 'A',
            's', 'S' => 'S',
            'd', 'D' => 'D',
            'f', 'F' => 'F',
            'g', 'G' => 'G',
            'h', 'H' => 'H',
            'j', 'J' => 'J',
            'k', 'K' => 'K',
            'l', 'L' => 'L',
            'z', 'Z' => 'Z',
            'x', 'X' => 'X',
            'c', 'C' => 'C',
            'v', 'V' => 'V',
            'b', 'B' => 'B',
            'n', 'N' => 'N',
            'm', 'M' => 'M',
            '1' => '1',
            '2' => '2',
            '3' => '3',
            '4' => '4',
            '5' => '5',
            '6' => '6',
            '7' => '7',
            '8' => '8',
            '9' => '9',
            '0' => '0',
            "\e" => 'ESCAPE',
            "\e[3~" => 'DELETE',
            "\e[5~" => 'PAGE_UP',
            "\e[6~" => 'PAGE_DOWN',
            "\e[H" => 'HOME',
            "\e[F" => 'END',
            default => null,
        };
    }

    public function write(string $text): void
    {
        fwrite(STDOUT, $text);
        fflush(STDOUT);
    }
}
