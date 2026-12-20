<?php

/**
 * Generates the eight article thumbnails locally with PHP GD.
 *
 * Usage: php database/seeders/data/generate-thumbnails.php
 *
 * The output is intentionally deterministic so the visual identity stays
 * consistent across all editorial thumbnails: 1200x675, deep navy-to-blue
 * gradient, subtle grid, glowing orbital badge, and blue line-art icon.
 */
const WIDTH = 1200;
const HEIGHT = 675;
const SCALE = 2;

const NAVY = [5, 22, 38];
const DEEP_BLUE = [8, 60, 86];
const BRAND = [8, 117, 166];
const SKY = [56, 189, 248];
const CYAN = [34, 211, 238];
const ICE = [224, 242, 254];
const AMBER = [251, 191, 36];

function px(float|int $value): int
{
    return (int) round($value * SCALE);
}

function rgba(GdImage $image, array $rgb, int $alpha = 0): int
{
    return imagecolorallocatealpha($image, $rgb[0], $rgb[1], $rgb[2], $alpha);
}

function verticalGradient(GdImage $image, array $from, array $to): void
{
    $height = HEIGHT * SCALE;

    for ($y = 0; $y < $height; $y++) {
        $t = $y / max(1, $height - 1);
        $color = imagecolorallocate(
            $image,
            (int) round($from[0] + ($to[0] - $from[0]) * $t),
            (int) round($from[1] + ($to[1] - $from[1]) * $t),
            (int) round($from[2] + ($to[2] - $from[2]) * $t),
        );

        imagefilledrectangle($image, 0, $y, WIDTH * SCALE, $y, $color);
    }
}

function drawLine(GdImage $image, float $x1, float $y1, float $x2, float $y2, int $color, float $thickness = 8): void
{
    imagesetthickness($image, max(1, px($thickness)));
    imageline($image, px($x1), px($y1), px($x2), px($y2), $color);
}

/**
 * @param  list<array{0: float, 1: float}>  $points
 */
function polyline(GdImage $image, array $points, int $color, float $thickness = 8): void
{
    for ($i = 0; $i < count($points) - 1; $i++) {
        drawLine(
            $image,
            $points[$i][0],
            $points[$i][1],
            $points[$i + 1][0],
            $points[$i + 1][1],
            $color,
            $thickness,
        );
    }
}

/**
 * @param  list<array{0: float, 1: float}>  $points
 */
function filledPolygon(GdImage $image, array $points, int $color): void
{
    $flat = [];

    foreach ($points as $point) {
        $flat[] = px($point[0]);
        $flat[] = px($point[1]);
    }

    imagefilledpolygon($image, $flat, $color);
}

/**
 * @param  list<array{0: float, 1: float}>  $points
 */
function polygonOutline(GdImage $image, array $points, int $color, float $thickness = 6): void
{
    $points[] = $points[0];
    polyline($image, $points, $color, $thickness);
}

function circle(GdImage $image, float $cx, float $cy, float $radius, int $color, bool $filled = true): void
{
    if ($filled) {
        imagefilledellipse($image, px($cx), px($cy), px($radius * 2), px($radius * 2), $color);

        return;
    }

    imagesetthickness($image, max(1, px(5)));
    imageellipse($image, px($cx), px($cy), px($radius * 2), px($radius * 2), $color);
}

function roundedRect(GdImage $image, float $x1, float $y1, float $x2, float $y2, float $radius, int $color): void
{
    imagefilledrectangle($image, px($x1 + $radius), px($y1), px($x2 - $radius), px($y2), $color);
    imagefilledrectangle($image, px($x1), px($y1 + $radius), px($x2), px($y2 - $radius), $color);

    circle($image, $x1 + $radius, $y1 + $radius, $radius, $color);
    circle($image, $x2 - $radius, $y1 + $radius, $radius, $color);
    circle($image, $x1 + $radius, $y2 - $radius, $radius, $color);
    circle($image, $x2 - $radius, $y2 - $radius, $radius, $color);
}

