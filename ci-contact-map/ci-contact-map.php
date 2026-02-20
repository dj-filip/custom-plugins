<?php

/**
 * Plugin Name: Chemical Insights Contact Map
 */



/* Contact Map Widget */
add_shortcode('ci_contact_map', 'ci_contact_map_shortcode');
add_action('wp_enqueue_scripts', 'enqueue');


function ci_contact_map_shortcode() {
	ob_start();

?>

  <div class="ci-map-wrap">
    <div class="ci-map__countries-list">
      <ul>
        <li>
          <span class="ci-map__countries-list-active-country">Serbia</span>
        </li>
        <li>
          <span>Slovenia</span>
        </li>
        <li>
          <span>Switzerland</span>
        </li>
      </ul>
    </div>
    <img src="<?= plugins_url( '/assets/css/map.svg', __FILE__) ?>" class="ci-map__countries-map">
    <div class="ci-map__countries-box">
      <div id="switzerland-box">
        <h3>Switzerland</h3>
        <div class="ci-map__countries-box__info-wrap">
          <img src="<?= plugins_url( '/assets/css/location-icon-black.svg', __FILE__) ?>" alt="location-icon">
          <p>Belgrade Waterfront, Hercegovačka 19, Beograd 11000, Serbia</p>
        </div>
        <a href="tel:+381659553833" class="ci-map__countries-box__info-wrap">
          <img src="<?= plugins_url( '/assets/css/phone-icon.svg', __FILE__) ?>" alt="phone-icon">
          <p>+381 (0) 65 9553833</p>
        </a>
        <div class="ci-map__countries-box__info-wrap">
          <img src="<?= plugins_url( '/assets/css/mail-icon.svg', __FILE__) ?>" alt="mail-icon">
          <p>info@chemicalinsights-ee.com</p>
        </div>
      </div>
      <div id="slovenia-box">
        <h3>Slovenia</h3>
        <div class="ci-map__countries-box__info-wrap">
      <div id="serbia-box" class="ci-map__countries-box-active-box">
        <h3>Serbia</h3>
        <div class="ci-map__countries-box__info-wrap">
          <img src="<?= plugins_url( '/assets/css/location-icon-black.svg', __FILE__) ?>" alt="location-icon">
          <p>Belgrade Waterfront, Hercegovačka 19, Beograd 11000, Serbia</p>
        </div>
        <a href="tel:+381659553833" class="ci-map__countries-box__info-wrap">
          <img src="<?= plugins_url( '/assets/css/phone-icon.svg', __FILE__) ?>" alt="phone-icon">
          <p>+381 (0) 65 9553833</p>
        </a>
        <div class="ci-map__countries-box__info-wrap">
          <img src="<?= plugins_url( '/assets/css/mail-icon.svg', __FILE__) ?>" alt="mail-icon">
          <p>info@chemicalinsights-ee.com</p>
        </div>
      </div>
    </div>
    <div id="switzerland-map-location" class="location-icon-wrap">
      <img src="<?= plugins_url( '/assets/css/location-icon.svg', __FILE__) ?>" alt="location-icon">
    </div>
    <div id="slovenia-map-location" class="location-icon-wrap">
      <img src="<?= plugins_url( '/assets/css/location-icon.svg', __FILE__) ?>" alt="phone-icon">
    </div>
    <div id="serbia-map-location" class="location-icon-wrap">
          <img src="<?= plugins_url( '/assets/css/location-icon.svg', __FILE__) ?>"  alt="mail-icon" class="ci-map-active-location-icon">
    </div>
  </div>

    <?php 

    $content = ob_get_clean();
    return $content;
}


function enqueue() {
    wp_enqueue_style('ci-contact-map-style', plugins_url( '/assets/css/ci-contact-map-style.css', __FILE__));
    wp_enqueue_script('ci-contact-map-script', plugins_url( '/assets/js/ci-contact-map-script.js', __FILE__));
}

function add_async_defer($tag, $handle, $src) {
  if('ci-contact-map-script' !== $handle) {
        return $tag;
    }
  return "<script type='text/javascript' defer='defer' src='".$src."'></script>";
}
add_filter('script_loader_tag', 'add_async_defer', 10, 3);
