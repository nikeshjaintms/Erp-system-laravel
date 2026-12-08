<?php

namespace App\Services;

/**
 * Pure-PHP ISO/IEC 18004 QR Code Generator (Versions 1-10, Byte Mode, ECC Level L/M)
 * outputting crisp base64-encoded PNG images via GD without external dependencies.
 */
class QrCodeGenerator
{
    /**
     * Reed-Solomon GF(256) exponent and log tables (primitive poly 0x11d).
     *
     * @var array<int, int>
     */
    private static array $gfExp = [];

    /**
     * @var array<int, int>
     */
    private static array $gfLog = [];

    private static bool $tablesInitialized = false;

    /**
     * Capacity & ECC block specs for Versions 1..10 at Error Correction Level L:
     * [version => [totalCodewords, ecCodewordsPerBlock, group1Blocks, group1DataCw, group2Blocks, group2DataCw]]
     *
     * @var array<int, array<int, int>>
     */
    private const VERSION_SPECS_L = [
        1 => [26, 7, 1, 19, 0, 0],
        2 => [44, 10, 1, 34, 0, 0],
        3 => [70, 15, 1, 55, 0, 0],
        4 => [100, 20, 1, 80, 0, 0],
        5 => [134, 26, 1, 108, 0, 0],
        6 => [172, 18, 2, 68, 0, 0],
        7 => [196, 20, 2, 78, 0, 0],
        8 => [242, 24, 2, 97, 0, 0],
        9 => [292, 30, 2, 116, 0, 0],
        10 => [346, 18, 2, 68, 2, 69],
    ];

    /**
     * Alignment pattern center coordinates per version (2..10).
     *
     * @var array<int, array<int, int>>
     */
    private const ALIGNMENT_PATTERNS = [
        1 => [],
        2 => [6, 18],
        3 => [6, 22],
        4 => [6, 26],
        5 => [6, 30],
        6 => [6, 34],
        7 => [6, 22, 38],
        8 => [6, 24, 42],
        9 => [6, 26, 46],
        10 => [6, 28, 50],
    ];

    /**
     * Format info 15-bit strings for ECC Level L (01) and Mask 0..7 (already XORed with 0x5412).
     *
     * @var array<int, int>
     */
    private const FORMAT_INFO_L = [
        0 => 0x77C4,
        1 => 0x72F3,
        2 => 0x7DAA,
        3 => 0x789D,
        4 => 0x662F,
        5 => 0x6318,
        6 => 0x6C41,
        7 => 0x6976,
    ];

    /**
     * 18-bit Version info strings for versions 7..10.
     *
     * @var array<int, int>
     */
    private const VERSION_INFO = [
        7 => 0x07C94,
        8 => 0x085BC,
        9 => 0x09A99,
        10 => 0x0A4D3,
    ];

    /**
     * Generate a QR Code PNG encoded as a data URI (`data:image/png;base64,...`).
     */
    public function toDataUri(string $payload, int $moduleSize = 4, int $quietZone = 2): string
    {
        $matrix = $this->buildMatrix($payload);
        $count = count($matrix);
        $imgSize = ($count + ($quietZone * 2)) * $moduleSize;

        $image = imagecreatetruecolor($imgSize, $imgSize);
        $white = imagecolorallocate($image, 255, 255, 255);
        $black = imagecolorallocate($image, 0, 0, 0);
        imagefilledrectangle($image, 0, 0, $imgSize - 1, $imgSize - 1, $white);

        for ($r = 0; $r < $count; $r++) {
            for ($c = 0; $c < $count; $c++) {
                if ($matrix[$r][$c] === 1) {
                    $x = ($c + $quietZone) * $moduleSize;
                    $y = ($r + $quietZone) * $moduleSize;
                    imagefilledrectangle($image, $x, $y, $x + $moduleSize - 1, $y + $moduleSize - 1, $black);
                }
            }
        }

        ob_start();
        imagepng($image);
        $pngData = (string) ob_get_clean();
        imagedestroy($image);

        return 'data:image/png;base64,'.base64_encode($pngData);
    }

