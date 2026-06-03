<?php
/**
 * Scan for platform surfaces by detecting horizontal edges.
 * Instead of only green, detect any strong horizontal line (brightness change).
 */

function findPlatforms($path, $label) {
    $img = imagecreatefrompng($path);
    $w = imagesx($img);
    $h = imagesy($img);
    echo "=== $label ($w x $h) ===\n\n";

    // For each row, find horizontal runs of similar-color pixels
    // that have a brightness difference from the row below (edge detection)
    $platforms = [];

    for ($y = intval($h * 0.30); $y < intval($h * 0.95); $y += 2) {
        $runStart = -1;
        $runs = [];

        for ($x = 0; $x < $w; $x++) {
            $rgb1 = imagecolorat($img, $x, $y);
            $r1 = ($rgb1 >> 16) & 0xFF;
            $g1 = ($rgb1 >> 8) & 0xFF;
            $b1 = $rgb1 & 0xFF;
            $bright1 = $r1 * 0.299 + $g1 * 0.587 + $b1 * 0.114;

            // Check pixel 8px below
            $y2 = min($y + 8, $h - 1);
            $rgb2 = imagecolorat($img, $x, $y2);
            $r2 = ($rgb2 >> 16) & 0xFF;
            $g2 = ($rgb2 >> 8) & 0xFF;
            $b2 = $rgb2 & 0xFF;
            $bright2 = $r2 * 0.299 + $g2 * 0.587 + $b2 * 0.114;

            // Edge: brighter on top, darker below (platform surface)
            $isEdge = ($bright1 - $bright2 > 25) && $bright1 > 50;

            if ($isEdge && $runStart === -1) {
                $runStart = $x;
            } elseif (!$isEdge && $runStart !== -1) {
                $span = $x - $runStart;
                if ($span > 60) { // Min 60px wide
                    $runs[] = [$runStart, $x, $span];
                }
                $runStart = -1;
            }
        }
        if ($runStart !== -1) {
            $span = $w - $runStart;
            if ($span > 60) $runs[] = [$runStart, $w, $span];
        }

        if (!empty($runs)) {
            $yPct = round($y / $h, 3);
            foreach ($runs as $r) {
                $xStartPct = round($r[0] / $w, 3);
                $xEndPct = round($r[1] / $w, 3);
                $wPct = round($r[2] / $w, 3);
                echo "  y=" . round($yPct * 100, 1) . "% | x={$xStartPct}-{$xEndPct} (w={$wPct}) | {$r[2]}px\n";
            }
        }
    }

    imagedestroy($img);
    echo "\n";
}

findPlatforms('public/assets/hustle-verse/forest.png', 'FOREST');
findPlatforms('public/assets/hustle-verse/town.png', 'TOWN');
