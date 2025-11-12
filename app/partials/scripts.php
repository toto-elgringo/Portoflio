<?php
$pageScripts = $pageScripts ?? [];

$defaults = [
  'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js'
];

$emitted = [];
foreach (array_merge($defaults, $pageScripts) as $src) {
  if (!$src) continue;
  if (isset($emitted[$src])) continue;
  $emitted[$src] = true;
  $isExternal = preg_match('~^https?://~', $src) === 1;
  $srcAttr = $isExternal ? $src : asset($src);
  echo '<script src="' . e($srcAttr) . '"></script>' . PHP_EOL;
}