function star(GdImage $image, float $cx, float $cy, float $outer, float $inner, int $color): void
{
    $points = [];

    for ($i = 0; $i < 10; $i++) {
        $radius = $i % 2 === 0 ? $outer : $inner;
        $angle = (-M_PI / 2) + ($i * M_PI / 5);
        $points[] = [$cx + cos($angle) * $radius, $cy + sin($angle) * $radius];
    }

    filledPolygon($image, $points, $color);
}

function baseCanvas(): GdImage
{
    $image = imagecreatetruecolor(WIDTH * SCALE, HEIGHT * SCALE);
    imagealphablending($image, true);
    imageantialias($image, true);

    verticalGradient($image, NAVY, DEEP_BLUE);

    // Soft light pools for depth.
    imagefilledellipse($image, px(1010), px(150), px(760), px(600), rgba($image, SKY, 108));
    imagefilledellipse($image, px(180), px(560), px(700), px(520), rgba($image, BRAND, 92));

    // Subtle technical grid.
    $grid = rgba($image, [255, 255, 255], 120);
    imagesetthickness($image, max(1, px(1)));

    for ($x = 0; $x <= WIDTH; $x += 75) {
        imageline($image, px($x), 0, px($x), HEIGHT * SCALE, $grid);
    }

    for ($y = 0; $y <= HEIGHT; $y += 75) {
        imageline($image, 0, px($y), WIDTH * SCALE, px($y), $grid);
    }

    // Orbital halo behind the icon badge.
    $orbit = rgba($image, SKY, 112);
    imagesetthickness($image, max(1, px(2)));
    imageellipse($image, px(600), px(330), px(530), px(530), $orbit);
    imageellipse($image, px(600), px(330), px(610), px(610), rgba($image, CYAN, 120));

    $badgeOuter = rgba($image, [125, 211, 252], 110);
    $badgeInner = rgba($image, [4, 30, 48], 40);

    circle($image, 600, 330, 218, $badgeOuter);
    circle($image, 600, 330, 206, $badgeInner);

    // Satellite markers on the orbit.
    foreach ([[352, 168], [842, 190], [390, 520], [830, 505]] as $satellite) {
        circle($image, $satellite[0], $satellite[1], 6, rgba($image, ICE, 20));
        circle($image, $satellite[0], $satellite[1], 3, rgba($image, CYAN, 0));
    }

    // Accent line at the bottom.
    imagesetthickness($image, max(1, px(4)));
    imageline($image, 0, px(648), WIDTH * SCALE, px(648), rgba($image, CYAN, 55));

    return $image;
}

function saveCanvas(GdImage $image, string $slug): void
{
    $target = dirname(__DIR__, 3).'/storage/app/public/articles/'.$slug.'.jpg';

    if (! is_dir(dirname($target))) {
        mkdir(dirname($target), 0775, true);
    }

    $final = imagecreatetruecolor(WIDTH, HEIGHT);
    imagecopyresampled($final, $image, 0, 0, 0, 0, WIDTH, HEIGHT, WIDTH * SCALE, HEIGHT * SCALE);
    imagejpeg($final, $target, 90);

    echo "Generated {$target}\n";
}

function drawAi(GdImage $image): void
{
    $white = rgba($image, ICE, 0);
    $navy = rgba($image, [5, 22, 38], 0);
    $cyan = rgba($image, CYAN, 0);

    // Neural connections are drawn first so the head stays readable.
    foreach ([[468, 230], [736, 246], [470, 430], [726, 424]] as $node) {
        drawLine($image, 600, 330, $node[0], $node[1], rgba($image, CYAN, 105), 2);
    }

    // Robot head.
    roundedRect($image, 520, 268, 680, 400, 34, $white);
    roundedRect($image, 506, 312, 526, 356, 8, rgba($image, [186, 230, 253], 0));
    roundedRect($image, 674, 312, 694, 356, 8, rgba($image, [186, 230, 253], 0));

    circle($image, 566, 328, 13, $navy);
    circle($image, 634, 328, 13, $navy);
    circle($image, 569, 324, 4, $cyan);
    circle($image, 637, 324, 4, $cyan);

    drawLine($image, 576, 370, 624, 370, $navy, 7);

    // Antenna.
    drawLine($image, 600, 268, 600, 232, $white, 7);
    circle($image, 600, 226, 9, $cyan);

    // Circuit traces.
    polyline($image, [[520, 292], [470, 292], [452, 274]], $cyan, 6);
    polyline($image, [[680, 378], [730, 378], [748, 396]], $cyan, 6);
    circle($image, 448, 271, 7, $white);
    circle($image, 752, 399, 7, $white);

    foreach ([[468, 230], [736, 246], [470, 430], [726, 424]] as $node) {
        circle($image, $node[0], $node[1], 8, rgba($image, ICE, 30));
        circle($image, $node[0], $node[1], 3, $cyan);
    }
}

