<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

class Elementor_PDF_Popup_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'pdf_popup_widget';
    }

    public function get_title() {
        return __('PDF Popup', 'elementor-pdf-popup');
    }

    public function get_icon() {
        return 'eicon-document-file';
    }

    public function get_categories() {
        return ['general'];
    }

    protected function register_controls() {
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Content', 'elementor-pdf-popup'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'image',
            [
                'label' => __('Choose Image', 'elementor-pdf-popup'),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $this->add_control(
            'pdf_url',
            [
                'label' => __('PDF URL (Google Drive view link)', 'elementor-pdf-popup'),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => __('https://drive.google.com/file/d/FILE_ID/view', 'elementor-pdf-popup'),
                'default' => [
                    'url' => '',
                    'is_external' => true,
                    'nofollow' => true,
                ],
            ]
        );

        $this->add_control(
            'popup_width_desktop',
            [
                'label' => __('Popup Width (Desktop, px)', 'elementor-pdf-popup'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 900,
                'min' => 300,
                'max' => 2000,
            ]
        );

        $this->add_control(
            'popup_height_desktop',
            [
                'label' => __('Popup Height (Desktop, px)', 'elementor-pdf-popup'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 700,
                'min' => 200,
                'max' => 1500,
            ]
        );

        $this->add_control(
            'popup_width_tablet',
            [
                'label' => __('Popup Width (Tablet, px)', 'elementor-pdf-popup'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 700,
                'min' => 300,
                'max' => 1000,
            ]
        );

        $this->add_control(
            'popup_height_tablet',
            [
                'label' => __('Popup Height (Tablet, px)', 'elementor-pdf-popup'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 600,
                'min' => 200,
                'max' => 1200,
            ]
        );

        $this->add_control(
            'popup_width_mobile',
            [
                'label' => __('Popup Width (Mobile, px)', 'elementor-pdf-popup'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 320,
                'min' => 200,
                'max' => 600,
            ]
        );

        $this->add_control(
            'popup_height_mobile',
            [
                'label' => __('Popup Height (Mobile, px)', 'elementor-pdf-popup'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 550,
                'min' => 200,
                'max' => 800,
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $widget_id = $this->get_id();
        $pdf_url = esc_url($settings['pdf_url']['url']);
        $image_url = esc_url($settings['image']['url']);
        $width_desktop = esc_attr($settings['popup_width_desktop']);
        $height_desktop = esc_attr($settings['popup_height_desktop']);
        $width_tablet = esc_attr($settings['popup_width_tablet']);
        $height_tablet = esc_attr($settings['popup_height_tablet']);
        $width_mobile = esc_attr($settings['popup_width_mobile']);
        $height_mobile = esc_attr($settings['popup_height_mobile']);

        if (empty($pdf_url) || empty($image_url)) {
            echo '<p>' . __('Please set both an image and a PDF URL.', 'elementor-pdf-popup') . '</p>';
            return;
        }

        // Convert Google Drive view URL to preview URL
        if (strpos($pdf_url, 'drive.google.com') !== false) {
            $pdf_url = str_replace('/view?usp=sharing', '/preview', $pdf_url);
        }
        ?>
        <div class="pdf-popup-trigger" 
             data-pdf="<?php echo $pdf_url; ?>" 
             data-width-desktop="<?php echo $width_desktop; ?>" 
             data-height-desktop="<?php echo $height_desktop; ?>"
             data-width-tablet="<?php echo $width_tablet; ?>" 
             data-height-tablet="<?php echo $height_tablet; ?>"
             data-width-mobile="<?php echo $width_mobile; ?>" 
             data-height-mobile="<?php echo $height_mobile; ?>" 
             data-widget-id="<?php echo $widget_id; ?>">
            <img src="<?php echo $image_url; ?>" alt="PDF Preview" style="cursor:pointer; max-width:100%; height:auto;">
        </div>
        <div id="pdfPopupModal-<?php echo $widget_id; ?>" class="pdf-popup-modal" style="display:none;">
            <div class="pdf-popup-content">
                <span class="pdf-popup-close" data-widget-id="<?php echo $widget_id; ?>">✖</span>
                <iframe id="pdfIframe-<?php echo $widget_id; ?>" src="" frameborder="0"></iframe>
            </div>
        </div>
        <?php
    }
}