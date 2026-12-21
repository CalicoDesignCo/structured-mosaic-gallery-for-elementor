<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class SMGFE_Structured_Mosaic_Gallery_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'smgfe_structured_mosaic_gallery';
    }

    public function get_title() {
        return 'Structured Mosaic Gallery';
    }

    public function get_icon() {
        return 'eicon-gallery-grid';
    }

    public function get_categories() {
        return [ 'general' ];
    }

    public function get_style_depends() {
        return [ 'smgfe-style' ];
    }

    public function get_script_depends() {
        return [ 'smgfe-script' ];
    }

    protected function register_controls() {
        $this->start_controls_section(
            'gallery_section',
            [
                'label' => 'Gallery',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'gallery',
            [
                'label' => 'Add Images',
                'type'  => \Elementor\Controls_Manager::GALLERY,
                'default' => [],
            ]
        );

        $this->add_control(
            'image_size',
            [
                'label' => 'Image Size',
                'type'  => \Elementor\Controls_Manager::SELECT,
                'default' => 'large',
                'options' => [
                    'thumbnail' => 'Thumbnail',
                    'medium' => 'Medium',
                    'medium_large' => 'Medium Large',
                    'large' => 'Large',
                    'full' => 'Full',
                ],
            ]
        );

        $this->add_control(
            'image_order',
            [
                'label' => 'Image Order',
                'type'  => \Elementor\Controls_Manager::SELECT,
                'default' => 'default',
                'options' => [
                    'default' => 'Default Upload Order',
                    'reverse' => 'Reverse',
                    'random' => 'Random on Every Load',
                    'stable_random' => 'Stable Random',
                ],
            ]
        );

        $this->add_control(
            'show_captions',
            [
                'label' => 'Show Captions',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default' => '',
            ]
        );

        $this->add_control(
            'enable_lightbox',
            [
                'label' => 'Enable Lightbox',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'layout_section',
            [
                'label' => 'Mosaic Layout',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'layout_preset',
            [
                'label' => 'Layout Preset',
                'type'  => \Elementor\Controls_Manager::SELECT,
                'default' => 'editorial',
                'options' => [
                    'editorial' => 'Editorial',
                    'balanced' => 'Balanced Mosaic',
                    'cinematic' => 'Cinematic',
                    'magazine' => 'Magazine',
                    'gallery_wall' => 'Gallery Wall',
                    'hero_left' => 'Hero Left',
                    'hero_right' => 'Hero Right',
                    'restaurant' => 'Restaurant',
                    'luxury' => 'Luxury',
                    'tall_feature' => 'Tall Feature',
                    'wide_feature' => 'Wide Feature',
                    'alternating' => 'Alternating',
                    'random_structured' => 'Random Structured',
                    'custom' => 'Custom Pattern',
                    'aspect_ratio' => 'Aspect Ratio',
                    'masonry' => 'Masonry',
                ],
            ]
        );

        $this->add_control(
            'custom_pattern',
            [
                'label' => 'Custom Pattern',
                'description' => 'Comma-separated grid spans (columns × rows). Example: 1x2, 2x1, 1x1, 1x1, 2x2',
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => '1x2, 2x1, 1x1, 1x1, 2x2',
                'condition' => [ 'layout_preset' => 'custom' ],
            ]
        );

        $this->add_control(
            'custom_pattern_note',
            [
                'type' => \Elementor\Controls_Manager::RAW_HTML,
                'raw' => '<strong>Supported ratios:</strong> 1x1, 2x1, 1x2, 2x2, 3x1, 1x3, 4x3, 3x4, 4x5, 5x4.<br><small>Larger ratios require enough columns when Preserve Pattern is used. Simplify mode adapts them for smaller screens.</small>',
                'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
                'condition' => [ 'layout_preset' => 'custom' ],
            ]
        );

        $this->add_control(
            'aspect_ratio_pattern',
            [
                'label' => 'Aspect Ratio Pattern',
                'description' => 'Enter comma-separated width × height ratios in image order. Each image uses one column, and the pattern repeats. Example: 4x4, 4x5, 5x4, 4x3. Blank or invalid entries use 1x1.',
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => '4x4, 4x5, 5x4, 4x3',
                'condition' => [ 'layout_preset' => [ 'aspect_ratio', 'masonry' ] ],
            ]
        );

        $this->add_control(
            'allowed_ratios',
            [
                'label' => 'Allowed Ratios',
                'type' => \Elementor\Controls_Manager::SELECT2,
                'multiple' => true,
                'default' => [ '1x1', '2x1', '1x2', '2x2' ],
                'options' => [
                    '1x1' => '1 × 1',
                    '2x1' => '2 × 1',
                    '1x2' => '1 × 2',
                    '2x2' => '2 × 2',
                    '3x1' => '3 × 1',
                    '1x3' => '1 × 3',
                    '4x3' => '4 × 3',
                    '3x4' => '3 × 4',
                    '4x5' => '4 × 5',
                    '5x4' => '5 × 4',
                ],
                'condition' => [ 'layout_preset' => 'random_structured' ],
            ]
        );

        $this->add_responsive_control(
            'columns',
            [
                'label' => 'Columns',
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 12,
                'step' => 1,
                'default' => 5,
                'tablet_default' => 3,
                'mobile_default' => 2,
                'selectors' => [ '{{WRAPPER}} .smgfe-gallery' => '--smgfe-columns: {{VALUE}};' ],
            ]
        );

        $this->add_responsive_control(
            'row_height',
            [
                'label' => 'Base Row Height',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'vw', 'vh', '%' ],
                'range' => [
                    'px' => [ 'min' => 40, 'max' => 800 ],
                    'vw' => [ 'min' => 2, 'max' => 60 ],
                    'vh' => [ 'min' => 2, 'max' => 100 ],
                    '%' => [ 'min' => 5, 'max' => 100 ],
                ],
                'default' => [ 'unit' => 'px', 'size' => 165 ],
                'tablet_default' => [ 'unit' => 'px', 'size' => 150 ],
                'mobile_default' => [ 'unit' => 'px', 'size' => 125 ],
                'selectors' => [ '{{WRAPPER}} .smgfe-gallery' => '--smgfe-row-height: {{SIZE}}{{UNIT}};' ],
                'condition' => [ 'layout_preset!' => [ 'aspect_ratio', 'masonry' ] ],
            ]
        );

        $this->add_responsive_control(
            'gallery_height',
            [
                'label' => 'Gallery Minimum Height',
                'description' => 'Use 100vh to fill the visible screen on landing. Leave blank for natural content height.',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'vh', '%' ],
                'range' => [
                    'px' => [ 'min' => 200, 'max' => 2000 ],
                    'vh' => [ 'min' => 25, 'max' => 120 ],
                    '%' => [ 'min' => 25, 'max' => 100 ],
                ],
                'selectors' => [ '{{WRAPPER}} .smgfe-gallery' => 'min-height: {{SIZE}}{{UNIT}};' ],
            ]
        );

        $this->add_control(
            'fill_viewport',
            [
                'label' => 'Fill Viewport Height',
                'description' => 'Forces the gallery to be at least 100vh. Useful for full-screen landing galleries.',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default' => '',
            ]
        );

        $this->add_responsive_control(
            'gap',
            [
                'label' => 'Gallery Gap',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'rem' ],
                'range' => [
                    'px' => [ 'min' => 0, 'max' => 80 ],
                    'rem' => [ 'min' => 0, 'max' => 5 ],
                ],
                'default' => [ 'unit' => 'px', 'size' => 12 ],
                'selectors' => [ '{{WRAPPER}} .smgfe-gallery' => '--smgfe-gap: {{SIZE}}{{UNIT}};' ],
            ]
        );

        $this->add_control(
            'responsive_shape_mode',
            [
                'label' => 'Responsive Shape Behavior',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'simplify',
                'options' => [
                    'preserve' => 'Preserve Pattern',
                    'simplify' => 'Simplify Large Shapes',
                    'square_mobile' => 'All 1 × 1 on Mobile',
                ],
                'condition' => [ 'layout_preset!' => [ 'aspect_ratio', 'masonry' ] ],
            ]
        );

        $this->add_control(
            'last_row_behavior',
            [
                'label' => 'Last Row Behavior',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'stretch',
                'options' => [
                    'stretch' => 'Stretch to Fill',
                    'center' => 'Center Remaining Items',
                    'natural' => 'Natural Grid',
                ],
                'description' => 'Stretch redistributes remaining columns across the final visual row to avoid blank space.',
                'condition' => [ 'layout_preset!' => [ 'aspect_ratio', 'masonry' ] ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'image_style_section',
            [
                'label' => 'Images',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'object_fit',
            [
                'label' => 'Object Fit',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'cover',
                'options' => [
                    'cover' => 'Cover',
                    'contain' => 'Contain',
                    'fill' => 'Fill',
                ],
                'selectors' => [ '{{WRAPPER}} .smgfe-item img' => 'object-fit: {{VALUE}};' ],
            ]
        );

        $this->add_responsive_control(
            'border_radius',
            [
                'label' => 'Border Radius',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'rem' ],
                'selectors' => [
                    '{{WRAPPER}} .smgfe-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'border_type',
            [
                'label' => 'Border Type',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'none',
                'options' => [
                    'none' => 'None',
                    'solid' => 'Solid Color',
                    'gradient' => 'Gradient',
                ],
            ]
        );

        $this->add_responsive_control(
            'border_width',
            [
                'label' => 'Border Width',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'rem' ],
                'default' => [
                    'top' => 2,
                    'right' => 2,
                    'bottom' => 2,
                    'left' => 2,
                    'unit' => 'px',
                    'isLinked' => true,
                ],
                'selectors' => [
                    '{{WRAPPER}} .smgfe-gallery' => '--smgfe-border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [ 'border_type!' => 'none' ],
            ]
        );

        $this->add_control(
            'border_color',
            [
                'label' => 'Border Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#000000',
                'selectors' => [
                    '{{WRAPPER}} .smgfe-gallery' => '--smgfe-border-color: {{VALUE}};',
                ],
                'condition' => [ 'border_type' => 'solid' ],
            ]
        );

        $this->add_control(
            'border_gradient_start',
            [
                'label' => 'Gradient Start Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#6ec1e4',
                'selectors' => [
                    '{{WRAPPER}} .smgfe-gallery' => '--smgfe-border-gradient-start: {{VALUE}};',
                ],
                'condition' => [ 'border_type' => 'gradient' ],
            ]
        );

        $this->add_control(
            'border_gradient_end',
            [
                'label' => 'Gradient End Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#54595f',
                'selectors' => [
                    '{{WRAPPER}} .smgfe-gallery' => '--smgfe-border-gradient-end: {{VALUE}};',
                ],
                'condition' => [ 'border_type' => 'gradient' ],
            ]
        );

        $this->add_control(
            'border_gradient_angle',
            [
                'label' => 'Gradient Angle',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'deg' ],
                'range' => [ 'deg' => [ 'min' => 0, 'max' => 360, 'step' => 1 ] ],
                'default' => [ 'unit' => 'deg', 'size' => 135 ],
                'selectors' => [
                    '{{WRAPPER}} .smgfe-gallery' => '--smgfe-border-gradient-angle: {{SIZE}}deg;',
                ],
                'condition' => [ 'border_type' => 'gradient' ],
            ]
        );

        $this->add_control(
            'image_shadow',
            [
                'label' => 'Image Shadow',
                'type' => \Elementor\Controls_Manager::BOX_SHADOW,
                'selectors' => [
                    '{{WRAPPER}} .smgfe-item' => 'box-shadow: {{HORIZONTAL}}px {{VERTICAL}}px {{BLUR}}px {{SPREAD}}px {{COLOR}};',
                ],
            ]
        );

        $this->add_control(
            'hover_style',
            [
                'label' => 'Hover Style',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'zoom',
                'options' => [
                    'none' => 'None',
                    'zoom' => 'Zoom',
                    'lift' => 'Lift',
                    'rotate' => 'Subtle Rotate',
                    'dark_overlay' => 'Dark Overlay',
                    'grayscale_color' => 'Grayscale to Color',
                ],
            ]
        );

        $this->add_control(
            'hover_zoom_amount',
            [
                'label' => 'Hover Zoom Amount',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [ 'px' => [ 'min' => 1, 'max' => 1.3, 'step' => 0.01 ] ],
                'default' => [ 'size' => 1.05 ],
                'selectors' => [ '{{WRAPPER}} .smgfe-gallery' => '--smgfe-hover-scale: {{SIZE}};' ],
                'condition' => [ 'hover_style' => 'zoom' ],
            ]
        );

        $this->add_control(
            'hover_lift_amount',
            [
                'label' => 'Hover Lift Amount',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [ 'px' => [ 'min' => 0, 'max' => 30 ] ],
                'default' => [ 'unit' => 'px', 'size' => 8 ],
                'selectors' => [ '{{WRAPPER}} .smgfe-gallery' => '--smgfe-hover-lift: {{SIZE}}{{UNIT}};' ],
                'condition' => [ 'hover_style' => 'lift' ],
            ]
        );

        $this->add_control(
            'hover_rotate_amount',
            [
                'label' => 'Hover Rotation',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [ 'px' => [ 'min' => -8, 'max' => 8, 'step' => 0.5 ] ],
                'default' => [ 'size' => 2 ],
                'selectors' => [ '{{WRAPPER}} .smgfe-gallery' => '--smgfe-hover-rotate: {{SIZE}}deg;' ],
                'condition' => [ 'hover_style' => 'rotate' ],
            ]
        );

        $this->add_control(
            'overlay_color',
            [
                'label' => 'Hover Overlay Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => 'rgba(0,0,0,0.22)',
                'selectors' => [ '{{WRAPPER}} .smgfe-item::after' => 'background: {{VALUE}};' ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'caption_style_section',
            [
                'label' => 'Captions',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [ 'show_captions' => 'yes' ],
            ]
        );

        $this->add_control(
            'caption_color',
            [
                'label' => 'Caption Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [ '{{WRAPPER}} .smgfe-caption' => 'color: {{VALUE}};' ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'caption_typography',
                'selector' => '{{WRAPPER}} .smgfe-caption',
            ]
        );

        $this->add_responsive_control(
            'caption_padding',
            [
                'label' => 'Caption Padding',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'rem' ],
                'selectors' => [
                    '{{WRAPPER}} .smgfe-caption' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private function get_preset_pattern( $preset ) {
        $patterns = [
            'editorial' => [ '1x2', '2x1', '1x1', '1x1', '1x2', '2x1', '1x1', '2x2' ],
            'balanced' => [ '2x1', '1x1', '1x1', '1x2', '1x1', '2x1', '1x1', '1x2' ],
            'cinematic' => [ '3x1', '1x2', '1x1', '2x1', '1x1', '3x1', '1x1' ],
            'magazine' => [ '2x2', '1x1', '1x1', '2x1', '1x2', '1x1', '2x1', '1x1' ],
            'gallery_wall' => [ '1x1', '2x1', '1x2', '1x1', '2x2', '1x1', '1x1', '2x1' ],
            'hero_left' => [ '2x2', '1x1', '1x1', '2x1', '1x1', '1x2', '1x1' ],
            'hero_right' => [ '1x1', '1x1', '2x2', '2x1', '1x2', '1x1', '1x1' ],
            'restaurant' => [ '2x1', '1x2', '1x1', '1x1', '2x2', '2x1', '1x1', '1x1' ],
            'luxury' => [ '3x1', '1x1', '1x2', '2x2', '1x1', '2x1', '1x1' ],
            'tall_feature' => [ '1x3', '2x1', '1x1', '1x1', '2x1', '1x2', '1x1' ],
            'wide_feature' => [ '3x1', '1x1', '1x2', '1x1', '2x1', '1x1', '1x2' ],
            'alternating' => [ '2x1', '1x2', '1x1', '1x1', '1x2', '2x1', '1x1', '1x1' ],
        ];

        return $patterns[ $preset ] ?? $patterns['editorial'];
    }

    private function sanitize_pattern( $pattern_text ) {
        $parts = array_map( 'trim', explode( ',', (string) $pattern_text ) );
        $allowed = [ '1x1', '2x1', '1x2', '2x2', '3x1', '1x3', '4x3', '3x4', '4x5', '5x4' ];
        $pattern = [];

        foreach ( $parts as $part ) {
            $part = strtolower( $part );
            if ( in_array( $part, $allowed, true ) ) {
                $pattern[] = $part;
            }
        }

        return ! empty( $pattern ) ? $pattern : [ '1x1' ];
    }

    private function order_images( $images, $order ) {
        if ( 'reverse' === $order ) {
            return array_reverse( $images );
        }

        if ( 'random' === $order ) {
            shuffle( $images );
            return $images;
        }

        if ( 'stable_random' === $order ) {
            $seed = crc32( $this->get_id() );
            mt_srand( $seed );
            for ( $i = count( $images ) - 1; $i > 0; $i-- ) {
                $j = mt_rand( 0, $i );
                $tmp = $images[ $i ];
                $images[ $i ] = $images[ $j ];
                $images[ $j ] = $tmp;
            }
            mt_srand();
        }

        return $images;
    }

    private function ratio_for_index( $index, $settings ) {
        $preset = $settings['layout_preset'] ?? 'editorial';

        if ( 'custom' === $preset ) {
            $pattern = $this->sanitize_pattern( $settings['custom_pattern'] ?? '' );
            return $pattern[ $index % count( $pattern ) ];
        }

        if ( 'random_structured' === $preset ) {
            $allowed = ! empty( $settings['allowed_ratios'] ) ? array_values( $settings['allowed_ratios'] ) : [ '1x1', '2x1', '1x2' ];
            $seed = crc32( $this->get_id() . ':' . $index );
            $ratio_index = abs( $seed ) % count( $allowed );
            return $allowed[ $ratio_index ];
        }

        $pattern = $this->get_preset_pattern( $preset );
        return $pattern[ $index % count( $pattern ) ];
    }

    private function parse_aspect_ratio_pattern( $pattern ) {
        $ratios = [];

        foreach ( explode( ',', $pattern ) as $value ) {
            if ( preg_match( '/^\s*([1-9][0-9]{0,3})\s*[x×]\s*([1-9][0-9]{0,3})\s*$/iu', $value, $matches ) ) {
                $ratios[] = $matches[1] . ' / ' . $matches[2];
            } else {
                $ratios[] = '1 / 1';
            }
        }

        return $ratios;
    }

    private function image_sizes( $settings, $span ) {
        $desktop_columns = max( 1, (int) ( $settings['columns'] ?? 5 ) );
        $breakpoints = [
            'mobile' => [ 'width' => 767, 'columns' => 2 ],
            'tablet' => [ 'width' => 1024, 'columns' => 3 ],
        ];
        $manager = \Elementor\Plugin::$instance->breakpoints ?? null;
        if ( $manager && method_exists( $manager, 'get_active_breakpoints' ) ) {
            $breakpoints = [];
            foreach ( $manager->get_active_breakpoints() as $name => $breakpoint ) {
                if ( 'max' === $breakpoint->get_direction() ) {
                    $breakpoints[ $name ] = [
                        'width' => $breakpoint->get_value(),
                        'columns' => [ 'mobile' => 2, 'tablet' => 3 ][ $name ] ?? 0,
                    ];
                }
            }
        }

        // Inherit from the next wider breakpoint when a device has no saved column value.
        uasort( $breakpoints, static function ( $a, $b ) { return $b['width'] <=> $a['width']; } );
        $columns = $desktop_columns;
        $sizes = [ round( 100 * min( $span, $columns ) / $columns, 2 ) . 'vw' ];
        foreach ( $breakpoints as $name => $breakpoint ) {
            $columns = (int) ( $settings[ 'columns_' . $name ] ?? $breakpoint['columns'] ) ?: $columns;
            $columns = max( 1, $columns );
            $width = round( 100 * min( $span, $columns ) / $columns, 2 );
            array_unshift( $sizes, '(max-width: ' . (int) $breakpoint['width'] . 'px) ' . $width . 'vw' );
        }
        return implode( ', ', $sizes );
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $images = ! empty( $settings['gallery'] ) ? $settings['gallery'] : [];

        if ( empty( $images ) ) {
            return;
        }

        $images = $this->order_images( $images, $settings['image_order'] ?? 'default' );
        $preset = $settings['layout_preset'] ?? '';
        $masonry = 'masonry' === $preset;
        $aspect_mode = $masonry || 'aspect_ratio' === $preset;
        $last_row_behavior = $settings['last_row_behavior'] ?? 'stretch';

        $classes = [ 'smgfe-gallery' ];
        if ( $aspect_mode ) {
            $classes[] = 'smgfe-aspect-ratio';
            if ( $masonry ) {
                $classes[] = 'smgfe-masonry';
            }
            $aspect_ratios = $this->parse_aspect_ratio_pattern( $settings['aspect_ratio_pattern'] ?? '4x4, 4x5, 5x4, 4x3' );
            $aspect_index = 0;
            $last_row_behavior = 'natural';
        } else {
            $classes[] = 'smgfe-responsive-' . sanitize_html_class( $settings['responsive_shape_mode'] ?? 'simplify' );
        }

        $hover_style = ! empty( $settings['hover_style'] ) ? $settings['hover_style'] : 'zoom';
        $classes[] = 'smgfe-hover-' . sanitize_html_class( $hover_style );
        $classes[] = 'smgfe-last-row-' . sanitize_html_class( $last_row_behavior );

        $border_type = $settings['border_type'] ?? 'none';
        if ( ! in_array( $border_type, [ 'none', 'solid', 'gradient' ], true ) ) {
            $border_type = 'none';
        }
        $classes[] = 'smgfe-border-' . $border_type;

        if ( ! empty( $settings['fill_viewport'] ) && 'yes' === $settings['fill_viewport'] ) {
            $classes[] = 'smgfe-fill-viewport';
        }

        if ( ! empty( $settings['show_captions'] ) && 'yes' === $settings['show_captions'] ) {
            $classes[] = 'smgfe-has-captions';
        }

        echo '<div class="' . esc_attr( implode( ' ', $classes ) ) . '" data-last-row-behavior="' . esc_attr( $last_row_behavior ) . '">';

        $sizes_by_span = [];
        foreach ( $images as $index => $image ) {
            $attachment_id = ! empty( $image['id'] ) ? absint( $image['id'] ) : 0;
            $mosaic_ratio = $aspect_mode ? '' : $this->ratio_for_index( $index, $settings );
            $span = max( 1, (int) $mosaic_ratio );
            $image_src = $image['url'] ?? '';
            if ( $attachment_id ) {
                $sizes_by_span[ $span ] = $sizes_by_span[ $span ] ?? $this->image_sizes( $settings, $span );
                $image_html = wp_get_attachment_image(
                    $attachment_id,
                    $settings['image_size'] ?? 'large',
                    false,
                    [ 'sizes' => $sizes_by_span[ $span ] ]
                );
            } else {
                $image_html = $image_src
                    ? '<img src="' . esc_url( $image_src ) . '" alt="" loading="lazy" decoding="async">'
                    : '';
            }
            if ( ! $image_html ) continue;

            $caption = $attachment_id ? wp_get_attachment_caption( $attachment_id ) : '';

            $tag = 'div';
            $attrs = '';

            if ( ! empty( $settings['enable_lightbox'] ) && 'yes' === $settings['enable_lightbox'] ) {
                $full_src = $attachment_id ? wp_get_attachment_image_url( $attachment_id, 'full' ) : $image_src;
                $tag = 'a';
                $attrs = ' href="' . esc_url( $full_src ) . '" data-elementor-open-lightbox="yes" data-elementor-lightbox-slideshow="smgfe-' . esc_attr( $this->get_id() ) . '"';
            }

            $item_class = 'smgfe-item';
            if ( $aspect_mode ) {
                $ratio = $aspect_ratios[ $aspect_index % count( $aspect_ratios ) ];
                $attrs .= ' style="--smgfe-item-aspect-ratio: ' . esc_attr( $ratio ) . ';"';
                ++$aspect_index;
            } else {
                $item_class .= ' smgfe-ratio-' . $mosaic_ratio;
            }

            echo '<' . $tag . ' class="' . esc_attr( $item_class ) . '"' . $attrs . '>';
            echo $image_html; // WordPress supplies escaped attachment markup. URL-only images are escaped above.

            if ( ! empty( $settings['show_captions'] ) && 'yes' === $settings['show_captions'] && $caption ) {
                echo '<div class="smgfe-caption">' . esc_html( $caption ) . '</div>';
            }

            echo '</' . $tag . '>';
        }

        echo '</div>';
    }
}
