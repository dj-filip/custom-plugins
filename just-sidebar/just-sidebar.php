<?php



/**
 * Plugin Name: Just Sidebar
 */



/* Sidebar Widget */
add_shortcode('just_sidebar', 'just_sidebar_shortcode');
add_action('wp_enqueue_scripts', 'enqueue');

function wp_get_menu_array($current_menu) {
    $array_menu = wp_get_nav_menu_items($current_menu);
    $menu = array();
    foreach ($array_menu as $m) {
        if (empty($m->menu_item_parent)) {
            $menu[$m->ID] = array();
            $menu[$m->ID]['ID']          =   $m->ID;
            $menu[$m->ID]['title']       =   $m->title;
            $menu[$m->ID]['url']         =   $m->url;
            $menu[$m->ID]['children']    =   array();
        }
    }
    $submenu = array();
    foreach ($array_menu as $m) {
        if ($m->menu_item_parent) {
            $submenu[$m->ID] = array();
            $submenu[$m->ID]['ID']       =   $m->ID;
            $submenu[$m->ID]['title']    =   $m->title;
            $submenu[$m->ID]['url']      =   $m->url;
            $menu[$m->menu_item_parent]['children'][$m->ID] = $submenu[$m->ID];
        }
    }
    return $menu;
}



function just_sidebar_shortcode($atts) {
	ob_start();

	$shortcodeArgs = shortcode_atts(
		array(
			'menu_name' => ''
		), 
		$atts
	);

    $menu_items = wp_get_menu_array($shortcodeArgs['menu_name']); ?>

    <nav class="just-sidebar-wrap">
        <ul>
            <?php foreach ($menu_items as $item) : ?>
            <li <?php if (!empty($item['children'])) : ?> class="just-sidebar__sub-menu-parent"<?php endif; ?>>
                <a href="<?= $item['url'] ?>" title="<?= $item['title'] ?>"><?= $item['title'] ?></a>
                <?php if( !empty($item['children']) ):?>
                <ul class="just-sidebar__sub-menu">
                <?php foreach($item['children'] as $child): ?>
                    <li class="just-sidebar__sub-menu-child">
                    <a onclick="event.stopPropagation();" href="<?= $child['url'] ?>" title="<?= $child['title'] ?>"><?= $child['title'] ?></a>
                    </li>
                <?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </li>
            <?php endforeach; ?>
        <ul>
    </nav>

    <?php 

    $content = ob_get_clean();
    return $content;
}


function enqueue() {
    wp_enqueue_style('just-sidebar-style', plugins_url( '/assets/css/just-sidebar-style.css', __FILE__));
    wp_enqueue_script('just-sidebar-script', plugins_url( '/assets/js/just-sidebar-script.js', __FILE__));
}



function add_async_defer($tag, $handle, $src) {
    if('just-sidebar-script' !== $handle) {
        return $tag;   
    }
    return "<script type='text/javascript' defer='defer' src='".$src."'></script>";
}
add_filter('script_loader_tag', 'add_async_defer', 10, 3);
