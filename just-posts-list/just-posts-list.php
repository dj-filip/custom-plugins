<?php

/**
 * Plugin Name: Just Posts List
 */



/* Posts List Widget */
add_shortcode('just_posts_list', 'just_posts_list_shortcode');

function just_posts_list_shortcode($atts) {
	ob_start();

	$shortcodeArgs = shortcode_atts(
		array(
			'post_type' => 'post_type_name',
			'posts_per_page' => 1,
			'category' => '',
			'image' => 1,
			'posts_to_load' => ''
		), 
		$atts
	);

	$options = array(
		'category_name' => $shortcodeArgs['category'],
		'orderby' => 'post_date',
		'order' => 'DESC',
		'suppress_filters' => false
	);

	$posts = get_posts($options);
	$count = 0;
	$posts_to_load = $shortcodeArgs['posts_to_load'] ?: 4;
	if ($posts) { ?>
		<div class="just-posts-list-wrap">
			<?php foreach ($posts as $post) { 
				if ($count >= $posts_to_load) {
					break;
				}
				$category = get_the_category($post->ID); 
				$link = get_permalink($post->ID);
				?>
				<article class="just-posts-list__post">	
					<?php if (($shortcodeArgs['image'] == true) && (has_post_thumbnail($post->ID))) { 
					$featuredImgUrl = wp_get_attachment_url(get_post_thumbnail_id($post->ID), 'thumbnail'); ?>
					<div class="just-posts-list__post-img-wrap">
						<a class="just-posts-list__post-img-link" href="<?= $link; ?>">
							<img class="just-posts-list__post-img" src="<?= $featuredImgUrl; ?>" alt="post-img">
						</a>
					</div>
					<?php } ?>
					<div class="just-posts-list__post-txt-wrap">
						<div class="just-posts-list__post-heading-wrap">
							<h3 class="just-posts-list__post-heading">
								<a class="just-posts-list__post-heading-link" href="<?= $link; ?>"><?= $post->post_title; ?></a>
							</h3>
						</div>
						<div class="just-posts-list__post-info-wrap">
							<span class="just-posts-list__post-category"><?= $category[0]->name; ?></span>
							<span class="just-posts-list__post-date"><?= mysql2date('d.m.Y', $post->post_date); ?></span>
						</div>
					</div>  
				</article> 
			<?php $count++; } ?>
		</div>
		<?php 
		wp_reset_postdata();
		}

		$content = ob_get_clean();
		return $content;
}





function trunc($phrase, $max_words) {
	$phrase_array = explode(' ',$phrase);
	if(count($phrase_array) > $max_words && $max_words > 0)
	   $phrase = implode(' ',array_slice($phrase_array, 0, $max_words)).'...';
	return $phrase;
 }