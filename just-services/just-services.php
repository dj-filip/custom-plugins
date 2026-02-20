<?php

/**
 * Plugin Name: Just Services
 */



/* Just Services Widget */
add_shortcode('just_services', 'just_services_shortcode');
add_action('wp_enqueue_scripts', 'enqueue_just_services');

function just_services_shortcode($atts) {
	ob_start();

	$shortcodeArgs = shortcode_atts(
		array(
			'post_type' => 'post_type_name',
			'posts_per_page' => -1,
			'service' => ''
		), 
		$atts
	);


    // $page_object = get_queried_object();
    $page_object_slug = $shortcodeArgs['service'];

    $page_object = get_term_by('slug', $page_object_slug, 'usluge_cat');

	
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



    $services = get_terms(
        array(
            'taxonomy' => 'usluge_cat',
    		'posts_per_page' => -1,
            'parent' => $page_object->term_id
        )
    ); 

    

    $header_colors = ['light-brown', 'grey', 'blue'];
    $color_num = 0;

    // Main Wrapper Start
    ?>

    <div class="just-services-wrap">
    
    <?php
    if (!empty($services) && !is_wp_error($services)) { 
        foreach ($services as $service) {
            if ($color_num == 3 || $color_num == 6) {
                array_push($header_colors, array_shift($header_colors));
                $color_num = 0;
            } elseif ($color_num == 9) {
                $color_num = 0;
                array_push($header_colors, array_shift($header_colors));
            } 
            $header_color = $header_colors[$color_num];
            $service_categories = get_terms(
                array (
                    'taxonomy' => $service->taxonomy,
            		'posts_per_page' => -1,
                    'child_of' => $service->term_id,
                    'parent' => $service->term_id
                )
            ); ?>

            <div class="just-services__service">
                <div class="just-services__service-header-wrap just-services__service-header-wrap-<?= $header_color ?>">
                    <h3 class="just-services__service-header"><?= $service->name ?></h3>
                </div>
                <div class="just-services__service-body">
                    <ul class="just-services__list-wrap">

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
                    <li><a href='' data-product-price='<?= get_field('cena');  ?>'><?= the_title() ?></a></li>
                    
                    <?php 
                    }
                }
                }
                wp_reset_postdata();



                // Print products for service subcategory
                foreach ($service_categories as $service_category) { ?>
                    <li class="just_services__list-category-header just-services__sub-category-parent"><span><?= $service_category->name; ?></span>
                        <ul class="just-services__list-wrap just-services__sublist-wrap">
                    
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
            
                        <li><a  href='' data-product-price='<?= get_field('cena');  ?>'><?= the_title() ?></a></li>
                        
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
            
                    <li><a href='' data-product-price='<?= get_field('cena');  ?>'><?= the_title() ?></a></li>
                    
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
    } else { /* Print products for service */ ?>
        <div class="just-services__service">
            <div class="just-services__service-header-wrap">
                <h3 class="just-services__service-header"><?= $page_object->name ?></h3>
            </div>
            <div class="just-services__service-body">
                <ul class="just-services__list-wrap">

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
                        'terms' => $page_object->term_id
                    )
                )
            )
        );
        while ($query->have_posts()) {
            $query->the_post(); ?>
            <li><a href='' data-product-price='<?= get_field('cena');  ?>'><?= the_title() ?></a></li>
            
            <?php
        }
        wp_reset_postdata(); ?>
        
        </ul>
        </div>
        </div>

        <?php
    }  
        
    ?>

    <!-- Main Wrapper End-->
    </div>

    <?php

	// $posts = new WP_Query($options);
	// while ($posts->have_posts()) { 
	// 	$posts->the_post(); 
    //     $categories = get_the_terms(get_the_ID(), 'usluge_cat');
    //     // $category_name = $category[0]->name; 


    //     foreach ($categories as $category) {
    //         $categories_arr[] = $category->name;
    //     }
    //     $categories_str = join( " ", $categories_arr);

    //     $categories_arr = [];
        
    // }   
    // wp_reset_postdata();
    $content = ob_get_clean();
    return $content;
}


function enqueue_just_services() {
    wp_enqueue_script('just-services-script', plugins_url( '/assets/js/just-services-script.js#deferload', __FILE__));
}

function add_async_defer_just_services($tag, $handle, $src) {
    if('just-services-script' !== $handle) {
        return $tag; 
    }
    return "<script type='text/javascript' defer='defer' src='".$src."'></script>";
}
add_filter('script_loader_tag', 'add_async_defer_just_services', 10, 3);


