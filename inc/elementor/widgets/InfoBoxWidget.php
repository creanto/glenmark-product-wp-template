<?php

if (!defined('ABSPATH')) {
    exit;
}

class Glenmark_Info_Box_Widget extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'gln-info-box';
    }

    public function get_title()
    {
        return __('Rozbalovací infobox', 'gln-pharma-product');
    }

    public function get_icon()
    {
        return 'eicon-accordion';
    }

    public function get_categories()
    {
        return ['glenmark'];
    }

    public function get_keywords()
    {
        return ['glenmark', 'infobox', 'rozbalovací', 'accordion', 'info'];
    }

    protected function register_controls()
    {
        $this->start_controls_section('section_content', [
            'label' => __('Obsah', 'gln-pharma-product'),
        ]);
        $this->add_control('title', [
            'label' => __('Nadpis', 'gln-pharma-product'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => __('Nadpis infoboxu', 'gln-pharma-product'),
            'label_block' => true,
            'dynamic' => ['active' => true],
        ]);
        $this->add_control('heading_tag', [
            'label' => __('HTML tag nadpisu', 'gln-pharma-product'),
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => ['h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'h5' => 'H5', 'h6' => 'H6'],
            'default' => 'h3',
        ]);
        $this->add_control('summary', [
            'label' => __('Shrnutí', 'gln-pharma-product'),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'rows' => 3,
            'default' => __('Krátké shrnutí', 'gln-pharma-product'),
            'dynamic' => ['active' => true],
        ]);
        $this->add_control('content', [
            'label' => __('Rozbalovací obsah', 'gln-pharma-product'),
            'type' => \Elementor\Controls_Manager::WYSIWYG,
            'default' => __('Obsah infoboxu', 'gln-pharma-product'),
            'dynamic' => ['active' => true],
        ]);
        $this->add_control('icon_closed', [
            'label' => __('Ikona pro rozbalení', 'gln-pharma-product'),
            'type' => \Elementor\Controls_Manager::ICONS,
            'default' => ['value' => 'fas fa-plus', 'library' => 'fa-solid'],
        ]);
        $this->add_control('icon_open', [
            'label' => __('Ikona pro sbalení', 'gln-pharma-product'),
            'type' => \Elementor\Controls_Manager::ICONS,
            'default' => ['value' => 'fas fa-minus', 'library' => 'fa-solid'],
        ]);
        $this->end_controls_section();

        $this->start_controls_section('section_box_style', [
            'label' => __('Box', 'gln-pharma-product'),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]);
        $this->add_group_control(\Elementor\Group_Control_Background::get_type(), [
            'name' => 'box_background',
            'types' => ['classic', 'gradient'],
            'selector' => '{{WRAPPER}} .gln-info-box',
        ]);
        $this->add_group_control(\Elementor\Group_Control_Border::get_type(), [
            'name' => 'box_border',
            'selector' => '{{WRAPPER}} .gln-info-box',
        ]);
        $this->add_responsive_control('box_border_radius', [
            'label' => __('Zaoblení rohů', 'gln-pharma-product'),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%', 'em', 'rem'],
            'selectors' => ['{{WRAPPER}} .gln-info-box' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);
        $this->add_group_control(\Elementor\Group_Control_Box_Shadow::get_type(), [
            'name' => 'box_shadow',
            'selector' => '{{WRAPPER}} .gln-info-box',
        ]);
        $this->add_responsive_control('box_padding', [
            'label' => __('Vnitřní odsazení', 'gln-pharma-product'),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%', 'em', 'rem'],
            'selectors' => ['{{WRAPPER}} .gln-info-box' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);
        $this->end_controls_section();

        $this->start_controls_section('section_text_style', [
            'label' => __('Text', 'gln-pharma-product'),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]);
        $this->add_responsive_control('text_alignment', [
            'label' => __('Zarovnání', 'gln-pharma-product'),
            'type' => \Elementor\Controls_Manager::CHOOSE,
            'options' => [
                'left' => ['title' => __('Vlevo', 'gln-pharma-product'), 'icon' => 'eicon-text-align-left'],
                'center' => ['title' => __('Na střed', 'gln-pharma-product'), 'icon' => 'eicon-text-align-center'],
                'right' => ['title' => __('Vpravo', 'gln-pharma-product'), 'icon' => 'eicon-text-align-right'],
            ],
            'selectors' => ['{{WRAPPER}} .gln-info-box' => 'text-align: {{VALUE}};'],
        ]);
        foreach (['title' => __('Nadpis', 'gln-pharma-product'), 'summary' => __('Shrnutí', 'gln-pharma-product'), 'content' => __('Obsah', 'gln-pharma-product')] as $part => $label) {
            $selector = '{{WRAPPER}} .gln-info-box__' . $part;
            $this->add_control($part . '_style_heading', [
                'label' => $label,
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]);
            $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
                'name' => $part . '_typography',
                'selector' => $selector,
            ]);
            $this->add_control($part . '_color', [
                'label' => __('Barva textu', 'gln-pharma-product'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [$selector => 'color: {{VALUE}};'],
            ]);
            $this->add_responsive_control($part . '_spacing', [
                'label' => __('Odsazení pod prvkem', 'gln-pharma-product'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'selectors' => [$selector => 'margin-bottom: {{SIZE}}{{UNIT}};'],
            ]);
        }
        $this->end_controls_section();

        $this->start_controls_section('section_icon_style', [
            'label' => __('Ikona', 'gln-pharma-product'),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]);
        $this->add_responsive_control('icon_alignment', [
            'label' => __('Zarovnání', 'gln-pharma-product'),
            'type' => \Elementor\Controls_Manager::CHOOSE,
            'options' => [
                'left' => ['title' => __('Vlevo', 'gln-pharma-product'), 'icon' => 'eicon-text-align-left'],
                'center' => ['title' => __('Na střed', 'gln-pharma-product'), 'icon' => 'eicon-text-align-center'],
                'right' => ['title' => __('Vpravo', 'gln-pharma-product'), 'icon' => 'eicon-text-align-right'],
            ],
            'selectors' => ['{{WRAPPER}} .gln-info-box__icon' => 'text-align: {{VALUE}};'],
        ]);
        $this->add_responsive_control('icon_size', [
            'label' => __('Velikost', 'gln-pharma-product'),
            'type' => \Elementor\Controls_Manager::SLIDER,
            'size_units' => ['px', 'em', 'rem'],
            'range' => ['px' => ['min' => 8, 'max' => 100]],
            'selectors' => ['{{WRAPPER}} .gln-info-box__icon' => 'font-size: {{SIZE}}{{UNIT}};'],
        ]);
        $this->add_responsive_control('icon_padding', [
            'label' => __('Vnitřní odsazení ikony', 'gln-pharma-product'),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em', 'rem'],
            'selectors' => ['{{WRAPPER}} .gln-info-box__icon-inner' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);
        $this->add_group_control(\Elementor\Group_Control_Border::get_type(), [
            'name' => 'icon_border',
            'selector' => '{{WRAPPER}} .gln-info-box__icon-inner',
        ]);
        $this->add_responsive_control('icon_border_radius', [
            'label' => __('Zaoblení rohů', 'gln-pharma-product'),
            'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%', 'em', 'rem'],
            'selectors' => ['{{WRAPPER}} .gln-info-box__icon-inner' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);
        $this->start_controls_tabs('icon_colors');
        foreach (['normal' => __('Normální', 'gln-pharma-product'), 'hover' => __('Při najetí', 'gln-pharma-product')] as $state => $label) {
            $this->start_controls_tab('icon_' . $state, ['label' => $label]);
            $selector = '{{WRAPPER}} .gln-info-box__icon-inner';
            if ('hover' === $state) {
                $selector = '{{WRAPPER}} .gln-info-box__toggle:hover .gln-info-box__icon-inner, {{WRAPPER}} .gln-info-box__toggle:focus-visible .gln-info-box__icon-inner';
            }
            $this->add_control('icon_color_' . $state, [
                'label' => __('Barva ikony', 'gln-pharma-product'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [$selector => 'color: {{VALUE}};'],
            ]);
            $this->add_control('icon_background_' . $state, [
                'label' => __('Barva pozadí', 'gln-pharma-product'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [$selector => 'background-color: {{VALUE}};'],
            ]);
            $this->end_controls_tab();
        }
        $this->end_controls_tabs();
        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $heading_tag = $settings['heading_tag'] ?? 'h3';
        if (!in_array($heading_tag, ['h2', 'h3', 'h4', 'h5', 'h6'], true)) {
            $heading_tag = 'h3';
        }

        echo '<details class="gln-info-box">';
        echo '<summary class="gln-info-box__toggle">';
        if (!empty($settings['title'])) {
            echo '<' . $heading_tag . ' class="gln-info-box__title">' . esc_html($settings['title']) . '</' . $heading_tag . '>';
        }
        if (!empty($settings['summary'])) {
            echo '<span class="gln-info-box__summary">' . nl2br(esc_html($settings['summary'])) . '</span>';
        }
        echo '<span class="gln-info-box__icon" aria-hidden="true"><span class="gln-info-box__icon-inner">';
        echo '<span class="gln-info-box__icon-closed">';
        \Elementor\Icons_Manager::render_icon($settings['icon_closed'] ?? [], ['aria-hidden' => 'true']);
        echo '</span><span class="gln-info-box__icon-open">';
        \Elementor\Icons_Manager::render_icon($settings['icon_open'] ?? [], ['aria-hidden' => 'true']);
        echo '</span></span></span></summary>';
        if (!empty($settings['content'])) {
            echo '<div class="gln-info-box__content">' . $this->parse_text_editor($settings['content']) . '</div>';
        }
        echo '</details>';
    }
}