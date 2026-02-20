<?php

/**
 * Plugin Name: Just Pricing
 */



/* Just Pricing Widget */
add_shortcode('just_pricing', 'just_pricing_shortcode');
add_action('wp_enqueue_scripts', 'enqueue_just_pricing');

function just_pricing_shortcode($atts) {
	ob_start();

	$shortcodeArgs = shortcode_atts(
		array(
			'post_type' => 'post_type_name',
			'posts_per_page' => -1,
			'category' => '',
			'image' => 1
		), 
		$atts
	);


    $page_object = get_queried_object();


	$options = array(
        'post_type' => 'usluga',
		'posts_per_page' => -1,
        'tax_query' => array(
            array(
                'taxonomy' => 'usluge_cat',
                'field' => 'slug',
                'terms' => $page_object->name
            )
        )
	);


    $categories = get_terms(
        array(
            'taxonomy' => 'usluge_cat',
            'parent' => 0
        )
    ); 

    $header_colors = [ 'grey', 'blue', 'light-brown'];
    $color_num = 0;

    // Main Wrapper Start
    ?>

    <div class="just-pricing-wrap">
    
    <?php
    if (!empty($categories) && !is_wp_error($category)) {
        foreach ($categories as $category) {
            if ($color_num == 3 || $color_num == 6) {
                array_push($header_colors, array_shift($header_colors));
                $color_num = 0;
            } elseif ($color_num == 9) {
                $color_num = 0;
                array_push($header_colors, array_shift($header_colors));
            } 
            $header_color = $header_colors[$color_num];
            $services = get_terms(
                array (
                    'taxonomy' => $category->taxonomy,
                    'child_of' => $category->term_id,
                    'parent' => $category->term_id
                )
            ); ?>

            <div class="just-pricing__category">
                <div class="just-pricing__category-header-wrap just-services__service-header-wrap-<?= $header_color ?>">
                    <h3 class="just-pricing__category-header"><?= $category->name ?></h3>
                </div>
                <div class="just-pricing__category-body">
                    <ul class="just-pricing__list-wrap">

            <?php
                // Print products for pricing subcategory
                if (!empty($services) && !is_wp_error($services)) {
                foreach ($services as $service) { 
                    $service_categories = get_terms(
                        array (
                            'taxonomy' => $service->taxonomy,
                            'child_of' => $service->term_id,
                            'parent' => $service->term_id
                        )
                    ); ?>
                    <li class="just_pricing__list-service-header"><span class="just-pricing__list-row just-pricing__service-heading"><?= $service->name; ?></span>
                        <ul class="just-pricing__list-wrap just-pricing__sublist-wrap"> 

                        <?php
                        if (!empty($service_categories) && !is_wp_error($service_categories)) { 

                            $query = new WP_Query(
                                array(
                                    'post_type' => 'usluga',
                                    'posts_per_page' => -1,
                                    'order' => 'ASC',
                                    'tax_query' => array(
                                        array(
                                            'taxonomy' => 'usluge_cat',
                                            'field' => 'term_id',
                                            'include_children' => false,
                                            'terms' => $service->term_id
                                        )
                                    )
                                )
                            );

                            if (!empty($query) && !is_wp_error($query)) {
                            while ($query->have_posts()) {
                                $query->the_post();
                                $post_categories = get_the_terms(get_the_ID(), 'usluge_cat'); 
                                $num_of_post_categories = count($post_categories); 
                        
                                if ($num_of_post_categories <= 2) { ?>
                                <li class="just-pricing__product-wrap just-pricing__list-row"><span><?= the_title() ?></span><span><?= get_field('cena'); ?></span></li>
                                
                                <?php
                                }   
                            }
                            }
                            wp_reset_postdata();


                        foreach ($service_categories as $service_category) { ?> 
                        <li class="just_pricing__list-service-header just-pricing__service-category-heading"><span class="just-pricing__list-row"><?= $service_category->name; ?></span>
                            <ul class="just-pricing__list-wrap just-pricing__sublist-wrap">
                            <?php
                            $query = new WP_Query(
                                array(
                                    'post_type' => 'usluga',
		                            'posts_per_page' => -1,
                                    'order' => 'ASC',
                                    'tax_query' => array(
                                        array(
                                            'taxonomy' => 'usluge_cat',
                                            'field' => 'term_id',
                                            'terms' => $service_category->term_id
                                        )
                                    )
                                )
                            );
                            while ($query->have_posts()) {
                                $query->the_post();?>
                    
                                <li class="just-pricing__product-wrap just-pricing__list-row"><span><?= the_title(); ?></span><span><?= get_field('cena'); ?></span></li>
                                
                                <?php
                            }
                            wp_reset_postdata(); ?>
                                
                                </ul>
                            </li>
                            <?php
                        }
                    } else {
                        // Print products for service category
                        $query = new WP_Query(
                            array(
                                'post_type' => 'usluga',
                                'posts_per_page' => -1,
                                'order' => 'ASC',
                                'tax_query' => array(
                                    array(
                                        'taxonomy' => 'usluge_cat',
                                        'field' => 'term_id',
                                        'terms' => $service->term_id
                                    )
                                )
                            )
                        );
                        while ($query->have_posts()) {
                            $query->the_post();?>
                    
                            <li class="just-pricing__product-wrap just-pricing__list-row"><span><?= the_title() ?></span><span><?= get_field('cena'); ?></span></li>
                            
                            <?php
                        }
                        wp_reset_postdata();
                    } ?>
                    </ul>
                </li>

                <?php
                } ?>
                </ul>
            </li>
            <?php 
            } else { ?>
            <?php
                $query = new WP_Query(
                            array(
                                'post_type' => 'usluga',
                                'posts_per_page' => -1,
                                'order' => 'ASC',
                                'tax_query' => array(
                                    array(
                                        'taxonomy' => 'usluge_cat',
                                        'field' => 'term_id',
                                        'terms' => $category->term_id
                                    )
                                )
                            )
                        );
                        while ($query->have_posts()) {
                            $query->the_post();?>
                    
                            <li class="just-pricing__product-wrap just-pricing__list-row"><span><?= the_title() ?></span><span><?= get_field('cena'); ?></span></li>
                            
                            <?php
                        }
                        wp_reset_postdata();
            } ?>
                </ul>
            </div>
        </div>

        <?php
        $color_num++;
        } 
    } 
        
    ?>

    <!-- Main Wrapper End-->
    </div>

    <?php
    $content = ob_get_clean();
    return $content;
}


function enqueue_just_pricing() {
    wp_enqueue_script('just-pricing-script', plugins_url( '/assets/js/just-pricing-script.js', __FILE__));
}

function add_async_defer_just_pricing($tag, $handle, $src) {
    if('just-pricing-script' !== $handle) {      
        return $tag; 
    }
    return "<script type='text/javascript' defer='defer' src='".$src."'></script>";
}
add_filter('script_loader_tag', 'add_async_defer_just_pricing', 10, 3);