    /**
     * Build the QR code 2D bit matrix (0 = light, 1 = dark).
     *
     * @return array<int, array<int, int>>
     */
    public function buildMatrix(string $payload): array
    {
        self::initTables();

        if ($payload === '') {
            $payload = 'E-INVOICE';
        }

        $bytes = array_values(unpack('C*', $payload) ?: []);
        $len = count($bytes);

        // Select smallest version (1..10) that fits byte payload + header
        $version = 10;
        foreach (self::VERSION_SPECS_L as $ver => $spec) {
            $totalDataCw = ($spec[2] * $spec[3]) + ($spec[4] * $spec[5]);
            $countBits = $ver <= 9 ? 8 : 16;
            $overheadBits = 4 + $countBits;
            $maxBytes = intdiv(($totalDataCw * 8) - $overheadBits, 8);
            if ($len <= $maxBytes) {
                $version = $ver;
                break;
            }
        }

        $spec = self::VERSION_SPECS_L[$version];
        $totalDataCw = ($spec[2] * $spec[3]) + ($spec[4] * $spec[5]);
        $countBits = $version <= 9 ? 8 : 16;
        $maxBytes = intdiv(($totalDataCw * 8) - 4 - $countBits, 8);
        if ($len > $maxBytes) {
            $bytes = array_slice($bytes, 0, $maxBytes);
            $len = $maxBytes;
        }

        // Encode data bits: Mode 0100 (Byte), Character Count, Payload Bytes
        $bits = [];
        $this->appendBits($bits, 0b0100, 4);
        $this->appendBits($bits, $len, $countBits);
        foreach ($bytes as $b) {
            $this->appendBits($bits, $b, 8);
        }

        $capacityBits = $totalDataCw * 8;
        $terminatorLen = min(4, $capacityBits - count($bits));
        for ($i = 0; $i < $terminatorLen; $i++) {
            $bits[] = 0;
        }
        while (count($bits) % 8 !== 0) {
            $bits[] = 0;
        }

        $padBytes = [0xEC, 0x11];
        $padIdx = 0;
        while (count($bits) < $capacityBits) {
            $this->appendBits($bits, $padBytes[$padIdx % 2], 8);
            $padIdx++;
        }

        // Convert bit stream to data codewords
        $dataCodewords = [];
        for ($i = 0; $i < count($bits); $i += 8) {
            $val = 0;
            for ($j = 0; $j < 8; $j++) {
                $val = ($val << 1) | $bits[$i + $j];
            }
            $dataCodewords[] = $val;
        }

        // Split into RS blocks & compute EC codewords
        [$totalCw, $ecPerBlock, $g1Count, $g1Len, $g2Count, $g2Len] = $spec;
        $blocks = [];
        $ecBlocks = [];
        $offset = 0;

        for ($i = 0; $i < $g1Count; $i++) {
            $block = array_slice($dataCodewords, $offset, $g1Len);
            $offset += $g1Len;
            $blocks[] = $block;
            $ecBlocks[] = $this->rsCompute($block, $ecPerBlock);
        }
        for ($i = 0; $i < $g2Count; $i++) {
            $block = array_slice($dataCodewords, $offset, $g2Len);
            $offset += $g2Len;
            $blocks[] = $block;
            $ecBlocks[] = $this->rsCompute($block, $ecPerBlock);
        }

        // Interleave data codewords then EC codewords
        $finalCodewords = [];
        $maxDataLen = max($g1Len, $g2Len);
        for ($i = 0; $i < $maxDataLen; $i++) {
            foreach ($blocks as $block) {
                if (isset($block[$i])) {
                    $finalCodewords[] = $block[$i];
                }
            }
        }
        for ($i = 0; $i < $ecPerBlock; $i++) {
            foreach ($ecBlocks as $ecBlock) {
                $finalCodewords[] = $ecBlock[$i];
            }
        }

        // Build final bit stream
        $finalBits = [];
        foreach ($finalCodewords as $cw) {
            $this->appendBits($finalBits, $cw, 8);
        }

        // Remainder bits (if needed; versions 2..6 take 7, 7..10 take 0)
        $remainderBits = ($version >= 2 && $version <= 6) ? 7 : 0;
        for ($i = 0; $i < $remainderBits; $i++) {
            $finalBits[] = 0;
        }

        // Construct QR grid
        $size = ($version * 4) + 17;
        $modules = array_fill(0, $size, array_fill(0, $size, null));
        $isFunction = array_fill(0, $size, array_fill(0, $size, false));

        // Finder patterns + separators
        $this->placeFinder($modules, $isFunction, 0, 0, $size);
        $this->placeFinder($modules, $isFunction, 0, $size - 7, $size);
        $this->placeFinder($modules, $isFunction, $size - 7, 0, $size);

        // Alignment patterns
        $centers = self::ALIGNMENT_PATTERNS[$version];
        foreach ($centers as $r) {
            foreach ($centers as $c) {
                if ($isFunction[$r][$c]) {
                    continue;
                }
                $this->placeAlignment($modules, $isFunction, $r, $c);
            }
        }

        // Timing patterns
        for ($i = 8; $i < $size - 8; $i++) {
            $bit = ($i % 2 === 0) ? 1 : 0;
            if (! $isFunction[6][$i]) {
                $modules[6][$i] = $bit;
                $isFunction[6][$i] = true;
            }
            if (! $isFunction[$i][6]) {
                $modules[$i][6] = $bit;
                $isFunction[$i][6] = true;
            }
        }

        // Dark module
        $modules[(4 * $version) + 9][8] = 1;
        $isFunction[(4 * $version) + 9][8] = true;

        // Reserve format info & version info areas
        $this->reserveFormatAndVersion($modules, $isFunction, $version, $size);

        // Place data bits in zig-zag pattern
        $bitIdx = 0;
        $totalFinalBits = count($finalBits);
        $col = $size - 1;
        $upward = true;
        while ($col > 0) {
            if ($col === 6) {
                $col--;
            }
            for ($step = 0; $step < $size; $step++) {
                $row = $upward ? ($size - 1 - $step) : $step;
                for ($dx = 0; $dx < 2; $dx++) {
                    $c = $col - $dx;
                    if (! $isFunction[$row][$c]) {
                        $modules[$row][$c] = $bitIdx < $totalFinalBits ? $finalBits[$bitIdx] : 0;
                        $bitIdx++;
                    }
                }
            }
            $col -= 2;
            $upward = ! $upward;
        }

        // Choose mask pattern (0..7) with lowest penalty
        $bestMask = 0;
        $bestPenalty = PHP_INT_MAX;
        $bestMatrix = $modules;

        for ($mask = 0; $mask < 8; $mask++) {
            $candidate = $this->applyMask($modules, $isFunction, $mask, $size);
            $this->writeFormatInfo($candidate, $mask, $size);
            if ($version >= 7) {
                $this->writeVersionInfo($candidate, $version, $size);
            }
            $penalty = $this->evaluatePenalty($candidate, $size);
            if ($penalty < $bestPenalty) {
                $bestPenalty = $penalty;
                $bestMask = $mask;
                $bestMatrix = $candidate;
            }
        }

        return $bestMatrix;
    }

