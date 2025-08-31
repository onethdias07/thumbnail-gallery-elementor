<?php
/**
 * Thumbnail Gallery Widget Class
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Image_Size;
use Elementor\Utils;

class TGE_Thumbnail_Gallery_Widget extends Widget_Base {

    /**
     * Get widget name
     */
    public function get_name() {
        return 'tge_thumbnail_gallery';
    }

    /**
     * Get widget title
     */
    public function get_title() {
        return esc_html__('Thumbnail Gallery', 'thumbnail-gallery-elementor');
    }

    /**
     * Get widget icon
     */
    public function get_icon() {
        return 'eicon-gallery-grid';
    }

    /**
     * Get widget categories
     */
    public function get_categories() {
        return array('general');
    }

    /**
     * Get widget keywords
     */
    public function get_keywords() {
        return array('gallery', 'images', 'slider', 'room', 'photos');
    }

    /**
     * Register widget controls
     */
    protected function register_controls() {

        // Content Tab - Gallery Section
        $this->start_controls_section(
            'section_gallery',
            array(
                'label' => esc_html__('Gallery', 'thumbnail-gallery-elementor'),
                'tab' => Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'gallery_images',
            array(
                'label' => esc_html__('Images', 'thumbnail-gallery-elementor'),
                'type' => Controls_Manager::GALLERY,
                'default' => array(),
                'show_label' => false,
                'dynamic' => array(
                    'active' => true,
                ),
            )
        );

        $this->end_controls_section();

        // Content Tab - Settings Section
        $this->start_controls_section(
            'section_settings',
            array(
                'label' => esc_html__('Settings', 'thumbnail-gallery-elementor'),
                'tab' => Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'main_height',
            array(
                'label' => esc_html__('Main Height (px)', 'thumbnail-gallery-elementor'),
                'type' => Controls_Manager::NUMBER,
                'placeholder' => esc_html__('Auto', 'thumbnail-gallery-elementor'),
                'min' => 200,
                'max' => 1000,
                'step' => 10,
                'selectors' => array(
                    '{{WRAPPER}} .tge-gallery' => '--tge-height: {{VALUE}}px;',
                ),
            )
        );

        $this->add_control(
            'thumbs_per_view',
            array(
                'label' => esc_html__('Thumbnails per View', 'thumbnail-gallery-elementor'),
                'type' => Controls_Manager::NUMBER,
                'default' => 4,
                'min' => 2,
                'max' => 8,
                'selectors' => array(
                    '{{WRAPPER}} .tge-gallery' => '--tge-thumbs-per-view: {{VALUE}};',
                ),
            )
        );

        $this->add_control(
            'sidebar_width',
            array(
                'label' => esc_html__('Sidebar Width (px)', 'thumbnail-gallery-elementor'),
                'type' => Controls_Manager::NUMBER,
                'default' => 300,
                'min' => 200,
                'max' => 500,
                'step' => 10,
                'selectors' => array(
                    '{{WRAPPER}} .tge-gallery' => '--tge-sidebar-width: {{VALUE}}px;',
                ),
            )
        );

        $this->add_control(
            'loop',
            array(
                'label' => esc_html__('Loop', 'thumbnail-gallery-elementor'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
            )
        );

        $this->add_control(
            'autoplay',
            array(
                'label' => esc_html__('Autoplay', 'thumbnail-gallery-elementor'),
                'type' => Controls_Manager::SWITCHER,
                'default' => '',
            )
        );

        $this->add_control(
            'autoplay_delay',
            array(
                'label' => esc_html__('Autoplay Delay (ms)', 'thumbnail-gallery-elementor'),
                'type' => Controls_Manager::NUMBER,
                'default' => 4000,
                'min' => 1000,
                'max' => 10000,
                'step' => 500,
                'condition' => array(
                    'autoplay' => 'yes',
                ),
            )
        );

        $this->add_control(
            'lightbox',
            array(
                'label' => esc_html__('Lightbox', 'thumbnail-gallery-elementor'),
                'type' => Controls_Manager::SWITCHER,
                'default' => '',
            )
        );

        $this->end_controls_section();

        // Content Tab - Navigation Section
        $this->start_controls_section(
            'section_navigation',
            array(
                'label' => esc_html__('Navigation', 'thumbnail-gallery-elementor'),
                'tab' => Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'prev_button_icon',
            array(
                'label' => esc_html__('Previous Button Icon', 'thumbnail-gallery-elementor'),
                'type' => Controls_Manager::MEDIA,
                'media_types' => array('image', 'svg'),
                'description' => esc_html__('Upload a custom icon for the previous button. SVG, PNG, or JPG allowed.', 'thumbnail-gallery-elementor'),
            )
        );

        $this->add_control(
            'next_button_icon',
            array(
                'label' => esc_html__('Next Button Icon', 'thumbnail-gallery-elementor'),
                'type' => Controls_Manager::MEDIA,
                'media_types' => array('image', 'svg'),
                'description' => esc_html__('Upload a custom icon for the next button. SVG, PNG, or JPG allowed.', 'thumbnail-gallery-elementor'),
            )
        );

        $this->end_controls_section();

        // Content Tab - Features Section
        $this->start_controls_section(
            'section_features',
            array(
                'label' => esc_html__('Features', 'thumbnail-gallery-elementor'),
                'tab' => Controls_Manager::TAB_CONTENT,
            )
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'feature_icon',
            array(
                'label' => esc_html__('Feature Icon', 'thumbnail-gallery-elementor'),
                'type' => Controls_Manager::MEDIA,
                'media_types' => array('image', 'svg'),
            )
        );

        $repeater->add_control(
            'feature_label',
            array(
                'label' => esc_html__('Feature Label', 'thumbnail-gallery-elementor'),
                'type' => Controls_Manager::TEXT,
                'placeholder' => esc_html__('Feature name', 'thumbnail-gallery-elementor'),
                'dynamic' => array(
                    'active' => true,
                ),
            )
        );

        $repeater->add_control(
            'feature_description',
            array(
                'label' => esc_html__('Feature Description', 'thumbnail-gallery-elementor'),
                'type' => Controls_Manager::TEXTAREA,
                'placeholder' => esc_html__('Optional description', 'thumbnail-gallery-elementor'),
                'dynamic' => array(
                    'active' => true,
                ),
            )
        );

        $this->add_control(
            'features',
            array(
                'label' => esc_html__('Features List', 'thumbnail-gallery-elementor'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'title_field' => '{{{ feature_label }}}',
                'prevent_empty' => false,
            )
        );

        $this->end_controls_section();

        // Style Tab - Gallery Styles
        $this->start_controls_section(
            'section_gallery_style',
            array(
                'label' => esc_html__('Gallery Style', 'thumbnail-gallery-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'gallery_background',
            array(
                'label' => esc_html__('Background Color', 'thumbnail-gallery-elementor'),
                'type' => Controls_Manager::COLOR,
                'default' => 'transparent',
                'selectors' => array(
                    '{{WRAPPER}} .tge-gallery' => '--tge-bg: {{VALUE}};',
                ),
            )
        );

        $this->add_control(
            'gallery_radius',
            array(
                'label' => esc_html__('Border Radius (px)', 'thumbnail-gallery-elementor'),
                'type' => Controls_Manager::NUMBER,
                'default' => 16,
                'min' => 0,
                'max' => 50,
                'selectors' => array(
                    '{{WRAPPER}} .tge-gallery' => '--tge-radius: {{VALUE}}px;',
                ),
            )
        );

        $this->add_control(
            'gallery_gap',
            array(
                'label' => esc_html__('Gap (px)', 'thumbnail-gallery-elementor'),
                'type' => Controls_Manager::NUMBER,
                'default' => 16,
                'min' => 0,
                'max' => 50,
                'selectors' => array(
                    '{{WRAPPER}} .tge-gallery' => '--tge-gap: {{VALUE}}px;',
                ),
            )
        );

        $this->end_controls_section();

        // Style Tab - Navigation Buttons
        $this->start_controls_section(
            'section_navigation_style',
            array(
                'label' => esc_html__('Navigation Style', 'thumbnail-gallery-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'button_size',
            array(
                'label' => esc_html__('Button Size (px)', 'thumbnail-gallery-elementor'),
                'type' => Controls_Manager::NUMBER,
                'default' => 48,
                'min' => 30,
                'max' => 60,
                'selectors' => array(
                    '{{WRAPPER}} .tge-gallery' => '--tge-btn-size: {{VALUE}}px;',
                ),
            )
        );

        $this->end_controls_section();

        // Style Tab - Main Image Section
        $this->start_controls_section(
            'section_main_image_style',
            array(
                'label' => esc_html__('Main Image', 'thumbnail-gallery-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'main_image_border_radius',
            array(
                'label' => esc_html__('Border Radius', 'thumbnail-gallery-elementor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => array('px', '%', 'em'),
                'default' => array(
                    'top' => 16,
                    'right' => 16,
                    'bottom' => 16,
                    'left' => 16,
                    'unit' => 'px',
                    'isLinked' => true,
                ),
                'selectors' => array(
                    '{{WRAPPER}} .tge-main-image' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ),
            )
        );

        $this->end_controls_section();

        // Style Tab - Thumbnail Images Section
        $this->start_controls_section(
            'section_thumbnail_style',
            array(
                'label' => esc_html__('Thumbnail Images', 'thumbnail-gallery-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'thumbnail_border_radius',
            array(
                'label' => esc_html__('Border Radius', 'thumbnail-gallery-elementor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => array('px', '%', 'em'),
                'default' => array(
                    'top' => 12,
                    'right' => 12,
                    'bottom' => 12,
                    'left' => 12,
                    'unit' => 'px',
                    'isLinked' => true,
                ),
                'selectors' => array(
                    '{{WRAPPER}} .tge-thumb-image' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ),
            )
        );

        $this->end_controls_section();
    }

    /**
     * Get setting value with default fallback
     */
    private function get_setting($settings, $key, $default = '') {
        return isset($settings[$key]) ? $settings[$key] : $default;
    }

    /**
     * Render widget output on the frontend
     */
    protected function render() {
        $settings = $this->get_settings_for_display();

        // Early return if no images
        $gallery_images = $this->get_setting($settings, 'gallery_images', array());
        if (empty($gallery_images)) {
            echo '<div class="tge-gallery-empty">' . esc_html__('Please select images for the gallery.', 'thumbnail-gallery-elementor') . '</div>';
            return;
        }

        // Enqueue required scripts
        wp_enqueue_script('swiper-js');
        wp_enqueue_script('tge-init');

        if ($this->get_setting($settings, 'lightbox', '') === 'yes') {
            wp_enqueue_style('glightbox-css');
            wp_enqueue_script('glightbox-js');
        }

        // Generate unique ID
        $gallery_id = 'tge-gallery-' . uniqid();

        // Prepare data attributes with safe defaults
        $data_attrs = array(
            'data-loop' => ($this->get_setting($settings, 'loop', 'yes') === 'yes') ? 'true' : 'false',
            'data-autoplay' => ($this->get_setting($settings, 'autoplay', '') === 'yes') ? 'true' : 'false',
            'data-autoplay-delay' => intval($this->get_setting($settings, 'autoplay_delay', 4000)),
            'data-thumbs-per-view' => intval($this->get_setting($settings, 'thumbs_per_view', 4)),
            'data-lightbox' => ($this->get_setting($settings, 'lightbox', '') === 'yes') ? 'true' : 'false',
        );

        // Add custom button icons if set
        $prev_icon = $this->get_setting($settings, 'prev_button_icon', array());
        $next_icon = $this->get_setting($settings, 'next_button_icon', array());
        
        if (!empty($prev_icon['url'])) {
            $data_attrs['data-prev-icon'] = esc_url($prev_icon['url']);
        }
        if (!empty($next_icon['url'])) {
            $data_attrs['data-next-icon'] = esc_url($next_icon['url']);
        }

        // Convert data attributes to string
        $data_attrs_string = '';
        foreach ($data_attrs as $key => $value) {
            $data_attrs_string .= ' ' . esc_attr($key) . '="' . esc_attr($value) . '"';
        }

        ?>
        <div id="<?php echo esc_attr($gallery_id); ?>" class="tge-gallery" role="region" aria-label="<?php echo esc_attr__('Image gallery', 'thumbnail-gallery-elementor'); ?>"<?php echo $data_attrs_string; ?>>
            
            <!-- Main Image Slider -->
            <div class="tge-main-slider">
                <div class="swiper tge-main-swiper">
                    <div class="swiper-wrapper">
                        <?php foreach ($gallery_images as $image) : 
                            $image_url = wp_get_attachment_image_url($image['id'], 'large');
                            $image_full_url = wp_get_attachment_image_url($image['id'], 'full');
                            $image_alt = get_post_meta($image['id'], '_wp_attachment_image_alt', true);
                            $image_title = get_the_title($image['id']);
                            $alt_text = !empty($image_alt) ? $image_alt : $image_title;
                            ?>
                            <div class="swiper-slide">
                                <?php if ($this->get_setting($settings, 'lightbox', '') === 'yes') : ?>
                                    <a href="<?php echo esc_url($image_full_url); ?>" class="tge-lightbox-link">
                                <?php endif; ?>
                                        <img src="<?php echo esc_url($image_url); ?>" 
                                             alt="<?php echo esc_attr($alt_text); ?>" 
                                             loading="lazy"
                                             class="tge-main-image">
                                <?php if ($this->get_setting($settings, 'lightbox', '') === 'yes') : ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Navigation Buttons -->
                <div class="tge-navigation">
                    <button class="tge-nav-btn tge-nav-prev" aria-label="<?php echo esc_attr__('Previous image', 'thumbnail-gallery-elementor'); ?>" role="button" tabindex="0">
                        <span class="tge-nav-icon"></span>
                    </button>
                    <button class="tge-nav-btn tge-nav-next" aria-label="<?php echo esc_attr__('Next image', 'thumbnail-gallery-elementor'); ?>" role="button" tabindex="0">
                        <span class="tge-nav-icon"></span>
                    </button>
                </div>
            </div>

            <!-- Thumbnails and Features Panel -->
            <div class="tge-sidebar">
                <!-- Thumbnail Slider -->
                <div class="tge-thumbs-slider">
                    <div class="swiper tge-thumbs-swiper">
                        <div class="swiper-wrapper">
                            <?php foreach ($gallery_images as $image) : 
                                $thumb_url = wp_get_attachment_image_url($image['id'], 'medium');
                                $image_alt = get_post_meta($image['id'], '_wp_attachment_image_alt', true);
                                $image_title = get_the_title($image['id']);
                                $alt_text = !empty($image_alt) ? $image_alt : $image_title;
                                ?>
                                <div class="swiper-slide">
                                    <img src="<?php echo esc_url($thumb_url); ?>" 
                                         alt="<?php echo esc_attr($alt_text); ?>" 
                                         loading="lazy"
                                         class="tge-thumb-image">
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Features List -->
                <?php 
                $features = $this->get_setting($settings, 'features', array());
                if (!empty($features)) : ?>
                    <div class="tge-features">
                        <?php foreach ($features as $feature) : ?>
                            <?php if (!empty($feature['feature_label'])) : ?>
                                <div class="tge-feature-item">
                                    <?php 
                                    $feature_icon = isset($feature['feature_icon']) ? $feature['feature_icon'] : array();
                                    if (!empty($feature_icon['url'])) : ?>
                                        <div class="tge-feature-icon">
                                            <img src="<?php echo esc_url($feature_icon['url']); ?>" 
                                                 alt="<?php echo esc_attr($feature['feature_label']); ?>" 
                                                 loading="lazy">
                                        </div>
                                    <?php endif; ?>
                                    <div class="tge-feature-content">
                                        <div class="tge-feature-label"><?php echo esc_html($feature['feature_label']); ?></div>
                                        <?php if (!empty($feature['feature_description'])) : ?>
                                            <div class="tge-feature-description"><?php echo esc_html($feature['feature_description']); ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }
}
