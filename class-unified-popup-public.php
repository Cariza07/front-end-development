<?php


class Unified_Popup_Public {	

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;
	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of the plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
        $this->version = defined('UTK_POPUP_VERSION') ? UTK_POPUP_VERSION : '1.0.0';
	}

	/**
	 * Register the stylesheets for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Unified_Popup_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Unified_Popup_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_register_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/public-styles.css', array(), $this->version, 'all' );
		
				
	}
	public function load_styles() {
		wp_enqueue_style( $this->plugin_name );
	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Unified_Popup_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Unified_Popup_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
		wp_register_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/public.js', array( 'jquery' ), $this->version, true );
		$site_home_path = parse_url( home_url() );
		$site_home_path = isset( $site_home_path['path'] ) ? $site_home_path['path'] : '/';
		wp_localize_script( $this->plugin_name, 'unified_vars', array(
				'site_url' => trailingslashit( $site_home_path ),
				'ajax_url'       => admin_url( 'admin-ajax.php' ),				
		) );
		wp_enqueue_script( $this->plugin_name );

	}

	/**
	 * This function is used to increase (opens) popup counter.
	 *
	 * @since    1.0.0  
	 */
	function unified_increase_analytics_popup_counter() {
		if( !empty($_POST['popup_id']) && !empty($_POST['action']) &&  $_POST['action'] == 'increase_popup_analytics' ) {
			$popup_id   = intval($_POST['popup_id']);
			$popp_opens = get_post_meta($popup_id,'unified_popup_analytics_opens',true);						
			$popp_open  = !empty($popp_opens[0]) ? intval($popp_opens[0]) + 1 : 1;			
 		    update_post_meta($popup_id,'unified_popup_analytics_opens',$popp_open);
		}
	}
	
	/**
	 * This function is used to load popup on front side.
	 *
	 * @since    1.0.0  
	 */
	function unified_load__popups() {
		$all_popups = $this->unified_get_all_popup();		
		if ( $all_popups->have_posts() ) {
			while ( $all_popups->have_posts() ) :
				$all_popups->the_post();
				$popup_meta  = get_post_meta($all_popups->post->ID);
				wp_reset_query();
				$enabled = !empty( $popup_meta['unified_popup_enabled'][0] ) ? intval($popup_meta['unified_popup_enabled'][0]) : 0;

				if($enabled == 1) { 

					$popup_id = intval($all_popups->post->ID);
					$args = array(
						'unified_popup_id' => $popup_id,
					);
					$popup_settings = json_decode($popup_meta['unified_popup_settings'][0],true);
					global $post;
					$post_id = 0;
					if(!is_home() && !is_front_page()) {
						$post_id = intval($post->ID);
					}
					$popup_conditions_arr = array();				
					if(!empty($popup_settings['conditions'])) {
						foreach($popup_settings['conditions'] as $key => $val) {
							$popup_c_arr = array();
							foreach($val as $target => $t_val) {
								$popup_c_arr[] = $t_val['target'];
							}
							$popup_conditions_arr[] =  $popup_c_arr;
						}	
					}

					$unified_popup_type = !empty( $popup_settings['popup_type'] ) ?  esc_html($popup_settings['popup_type']) : '';
					$unified_popup_size = !empty( $popup_settings['size'] ) ?  esc_html($popup_settings['size']) : '';
					$unified_popup_animation_type = !empty( $popup_settings['animation_type'] ) ?  esc_html($popup_settings['animation_type']) : '';
					$unified_custom_css = !empty($popup_settings['zindex']) ? 'z-index: '.$popup_settings['zindex'].' !important;' : 'z-index: 1999999999';
					$unified_popup_color = !empty($popup_settings['popup_background']) ? esc_html($popup_settings['popup_background']) : '#000';
					$unified_popup_inner_color =  !empty($popup_settings['popup_inner_background']) ? esc_html($popup_settings['popup_inner_background']) : '#fff';
					$popup_background_opacity =  !empty($popup_settings['popup_background_opacity']) ? esc_html($popup_settings['popup_background_opacity']) : '0';
					$popup_background_opacity =  !empty($popup_settings['popup_background_opacity']) ? esc_html($popup_settings['popup_background_opacity']) : '0';

					$rgba = $this->hex2rgba($unified_popup_color, $popup_background_opacity);
					$custom_sub_wrapper_style = '';
					$custom_sub_wrapper_media_query = '';
					$cusom_css = '';

					if($unified_popup_type == 'center') {
						if($unified_popup_size == 'custom') {
							$popup_width = !empty( $popup_settings['popup_width'] ) ? esc_html($popup_settings['popup_width']) : '640';
							$popup_width_type =!empty( $popup_settings['popup_width_type'] ) ? esc_html($popup_settings['popup_width_type']) : 'px';
							$popup_height = !empty( $popup_settings['popup_height'] ) ? esc_html($popup_settings['popup_height']) : '380';
							$popup_height_type =!empty( $popup_settings['popup_height_type'] ) ? esc_html($popup_settings['popup_height_type']) : 'px';
							$popup_width = $popup_width.''.$popup_width_type;
							$popup_width_media = $popup_width;
							$popup_height = $popup_height.''.$popup_height_type;							
							$popup_auto_height =!empty( $popup_settings['popup_auto_height'] ) ? esc_html($popup_settings['popup_auto_height']) : '';
							$popup_height = $popup_auto_height == 1 ? 'fit-content' : $popup_height;							
							$popup_height_media = $popup_height;
							$custom_sub_wrapper_style .= 'height:'.$popup_height.';';
						} else {
							$popup_width = $unified_popup_size == 'normal'  ? '70' : '';
							$popup_width = $unified_popup_size == 'medium' ? '60' : $popup_width;
							$popup_width = $unified_popup_size == 'small' ? '40' : $popup_width;
							$popup_width_media = $popup_width+5;
							$popup_width_media = $popup_width_media.'%';
							$popup_width = $popup_width.'%';
							$popup_height_media = 'inherit';				
						}
						$custom_sub_wrapper_style .= 'width:'.$popup_width.';top:0px;left:50px;right:50px;bottom:50px;margin:auto;display: inline-block; min-height:100px;overflow-y:auto;background-color:'.$unified_popup_inner_color.';animation: slidedown 1s;';

						$custom_sub_wrapper_media_query .='
							@media only screen and (max-width: 375px) {
								#unified-popup-'.$popup_id.' .unified-container {
									width:'.$popup_width_media.';
									height :'.$popup_height_media.';
								}
							}';
							$cusom_css .= '#unified-popup-'.$popup_id.'.unified-popup-main-wrapper:not(.unified-popup-hidden){    					
								background-color:'.$rgba.'
							}';
					} else {
						$custom_sub_wrapper_style .= 'width:unset;bottom:0px;display:block;background-color:'.$unified_popup_inner_color;
					}			

					if($unified_popup_animation_type == 'fade') {
						$unified_custom_css .= ' -webkit-animation: fadein 2s;-moz-animation:fadein 2s;-ms-animation: fadein 2s;-o-animation: fadein 2s;animation: fadein 2s;';
					} else if($unified_popup_animation_type == 'slide') {
						$animation_origin =!empty( $popup_settings['animation_origin'] ) ? esc_html($popup_settings['animation_origin']) : 'top';
						$cusom_css .= '
							@keyframes slidedown{
								0%{
									'.$animation_origin.': -200%;
								}
								100%{
									'.$animation_origin.': 0px;
								}
							}';
					}
					$cusom_css .= '#unified-popup-'.$popup_id.'.unified-popup-main-wrapper.unified-popup-overlay {
						'.$unified_custom_css.'
					}
					#unified-popup-'.$popup_id.' .unified-container {
						'.$custom_sub_wrapper_style.'
					}';
					$cusom_css .= $custom_sub_wrapper_media_query;

					wp_add_inline_style($this->plugin_name,$cusom_css);
					unset($popup_settings['conditions']);
					$popup_settings['popup-id'] = $popup_id;
					$popup_settings = json_encode($popup_settings);
					$args['popup_settings'] = $popup_settings;

					$post_ids_arr = array();
					if(!empty($post_id)) {
						$taxonomies=get_taxonomies('','names');
						$post_ids = wp_get_post_terms($post_id, $taxonomies,  array("fields" => "ids"));											
						foreach($post_ids as $key => $value) {
							$post_ids_arr[] = 'cat_'.$value;
						}
					}
					array_push($post_ids_arr,$post_id);
					if(!empty($popup_conditions_arr)) {
						$is_condition_true  = 0;
						$total_condition_count = 0;				
						$is_condition_true  = 0;
						foreach($popup_conditions_arr as $key => $value) {
							if( ($this->unified_compare_array($post_ids_arr,$value)) ||
								( in_array('is_front_page',$value) && is_front_page() ) ||
								( in_array('is_search',	$value) && is_search() ) ||
								( in_array('is_404',$value) && is_404() ) ||
								( in_array('all_page',$value) && is_page() && !is_single()) ||
								( in_array('all_post',$value) && is_single() ) ) {
									$is_condition_true++;	
							}								
							$total_condition_count ++;
						}
						if($total_condition_count == $is_condition_true) {
							echo $this->render_popup($args);
						}
					} else {
						//echo $this->render_popup($args);
					}
				}				
			endwhile;		
			wp_reset_query();	
		}		
	}

	function unified_compare_array($ids,$conditions) {		
		foreach($conditions as $key => $value){
			if(in_array($value,$ids)) {
				return true;
			}
		}
		return false;
	}
	
	/**
	 * Get the popup html
	 *
	 * @param array   $args Popup field args
	 * @return string Popup html
	 */
	function render_popup($args) {		
		ob_start();
		$template = plugin_dir_path( dirname( __FILE__ ) ) . 'public/templates/popup.php';
		if ( ! $template || ! file_exists( $template ) ) {
			_doing_it_wrong( __FUNCTION__, sprintf( '<code>%s</code> does not exist.', $template ), '1.0.0' );
			return;
		}
		if ( $args && is_array( $args ) ) {
			extract( $args );
		}		
		include $template;
		return ob_get_clean();
	}