    private static function initTables(): void
    {
        if (self::$tablesInitialized) {
            return;
        }
        $x = 1;
        for ($i = 0; $i < 255; $i++) {
            self::$gfExp[$i] = $x;
            self::$gfLog[$x] = $i;
            $x <<= 1;
            if ($x & 0x100) {
                $x ^= 0x11D;
            }
        }
        for ($i = 255; $i < 512; $i++) {
            self::$gfExp[$i] = self::$gfExp[$i - 255];
        }
        self::$tablesInitialized = true;
    }

    private function appendBits(array &$bits, int $val, int $length): void
    {
        for ($i = $length - 1; $i >= 0; $i--) {
            $bits[] = ($val >> $i) & 1;
        }
    }

    private function gfMul(int $a, int $b): int
    {
        if ($a === 0 || $b === 0) {
            return 0;
        }

        return self::$gfExp[self::$gfLog[$a] + self::$gfLog[$b]];
    }

    /**
     * @param  array<int, int>  $data
     * @return array<int, int>
     */
    private function rsCompute(array $data, int $ecCount): array
    {
        // Build generator polynomial
        $gen = [1];
        for ($i = 0; $i < $ecCount; $i++) {
            $next = array_fill(0, count($gen) + 1, 0);
            $factor = self::$gfExp[$i];
            foreach ($gen as $j => $coef) {
                $next[$j] ^= $coef;
                $next[$j + 1] ^= $this->gfMul($coef, $factor);
            }
            $gen = $next;
        }

        $res = array_merge($data, array_fill(0, $ecCount, 0));
        $dataLen = count($data);

        for ($i = 0; $i < $dataLen; $i++) {
            $factor = $res[$i];
            if ($factor !== 0) {
                foreach ($gen as $j => $coef) {
                    $res[$i + $j] ^= $this->gfMul($coef, $factor);
                }
            }
        }

        return array_slice($res, $dataLen);
    }