function drawLaravel(GdImage $image): void
{
    $white = rgba($image, ICE, 0);
    $navy = rgba($image, [5, 22, 38], 0);
    $cyan = rgba($image, CYAN, 0);

    // Laptop screen.
    roundedRect($image, 486, 238, 714, 406, 18, $white);
    roundedRect($image, 498, 250, 702, 394, 10, $navy);

    // Laptop base.
    filledPolygon($image, [[456, 406], [744, 406], [772, 438], [428, 438]], $white);
    roundedRect($image, 566, 414, 634, 422, 4, rgba($image, [186, 230, 253], 0));

    // Code brackets.
    polyline($image, [[566, 290], [532, 322], [566, 354]], $cyan, 10);
    polyline($image, [[634, 290], [668, 322], [634, 354]], $cyan, 10);
    drawLine($image, 620, 282, 580, 362, rgba($image, [125, 211, 252], 0), 9);

    // Routing nodes.
    $route = rgba($image, CYAN, 40);
    polyline($image, [[456, 268], [414, 268], [394, 248]], $route, 5);
    polyline($image, [[452, 330], [408, 330], [388, 350]], $route, 5);
    polyline($image, [[744, 300], [784, 300], [804, 280]], $route, 5);
    circle($image, 390, 245, 7, $white);
    circle($image, 384, 353, 7, $white);
    circle($image, 808, 277, 7, $white);
}

function drawCloud(GdImage $image): void
{
    $white = rgba($image, ICE, 0);
    $cyan = rgba($image, CYAN, 0);
    $navy = rgba($image, [5, 22, 38], 0);

    // Floating connections are drawn first so the cloud stays clean.
    foreach ([[474, 250], [744, 248], [770, 366]] as $node) {
        drawLine($image, 600, 310, $node[0], $node[1], rgba($image, CYAN, 100), 3);
    }

    // Cloud body.
    circle($image, 552, 292, 52, $white);
    circle($image, 608, 268, 64, $white);
    circle($image, 664, 292, 48, $white);
    roundedRect($image, 512, 292, 704, 352, 30, $white);

    // Server stack.
    foreach ([0, 48, 96] as $offset) {
        roundedRect($image, 534, 390 + $offset, 666, 428 + $offset, 10, rgba($image, [186, 230, 253], 0));
        drawLine($image, 548, 409 + $offset, 592, 409 + $offset, $navy, 4);
        circle($image, 648, 409 + $offset, 5, $cyan);
    }

    // Data links.
    drawLine($image, 570, 352, 570, 386, rgba($image, CYAN, 75), 4);
    drawLine($image, 630, 352, 630, 386, rgba($image, CYAN, 75), 4);

    foreach ([[474, 250], [744, 248], [770, 366]] as $node) {
        circle($image, $node[0], $node[1], 7, $white);
    }
}

function drawSecurity(GdImage $image): void
{
    $white = rgba($image, ICE, 0);
    $navy = rgba($image, [5, 22, 38], 0);
    $cyan = rgba($image, CYAN, 0);
    $sky = rgba($image, [125, 211, 252], 0);

    // Circuit nodes are drawn first so the shield stays clean.
    foreach ([[450, 250], [750, 250], [450, 400], [750, 400]] as $node) {
        drawLine($image, 600, 330, $node[0], $node[1], rgba($image, CYAN, 105), 3);
    }

    // Shield.
    filledPolygon($image, [[600, 216], [710, 258], [700, 372], [600, 446], [500, 372], [490, 258]], $white);
    filledPolygon($image, [[600, 242], [686, 274], [678, 362], [600, 418], [522, 362], [514, 274]], $sky);
    polygonOutline($image, [[600, 216], [710, 258], [700, 372], [600, 446], [500, 372], [490, 258]], $cyan, 5);

    // Padlock.
    roundedRect($image, 558, 318, 642, 390, 12, $navy);
    imagesetthickness($image, px(11));
    imagearc($image, px(600), px(318), px(58), px(58), 180, 360, $navy);
    circle($image, 600, 348, 8, $cyan);
    drawLine($image, 600, 354, 600, 370, $cyan, 7);

    foreach ([[450, 250], [750, 250], [450, 400], [750, 400]] as $node) {
        circle($image, $node[0], $node[1], 8, $white);
    }
}

