<?php

/**
 * Plugin Name: Just Post 2 Post
 */

	
add_filter('acf/update_value/key=field_629f8b4197e8e', 'acf_reciprocal_relationship', 10, 3);
add_filter('acf/update_value/key=field_629f9d01f8cb4', 'acf_reciprocal_relationship', 10, 3);

function acf_reciprocal_relationship($value, $post_id, $field) {
    
    $key_a = 'field_629f8b4197e8e';
    $key_b = 'field_629f9d01f8cb4';
    
    if ($key_a != $field['key']) {
        $temp = $key_a;
        $key_a = $key_b;
        $key_b = $temp;
    }
    
    $field_a = acf_get_field($key_a);
    $field_b = acf_get_field($key_b);
    
    $name_a = $field_a['name'];
    $name_b = $field_b['name'];
    
    $old_values = get_post_meta($post_id, $name_a, true);
    if (!is_array($old_values)) {
        if (empty($old_values)) {
            $old_values = array();
        } else {
            $old_values = array($old_values);
        }
    }
    $new_values = $value;
    if (!is_array($new_values)) {
        if (empty($new_values)) {
            $new_values = array();
        } else {
            $new_values = array($new_values);
        }
    }
    
    $add = $new_values;
    $delete = array_diff($old_values, $new_values);
    
    $add = array_values($add);
    $delete = array_values($delete);
    
    if (!count($add) && !count($delete)) {
        return $value;
    }
    
    for ($i=0; $i<count($delete); $i++) {
        $related_values = get_post_meta($delete[$i], $name_b, true);
        if (!is_array($related_values)) {
            if (empty($related_values)) {
                $related_values = array();
            } else {
                $related_values = array($related_values);
            }
        }
        $related_values = array_diff($related_values, array($post_id));
        update_post_meta($delete[$i], $name_b, $related_values);
        update_post_meta($delete[$i], '_'.$name_b, $key_b);
    }
    
    for ($i=0; $i<count($add); $i++) {
        $related_values = get_post_meta($add[$i], $name_b, true);
        if (!is_array($related_values)) {
            if (empty($related_values)) {
                $related_values = array();
            } else {
                $related_values = array($related_values);
            }
        }
        if (!in_array($post_id, $related_values)) {
            $related_values[] = $post_id;
        }
        update_post_meta($add[$i], $name_b, $related_values);
        update_post_meta($add[$i], '_'.$name_b, $key_b);
    }
    
    return $value;
    
} 



// Add the custom columns to the Services post type:
add_filter('manage_service_posts_columns', 'my_columns');
function my_columns($columns) {
    $columns['related_staff_member'] = __('Staff Members');

    $n_columns = array();
    $move = 'related_staff_member';
    $before = 'date';
    foreach($columns as $key => $value) {
        if ($key==$before){
          $n_columns[$move] = $move;
        }
          $n_columns[$key] = $value;
      }
    return $n_columns;
}

// Add the data to the custom columns for the Services post type:
add_action('manage_service_posts_custom_column',  'staff_members_columns', 10, 2);
function staff_members_columns($name) {
    global $post;
    switch ($name) {
        case 'related_staff_member':
            $related_staff_members = get_post_meta($post->ID, 'related_staff_member', true);
            foreach ($related_staff_members as $member) {
                $related_staff_members_str .= get_field($member) . ', ';
            }
            $field_name_multiarr = get_field('related_staff_member', $post->ID);
            foreach ($field_name_multiarr as $arrs) {
                $field_name_str .= $arrs->post_title . ', ';
            }
            $field_name = substr($field_name_str, 0, -2);
            echo $field_name;
    }
}
