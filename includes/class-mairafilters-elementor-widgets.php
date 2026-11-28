<?php
if(!defined('ABSPATH')) exit;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

class MAIRAFILTERS_Elementor_Filter_Widget extends \Elementor\Widget_Base {
    public function get_name(){return 'mairafilters_filter';}
    public function get_title(){return 'Maira Checkbox List Filter';}
    public function get_icon(){return 'maira-icon-checkboxes';}
    public function get_categories(){return ['maira-filters'];}
    public function get_keywords(){return ['checkboxes','filter','ajax','woocommerce','taxonomy','loop grid'];}
    protected function widget_filter_type(){return 'checkboxes';}
    protected function filter_options(){ $o=[]; $type=$this->widget_filter_type(); foreach(get_posts(['post_type'=>'mairafilters_filter','numberposts'=>-1,'post_status'=>'publish']) as $p){$m=MAIRAFILTERS_Plugin::instance()->get_filter($p->ID); if($m['type']===$type)$o[$p->ID]=$p->post_title.' (#'.$p->ID.')';} return $o; }
    protected function register_controls(){
        $this->start_controls_section('content',['label'=>'Content']);
        $this->add_control('filter_id',['label'=>'Select filter','type'=>Controls_Manager::SELECT2,'options'=>$this->filter_options(),'label_block'=>true]);
        $providers=MAIRAFILTERS_Plugin::instance()->provider_options();
        $this->add_control('provider',['label'=>'This filter for','type'=>Controls_Manager::SELECT,'options'=>$providers,'default'=>'mairafilters','label_block'=>true,'description'=>'Choose the Elementor/Maira Filters provider this filter should control. The target provider must have Filterable by Maira Filters enabled and use the same Maira Filters Query ID.']);
        $this->add_control('apply_type',['label'=>'Apply type','type'=>Controls_Manager::SELECT,'options'=>['ajax'=>'AJAX','page_reload'=>'Page reload','mixed'=>'Mixed'],'default'=>'ajax']);
        $this->add_control('apply_on',['label'=>'Apply on','type'=>Controls_Manager::SELECT,'options'=>['value_change'=>'Value change','button'=>'Click on apply button'],'default'=>'value_change']);
        $this->add_control('show_label',['label'=>'Show filter label','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'yes']);
        $this->add_control('target',['label'=>'Query ID','type'=>Controls_Manager::TEXT,'default'=>'shop','description'=>'Use the same unique Query ID on the filtered provider/results widget.']);
        $this->add_control('additional_providers',['label'=>'Additional Providers Enabled','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'']);
        $this->add_control('additional_query_ids',['label'=>'Additional Query IDs','type'=>Controls_Manager::TEXTAREA,'placeholder'=>'sidebar-results, mobile-results','condition'=>['additional_providers'=>'yes'],'description'=>'Comma-separated additional target Query IDs.']);
        $this->end_controls_section();

        $this->start_controls_section('additional',['label'=>'Additional Settings']);
        $this->add_control('search_enabled',['label'=>'Search Enabled','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes']);
        $this->add_control('search_placeholder',['label'=>'Search Placeholder','type'=>Controls_Manager::TEXT,'default'=>'Search options...','condition'=>['search_enabled'=>'yes']]);
        $this->add_control('more_enabled',['label'=>'More/Less Enabled','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes']);
        $this->add_control('visible_items',['label'=>'Visible Items','type'=>Controls_Manager::NUMBER,'default'=>5,'min'=>1,'max'=>50,'condition'=>['more_enabled'=>'yes']]);
        $this->add_control('more_text',['label'=>'More Text','type'=>Controls_Manager::TEXT,'default'=>'Show more','condition'=>['more_enabled'=>'yes']]);
        $this->add_control('less_text',['label'=>'Less Text','type'=>Controls_Manager::TEXT,'default'=>'Show less','condition'=>['more_enabled'=>'yes']]);
        $this->add_control('dropdown_enabled',['label'=>'Dropdown Enabled','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes']);
        $this->add_control('dropdown_label',['label'=>'Dropdown Label','type'=>Controls_Manager::TEXT,'default'=>'Filters','condition'=>['dropdown_enabled'=>'yes']]);
        $this->add_control('scroll_enabled',['label'=>'Scroll Enabled','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes']);
        $this->add_control('scroll_height',['label'=>'Scroll Height','type'=>Controls_Manager::NUMBER,'default'=>260,'min'=>100,'max'=>800,'condition'=>['scroll_enabled'=>'yes']]);
        $this->add_control('apply_button_text',['label'=>'Apply Button Text','type'=>Controls_Manager::TEXT,'default'=>'Apply Filters','condition'=>['apply_on'=>'button']]);
        $this->end_controls_section();

        $this->start_controls_section('style_items',['label'=>'Items','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('filters_position',['label'=>'Filters Position','type'=>Controls_Manager::CHOOSE,'options'=>['column'=>['title'=>'Vertical','icon'=>'eicon-editor-list-ul'],'row'=>['title'=>'Inline','icon'=>'eicon-ellipsis-h']],'default'=>'column','selectors'=>['{{WRAPPER}} .msf-options'=>'flex-direction:{{VALUE}} !important;flex-wrap:wrap']]);
        $this->add_responsive_control('horizontal_offset',['label'=>'Horizontal Offset','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>-100,'max'=>100]],'selectors'=>['{{WRAPPER}} .msf-options'=>'transform:translateX({{SIZE}}{{UNIT}})']]);
        $this->add_responsive_control('alignment',['label'=>'Alignment','type'=>Controls_Manager::CHOOSE,'options'=>['flex-start'=>['title'=>'Left','icon'=>'eicon-text-align-left'],'center'=>['title'=>'Center','icon'=>'eicon-text-align-center'],'flex-end'=>['title'=>'Right','icon'=>'eicon-text-align-right']],'selectors'=>['{{WRAPPER}} .msf-options'=>'align-items:{{VALUE}};justify-content:{{VALUE}}']]);
        $this->add_responsive_control('space_between',['label'=>'Space Between','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>0,'max'=>60]],'default'=>['size'=>10],'selectors'=>['{{WRAPPER}} .msf-options'=>'gap:{{SIZE}}{{UNIT}}']]);
        $this->add_responsive_control('children_offset',['label'=>'Children Offset Left','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>0,'max'=>80]],'default'=>['size'=>10],'selectors'=>['{{WRAPPER}} .msf-option[data-parent]:not([data-parent="0"])'=>'margin-left:{{SIZE}}{{UNIT}}','{{WRAPPER}} .msf-term-children'=>'padding-left:{{SIZE}}{{UNIT}}']]);
        $this->end_controls_section();

        $this->start_controls_section('style_item',['label'=>'Item','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_control('show_checkbox',['label'=>'Show Checkbox','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'yes','selectors'=>['{{WRAPPER}} .msf-control-ui'=>'display:{{VALUE}}'],'selectors_dictionary'=>['yes'=>'inline-grid',''=>'none']]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'item_typo','selector'=>'{{WRAPPER}} .msf-option']);
        $this->start_controls_tabs('item_states');
        foreach(['normal'=>'Normal','hover'=>'Hover','checked'=>'Checked'] as $key=>$label){$this->start_controls_tab('item_'.$key,['label'=>$label]); $sel=$key==='normal'?'{{WRAPPER}} .msf-option':($key==='hover'?'{{WRAPPER}} .msf-option:hover':'{{WRAPPER}} .msf-option:has(input:checked)'); $this->add_control('item_color_'.$key,['label'=>'Color','type'=>Controls_Manager::COLOR,'selectors'=>[$sel=>'color:{{VALUE}}']]); $this->add_control('item_bg_'.$key,['label'=>'Background Color','type'=>Controls_Manager::COLOR,'selectors'=>[$sel=>'background-color:{{VALUE}}']]); $this->end_controls_tab();}
        $this->end_controls_tabs();
        $this->add_responsive_control('item_padding',['label'=>'Padding','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-option'=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_group_control(Group_Control_Border::get_type(),['name'=>'item_border','selector'=>'{{WRAPPER}} .msf-option']);
        $this->add_responsive_control('item_radius',['label'=>'Border Radius','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-option'=>'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_group_control(Group_Control_Box_Shadow::get_type(),['name'=>'item_shadow','selector'=>'{{WRAPPER}} .msf-option']);
        $this->end_controls_section();

        $this->start_controls_section('style_checkbox',['label'=>'Checkbox','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('box_size',['label'=>'Size','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>10,'max'=>60]],'selectors'=>['{{WRAPPER}} .msf-control-ui'=>'width:{{SIZE}}{{UNIT}};height:{{SIZE}}{{UNIT}}']]);
        $this->add_responsive_control('box_gap',['label'=>'Gap','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>0,'max'=>40]],'selectors'=>['{{WRAPPER}} .msf-option'=>'column-gap:{{SIZE}}{{UNIT}}']]);
        $this->add_control('box_bg',['label'=>'Background','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-control-ui'=>'background:{{VALUE}}']]);
        $this->add_control('box_border',['label'=>'Border Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-control-ui'=>'border-color:{{VALUE}}']]);
        $this->add_control('box_hover_border',['label'=>'Hover Border Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-option:hover .msf-control-ui'=>'border-color:{{VALUE}}']]);
        $this->add_group_control(Group_Control_Box_Shadow::get_type(),['name'=>'box_hover_shadow','label'=>'Hover Box Shadow','selector'=>'{{WRAPPER}} .msf-option:hover .msf-control-ui']);
        $this->add_control('box_checked_bg',['label'=>'Checked Background','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-option input:checked + .msf-control-ui'=>'background:{{VALUE}};border-color:{{VALUE}}']]);
        $this->add_responsive_control('box_radius',['label'=>'Border Radius','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>0,'max'=>30]],'selectors'=>['{{WRAPPER}} .msf-control-ui'=>'border-radius:{{SIZE}}{{UNIT}}']]);
        $this->end_controls_section();

        $this->start_controls_section('style_icon',['label'=>'Checkbox Icon','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_control('icon_color',['label'=>'Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-checkbox-icon'=>'color:{{VALUE}}']]);
        $this->add_responsive_control('icon_size',['label'=>'Size','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>8,'max'=>40]],'selectors'=>['{{WRAPPER}} .msf-checkbox-icon'=>'font-size:{{SIZE}}{{UNIT}}']]);
        $this->end_controls_section();

        $this->start_controls_section('style_collapse',['label'=>'Collapse Icon','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_control('collapse_color',['label'=>'Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-collapse-icon, {{WRAPPER}} .msf-term-collapse-icon'=>'color:{{VALUE}}']]);
        $this->add_responsive_control('collapse_size',['label'=>'Size','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>8,'max'=>40]],'selectors'=>['{{WRAPPER}} .msf-collapse-icon, {{WRAPPER}} .msf-term-collapse-icon'=>'font-size:{{SIZE}}{{UNIT}}']]);
        $this->add_control('collapse_term_bg',['label'=>'Hierarchy Background','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-term-collapse'=>'background-color:{{VALUE}} !important']]);
        $this->add_control('collapse_term_border',['label'=>'Hierarchy Border Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-term-collapse'=>'border-color:{{VALUE}} !important;border-style:solid']]);
        $this->add_responsive_control('collapse_term_radius',['label'=>'Hierarchy Border Radius','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>0,'max'=>50]],'selectors'=>['{{WRAPPER}} .msf-term-collapse'=>'border-radius:{{SIZE}}{{UNIT}}']]);
        $this->add_control('collapse_hover_color',['label'=>'Hover Icon Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-term-collapse:hover .msf-term-collapse-icon'=>'color:{{VALUE}} !important']]);
        $this->add_control('collapse_hover_bg',['label'=>'Hover Background','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-term-collapse:hover'=>'background-color:{{VALUE}} !important']]);
        $this->add_control('collapse_hover_border',['label'=>'Hover Border Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-term-collapse:hover'=>'border-color:{{VALUE}} !important']]);
        $this->add_group_control(Group_Control_Box_Shadow::get_type(),['name'=>'collapse_hover_shadow','label'=>'Hover Box Shadow','selector'=>'{{WRAPPER}} .msf-term-collapse:hover']);
        $this->end_controls_section();

        $this->start_controls_section('style_label',['label'=>'Label','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_control('label_color',['label'=>'Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-filter-label'=>'color:{{VALUE}}']]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'label_typo','selector'=>'{{WRAPPER}} .msf-filter-label']);
        $this->add_responsive_control('label_gap',['label'=>'Bottom Spacing','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>0,'max'=>60]],'selectors'=>['{{WRAPPER}} .msf-filter-label'=>'margin-bottom:{{SIZE}}{{UNIT}}']]);
        $this->end_controls_section();

        $this->start_controls_section('style_button',['label'=>'Button','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_control('btn_text_color',['label'=>'Text Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-apply, {{WRAPPER}} .msf-more-toggle'=>'color:{{VALUE}}']]);
        $this->add_control('btn_bg',['label'=>'Background','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-apply'=>'background:{{VALUE}};border-color:{{VALUE}}']]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'btn_typo','selector'=>'{{WRAPPER}} .msf-apply, {{WRAPPER}} .msf-more-toggle']);
        $this->add_responsive_control('btn_radius',['label'=>'Border Radius','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>0,'max'=>50]],'selectors'=>['{{WRAPPER}} .msf-apply'=>'border-radius:{{SIZE}}{{UNIT}}']]);
        $this->end_controls_section();

        $this->start_controls_section('style_more_less',['label'=>'Show More / Less','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_control('more_less_color',['label'=>'Text Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-more-toggle'=>'color:{{VALUE}}']]);
        $this->add_control('more_less_hover_color',['label'=>'Hover Text Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-more-toggle:hover'=>'color:{{VALUE}}']]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'more_less_typography','selector'=>'{{WRAPPER}} .msf-more-toggle']);
        $this->end_controls_section();

        $this->start_controls_section('style_grouped',['label'=>'Grouped Filters','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_control('group_note',['type'=>Controls_Manager::RAW_HTML,'raw'=>'Parent/child taxonomy terms can be visually offset using Items → Children Offset Left.','content_classes'=>'elementor-panel-alert elementor-panel-alert-info']);
        $this->end_controls_section();
    }
    protected function render(){
        $s=$this->get_settings_for_display();
        $widget=[
            'provider'=>$s['provider']??'mairafilters','filters_position'=>$s['filters_position']??'column',
            'apply_type'=>$s['apply_type'],'apply_on'=>$s['apply_on'],'apply_button_text'=>$s['apply_button_text']??'Apply Filters',
            'search_enabled'=>($s['search_enabled']??'')==='yes','search_placeholder'=>$s['search_placeholder']??'Search options...',
            'more_enabled'=>($s['more_enabled']??'')==='yes','visible_items'=>$s['visible_items']??5,'more_text'=>$s['more_text']??'Show more','less_text'=>$s['less_text']??'Show less',
            'dropdown_enabled'=>($s['dropdown_enabled']??'')==='yes','dropdown_label'=>$s['dropdown_label']??'Filters','scroll_enabled'=>($s['scroll_enabled']??'')==='yes','scroll_height'=>$s['scroll_height']??260
        ];
        echo wp_kses( MAIRAFILTERS_Plugin::instance()->render_filter(absint($s['filter_id']),sanitize_html_class($s['target']),$s['show_label']==='yes',$widget), MAIRAFILTERS_Plugin::frontend_allowed_html() );
    }
}


class MAIRAFILTERS_Elementor_Radio_Widget extends \Elementor\Widget_Base {
    public function get_name(){return 'mairafilters_radio_filter';}
    public function get_title(){return 'Maira Radio Filter';}
    public function get_icon(){return 'maira-icon-radio';}
    public function get_categories(){return ['maira-filters'];}
    public function get_keywords(){return ['radio','filter','ajax','woocommerce','taxonomy','loop grid','mq'];}
    protected function widget_filter_type(){return 'radio';}
    protected function filter_options(){ $o=[]; $type=$this->widget_filter_type(); foreach(get_posts(['post_type'=>'mairafilters_filter','numberposts'=>-1,'post_status'=>'publish']) as $p){$m=MAIRAFILTERS_Plugin::instance()->get_filter($p->ID); if($m['type']===$type)$o[$p->ID]=$p->post_title.' (#'.$p->ID.')';} return $o; }
    protected function register_controls(){
        $this->start_controls_section('content',['label'=>'Content']);
        $this->add_control('filter_id',['label'=>'Select filter','type'=>Controls_Manager::SELECT2,'options'=>$this->filter_options(),'label_block'=>true]);
        $providers=MAIRAFILTERS_Plugin::instance()->provider_options();
        $this->add_control('provider',['label'=>'This filter for','type'=>Controls_Manager::SELECT,'options'=>$providers,'default'=>'mairafilters','label_block'=>true,'description'=>'Choose the Elementor/Maira Filters provider this filter should control. The target provider must have Filterable by Maira Filters enabled and use the same Maira Filters Query ID.']);
        $this->add_control('apply_type',['label'=>'Apply type','type'=>Controls_Manager::SELECT,'options'=>['ajax'=>'AJAX','page_reload'=>'Page reload','mixed'=>'Mixed'],'default'=>'ajax']);
        $this->add_control('apply_on',['label'=>'Apply on','type'=>Controls_Manager::SELECT,'options'=>['value_change'=>'Value change','button'=>'Click on apply button'],'default'=>'value_change']);
        $this->add_control('show_label',['label'=>'Show filter label','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'yes']);
        $this->add_control('target',['label'=>'Query ID','type'=>Controls_Manager::TEXT,'default'=>'shop','description'=>'Use the same unique Query ID on the filtered provider/results widget.']);
        $this->add_control('additional_providers',['label'=>'Additional Providers Enabled','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'']);
        $this->add_control('additional_query_ids',['label'=>'Additional Query IDs','type'=>Controls_Manager::TEXTAREA,'placeholder'=>'sidebar-results, mobile-results','condition'=>['additional_providers'=>'yes'],'description'=>'Comma-separated additional target Query IDs.']);
        $this->end_controls_section();

        $this->start_controls_section('additional',['label'=>'Additional Settings']);
        $this->add_control('search_enabled',['label'=>'Search Enabled','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes']);
        $this->add_control('search_placeholder',['label'=>'Search Placeholder','type'=>Controls_Manager::TEXT,'default'=>'Search options...','condition'=>['search_enabled'=>'yes']]);
        $this->add_control('more_enabled',['label'=>'More/Less Enabled','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes']);
        $this->add_control('visible_items',['label'=>'Visible Items','type'=>Controls_Manager::NUMBER,'default'=>5,'min'=>1,'max'=>50,'condition'=>['more_enabled'=>'yes']]);
        $this->add_control('more_text',['label'=>'More Text','type'=>Controls_Manager::TEXT,'default'=>'Show more','condition'=>['more_enabled'=>'yes']]);
        $this->add_control('less_text',['label'=>'Less Text','type'=>Controls_Manager::TEXT,'default'=>'Show less','condition'=>['more_enabled'=>'yes']]);
        $this->add_control('dropdown_enabled',['label'=>'Dropdown Enabled','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes']);
        $this->add_control('dropdown_label',['label'=>'Dropdown Label','type'=>Controls_Manager::TEXT,'default'=>'Filters','condition'=>['dropdown_enabled'=>'yes']]);
        $this->add_control('scroll_enabled',['label'=>'Scroll Enabled','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes']);
        $this->add_control('scroll_height',['label'=>'Scroll Height','type'=>Controls_Manager::NUMBER,'default'=>260,'min'=>100,'max'=>800,'condition'=>['scroll_enabled'=>'yes']]);
        $this->add_control('apply_button_text',['label'=>'Apply Button Text','type'=>Controls_Manager::TEXT,'default'=>'Apply Filters','condition'=>['apply_on'=>'button']]);
        $this->end_controls_section();

        $this->start_controls_section('style_items',['label'=>'Items','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('filters_position',['label'=>'Filters Position','type'=>Controls_Manager::CHOOSE,'options'=>['column'=>['title'=>'Vertical','icon'=>'eicon-editor-list-ul'],'row'=>['title'=>'Inline','icon'=>'eicon-ellipsis-h']],'default'=>'column','selectors'=>['{{WRAPPER}} .msf-options'=>'flex-direction:{{VALUE}} !important;flex-wrap:wrap']]);
        $this->add_responsive_control('horizontal_offset',['label'=>'Horizontal Offset','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>-100,'max'=>100]],'selectors'=>['{{WRAPPER}} .msf-options'=>'transform:translateX({{SIZE}}{{UNIT}})']]);
        $this->add_responsive_control('alignment',['label'=>'Alignment','type'=>Controls_Manager::CHOOSE,'options'=>['flex-start'=>['title'=>'Left','icon'=>'eicon-text-align-left'],'center'=>['title'=>'Center','icon'=>'eicon-text-align-center'],'flex-end'=>['title'=>'Right','icon'=>'eicon-text-align-right']],'selectors'=>['{{WRAPPER}} .msf-options'=>'align-items:{{VALUE}};justify-content:{{VALUE}}']]);
        $this->add_responsive_control('space_between',['label'=>'Space Between','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>0,'max'=>60]],'default'=>['size'=>10],'selectors'=>['{{WRAPPER}} .msf-options'=>'gap:{{SIZE}}{{UNIT}}']]);
        $this->add_responsive_control('children_offset',['label'=>'Children Offset Left','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>0,'max'=>80]],'default'=>['size'=>10],'selectors'=>['{{WRAPPER}} .msf-option[data-parent]:not([data-parent="0"])'=>'margin-left:{{SIZE}}{{UNIT}}','{{WRAPPER}} .msf-term-children'=>'padding-left:{{SIZE}}{{UNIT}}']]);
        $this->end_controls_section();

        $this->start_controls_section('style_item',['label'=>'Item','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_control('show_checkbox',['label'=>'Show Radio','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'yes','selectors'=>['{{WRAPPER}} .msf-control-ui'=>'display:{{VALUE}}'],'selectors_dictionary'=>['yes'=>'inline-grid',''=>'none']]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'item_typo','selector'=>'{{WRAPPER}} .msf-option']);
        $this->start_controls_tabs('item_states');
        foreach(['normal'=>'Normal','hover'=>'Hover','checked'=>'Checked'] as $key=>$label){$this->start_controls_tab('item_'.$key,['label'=>$label]); $sel=$key==='normal'?'{{WRAPPER}} .msf-option':($key==='hover'?'{{WRAPPER}} .msf-option:hover':'{{WRAPPER}} .msf-option:has(input:checked)'); $this->add_control('item_color_'.$key,['label'=>'Color','type'=>Controls_Manager::COLOR,'selectors'=>[$sel=>'color:{{VALUE}}']]); $this->add_control('item_bg_'.$key,['label'=>'Background Color','type'=>Controls_Manager::COLOR,'selectors'=>[$sel=>'background-color:{{VALUE}}']]); $this->end_controls_tab();}
        $this->end_controls_tabs();
        $this->add_responsive_control('item_padding',['label'=>'Padding','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-option'=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_group_control(Group_Control_Border::get_type(),['name'=>'item_border','selector'=>'{{WRAPPER}} .msf-option']);
        $this->add_responsive_control('item_radius',['label'=>'Border Radius','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-option'=>'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_group_control(Group_Control_Box_Shadow::get_type(),['name'=>'item_shadow','selector'=>'{{WRAPPER}} .msf-option']);
        $this->end_controls_section();

        $this->start_controls_section('style_checkbox',['label'=>'Radio','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('box_size',['label'=>'Size','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>10,'max'=>60]],'selectors'=>['{{WRAPPER}} .msf-control-ui'=>'width:{{SIZE}}{{UNIT}};height:{{SIZE}}{{UNIT}}']]);
        $this->add_responsive_control('radio_vertical_offset',['label'=>'Vertical Offset','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>-40,'max'=>40]],'selectors'=>['{{WRAPPER}} .msf-type-radio .msf-control-ui'=>'--msf-radio-y:{{SIZE}}{{UNIT}}']]);
        $this->add_responsive_control('radio_horizontal_offset',['label'=>'Horizontal Offset','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>-40,'max'=>40]],'default'=>['size'=>0],'selectors'=>['{{WRAPPER}} .msf-type-radio .msf-control-ui'=>'--msf-radio-x:{{SIZE}}{{UNIT}}']]);
        $this->add_responsive_control('box_gap',['label'=>'Gap','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>0,'max'=>40]],'selectors'=>['{{WRAPPER}} .msf-option'=>'column-gap:{{SIZE}}{{UNIT}}']]);
        $this->add_control('box_bg',['label'=>'Background','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-control-ui'=>'background:{{VALUE}}']]);
        $this->add_control('box_border',['label'=>'Border Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-control-ui'=>'border-color:{{VALUE}}']]);
        $this->add_control('box_hover_border',['label'=>'Hover Border Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-option:hover .msf-control-ui'=>'border-color:{{VALUE}}']]);
        $this->add_group_control(Group_Control_Box_Shadow::get_type(),['name'=>'radio_hover_shadow','label'=>'Hover Box Shadow','selector'=>'{{WRAPPER}} .msf-option:hover .msf-control-ui']);
        $this->add_control('box_checked_bg',['label'=>'Checked Background','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-option input:checked + .msf-control-ui'=>'background:{{VALUE}};border-color:{{VALUE}}']]);
        $this->add_group_control(Group_Control_Box_Shadow::get_type(),['name'=>'radio_shadow','selector'=>'{{WRAPPER}} .msf-type-radio .msf-control-ui']);
        $this->add_responsive_control('box_radius',['label'=>'Border Radius','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>0,'max'=>30]],'selectors'=>['{{WRAPPER}} .msf-control-ui'=>'border-radius:{{SIZE}}{{UNIT}}']]);
        $this->end_controls_section();

        $this->start_controls_section('style_icon',['label'=>'Radio Icon','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_control('icon_color',['label'=>'Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-type-radio .msf-control-ui:after'=>'color:{{VALUE}}']]);
        $this->add_responsive_control('icon_size',['label'=>'Size','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>8,'max'=>40]],'selectors'=>['{{WRAPPER}} .msf-type-radio .msf-control-ui:after'=>'width:{{SIZE}}{{UNIT}};height:{{SIZE}}{{UNIT}}']]);
        $this->end_controls_section();

        $this->start_controls_section('style_collapse',['label'=>'Collapse Icon','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_control('collapse_color',['label'=>'Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-term-collapse-icon'=>'color:{{VALUE}}']]);
        $this->add_responsive_control('collapse_size',['label'=>'Size','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>8,'max'=>40]],'selectors'=>['{{WRAPPER}} .msf-term-collapse-icon'=>'font-size:{{SIZE}}{{UNIT}}']]);
        $this->add_control('collapse_bg',['label'=>'Background Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-term-collapse'=>'background:{{VALUE}}']]);
        $this->add_group_control(Group_Control_Border::get_type(),['name'=>'collapse_border','selector'=>'{{WRAPPER}} .msf-term-collapse']);
        $this->add_responsive_control('collapse_radius',['label'=>'Border Radius','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-term-collapse'=>'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('collapse_padding',['label'=>'Padding','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-term-collapse'=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('collapse_margin',['label'=>'Margin','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-term-collapse'=>'margin:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->end_controls_section();

        $this->start_controls_section('style_label',['label'=>'Label','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_control('label_color',['label'=>'Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-filter-label'=>'color:{{VALUE}}']]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'label_typo','selector'=>'{{WRAPPER}} .msf-filter-label']);
        $this->add_responsive_control('label_gap',['label'=>'Bottom Spacing','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>0,'max'=>60]],'selectors'=>['{{WRAPPER}} .msf-filter-label'=>'margin-bottom:{{SIZE}}{{UNIT}}']]);
        $this->add_group_control(Group_Control_Border::get_type(),['name'=>'radio_label_border','selector'=>'{{WRAPPER}} .msf-filter-label']);
        $this->add_responsive_control('radio_label_radius',['label'=>'Border Radius','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-filter-label'=>'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('radio_label_padding',['label'=>'Padding','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-filter-label'=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('radio_label_margin',['label'=>'Margin','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-filter-label'=>'margin:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('radio_label_align',['label'=>'Alignment','type'=>Controls_Manager::CHOOSE,'options'=>['left'=>['title'=>'Left','icon'=>'eicon-text-align-left'],'center'=>['title'=>'Center','icon'=>'eicon-text-align-center'],'right'=>['title'=>'Right','icon'=>'eicon-text-align-right']],'selectors'=>['{{WRAPPER}} .msf-filter-label'=>'text-align:{{VALUE}}']]);
        $this->end_controls_section();

        $this->start_controls_section('style_button',['label'=>'Button','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_control('btn_text_color',['label'=>'Text Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-apply, {{WRAPPER}} .msf-more-toggle'=>'color:{{VALUE}}']]);
        $this->add_control('btn_bg',['label'=>'Background','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-apply'=>'background:{{VALUE}};border-color:{{VALUE}}']]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'btn_typo','selector'=>'{{WRAPPER}} .msf-apply, {{WRAPPER}} .msf-more-toggle']);
        $this->add_responsive_control('btn_radius',['label'=>'Border Radius','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>0,'max'=>50]],'selectors'=>['{{WRAPPER}} .msf-apply'=>'border-radius:{{SIZE}}{{UNIT}}']]);
        $this->add_group_control(Group_Control_Border::get_type(),['name'=>'radio_btn_border','selector'=>'{{WRAPPER}} .msf-apply']);
        $this->add_group_control(Group_Control_Box_Shadow::get_type(),['name'=>'radio_btn_shadow','selector'=>'{{WRAPPER}} .msf-apply']);
        $this->add_responsive_control('radio_btn_padding',['label'=>'Padding','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-apply'=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('radio_btn_margin',['label'=>'Margin','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-apply'=>'margin:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->end_controls_section();

        $this->start_controls_section('style_more_less',['label'=>'Show More / Less','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_control('more_less_color',['label'=>'Text Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-more-toggle'=>'color:{{VALUE}}']]);
        $this->add_control('more_less_hover_color',['label'=>'Hover Text Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-more-toggle:hover'=>'color:{{VALUE}}']]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'more_less_typography','selector'=>'{{WRAPPER}} .msf-more-toggle']);
        $this->end_controls_section();

        $this->start_controls_section('style_grouped',['label'=>'Grouped Filters','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('group_vertical_space',['label'=>'Vertical Space Between','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>0,'max'=>80]],'default'=>['size'=>10],'selectors'=>['{{WRAPPER}} .msf-term-group'=>'margin-bottom:{{SIZE}}{{UNIT}}']]);
        $this->end_controls_section();
    }
    protected function render(){
        $s=$this->get_settings_for_display();
        $widget=[
            'provider'=>$s['provider']??'mairafilters','filters_position'=>$s['filters_position']??'column',
            'apply_type'=>$s['apply_type'],'apply_on'=>$s['apply_on'],'apply_button_text'=>$s['apply_button_text']??'Apply Filters',
            'search_enabled'=>($s['search_enabled']??'')==='yes','search_placeholder'=>$s['search_placeholder']??'Search options...',
            'more_enabled'=>($s['more_enabled']??'')==='yes','visible_items'=>$s['visible_items']??5,'more_text'=>$s['more_text']??'Show more','less_text'=>$s['less_text']??'Show less',
            'dropdown_enabled'=>($s['dropdown_enabled']??'')==='yes','dropdown_label'=>$s['dropdown_label']??'Filters','scroll_enabled'=>($s['scroll_enabled']??'')==='yes','scroll_height'=>$s['scroll_height']??260
        ];
        echo wp_kses( MAIRAFILTERS_Plugin::instance()->render_filter(absint($s['filter_id']),sanitize_html_class($s['target']),$s['show_label']==='yes',$widget), MAIRAFILTERS_Plugin::frontend_allowed_html() );
    }
}


class MAIRAFILTERS_Elementor_Select_Widget extends \Elementor\Widget_Base {
    public function get_name(){return 'mairafilters_select_filter';}
    public function get_title(){return 'Maira Select Filter';}
    public function get_icon(){return 'maira-icon-select';}
    public function get_categories(){return ['maira-filters'];}
    public function get_keywords(){return ['select','dropdown','filter','ajax','taxonomy','loop grid','mq'];}
    private function filter_options(){
        $o=[];
        foreach(get_posts(['post_type'=>'mairafilters_filter','numberposts'=>-1,'post_status'=>'publish']) as $p){
            $m=MAIRAFILTERS_Plugin::instance()->get_filter($p->ID);
            if($m['type']==='select') $o[$p->ID]=$p->post_title.' (#'.$p->ID.')';
        }
        return $o;
    }
    private function providers(){ return [
        'mairafilters'=>'Maira Filters Results Grid','elementor_loop'=>'Elementor Pro Loop Grid','elementor_posts'=>'Elementor Pro Posts',
        'elementor_portfolio'=>'Elementor Pro Portfolio','elementor_products'=>'Elementor Pro Products',
        'elementor_archive'=>'Elementor Pro Archive','elementor_archive_products'=>'Elementor Pro Archive Products'
    ]; }
    protected function register_controls(){
        $this->start_controls_section('content',['label'=>'Content']);
        $this->add_control('filter_id',['label'=>'Select filter','type'=>Controls_Manager::SELECT2,'options'=>$this->filter_options(),'label_block'=>true]);
        $this->add_control('provider',['label'=>'This filter for','type'=>Controls_Manager::SELECT,'options'=>$this->providers(),'default'=>'mairafilters','label_block'=>true]);
        $this->add_control('apply_type',['label'=>'Apply type','type'=>Controls_Manager::SELECT,'options'=>['ajax'=>'AJAX','page_reload'=>'Page reload','mixed'=>'Mixed'],'default'=>'ajax']);
        $this->add_control('apply_on',['label'=>'Apply on','type'=>Controls_Manager::SELECT,'options'=>['value_change'=>'Value change','button'=>'Click on apply button'],'default'=>'value_change']);
        $this->add_control('show_label',['label'=>'Show filter label','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'']);
        $this->add_control('target',['label'=>'Query ID','type'=>Controls_Manager::TEXT,'default'=>'shop','description'=>'Use the same Query ID on the provider you want this Select filter to control.']);
        $this->add_control('additional_providers',['label'=>'Additional Providers Enabled','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'']);
        $this->add_control('additional_query_ids',['label'=>'Additional Query IDs','type'=>Controls_Manager::TEXTAREA,'condition'=>['additional_providers'=>'yes'],'placeholder'=>'sidebar-results, mobile-results']);
        $this->add_control('apply_button_text',['label'=>'Apply Button Text','type'=>Controls_Manager::TEXT,'default'=>'Apply Filters','condition'=>['apply_on'=>'button']]);
        $this->end_controls_section();

        $this->start_controls_section('style_select',['label'=>'Select','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'select_typography','selector'=>'{{WRAPPER}} .msf-select']);
        $this->add_control('select_color',['label'=>'Text Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-select'=>'color:{{VALUE}}']]);
        $this->add_control('select_bg',['label'=>'Background Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-select'=>'background-color:{{VALUE}}']]);
        $this->add_group_control(Group_Control_Border::get_type(),['name'=>'select_border','selector'=>'{{WRAPPER}} .msf-select']);
        $this->add_responsive_control('select_radius',['label'=>'Border Radius','type'=>Controls_Manager::DIMENSIONS,'size_units'=>['px','%'],'selectors'=>['{{WRAPPER}} .msf-select'=>'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_group_control(Group_Control_Box_Shadow::get_type(),['name'=>'select_shadow','selector'=>'{{WRAPPER}} .msf-select']);
        $this->add_responsive_control('select_padding',['label'=>'Padding','type'=>Controls_Manager::DIMENSIONS,'size_units'=>['px','em','%'],'default'=>['top'=>15,'right'=>15,'bottom'=>15,'left'=>15,'unit'=>'px','isLinked'=>true],'selectors'=>['{{WRAPPER}} .msf-select'=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('select_align',['label'=>'Alignment','type'=>Controls_Manager::CHOOSE,'options'=>['left'=>['title'=>'Left','icon'=>'eicon-text-align-left'],'center'=>['title'=>'Center','icon'=>'eicon-text-align-center'],'right'=>['title'=>'Right','icon'=>'eicon-text-align-right']],'selectors'=>['{{WRAPPER}} .msf-select'=>'text-align:{{VALUE}}']]);
        $this->add_control('reset_appearance',['label'=>'Reset Field Appearance','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes','selectors'=>['{{WRAPPER}} .msf-select'=>'appearance:{{VALUE}};-webkit-appearance:{{VALUE}}'],'selectors_dictionary'=>['yes'=>'none',''=>'auto'],'description'=>'Reset native select appearance so its visual style is consistent across supported browsers.']);
        $this->end_controls_section();

        $this->start_controls_section('style_label',['label'=>'Label','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('label_position',['label'=>'Label Position','type'=>Controls_Manager::CHOOSE,'options'=>['column'=>['title'=>'Above','icon'=>'eicon-editor-list-ul'],'row'=>['title'=>'Inline','icon'=>'eicon-ellipsis-h']],'default'=>'column','selectors'=>['{{WRAPPER}} .msf-filter'=>'display:flex;flex-direction:{{VALUE}};gap:10px','{{WRAPPER}} .msf-filter-label'=>'margin-bottom:0']]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'label_typography','selector'=>'{{WRAPPER}} .msf-filter-label, {{WRAPPER}} .msf-select-level-label']);
        $this->add_control('label_color',['label'=>'Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-filter-label, {{WRAPPER}} .msf-select-level-label'=>'color:{{VALUE}}']]);
        $this->add_group_control(Group_Control_Border::get_type(),['name'=>'label_border','selector'=>'{{WRAPPER}} .msf-filter-label']);
        $this->add_responsive_control('label_radius',['label'=>'Border Radius','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-filter-label'=>'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('label_padding',['label'=>'Padding','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-filter-label'=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('label_margin',['label'=>'Margin','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-filter-label'=>'margin:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('label_align',['label'=>'Alignment','type'=>Controls_Manager::CHOOSE,'options'=>['left'=>['title'=>'Left','icon'=>'eicon-text-align-left'],'center'=>['title'=>'Center','icon'=>'eicon-text-align-center'],'right'=>['title'=>'Right','icon'=>'eicon-text-align-right']],'selectors'=>['{{WRAPPER}} .msf-filter-label, {{WRAPPER}} .msf-select-level-label'=>'text-align:{{VALUE}}']]);
        $this->end_controls_section();

        $this->start_controls_section('style_button',['label'=>'Button','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'button_typography','selector'=>'{{WRAPPER}} .msf-apply']);
        $this->add_control('button_color',['label'=>'Text Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-apply'=>'color:{{VALUE}}']]);
        $this->add_control('button_bg',['label'=>'Background Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-apply'=>'background-color:{{VALUE}}']]);
        $this->add_group_control(Group_Control_Border::get_type(),['name'=>'button_border','selector'=>'{{WRAPPER}} .msf-apply']);
        $this->add_responsive_control('button_radius',['label'=>'Border Radius','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-apply'=>'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('button_padding',['label'=>'Padding','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-apply'=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->end_controls_section();

        $this->start_controls_section('style_grouped',['label'=>'Grouped Filters','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('hierarchy_gap',['label'=>'Hierarchy Gap','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>0,'max'=>60]],'selectors'=>['{{WRAPPER}} .msf-select-hierarchy'=>'gap:{{SIZE}}{{UNIT}}']]);
        $this->end_controls_section();
    }
    protected function render(){
        $s=$this->get_settings_for_display();
        $widget=['provider'=>$s['provider']??'mairafilters','apply_type'=>$s['apply_type']??'ajax','apply_on'=>$s['apply_on']??'value_change','apply_button_text'=>$s['apply_button_text']??'Apply Filters'];
        echo wp_kses( MAIRAFILTERS_Plugin::instance()->render_filter(absint($s['filter_id']),sanitize_html_class($s['target']??'shop'),($s['show_label']??'')==='yes',$widget), MAIRAFILTERS_Plugin::frontend_allowed_html() );
    }
}

class MAIRAFILTERS_Elementor_Check_Range_Widget extends MAIRAFILTERS_Elementor_Filter_Widget {
    public function get_icon(){return 'maira-icon-check-range';}
    public function get_name(){return 'mairafilters_check_range';}
    public function get_title(){return 'Maira Check Range Filter';}
    public function get_keywords(){return ['check range','price buckets','numeric filter','woocommerce','range checkbox'];}
    protected function widget_filter_type(){return 'check_range';}
    protected function register_controls(){
        parent::register_controls();
        // The check-range widget uses the same item/checkbox styling system but does not need hierarchy-specific controls.
        $this->remove_control('children_offset');
        $this->remove_control('style_collapse');
        $this->remove_control('style_grouped');
        $this->start_controls_section('style_grouped',['label'=>'Grouped Filters','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('group_vertical_gap',['label'=>'Vertical Space Between','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>0,'max'=>80]],'default'=>['size'=>10],'selectors'=>['{{WRAPPER}} .msf-options'=>'row-gap:{{SIZE}}{{UNIT}}']]);
        $this->end_controls_section();
    }
}

class MAIRAFILTERS_Elementor_Range_Widget extends \Elementor\Widget_Base {
    public function get_name(){return 'mairafilters_range';}
    public function get_title(){return 'Maira Range Filter';}
    public function get_icon(){return 'maira-icon-range';}
    public function get_categories(){return ['maira-filters'];}
    private function filter_options(){ $o=[]; foreach(get_posts(['post_type'=>'mairafilters_filter','numberposts'=>-1,'post_status'=>'publish']) as $p){$m=MAIRAFILTERS_Plugin::instance()->get_filter($p->ID); if($m['type']==='range')$o[$p->ID]=$p->post_title.' (#'.$p->ID.')';} return $o; }
    private function providers(){ return ['mairafilters'=>'Maira Filters Results Grid','elementor_loop'=>'Elementor Pro Loop Grid','elementor_posts'=>'Elementor Pro Posts','elementor_portfolio'=>'Elementor Pro Portfolio','elementor_products'=>'Elementor Pro Products','elementor_archive'=>'Elementor Pro Archive','elementor_archive_products'=>'Elementor Pro Archive Products']; }
    protected function register_controls(){
        $this->start_controls_section('content',['label'=>'Content']);
        $this->add_control('filter_id',['label'=>'Select filter','type'=>Controls_Manager::SELECT2,'options'=>$this->filter_options(),'label_block'=>true]);
        $this->add_control('provider',['label'=>'This filter for','type'=>Controls_Manager::SELECT,'options'=>$this->providers(),'default'=>'mairafilters','label_block'=>true]);
        $this->add_control('apply_type',['label'=>'Apply type','type'=>Controls_Manager::SELECT,'options'=>['ajax'=>'AJAX','page_reload'=>'Page reload','mixed'=>'Mixed'],'default'=>'ajax']);
        $this->add_control('apply_on',['label'=>'Apply on','type'=>Controls_Manager::SELECT,'options'=>['value_change'=>'Value change','button'=>'Click on apply button'],'default'=>'value_change']);
        $this->add_control('show_label',['label'=>'Show filter label','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes']);
        $this->add_control('target',['label'=>'Query ID','type'=>Controls_Manager::TEXT,'default'=>'shop']);
        $this->add_control('additional_providers',['label'=>'Additional Providers Enabled','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes']);
        $this->add_control('additional_query_ids',['label'=>'Additional Query IDs','type'=>Controls_Manager::TEXTAREA,'condition'=>['additional_providers'=>'yes']]);
        $this->add_control('apply_button_text',['label'=>'Apply Button Text','type'=>Controls_Manager::TEXT,'default'=>'Apply Filters','condition'=>['apply_on'=>'button']]);
        $this->end_controls_section();

        $this->start_controls_section('style_slider',['label'=>'Slider','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('stroke',['label'=>'Stroke','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>1,'max'=>20]],'default'=>['size'=>4],'selectors'=>['{{WRAPPER}} .msf-range-track, {{WRAPPER}} .msf-range-fill'=>'height:{{SIZE}}{{UNIT}};top:calc((24px - {{SIZE}}{{UNIT}})/2)']]);
        $this->start_controls_tabs('slider_states');
        $this->start_controls_tab('slider_default',['label'=>'Default']);
        $this->add_control('track_color',['label'=>'Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-range-track'=>'background:{{VALUE}}']]);
        $this->end_controls_tab();
        $this->start_controls_tab('slider_range',['label'=>'Range']);
        $this->add_control('range_color',['label'=>'Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-range-fill'=>'background:{{VALUE}}']]);
        $this->end_controls_tab();
        $this->end_controls_tabs();
        $this->add_responsive_control('track_radius',['label'=>'Border Radius','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-range-track, {{WRAPPER}} .msf-range-fill'=>'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_control('range_points_heading',['label'=>'Range Points','type'=>Controls_Manager::HEADING,'separator'=>'before']);
        $this->add_responsive_control('point_width',['label'=>'Points Width','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>8,'max'=>50]],'default'=>['size'=>16],'selectors'=>['{{WRAPPER}} .msf-dual-range input[type=range]::-webkit-slider-thumb'=>'width:{{SIZE}}{{UNIT}}','{{WRAPPER}} .msf-dual-range input[type=range]::-moz-range-thumb'=>'width:{{SIZE}}{{UNIT}}']]);
        $this->add_responsive_control('point_height',['label'=>'Points Height','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>8,'max'=>50]],'default'=>['size'=>16],'selectors'=>['{{WRAPPER}} .msf-dual-range input[type=range]::-webkit-slider-thumb'=>'height:{{SIZE}}{{UNIT}}','{{WRAPPER}} .msf-dual-range input[type=range]::-moz-range-thumb'=>'height:{{SIZE}}{{UNIT}}']]);
        $this->add_control('point_bg',['label'=>'Background Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-dual-range input[type=range]::-webkit-slider-thumb'=>'background:{{VALUE}}','{{WRAPPER}} .msf-dual-range input[type=range]::-moz-range-thumb'=>'background:{{VALUE}}']]);
        $this->end_controls_section();

        $this->start_controls_section('style_values',['label'=>'Values','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'values_typography','selector'=>'{{WRAPPER}} .msf-range-values']);
        $this->add_control('values_color',['label'=>'Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-range-values'=>'color:{{VALUE}}']]);
        $this->end_controls_section();

        $this->start_controls_section('style_inputs',['label'=>'Inputs','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('inputs_width',['label'=>'Container Width','type'=>Controls_Manager::SLIDER,'size_units'=>['px','%'],'range'=>['px'=>['min'=>80,'max'=>1200],'%'=>['min'=>10,'max'=>100]],'selectors'=>['{{WRAPPER}} .msf-range-inputs'=>'width:{{SIZE}}{{UNIT}}']]);
        $this->add_responsive_control('inputs_offset',['label'=>'Inputs Offset','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>-100,'max'=>150]],'selectors'=>['{{WRAPPER}} .msf-range-inputs'=>'transform:translateY({{SIZE}}{{UNIT}})']]);
        $this->add_responsive_control('inputs_margin',['label'=>'Margin','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-range-inputs'=>'margin:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'input_typography','selector'=>'{{WRAPPER}} .msf-range-inputs input']);
        $this->add_control('input_color',['label'=>'Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-range-inputs input'=>'color:{{VALUE}}']]);
        $this->add_control('input_bg',['label'=>'Background Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-range-input-shell'=>'background:{{VALUE}}']]);
        $this->add_group_control(Group_Control_Border::get_type(),['name'=>'input_border','selector'=>'{{WRAPPER}} .msf-range-input-shell']);
        $this->add_responsive_control('input_radius',['label'=>'Border Radius','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-range-input-shell'=>'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_group_control(Group_Control_Box_Shadow::get_type(),['name'=>'input_shadow','selector'=>'{{WRAPPER}} .msf-range-input-shell']);
        $this->add_responsive_control('input_padding',['label'=>'Padding','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-range-input-shell'=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'affix_typography','selector'=>'{{WRAPPER}} .msf-range-input-prefix, {{WRAPPER}} .msf-range-input-suffix']);
        $this->add_control('affix_color',['label'=>'Prefix/Suffix Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-range-input-prefix, {{WRAPPER}} .msf-range-input-suffix'=>'color:{{VALUE}}']]);
        $this->end_controls_section();

        $this->start_controls_section('style_label',['label'=>'Label','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'label_typography','selector'=>'{{WRAPPER}} .msf-filter-label']);
        $this->add_control('label_color',['label'=>'Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-filter-label'=>'color:{{VALUE}}']]);
        $this->end_controls_section();
        $this->start_controls_section('style_button',['label'=>'Button','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'button_typography','selector'=>'{{WRAPPER}} .msf-apply']);
        $this->add_control('button_bg',['label'=>'Background Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-apply'=>'background:{{VALUE}}']]);
        $this->end_controls_section();
        $this->start_controls_section('style_grouped',['label'=>'Grouped Filters','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('group_width',['label'=>'Width','type'=>Controls_Manager::SLIDER,'size_units'=>['%','px'],'range'=>['%'=>['min'=>10,'max'=>100],'px'=>['min'=>100,'max'=>1600]],'default'=>['size'=>100,'unit'=>'%'],'selectors'=>['{{WRAPPER}} .msf-range-wrap'=>'width:{{SIZE}}{{UNIT}}']]);
        $this->add_responsive_control('group_gap',['label'=>'Vertical Space Between','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>0,'max'=>80]],'selectors'=>['{{WRAPPER}} .msf-range-wrap'=>'gap:{{SIZE}}{{UNIT}}']]);
        $this->end_controls_section();
    }
    protected function render(){ $s=$this->get_settings_for_display(); $widget=['provider'=>$s['provider']??'mairafilters','apply_type'=>$s['apply_type']??'ajax','apply_on'=>$s['apply_on']??'value_change','apply_button_text'=>$s['apply_button_text']??'Apply Filters']; echo wp_kses( MAIRAFILTERS_Plugin::instance()->render_filter(absint($s['filter_id']),sanitize_html_class($s['target']??'shop'),($s['show_label']??'')==='yes',$widget), MAIRAFILTERS_Plugin::frontend_allowed_html() ); }
}

class MAIRAFILTERS_Elementor_Date_Range_Widget extends \Elementor\Widget_Base {
    public function get_name(){return 'mairafilters_date_range';}
    public function get_title(){return 'Maira Date Range Filter';}
    public function get_icon(){return 'maira-icon-date-range';}
    public function get_categories(){return ['maira-filters'];}
    private function filter_options(){ $o=[]; foreach(get_posts(['post_type'=>'mairafilters_filter','numberposts'=>-1,'post_status'=>'publish']) as $p){$m=MAIRAFILTERS_Plugin::instance()->get_filter($p->ID); if($m['type']==='date_range')$o[$p->ID]=$p->post_title.' (#'.$p->ID.')';} return $o; }
    private function providers(){ return ['mairafilters'=>'Maira Filters Results Grid','elementor_loop'=>'Elementor Pro Loop Grid','elementor_posts'=>'Elementor Pro Posts','elementor_portfolio'=>'Elementor Pro Portfolio','elementor_products'=>'Elementor Pro Products','elementor_archive'=>'Elementor Pro Archive','elementor_archive_products'=>'Elementor Pro Archive Products']; }
    protected function register_controls(){
        $this->start_controls_section('content',['label'=>'Content']);
        $this->add_control('filter_id',['label'=>'Select filter','type'=>Controls_Manager::SELECT2,'options'=>$this->filter_options(),'label_block'=>true]);
        $this->add_control('provider',['label'=>'This filter for','type'=>Controls_Manager::SELECT,'options'=>$this->providers(),'default'=>'elementor_loop']);
        $this->add_control('apply_type',['label'=>'Apply type','type'=>Controls_Manager::SELECT,'options'=>['ajax'=>'AJAX','page_reload'=>'Page reload','mixed'=>'Mixed'],'default'=>'ajax']);
        $this->add_control('hide_apply_button',['label'=>'Hide apply button','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'yes']);
        $this->add_control('show_label',['label'=>'Show filter label','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'']);
        $this->add_control('target',['label'=>'Query ID','type'=>Controls_Manager::TEXT,'default'=>'shop']);
        $this->add_control('additional_providers',['label'=>'Additional Providers Enabled','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'']);
        $this->end_controls_section();
        $this->start_controls_section('style_content',['label'=>'Content','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('position',['label'=>'Position','type'=>Controls_Manager::CHOOSE,'options'=>['column'=>['title'=>'Stacked','icon'=>'eicon-editor-list-ul'],'row'=>['title'=>'Inline','icon'=>'eicon-ellipsis-h']],'default'=>'row','selectors'=>['{{WRAPPER}} .msf-date-range'=>'flex-direction:{{VALUE}}']]);
        $this->add_responsive_control('inputs_width',['label'=>'Inputs Width','type'=>Controls_Manager::SLIDER,'size_units'=>['%','px'],'range'=>['%'=>['min'=>10,'max'=>100],'px'=>['min'=>80,'max'=>800]],'default'=>['size'=>100,'unit'=>'%'],'selectors'=>['{{WRAPPER}} .msf-date-field'=>'width:{{SIZE}}{{UNIT}}']]);
        $this->end_controls_section();
        $this->start_controls_section('style_calendar',['label'=>'Calendar','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('cal_v',['label'=>'Vertical Offset','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>-100,'max'=>150]],'default'=>['size'=>10],'selectors'=>['{{WRAPPER}} .msf-date-calendar'=>'margin-top:{{SIZE}}{{UNIT}}']]);
        $this->add_responsive_control('cal_h',['label'=>'Horizontal Offset','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>-200,'max'=>200]],'selectors'=>['{{WRAPPER}} .msf-date-calendar'=>'transform:translateX({{SIZE}}{{UNIT}})']]);
        $this->add_responsive_control('cal_width',['label'=>'Calendar Width','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>220,'max'=>600]],'default'=>['size'=>300],'selectors'=>['{{WRAPPER}} .msf-date-calendar'=>'width:{{SIZE}}{{UNIT}}']]);
        $this->add_control('cal_bg',['label'=>'Background Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-date-calendar'=>'background:{{VALUE}}']]);
        $this->add_group_control(Group_Control_Border::get_type(),['name'=>'cal_border','selector'=>'{{WRAPPER}} .msf-date-calendar']);
        $this->add_responsive_control('cal_radius',['label'=>'Border Radius','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-date-calendar'=>'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_group_control(Group_Control_Box_Shadow::get_type(),['name'=>'cal_shadow','selector'=>'{{WRAPPER}} .msf-date-calendar']);
        $this->add_responsive_control('cal_padding',['label'=>'Padding','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-date-calendar'=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->end_controls_section();
        $this->start_controls_section('style_caption',['label'=>'Calendar Caption','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_control('caption_color',['label'=>'Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-cal-caption'=>'color:{{VALUE}}']]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'caption_typo','selector'=>'{{WRAPPER}} .msf-cal-caption']);
        $this->end_controls_section();
        $this->start_controls_section('style_nav',['label'=>'Calendar Navigation Arrows','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('nav_size',['label'=>'Size','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>8,'max'=>40]],'default'=>['size'=>15],'selectors'=>['{{WRAPPER}} .msf-cal-nav'=>'font-size:{{SIZE}}{{UNIT}}']]);
        $this->add_control('nav_color',['label'=>'Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-cal-nav'=>'color:{{VALUE}}']]);
        $this->add_control('nav_hover',['label'=>'Hover Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-cal-nav:hover'=>'color:{{VALUE}}']]);
        $this->end_controls_section();
        $this->start_controls_section('style_week',['label'=>'Calendar Week Days','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_control('week_bg',['label'=>'Header Background Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-cal-weekdays'=>'background:{{VALUE}}']]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'week_typo','selector'=>'{{WRAPPER}} .msf-cal-weekdays']);
        $this->add_control('week_color',['label'=>'Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-cal-weekdays'=>'color:{{VALUE}}']]);
        $this->end_controls_section();
        $this->start_controls_section('style_days',['label'=>'Calendar Days','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_control('days_bg',['label'=>'Body Background Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-cal-days'=>'background:{{VALUE}}']]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'day_typo','selector'=>'{{WRAPPER}} .msf-cal-day']);
        $this->add_control('day_color',['label'=>'Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-cal-day'=>'color:{{VALUE}}']]);
        $this->add_control('day_active',['label'=>'Active Background','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-cal-day.is-selected, {{WRAPPER}} .msf-cal-day.is-current'=>'background:{{VALUE}}']]);
        $this->add_group_control(Group_Control_Border::get_type(),['name'=>'day_border','selector'=>'{{WRAPPER}} .msf-cal-day']);
        $this->add_responsive_control('day_radius',['label'=>'Border Radius','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-cal-day'=>'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('day_padding',['label'=>'Padding','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-cal-day'=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->end_controls_section();
        $this->start_controls_section('style_inputs',['label'=>'Inputs','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('input_width',['label'=>'Width','type'=>Controls_Manager::SLIDER,'size_units'=>['%','px'],'range'=>['%'=>['min'=>10,'max'=>100],'px'=>['min'=>60,'max'=>600]],'default'=>['size'=>100,'unit'=>'%'],'selectors'=>['{{WRAPPER}} .msf-date-display'=>'width:{{SIZE}}{{UNIT}}']]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'input_typo','selector'=>'{{WRAPPER}} .msf-date-display']);
        $this->add_control('input_color',['label'=>'Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-date-display'=>'color:{{VALUE}}']]);
        $this->add_control('input_bg',['label'=>'Background Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-date-display'=>'background:{{VALUE}}']]);
        $this->add_group_control(Group_Control_Border::get_type(),['name'=>'input_border','selector'=>'{{WRAPPER}} .msf-date-display']);
        $this->add_responsive_control('input_radius',['label'=>'Border Radius','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-date-display'=>'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_group_control(Group_Control_Box_Shadow::get_type(),['name'=>'input_shadow','selector'=>'{{WRAPPER}} .msf-date-display']);
        $this->add_responsive_control('input_padding',['label'=>'Padding','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-date-display'=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->end_controls_section();
        $this->start_controls_section('style_label',['label'=>'Label','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'label_typo','selector'=>'{{WRAPPER}} .msf-filter-label']); $this->add_control('label_color',['label'=>'Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-filter-label'=>'color:{{VALUE}}']]);
        $this->end_controls_section();
        $this->start_controls_section('style_button',['label'=>'Button','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'button_typo','selector'=>'{{WRAPPER}} .msf-apply']); $this->add_control('button_bg',['label'=>'Background Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-apply'=>'background:{{VALUE}}']]);
        $this->end_controls_section();
    }
    protected function render(){ $s=$this->get_settings_for_display(); $widget=['provider'=>$s['provider']??'elementor_loop','apply_type'=>$s['apply_type']??'ajax','apply_on'=>($s['hide_apply_button']??'yes')==='yes'?'value_change':'button']; echo wp_kses( MAIRAFILTERS_Plugin::instance()->render_filter(absint($s['filter_id']),sanitize_html_class($s['target']??'shop'),($s['show_label']??'')==='yes',$widget), MAIRAFILTERS_Plugin::frontend_allowed_html() ); }
}


class MAIRAFILTERS_Elementor_Date_Period_Widget extends \Elementor\Widget_Base {
    public function get_name(){return 'mairafilters_date_period';}
    public function get_title(){return 'Maira Date Period Filter';}
    public function get_icon(){return 'maira-icon-date-period';}
    public function get_categories(){return ['maira-filters'];}
    private function filter_options(){ $o=[]; foreach(get_posts(['post_type'=>'mairafilters_filter','numberposts'=>-1,'post_status'=>'publish']) as $p){$m=MAIRAFILTERS_Plugin::instance()->get_filter($p->ID); if($m['type']==='date_period')$o[$p->ID]=$p->post_title.' (#'.$p->ID.')';} return $o; }
    private function providers(){ return ['mairafilters'=>'Maira Filters Results Grid','elementor_loop'=>'Elementor Pro Loop Grid','elementor_posts'=>'Elementor Pro Posts','elementor_portfolio'=>'Elementor Pro Portfolio','elementor_products'=>'Elementor Pro Products','elementor_archive'=>'Elementor Pro Archive','elementor_archive_products'=>'Elementor Pro Archive Products']; }
    protected function register_controls(){
        $this->start_controls_section('content',['label'=>'Content']);
        $this->add_control('filter_id',['label'=>'Select filter','type'=>Controls_Manager::SELECT2,'options'=>$this->filter_options(),'label_block'=>true]);
        $this->add_control('provider',['label'=>'This filter for','type'=>Controls_Manager::SELECT,'options'=>$this->providers(),'default'=>'elementor_loop']);
        $this->add_control('apply_type',['label'=>'Apply type','type'=>Controls_Manager::SELECT,'options'=>['ajax'=>'AJAX','page_reload'=>'Page reload','mixed'=>'Mixed'],'default'=>'ajax']);
        $this->add_control('apply_on',['label'=>'Apply on','type'=>Controls_Manager::SELECT,'options'=>['value_change'=>'Value change','button'=>'Click on apply button'],'default'=>'value_change']);
        $this->add_control('show_label',['label'=>'Show filter label','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'']);
        $this->add_control('target',['label'=>'Query ID','type'=>Controls_Manager::TEXT,'default'=>'shop']);
        $this->add_control('additional_providers',['label'=>'Additional Providers Enabled','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'']);
        $this->add_control('apply_button_text',['label'=>'Apply Button Text','type'=>Controls_Manager::TEXT,'default'=>'Apply Filters','condition'=>['apply_on'=>'button']]);
        $this->end_controls_section();

        $this->start_controls_section('style_picker',['label'=>'Datepicker Button','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'picker_typo','selector'=>'{{WRAPPER}} .msf-period-picker-button']);
        $this->start_controls_tabs('picker_states');
        foreach(['normal'=>'Normal','hover'=>'Hover'] as $k=>$lab){$this->start_controls_tab('picker_'.$k,['label'=>$lab]);$sel='{{WRAPPER}} .msf-period-picker-button'.($k==='hover'?':hover':'');$this->add_control('picker_color_'.$k,['label'=>'Text Color','type'=>Controls_Manager::COLOR,'selectors'=>[$sel=>'color:{{VALUE}}']]);$this->add_control('picker_bg_'.$k,['label'=>'Background Color','type'=>Controls_Manager::COLOR,'selectors'=>[$sel=>'background-color:{{VALUE}}']]);$this->end_controls_tab();}
        $this->end_controls_tabs();
        $this->add_group_control(Group_Control_Border::get_type(),['name'=>'picker_border','selector'=>'{{WRAPPER}} .msf-period-picker-button']);
        $this->add_responsive_control('picker_radius',['label'=>'Border Radius','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-period-picker-button'=>'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_group_control(Group_Control_Box_Shadow::get_type(),['name'=>'picker_shadow','selector'=>'{{WRAPPER}} .msf-period-picker-button']);
        $this->add_responsive_control('picker_padding',['label'=>'Padding','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-period-picker-button'=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('picker_align',['label'=>'Alignment','type'=>Controls_Manager::CHOOSE,'options'=>['flex-start'=>['title'=>'Left','icon'=>'eicon-text-align-left'],'center'=>['title'=>'Center','icon'=>'eicon-text-align-center'],'flex-end'=>['title'=>'Right','icon'=>'eicon-text-align-right']],'selectors'=>['{{WRAPPER}} .msf-date-period'=>'justify-content:{{VALUE}}']]);
        $this->end_controls_section();

        $this->start_controls_section('style_prevnext',['label'=>'Prev/Next Buttons','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('prev_offset',['label'=>'Horizontal Offset','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>-50,'max'=>50]],'default'=>['size'=>5],'selectors'=>['{{WRAPPER}} .msf-period-prev'=>'margin-right:{{SIZE}}{{UNIT}}','{{WRAPPER}} .msf-period-next'=>'margin-left:{{SIZE}}{{UNIT}}']]);
        $this->add_responsive_control('prev_width',['label'=>'Width','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>20,'max'=>100]],'selectors'=>['{{WRAPPER}} .msf-period-nav'=>'width:{{SIZE}}{{UNIT}};height:{{SIZE}}{{UNIT}}']]);
        $this->start_controls_tabs('prev_states');
        foreach(['normal'=>'Normal','hover'=>'Hover'] as $k=>$lab){$this->start_controls_tab('prev_'.$k,['label'=>$lab]);$sel='{{WRAPPER}} .msf-period-nav'.($k==='hover'?':hover':'');$this->add_control('prev_color_'.$k,['label'=>'Text Color','type'=>Controls_Manager::COLOR,'selectors'=>[$sel=>'color:{{VALUE}}']]);$this->add_control('prev_bg_'.$k,['label'=>'Background Color','type'=>Controls_Manager::COLOR,'selectors'=>[$sel=>'background-color:{{VALUE}}']]);$this->end_controls_tab();}
        $this->end_controls_tabs();
        $this->add_group_control(Group_Control_Border::get_type(),['name'=>'prev_border','selector'=>'{{WRAPPER}} .msf-period-nav']);
        $this->add_responsive_control('prev_radius',['label'=>'Border Radius','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-period-nav'=>'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_group_control(Group_Control_Box_Shadow::get_type(),['name'=>'prev_shadow','selector'=>'{{WRAPPER}} .msf-period-nav']);
        $this->end_controls_section();

        $this->start_controls_section('style_calendar',['label'=>'Calendar','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_control('cal_bg',['label'=>'Background Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-period-calendar'=>'background:{{VALUE}}']]);
        $this->add_group_control(Group_Control_Border::get_type(),['name'=>'cal_border','selector'=>'{{WRAPPER}} .msf-period-calendar']);
        $this->add_responsive_control('cal_radius',['label'=>'Border Radius','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-period-calendar'=>'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_group_control(Group_Control_Box_Shadow::get_type(),['name'=>'cal_shadow','selector'=>'{{WRAPPER}} .msf-period-calendar']);
        $this->add_responsive_control('cal_padding',['label'=>'Padding','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-period-calendar'=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->end_controls_section();

        $this->start_controls_section('style_header',['label'=>'Calendar Header','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_control('header_bg',['label'=>'Background Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-period-cal-head'=>'background:{{VALUE}}']]);
        $this->add_group_control(Group_Control_Border::get_type(),['name'=>'header_border','selector'=>'{{WRAPPER}} .msf-period-cal-head']);
        $this->add_responsive_control('header_radius',['label'=>'Border Radius','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-period-cal-head'=>'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('header_padding',['label'=>'Padding','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-period-cal-head'=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'caption_typo','selector'=>'{{WRAPPER}} .msf-period-cal-caption']);
        $this->add_control('caption_color',['label'=>'Caption Text Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-period-cal-caption'=>'color:{{VALUE}}']]);
        $this->end_controls_section();

        $this->start_controls_section('style_cell',['label'=>'Calendar Cell','tab'=>Controls_Manager::TAB_STYLE]);
        $this->start_controls_tabs('cell_states');
        foreach(['default'=>'Default','hover'=>'Hover','active'=>'Active','current'=>'Current'] as $k=>$lab){$this->start_controls_tab('cell_'.$k,['label'=>$lab]);$sel=$k==='default'?'{{WRAPPER}} .msf-period-day':($k==='hover'?'{{WRAPPER}} .msf-period-day:hover':($k==='active'?'{{WRAPPER}} .msf-period-day.is-active, {{WRAPPER}} .msf-period-day.is-in-range':'{{WRAPPER}} .msf-period-day.is-current'));$this->add_control('cell_color_'.$k,['label'=>'Color','type'=>Controls_Manager::COLOR,'selectors'=>[$sel=>'color:{{VALUE}}']]);$this->add_control('cell_bg_'.$k,['label'=>'Background Color','type'=>Controls_Manager::COLOR,'selectors'=>[$sel=>'background-color:{{VALUE}}']]);$this->end_controls_tab();}
        $this->end_controls_tabs();
        $this->add_control('in_range_color',['label'=>'In Range Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-period-day.is-in-range'=>'color:{{VALUE}}']]);
        $this->add_control('in_range_bg',['label'=>'In Range Background Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-period-day.is-in-range'=>'background-color:{{VALUE}}']]);
        $this->add_responsive_control('cell_radius',['label'=>'Border Radius','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-period-day'=>'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'days_typo','selector'=>'{{WRAPPER}} .msf-period-day']);
        $this->add_control('weekend_color',['label'=>'Weekend Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-period-day:nth-child(7n+6), {{WRAPPER}} .msf-period-day:nth-child(7n)'=>'color:{{VALUE}}']]);
        $this->add_responsive_control('cell_padding',['label'=>'Padding','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-period-day'=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->end_controls_section();

        $this->start_controls_section('style_weekdays',['label'=>'Calendar Week Days','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'weekdays_typo','selector'=>'{{WRAPPER}} .msf-period-weekdays']);
        $this->add_control('weekdays_color',['label'=>'Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-period-weekdays'=>'color:{{VALUE}}']]);
        $this->add_control('weekdays_bg',['label'=>'Background Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-period-weekdays'=>'background-color:{{VALUE}}']]);
        $this->add_group_control(Group_Control_Border::get_type(),['name'=>'weekdays_border','selector'=>'{{WRAPPER}} .msf-period-weekdays']);
        $this->add_responsive_control('weekdays_radius',['label'=>'Border Radius','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-period-weekdays'=>'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('weekdays_padding',['label'=>'Padding','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-period-weekdays'=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->end_controls_section();

        $this->start_controls_section('style_label',['label'=>'Label','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'label_typo','selector'=>'{{WRAPPER}} .msf-filter-label']);
        $this->add_control('label_color',['label'=>'Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-filter-label'=>'color:{{VALUE}}']]);
        $this->add_group_control(Group_Control_Border::get_type(),['name'=>'label_border','selector'=>'{{WRAPPER}} .msf-filter-label']);
        $this->add_responsive_control('label_padding',['label'=>'Padding','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-filter-label'=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('label_margin',['label'=>'Margin','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-filter-label'=>'margin:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->end_controls_section();

        $this->start_controls_section('style_button',['label'=>'Button','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'button_typo','selector'=>'{{WRAPPER}} .msf-apply']);
        $this->add_control('button_color',['label'=>'Text Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-apply'=>'color:{{VALUE}}']]);
        $this->add_control('button_bg',['label'=>'Background Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-apply'=>'background-color:{{VALUE}}']]);
        $this->add_group_control(Group_Control_Border::get_type(),['name'=>'button_border','selector'=>'{{WRAPPER}} .msf-apply']);
        $this->add_responsive_control('button_radius',['label'=>'Border Radius','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-apply'=>'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_group_control(Group_Control_Box_Shadow::get_type(),['name'=>'button_shadow','selector'=>'{{WRAPPER}} .msf-apply']);
        $this->add_responsive_control('button_padding',['label'=>'Padding','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-apply'=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('button_margin',['label'=>'Margin','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-apply'=>'margin:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->end_controls_section();
    }
    protected function render(){ $s=$this->get_settings_for_display(); $widget=['provider'=>$s['provider']??'elementor_loop','apply_type'=>$s['apply_type']??'ajax','apply_on'=>$s['apply_on']??'value_change','apply_button_text'=>$s['apply_button_text']??'Apply Filters']; echo wp_kses( MAIRAFILTERS_Plugin::instance()->render_filter(absint($s['filter_id']),sanitize_html_class($s['target']??'shop'),($s['show_label']??'')==='yes',$widget), MAIRAFILTERS_Plugin::frontend_allowed_html() ); }
}

class MAIRAFILTERS_Elementor_Rating_Widget extends \Elementor\Widget_Base {
    public function get_name(){return 'mairafilters_rating_filter';}
    public function get_title(){return 'Maira Rating Filter';}
    public function get_icon(){return 'maira-icon-rating';}
    public function get_categories(){return ['maira-filters'];}
    public function get_keywords(){return ['rating','stars','woocommerce','products','filter','loop grid','mq'];}
    private function filter_options(){
        $o=[]; foreach(get_posts(['post_type'=>'mairafilters_filter','numberposts'=>-1,'post_status'=>'publish']) as $p){$m=MAIRAFILTERS_Plugin::instance()->get_filter($p->ID); if($m['type']==='rating')$o[$p->ID]=$p->post_title.' (#'.$p->ID.')';} return $o;
    }
    private function providers(){ return [
        'mairafilters'=>'Maira Filters Results Grid',
        'elementor_loop'=>'Elementor Pro Loop Grid',
        'elementor_products'=>'Elementor Pro Products'
    ]; }
    protected function register_controls(){
        $this->start_controls_section('content',['label'=>'Content']);
        $this->add_control('filter_id',['label'=>'Select filter','type'=>Controls_Manager::SELECT2,'options'=>$this->filter_options(),'label_block'=>true]);
        $this->add_control('provider',['label'=>'This filter for','type'=>Controls_Manager::SELECT,'options'=>$this->providers(),'default'=>'elementor_loop','label_block'=>true]);
        $this->add_control('apply_type',['label'=>'Apply type','type'=>Controls_Manager::SELECT,'options'=>['ajax'=>'AJAX','page_reload'=>'Page reload','mixed'=>'Mixed'],'default'=>'ajax']);
        $this->add_control('apply_on',['label'=>'Apply on','type'=>Controls_Manager::SELECT,'options'=>['value_change'=>'Value change','button'=>'Click on apply button'],'default'=>'value_change']);
        $this->add_control('show_label',['label'=>'Show filter label','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'']);
        $this->add_control('rating_icon',['label'=>'Rating icon','type'=>Controls_Manager::ICONS,'default'=>['value'=>'fas fa-star','library'=>'fa-solid']]);
        $this->add_control('target',['label'=>'Query ID','type'=>Controls_Manager::TEXT,'default'=>'products','description'=>'Use the same Query ID on the Loop Grid/Products widget.']);
        $this->add_control('additional_providers',['label'=>'Additional Providers Enabled','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'']);
        $this->add_control('apply_button_text',['label'=>'Apply Button Text','type'=>Controls_Manager::TEXT,'default'=>'Apply Filters','condition'=>['apply_on'=>'button']]);
        $this->end_controls_section();

        $this->start_controls_section('style_stars',['label'=>'Stars','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('star_size',['label'=>'Size','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>8,'max'=>100]],'selectors'=>['{{WRAPPER}} .msf-rating-star'=>'font-size:{{SIZE}}{{UNIT}}','{{WRAPPER}} .msf-rating-star svg'=>'width:{{SIZE}}{{UNIT}};height:{{SIZE}}{{UNIT}}']]);
        $this->add_responsive_control('star_gutter',['label'=>'Gutter','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>0,'max'=>60]],'selectors'=>['{{WRAPPER}} .msf-rating'=>'gap:{{SIZE}}{{UNIT}}']]);
        $this->add_control('star_default',['label'=>'Default Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-rating-star'=>'color:{{VALUE}};fill:{{VALUE}}']]);
        $this->add_control('star_selected',['label'=>'Selected Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-rating-star.is-active'=>'color:{{VALUE}};fill:{{VALUE}}']]);
        $this->add_control('star_hover',['label'=>'Selected On Hover Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-rating-star.is-preview'=>'color:{{VALUE}};fill:{{VALUE}}']]);
        $this->add_responsive_control('star_margin',['label'=>'Margin','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-rating'=>'margin:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('star_align',['label'=>'Alignment','type'=>Controls_Manager::CHOOSE,'options'=>['flex-start'=>['title'=>'Left','icon'=>'eicon-text-align-left'],'center'=>['title'=>'Center','icon'=>'eicon-text-align-center'],'flex-end'=>['title'=>'Right','icon'=>'eicon-text-align-right']],'selectors'=>['{{WRAPPER}} .msf-rating'=>'justify-content:{{VALUE}}']]);
        $this->end_controls_section();

        $this->start_controls_section('style_label',['label'=>'Label','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'label_typo','selector'=>'{{WRAPPER}} .msf-filter-label']);
        $this->add_control('label_color',['label'=>'Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-filter-label'=>'color:{{VALUE}}']]);
        $this->add_group_control(Group_Control_Border::get_type(),['name'=>'label_border','selector'=>'{{WRAPPER}} .msf-filter-label']);
        $this->add_responsive_control('label_padding',['label'=>'Padding','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-filter-label'=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('label_margin',['label'=>'Margin','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-filter-label'=>'margin:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('label_align',['label'=>'Alignment','type'=>Controls_Manager::CHOOSE,'options'=>['left'=>['title'=>'Left','icon'=>'eicon-text-align-left'],'center'=>['title'=>'Center','icon'=>'eicon-text-align-center'],'right'=>['title'=>'Right','icon'=>'eicon-text-align-right']],'selectors'=>['{{WRAPPER}} .msf-filter-label'=>'text-align:{{VALUE}}']]);
        $this->end_controls_section();

        $this->start_controls_section('style_button',['label'=>'Button','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'button_typo','selector'=>'{{WRAPPER}} .msf-apply']);
        $this->start_controls_tabs('button_states');
        foreach(['normal'=>'Normal','hover'=>'Hover'] as $k=>$lab){$this->start_controls_tab('button_'.$k,['label'=>$lab]);$sel='{{WRAPPER}} .msf-apply'.($k==='hover'?':hover':'');$this->add_control('button_color_'.$k,['label'=>'Text Color','type'=>Controls_Manager::COLOR,'selectors'=>[$sel=>'color:{{VALUE}}']]);$this->add_control('button_bg_'.$k,['label'=>'Background Color','type'=>Controls_Manager::COLOR,'selectors'=>[$sel=>'background-color:{{VALUE}}']]);$this->end_controls_tab();}
        $this->end_controls_tabs();
        $this->add_group_control(Group_Control_Border::get_type(),['name'=>'button_border','selector'=>'{{WRAPPER}} .msf-apply']);
        $this->add_responsive_control('button_radius',['label'=>'Border Radius','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-apply'=>'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_group_control(Group_Control_Box_Shadow::get_type(),['name'=>'button_shadow','selector'=>'{{WRAPPER}} .msf-apply']);
        $this->add_responsive_control('button_padding',['label'=>'Padding','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-apply'=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('button_margin',['label'=>'Margin','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-apply'=>'margin:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('button_align',['label'=>'Alignment','type'=>Controls_Manager::CHOOSE,'options'=>['left'=>['title'=>'Left','icon'=>'eicon-text-align-left'],'center'=>['title'=>'Center','icon'=>'eicon-text-align-center'],'right'=>['title'=>'Right','icon'=>'eicon-text-align-right'],'justify'=>['title'=>'Justified','icon'=>'eicon-text-align-justify']],'selectors'=>['{{WRAPPER}} .msf-apply'=>'display:{{VALUE}}'],'selectors_dictionary'=>['left'=>'inline-block;margin-left:0;margin-right:auto','center'=>'block;margin-left:auto;margin-right:auto','right'=>'block;margin-left:auto;margin-right:0','justify'=>'block;width:100%']]);
        $this->end_controls_section();
    }
    protected function render(){
        $s=$this->get_settings_for_display();
        $widget=['provider'=>$s['provider']??'elementor_loop','apply_type'=>$s['apply_type']??'ajax','apply_on'=>$s['apply_on']??'value_change','apply_button_text'=>$s['apply_button_text']??'Apply Filters','rating_icon'=>$s['rating_icon']??[]];
        echo wp_kses( MAIRAFILTERS_Plugin::instance()->render_filter(absint($s['filter_id']),sanitize_html_class($s['target']??'products'),($s['show_label']??'')==='yes',$widget), MAIRAFILTERS_Plugin::frontend_allowed_html() );
    }
}


class MAIRAFILTERS_Elementor_Alphabet_Widget extends \Elementor\Widget_Base {
    public function get_name(){return 'mairafilters_alphabet_filter';}
    public function get_title(){return 'Maira Alphabet Filter';}
    public function get_icon(){return 'maira-icon-alphabet';}
    public function get_categories(){return ['maira-filters'];}
    public function get_keywords(){return ['alphabet','a-z','filter','ajax','woocommerce','posts','products','loop grid','mq'];}
    private function filter_options(){
        $o=[]; foreach(get_posts(['post_type'=>'mairafilters_filter','numberposts'=>-1,'post_status'=>'publish']) as $p){
            $m=MAIRAFILTERS_Plugin::instance()->get_filter($p->ID);
            if(($m['type']??'')==='alphabet') $o[$p->ID]=$p->post_title.' (#'.$p->ID.')';
        } return $o;
    }
    protected function register_controls(){
        $this->start_controls_section('content',['label'=>'Content']);
        $this->add_control('filter_id',['label'=>'Select filter','type'=>Controls_Manager::SELECT2,'options'=>$this->filter_options(),'label_block'=>true]);
        $providers=MAIRAFILTERS_Plugin::instance()->provider_options();
        $this->add_control('provider',['label'=>'This filter for','type'=>Controls_Manager::SELECT,'options'=>$providers,'default'=>'elementor_loop','label_block'=>true]);
        $this->add_control('apply_type',['label'=>'Apply type','type'=>Controls_Manager::SELECT,'options'=>['ajax'=>'AJAX','page_reload'=>'Page reload','mixed'=>'Mixed'],'default'=>'ajax']);
        $this->add_control('apply_on',['label'=>'Apply on','type'=>Controls_Manager::SELECT,'options'=>['value_change'=>'Value change','button'=>'Click on apply button'],'default'=>'value_change']);
        $this->add_control('show_label',['label'=>'Show filter label','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'']);
        $this->add_control('target',['label'=>'Query ID','type'=>Controls_Manager::TEXT,'default'=>'shop','description'=>'Use the same Query ID on every Maira Filters filter and the filtered Elementor widget.']);
        $this->add_control('additional_providers',['label'=>'Additional Providers Enabled','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'']);
        $this->add_control('apply_button_text',['label'=>'Apply Button Text','type'=>Controls_Manager::TEXT,'default'=>'Apply Filters','condition'=>['apply_on'=>'button']]);
        $this->end_controls_section();

        $this->start_controls_section('style_items',['label'=>'Items','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('space_between',['label'=>'Space Between','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>0,'max'=>60]],'default'=>['size'=>6],'selectors'=>['{{WRAPPER}} .msf-alphabet'=>'gap:{{SIZE}}{{UNIT}}']]);
        $this->add_responsive_control('alignment',['label'=>'Alignment','type'=>Controls_Manager::CHOOSE,'options'=>[
            'flex-start'=>['title'=>'Left','icon'=>'eicon-text-align-left'],
            'center'=>['title'=>'Center','icon'=>'eicon-text-align-center'],
            'flex-end'=>['title'=>'Right','icon'=>'eicon-text-align-right']
        ],'selectors'=>['{{WRAPPER}} .msf-alphabet'=>'justify-content:{{VALUE}}']]);
        $this->end_controls_section();

        $this->start_controls_section('style_item',['label'=>'Item','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('min_width',['label'=>'Minimal Width','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>0,'max'=>150]],'selectors'=>['{{WRAPPER}} .msf-alpha'=>'min-width:{{SIZE}}{{UNIT}}']]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'item_typography','selector'=>'{{WRAPPER}} .msf-alpha']);
        $this->start_controls_tabs('alpha_states');
        foreach(['normal'=>'Normal','checked'=>'Checked'] as $key=>$label){
            $this->start_controls_tab('alpha_'.$key,['label'=>$label]);
            $sel=$key==='checked'?'{{WRAPPER}} .msf-alpha.is-active':'{{WRAPPER}} .msf-alpha';
            $this->add_control('alpha_color_'.$key,['label'=>'Color','type'=>Controls_Manager::COLOR,'selectors'=>[$sel=>'color:{{VALUE}}']]);
            $this->add_control('alpha_bg_'.$key,['label'=>'Background Color','type'=>Controls_Manager::COLOR,'selectors'=>[$sel=>'background-color:{{VALUE}}']]);
            $this->end_controls_tab();
        }
        $this->end_controls_tabs();
        $this->add_responsive_control('item_padding',['label'=>'Padding','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-alpha'=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_group_control(Group_Control_Border::get_type(),['name'=>'item_border','selector'=>'{{WRAPPER}} .msf-alpha']);
        $this->add_responsive_control('item_radius',['label'=>'Border Radius','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-alpha'=>'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_group_control(Group_Control_Box_Shadow::get_type(),['name'=>'item_shadow','selector'=>'{{WRAPPER}} .msf-alpha']);
        $this->end_controls_section();

        $this->start_controls_section('style_label',['label'=>'Label','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'label_typography','selector'=>'{{WRAPPER}} .msf-filter-label']);
        $this->add_control('label_color',['label'=>'Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-filter-label'=>'color:{{VALUE}}']]);
        $this->add_group_control(Group_Control_Border::get_type(),['name'=>'label_border','selector'=>'{{WRAPPER}} .msf-filter-label']);
        $this->add_responsive_control('label_radius',['label'=>'Border Radius','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-filter-label'=>'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('label_padding',['label'=>'Padding','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-filter-label'=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('label_margin',['label'=>'Margin','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-filter-label'=>'margin:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('label_align',['label'=>'Alignment','type'=>Controls_Manager::CHOOSE,'options'=>[
            'left'=>['title'=>'Left','icon'=>'eicon-text-align-left'],'center'=>['title'=>'Center','icon'=>'eicon-text-align-center'],'right'=>['title'=>'Right','icon'=>'eicon-text-align-right']
        ],'selectors'=>['{{WRAPPER}} .msf-filter-label'=>'text-align:{{VALUE}}']]);
        $this->end_controls_section();

        $this->start_controls_section('style_button',['label'=>'Button','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'button_typography','selector'=>'{{WRAPPER}} .msf-apply']);
        $this->start_controls_tabs('button_states');
        foreach(['normal'=>'Normal','hover'=>'Hover'] as $key=>$label){
            $this->start_controls_tab('button_'.$key,['label'=>$label]);
            $sel=$key==='hover'?'{{WRAPPER}} .msf-apply:hover':'{{WRAPPER}} .msf-apply';
            $this->add_control('button_color_'.$key,['label'=>'Text Color','type'=>Controls_Manager::COLOR,'selectors'=>[$sel=>'color:{{VALUE}}']]);
            $this->add_control('button_bg_'.$key,['label'=>'Background Color','type'=>Controls_Manager::COLOR,'selectors'=>[$sel=>'background-color:{{VALUE}}']]);
            $this->end_controls_tab();
        }
        $this->end_controls_tabs();
        $this->add_group_control(Group_Control_Border::get_type(),['name'=>'button_border','selector'=>'{{WRAPPER}} .msf-apply']);
        $this->add_responsive_control('button_radius',['label'=>'Border Radius','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-apply'=>'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_group_control(Group_Control_Box_Shadow::get_type(),['name'=>'button_shadow','selector'=>'{{WRAPPER}} .msf-apply']);
        $this->add_responsive_control('button_padding',['label'=>'Padding','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-apply'=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('button_margin',['label'=>'Margin','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-apply'=>'margin:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->end_controls_section();

        $this->start_controls_section('style_grouped',['label'=>'Grouped Filters','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('group_gap',['label'=>'Vertical Space Between','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>0,'max'=>80]],'default'=>['size'=>10]]);
        $this->end_controls_section();
    }
    protected function render(){
        $s=$this->get_settings_for_display();
        $widget=[
            'provider'=>$s['provider']??'elementor_loop',
            'apply_type'=>$s['apply_type']??'ajax',
            'apply_on'=>$s['apply_on']??'value_change',
            'apply_button_text'=>$s['apply_button_text']??'Apply Filters'
        ];
        echo wp_kses( MAIRAFILTERS_Plugin::instance()->render_filter(absint($s['filter_id']),sanitize_html_class($s['target']??'shop'),($s['show_label']??'')==='yes',$widget), MAIRAFILTERS_Plugin::frontend_allowed_html() );
    }
}


class MAIRAFILTERS_Elementor_Search_Widget extends \Elementor\Widget_Base {
    public function get_name(){return 'mairafilters_search_filter';}
    public function get_title(){return 'Maira Search Filter';}
    public function get_icon(){return 'maira-icon-search';}
    public function get_categories(){return ['maira-filters'];}
    public function get_keywords(){return ['search','filter','ajax','typing','woocommerce','posts','products','loop grid','mq'];}
    private function filter_options(){
        $o=[]; foreach(get_posts(['post_type'=>'mairafilters_filter','numberposts'=>-1,'post_status'=>'publish']) as $p){
            $m=MAIRAFILTERS_Plugin::instance()->get_filter($p->ID); if(($m['type']??'')==='search') $o[$p->ID]=$p->post_title.' (#'.$p->ID.')';
        } return $o;
    }
    protected function register_controls(){
        $this->start_controls_section('content',['label'=>'Content']);
        $this->add_control('filter_id',['label'=>'Select filter','type'=>Controls_Manager::SELECT2,'options'=>$this->filter_options(),'label_block'=>true]);
        $this->add_control('provider',['label'=>'This filter for','type'=>Controls_Manager::SELECT,'options'=>[
            'mairafilters'=>'Maira Filters Results Grid','elementor_loop'=>'Elementor Pro Loop Grid','elementor_posts'=>'Elementor Pro Posts','elementor_portfolio'=>'Elementor Pro Portfolio','elementor_products'=>'Elementor Pro Products','elementor_archive'=>'Elementor Pro Archive','elementor_archive_products'=>'Elementor Pro Archive Products'
        ],'default'=>'elementor_loop','label_block'=>true]);
        $this->add_control('apply_type',['label'=>'Apply type','type'=>Controls_Manager::SELECT,'options'=>[
            'ajax'=>'AJAX','ajax_typing'=>'AJAX on typing','page_reload'=>'Page reload','mixed'=>'Mixed'
        ],'default'=>'ajax_typing']);
        $this->add_control('min_chars',['label'=>'Min number of letters','type'=>Controls_Manager::NUMBER,'default'=>3,'min'=>0,'max'=>30,'description'=>'The minimum number of letters to start the search.']);
        $this->add_control('show_label',['label'=>'Show filter label','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'']);
        $this->add_control('target',['label'=>'Query ID','type'=>Controls_Manager::TEXT,'default'=>'shop','description'=>'Use the same Query ID on the filtered Elementor widget and on other Maira Filters filters that should combine with this search.']);
        $this->add_control('additional_providers',['label'=>'Additional Providers Enabled','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'']);
        $this->end_controls_section();

        $this->start_controls_section('style_content',['label'=>'Content','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('position',['label'=>'Position','type'=>Controls_Manager::CHOOSE,'options'=>[
            'left'=>['title'=>'Left','icon'=>'eicon-ellipsis-h'],'center'=>['title'=>'Center','icon'=>'eicon-editor-list-ul']
        ],'default'=>'left','selectors'=>[
            '{{WRAPPER}} .msf-filter'=>'display:flex;flex-direction:column',
            '{{WRAPPER}} .msf-search-wrap'=>'align-self:{{VALUE}}'
        ],'selectors_dictionary'=>['left'=>'stretch','center'=>'center']]);
        $this->add_responsive_control('input_width',['label'=>'Input Width','type'=>Controls_Manager::SLIDER,'size_units'=>['%','px'],'range'=>['%'=>['min'=>10,'max'=>100],'px'=>['min'=>80,'max'=>1200]],'default'=>['unit'=>'%','size'=>100],'selectors'=>['{{WRAPPER}} .msf-search-wrap'=>'width:{{SIZE}}{{UNIT}}']]);
        $this->end_controls_section();

        $this->start_controls_section('style_input',['label'=>'Input','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'input_typography','selector'=>'{{WRAPPER}} .msf-search']);
        $this->start_controls_tabs('input_states');
        foreach(['normal'=>'Normal','focus'=>'Focus'] as $key=>$label){
            $this->start_controls_tab('input_'.$key,['label'=>$label]);
            $sel=$key==='focus'?'{{WRAPPER}} .msf-search-wrap:focus-within':'{{WRAPPER}} .msf-search-wrap';
            $this->add_control('input_color_'.$key,['label'=>'Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-search'=>'color:{{VALUE}}']]);
            $this->add_control('input_bg_'.$key,['label'=>'Background Color','type'=>Controls_Manager::COLOR,'selectors'=>[$sel=>'background-color:{{VALUE}}']]);
            if($key==='focus'){
                $this->add_control('input_focus_border_color',['label'=>'Focus Border Color','type'=>Controls_Manager::COLOR,'default'=>'#34A853','selectors'=>['{{WRAPPER}} .msf-search-wrap:focus-within'=>'border-color:{{VALUE}} !important']]);
            }
            $this->end_controls_tab();
        }
        $this->end_controls_tabs();
        $this->add_group_control(Group_Control_Border::get_type(),['name'=>'input_border','selector'=>'{{WRAPPER}} .msf-search-wrap']);
        $this->add_responsive_control('input_radius',['label'=>'Border Radius','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-search-wrap'=>'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_group_control(Group_Control_Box_Shadow::get_type(),['name'=>'input_shadow','selector'=>'{{WRAPPER}} .msf-search-wrap']);
        $this->add_responsive_control('input_padding',['label'=>'Padding','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-search-wrap'=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('input_margin',['label'=>'Margin','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-search-wrap'=>'margin:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->end_controls_section();

        $this->start_controls_section('style_button',['label'=>'Button','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'button_typography','selector'=>'{{WRAPPER}} .msf-apply']);
        $this->start_controls_tabs('button_states');
        foreach(['normal'=>'Normal','hover'=>'Hover'] as $key=>$label){
            $this->start_controls_tab('button_'.$key,['label'=>$label]);
            $sel='{{WRAPPER}} .msf-apply'.($key==='hover'?':hover':'');
            $this->add_control('button_color_'.$key,['label'=>'Text Color','type'=>Controls_Manager::COLOR,'selectors'=>[$sel=>'color:{{VALUE}}']]);
            $this->add_control('button_bg_'.$key,['label'=>'Background Color','type'=>Controls_Manager::COLOR,'selectors'=>[$sel=>'background-color:{{VALUE}}']]);
            $this->end_controls_tab();
        }
        $this->end_controls_tabs();
        $this->add_group_control(Group_Control_Border::get_type(),['name'=>'button_border','selector'=>'{{WRAPPER}} .msf-apply']);
        $this->add_responsive_control('button_radius',['label'=>'Border Radius','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-apply'=>'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_group_control(Group_Control_Box_Shadow::get_type(),['name'=>'button_shadow','selector'=>'{{WRAPPER}} .msf-apply']);
        $this->add_responsive_control('button_padding',['label'=>'Padding','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-apply'=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('button_margin',['label'=>'Margin','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-apply'=>'margin:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('button_align',['label'=>'Alignment','type'=>Controls_Manager::CHOOSE,'options'=>[
            'left'=>['title'=>'Left','icon'=>'eicon-text-align-left'],'center'=>['title'=>'Center','icon'=>'eicon-text-align-center'],'right'=>['title'=>'Right','icon'=>'eicon-text-align-right']
        ],'selectors'=>['{{WRAPPER}} .msf-apply'=>'align-self:{{VALUE}}'],'selectors_dictionary'=>['left'=>'flex-start','center'=>'center','right'=>'flex-end']]);
        $this->end_controls_section();

        $this->start_controls_section('style_label',['label'=>'Label','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'label_typography','selector'=>'{{WRAPPER}} .msf-filter-label']);
        $this->add_control('label_color',['label'=>'Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-filter-label'=>'color:{{VALUE}}']]);
        $this->add_group_control(Group_Control_Border::get_type(),['name'=>'label_border','selector'=>'{{WRAPPER}} .msf-filter-label']);
        $this->add_responsive_control('label_padding',['label'=>'Padding','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-filter-label'=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('label_margin',['label'=>'Margin','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-filter-label'=>'margin:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('label_align',['label'=>'Alignment','type'=>Controls_Manager::CHOOSE,'options'=>[
            'left'=>['title'=>'Left','icon'=>'eicon-text-align-left'],'center'=>['title'=>'Center','icon'=>'eicon-text-align-center'],'right'=>['title'=>'Right','icon'=>'eicon-text-align-right']
        ],'selectors'=>['{{WRAPPER}} .msf-filter-label'=>'text-align:{{VALUE}}']]);
        $this->end_controls_section();
    }
    protected function render(){
        $s=$this->get_settings_for_display(); $mode=$s['apply_type']??'ajax_typing';
        $widget=[
            'provider'=>$s['provider']??'elementor_loop',
            'apply_type'=>$mode==='ajax_typing'?'ajax':$mode,
            'apply_on'=>$mode==='ajax_typing'?'value_change':'button',
            'apply_button_text'=>'Search',
            'search_typing'=>$mode==='ajax_typing',
            'search_min_chars'=>absint($s['min_chars']??3),
            'search_debounce'=>350
        ];
        echo wp_kses( MAIRAFILTERS_Plugin::instance()->render_filter(absint($s['filter_id']),sanitize_html_class($s['target']??'shop'),($s['show_label']??'')==='yes',$widget), MAIRAFILTERS_Plugin::frontend_allowed_html() );
    }
}

class MAIRAFILTERS_Elementor_Visual_Widget extends \Elementor\Widget_Base {
    public function get_name(){return 'mairafilters_visual_filter';}
    public function get_title(){return 'Maira Visual Filter';}
    public function get_icon(){return 'maira-icon-visual';}
    public function get_categories(){return ['maira-filters'];}
    public function get_keywords(){return ['visual','color','image','swatch','attribute','brand','filter','woocommerce','mq'];}
    private function filter_options(){
        $o=[]; foreach(get_posts(['post_type'=>'mairafilters_filter','numberposts'=>-1,'post_status'=>'publish']) as $p){$m=MAIRAFILTERS_Plugin::instance()->get_filter($p->ID);if(($m['type']??'')==='visual')$o[$p->ID]=$p->post_title.' (#'.$p->ID.')';} return $o;
    }
    private function providers(){return [
        'mairafilters'=>'Maira Filters Results Grid','elementor_loop'=>'Elementor Pro Loop Grid','elementor_posts'=>'Elementor Pro Posts','elementor_portfolio'=>'Elementor Pro Portfolio','elementor_products'=>'Elementor Pro Products','elementor_archive'=>'Elementor Pro Archive','elementor_archive_products'=>'Elementor Pro Archive Products'
    ];}
    private function image_sizes(){
        $out=['full'=>'Full','thumbnail'=>'Thumbnail','medium'=>'Medium','medium_large'=>'Medium Large','large'=>'Large'];
        foreach(get_intermediate_image_sizes() as $size){if(!isset($out[$size]))$out[$size]=ucwords(str_replace(['-','_'],' ',$size));}
        return $out;
    }
    protected function register_controls(){
        $this->start_controls_section('content',['label'=>'Content']);
        $this->add_control('filter_id',['label'=>'Select filter','type'=>Controls_Manager::SELECT2,'options'=>$this->filter_options(),'label_block'=>true]);
        $this->add_control('provider',['label'=>'This filter for','type'=>Controls_Manager::SELECT,'options'=>$this->providers(),'default'=>'elementor_loop','label_block'=>true,'description'=>'The target provider must have Filterable by Maira Filters enabled and use the same Maira Filters Query ID.']);
        $this->add_control('apply_type',['label'=>'Apply type','type'=>Controls_Manager::SELECT,'options'=>['ajax'=>'AJAX','page_reload'=>'Page reload','mixed'=>'Mixed'],'default'=>'ajax']);
        $this->add_control('apply_on',['label'=>'Apply on','type'=>Controls_Manager::SELECT,'options'=>['value_change'=>'Value change','button'=>'Click on apply button'],'default'=>'value_change']);
        $this->add_control('show_label',['label'=>'Show filter label','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'']);
        $this->add_control('target',['label'=>'Query ID','type'=>Controls_Manager::TEXT,'default'=>'shop','description'=>'Use the exact same Query ID on this filter, other combined Maira Filters filters, and the target provider.']);
        $this->add_control('additional_providers',['label'=>'Additional Providers Enabled','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'']);
        $this->add_control('additional_query_ids',['label'=>'Additional Query IDs','type'=>Controls_Manager::TEXTAREA,'condition'=>['additional_providers'=>'yes'],'placeholder'=>'sidebar-results, mobile-results']);
        $this->end_controls_section();

        $this->start_controls_section('filter_options',['label'=>'Filter Options']);
        $this->add_control('show_items_label',['label'=>'Show items label','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'yes']);
        $this->add_control('image_size',['label'=>'Image Size','type'=>Controls_Manager::SELECT,'options'=>$this->image_sizes(),'default'=>'large']);
        $this->end_controls_section();

        $this->start_controls_section('additional',['label'=>'Additional Settings']);
        $this->add_control('search_enabled',['label'=>'Search Enabled','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes']);
        $this->add_control('search_placeholder',['label'=>'Search Placeholder','type'=>Controls_Manager::TEXT,'default'=>'Search options...','condition'=>['search_enabled'=>'yes']]);
        $this->add_control('more_enabled',['label'=>'More/Less Enabled','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes']);
        $this->add_control('visible_items',['label'=>'Visible Items','type'=>Controls_Manager::NUMBER,'default'=>5,'min'=>1,'max'=>100,'condition'=>['more_enabled'=>'yes']]);
        $this->add_control('more_text',['label'=>'More Text','type'=>Controls_Manager::TEXT,'default'=>'Show more','condition'=>['more_enabled'=>'yes']]);
        $this->add_control('less_text',['label'=>'Less Text','type'=>Controls_Manager::TEXT,'default'=>'Show less','condition'=>['more_enabled'=>'yes']]);
        $this->add_control('dropdown_enabled',['label'=>'Dropdown Enabled','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes']);
        $this->add_control('dropdown_label',['label'=>'Dropdown Label','type'=>Controls_Manager::TEXT,'default'=>'Filters','condition'=>['dropdown_enabled'=>'yes']]);
        $this->add_control('scroll_enabled',['label'=>'Scroll Enabled','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes']);
        $this->add_control('scroll_height',['label'=>'Scroll Height','type'=>Controls_Manager::NUMBER,'default'=>260,'min'=>100,'max'=>800,'condition'=>['scroll_enabled'=>'yes']]);
        $this->add_control('apply_button_text',['label'=>'Apply Button Text','type'=>Controls_Manager::TEXT,'default'=>'Apply Filters','condition'=>['apply_on'=>'button']]);
        $this->end_controls_section();

        $this->start_controls_section('style_items',['label'=>'Items','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('filters_position',['label'=>'Filters Position','type'=>Controls_Manager::CHOOSE,'options'=>['column'=>['title'=>'Column','icon'=>'eicon-editor-list-ul'],'row'=>['title'=>'Line','icon'=>'eicon-ellipsis-h']],'default'=>'row','selectors'=>['{{WRAPPER}} .msf-visual-options'=>'display:flex !important;flex-direction:{{VALUE}} !important;flex-wrap:wrap !important']]);
        $this->add_responsive_control('alignment',['label'=>'Alignment','type'=>Controls_Manager::CHOOSE,'options'=>['flex-start'=>['title'=>'Left','icon'=>'eicon-text-align-left'],'center'=>['title'=>'Center','icon'=>'eicon-text-align-center'],'flex-end'=>['title'=>'Right','icon'=>'eicon-text-align-right']],'selectors'=>['{{WRAPPER}} .msf-visual-options'=>'align-items:{{VALUE}};justify-content:{{VALUE}}']]);
        $this->add_responsive_control('space_between',['label'=>'Space Between','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>0,'max'=>60]],'default'=>['size'=>10],'selectors'=>['{{WRAPPER}} .msf-visual-options'=>'gap:{{SIZE}}{{UNIT}}']]);
        $this->end_controls_section();

        $this->start_controls_section('style_item',['label'=>'Item','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'item_typography','selector'=>'{{WRAPPER}} .msf-visual-item']);
        $this->start_controls_tabs('item_states');
        foreach(['normal'=>'Normal','hover'=>'Hover','checked'=>'Checked'] as $k=>$lab){
            $this->start_controls_tab('item_'.$k,['label'=>$lab]);
            $sel=$k==='normal'?'{{WRAPPER}} .msf-visual-item':($k==='hover'?'{{WRAPPER}} .msf-visual-item:hover':'{{WRAPPER}} .msf-visual-item.is-active');
            $this->add_control('item_color_'.$k,['label'=>'Color','type'=>Controls_Manager::COLOR,'selectors'=>[$sel=>'color:{{VALUE}}']]);
            $this->add_control('item_bg_'.$k,['label'=>'Background Color','type'=>Controls_Manager::COLOR,'selectors'=>[$sel=>'background-color:{{VALUE}}']]);
            $this->end_controls_tab();
        }
        $this->end_controls_tabs();
        $this->add_responsive_control('item_padding',['label'=>'Padding','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-visual-item'=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_group_control(Group_Control_Border::get_type(),['name'=>'item_border','selector'=>'{{WRAPPER}} .msf-visual-item']);
        $this->add_responsive_control('item_radius',['label'=>'Border Radius','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-visual-item'=>'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_group_control(Group_Control_Box_Shadow::get_type(),['name'=>'item_shadow','selector'=>'{{WRAPPER}} .msf-visual-item']);
        $this->end_controls_section();

        $this->start_controls_section('style_visual',['label'=>'Color / Image','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('visual_size',['label'=>'Size','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>8,'max'=>150]],'default'=>['size'=>30],'selectors'=>['{{WRAPPER}} .msf-swatch'=>'width:{{SIZE}}{{UNIT}};height:{{SIZE}}{{UNIT}}']]);
        $this->add_responsive_control('visual_vertical',['label'=>'Vertical Offset','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>-50,'max'=>50]],'selectors'=>['{{WRAPPER}} .msf-swatch'=>'transform:translateY({{SIZE}}{{UNIT}})']]);
        $this->add_responsive_control('visual_horizontal',['label'=>'Horizontal Offset','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>-50,'max'=>50]],'default'=>['size'=>0],'selectors'=>['{{WRAPPER}} .msf-swatch'=>'margin-left:{{SIZE}}{{UNIT}}']]);
        $this->start_controls_tabs('visual_states');
        foreach(['normal'=>'Normal','checked'=>'Checked'] as $k=>$lab){$this->start_controls_tab('visual_'.$k,['label'=>$lab]);$sel=$k==='normal'?'{{WRAPPER}} .msf-swatch':'{{WRAPPER}} .msf-visual-item.is-active .msf-swatch';$this->add_group_control(Group_Control_Border::get_type(),['name'=>'visual_border_'.$k,'selector'=>$sel]);$this->add_responsive_control('visual_radius_'.$k,['label'=>'Border Radius','type'=>Controls_Manager::DIMENSIONS,'selectors'=>[$sel=>'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);$this->end_controls_tab();}
        $this->end_controls_tabs();
        $this->end_controls_section();

        $this->start_controls_section('style_label',['label'=>'Label','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'label_typography','selector'=>'{{WRAPPER}} .msf-filter-label, {{WRAPPER}} .msf-visual-label']);
        $this->add_control('label_color',['label'=>'Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-filter-label, {{WRAPPER}} .msf-visual-label'=>'color:{{VALUE}}']]);
        $this->add_group_control(Group_Control_Border::get_type(),['name'=>'label_border','selector'=>'{{WRAPPER}} .msf-filter-label']);
        $this->add_responsive_control('label_radius',['label'=>'Border Radius','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-filter-label'=>'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('label_padding',['label'=>'Padding','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-filter-label'=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('label_margin',['label'=>'Margin','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-filter-label'=>'margin:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('label_align',['label'=>'Alignment','type'=>Controls_Manager::CHOOSE,'options'=>['left'=>['title'=>'Left','icon'=>'eicon-text-align-left'],'center'=>['title'=>'Center','icon'=>'eicon-text-align-center'],'right'=>['title'=>'Right','icon'=>'eicon-text-align-right']],'selectors'=>['{{WRAPPER}} .msf-filter-label'=>'text-align:{{VALUE}}']]);
        $this->end_controls_section();

        $this->start_controls_section('style_button',['label'=>'Button','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'button_typography','selector'=>'{{WRAPPER}} .msf-apply']);
        $this->start_controls_tabs('button_states');
        foreach(['normal'=>'Normal','hover'=>'Hover'] as $k=>$lab){$this->start_controls_tab('button_'.$k,['label'=>$lab]);$sel='{{WRAPPER}} .msf-apply'.($k==='hover'?':hover':'');$this->add_control('button_color_'.$k,['label'=>'Text Color','type'=>Controls_Manager::COLOR,'selectors'=>[$sel=>'color:{{VALUE}}']]);$this->add_control('button_bg_'.$k,['label'=>'Background Color','type'=>Controls_Manager::COLOR,'selectors'=>[$sel=>'background-color:{{VALUE}}']]);$this->end_controls_tab();}
        $this->end_controls_tabs();
        $this->add_group_control(Group_Control_Border::get_type(),['name'=>'button_border','selector'=>'{{WRAPPER}} .msf-apply']);
        $this->add_responsive_control('button_radius',['label'=>'Border Radius','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-apply'=>'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_group_control(Group_Control_Box_Shadow::get_type(),['name'=>'button_shadow','selector'=>'{{WRAPPER}} .msf-apply']);
        $this->add_responsive_control('button_padding',['label'=>'Padding','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-apply'=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('button_margin',['label'=>'Margin','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-apply'=>'margin:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('button_align',['label'=>'Alignment','type'=>Controls_Manager::CHOOSE,'options'=>['left'=>['title'=>'Left','icon'=>'eicon-text-align-left'],'center'=>['title'=>'Center','icon'=>'eicon-text-align-center'],'right'=>['title'=>'Right','icon'=>'eicon-text-align-right']],'selectors'=>['{{WRAPPER}} .msf-apply'=>'align-self:{{VALUE}}'],'selectors_dictionary'=>['left'=>'flex-start','center'=>'center','right'=>'flex-end']]);
        $this->end_controls_section();

        $this->start_controls_section('style_more_less',['label'=>'Show More / Less','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_control('more_less_color',['label'=>'Text Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-more-toggle'=>'color:{{VALUE}}']]);
        $this->add_control('more_less_hover_color',['label'=>'Hover Text Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-more-toggle:hover'=>'color:{{VALUE}}']]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'more_less_typography','selector'=>'{{WRAPPER}} .msf-more-toggle']);
        $this->end_controls_section();

        $this->start_controls_section('style_grouped',['label'=>'Grouped Filters','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('group_gap',['label'=>'Vertical Space Between','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>0,'max'=>80]],'default'=>['size'=>10],'selectors'=>['{{WRAPPER}} .msf-filter'=>'gap:{{SIZE}}{{UNIT}}']]);
        $this->end_controls_section();
    }
    protected function render(){
        $s=$this->get_settings_for_display();
        $widget=[
            'provider'=>$s['provider']??'elementor_loop','apply_type'=>$s['apply_type']??'ajax','apply_on'=>$s['apply_on']??'value_change','apply_button_text'=>$s['apply_button_text']??'Apply Filters',
            'show_items_label'=>($s['show_items_label']??'')==='yes','image_size'=>$s['image_size']??'large',
            'search_enabled'=>($s['search_enabled']??'')==='yes','search_placeholder'=>$s['search_placeholder']??'Search options...',
            'more_enabled'=>($s['more_enabled']??'')==='yes','visible_items'=>$s['visible_items']??5,'more_text'=>$s['more_text']??'Show more','less_text'=>$s['less_text']??'Show less',
            'dropdown_enabled'=>($s['dropdown_enabled']??'')==='yes','dropdown_label'=>$s['dropdown_label']??'Filters','scroll_enabled'=>($s['scroll_enabled']??'')==='yes','scroll_height'=>$s['scroll_height']??260
        ];
        echo wp_kses( MAIRAFILTERS_Plugin::instance()->render_filter(absint($s['filter_id']),sanitize_html_class($s['target']??'shop'),($s['show_label']??'')==='yes',$widget), MAIRAFILTERS_Plugin::frontend_allowed_html() );
    }
}

class MAIRAFILTERS_Elementor_Results_Widget extends \Elementor\Widget_Base {
    public function get_name(){return 'mairafilters_results';} public function get_title(){return 'Maira Filters Results Grid';} public function get_icon(){return 'eicon-posts-grid';} public function get_categories(){return ['maira-filters'];}
    protected function register_controls(){
        $this->start_controls_section('content',['label'=>'Query']);
        $pts=[]; foreach(get_post_types(['public'=>true],'objects') as $p)$pts[$p->name]=$p->labels->singular_name.' ('.$p->name.')';
        $this->add_control('post_type',['label'=>'Post Type','type'=>Controls_Manager::SELECT,'options'=>$pts,'default'=>'post']);
        $this->add_control('target',['label'=>'Query ID','type'=>Controls_Manager::TEXT,'default'=>'shop']);
        $this->add_control('per_page',['label'=>'Items Per Page','type'=>Controls_Manager::NUMBER,'default'=>12,'min'=>1,'max'=>100]);
        $this->add_responsive_control('columns',['label'=>'Columns','type'=>Controls_Manager::NUMBER,'default'=>3,'min'=>1,'max'=>6]);
        $this->add_control('orderby',['label'=>'Order By','type'=>Controls_Manager::SELECT,'default'=>'date','options'=>['date'=>'Date','title'=>'Title','menu_order'=>'Menu Order','rand'=>'Random']]);
        $this->add_control('order',['label'=>'Order','type'=>Controls_Manager::SELECT,'default'=>'DESC','options'=>['DESC'=>'DESC','ASC'=>'ASC']]);
        $this->add_control('show_count',['label'=>'Result Count','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'yes']);
        $this->add_control('show_reset',['label'=>'Reset Button','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'yes']);
        $this->add_control('pagination',['label'=>'Pagination','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'yes']);
        $this->end_controls_section();

        $this->start_controls_section('grid_style',['label'=>'Grid','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('gap',['label'=>'Gap','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>0,'max'=>80]],'selectors'=>['{{WRAPPER}} .msf-results'=>'gap:{{SIZE}}{{UNIT}}']]);
        $this->end_controls_section();
        $this->start_controls_section('card_style',['label'=>'Card','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_control('card_bg',['label'=>'Background','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-card'=>'background:{{VALUE}}']]);
        $this->add_group_control(Group_Control_Border::get_type(),['name'=>'card_border','selector'=>'{{WRAPPER}} .msf-card']);
        $this->add_responsive_control('card_radius',['label'=>'Border Radius','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>0,'max'=>60]],'selectors'=>['{{WRAPPER}} .msf-card'=>'border-radius:{{SIZE}}{{UNIT}}']]);
        $this->add_responsive_control('card_padding',['label'=>'Content Padding','type'=>Controls_Manager::DIMENSIONS,'size_units'=>['px','em'],'selectors'=>['{{WRAPPER}} .msf-card-body'=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_group_control(Group_Control_Box_Shadow::get_type(),['name'=>'card_shadow','selector'=>'{{WRAPPER}} .msf-card']);
        $this->end_controls_section();
        $this->start_controls_section('title_style',['label'=>'Title','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_control('title_color',['label'=>'Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-card-title a'=>'color:{{VALUE}}']]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'title_typo','selector'=>'{{WRAPPER}} .msf-card-title']);
        $this->end_controls_section();
        $this->start_controls_section('pagination_style',['label'=>'Pagination / Toolbar','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_control('pagination_accent',['label'=>'Accent Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-pagination button.is-active'=>'background:{{VALUE}};border-color:{{VALUE}}','{{WRAPPER}} .msf-reset'=>'color:{{VALUE}}']]);
        $this->end_controls_section();
    }
    protected function render(){ $s=$this->get_settings_for_display(); echo wp_kses( MAIRAFILTERS_Plugin::instance()->render_results(['post_type'=>$s['post_type'],'posts_per_page'=>$s['per_page'],'id'=>$s['target'],'columns'=>$s['columns'],'show_count'=>$s['show_count'],'show_reset'=>$s['show_reset'],'pagination'=>$s['pagination'],'orderby'=>$s['orderby'],'order'=>$s['order']]), MAIRAFILTERS_Plugin::frontend_allowed_html() ); }
}



trait MAIRAFILTERS_Elementor_Utility_Common {
    private function mairafilters_providers(){ return [
        'elementor_loop'=>'Elementor Pro Loop Grid',
        'elementor_posts'=>'Elementor Pro Posts',
        'elementor_products'=>'Elementor Pro Products',
    ]; }
    private function mairafilters_provider_controls($default='elementor_loop'){
        $this->add_control('provider',['label'=>'This filter for','type'=>Controls_Manager::SELECT,'options'=>$this->mairafilters_providers(),'default'=>$default,'label_block'=>true]);
        $this->add_control('apply_type',['label'=>'Apply type','type'=>Controls_Manager::SELECT,'options'=>['ajax'=>'AJAX','page_reload'=>'Page reload','mixed'=>'Mixed'],'default'=>'ajax']);
        $this->add_control('target',['label'=>'Query ID','type'=>Controls_Manager::TEXT,'default'=>'shop','description'=>'Use the same Maira Filters Query ID on the provider and all related filters/widgets.']);
        $this->add_control('additional_providers',['label'=>'Additional Providers Enabled','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'']);
        $this->add_control('additional_query_ids',['label'=>'Additional Query IDs','type'=>Controls_Manager::TEXTAREA,'condition'=>['additional_providers'=>'yes'],'placeholder'=>'sidebar-results, mobile-results']);
    }
    private function mairafilters_button_style($class){
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'btn_typo','selector'=>'{{WRAPPER}} '.$class]);
        $this->start_controls_tabs('btn_tabs');
        $this->start_controls_tab('btn_normal',['label'=>'Normal']);
        $this->add_control('btn_color',['label'=>'Text Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} '.$class=>'color:{{VALUE}}']]);
        $this->add_control('btn_bg',['label'=>'Background Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} '.$class=>'background-color:{{VALUE}}']]);
        $this->end_controls_tab();
        $this->start_controls_tab('btn_hover',['label'=>'Hover']);
        $this->add_control('btn_hover_color',['label'=>'Text Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} '.$class.':hover'=>'color:{{VALUE}}']]);
        $this->add_control('btn_hover_bg',['label'=>'Background Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} '.$class.':hover'=>'background-color:{{VALUE}}']]);
        $this->end_controls_tab(); $this->end_controls_tabs();
        $this->add_group_control(Group_Control_Border::get_type(),['name'=>'btn_border','selector'=>'{{WRAPPER}} '.$class]);
        $this->add_responsive_control('btn_radius',['label'=>'Border Radius','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} '.$class=>'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_group_control(Group_Control_Box_Shadow::get_type(),['name'=>'btn_shadow','selector'=>'{{WRAPPER}} '.$class]);
        $this->add_responsive_control('btn_padding',['label'=>'Padding','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} '.$class=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('btn_margin',['label'=>'Margin','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} '.$class=>'margin:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('btn_align',['label'=>'Alignment','type'=>Controls_Manager::CHOOSE,'options'=>['left'=>['title'=>'Left','icon'=>'eicon-text-align-left'],'center'=>['title'=>'Center','icon'=>'eicon-text-align-center'],'right'=>['title'=>'Right','icon'=>'eicon-text-align-right']],'selectors'=>['{{WRAPPER}}'=>'text-align:{{VALUE}}']]);
    }
}

class MAIRAFILTERS_Elementor_Sorting_Widget extends \Elementor\Widget_Base {
    use MAIRAFILTERS_Elementor_Utility_Common;
    public function get_name(){return 'mairafilters_sorting';} public function get_title(){return 'Maira Sorting Filter';} public function get_icon(){return 'maira-icon-sort';} public function get_categories(){return ['maira-filters'];}
    protected function register_controls(){
        $this->start_controls_section('content',['label'=>'Content']); $this->mairafilters_provider_controls();
        $this->add_control('label',['label'=>'Label','type'=>Controls_Manager::TEXT,'default'=>'']);
        $this->add_control('placeholder',['label'=>'Placeholder','type'=>Controls_Manager::TEXT,'default'=>'Sort...']); $this->end_controls_section();
        $this->start_controls_section('sorting_list',['label'=>'Sorting List']);
        $r=new Repeater();
        $r->add_control('title',['label'=>'Title','type'=>Controls_Manager::TEXT,'default'=>'Newest']);
        // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- These are literal Elementor select option labels/values, not a database query.
        $r->add_control('orderby',['label'=>'Order By','type'=>Controls_Manager::SELECT,'default'=>'date','options'=>['ID'=>'No order (by ID)','rand'=>'Random','author'=>'Author','title'=>'Title','name'=>'Name (post slug)','date'=>'Date','modified'=>'Last modified date','comment_count'=>'Number of comments','_price'=>'Product price','total_sales'=>'Product sales number','_wc_average_rating'=>'Product rating','_wc_review_count'=>'Product reviews number','meta_value'=>'Meta key','meta_value_num'=>'Meta key numeric']]);
        // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- This is an Elementor control name, not a database query.
        $r->add_control('meta_key',['label'=>'Meta Key','type'=>Controls_Manager::TEXT,'condition'=>['orderby'=>['meta_value','meta_value_num']]]);
        $r->add_control('order',['label'=>'Order','type'=>Controls_Manager::SELECT,'options'=>['ASC'=>'ASC','DESC'=>'DESC'],'default'=>'DESC']);
        $this->add_control('items',['label'=>'Sorting List','type'=>Controls_Manager::REPEATER,'fields'=>$r->get_controls(),'default'=>[
            ['title'=>'By title from lowest to highest','orderby'=>'title','order'=>'ASC'],['title'=>'By title from highest to lowest','orderby'=>'title','order'=>'DESC'],['title'=>'By date from newest to oldest','orderby'=>'date','order'=>'DESC'],['title'=>'By date from oldest to newest','orderby'=>'date','order'=>'ASC']
        ],'title_field'=>'{{{ title }}}']); $this->end_controls_section();
        $this->start_controls_section('style_content',['label'=>'Content','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('select_width',['label'=>'Select Width','type'=>Controls_Manager::SLIDER,'size_units'=>['px','%'],'range'=>['px'=>['min'=>50,'max'=>700],'%'=>['min'=>10,'max'=>100]],'selectors'=>['{{WRAPPER}} .msf-sorting-select'=>'width:{{SIZE}}{{UNIT}}']]); $this->end_controls_section();
        $this->start_controls_section('style_select',['label'=>'Select','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'select_typo','selector'=>'{{WRAPPER}} .msf-sorting-select']);
        $this->add_control('select_color',['label'=>'Text Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-sorting-select'=>'color:{{VALUE}}']]);
        $this->add_control('select_bg',['label'=>'Background Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-sorting-select'=>'background-color:{{VALUE}}']]);
        $this->add_group_control(Group_Control_Border::get_type(),['name'=>'select_border','selector'=>'{{WRAPPER}} .msf-sorting-select']);
        $this->add_responsive_control('select_radius',['label'=>'Border Radius','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-sorting-select'=>'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('select_padding',['label'=>'Padding','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-sorting-select'=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_responsive_control('select_arrow_offset',['label'=>'Arrow Right Spacing','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>6,'max'=>50]],'default'=>['size'=>14,'unit'=>'px'],'selectors'=>['{{WRAPPER}} .msf-sorting-select'=>'background-position:right {{SIZE}}{{UNIT}} center']]);
        $this->add_responsive_control('select_arrow_size',['label'=>'Arrow Size','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>8,'max'=>24]],'default'=>['size'=>12,'unit'=>'px'],'selectors'=>['{{WRAPPER}} .msf-sorting-select'=>'background-size:{{SIZE}}{{UNIT}} auto']]);
        $this->add_control('select_focus_border_color',['label'=>'Focus Border Color','type'=>Controls_Manager::COLOR,'default'=>'#34A853','selectors'=>['{{WRAPPER}} .msf-sorting-select:focus'=>'border-color:{{VALUE}} !important;outline:none !important;box-shadow:0 0 0 1px {{VALUE}} !important','{{WRAPPER}} .msf-sorting-select:focus-visible'=>'border-color:{{VALUE}} !important;outline:none !important;box-shadow:0 0 0 1px {{VALUE}} !important']]);
        $this->end_controls_section();
        $this->start_controls_section('style_label',['label'=>'Label','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'label_typo','selector'=>'{{WRAPPER}} .msf-utility-label']);
        $this->add_control('label_color',['label'=>'Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-utility-label'=>'color:{{VALUE}}']]); $this->end_controls_section();
    }
    protected function render(){ $s=$this->get_settings_for_display(); $t=sanitize_html_class($s['target']??'shop');
        echo '<div class="msf-sorting-widget msf-utility" data-msf-utility="sorting" data-target="'.esc_attr($t).'" data-provider="'.esc_attr($s['provider']??'elementor_loop').'" data-apply="'.esc_attr($s['apply_type']??'ajax').'">';
        if(!empty($s['label']))echo '<label class="msf-utility-label">'.esc_html($s['label']).'</label>';
        echo '<select class="msf-sorting-select"><option value="">'.esc_html($s['placeholder']??'Sort...').'</option>';
        // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- This serializes a sorting configuration for the frontend; it does not execute a query here.
        foreach(($s['items']??[]) as $i){$payload=wp_json_encode(['orderby'=>$i['orderby']??'date','order'=>$i['order']??'DESC','meta_key'=>$i['meta_key']??'']); echo '<option value="'.esc_attr(base64_encode($payload)).'">'.esc_html($i['title']??'Sort option').'</option>';}
        echo '</select></div>';
    }
}

class MAIRAFILTERS_Elementor_Active_Filters_Widget extends \Elementor\Widget_Base {
    use MAIRAFILTERS_Elementor_Utility_Common;
    public function get_name(){return 'mairafilters_active_filters2';} public function get_title(){return 'Maira Active Filters';} public function get_icon(){return 'eicon-tags';} public function get_categories(){return ['maira-filters'];}
    protected function register_controls(){
        $this->start_controls_section('content',['label'=>'Content']); $this->mairafilters_provider_controls(); $this->add_control('label',['label'=>'Label','type'=>Controls_Manager::TEXT,'default'=>'Active filters:']); $this->end_controls_section();
        $this->start_controls_section('title_style',['label'=>'Title','tab'=>Controls_Manager::TAB_STYLE]); $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'title_typo','selector'=>'{{WRAPPER}} .msf-active-title']); $this->add_control('title_color',['label'=>'Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-active-title'=>'color:{{VALUE}}']]); $this->add_responsive_control('title_margin',['label'=>'Margin','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-active-title'=>'margin:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]); $this->end_controls_section();
        $this->start_controls_section('filters_style',['label'=>'Filters','tab'=>Controls_Manager::TAB_STYLE]); $this->add_control('filters_bg',['label'=>'Background Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-active-list'=>'background:{{VALUE}}']]); $this->add_group_control(Group_Control_Border::get_type(),['name'=>'filters_border','selector'=>'{{WRAPPER}} .msf-active-list']); $this->add_responsive_control('filters_radius',['label'=>'Border Radius','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-active-list'=>'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]); $this->add_responsive_control('filters_padding',['label'=>'Padding','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-active-list'=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]); $this->end_controls_section();
        $this->start_controls_section('items_style',['label'=>'Items','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'item_typo','selector'=>'{{WRAPPER}} .msf-active-chip']);
        $this->add_control('item_color',['label'=>'Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-active-chip'=>'color:{{VALUE}}']]);
        $this->add_control('item_bg',['label'=>'Background Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-active-chip'=>'background:{{VALUE}}']]);
        $this->add_control('item_hover_color',['label'=>'Hover Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-active-chip:hover'=>'color:{{VALUE}}']]);
        $this->add_control('item_hover_bg',['label'=>'Hover Background Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-active-chip:hover'=>'background-color:{{VALUE}}']]);
        $this->add_control('item_hover_border',['label'=>'Hover Border Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-active-chip:hover'=>'border-color:{{VALUE}}']]);
        $this->add_group_control(Group_Control_Box_Shadow::get_type(),['name'=>'item_hover_shadow','label'=>'Hover Box Shadow','selector'=>'{{WRAPPER}} .msf-active-chip:hover']);
        $this->add_responsive_control('item_padding',['label'=>'Padding','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-active-chip'=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->end_controls_section();
    }
    protected function render(){ $s=$this->get_settings_for_display(); $t=sanitize_html_class($s['target']??'shop'); echo '<div class="msf-active-filters msf-utility" data-msf-utility="active" data-target="'.esc_attr($t).'" data-provider="'.esc_attr($s['provider']??'elementor_loop').'"><span class="msf-active-title">'.esc_html($s['label']??'Active filters:').'</span><span class="msf-active-list"></span></div>'; }
}

class MAIRAFILTERS_Elementor_Active_Tags_Widget extends MAIRAFILTERS_Elementor_Active_Filters_Widget {
    public function get_name(){return 'mairafilters_active_tags';} public function get_title(){return 'Maira Active Tags';} public function get_icon(){return 'maira-icon-active-tags';}
    protected function render(){ $s=$this->get_settings_for_display(); $t=sanitize_html_class($s['target']??'shop'); echo '<div class="msf-active-filters msf-active-tags msf-utility" data-msf-utility="active" data-target="'.esc_attr($t).'" data-provider="'.esc_attr($s['provider']??'elementor_loop').'"><span class="msf-active-title">'.esc_html($s['label']??'').'</span><span class="msf-active-list"></span></div>'; }
}

class MAIRAFILTERS_Elementor_Pagination_Widget extends \Elementor\Widget_Base {
    use MAIRAFILTERS_Elementor_Utility_Common;
    public function get_name(){return 'mairafilters_pagination';} public function get_title(){return 'Maira Pagination';} public function get_icon(){return 'eicon-number-field';} public function get_categories(){return ['maira-filters'];}
    protected function register_controls(){
        $this->start_controls_section('content',['label'=>'Content']); $this->mairafilters_provider_controls(); $this->end_controls_section();
        $this->start_controls_section('controls',['label'=>'Controls']);
        $this->add_control('per_page',['label'=>'Items per page','type'=>Controls_Manager::NUMBER,'default'=>6,'min'=>1,'max'=>100]);
        $this->add_control('enable_items',['label'=>'Enable Items','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'yes']);
        $this->add_control('center_offset',['label'=>'Items center offset','type'=>Controls_Manager::NUMBER,'default'=>2,'min'=>0,'max'=>20,'condition'=>['enable_items'=>'yes']]);
        $this->add_control('edge_offset',['label'=>'Items edge offset','type'=>Controls_Manager::NUMBER,'default'=>1,'min'=>0,'max'=>20,'condition'=>['enable_items'=>'yes']]);
        $this->add_control('prev_next',['label'=>'Enable Prev/Next','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'yes']);
        $this->add_control('prev_text',['label'=>'Prev Text','type'=>Controls_Manager::TEXT,'default'=>'Prev','condition'=>['prev_next'=>'yes']]); $this->add_control('next_text',['label'=>'Next Text','type'=>Controls_Manager::TEXT,'default'=>'Next','condition'=>['prev_next'=>'yes']]);
        $this->add_control('hide_inactive',['label'=>'Hide inactive','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'yes']);
        $this->add_control('load_more',['label'=>'Enable Load More','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'']); $this->add_control('load_more_text',['label'=>'Load More Text','type'=>Controls_Manager::TEXT,'default'=>'Load More','condition'=>['load_more'=>'yes']]);
        $this->add_control('autoscroll',['label'=>'Enable autoscroll','type'=>Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'yes']); $this->add_control('top_offset',['label'=>'Provider top offset','type'=>Controls_Manager::NUMBER,'default'=>0]); $this->end_controls_section();
        $this->start_controls_section('style',['label'=>'Pagination','tab'=>Controls_Manager::TAB_STYLE]); $this->add_responsive_control('gap',['label'=>'Gap','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>0,'max'=>50]],'selectors'=>['{{WRAPPER}} .msf-utility-pagination'=>'gap:{{SIZE}}{{UNIT}}']]); $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'typo','selector'=>'{{WRAPPER}} .msf-utility-pagination button']); $this->add_control('color',['label'=>'Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-utility-pagination button'=>'color:{{VALUE}}']]); $this->add_control('active_bg',['label'=>'Active Background','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-page.is-active'=>'background:{{VALUE}}']]); $this->end_controls_section();
    }
    protected function render(){ $s=$this->get_settings_for_display();$t=sanitize_html_class($s['target']??'shop'); echo '<div class="msf-utility-pagination msf-utility" data-msf-utility="pagination" data-target="'.esc_attr($t).'" data-provider="'.esc_attr($s['provider']??'elementor_loop').'" data-per-page="'.absint($s['per_page']??6).'" data-items="'.(($s['enable_items']??'')==='yes'?'1':'0').'" data-center-offset="'.absint($s['center_offset']??2).'" data-edge-offset="'.absint($s['edge_offset']??1).'" data-prev-next="'.(($s['prev_next']??'')==='yes'?'1':'0').'" data-prev="'.esc_attr($s['prev_text']??'Prev').'" data-next="'.esc_attr($s['next_text']??'Next').'" data-hide-inactive="'.(($s['hide_inactive']??'')==='yes'?'1':'0').'" data-load-more="'.(($s['load_more']??'')==='yes'?'1':'0').'" data-load-more-text="'.esc_attr($s['load_more_text']??'Load More').'" data-autoscroll="'.(($s['autoscroll']??'')==='yes'?'1':'0').'" data-top-offset="'.esc_attr(intval($s['top_offset']??0)).'"></div>'; }
}

class MAIRAFILTERS_Elementor_Remove_Filters_Widget extends \Elementor\Widget_Base {
    use MAIRAFILTERS_Elementor_Utility_Common;
    public function get_name(){return 'mairafilters_remove_filters';} public function get_title(){return 'Maira Remove Filters';} public function get_icon(){return 'eicon-close';} public function get_categories(){return ['maira-filters'];}
    protected function register_controls(){ $this->start_controls_section('content',['label'=>'Content']); $this->mairafilters_provider_controls(); $this->add_control('text',['label'=>'Remove button text','type'=>Controls_Manager::TEXT,'default'=>'Remove filters']); $this->end_controls_section(); $this->start_controls_section('style',['label'=>'Button','tab'=>Controls_Manager::TAB_STYLE]); $this->mairafilters_button_style('.msf-remove-filters'); $this->end_controls_section(); }
    protected function render(){ $s=$this->get_settings_for_display();$t=sanitize_html_class($s['target']??'shop');echo '<button type="button" class="msf-remove-filters msf-reset" data-target="'.esc_attr($t).'">'.esc_html($s['text']??'Remove filters').'</button>'; }
}

class MAIRAFILTERS_Elementor_Active_Widget extends \Elementor\Widget_Base {
    public function get_name(){return 'mairafilters_active_legacy';} public function get_title(){return 'Maira Active Filters (Legacy)';} public function get_icon(){return 'eicon-tags';} public function get_categories(){return ['maira-filters'];}
    protected function register_controls(){
        $this->start_controls_section('content',['label'=>'Active Filters']); $this->add_control('target',['label'=>'Query ID','type'=>Controls_Manager::TEXT,'default'=>'shop']); $this->end_controls_section();
        $this->start_controls_section('style',['label'=>'Chips','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_control('bg',['label'=>'Background','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-active-chip'=>'background:{{VALUE}}']]); $this->add_control('color',['label'=>'Text Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-active-chip'=>'color:{{VALUE}}']]); $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'typo','selector'=>'{{WRAPPER}} .msf-active-chip']); $this->end_controls_section();
    }
    protected function render(){ $s=$this->get_settings_for_display(); echo wp_kses( do_shortcode('[mairafilters_active_filters target="'.esc_attr( sanitize_html_class( $s['target'] ) ).'"]'), MAIRAFILTERS_Plugin::frontend_allowed_html() ); }
}

class MAIRAFILTERS_Elementor_Controls_Widget extends \Elementor\Widget_Base {
    public function get_name(){return 'mairafilters_controls';} public function get_title(){return 'Maira Apply / Reset';} public function get_icon(){return 'eicon-button';} public function get_categories(){return ['maira-filters'];}
    protected function register_controls(){
        $this->start_controls_section('content',['label'=>'Controls']);
        $this->add_control('target',['label'=>'Query ID','type'=>Controls_Manager::TEXT,'default'=>'shop','description'=>'Set the exact same Query ID on all filters and on the target Loop Grid / Posts / Products widget.']);
        $this->add_control('apply_text',['label'=>'Apply Text','type'=>Controls_Manager::TEXT,'default'=>'Apply Filters']);
        $this->add_control('reset_text',['label'=>'Reset Text','type'=>Controls_Manager::TEXT,'default'=>'Reset Filters']);
        $this->end_controls_section();
        $this->start_controls_section('style',['label'=>'Buttons','tab'=>Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('gap',['label'=>'Gap','type'=>Controls_Manager::SLIDER,'range'=>['px'=>['min'=>0,'max'=>60]],'selectors'=>['{{WRAPPER}} .msf-external-controls'=>'gap:{{SIZE}}{{UNIT}}']]);
        $this->add_group_control(Group_Control_Typography::get_type(),['name'=>'typo','selector'=>'{{WRAPPER}} .msf-external-controls button']);
        $this->add_control('apply_bg',['label'=>'Apply Background','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-external-apply'=>'background:{{VALUE}};border-color:{{VALUE}}']]);
        $this->add_control('apply_color',['label'=>'Apply Text Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-external-apply'=>'color:{{VALUE}}']]);
        $this->add_control('reset_bg',['label'=>'Reset Background','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-reset'=>'background:{{VALUE}}']]);
        $this->add_control('reset_color',['label'=>'Reset Text Color','type'=>Controls_Manager::COLOR,'selectors'=>['{{WRAPPER}} .msf-reset'=>'color:{{VALUE}}']]);
        $this->add_responsive_control('padding',['label'=>'Padding','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-external-controls button'=>'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->add_group_control(Group_Control_Border::get_type(),['name'=>'buttons_border','selector'=>'{{WRAPPER}} .msf-external-controls button']);
        $this->add_responsive_control('radius',['label'=>'Border Radius','type'=>Controls_Manager::DIMENSIONS,'selectors'=>['{{WRAPPER}} .msf-external-controls button'=>'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}']]);
        $this->end_controls_section();
    }
    protected function render(){
        $s=$this->get_settings_for_display(); $target=sanitize_html_class($s['target']??'shop'); if(!$target)$target='shop';
        echo '<div class="msf-external-controls" data-target="'.esc_attr($target).'"><button type="button" class="msf-external-apply">'.esc_html($s['apply_text']).'</button><button type="button" class="msf-reset" data-target="'.esc_attr($target).'">'.esc_html($s['reset_text']).'</button></div>';
    }
}