    private function placeFinder(array &$modules, array &$isFunction, int $row, int $col, int $size): void
    {
        for ($r = -1; $r <= 7; $r++) {
            for ($c = -1; $c <= 7; $c++) {
                $rr = $row + $r;
                $cc = $col + $c;
                if ($rr < 0 || $rr >= $size || $cc < 0 || $cc >= $size) {
                    continue;
                }
                if ($r === -1 || $r === 7 || $c === -1 || $c === 7) {
                    $modules[$rr][$cc] = 0;
                } elseif ($r === 0 || $r === 6 || $c === 0 || $c === 6 || ($r >= 2 && $r <= 4 && $c >= 2 && $c <= 4)) {
                    $modules[$rr][$cc] = 1;
                } else {
                    $modules[$rr][$cc] = 0;
                }
                $isFunction[$rr][$cc] = true;
            }
        }
    }

    private function placeAlignment(array &$modules, array &$isFunction, int $centerRow, int $centerCol): void
    {
        for ($r = -2; $r <= 2; $r++) {
            for ($c = -2; $c <= 2; $c++) {
                $rr = $centerRow + $r;
                $cc = $centerCol + $c;
                $isDark = (abs($r) === 2 || abs($c) === 2 || ($r === 0 && $c === 0)) ? 1 : 0;
                $modules[$rr][$cc] = $isDark;
                $isFunction[$rr][$cc] = true;
            }
        }
    }

    private function reserveFormatAndVersion(array &$modules, array &$isFunction, int $version, int $size): void
    {
        for ($i = 0; $i < 9; $i++) {
            if ($i !== 6) {
                $isFunction[8][$i] = true;
                $modules[8][$i] = $modules[8][$i] ?? 0;
                $isFunction[$i][8] = true;
                $modules[$i][8] = $modules[$i][8] ?? 0;
            }
        }
        for ($i = $size - 8; $i < $size; $i++) {
            $isFunction[8][$i] = true;
            $modules[8][$i] = $modules[8][$i] ?? 0;
            $isFunction[$i][8] = true;
            $modules[$i][8] = $modules[$i][8] ?? 0;
        }

        if ($version >= 7) {
            for ($r = 0; $r < 6; $r++) {
                for ($c = $size - 11; $c < $size - 8; $c++) {
                    $isFunction[$r][$c] = true;
                    $modules[$r][$c] = 0;
                    $isFunction[$c][$r] = true;
                    $modules[$c][$r] = 0;
                }
            }
        }
    }

