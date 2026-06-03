<?php
/**
 * Compose all transparent sliced PNGs into a new clean sprite sheet
 * with a proper transparent background + new atlas JSON.
 */

$spritesDir = 'public/assets/hustle-verse/sprites';

// Collect all sliced PNGs (exclude sprite.png)
$files = glob("{$spritesDir}/*.png");
$frames = [];
foreach ($files as $f) {
    $name = pathinfo($f, PATHINFO_FILENAME);
    if ($name === 'sprite' || $name === 'spritesheet') continue;
    $frames[$name] = $f;
}

// Sort frames in animation order
uksort($frames, function($a, $b) {
    $order = ['idle','walk','run','jump','attack','skill','crouch','sit','hurt','dead','expr'];
    $getOrder = function($name) use ($order) {
        foreach ($order as $i => $prefix) {
            if (strpos($name, $prefix) === 0) return $i * 100 + intval(preg_replace('/\D/', '', $name));
        }
        return 999;
    };
    return $getOrder($a) - $getOrder($b);
});

echo "Found " . count($frames) . " frames\n";

// Calculate grid layout: fit into rows of 8
$cols = 8;
$rows = ceil(count($frames) / $cols);

// Find max frame dimensions
$maxW = 0; $maxH = 0;
$frameSizes = [];
foreach ($frames as $name => $path) {
    $img = imagecreatefrompng($path);
    $w = imagesx($img); $h = imagesy($img);
    $frameSizes[$name] = [$w, $h];
    if ($w > $maxW) $maxW = $w;
    if ($h > $maxH) $maxH = $h;
    imagedestroy($img);
}

// Add padding
$cellW = $maxW + 4;
$cellH = $maxH + 4;
$sheetW = $cols * $cellW;
$sheetH = $rows * $cellH;

echo "Cell size: {$cellW}x{$cellH}\n";
echo "Sheet size: {$sheetW}x{$sheetH} ({$cols}x{$rows} grid)\n\n";

// Create the new transparent sheet
$sheet = imagecreatetruecolor($sheetW, $sheetH);
imagealphablending($sheet, false);
imagesavealpha($sheet, true);
$transparent = imagecolorallocatealpha($sheet, 0, 0, 0, 127);
imagefilledrectangle($sheet, 0, 0, $sheetW - 1, $sheetH - 1, $transparent);

$atlasFrames = [];
$i = 0;

foreach ($frames as $name => $path) {
    $col = $i % $cols;
    $row = floor($i / $cols);
    $dx = $col * $cellW + 2; // 2px padding
    $dy = $row * $cellH + 2;

    $img = imagecreatefrompng($path);
    imagealphablending($img, false);
    imagesavealpha($img, true);
    $fw = imagesx($img);
    $fh = imagesy($img);

    // Center frame in cell
    $offsetX = floor(($cellW - 4 - $fw) / 2);
    $offsetY = $cellH - 4 - $fh; // bottom-align

    // Copy with alpha preserved
    imagealphablending($sheet, false);
    imagecopy($sheet, $img, $dx + $offsetX, $dy + $offsetY, 0, 0, $fw, $fh);
    imagedestroy($img);

    // Atlas entry uses full cell for consistent animation sizing
    $atlasFrames[$name] = [
        'frame' => [
            'x' => $col * $cellW,
            'y' => $row * $cellH,
            'w' => $cellW,
            'h' => $cellH,
        ],
        'rotated' => false,
        'trimmed' => false,
        'spriteSourceSize' => ['x' => 0, 'y' => 0, 'w' => $cellW, 'h' => $cellH],
        'sourceSize' => ['w' => $cellW, 'h' => $cellH],
    ];

    echo "  [{$col},{$row}] {$name} ({$fw}x{$fh})\n";
    $i++;
}

// Save new sprite sheet
$outSheet = "{$spritesDir}/spritesheet.png";
imagepng($sheet, $outSheet, 9);
imagedestroy($sheet);

// Save new atlas
$atlas = [
    'frames' => $atlasFrames,
    'meta' => [
        'app' => 'HustleVerse',
        'version' => '3.0',
        'image' => 'spritesheet.png',
        'format' => 'RGBA8888',
        'size' => ['w' => $sheetW, 'h' => $sheetH],
        'scale' => '1',
    ],
];

$outAtlas = "{$spritesDir}/spritesheet.json";
file_put_contents($outAtlas, json_encode($atlas, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

echo "\n✓ Sheet: {$outSheet} ({$sheetW}x{$sheetH})\n";
echo "✓ Atlas: {$outAtlas}\n";
echo "=== DONE ===\n";
