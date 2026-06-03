<?php
/**
 * HustleVerse Sprite Slicer v5 — UNIFORM SIZE
 * All frames padded to same canvas size per animation row.
 * This prevents blinking/jumping when Phaser switches frames.
 */

$srcPath = 'public/assets/hustle-verse/sprite.png';
$outDir  = 'public/assets/hustle-verse/sprites';

if (!is_dir($outDir)) mkdir($outDir, 0777, true);

$src = imagecreatefrompng($srcPath);
$srcW = imagesx($src);
$srcH = imagesy($src);
echo "Source: {$srcW}x{$srcH}\n";

// Sample BG color
$bgSamples = [];
for ($x = 0; $x < 10; $x++) {
    for ($y = 0; $y < 10; $y++) {
        $rgb = imagecolorat($src, $x, $y);
        $bgSamples[] = [($rgb >> 16) & 0xFF, ($rgb >> 8) & 0xFF, $rgb & 0xFF];
    }
}
$bgR = round(array_sum(array_column($bgSamples, 0)) / count($bgSamples));
$bgG = round(array_sum(array_column($bgSamples, 1)) / count($bgSamples));
$bgB = round(array_sum(array_column($bgSamples, 2)) / count($bgSamples));
echo "Background color: RGB({$bgR}, {$bgG}, {$bgB})\n\n";

// Frame definitions: [name => [srcX, srcY, srcW, srcH]]
$r1y = 55;  $r1h = 180;
$r2y = 320; $r2h = 195;
$r3y = 600; $r3h = 150;
$r4y = 850; $r4h = 130;

$frames = [
    'idle_0' => [40,$r1y,97,$r1h], 'idle_1' => [149,$r1y,95,$r1h],
    'idle_2' => [255,$r1y,96,$r1h], 'idle_3' => [364,$r1y,95,$r1h],
    'walk_0' => [495,$r1y,98,$r1h], 'walk_1' => [607,$r1y,92,$r1h],
    'walk_2' => [715,$r1y,102,$r1h], 'walk_3' => [837,$r1y,105,$r1h],
    'run_0' => [985,$r1y,129,$r1h], 'run_1' => [1126,$r1y,100,$r1h],
    'run_2' => [1240,$r1y,130,$r1h], 'run_3' => [1380,$r1y,128,$r1h],
    'jump_0' => [23,$r2y,95,$r2h], 'jump_1' => [131,$r2y,99,$r2h], 'jump_2' => [245,$r2y,96,$r2h],
    'attack_0' => [360,$r2y,91,$r2h], 'attack_1' => [466,$r2y,141,$r2h],
    'attack_2' => [614,$r2y,120,$r2h], 'attack_3' => [734,$r2y,130,$r2h],
    'skill_0' => [992,$r2y,82,$r2h], 'skill_1' => [1082,$r2y,150,$r2h], 'skill_2' => [1280,$r2y,234,$r2h],
    'crouch_0' => [36,$r3y,95,$r3h], 'crouch_1' => [150,$r3y,94,$r3h],
    'crouch_2' => [267,$r3y,93,$r3h], 'crouch_3' => [387,$r3y,86,$r3h],
    'sit_0' => [516,$r3y,90,$r3h], 'sit_1' => [627,$r3y,90,$r3h],
    'hurt_0' => [741,$r3y,84,$r3h], 'hurt_1' => [860,$r3y,89,$r3h],
    'hurt_2' => [973,$r3y,107,$r3h], 'hurt_3' => [1097,$r3y,123,$r3h],
    'dead_0' => [22,$r4y,129,$r4h], 'dead_1' => [168,$r4y,108,$r4h],
    'dead_2' => [295,$r4y,123,$r4h], 'dead_3' => [439,$r4y,135,$r4h],
    'expr_sparkle' => [601,$r4y,79,$r4h], 'expr_angry' => [689,$r4y,86,$r4h],
    'expr_shock' => [782,$r4y,79,$r4h], 'expr_cry' => [868,$r4y,80,$r4h],
    'expr_question' => [957,$r4y,78,$r4h], 'expr_surprise' => [1042,$r4y,80,$r4h],
    'expr_happy' => [1129,$r4y,80,$r4h], 'expr_sleep' => [1219,$r4y,79,$r4h],
    'expr_blush' => [1311,$r4y,80,$r4h], 'expr_love' => [1402,$r4y,91,$r4h],
];

// Group by animation and find max width per group
$groups = [];
foreach ($frames as $name => $rect) {
    $prefix = preg_replace('/_\d+$/', '', $name);
    $groups[$prefix][] = ['name' => $name, 'rect' => $rect];
}