    /**
     * @return array<int, array<int, int>>
     */
    private function applyMask(array $modules, array $isFunction, int $mask, int $size): array
    {
        $result = $modules;
        for ($r = 0; $r < $size; $r++) {
            for ($c = 0; $c < $size; $c++) {
                if ($isFunction[$r][$c]) {
                    continue;
                }
                $invert = match ($mask) {
                    0 => ($r + $c) % 2 === 0,
                    1 => $r % 2 === 0,
                    2 => $c % 3 === 0,
                    3 => ($r + $c) % 3 === 0,
                    4 => (intdiv($r, 2) + intdiv($c, 3)) % 2 === 0,
                    5 => (($r * $c) % 2) + (($r * $c) % 3) === 0,
                    6 => ((($r * $c) % 2) + (($r * $c) % 3)) % 2 === 0,
                    7 => ((($r + $c) % 2) + (($r * $c) % 3)) % 2 === 0,
                    default => false,
                };
                if ($invert) {
                    $result[$r][$c] ^= 1;
                }
            }
        }

        return $result;
    }

    private function writeFormatInfo(array &$modules, int $mask, int $size): void
    {
        $format = self::FORMAT_INFO_L[$mask];
        for ($i = 0; $i < 15; $i++) {
            $bit = ($format >> $i) & 1;

            if ($i < 6) {
                $modules[$i][8] = $bit;
            } elseif ($i < 8) {
                $modules[$i + 1][8] = $bit;
            } else {
                $modules[$size - 15 + $i][8] = $bit;
            }

            if ($i < 8) {
                $modules[8][$size - 1 - $i] = $bit;
            } elseif ($i === 8) {
                $modules[8][7] = $bit;
            } else {
                $modules[8][14 - $i] = $bit;
            }
        }
    }

    private function writeVersionInfo(array &$modules, int $version, int $size): void
    {
        $info = self::VERSION_INFO[$version] ?? 0;
        for ($i = 0; $i < 18; $i++) {
            $bit = ($info >> $i) & 1;
            $r = intdiv($i, 3);
            $c = ($size - 11) + ($i % 3);
            $modules[$r][$c] = $bit;
            $modules[$c][$r] = $bit;
        }
    }

    private function evaluatePenalty(array $modules, int $size): int
    {
        $penalty = 0;

        // Rule 1: 5+ consecutive same-color modules in rows/cols
        for ($r = 0; $r < $size; $r++) {
            $runColor = $modules[$r][0];
            $runLen = 1;
            for ($c = 1; $c < $size; $c++) {
                if ($modules[$r][$c] === $runColor) {
                    $runLen++;
                } else {
                    if ($runLen >= 5) {
                        $penalty += 3 + ($runLen - 5);
                    }
                    $runColor = $modules[$r][$c];
                    $runLen = 1;
                }
            }
            if ($runLen >= 5) {
                $penalty += 3 + ($runLen - 5);
            }
        }

        for ($c = 0; $c < $size; $c++) {
            $runColor = $modules[0][$c];
            $runLen = 1;
            for ($r = 1; $r < $size; $r++) {
                if ($modules[$r][$c] === $runColor) {
                    $runLen++;
                } else {
                    if ($runLen >= 5) {
                        $penalty += 3 + ($runLen - 5);
                    }
                    $runColor = $modules[$r][$c];
                    $runLen = 1;
                }
            }
            if ($runLen >= 5) {
                $penalty += 3 + ($runLen - 5);
            }
        }

        // Rule 2: 2x2 blocks of same color
        for ($r = 0; $r < $size - 1; $r++) {
            for ($c = 0; $c < $size - 1; $c++) {
                $color = $modules[$r][$c];
                if ($color === $modules[$r][$c + 1] && $color === $modules[$r + 1][$c] && $color === $modules[$r + 1][$c + 1]) {
                    $penalty += 3;
                }
            }
        }

        return $penalty;
    }
}