function drawSplit(GdImage $image): void
{
    $white = rgba($image, ICE, 0);
    $navy = rgba($image, [5, 22, 38], 0);
    $cyan = rgba($image, CYAN, 0);
    $sky = rgba($image, [125, 211, 252], 0);

    // Browser window.
    roundedRect($image, 438, 248, 588, 414, 14, $white);
    roundedRect($image, 448, 258, 578, 300, 8, rgba($image, BRAND, 0));
    circle($image, 462, 279, 5, $cyan);
    circle($image, 478, 279, 5, rgba($image, [125, 211, 252], 0));
    circle($image, 494, 279, 5, $white);

    foreach ([[310, 90], [338, 60], [370, 75]] as $index => $line) {
        roundedRect($image, 460, $line[0], 566, $line[0] + 13, 6, rgba($image, [186, 230, 253], 0));
    }

    // Server stack.
    foreach ([0, 54, 108] as $offset) {
        roundedRect($image, 626, 254 + $offset, 766, 300 + $offset, 10, $white);
        drawLine($image, 644, 277 + $offset, 700, 277 + $offset, $navy, 5);
        circle($image, 746, 277 + $offset, 6, $cyan);
    }

    // API bridge.
    drawLine($image, 596, 330, 618, 330, $cyan, 5);
    circle($image, 607, 330, 4, $white);
    polyline($image, [[596, 330], [618, 330]], $cyan, 5);
    filledPolygon($image, [[620, 330], [610, 323], [610, 337]], $cyan);

    // Floating dots.
    foreach ([[430, 220], [780, 226], [790, 420]] as $node) {
        circle($image, $node[0], $node[1], 6, $sky);
    }
}

function drawData(GdImage $image): void
{
    $white = rgba($image, ICE, 0);
    $navy = rgba($image, [5, 22, 38], 0);
    $cyan = rgba($image, CYAN, 0);
    $sky = rgba($image, [125, 211, 252], 0);

    // Dashboard panel.
    roundedRect($image, 456, 236, 744, 428, 18, $white);
    drawLine($image, 480, 286, 720, 286, rgba($image, [186, 230, 253], 0), 3);

    // Bars.
    $bars = [[496, 382, 68], [534, 358, 92], [572, 372, 78], [610, 338, 112]];
    $fills = [rgba($image, BRAND, 0), rgba($image, SKY, 0), rgba($image, BRAND, 0), rgba($image, SKY, 0)];

    foreach ($bars as $index => $bar) {
        roundedRect($image, $bar[0], $bar[1], $bar[0] + 22, 400, 5, $fills[$index]);
        drawLine($image, $bar[0] + 11, $bar[1], $bar[0] + 11, 400, $fills[$index], 2);
    }

    // Line chart.
    polyline($image, [[466, 330], [506, 306], [546, 318], [586, 284], [626, 296], [666, 262], [706, 274]], $cyan, 7);

    foreach ([[466, 330], [506, 306], [546, 318], [586, 284], [626, 296], [666, 262], [706, 274]] as $point) {
        circle($image, $point[0], $point[1], 5, $navy);
    }

    // Magnifier.
    imagesetthickness($image, px(8));
    imageellipse($image, px(690), px(372), px(62), px(62), $navy);
    drawLine($image, 712, 394, 738, 420, $navy, 9);
    circle($image, 690, 372, 22, rgba($image, CYAN, 80));

    // Floating nodes.
    foreach ([[430, 250], [768, 250], [430, 410]] as $node) {
        circle($image, $node[0], $node[1], 6, $sky);
    }
}

