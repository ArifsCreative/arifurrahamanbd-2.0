<?php
/**
 * Certificates Section (after hero)
 */

// Safer enable check (handles '0', 0, false)
$enabled = (bool) get_theme_mod('certificates_enable', true);
if (!$enabled) {
  return;
}

$title    = get_theme_mod('certificates_title', 'My Certificates');
$subtitle = get_theme_mod('certificates_subtitle', 'Credentials & achievements I’ve earned');

$items = absint( get_theme_mod('certificates_count', 6) );
if ($items < 1) $items = 6;
if ($items > 12) $items = 12;

$cards = [];

for ($i = 1; $i <= $items; $i++) {

  $img_raw = get_theme_mod("certificate_{$i}_image", '');
  $name    = trim( (string) get_theme_mod("certificate_{$i}_title", '') );
  $org     = trim( (string) get_theme_mod("certificate_{$i}_issuer", '') );
  $date    = trim( (string) get_theme_mod("certificate_{$i}_date", '') );
  $url     = trim( (string) get_theme_mod("certificate_{$i}_url", '') );

  // ✅ Image might be URL OR attachment ID — support both
  $img = '';
  if (!empty($img_raw)) {
    if (is_numeric($img_raw)) {
      $img = wp_get_attachment_url((int) $img_raw);
    } else {
      $img = $img_raw;
    }
  }

  // If both empty, skip
  if ($name === '' && $img === '') {
    continue;
  }

  $cards[] = [
    'img'  => $img,
    'name' => $name,
    'org'  => $org,
    'date' => $date,
    'url'  => $url,
  ];
}

// ✅ If you haven't added anything yet, show placeholders so section is visible
if (empty($cards)) {
  $cards = [
    ['img'=>'', 'name'=>'Google Digital Marketing', 'org'=>'Google', 'date'=>'2025', 'url'=>'#'],
    ['img'=>'', 'name'=>'WordPress Theme Development', 'org'=>'Udemy', 'date'=>'2024', 'url'=>'#'],
    ['img'=>'', 'name'=>'JavaScript Essentials', 'org'=>'Coursera', 'date'=>'2023', 'url'=>'#'],
  ];
}
?>

<section class="certs" id="certificates" aria-label="Certificates">
  <div class="certs__container">

    <header class="certs__header">
      <p class="certs__kicker">CERTIFICATES</p>
      <h2 class="certs__title"><?php echo esc_html($title); ?></h2>
      <p class="certs__subtitle"><?php echo esc_html($subtitle); ?></p>
      
      <div class="certs__actions">
  <button type="button" class="certs__btn" data-certs-open="all">
    View All Certificates
  </button>
</div>

    </header>

    <div class="certs__grid">
      <?php foreach ($cards as $c) : ?>
        <?php
          $has_url = !empty($c['url']) && $c['url'] !== '#';
          $tag = $has_url ? 'a' : 'div';
          $attrs = $has_url
            ? 'href="' . esc_url($c['url']) . '" target="_blank" rel="noopener noreferrer"'
            : '';
        ?>

<<?php echo $tag; ?>
  class="cert-card"
  <?php echo $attrs; ?>
  data-cert-title="<?php echo esc_attr($c['name']); ?>"
  data-cert-issuer="<?php echo esc_attr($c['org']); ?>"
  data-cert-date="<?php echo esc_attr($c['date']); ?>"
  data-cert-img="<?php echo esc_url($c['img']); ?>"
  data-cert-url="<?php echo esc_url($c['url']); ?>"
>


          <div class="cert-card__top">
            <?php if (!empty($c['img'])) : ?>
              <img
                class="cert-card__img"
                src="<?php echo esc_url($c['img']); ?>"
                alt="<?php echo esc_attr($c['name'] ?: 'Certificate'); ?>"
                loading="lazy"
                decoding="async"
              >
            <?php else : ?>
              <div class="cert-card__img cert-card__img--ph" aria-hidden="true">🏅</div>
            <?php endif; ?>
          </div>

          <div class="cert-card__body">
            <?php if (!empty($c['name'])) : ?>
              <h3 class="cert-card__title"><?php echo esc_html($c['name']); ?></h3>
            <?php endif; ?>

            <div class="cert-card__meta">
              <?php if (!empty($c['org'])) : ?>
                <span class="cert-card__issuer"><?php echo esc_html($c['org']); ?></span>
              <?php endif; ?>
              <?php if (!empty($c['date'])) : ?>
                <span class="cert-card__dot">•</span>
                <span class="cert-card__date"><?php echo esc_html($c['date']); ?></span>
              <?php endif; ?>
            </div>

            <?php if ($has_url) : ?>
              <span class="cert-card__link">View credential →</span>
            <?php endif; ?>
          </div>

        </<?php echo $tag; ?>>

      <?php endforeach; ?>
    </div>

  </div>

<div class="certs-modal" id="certsModal" aria-hidden="true">
  <div class="certs-modal__overlay" data-certs-close></div>

  <div class="certs-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="certsModalTitle">
    <button class="certs-modal__close" type="button" aria-label="Close" data-certs-close>✕</button>

    <div class="certs-modal__content">
      <div class="certs-modal__media">
        <img id="certsModalImg" alt="" loading="lazy" decoding="async">
      </div>

      <div class="certs-modal__info">
        <h3 class="certs-modal__title" id="certsModalTitle"></h3>
        <p class="certs-modal__meta">
          <span id="certsModalIssuer"></span>
          <span class="certs-modal__dot">•</span>
          <span id="certsModalDate"></span>
        </p>

        <a id="certsModalLink" class="certs-modal__link" href="#" target="_blank" rel="noopener noreferrer">
          View credential →
        </a>

        <div class="certs-modal__nav">
          <button type="button" class="certs-modal__navbtn" data-certs-prev>← Prev</button>
          <button type="button" class="certs-modal__navbtn" data-certs-next>Next →</button>
        </div>
      </div>
    </div>
  </div>
</div>


</section>