// Find GLOBAL max width and max height for uniform canvas
$globalMaxW = 0;
$globalMaxH = 0;
foreach ($frames as $name => $rect) {
    $globalMaxW = max($globalMaxW, $rect[2]);
    $globalMaxH = max($globalMaxH, $rect[3]);
}

// Use a single uniform canvas: max width/height across ALL frames
// This ensures consistent centering regardless of animation
$canvasW = $globalMaxW;  // Will be ~234 (skill_2 is widest)
$canvasH = $globalMaxH;  // Will be ~195 (row2 tallest)

// Actually, skill_2 is an outlier. Let's find max per HEIGHT GROUP
// Row 1 (180h): idle, walk, run
// Row 2 (195h): jump, attack, skill  
// Row 3 (150h): crouch, sit, hurt
// Row 4 (130h): dead, expr

// Better: uniform per row height group
$rowGroups = [
    180 => ['idle', 'walk', 'run'],
    195 => ['jump', 'attack', 'skill'],
    150 => ['crouch', 'sit', 'hurt'],
    130 => ['dead', 'expr_sparkle', 'expr_angry', 'expr_shock', 'expr_cry', 
            'expr_question', 'expr_surprise', 'expr_happy', 'expr_sleep', 
            'expr_blush', 'expr_love'],
];

// Find max width per row group
$rowMaxW = [];
foreach ($rowGroups as $h => $prefixes) {
    $maxW = 0;
    foreach ($frames as $name => $rect) {
        $prefix = preg_replace('/_\d+$/', '', $name);
        if (in_array($prefix, $prefixes)) {
            $maxW = max($maxW, $rect[2]);
        }
    }
    $rowMaxW[$h] = $maxW;
    echo "Row h=$h: maxW=$maxW\n";
}

echo "\nProcessing " . count($frames) . " frames (uniform canvas per row)...\n\n";

foreach ($frames as $name => $rect) {
    list($fx, $fy, $fw, $fh) = $rect;
    
    // Determine which row this belongs to
    $prefix = preg_replace('/_\d+$/', '', $name);
    $rowH = $fh;
    $maxW = $rowMaxW[$rowH] ?? $fw;
    
    // Canvas size: max width for this row, fixed height for this row
    $cw = $maxW;
    $ch = $rowH;
    
    // Center the character horizontally on the canvas
    $offsetX = intval(($cw - $fw) / 2);
    $offsetY = 0; // Align top since heights are the same within a row
    
    // Create uniform canvas
    $frame = imagecreatetruecolor($cw, $ch);
    imagealphablending($frame, false);
    imagesavealpha($frame, true);
    
    $trans = imagecolorallocatealpha($frame, 0, 0, 0, 127);
    imagefilledrectangle($frame, 0, 0, $cw - 1, $ch - 1, $trans);
    
    // Copy pixels centered, with bg removal
    $copyW = min($fw, $srcW - $fx);
    $copyH = min($fh, $srcH - $fy);
    $removed = 0;
    $kept = 0;
    
    for ($py = 0; $py < $copyH; $py++) {
        for ($px = 0; $px < $copyW; $px++) {
            $srcRGBA = imagecolorat($src, $fx + $px, $fy + $py);
            $r = ($srcRGBA >> 16) & 0xFF;
            $g = ($srcRGBA >> 8) & 0xFF;
            $b = $srcRGBA & 0xFF;
            $a = ($srcRGBA >> 24) & 0x7F;
            
            $dist = sqrt(pow($r - $bgR, 2) + pow($g - $bgG, 2) + pow($b - $bgB, 2));
            
            if ($dist < 15) {
                $removed++;
                continue;
            }
            
            $color = imagecolorallocatealpha($frame, $r, $g, $b, $a);
            imagesetpixel($frame, $offsetX + $px, $offsetY + $py, $color);
            $kept++;
        }
    }
    
    $outPath = "{$outDir}/{$name}.png";
    imagepng($frame, $outPath, 9);
    imagedestroy($frame);
    
    echo "  ✓ {$name}.png (canvas {$cw}x{$ch}, char {$fw}x{$fh}, offset +{$offsetX}) — {$removed} bg removed, {$kept} kept\n";
}

imagedestroy($src);

echo "\n=== DONE! " . count($frames) . " frames with UNIFORM canvas sizes ===\n";
echo "Blinking should be fixed — all frames in same animation group have identical dimensions.\n";