function drawCareer(GdImage $image): void
{
    $white = rgba($image, ICE, 0);
    $cyan = rgba($image, CYAN, 0);
    $sky = rgba($image, [125, 211, 252], 0);
    $amber = rgba($image, AMBER, 0);

    // Ascending steps.
    $steps = [
        [456, 402, 532, 444],
        [532, 366, 608, 444],
        [608, 330, 684, 444],
        [684, 294, 760, 444],
    ];
    $shades = [
        rgba($image, BRAND, 0),
        rgba($image, [14, 116, 144], 0),
        rgba($image, [8, 145, 178], 0),
        rgba($image, [14, 165, 233], 0),
    ];

    foreach ($steps as $index => $step) {
        roundedRect($image, $step[0], $step[1], $step[2], $step[3], 8, $shades[$index]);
        drawLine($image, $step[0] + 8, $step[1] + 8, $step[2] - 8, $step[1] + 8, $white, 3);
    }

    // Rising trajectory.
    polyline($image, [[480, 386], [556, 350], [632, 314], [708, 278]], $cyan, 10);
    filledPolygon($image, [[716, 270], [700, 276], [710, 290]], $cyan);

    // Milestone markers.
    foreach ([[480, 386], [556, 350], [632, 314]] as $marker) {
        circle($image, $marker[0], $marker[1], 7, $white);
    }

    // Star at the summit.
    star($image, 722, 242, 30, 13, $amber);
    circle($image, 722, 242, 8, $white);

    // Small flag line.
    drawLine($image, 708, 278, 708, 252, $white, 4);
}

function drawEducation(GdImage $image): void
{
    $white = rgba($image, ICE, 0);
    $navy = rgba($image, [5, 22, 38], 0);
    $cyan = rgba($image, CYAN, 0);
    $sky = rgba($image, [125, 211, 252], 0);

    // Graduation cap.
    filledPolygon($image, [[600, 212], [700, 250], [600, 288], [500, 250]], $white);
    filledPolygon($image, [[564, 265], [636, 265], [650, 292], [550, 292]], rgba($image, [125, 211, 252], 0));
    drawLine($image, 698, 250, 710, 306, $white, 4);
    circle($image, 712, 310, 6, $cyan);

    // Laptop screen.
    roundedRect($image, 486, 316, 714, 438, 14, $white);
    roundedRect($image, 498, 328, 702, 426, 8, $navy);

    // Online class content.
    circle($image, 600, 377, 27, rgba($image, CYAN, 45));
    filledPolygon($image, [[592, 363], [592, 391], [616, 377]], $cyan);

    // Course lines.
    foreach ([[544, 340, 656, 340], [544, 414, 620, 414]] as $line) {
        drawLine($image, $line[0], $line[1], $line[2], $line[3], rgba($image, [125, 211, 252], 0), 5);
    }

    // Laptop base.
    filledPolygon($image, [[458, 438], [742, 438], [770, 466], [430, 466]], $white);
    roundedRect($image, 568, 444, 632, 452, 4, rgba($image, [186, 230, 253], 0));

    // Floating book pages.
    foreach ([[418, 330], [770, 344]] as $index => $origin) {
        filledPolygon($image, [
            [$origin[0], $origin[1]],
            [$origin[0] + 34, $origin[1] - 10],
            [$origin[0] + 34, $origin[1] + 30],
            [$origin[0], $origin[1] + 40],
        ], rgba($image, [186, 230, 253], $index === 0 ? 20 : 40));
    }
}

$illustrations = [
    'artificial-intelligence' => 'drawAi',
    'laravel-development' => 'drawLaravel',
    'cloud-computing' => 'drawCloud',
    'cyber-security' => 'drawSecurity',
    'backend-frontend' => 'drawSplit',
    'data-science' => 'drawData',
    'software-engineering-career' => 'drawCareer',
    'digital-education' => 'drawEducation',
];

foreach ($illustrations as $slug => $drawer) {
    $canvas = baseCanvas();
    $drawer($canvas);
    saveCanvas($canvas, $slug);
}

echo 'Done: '.count($illustrations)." thumbnails.\n";
