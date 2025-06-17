<?php
function divi__child_theme_enqueue_styles()
{
	wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css');
}
add_action('wp_enqueue_scripts', 'divi__child_theme_enqueue_styles');


//you can add custom functions below this line:
/**********************************************************************************
 * CUSTOM CODE FROM DEE WEB DESIGN BEGINS HERE
 *
 * DEPENDENCIES:
 * 1. Advanced Custom Fields Pro (Paid Plugin) is required for the custom agent CPT Form
 * 2. Gravity Forms (Paid Plugin) is used for the Main Contact form as well as the Agent Page Contact Form
 ***********************************************************************************/

/****************************************
 * Create the Custom Post Type for Agents
 *****************************************/
function cptui_register_my_cpts_agents()
{

	/**
	 * Post Type: Agents.
	 */

	$labels = array(
		"name" => __("Agents", "Avada"),
		"singular_name" => __("Agent", "Avada"),
	);

	$args = array(
		"label" => __("Agents", "Avada"),
		"labels" => $labels,
		"description" => "",
		"public" => true,
		"publicly_queryable" => true,
		"show_ui" => true,
		"delete_with_user" => false,
		"show_in_rest" => false,
		"rest_base" => "",
		"rest_controller_class" => "WP_REST_Posts_Controller",
		"has_archive" => false,
		"show_in_menu" => true,
		"show_in_nav_menus" => true,
		"exclude_from_search" => false,
		"capability_type" => "post",
		"map_meta_cap" => true,
		"hierarchical" => false,
		"rewrite" => array("slug" => "agents", "with_front" => true),
		"query_var" => true,
		"menu_position" => 8,
		"menu_icon" => "dashicons-id-alt",
		"supports" => array("title", "editor", "thumbnail"),
	);

	register_post_type("agents", $args);
}

add_action('init', 'cptui_register_my_cpts_agents');

/*******************************
 * custom filter for property redirects
 * this is for when properties get Sold and no longer have a listing page
 * if the custom redirect will result in a 404
 * then we redirect to al alternate landing page
 ********************************/
add_filter('dwd_custom_redirect_filter', function ($result, $url) {
	error_log('Filter URL');
	error_log($url);
	$file_headers = @get_headers($url);
	if (!$file_headers || $file_headers[0] == 'HTTP/1.1 404 Not Found') {
		$matched = false;
	} else {
		$matched = true;
	}
	return $matched;
}, 10, 2);

/**************************************************************************
 * add the ACF fields for Agents Custom Post Type form
 * note that the ACF field groups added here do not appear in the ACF Pro UI
 * so if you go to ACF >  Field Groups in the WP Admin you wont see them 
 ***************************************************************************/