/* Convert hexdec color string to rgb(a) string */

function hex2rgba($color, $opacity = false) {

	$default = 'rgb(0,0,0)';

	//Return default if no color provided
	if(empty($color))
          return $default; 

	//Sanitize $color if "#" is provided 
        if ($color[0] == '#' ) {
        	$color = substr( $color, 1 );
        }

        //Check if color has 6 or 3 characters and get values
        if (strlen($color) == 6) {
                $hex = array( $color[0] . $color[1], $color[2] . $color[3], $color[4] . $color[5] );
        } elseif ( strlen( $color ) == 3 ) {
                $hex = array( $color[0] . $color[0], $color[1] . $color[1], $color[2] . $color[2] );
        } else {
                return $default;
        }

        //Convert hexadec to rgb
        $rgb =  array_map('hexdec', $hex);

        //Check if opacity is set(rgba or rgb)
        if($opacity){
        	if(abs($opacity) & 1)
        		$opacity = 1.0;
        	$output = 'rgba('.implode(",",$rgb).','.$opacity.')';
        } else {
        	$output = 'rgb('.implode(",",$rgb).')';
        }

        //Return rgb(a) color string
        return $output;
	}

	/**
	 * Get the all popup data
	 *
	 * @return  array popup array
	 */
	function unified_get_all_popup() {			
		$unified_popups = array(
			'post_type' => 'unified-popups',
			'post_status' => [ 'publish','private'],
			'posts_per_page' => -1,
			'orderby' => 'id',
			'order' => 'DESC',
		);
		$unified_popups = new WP_Query($unified_popups);
		wp_reset_query();
		return $unified_popups;
	}
}
