<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}
use Elementor\Controls_Manager;

class ccew__Widget extends \Elementor\Widget_Base

{
    public function __construct($data = array(), $args = null)
    {
        parent::__construct($data, $args);

        wp_register_style('ccew-card', esc_url(CCEW_URL) . 'assets/css/ccew-card.css', array(), esc_attr(CCEW_VERSION));
        wp_register_style('ccew-label', esc_url(CCEW_URL) . 'assets/css/ccew-label.min.css', array(), esc_attr(CCEW_VERSION));
        wp_register_style('ccew-common-styles', esc_url(CCEW_URL) . 'assets/css/ccew-common-styles.css', array(), esc_attr(CCEW_VERSION));
        wp_register_style('ccew-icons-style', esc_url(CCEW_URL) . 'assets/css/ccew-icons.min.css', array(), esc_attr(CCEW_VERSION));
        wp_register_style('ccew-list-style', esc_url(CCEW_URL) . 'assets/css/ccew-list.css', array(), esc_attr(CCEW_VERSION));
        wp_register_style('ccew-custom-datatable-style', esc_url(CCEW_URL) . 'assets/css/ccew-custom-datatable.css', array(), esc_attr(CCEW_VERSION));
        add_action( 'elementor/frontend/after_enqueue_scripts', array( $this, 'ccew_enqueue_cryptowidget_scripts' ) );
    }

    public function ccew_enqueue_cryptowidget_scripts() {
        wp_register_script('ccew-anychart-core', esc_url(CCEW_URL) . 'assets/js/ccew-anychart-core.js', array('elementor-frontend'), esc_attr(CCEW_VERSION), true);
        wp_register_script('ccew-anychart-sparkline', esc_url(CCEW_URL) . 'assets/js/ccew-anychart-sparkline.js', array('elementor-frontend'), esc_attr(CCEW_VERSION), true);
        wp_register_script('ccew-anychart-area', esc_url(CCEW_URL) . 'assets/js/ccew-anychart-area.js', array('elementor-frontend'), esc_attr(CCEW_VERSION), true);
        wp_register_script('small-chart', esc_url(CCEW_URL) . 'assets/js/small-chart.js', array('elementor-frontend'), esc_attr(CCEW_VERSION), true);
        wp_register_script('ccew-call-ajax', esc_url(CCEW_URL) . 'assets/js/ccew-call-ajax.js', array('elementor-frontend'), esc_attr(CCEW_VERSION), true);
        wp_localize_script('ccew-call-ajax', 'ccew_ajax_object', array('ajax_url' => admin_url('admin-ajax.php')));
        wp_register_script('ccew-numeral', esc_url(CCEW_URL) . 'assets/js/numeral.min.js', array('elementor-frontend'), esc_attr(CCEW_VERSION), true);
        wp_register_script('ccew-table-sort', esc_url(CCEW_URL) . 'assets/js/tablesort.min.js', array('elementor-frontend'), esc_attr(CCEW_VERSION), true);
        wp_register_script('ccew-datatable', esc_url(CCEW_URL) . 'assets/js/jquery.dataTables.min.js', array('elementor-frontend'), esc_attr(CCEW_VERSION), true);
        wp_register_script('ccew-headFixer', esc_url(CCEW_URL) . 'assets/js/tableHeadFixer.js', array('elementor-frontend'), esc_attr(CCEW_VERSION), true);
        
    }

    public function get_script_depends()
    {
        if (\Elementor\Plugin::$instance->editor->is_edit_mode() || \Elementor\Plugin::$instance->preview->is_preview_mode()) {
            return array('small-chart', 'ccew-anychart-core', 'ccew-anychart-area', 'ccew-anychart-sparkline', 'ccew-chart', 'ccew-call-ajax', 'ccew-numeral', 'ccew-table-sort', 'ccew-datatable', 'ccew-headFixer');
        }
        $settings = $this->get_settings_for_display();
        $widget_type = $settings['ccew_widget_type'];
        
        $api_option = get_option('openexchange-api-settings');
        $selected_api = get_option('ccew-api-settings');
        

            $script = array('ccew-call-ajax');
    

        if ($widget_type == 'list' || $widget_type == 'card' || $widget_type == 'top_gainer_loser') {
            array_push($script, 'ccew-anychart-core', 'ccew-anychart-sparkline', 'ccew-chart', 'ccew-anychart-area', 'small-chart');
        } elseif ($widget_type == 'advanced_table') {
            array_push($script, 'ccew-numeral', 'ccew-table-sort', 'ccew-datatable', 'ccew-headFixer');
        }

        return $script;
    }

    public function get_style_depends()
    {
        if (\Elementor\Plugin::$instance->editor->is_edit_mode() || \Elementor\Plugin::$instance->preview->is_preview_mode()) {
            return array('ccew-card', 'ccew-label', 'ccew-icons-style', 'ccew-common-styles', 'ccew-list-style', 'ccew-custom-datatable-style');
        }
        $settings = $this->get_settings_for_display();
        $widget_type = $settings['ccew_widget_type'];
        $styles = array('ccew-icons-style', 'ccew-common-styles');

        if ($widget_type == 'label') {
            array_push($styles, 'ccew-label');
        }
        if ($widget_type == 'list' || $widget_type == 'top_gainer_loser') {
            array_push($styles, 'ccew-list-style');
        } elseif ($widget_type == 'advanced_table') {
            array_push($styles, 'ccew-custom-datatable-style');
        } else {
            array_push($styles, 'ccew-card');
        }
        return $styles;
    }