add_action('acf/include_fields', function () {
	if (! function_exists('acf_add_local_field_group')) {
		return;
	}

	acf_add_local_field_group(array(
		'key' => 'group_5a90cc3508e48',
		'title' => 'Agent Fields - For Reference Only - Real Fields are in theme files',
		'fields' => array(
			array(
				'key' => 'field_5a90cd8d71b9a',
				'label' => 'Job Title',
				'name' => 'job_title',
				'aria-label' => '',
				'type' => 'text',
				'instructions' => '',
				'required' => 0,
				'conditional_logic' => 0,
				'wrapper' => array(
					'width' => '',
					'class' => '',
					'id' => '',
				),
				'default_value' => '',
				'placeholder' => '',
				'prepend' => '',
				'append' => '',
				'maxlength' => '',
			),
			array(
				'key' => 'field_5e1df65c4d9ab',
				'label' => 'Agent Email',
				'name' => 'agent_email',
				'aria-label' => '',
				'type' => 'text',
				'instructions' => '',
				'required' => 0,
				'conditional_logic' => 0,
				'wrapper' => array(
					'width' => '',
					'class' => '',
					'id' => '',
				),
				'default_value' => '',
				'placeholder' => '',
				'prepend' => '',
				'append' => '',
				'maxlength' => '',
			),
			array(
				'key' => 'field_5a90ccaa86866',
				'label' => 'agent Zillow email address',
				'name' => 'agent_email_address',
				'aria-label' => '',
				'type' => 'email',
				'instructions' => '',
				'required' => 0,
				'conditional_logic' => 0,
				'wrapper' => array(
					'width' => '',
					'class' => '',
					'id' => '',
				),
				'default_value' => '',
				'placeholder' => '',
				'prepend' => '',
				'append' => '',
			),
			array(
				'key' => 'field_5a90cc5886865',
				'label' => 'Agent Bio',
				'name' => 'agent_bio',
				'aria-label' => '',
				'type' => 'wysiwyg',
				'instructions' => '',
				'required' => 0,
				'conditional_logic' => 0,
				'wrapper' => array(
					'width' => '',
					'class' => '',
					'id' => '',
				),
				'default_value' => '',
				'tabs' => 'all',
				'toolbar' => 'full',
				'media_upload' => 1,
				'delay' => 0,
			),
			array(
				'key' => 'field_5a90cee55e32e',
				'label' => 'Agent Phone Number',
				'name' => 'agent_phone_number',
				'aria-label' => '',
				'type' => 'text',
				'instructions' => '',
				'required' => 0,
				'conditional_logic' => 0,
				'wrapper' => array(
					'width' => '',
					'class' => '',
					'id' => '',
				),
				'default_value' => '',
				'placeholder' => '',
				'prepend' => '',
				'append' => '',
				'maxlength' => '',
			),
			array(
				'key' => 'field_5a90ccde86867',
				'label' => 'zillow profile url',
				'name' => 'zillow_profile_url',
				'aria-label' => '',
				'type' => 'url',
				'instructions' => '',
				'required' => 0,
				'conditional_logic' => 0,
				'wrapper' => array(
					'width' => '',
					'class' => '',
					'id' => '',
				),
				'default_value' => '',
				'placeholder' => '',
			),
			array(
				'key' => 'field_5a90cd0586868',
				'label' => 'realtor.com profile url',
				'name' => 'realtorcom_profile_url',
				'aria-label' => '',
				'type' => 'url',
				'instructions' => '',
				'required' => 0,
				'conditional_logic' => 0,
				'wrapper' => array(
					'width' => '',
					'class' => '',
					'id' => '',
				),
				'default_value' => '',
				'placeholder' => '',
			),
			array(
				'key' => 'field_5abc3cdf69aad',
				'label' => 'Listings Type',
				'name' => 'listings_type',
				'aria-label' => '',
				'type' => 'select',
				'instructions' => 'Choose whether you would like to display YOUR listings, or featured listings from ALL agents',
				'required' => 0,
				'conditional_logic' => 0,
				'wrapper' => array(
					'width' => '',
					'class' => '',
					'id' => '',
				),
				'choices' => array(
					'mine' => 'My Listings',
					'featured' => 'Featured (All Agents)',
				),
				'default_value' => 'mine',
				'allow_null' => 0,
				'multiple' => 0,
				'ui' => 0,
				'ajax' => 0,
				'return_format' => 'value',
				'placeholder' => '',
			),
			array(
				'key' => 'field_5bfa0882b791b',
				'label' => 'Listings Sort',
				'name' => 'listings_sort',
				'aria-label' => '',
				'type' => 'select',
				'instructions' => '',
				'required' => 0,
				'conditional_logic' => array(
					array(
						array(
							'field' => 'field_5abc3cdf69aad',
							'operator' => '==',
							'value' => 'featured',
						),
					),
				),
				'wrapper' => array(
					'width' => '',
					'class' => '',
					'id' => '',
				),
				'choices' => array(
					'pd' => 'Price (High to Low)',
					'pa' => 'Price (Low to High)',
					'st' => 'Status',
					'cn' => 'City',
					'ds' => 'Listing Date',
					'lpd' => 'Type / Price Descending',
					'ln' => 'Listing Number',
					'rn' => 'Random',
				),
				'default_value' => 'rn',
				'allow_null' => 0,
				'multiple' => 0,
				'ui' => 0,
				'return_format' => 'value',
				'ajax' => 0,
				'placeholder' => '',
			),
			array(
				'key' => 'field_5a97648465825',
				'label' => 'ihomefinder Agent ID',
				'name' => 'ihomefinder_agent_id',
				'aria-label' => '',
				'type' => 'text',
				'instructions' => 'This can be found under Optima Express > IDX Control Panel, then Agents & Offices > Agents.	Over over your name and look in the status bar at the bottom of the browser.	The id is the number after ?agentID=',
				'required' => 0,
				'conditional_logic' => array(
					array(
						array(
							'field' => 'field_5abc3cdf69aad',
							'operator' => '==',
							'value' => 'mine',
						),
					),
				),
				'wrapper' => array(
					'width' => '',
					'class' => '',
					'id' => '',
				),
				'default_value' => '',
				'placeholder' => '',
				'prepend' => '',
				'append' => '',
				'maxlength' => '',
			),
			array(
				'key' => 'field_5a99c56c605a6',
				'label' => 'followupboss.com email address',
				'name' => 'followupbosscom_email_address',
				'aria-label' => '',
				'type' => 'email',
				'instructions' => 'to get this address log into followupboss and then click on Admin > API and click the View all team members link.',
				'required' => 0,
				'conditional_logic' => 0,
				'wrapper' => array(
					'width' => '',
					'class' => '',
					'id' => '',
				),
				'default_value' => '',
				'placeholder' => 'first.last@followupboss.me',
				'prepend' => '',
				'append' => '',
			),
			array(
				'key' => 'field_5a9f4ca96fea6',
				'label' => 'Photo Gallery ID',
				'name' => 'photo_gallery_id',
				'aria-label' => '',
				'type' => 'text',
				'instructions' => '',
				'required' => 0,
				'conditional_logic' => 0,
				'wrapper' => array(
					'width' => '',
					'class' => '',
					'id' => '',
				),
				'default_value' => '',
				'placeholder' => '',
				'prepend' => '',
				'append' => '',
				'maxlength' => '',
			),
			array(
				'key' => 'field_5a9f4dd678897',
				'label' => 'Photo Gallery Heading',
				'name' => 'photo_gallery_heading',
				'aria-label' => '',
				'type' => 'text',
				'instructions' => '',
				'required' => 0,
				'conditional_logic' => 0,
				'wrapper' => array(
					'width' => '',
					'class' => '',
					'id' => '',
				),
				'default_value' => '',
				'placeholder' => '',
				'prepend' => '',
				'append' => '',
				'maxlength' => '',
			),
			array(
				'key' => 'field_6838d20729001',
				'label' => 'Hero Image',
				'name' => 'hero_image',
				'aria-label' => '',
				'type' => 'image',
				'instructions' => '',
				'required' => 0,
				'conditional_logic' => 0,
				'wrapper' => array(
					'width' => '',
					'class' => '',
					'id' => '',
				),
				'return_format' => 'url',
				'library' => 'all',
				'min_width' => '',
				'min_height' => '',
				'min_size' => '',
				'max_width' => '',
				'max_height' => '',
				'max_size' => '',
				'mime_types' => '',
				'allow_in_bindings' => 0,
				'preview_size' => 'medium',
			),
			array(
				'key' => 'field_684734bc79c7d',
				'label' => 'Facebook url',
				'name' => 'facebook_url',
				'aria-label' => '',
				'type' => 'url',
				'instructions' => '',
				'required' => 0,
				'conditional_logic' => 0,
				'wrapper' => array(
					'width' => '',
					'class' => '',
					'id' => '',
				),
				'default_value' => '',
				'allow_in_bindings' => 1,
				'placeholder' => '',
			),
			array(
				'key' => 'field_6851edd0350b1',
				'label' => 'Instagram url',
				'name' => 'instagram_url',
				'aria-label' => '',
				'type' => 'url',
				'instructions' => '',
				'required' => 0,
				'conditional_logic' => 0,
				'wrapper' => array(
					'width' => '',
					'class' => '',
					'id' => '',
				),
				'default_value' => '',
				'allow_in_bindings' => 1,
				'placeholder' => '',
			),
			array(
				'key' => 'field_6851edf2350b2',
				'label' => 'LinkedIn url',
				'name' => 'linkedin_url',
				'aria-label' => '',
				'type' => 'url',
				'instructions' => '',
				'required' => 0,
				'conditional_logic' => 0,
				'wrapper' => array(
					'width' => '',
					'class' => '',
					'id' => '',
				),
				'default_value' => '',
				'allow_in_bindings' => 0,
				'placeholder' => '',
			),
			array(
				'key' => 'field_6851ef249ead8',
				'label' => 'YouTube url',
				'name' => 'youtube_url',
				'aria-label' => '',
				'type' => 'url',
				'instructions' => '',
				'required' => 0,
				'conditional_logic' => 0,
				'wrapper' => array(
					'width' => '',
					'class' => '',
					'id' => '',
				),
				'default_value' => '',
				'allow_in_bindings' => 0,
				'placeholder' => '',
			),
		),
		'location' => array(
			array(
				array(
					'param' => 'post_type',
					'operator' => '==',
					'value' => 'agents',
				),
			),
		),
		'menu_order' => 0,
		'position' => 'acf_after_title',
		'style' => 'default',
		'label_placement' => 'top',
		'instruction_placement' => 'label',
		'hide_on_screen' => '',
		'active' => true,
		'description' => '',
		'show_in_rest' => 0,
	));
});





/**************************************
 * include our custom shortcodes 
 ***************************************/

$scpath = get_stylesheet_directory() . '/custom_shortcodes.php';
include($scpath);

//add_shortcode( 'zillow_reviews', 'sc_zillow_reviews' );

//add_shortcode( 'zillow_reviews', 'sc_zillow_reviews' );


/**************************************
 * END CUSTOM CODE FROM DEE WEB DESIGN
 ***************************************/
