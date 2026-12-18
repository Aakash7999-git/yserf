<?php
/**
 * Reusable Dual-Tone Institutional SVG Icon Partial
 * Renders sharp, colorful SVG icon badges tailored for YSERF White + Bhagwa Light Theme.
 * @var string $name  Icon key (education, youth, research, welfare, awareness, skill, compass, target, shield, verify)
 * @var string $tone  Color family (blue, green, cyan, indigo, amber, saffron, navy)
 */
$name = $name ?? 'education';
$tone = $tone ?? 'saffron';

$tones = [
    'saffron' => ['bg' => '#FBF3E9', 'border' => '#EBD1B0', 'primary' => '#252525', 'accent' => '#D98A35', 'soft' => 'rgba(217, 138, 53, 0.22)'],
    'amber'   => ['bg' => '#FFF8ED', 'border' => '#EFD2A8', 'primary' => '#252525', 'accent' => '#C27320', 'soft' => 'rgba(217, 138, 53, 0.22)'],
    'blue'    => ['bg' => '#EAF3FC', 'border' => '#C5DCF5', 'primary' => '#1E3A5F', 'accent' => '#2563EB', 'soft' => 'rgba(37, 99, 235, 0.16)'],
    'green'   => ['bg' => '#EAF3E8', 'border' => '#C2DEC0', 'primary' => '#1F3A26', 'accent' => '#2E7D32', 'soft' => 'rgba(46, 125, 50, 0.18)'],
    'cyan'    => ['bg' => '#E5F3F0', 'border' => '#B8E0D8', 'primary' => '#163D39', 'accent' => '#0D9488', 'soft' => 'rgba(13, 148, 136, 0.18)'],
    'indigo'  => ['bg' => '#F0ECFA', 'border' => '#D4C8F2', 'primary' => '#2F2452', 'accent' => '#6D4AE3', 'soft' => 'rgba(109, 74, 227, 0.18)'],
    'navy'    => ['bg' => '#FBF3E9', 'border' => '#EBD1B0', 'primary' => '#252525', 'accent' => '#A85E18', 'soft' => 'rgba(168, 94, 24, 0.18)'],
];
$p = $tones[$tone] ?? $tones['saffron'];
?>
<span class="pub-svg-badge" style="background: <?= $p['bg'] ?>; border-color: <?= $p['border'] ?>;" aria-hidden="true">
  <?php if ($name === 'education'): ?>
    <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
      <path d="M12 3L2 8.2L12 13.4L22 8.2L12 3Z" fill="<?= $p['soft'] ?>" stroke="<?= $p['primary'] ?>" stroke-width="1.7" stroke-linejoin="round"/>
      <path d="M6 10.6V16.2C6 18.1 8.7 19.6 12 19.6C15.3 19.6 18 18.1 18 16.2V10.6" stroke="<?= $p['accent'] ?>" stroke-width="1.7" stroke-linecap="round"/>
      <path d="M21 9.2V15.5" stroke="<?= $p['accent'] ?>" stroke-width="1.7" stroke-linecap="round"/>
    </svg>
  <?php elseif ($name === 'youth'): ?>
    <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
      <circle cx="12" cy="7.2" r="3.4" fill="<?= $p['soft'] ?>" stroke="<?= $p['primary'] ?>" stroke-width="1.7"/>
      <path d="M5.5 20.5C5.5 16.8 8.4 14 12 14C15.6 14 18.5 16.8 18.5 20.5" stroke="<?= $p['primary'] ?>" stroke-width="1.7" stroke-linecap="round"/>
      <path d="M18 4L19.4 6.6L22 7L20 9L20.5 11.6L18 10.2L15.5 11.6" stroke="<?= $p['accent'] ?>" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
  <?php elseif ($name === 'research'): ?>
    <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
      <rect x="4" y="3.5" width="13" height="17" rx="2.2" fill="<?= $p['soft'] ?>" stroke="<?= $p['primary'] ?>" stroke-width="1.7"/>
      <path d="M7.5 8H13.5M7.5 11.5H12.5" stroke="<?= $p['primary'] ?>" stroke-width="1.6" stroke-linecap="round"/>
      <circle cx="16.5" cy="15.5" r="3.5" fill="#FFFFFF" stroke="<?= $p['accent'] ?>" stroke-width="1.7"/>
      <path d="M19.2 18.2L21.5 20.5" stroke="<?= $p['accent'] ?>" stroke-width="1.8" stroke-linecap="round"/>
    </svg>
  <?php elseif ($name === 'welfare'): ?>
    <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
      <path d="M12 20.2C12 20.2 4 15.1 4 9.2C4 6.6 6 4.6 8.5 4.6C10.1 4.6 11.4 5.4 12 6.6C12.6 5.4 13.9 4.6 15.5 4.6C18 4.6 20 6.6 20 9.2C20 15.1 12 20.2 12 20.2Z" fill="<?= $p['soft'] ?>" stroke="<?= $p['primary'] ?>" stroke-width="1.7" stroke-linejoin="round"/>
      <path d="M12 8.8V13.8M9.5 11.3H14.5" stroke="<?= $p['accent'] ?>" stroke-width="1.8" stroke-linecap="round"/>
    </svg>
  <?php elseif ($name === 'awareness'): ?>
    <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
      <path d="M4.5 10.5V13.5C4.5 14.3 5.2 15 6 15H8.5L15.5 18.8V5.2L8.5 9H6C5.2 9 4.5 9.7 4.5 10.5Z" fill="<?= $p['soft'] ?>" stroke="<?= $p['primary'] ?>" stroke-width="1.7" stroke-linejoin="round"/>
      <path d="M18.5 9C19.6 10.1 20.2 11.5 20.2 12C20.2 12.5 19.6 13.9 18.5 15" stroke="<?= $p['accent'] ?>" stroke-width="1.8" stroke-linecap="round"/>
    </svg>
  <?php elseif ($name === 'skill'): ?>
    <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
      <circle cx="12" cy="12" r="3.2" fill="<?= $p['soft'] ?>" stroke="<?= $p['accent'] ?>" stroke-width="1.7"/>
      <path d="M12 3.2V5.4M12 18.6V20.8M4.2 12H6.4M17.6 12H19.8M6.5 6.5L8 8M16 16L17.5 17.5M17.5 6.5L16 8M8 16L6.5 17.5" stroke="<?= $p['primary'] ?>" stroke-width="1.7" stroke-linecap="round"/>
    </svg>
  <?php elseif ($name === 'compass'): ?>
    <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
      <circle cx="12" cy="12" r="8.8" fill="<?= $p['soft'] ?>" stroke="<?= $p['primary'] ?>" stroke-width="1.7"/>
      <polygon points="15.4,8.6 13.6,13.6 8.6,15.4 10.4,10.4" fill="<?= $p['accent'] ?>" stroke="<?= $p['primary'] ?>" stroke-width="1.2" stroke-linejoin="round"/>
    </svg>
  <?php elseif ($name === 'target'): ?>
    <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
      <circle cx="12" cy="12" r="8.5" fill="<?= $p['soft'] ?>" stroke="<?= $p['primary'] ?>" stroke-width="1.7"/>
      <circle cx="12" cy="12" r="4.6" fill="#FFFFFF" stroke="<?= $p['accent'] ?>" stroke-width="1.7"/>
      <circle cx="12" cy="12" r="1.6" fill="<?= $p['accent'] ?>"/>
    </svg>
  <?php else: ?>
    <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
      <path d="M12 3.2L4.5 6.4V11.8C4.5 16.5 7.7 19.9 12 21.2C16.3 19.9 19.5 16.5 19.5 11.8V6.4L12 3.2Z" fill="<?= $p['soft'] ?>" stroke="<?= $p['primary'] ?>" stroke-width="1.7" stroke-linejoin="round"/>
      <path d="M9 12.2L11.2 14.3L15.4 9.8" stroke="<?= $p['accent'] ?>" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
  <?php endif; ?>
</span>