    public function get_name()
    {
        return 'cryptocurrency-elementor-widget';
    }

    public function get_title()
    {
        return __('Cryptocurrency Widget', 'cryptocurrency-widgets-for-elementor');
    }

    public function get_icon()
    {
        return 'eicon-price-table ccew-icon';
    }

    public function get_categories()
    {
        return array('ccew');
    }

    protected function register_controls()
    {
        $remember_message = '';

        $api_option = get_option('openexchange-api-settings');
        $api = (isset($api_option['coingecko_api'])) ? sanitize_text_field($api_option['coingecko_api']) : "";

        if (empty($api_option['openexchangerate_api'])) {
            $remember_message = "<span style='color:red;'>Remember to add <a href='https://openexchangerates.org/signup/free' target='_blank'>Openexchangerates.org</a> free API key for crypto to fiat price conversions.</span><br><span style='color:red;'><a href='" . esc_url(get_admin_url(null, 'admin.php?page=openexchange-api-settings')) . "' target='_blank'>Click here</a> to enter Open Exchange rates API Key </span>";
        }
        $currencies_arr = array(
            'USD' => 'USD',
            'GBP' => 'GBP',
            'EUR' => 'EUR',
            'INR' => 'INR',
            'JPY' => 'JPY',
            'CNY' => 'CNY',
            'ILS' => 'ILS',
            'KRW' => 'KRW',
            'RUB' => 'RUB',
            'DKK' => 'DKK',
            'PLN' => 'PLN',
            'AUD' => 'AUD',
            'BRL' => 'BRL',
            'MXN' => 'MXN',
            'SEK' => 'SEK',
            'CAD' => 'CAD',
            'HKD' => 'HKD',
            'MYR' => 'MYR',
            'SGD' => 'SGD',
            'CHF' => 'CHF',
            'HUF' => 'HUF',
            'NOK' => 'NOK',
            'THB' => 'THB',
            'CLP' => 'CLP',
            'IDR' => 'IDR',
            'NZD' => 'NZD',
            'TRY' => 'TRY',
            'PHP' => 'PHP',
            'TWD' => 'TWD',
            'CZK' => 'CZK',
            'PKR' => 'PKR',
            'ZAR' => 'ZAR',
        );

        $this->start_controls_section(
            'ccew_general_section',
            array(
                'label' => __('General Settings', 'cryptocurrency-widgets-for-elementor'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'ccew_widget_type',
            array(
                'label' => __('Widget Type', 'cryptocurrency-widgets-for-elementor'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => array(
                    'card' => 'Card',
                    'label' => 'Label',
                    'list' => 'List',
                    'top_gainer_loser' => 'Top Gainer/Loser',
                    'advanced_table' => 'Advanced Table',
                ),
                'default' => 'card',
            )
        );
        $this->add_control(
            'ccew_coin_api',
            [
                'label' => esc_html__('Select Api', 'cryptocurrency-widgets-for-elementor'),
                'type' => \Elementor\Controls_Manager::HIDDEN,
                'default' => $api,
            ]
        );

        $this->add_control(
            'ccew_widget_style',
            array(
                'label' => __('Style', 'cryptocurrency-widgets-for-elementor'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => array(
                    'style-1' => 'Style 1',
                    'style-2' => 'Style 2',
                ),
                'condition' => array(
                    'ccew_widget_type' => 'card',
                ),
                'default' => 'style-1',
            )
        );
        $this->add_control(
            'ccew_gainer_description',
            array(
                'label' => __('Top gainer loser from 200 coins', 'cryptocurrency-widgets-for-elementor'),
                'type' => \Elementor\Controls_Manager::HEADING,
                'show_label' => true,
                'condition' => array(
                    'ccew_widget_type' => 'top_gainer_loser',
                ),
            )
        );

        $this->add_control(
            'ccew_gainer_loser_sortby',
            array(
                'label' => __('List Sort By', 'cryptocurrency-widgets-for-elementor'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => array(
                    'gainer' => 'Gainer',
                    'loser' => 'Loser',
                ),

                'default' => 'gainer',
                'condition' => array(
                    'ccew_widget_type' => 'top_gainer_loser',
                ),
            )
        );

        $this->add_control(
            'ccew_numberof_coins',
            array(
                'label' => __('Show Coins', 'cryptocurrency-widgets-for-elementor'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => array(
                    '5' => 'Top 5',
                    '10' => 'Top 10',
                    '20' => 'Top 20',
                    '50' => 'Top 50',
                    '100' => 'Top 100',
                ),
                'default' => '5',
                'condition' => array(
                    'ccew_widget_type' => 'top_gainer_loser',
                ),
            )
        );
        $this->add_control(
            'ccew_all_coins',
            array(
                'label' => __('Show Coins', 'cryptocurrency-widgets-for-elementor'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'render_type'  => 'template',
                'options' => array(
                    'custom_coin' => 'Custom Coin',
                    '5' => 'Top 5',
                    '10' => 'Top 10',
                    '20' => 'Top 20',
                    '50' => 'Top 50',
                    '100' => 'Top 100',
                    '200' => 'All Coin(200)',
                ),
                'default' => '5',
                'condition' => array(
                    'ccew_widget_type' => array('list', 'advanced_table'),
                ),
            )
        );

        $this->add_control(
            'ccew_pagination',
            array(
                'label' => __('Records Per Page', 'cryptocurrency-widgets-for-elementor'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => array(
                    '10' => '10',
                    '25' => '25',
                    '50' => '50',
                    '100' => '100',
                ),
                'default' => '10',
                'condition' => array(
                    'ccew_widget_type' => 'advanced_table',
                ),
            )
        );

        $this->add_control(
            'ccew_custom_coin',
            array(
                'label' => __('Select Coin ', 'cryptocurrency-widgets-for-elementor'),
                'type' => \Elementor\Controls_Manager::SELECT2,
                'multiple' => true,
                'options' => ccew_get_all_coin_ids(),
                'render_type'  => 'template',
                'condition' => array(
                    'ccew_widget_type' => array('list', 'advanced_table'),
                    'ccew_all_coins' => 'custom_coin',
                ),
            )
        );

        $this->add_control(
            'ccew_select_coins',
            array(
                'label' => __('Select Coins', 'cryptocurrency-widgets-for-elementor'),
                'type' => \Elementor\Controls_Manager::SELECT2,
                'multiple' => false,
                'render_type'  => 'template',
                'options' => ccew_get_all_coin_ids(),
                'default' => (count(ccew_get_all_coin_ids()) > 0) ? 'bitcoin' : 'not',
                'condition' => array(
                    'ccew_widget_type!' => array('list', 'top_gainer_loser', 'advanced_table'),
                ),
            )
        );

        $this->add_control(
            'ccew_fiat_currency',
            array(
                'label' => __('Select Fiat Currency', 'cryptocurrency-widgets-for-elementor'),
                'description' => $remember_message,
                'type' => \Elementor\Controls_Manager::SELECT2,
                'multiple' => false,
                'default' => 'USD',
                'options' => $currencies_arr,
            )
        );

        $this->add_control(
            'ccew_number_formating',
            array(
                'label' => __('Number Formatting', 'cryptocurrency-widgets-for-elementor'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('On', 'cryptocurrency-widgets-for-elementor'),
                'label_off' => __('Off', 'cryptocurrency-widgets-for-elementor'),
                'return_value' => 'on',
                'default' => 'on',
            )
        );

        $this->add_control(
            'ccew_display_coin_symbol',
            array(
                'label' => __('Coin Symbol', 'cryptocurrency-widgets-for-elementor'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'cryptocurrency-widgets-for-elementor'),
                'label_off' => __('Hide', 'cryptocurrency-widgets-for-elementor'),
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => array(
                    'ccew_widget_type' => 'card',
                    'ccew_widget_style' => 'style-1',
                ),
            )
        );

        $this->add_control(
            'ccew_display_high_low',
            array(
                'label' => __('High/Low', 'cryptocurrency-widgets-for-elementor'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'cryptocurrency-widgets-for-elementor'),
                'label_off' => __('Hide', 'cryptocurrency-widgets-for-elementor'),
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => array(
                    'ccew_widget_type' => 'card',
                    'ccew_widget_style' => 'style-1',
                    'ccew_coin_api' => 'coin_gecko',

                ),
            )
        );

        $this->add_control(
            'ccew_display_1h_changes',
            array(
                'label' => __('1H Change', 'cryptocurrency-widgets-for-elementor'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'cryptocurrency-widgets-for-elementor'),
                'label_off' => __('Hide', 'cryptocurrency-widgets-for-elementor'),
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => array(
                    'ccew_widget_type' => 'card',
                    'ccew_widget_style' => 'style-1',
                ),
            )
        );

        $this->add_control(
            'ccew_display_24h_changes',
            array(
                'label' => __('24 Hours changes', 'cryptocurrency-widgets-for-elementor'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'cryptocurrency-widgets-for-elementor'),
                'label_off' => __('Hide', 'cryptocurrency-widgets-for-elementor'),
                'return_value' => 'yes',
                'default' => 'yes',
                'conditions' => array(
                    'relation' => 'or',
                    'terms' => [
                        [
                            'name' => 'ccew_widget_type',
                            'operator' => '!==',
                            'value' => 'advanced_table',
                        ],
                    ],
                ),
            )
        );

        $this->add_control(
            'ccew_display_7d_changes',
            array(
                'label' => __('7 Days Changes', 'cryptocurrency-widgets-for-elementor'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'cryptocurrency-widgets-for-elementor'),
                'label_off' => __('Hide', 'cryptocurrency-widgets-for-elementor'),
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => array(
                    'ccew_widget_type' => 'card',
                    'ccew_widget_style' => 'style-1',
                ),
            )
        );

        $this->add_control(
            'ccew_display_30d_changes',
            array(
                'label' => __('30 Days Changes', 'cryptocurrency-widgets-for-elementor'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'cryptocurrency-widgets-for-elementor'),
                'label_off' => __('Hide', 'cryptocurrency-widgets-for-elementor'),
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => array(
                    'ccew_widget_type' => 'card',
                    'ccew_widget_style' => 'style-1',
                ),
            )
        );
        $this->add_control(
            'ccew_card2_changes',
            array(
                'label' => __('Display Value Changes 24H', 'cryptocurrency-widgets-for-elementor'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'cryptocurrency-widgets-for-elementor'),
                'label_off' => __('Hide', 'cryptocurrency-widgets-for-elementor'),
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => array(
                    'ccew_widget_type' => 'card',
                    'ccew_widget_style' => 'style-2',
                ),
            )
        );
        $this->add_control(
            'ccew_display_chart_offset',
            array(
                'label' => __('Chart offset', 'cryptocurrency-widgets-for-elementor'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'cryptocurrency-widgets-for-elementor'),
                'label_off' => __('Hide', 'cryptocurrency-widgets-for-elementor'),
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => array(
                    'ccew_widget_type' => 'card',
                    'ccew_widget_style' => 'style-2',
                ),
            )
        );

        $this->add_control(
            'ccew_display_rank',
            array(
                'label' => __('Rank', 'cryptocurrency-widgets-for-elementor'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'cryptocurrency-widgets-for-elementor'),
                'label_off' => __('Hide', 'cryptocurrency-widgets-for-elementor'),
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => array(
                    'ccew_widget_type' => 'card',
                    'ccew_widget_style' => 'style-1',
                ),
            )
        );

        $this->add_control(
            'ccew_display_marketcap',
            array(
                'label' => __('Market Cap', 'cryptocurrency-widgets-for-elementor'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'cryptocurrency-widgets-for-elementor'),
                'label_off' => __('Hide', 'cryptocurrency-widgets-for-elementor'),
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => array(
                    'ccew_widget_type' => 'card',
                    'ccew_widget_style' => 'style-1',
                ),
            )
        );

        $this->add_control(
            'ccew_display_table_head',
            array(
                'label' => __('Display Table Head', 'cryptocurrency-widgets-for-elementor'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'cryptocurrency-widgets-for-elementor'),
                'label_off' => __('Hide', 'cryptocurrency-widgets-for-elementor'),
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => array(
                    'ccew_widget_type' => array('list'),
                ),
            )
        );
        $this->add_control(
            'ccew_display_graph',
            array(
                'label' => __('Display Graph', 'cryptocurrency-widgets-for-elementor'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'cryptocurrency-widgets-for-elementor'),
                'label_off' => __('Hide', 'cryptocurrency-widgets-for-elementor'),
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => array(
                    'ccew_widget_type' => array('list'),
                ),
            )
        );

          $this->add_control(
            'ccew_review_note',
            array(
                'label' => __('Review Notice', 'cryptocurrency-widgets-for-elementor'),
                'type' => \Elementor\Controls_Manager::RAW_HTML,
                'show_label' => false,
                'raw' => '<div class="ccew_cmc_demo">
        <div class="ccew_cmc_def">
       You\'ve used our widget for a while. We hope you liked it! </br> Please give us a quick rating to help us keep improving the plugin!!</div>
		<div class="ccew_link_wrap"><a class="ccew_demo_link" href="https://wordpress.org/support/plugin/cryptocurrency-widgets-for-elementor/reviews/#new-post" target="_blank"><button class="ccew-custom-primry-btn">Submit Review ★★★★★</button></a></div>
    </div>',

            )
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'ccew_Basic_styles_section',
            array(
                'label' => __('Color Settings', 'cryptocurrency-widgets-for-elementor'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'ccew_bg_color',
            array(
                'label' => __('Background Color', 'cryptocurrency-widgets-for-elementor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .ccew-bg ,
						{{WRAPPER}} div[id*=ccew-wrap] table thead tr th ,
						{{WRAPPER}} div[id*=ccew-wrap] table tbody tr td,
						{{WRAPPER}} div[id*=ccew-wrap] a.paginate_button.next,
						{{WRAPPER}} div[id*=ccew-wrap] a.paginate_button.previous' => 'background-color: {{VALUE}} !important',
                    '{{WRAPPER}} .ccew-price-list .ccew-graph-list path' => 'fill: {{VALUE}}',
                ),
            )
        );
        $this->add_control(
            'ccew_chart_color',
            array(
                'label' => __('Chart Color', 'cryptocurrency-widgets-for-elementor'),
                'type' => Controls_Manager::COLOR,
                'condition' => array(
                    'ccew_widget_type' => array('card'),
                    'ccew_widget_style' => array('style-2'),
                ),
                'default' => "#13D31C9E",
            )
        );
        $this->add_control(
            'ccew_chart_border_color',
            array(
                'label' => __('Chart Border Color', 'cryptocurrency-widgets-for-elementor'),
                'type' => Controls_Manager::COLOR,
                'condition' => array(
                    'ccew_widget_type' => array('card'),
                    'ccew_widget_style' => array('style-2'),
                ),
                'default' => "#13D31C9E",
            )
        );
        $this->add_control(
            'ccew_card_coin_color',
            array(
                'label' => __('Coin Name Color', 'cryptocurrency-widgets-for-elementor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .ccew-wrapper.style-2 .ccew-card-content .ccew-card-coin' => 'color: {{VALUE}} !important ',
                ),
                'condition' => array(
                    'ccew_widget_type' => array('card'),
                    'ccew_widget_style' => array('style-2'),
                ),
                'default' => "#333",
            )
        );
        $this->add_control(
            'ccew_card_price_color',
            array(
                'label' => __('Coin Price Color', 'cryptocurrency-widgets-for-elementor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .ccew-wrapper.style-2 .ccew-card-content .ccew-card-price' => 'color: {{VALUE}} !important ',
                ),
                'condition' => array(
                    'ccew_widget_type' => array('card'),
                    'ccew_widget_style' => array('style-2'),
                ),
                'default' => "#333",
            )
        );
        $this->add_control(
            'ccew_card_changes_color',
            array(
                'label' => __('Changes 24H Color', 'cryptocurrency-widgets-for-elementor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .ccew-wrapper.style-2 .ccew-card-content .ccew-card-volume' => 'color: {{VALUE}} !important ',
                ),
                'condition' => array(
                    'ccew_widget_type' => array('card'),
                    'ccew_widget_style' => array('style-2'),
                ),
                'default' => "#333",
            )
        );
        $this->add_control(
            'ccew_card_low24_color',
            array(
                'label' => __('Low 24H Color', 'cryptocurrency-widgets-for-elementor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .ccew-wrapper.style-2 .ccew-chart-card-offset .ccew-low-24 ' => 'color: {{VALUE}} !important ',
                ),
                'condition' => array(
                    'ccew_widget_type' => array('card'),
                    'ccew_widget_style' => array('style-2'),
                    'ccew_coin_api' => 'coin_gecko',
                ),
                'default' => "#333",
            )
        );
        $this->add_control(
            'ccew_card_high24_color',
            array(
                'label' => __('High 24H Color', 'cryptocurrency-widgets-for-elementor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .ccew-wrapper.style-2 .ccew-chart-card-offset .ccew-high-24 ' => 'color: {{VALUE}} !important ',
                ),
                'condition' => array(
                    'ccew_widget_type' => array('card'),
                    'ccew_widget_style' => array('style-2'),
                    'ccew_coin_api' => 'coin_gecko',
                ),
                'default' => "#333",
            )
        );

        $this->add_control(
            'ccew_primary_color',
            array(
                'label' => __('Primary Color', 'cryptocurrency-widgets-for-elementor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .ccew-wrapper .ccew-primary ,
						{{WRAPPER}} div[id*=ccew-wrap] table thead tr th,
						{{WRAPPER}} div[id*=ccew-wrap] a.paginate_button.next,
						{{WRAPPER}} div[id*=ccew-wrap] a.paginate_button.previous' => 'color: {{VALUE}} !important ',
                ),
                'conditions' => array(
                    'relation' => 'or',
                    'terms' => [
                        [
                            'name' => 'ccew_widget_type',
                            'operator' => '!==',
                            'value' => 'card',
                        ],
                        [
                            'name' => 'ccew_widget_style',
                            'operator' => '!==',
                            'value' => 'style-2',
                        ],
                    ],
                ),
            )
        );

        $this->add_control(
            'ccew_secondary_color',
            array(
                'label' => __('Secondary Color', 'cryptocurrency-widgets-for-elementor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .ccew-wrapper .ccew-secondary ,
						{{WRAPPER}} div[id*=ccew-wrap] table tbody tr td' => 'color: {{VALUE}} !important',
                ),
                'conditions' => array(
                    'relation' => 'or',
                    'terms' => [
                        [
                            'name' => 'ccew_widget_type',
                            'operator' => '!==',
                            'value' => 'card',
                        ],
                        [
                            'name' => 'ccew_widget_style',
                            'operator' => '!==',
                            'value' => 'style-2',
                        ],
                    ],
                ),

            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            array(
                'name' => 'box_shadow',
                'label' => __('Box Shadow', 'cryptocurrency-widgets-for-elementor'),
                'selector' => '{{WRAPPER}} .ccew-wrapper,  div[id*=ccew-wrap]',
                'condition' => array(
                    'ccew_widget_type!' => 'advanced_table',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'table_list_typography',
                'label' => esc_html__('Table/List Heading Typography', 'cryptocurrency-widgets-for-elementor'),
                'selector' => '{{WRAPPER}} div[id*=ccew-wrap] table thead tr th,
                {{WRAPPER}} div[id*=ccew-wrap] .ccew-list-head',
                'condition' => array(
                    'ccew_widget_type' => array('list', 'advanced_table'),
                ),
                'fields_options' => [
                    'font_size' => [
                        'range' => [
                            'px' => [
                                'max' => 50,
                            ],
                        ],
                    ],
                ]
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'coin_name_typography',
                'label' => esc_html__('Coin Name Typography', 'cryptocurrency-widgets-for-elementor'),
                'selector' => '{{WRAPPER}} div[id*=ccew-wrap] .ccew-wrapper.ccew-price-list .ccew-coin-name,
                {{WRAPPER}} div[id*=ccew-wrap] .ccew-coin-name,
                {{WRAPPER}} div[id*=ccew-wrap] .ccew-card-coin span,
                {{WRAPPER}} div[id*=ccew-wrap] #ccew-coinslist_wrapper tbody .ccew_coin_name
                ',
                'fields_options' => [
                    'font_size' => [
                        'range' => [
                            'px' => [
                                'max' => 40,
                            ],
                        ],
                    ],
                ]

            ]
        );
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'coin_symbol_typography',
                'label' => esc_html__('Coin Symbol Typography', 'cryptocurrency-widgets-for-elementor'),
                'selector' => '{{WRAPPER}} div[id*=ccew-wrap] .ccew-wrapper.ccew-price-list .ccew-coin-symbol,
                {{WRAPPER}} div[id*=ccew-wrap] .ccew-coin-symbol,
                {{WRAPPER}} div[id*=ccew-wrap] #ccew-coinslist_wrapper tbody .ccew_coin_symbol
                ',
                'fields_options' => [
                    'font_size' => [
                        'range' => [
                            'px' => [
                                'max' => 50,
                            ],
                        ],
                    ],
                ]

            ]
        );
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'coin_price_typography',
                'label' => esc_html__('Coin Price Typography', 'cryptocurrency-widgets-for-elementor'),
                'selector' => '{{WRAPPER}} div[id*=ccew-wrap] .ccew-wrapper.ccew-price-list .ccew-coin-price,
                {{WRAPPER}} div[id*=ccew-wrap] .ccew-coin-price,
                {{WRAPPER}} div[id*=ccew-wrap] .ccew-coin-price span.ccew-price,
                {{WRAPPER}} div[id*=ccew-wrap] .ccew-card-price span

                ',
                'condition' => array(
                    'ccew_widget_type!' => array('advanced_table'),
                ),
                'fields_options' => [
                    'font_size' => [
                        'range' => [
                            'px' => [
                                'max' => 40,
                            ],
                        ],
                    ],
                ]

            ]
        );
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'coin_other_typography',
                'label' => esc_html__('Other Content Typography', 'cryptocurrency-widgets-for-elementor'),
                'selector' => '{{WRAPPER}} div[id*=ccew-wrap] .ccew-coin-info .ccew-info-item span,
                {{WRAPPER}} div[id*=ccew-wrap] .ccew-wrapper .ccew-change-percent span,
                {{WRAPPER}} div[id*=ccew-wrap] .ccew-wrapper .ccew-card-change span,
                {{WRAPPER}} div[id*=ccew-wrap] .ccew-wrapper .ccew-card-volume span,
                 {{WRAPPER}} div[id*=ccew-wrap] .ccew-wrapper .ccew-changes-time,
                 {{WRAPPER}} div[id*=ccew-wrap] .ccew-wrapper span.changes,
                {{WRAPPER}} div[id*=ccew-wrap] .ccew-wrapper .ccew-card-offset-content .ccew-low-24 span,
                {{WRAPPER}} div[id*=ccew-wrap] .ccew-wrapper .ccew-card-offset-content .ccew-high-24 span,
                {{WRAPPER}} div[id*=ccew-wrap] .ccew-wrapper .ccew-card-offset-content .ccew-low-24 ,
                {{WRAPPER}} div[id*=ccew-wrap] .ccew-wrapper .ccew-card-offset-content .ccew-high-24
                ',
                'condition' => array(
                    'ccew_widget_type!' => array('advanced_table'),
                ),
                'fields_options' => [
                    'font_size' => [
                        'range' => [
                            'px' => [
                                'max' => 30,
                            ],
                        ],
                    ],
                ]

            ]
        );

        $this->end_controls_section();
        $this->start_controls_section(
            'ccewd_permotion_section',
            array(
                'label' => __('Crypto Pro Plugins Demos', 'cryptocurrency-widgets-for-elementor'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );
        $this->add_control(
            'ccew_important_note',
            array(
                'label' => __('Pro plugins', 'cryptocurrency-widgets-for-elementor'),
                'type' => \Elementor\Controls_Manager::RAW_HTML,
                'show_label' => false,
                'raw' => '<ul class="ccew-promotion-plugins">
							<div class="ccew_cmc_demo">
							 <div class="ccew_logo_container"><a href="'.esc_url(CCEW_DEMO_URL.'/demo/coins-marketcap/'.CCEW_CMC_UTM).'" target="_blank"><img src="' . esc_url(CCEW_URL) . 'assets/images/coinmarketcap-logo.png" alt="Cryptocurrency widget for elementor" style="max-width:80px;"></a></div>
							 <div class="ccew_cmc_def">
							<strong>Coins MarketCap</strong>
							Coins Marketcap plugin creates a fully automatic crypto coins price listing website that dynamically generates 2500+ coins pages.
							</div><div class="ccew_link_wrap"><a class="ccew_demo_link" href="'.esc_url(CCEW_DEMO_URL.'/demo/coins-marketcap/'.CCEW_CMC_UTM).'" target="_blank"><button class="ccew-custom-primry-btn">View Demos </button> </a> <a class="ccew_demo_buyk" href="https://cryptocurrencyplugins.com/wordpress-plugin/coins-marketcap/?utm_source=ccew_plugin&utm_medium=inside&utm_campaign=get_pro&utm_content=cmc_widget_panel" target="_blank"><button class="ccew-custom-primry-btn">Buy Pro</button></a></div>
							</div>
							<hr>
							<div class="ccew_cmc_demo">
							<div class="ccew_logo_container"><a href="'.esc_url(CCEW_DEMO_URL.'/demo/cryptocurrency-widgets-pro/'.CCEW_UTM).'" target="_blank"><img src="' . esc_url(CCEW_URL) . 'assets/images/crypto-widget-pro.png" alt="Cryptocurrency widget for elementor" style="max-width:80px;"></a></div>
							<div class="ccew_cmc_def"><strong>Cryptocurrency Widgets Pro</strong>
							Show cryptocurrency price table, historical charts, tickers and other widgets inside any page or post.</div><div class="ccew_link_wrap"><a class="ccew_demo_link" href="'.esc_url(CCEW_DEMO_URL.'/demo/cryptocurrency-widgets-pro/'.CCEW_UTM).'" target="_blank"><button class="ccew-custom-primry-btn">View Demos </button> </a><a class="ccew_demo_buyk"  href="https://cryptocurrencyplugins.com/wordpress-plugin/cryptocurrency-widgets-pro/?utm_source=ccew_plugin&utm_medium=inside&utm_campaign=get_pro&utm_content=ccw_widget_panel" target="_blank"><button class="ccew-custom-primry-btn">Buy Pro</button></a></div>
							</div>
						  </ul>',

            )
        );

        $this->end_controls_section();

    }

    // for frontend
    protected function render()
    {

        $api_option = get_option('openexchange-api-settings');
        $api = (isset($api_option['coingecko_api'])) ? $api_option['coingecko_api'] : "";

            $selected_api = get_option("ccew-api-settings");
            $user_selected_api = (!isset($selected_api['select_api']) && empty($selected_api['select_api'])) ? 'coin_gecko' : sanitize_text_field($selected_api['select_api']);
            if (isset($selected_api['select_api'])) {
                if (($selected_api['select_api'] == 'coin_gecko') && (!ccew_check_user())) {
                    echo sprintf(
                        /* translators: %s: API provider name */
                        esc_html__( 'Please enter %s Free API Key to make this plugin work.', 'cryptocurrency-widgets-for-elementor' ),
                        'Coingecko'
                    );
                    return;
                }
            }elseif (!$selected_api) {
                // Handle the case where $selected_api is false
                if ((!ccew_check_user())) {
                    echo sprintf(
                        /* translators: %s: API provider name */
                        esc_html__( 'Please enter %s Free API Key to make this plugin work.', 'cryptocurrency-widgets-for-elementor' ),
                        'Coingecko'
                    );
                    return;
                }
            }

        
        $settings = $this->get_settings_for_display();
        $random_id = wp_rand();
        $html_setting['widget_type'] = $settings['ccew_widget_type'];
        $html_setting['fiat_currency'] = !empty($settings['ccew_fiat_currency']) ? $settings['ccew_fiat_currency'] : 'USD';

        $html_setting['fiat_c_rate'] = ccew_usd_conversions($settings['ccew_fiat_currency']);
        $html_setting['number_formating'] = $settings['ccew_number_formating'];

        if ($settings['ccew_widget_type'] == 'list') {
            $html_setting['display_24h_changes'] = $settings['ccew_display_24h_changes'];
            $html_setting['ccew_display_table_head'] = $settings['ccew_display_table_head'];
            $html_setting['numberof_coins'] = $settings['ccew_all_coins'];
            $html_setting['display_graph'] = $settings['ccew_display_graph'];
            if ($html_setting['numberof_coins'] == 'custom_coin') {
                $html_setting['numberof_coins'] = $settings['ccew_custom_coin'];
            }
        } elseif ($settings['ccew_widget_type'] == 'card') {
            $html_setting['display_24h_changes'] = $settings['ccew_display_24h_changes'];
            $html_setting['ccew_card2_changes'] = $settings['ccew_card2_changes'];
            $html_setting['ccew_display_chart_offset'] = $settings['ccew_display_chart_offset'];
            $html_setting['ccew_chart_color'] = $settings['ccew_chart_color'];
            $html_setting['ccew_chart_border_color'] = $settings['ccew_chart_border_color'];
            $html_setting['ccew_widget_style'] = $settings['ccew_widget_style'];
            $html_setting['selected_coin'] = $settings['ccew_select_coins'];
            $html_setting['display_high_low'] = $settings['ccew_display_high_low'];
            $html_setting['display_1h_changes'] = $settings['ccew_display_1h_changes'];
            $html_setting['display_24h_changes'] = $settings['ccew_display_24h_changes'];
            $html_setting['display_7d_changes'] = $settings['ccew_display_7d_changes'];
            $html_setting['display_30d_changes'] = $settings['ccew_display_30d_changes'];
            $html_setting['display_rank'] = $settings['ccew_display_rank'];
            $html_setting['display_marketcap'] = $settings['ccew_display_marketcap'];
            $html_setting['coin_symbol_visibility'] = $settings['ccew_display_coin_symbol'];
        } elseif ($settings['ccew_widget_type'] == 'advanced_table') {
            $html_setting['numberof_coins'] = $settings['ccew_all_coins'];
            $html_setting['required_coins'] = (int) $settings['ccew_all_coins'];
            if ($html_setting['numberof_coins'] == 'custom_coin') {
                $html_setting['numberof_coins'] = $settings['ccew_custom_coin'];
                $html_setting['required_coins'] = (!empty($html_setting['numberof_coins'])) ? count($settings['ccew_custom_coin']) : '';
            }

            $html_setting['prev'] = __('Previous', 'cryptocurrency-widgets-for-elementor');
            $html_setting['next'] = __('Next', 'cryptocurrency-widgets-for-elementor');
            $html_setting['no_data'] = __('No Coin Found', 'cryptocurrency-widgets-for-elementor');
            $html_setting['table_id'] = $random_id;
            $html_setting['pagination'] = ($html_setting['required_coins'] < $settings['ccew_pagination']) ? $html_setting['required_coins'] : $settings['ccew_pagination'];
            $html_setting['symbol'] = ccew_currency_symbol($html_setting['fiat_currency']);
            $cls = 'ccew-coinslist_wrapper';
            $id = 'ccew-coinslist_wrapper';
            $html_setting['loading_lbl'] = __('Loading...', 'cryptocurrency-widgets-for-elementor');
        } elseif ($settings['ccew_widget_type'] == 'top_gainer_loser') {
            $html_setting['display_24h_changes'] = $settings['ccew_display_24h_changes'];
            $html_setting['sortby'] = $settings['ccew_gainer_loser_sortby'];
            $html_setting['display_graph'] = $settings['ccew_display_graph'];
            $html_setting['numberof_coins'] = $settings['ccew_numberof_coins'];
        } else {
            $html_setting['display_24h_changes'] = $settings['ccew_display_24h_changes'];
            $html_setting['selected_coin'] = $settings['ccew_select_coins'];

        }

        $settings_json = json_encode($html_setting);
        $wp_nonce = wp_create_nonce('ccew-create-widget');
        echo '<script type="application/json" class="ccew_htmlContainer" data-ajax-nonce="' . esc_attr($wp_nonce) . '" data-ajax-url="' . esc_attr(admin_url('admin-ajax.php')) . '">' . wp_kses_post($settings_json) . '</script><div class="ccew_html_container" id="ccew-wrap' . esc_attr($random_id) . '">';
        if (isset($html_setting['required_coins']) && $html_setting['required_coins'] == '' && $settings['ccew_widget_type'] == 'advanced_table') {
            echo esc_html__('Please Select Coin', 'cryptocurrency-widgets-for-elementor');
        } else {

            if ($settings['ccew_widget_type'] == 'advanced_table') {

                $db = new ccew_database();
                $coins = $db->ccew_verify_coins_data();
            if ($coins === 0) {
                    echo '<div id="ccew-error">' . esc_html__('No Coin Data Found.', 'cryptocurrency-widgets-for-elementor') . '</div>';
                }else{                   

                echo '<div id="' . esc_attr($id) . '" class="' . esc_attr($cls) . '">
			<table id="ccew-datatable' . esc_attr($random_id) . '"
			class="display  ccew_table_widget table-striped table-bordered no-footer"
			style="border:none!important;">
			<thead>
			<th data-classes="desktop ccew_coin_rank" data-index="rank">' . esc_html__('#', 'cryptocurrency-widgets-for-elementor') . '</th>
            <th data-classes="desktop ccew_name" data-index="name">' . esc_html__('Name', 'cryptocurrency-widgets-for-elementor') . '</th>
            <th data-classes="desktop ccew_coin_price" data-index="price">' . esc_html__('Price', 'cryptocurrency-widgets-for-elementor') . '</th>
              <th data-classes="desktop ccew_coin_change24h" data-index="change_percentage_24h">' . esc_html__('Changes 24h', 'cryptocurrency-widgets-for-elementor') . '</th>

            <th data-classes="desktop ccew_coin_market_cap" data-index="market_cap">' . esc_html__('Market CAP', 'cryptocurrency-widgets-for-elementor') . '</th>';

	                if ($user_selected_api == "coin_gecko") {

		                    echo '<th data-classes="ccew_coin_total_volume" data-index="total_volume">' . esc_html__('Volume', 'cryptocurrency-widgets-for-elementor') . '</th>';
                       echo '<th data-classes="ccew_coin_supply" data-index="supply">' . esc_html__('Supply', 'cryptocurrency-widgets-for-elementor') . '</th>';
                }
                echo '
			</tr></thead><tbody>
			</tbody><tfoot>
			</tfoot></table>
			</div>
			</div>';
            }

            } else {
                echo '<div class="ph-item">
						<div class="ph-col-12">
							<div class="ph-row">
								<div class="ph-col-6 big"></div>
								<div class="ph-col-4  big"></div>
								<div class="ph-col-2 big"></div>
								<div class="ph-col-4"></div>
								<div class="ph-col-8 "></div>
								<div class="ph-col-6"></div>
								<div class="ph-col-6 "></div>
								<div class="ph-col-12"></div>
							</div>
						</div>
					</div>
		</div>';
            }
        }
    }

    // for live editor
    // protected function _content_template() {

    // }

}

\Elementor\Plugin::instance()->widgets_manager->register(new ccew__Widget());
