<?php
if (!defined('ABSPATH')) exit;

final class MAIRAFILTERS_Plugin {
    private static $instance;
    public static function instance(){ return self::$instance ?: (self::$instance = new self()); }

    /**
     * Allowed markup for frontend filter/results HTML.
     * Dynamic values are escaped before rendering; this list is used at final output boundaries.
     */
    public static function frontend_allowed_html(){
        $common = [
            'id'=>true,'class'=>true,'style'=>true,'title'=>true,'role'=>true,'hidden'=>true,'tabindex'=>true,'for'=>true,
            'aria-label'=>true,'aria-hidden'=>true,'aria-expanded'=>true,'aria-pressed'=>true,
            'data-target'=>true,'data-value'=>true,'data-term-id'=>true,'data-option-label'=>true,'data-filter-id'=>true,'data-msf-filter'=>true,'data-msf-provider'=>true,'data-msf-provider-kind'=>true,'data-msf-post-type'=>true,'data-msf-query-id'=>true,'data-msf-no-results'=>true,
            'data-parent'=>true,'data-term-group'=>true,'data-depth'=>true,'data-behavior'=>true,'data-provider'=>true,'data-source'=>true,'data-type'=>true,'data-current'=>true,'data-selected'=>true,'data-operator'=>true,'data-apply'=>true,'data-apply-on'=>true,
            'data-deselect'=>true,'data-more'=>true,'data-less'=>true,'data-more-enabled'=>true,'data-visible-items'=>true,'data-date-format'=>true,
            'data-min'=>true,'data-max'=>true,'data-period-type'=>true,'data-button-text'=>true,
            'data-start-end'=>true,'data-start-format'=>true,'data-separator'=>true,'data-end-format'=>true,
            'data-raw'=>true,'data-level'=>true,'data-taxonomy'=>true,'data-msf-radio-deselect'=>true,'data-prefix'=>true,'data-suffix'=>true,'data-decimals'=>true,'data-decimal-sep'=>true,'data-thousand-sep'=>true,'data-input-separators'=>true,'data-min-chars'=>true,'data-debounce'=>true,'data-search-typing'=>true,'data-archive-context'=>true,'data-archive-taxonomy'=>true,'data-archive-term'=>true,
            'data-msf-results-shell'=>true,'data-post-type'=>true,'data-per-page'=>true,
            'data-orderby'=>true,'data-order'=>true,'data-pagination'=>true,'data-page'=>true,
            'data-msf-utility'=>true,'data-empty-text'=>true,'data-items'=>true,'data-center-offset'=>true,'data-edge-offset'=>true,'data-prev-next'=>true,'data-prev'=>true,'data-next'=>true,'data-hide-inactive'=>true,'data-load-more'=>true,'data-load-more-text'=>true,'data-autoscroll'=>true,'data-top-offset'=>true,
        ];
        return [
            'div'=>$common,'span'=>$common,'label'=>$common,'nav'=>$common,'article'=>$common,
            'strong'=>$common,'em'=>$common,'small'=>$common,'p'=>$common,'h3'=>$common,
            'button'=>array_merge($common,['type'=>true,'disabled'=>true]),
            'input'=>array_merge($common,['type'=>true,'name'=>true,'value'=>true,'checked'=>true,'placeholder'=>true,'autocomplete'=>true,'readonly'=>true,'inputmode'=>true,'min'=>true,'max'=>true,'step'=>true]),
            'select'=>array_merge($common,['name'=>true,'multiple'=>true,'disabled'=>true]),
            'option'=>array_merge($common,['value'=>true,'selected'=>true,'disabled'=>true]),
            'a'=>array_merge($common,['href'=>true,'rel'=>true,'target'=>true]),
            'img'=>array_merge($common,['src'=>true,'alt'=>true,'width'=>true,'height'=>true,'loading'=>true,'decoding'=>true,'srcset'=>true,'sizes'=>true]),
            'svg'=>array_merge($common,['xmlns'=>true,'viewbox'=>true,'width'=>true,'height'=>true,'fill'=>true]),
            'path'=>['d'=>true,'fill'=>true,'stroke'=>true,'stroke-width'=>true],
            'g'=>$common,'use'=>array_merge($common,['href'=>true,'xlink:href'=>true]),
            'ul'=>$common,'ol'=>$common,'li'=>$common,'br'=>[],'i'=>$common,
        ];
    }

    private function __construct(){
        add_action('init',[$this,'register_cpt']);
        add_action('add_meta_boxes',[$this,'add_metaboxes']);
        add_action('save_post_mairafilters_filter',[$this,'save_filter']);
        add_action('admin_enqueue_scripts',[$this,'admin_assets']);
        add_action('elementor/editor/after_enqueue_styles',[$this,'elementor_editor_icon_assets']);
        add_action('elementor/preview/enqueue_styles',[$this,'elementor_preview_assets']);
        add_action('elementor/preview/enqueue_scripts',[$this,'elementor_preview_assets']);
        add_action('elementor/frontend/after_enqueue_styles',[$this,'elementor_preview_assets']);
        add_action('elementor/frontend/after_enqueue_scripts',[$this,'elementor_preview_assets']);
        add_action('wp_enqueue_scripts',[$this,'register_front_assets']);
        add_action('wp_ajax_mairafilters_query',[$this,'ajax_query']);
        add_action('wp_ajax_nopriv_mairafilters_query',[$this,'ajax_query']);
        add_action('wp_ajax_mairafilters_provider_query',[$this,'ajax_provider_query']);
        add_action('wp_ajax_nopriv_mairafilters_provider_query',[$this,'ajax_provider_query']);
        add_action('elementor/element/after_section_end',[$this,'elementor_provider_controls'],10,3);
        add_action('elementor/frontend/widget/before_render',[$this,'elementor_provider_render_attributes']);
        add_shortcode('mairafilters_filter',[$this,'filter_shortcode']);
        add_shortcode('mairafilters_results',[$this,'results_shortcode']);
        add_shortcode('mairafilters_active_filters',[$this,'active_filters_shortcode']);
        add_filter('manage_mairafilters_filter_posts_columns',[$this,'columns']);
        add_action('manage_mairafilters_filter_posts_custom_column',[$this,'column_content'],10,2);
        add_action('admin_menu',[$this,'submenu']);
        add_action('wp_enqueue_scripts',[$this,'frontend_settings_css'],20);
        add_action('elementor/widgets/register',[$this,'register_elementor_widgets']);
        add_action('elementor/elements/categories_registered',[$this,'elementor_category']);
        add_filter('document_title_parts',[$this,'seo_document_title_parts'],99);
        add_action('wp_head',[$this,'seo_meta_description'],5);
    }

    public function register_cpt(){
        register_post_type('mairafilters_filter',[
            'labels'=>[
                'name'=>'Smart Filters','singular_name'=>'Smart Filter','menu_name'=>'Smart Filters',
                'add_new'=>'Add New','add_new_item'=>'Add New Filter','edit_item'=>'Edit Filter',
                'new_item'=>'New Filter','view_item'=>'View Filter','search_items'=>'Search Filters',
                'not_found'=>'No filters found','all_items'=>'All Filters'
            ],
            'public'=>false,'show_ui'=>true,'show_in_menu'=>true,'menu_icon'=>'dashicons-filter',
            'menu_position'=>58,'supports'=>['title'],'capability_type'=>'post','map_meta_cap'=>true
        ]);
    }

    public function submenu(){
        add_submenu_page('edit.php?post_type=mairafilters_filter','Settings','Settings','manage_options','mairafilters-settings',[$this,'settings_page']);
    }

    private function global_defaults(){
        return [
            'providers'=>[
                'mairafilters'=>1,'elementor_loop'=>1,'elementor_posts'=>1,'elementor_portfolio'=>1,
                'elementor_products'=>1,'elementor_archive'=>1,'elementor_archive_products'=>1,
            ],
            'index_enabled'=>0,'auto_reindex'=>0,'index_post_types'=>['post','page','product'],
            'url_type'=>'plain','rewrite_post_types'=>['post','product','e-floating-buttons'],'taxonomy_url_value'=>'id','custom_url_symbols'=>0,
            'url_provider_delimiter'=>':','url_terms_separator'=>';','url_key_value_delimiter'=>':','url_value_separator'=>',','url_suffix_separator'=>'!',
            'url_aliases'=>0,'url_alias_preview'=>0,'url_alias_map'=>'','seo_enabled'=>0,'seo_rules'=>[],
            'ajax_request_type'=>'default','ajax_signatures'=>0,
            'tabindex_enabled'=>1,'focus_color'=>'#34A853',
            'preloader_enabled'=>1,'preloader_fixed'=>0,'preloader_edge_gap'=>80,
            'preloader_type'=>'circle_clip_growing','preloader_size'=>45,'preloader_color'=>'#34A853',
            'preloader_plane'=>0,'preloader_padding'=>10,'preloader_radius'=>5,'preloader_bg'=>'#ffffff',
            'hide_out_of_stock'=>0,'pagination_container'=>'.woocommerce-pagination','pagination_item'=>'.woocommerce-pagination a.page-numbers',
        ];
    }

    public function get_global_settings(){
        $saved=get_option('mairafilters_global_settings',[]);
        $d=$this->global_defaults();
        if(!is_array($saved)) $saved=[];
        $out=wp_parse_args($saved,$d);
        $out['providers']=wp_parse_args(is_array($saved['providers']??null)?$saved['providers']:[],$d['providers']);
        // Recovery guard: older settings-tab saves could accidentally zero every provider because
        // only the active tab fields were posted. If that happened, restore the stable provider set.
        $enabled_provider_count=0;
        foreach(array_keys($d['providers']) as $provider_key){ if(!empty($out['providers'][$provider_key])) $enabled_provider_count++; }
        if($enabled_provider_count===0){
            $out['providers']=$d['providers'];
            $saved['providers']=$d['providers'];
            update_option('mairafilters_global_settings',array_merge($saved,['providers'=>$d['providers']]),false);
        }
        $out['index_post_types']=is_array($out['index_post_types'])?$out['index_post_types']:$d['index_post_types'];
        $out['seo_rules']=is_array($out['seo_rules'])?$out['seo_rules']:[];
        return $out;
    }

    public function provider_options(){
        $all=[
            'mairafilters'=>'Maira Filters Results Grid',
            'elementor_loop'=>'Elementor Pro Loop Grid',
            'elementor_posts'=>'Elementor Pro Posts',
            'elementor_portfolio'=>'Elementor Pro Portfolio',
            'elementor_products'=>'Elementor Pro Products',
            'elementor_archive'=>'Elementor Pro Archive',
            'elementor_archive_products'=>'Elementor Pro Archive Products',
        ];
        $g=$this->get_global_settings();
        return array_filter($all,static fn($label,$key)=>!empty($g['providers'][$key]),ARRAY_FILTER_USE_BOTH);
    }

    private function provider_key_for_widget_name($name){
        $map=[
            'loop-grid'=>'elementor_loop','posts'=>'elementor_posts','portfolio'=>'elementor_portfolio',
            'woocommerce-products'=>'elementor_products','products'=>'elementor_products',
            'archive-posts'=>'elementor_archive','archive-products'=>'elementor_archive_products',
            'woocommerce-archive-products'=>'elementor_archive_products','woocommerce-products-archive'=>'elementor_archive_products',
            'woocommerce-archive-products-deprecated'=>'elementor_archive_products','archive-products-deprecated'=>'elementor_archive_products'
        ];
        return $map[$name]??'';
    }

    private function sanitize_global_settings($in,$tab=''){
        $d=$this->global_defaults();
        $current=$this->get_global_settings();
        $o=wp_parse_args(is_array($current)?$current:[],$d);
        $tab=sanitize_key($tab);

        if($tab==='general'){
            $o['providers']=$d['providers'];
            foreach(array_keys($d['providers']) as $k) $o['providers'][$k]=empty($in['providers'][$k])?0:1;
        }

        if($tab==='indexer'){
            $o['index_enabled']=empty($in['index_enabled'])?0:1;
            $o['auto_reindex']=empty($in['auto_reindex'])?0:1;
            $o['index_post_types']=array_values(array_filter(array_map('sanitize_key',(array)($in['index_post_types']??[])),static fn($v)=>$v==='user'||post_type_exists($v)||$v==='e-floating-buttons'));
        }

        if($tab==='url'){
            $o['url_type']=in_array(($in['url_type']??''),['plain','permalink'],true)?$in['url_type']:'plain';
            $o['rewrite_post_types']=array_values(array_filter(array_map('sanitize_key',(array)($in['rewrite_post_types']??[])),static fn($v)=>in_array($v,['post','product','e-floating-buttons'],true)));
            $o['taxonomy_url_value']=in_array(($in['taxonomy_url_value']??''),['id','slug'],true)?$in['taxonomy_url_value']:'id';
            $o['custom_url_symbols']=empty($in['custom_url_symbols'])?0:1;
            foreach(['url_provider_delimiter','url_terms_separator','url_key_value_delimiter','url_value_separator','url_suffix_separator'] as $sym_key){
                $val=(string)($in[$sym_key]??($o[$sym_key]??$d[$sym_key]));
                $o[$sym_key]=mb_substr(wp_strip_all_tags($val),0,3);
                if($o[$sym_key]==='') $o[$sym_key]=$d[$sym_key];
            }
            $o['url_aliases']=empty($in['url_aliases'])?0:1;
            $o['url_alias_preview']=empty($in['url_alias_preview'])?0:1;
            $o['url_alias_map']=sanitize_textarea_field($in['url_alias_map']??($o['url_alias_map']??''));
        }

        if($tab==='seo'){
            $o['seo_enabled']=empty($in['seo_enabled'])?0:1;
            $rules=[];
            foreach((array)($in['seo_rules']??[]) as $r){
                if(!is_array($r)) continue;
                $page=sanitize_title($r['page_slug']??''); if(!$page) continue;
                $filters=array_values(array_slice(array_filter(array_map('absint',(array)($r['filters']??[]))),0,3));
                $rules[]=[
                    'page_slug'=>$page,'provider'=>sanitize_key($r['provider']??'elementor_loop'),
                    'query_id'=>sanitize_html_class($r['query_id']??''),'filters'=>$filters,
                    'title'=>sanitize_text_field($r['title']??''),'description'=>sanitize_textarea_field($r['description']??'')
                ];
            }
            $o['seo_rules']=$rules;
        }

        if($tab==='ajax'){
            $o['ajax_request_type']=in_array(($in['ajax_request_type']??''),['default','referrer','self'],true)?$in['ajax_request_type']:'default';
            $o['ajax_signatures']=empty($in['ajax_signatures'])?0:1;
        }

        if($tab==='accessibility'){
            $o['tabindex_enabled']=empty($in['tabindex_enabled'])?0:1;
            $o['focus_color']=sanitize_hex_color($in['focus_color']??'')?:($o['focus_color']??$d['focus_color']);
        }

        if($tab==='preloader'){
            $o['preloader_enabled']=empty($in['preloader_enabled'])?0:1;
            $o['preloader_fixed']=empty($in['preloader_fixed'])?0:1;
            $o['preloader_plane']=empty($in['preloader_plane'])?0:1;
            $o['preloader_edge_gap']=max(0,min(500,absint($in['preloader_edge_gap']??($o['preloader_edge_gap']??80))));
            $types=['circle_clip_growing','circle_clip','circle','lines_wave','lines_pulse','dots_pulse','dots_circle','dots_elastic','wordpress'];
            $o['preloader_type']=in_array(($in['preloader_type']??''),$types,true)?$in['preloader_type']:($o['preloader_type']??'circle_clip_growing');
            $o['preloader_size']=max(12,min(160,absint($in['preloader_size']??($o['preloader_size']??45))));
            $o['preloader_color']=sanitize_hex_color($in['preloader_color']??'')?:($o['preloader_color']??$d['preloader_color']);
            $o['preloader_padding']=max(0,min(80,absint($in['preloader_padding']??($o['preloader_padding']??10))));
            $o['preloader_radius']=max(0,min(80,absint($in['preloader_radius']??($o['preloader_radius']??5))));
            $o['preloader_bg']=sanitize_hex_color($in['preloader_bg']??'')?:($o['preloader_bg']??$d['preloader_bg']);
        }

        if($tab==='compatibility'){
            $o['hide_out_of_stock']=empty($in['hide_out_of_stock'])?0:1;
            $o['pagination_container']=sanitize_text_field($in['pagination_container']??($o['pagination_container']??$d['pagination_container']));
            $o['pagination_item']=sanitize_text_field($in['pagination_item']??($o['pagination_item']??$d['pagination_item']));
        }

        return $o;
    }

    private function generate_filter_sitemap($g){
        $upload=wp_upload_dir(); if(!empty($upload['error'])) return '';
        $dir=trailingslashit($upload['basedir']).'maira-filters/xml'; wp_mkdir_p($dir);
        $file=$dir.'/sitemap.xml';
        $urls=[];
        foreach((array)$g['seo_rules'] as $r){
            $url=home_url('/'.trim($r['page_slug'],'/').'/');
            if(!empty($r['filters'])) $url=add_query_arg('mairafilters_rule',implode('-',array_map('absint',$r['filters'])),$url);
            $urls[]=$url;
        }
        $xml="<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
        foreach(array_unique($urls) as $u) $xml.='  <url><loc>'.esc_xml($u)."</loc></url>\n";
        $xml.="</urlset>\n";
        require_once ABSPATH . 'wp-admin/includes/file.php';
        global $wp_filesystem;
        if(!WP_Filesystem() || !$wp_filesystem) return '';
        if(!$wp_filesystem->put_contents($file,$xml,FS_CHMOD_FILE)) return '';
        return trailingslashit($upload['baseurl']).'maira-filters/xml/sitemap.xml';
    }

    public function settings_page(){
        if(!current_user_can('manage_options')) return;
        $tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'general';
        if(isset($_POST['mairafilters_global_save'])){
            check_admin_referer('mairafilters_global_settings','mairafilters_global_nonce');
            // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Each setting is sanitized by sanitize_global_settings() according to its field type.
            $g=$this->sanitize_global_settings(wp_unslash($_POST['mairafilters_global']??[]),$tab);
            update_option('mairafilters_global_settings',$g,false);
            if(!empty($g['seo_enabled'])) $this->generate_filter_sitemap($g);
            echo '<div class="notice notice-success is-dismissible"><p>Maira Filters settings saved.</p></div>';
        }
        $g=$this->get_global_settings();
        $tabs=['general'=>'General Settings','indexer'=>'Indexer Settings','url'=>'URL Structure Settings','seo'=>'SEO Rules Settings','ajax'=>'Ajax Request Settings','accessibility'=>'Accessibility Settings','preloader'=>'Provider Preloader','compatibility'=>'Compatibility'];
        if(!isset($tabs[$tab]))$tab='general';
        echo '<div class="wrap msf-settings-wrap"><h1>Maira Filters</h1><div class="msf-settings-shell"><nav class="msf-settings-nav"><strong>Maira Filters</strong>';
        foreach($tabs as $k=>$label){$url=admin_url('edit.php?post_type=mairafilters_filter&page=mairafilters-settings&tab='.$k);echo '<a class="'.esc_attr($tab===$k?'is-active':'').'" href="'.esc_url($url).'">'.esc_html($label).'</a>';}
        echo '</nav><main class="msf-settings-main"><form method="post">'; wp_nonce_field('mairafilters_global_settings','mairafilters_global_nonce');
        if($tab==='general') $this->settings_general($g);
        elseif($tab==='indexer') $this->settings_indexer($g);
        elseif($tab==='url') $this->settings_url($g);
        elseif($tab==='seo') $this->settings_seo($g);
        elseif($tab==='ajax') $this->settings_ajax($g);
        elseif($tab==='accessibility') $this->settings_accessibility($g);
        elseif($tab==='preloader') $this->settings_preloader($g);
        elseif($tab==='compatibility') $this->settings_compatibility($g);
        if($tab!=='seo') submit_button('Save Settings','primary','mairafilters_global_save');
        echo '</form></main></div></div>';
    }

    private function setting_toggle($label,$key,$g,$help=''){
        echo '<div class="msf-setting-row"><div><strong>'.esc_html($label).'</strong>'.($help?'<p>'.esc_html($help).'</p>':'').'</div><label class="msf-switch"><input type="checkbox" name="mairafilters_global['.esc_attr($key).']" value="1" '.checked(!empty($g[$key]),true,false).'><span></span></label></div>';
    }
    private function settings_general($g){
        echo '<h2>Enabled providers</h2><p class="description">Choose the content widgets/areas that Maira Filters can target.</p><div class="msf-provider-grid">';
        $all=['mairafilters'=>'Maira Filters Results Grid','elementor_loop'=>'Elementor Pro Loop Grid','elementor_posts'=>'Elementor Pro Posts','elementor_portfolio'=>'Elementor Pro Portfolio','elementor_products'=>'Elementor Pro Products','elementor_archive'=>'Elementor Pro Archive','elementor_archive_products'=>'Elementor Pro Archive Products'];
        foreach($all as $k=>$label) echo '<label><span>'.esc_html($label).'</span><span class="msf-switch"><input type="checkbox" name="mairafilters_global[providers]['.esc_attr($k).']" value="1" '.checked(!empty($g['providers'][$k]),true,false).'><span></span></span></label>';
        echo '</div><div class="notice notice-info inline"><p>Disabled providers are removed from new Maira Filters filter widget provider dropdowns and their provider controls are not injected into Elementor.</p></div>';
    }
    private function settings_indexer($g){
        // Match the progressive Indexer UI: only the master toggle is visible initially.
        echo '<div class="msf-indexer-settings">';
        $this->setting_toggle('Use Indexed filters','index_enabled',$g,'Enable indexed filters functionality');
        echo '<div id="msf-indexer-extra" '.(empty($g['index_enabled'])?'style="display:none"':'').'>';
        $this->setting_toggle('Use auto re-indexing','auto_reindex',$g,'Auto re-indexing data when changing posts or filters');
        echo '<div class="msf-setting-block msf-index-post-types"><h3>Index Post Types</h3><p class="description">List post types that will be indexed</p><div class="msf-index-type-grid">';
        $types=[
            'post'=>'Posts',
            'page'=>'Pages',
            'e-floating-buttons'=>'Floating Elements',
            'product'=>'Products',
            'user'=>'Users',
        ];
        foreach($types as $key=>$label){
            $checked=in_array($key,(array)$g['index_post_types'],true);
            echo '<label><span>'.esc_html($label).'</span><span class="msf-switch"><input type="checkbox" name="mairafilters_global[index_post_types][]" value="'.esc_attr($key).'" '.checked($checked,true,false).'><span></span></span></label>';
        }
        echo '</div></div></div></div>';
        $mairafilters_inline_script = 'document.addEventListener("DOMContentLoaded",function(){var master=document.querySelector("input[name=\"mairafilters_global[index_enabled]\"]");var extra=document.getElementById("msf-indexer-extra");if(!master||!extra)return;function sync(){extra.style.display=master.checked?"block":"none";}master.addEventListener("change",sync);sync();});'; wp_add_inline_script( 'mairafilters-admin', $mairafilters_inline_script );
    }
    private function settings_url($g){
        echo '<div class="msf-url-settings">';
        echo '<div class="msf-setting-block msf-url-type"><h2>URL Structure Type</h2><p class="description">List of URL structure types</p>';
        echo '<label class="msf-radio-line"><input type="radio" name="mairafilters_global[url_type]" value="plain" '.checked($g['url_type'],'plain',false).'> Plain</label>';
        echo '<label class="msf-radio-line"><input type="radio" name="mairafilters_global[url_type]" value="permalink" '.checked($g['url_type'],'permalink',false).'> Permalink</label></div>';

        echo '<div id="msf-rewritable-types" '.($g['url_type']==='plain'?'style="display:none"':'').'>';
        echo '<div class="msf-setting-block msf-rewrite-types"><h3>Rewritable Post Types</h3><p class="description">Post Types and their Taxonomies for which permalinks will be rewritten</p><div class="msf-index-type-grid">';
        $rewrite_types=['post'=>'Posts','e-floating-buttons'=>'Floating Elements','product'=>'Products'];
        foreach($rewrite_types as $key=>$label){
            $checked=in_array($key,(array)$g['rewrite_post_types'],true);
            echo '<label><span>'.esc_html($label).'</span><span class="msf-switch"><input type="checkbox" name="mairafilters_global[rewrite_post_types][]" value="'.esc_attr($key).'" '.checked($checked,true,false).'><span></span></span></label>';
        }
        echo '</div></div></div>';

        echo '<div class="msf-setting-row"><div><strong>Taxonomy term name type in URL</strong></div><select name="mairafilters_global[taxonomy_url_value]"><option value="id" '.selected($g['taxonomy_url_value'],'id',false).'>ID</option><option value="slug" '.selected($g['taxonomy_url_value'],'slug',false).'>Slug</option></select></div>';

        $this->setting_toggle('Use Custom URL Symbols','custom_url_symbols',$g);
        echo '<div id="msf-custom-url-symbols" '.(empty($g['custom_url_symbols'])?'style="display:none"':'').' class="msf-url-symbols">';
        $symbols=[
            'url_provider_delimiter'=>'Provider/Query ID delimiter',
            'url_terms_separator'=>'Terms & Meta items separator',
            'url_key_value_delimiter'=>'Key/Value delimiter',
            'url_value_separator'=>'Value elements separator',
            'url_suffix_separator'=>'Query var suffix separator',
        ];
        foreach($symbols as $key=>$label){
            echo '<div class="msf-setting-row msf-symbol-row"><div><span>'.esc_html($label).'</span></div><input type="text" maxlength="3" name="mairafilters_global['.esc_attr($key).']" value="'.esc_attr($g[$key]).'"></div>';
        }
        echo '</div>';

        $this->setting_toggle('Use URL Aliases','url_aliases',$g,'Allow to replace selected parts of the filtered URLs with any alias words you want');
        echo '<div id="msf-url-aliases" '.(empty($g['url_aliases'])?'style="display:none"':'').'>';
        echo '<textarea id="msf-url-alias-map" name="mairafilters_global[url_alias_map]" hidden>'.esc_textarea($g['url_alias_map']).'</textarea>';
        echo '<div id="msf-alias-list" class="msf-alias-list"></div>';
        echo '<div class="msf-alias-actions"><button type="button" class="button" id="msf-add-alias">Add new alias</button>';
        echo '<label class="msf-alias-preview-switch"><span class="msf-switch"><input type="checkbox" name="mairafilters_global[url_alias_preview]" value="1" '.checked(!empty($g['url_alias_preview']),true,false).'><span></span></span> See how the aliases will look</label></div>';
        echo '<div id="msf-alias-preview" '.(empty($g['url_alias_preview'])?'style="display:none"':'').' class="msf-alias-preview"><input type="text" class="widefat" readonly value="'.esc_attr(home_url('/page/jsf/provider:1/tax/category:1;post_tag:2/meta/meta-key:data-1/')).'"><p class="description">Preview updates from the alias pairs above.</p></div>';
        echo '<div class="msf-alias-warning"><strong>For URL aliases to work correctly, both the Needle and Replacement values must be unique and must not appear elsewhere in the URL.</strong><br>Additionally, the following characters are not allowed in either field:<br><code>&lt;</code>, <code>&gt;</code>, <code>#</code>, <code>%</code>, <code>{</code>, <code>}</code>, <code>`</code>, <code>"</code>, <code>\</code>, <code>|</code>, <code>^</code></div>';
        echo '</div></div>';

        $mairafilters_inline_script = 'document.addEventListener("DOMContentLoaded",function(){
'
            .'const typeRadios=[...document.querySelectorAll("input[name=\"mairafilters_global[url_type]\"]")],rew=document.getElementById("msf-rewritable-types");function syncType(){const v=typeRadios.find(x=>x.checked)?.value||"plain";if(rew)rew.style.display=v==="permalink"?"block":"none";}typeRadios.forEach(x=>x.addEventListener("change",syncType));syncType();
'
            .'const symToggle=document.querySelector("input[name=\"mairafilters_global[custom_url_symbols]\"]"),sym=document.getElementById("msf-custom-url-symbols");function syncSym(){if(sym)sym.style.display=symToggle&&symToggle.checked?"block":"none";}symToggle?.addEventListener("change",syncSym);syncSym();
'
            .'const aliasToggle=document.querySelector("input[name=\"mairafilters_global[url_aliases]\"]"),aliasBox=document.getElementById("msf-url-aliases"),map=document.getElementById("msf-url-alias-map"),list=document.getElementById("msf-alias-list"),add=document.getElementById("msf-add-alias"),previewToggle=document.querySelector("input[name=\"mairafilters_global[url_alias_preview]\"]"),preview=document.getElementById("msf-alias-preview");
'
            .'function syncAliasBox(){if(aliasBox)aliasBox.style.display=aliasToggle&&aliasToggle.checked?"block":"none";}aliasToggle?.addEventListener("change",syncAliasBox);syncAliasBox();
'
            .'function rowsFromMap(){return (map?.value||"").split(/\r?\n/).map(x=>x.trim()).filter(Boolean).map(line=>{const i=line.indexOf("=");return i<0?[line,""]:[line.slice(0,i),line.slice(i+1)]});}
'
            .'function row(n="",r=""){const d=document.createElement("div");d.className="msf-alias-row";d.innerHTML=`<span class="msf-alias-handle">☰</span><input type="text" class="msf-alias-needle" placeholder="Needle"><input type="text" class="msf-alias-replacement" placeholder="Replacement"><button type="button" class="button-link-delete msf-alias-delete" aria-label="Delete alias">✕</button>`;d.querySelector(".msf-alias-needle").value=n;d.querySelector(".msf-alias-replacement").value=r;return d;}
'
            .'function ensureRows(){if(!list)return;list.innerHTML="";const rows=rowsFromMap();(rows.length?rows:[["",""]]).forEach(x=>list.appendChild(row(x[0],x[1])));}
'
            .'function syncMap(){if(!map||!list)return;map.value=[...list.querySelectorAll(".msf-alias-row")].map(r=>{const a=r.querySelector(".msf-alias-needle").value.trim(),b=r.querySelector(".msf-alias-replacement").value.trim();return a||b?a+"="+b:""}).filter(Boolean).join("\n");syncPreview();}
'
            .'function syncPreview(){if(!preview)return;preview.style.display=previewToggle&&previewToggle.checked?"block":"none";const inp=preview.querySelector("input");if(!inp)return;let u=`'.esc_js(home_url('/page/jsf/provider:1/tax/category:1;post_tag:2/meta/meta-key:data-1/')).'`;rowsFromMap().forEach(([a,b])=>{if(a&&b)u=u.split(a).join(b)});inp.value=u;}
'
            .'ensureRows();add?.addEventListener("click",()=>{list.appendChild(row());syncMap();});list?.addEventListener("click",e=>{if(e.target.closest(".msf-alias-delete")){e.target.closest(".msf-alias-row")?.remove();if(!list.children.length)list.appendChild(row());syncMap();}});list?.addEventListener("input",syncMap);previewToggle?.addEventListener("change",syncPreview);syncPreview();
'
            .'const form=map?.closest("form");form?.addEventListener("submit",syncMap);
'
        .'});'; wp_add_inline_script( 'mairafilters-admin', $mairafilters_inline_script );
    }
    private function settings_seo($g){
        echo '<div class="msf-seo-settings">';
        $this->setting_toggle('Use SEO & Sitemap Rules','seo_enabled',$g,'Configure rules to generate filters specific sitemaps');

        $filters=[];
        foreach(get_posts(['post_type'=>'mairafilters_filter','numberposts'=>-1,'post_status'=>'publish','orderby'=>'title','order'=>'ASC']) as $p){
            $m=$this->get_filter($p->ID);
            $filters[$p->ID]=[
                'label'=>$p->post_title ?: ('Filter #'.$p->ID),
                'type'=>$m['type'] ?? '',
                'query_var'=>$m['query_var'] ?? '',
            ];
        }
        $providers=$this->provider_options();
        $rules=is_array($g['seo_rules'])?$g['seo_rules']:[];
        $sitemap=$this->generate_filter_sitemap($g);

        echo '<div id="msf-seo-extra" '.(empty($g['seo_enabled'])?'style="display:none"':'').'>';
        echo '<div id="msf-seo-rules" class="msf-seo-rules">';
        foreach($rules as $i=>$r){ $this->render_seo_rule($i,$r,$filters,$providers); }
        echo '</div>';
        echo '<div class="msf-seo-addbar"><button type="button" class="button" id="msf-add-rule">Add Rule</button></div>';
        echo '<div class="msf-seo-save-row">';
        submit_button('Save Rules','primary','mairafilters_global_save',false);
        if($sitemap){
            echo '<div class="msf-seo-sitemap-row"><input id="msf-sitemap-url" type="text" readonly value="'.esc_attr($sitemap).'"><button type="button" class="button msf-copy-sitemap" title="Copy sitemap URL" aria-label="Copy sitemap URL"><span class="dashicons dashicons-admin-page" aria-hidden="true"></span></button></div>';
        }
        echo '</div></div></div>';

        $filter_json=[];
        foreach($filters as $id=>$data){$filter_json[(string)$id]=['label'=>$data['label'],'type'=>$data['type'],'query_var'=>$data['query_var']];}
        $provider_json=$providers;
        $mairafilters_inline_script = 'document.addEventListener("DOMContentLoaded",function(){
            const master=document.querySelector("input[name=\"mairafilters_global[seo_enabled]\"]"), extra=document.getElementById("msf-seo-extra"), box=document.getElementById("msf-seo-rules"), add=document.getElementById("msf-add-rule");
            const FILTERS='.wp_json_encode($filter_json).', PROVIDERS='.wp_json_encode($provider_json).';
            function esc(s){const d=document.createElement("div");d.textContent=String(s??"");return d.innerHTML;}
            function syncMaster(){if(extra)extra.style.display=(master&&master.checked)?"block":"none";} if(master){master.addEventListener("change",syncMaster);syncMaster();}
            function ruleCount(){return box?box.querySelectorAll(".msf-seo-rule").length:0;}
            function filterOptions(selected){let h="<option value=\"\">Filter</option>";Object.entries(FILTERS).forEach(([id,f])=>{h+="<option value=\""+esc(id)+"\""+(String(selected)===String(id)?" selected":"")+">"+esc(f.label)+"</option>"});return h;}
            function providerOptions(selected){let h="<option value=\"\"></option>";Object.entries(PROVIDERS).forEach(([id,label])=>{h+="<option value=\""+esc(id)+"\""+(String(selected)===String(id)?" selected":"")+">"+esc(label)+"</option>"});return h;}
            function filterRow(i,id=""){return `<div class="msf-seo-filter-row"><select class="widefat msf-seo-filter-select" name="mairafilters_global[seo_rules][${i}][filters][]">${filterOptions(id)}</select><button type="button" class="msf-seo-filter-remove" aria-label="Remove filter" title="Delete"><span class="dashicons dashicons-trash"></span></button></div>`;}
            function template(i){return `<div class="msf-seo-rule" data-rule-index="${i}"><div class="msf-rule-head"><span class="msf-rule-handle">☰</span><strong class="msf-rule-summary">Page: <em>empty</em> — Provider: <em>empty</em></strong><span class="msf-rule-actions"><button type="button" class="button-link msf-duplicate-rule" title="Duplicate" aria-label="Duplicate"><span class="dashicons dashicons-admin-page"></span></button><button type="button" class="button-link-delete msf-remove-rule" title="Delete" aria-label="Delete"><span class="dashicons dashicons-trash"></span></button></span></div><div class="msf-rule-body"><label>Page slug<input class="widefat msf-seo-page-slug" name="mairafilters_global[seo_rules][${i}][page_slug]" value=""></label><div class="msf-two-col"><label>Provider<select class="widefat msf-seo-provider" name="mairafilters_global[seo_rules][${i}][provider]">${providerOptions("")}</select></label><label>Query ID<input class="widefat" name="mairafilters_global[seo_rules][${i}][query_id]" value=""></label></div><div class="msf-seo-allowed"><strong>Allowed Filters (max 3 filters)</strong><div class="msf-seo-filter-list"></div><button type="button" class="button-link msf-add-filter">+ Add Filter</button></div><div class="msf-seo-dynamic-field"><label>SEO Title</label><div class="msf-seo-editor-wrap"><textarea rows="2" class="widefat msf-seo-title" name="mairafilters_global[seo_rules][${i}][title]"></textarea><button type="button" class="msf-dynamic-trigger" disabled title="Dynamic tags">◉</button><div class="msf-dynamic-popover"></div></div></div><div class="msf-seo-dynamic-field"><label>SEO Description</label><div class="msf-seo-editor-wrap"><textarea rows="3" class="widefat msf-seo-description" name="mairafilters_global[seo_rules][${i}][description]"></textarea><button type="button" class="msf-dynamic-trigger" disabled title="Dynamic tags">◉</button><div class="msf-dynamic-popover"></div></div></div></div></div>`;}
            function reindex(){if(!box)return;[...box.querySelectorAll(".msf-seo-rule")].forEach((rule,i)=>{rule.dataset.ruleIndex=i;rule.querySelectorAll("[name]").forEach(el=>el.name=el.name.replace(/seo_rules\]\[\d+\]/,`seo_rules][${i}]`));});}
            function selectedFilters(rule){return [...rule.querySelectorAll(".msf-seo-filter-select")].map(x=>x.value).filter(Boolean).slice(0,3);}
            function dynamicListHtml(ids){return `<div class="msf-dynamic-filter-list">${ids.map(id=>`<button type="button" class="msf-dynamic-filter" data-filter-id="${esc(id)}"><span class="msf-dynamic-chevron">»</span>${esc(FILTERS[id]?.label||id)}</button>`).join("")}</div>`;}
            function dynamicConfigHtml(id){const label=FILTERS[id]?.label||id;return `<div class="msf-token-config" data-filter-id="${esc(id)}"><h4>${esc(label)}</h4><label><span>Text before</span><input type="text" class="msf-token-before"></label><label><span>Text after</span><input type="text" class="msf-token-after"></label><label><span>Fallback</span><input type="text" class="msf-token-fallback"></label><label><span>Delimiter</span><input type="text" class="msf-token-delimiter"></label><label><span>Last item delimiter</span><input type="text" class="msf-token-last-delimiter"></label><div class="msf-token-actions"><button type="button" class="button msf-token-back">Back</button><button type="button" class="button button-primary msf-token-add">Add</button></div></div>`;}
            function positionDynamicPopover(pop,trigger){if(!pop||!trigger)return;const anchor=trigger.closest(".msf-seo-editor-wrap")||trigger.parentElement;if(!anchor)return;const ar=anchor.getBoundingClientRect(),vw=window.innerWidth||document.documentElement.clientWidth,vh=window.innerHeight||document.documentElement.clientHeight,margin=16,gap=6;const width=Math.max(280,Math.min(ar.width,vw-(margin*2)));const left=Math.max(margin,Math.min(ar.left,vw-margin-width));pop.style.position="fixed";pop.style.left=left+"px";pop.style.right="auto";pop.style.width=width+"px";pop.style.maxWidth=(vw-(margin*2))+"px";pop.style.zIndex="100000";pop.style.overflowX="hidden";pop.style.visibility="hidden";pop.style.top="0px";pop.style.bottom="auto";pop.style.maxHeight="none";pop.style.overflowY="visible";requestAnimationFrame(()=>{const natural=Math.min(pop.scrollHeight,420);const below=Math.max(0,vh-ar.bottom-margin-gap),above=Math.max(0,ar.top-margin-gap);let openAbove=false;if(natural<=below){openAbove=false;}else if(natural<=above){openAbove=true;}else{openAbove=above>below;}const room=Math.max(150,openAbove?above:below);const maxH=Math.max(150,Math.min(420,room));pop.style.maxHeight=maxH+"px";pop.style.overflowY=pop.scrollHeight>maxH?"auto":"visible";let top=openAbove?(ar.top-gap-Math.min(pop.scrollHeight,maxH)):(ar.bottom+gap);top=Math.max(margin,Math.min(top,vh-margin-Math.min(pop.scrollHeight,maxH)));pop.style.top=top+"px";pop.style.visibility="visible";});}
            function resetDynamicPopover(pop){if(!pop)return;["position","left","right","top","bottom","width","maxWidth","zIndex","maxHeight","overflowY","overflowX","visibility"].forEach(k=>pop.style[k]="");}
            function refreshDynamic(rule){const ids=selectedFilters(rule), enabled=ids.length>0, addBtn=rule.querySelector(".msf-add-filter");if(addBtn)addBtn.style.display=rule.querySelectorAll(".msf-seo-filter-row").length>=3?"none":"inline-block";rule.querySelectorAll(".msf-dynamic-trigger").forEach(btn=>btn.disabled=!enabled);rule.querySelectorAll(".msf-dynamic-popover").forEach(pop=>{pop.innerHTML=dynamicListHtml(ids);if(!enabled)pop.classList.remove("is-open");});}
            function refreshSummary(rule){const p=rule.querySelector(".msf-seo-page-slug")?.value.trim()||"empty", prov=rule.querySelector(".msf-seo-provider")?.value||"", label=PROVIDERS[prov]||"empty", sum=rule.querySelector(".msf-rule-summary");if(sum)sum.innerHTML=`Page: <em>${esc(p)}</em> — Provider: <em>${esc(label)}</em>`;}
            function addFilter(rule,id=""){const list=rule.querySelector(".msf-seo-filter-list");if(!list||list.children.length>=3)return;const i=rule.dataset.ruleIndex||0;list.insertAdjacentHTML("beforeend",filterRow(i,id));refreshDynamic(rule);}
            function hydrate(rule){refreshSummary(rule);refreshDynamic(rule);}
            if(add&&box)add.addEventListener("click",()=>{const i=ruleCount();box.insertAdjacentHTML("beforeend",template(i));const rule=box.lastElementChild;hydrate(rule);rule.scrollIntoView({behavior:"smooth",block:"nearest"});});
            if(box)box.addEventListener("input",e=>{const r=e.target.closest(".msf-seo-rule");if(r&&e.target.matches(".msf-seo-page-slug,.msf-seo-provider"))refreshSummary(r);});
            if(box)box.addEventListener("change",e=>{const r=e.target.closest(".msf-seo-rule");if(!r)return;if(e.target.matches(".msf-seo-filter-select"))refreshDynamic(r);if(e.target.matches(".msf-seo-provider"))refreshSummary(r);});
            if(box)box.addEventListener("click",e=>{const rule=e.target.closest(".msf-seo-rule");if(!rule)return;
                if(e.target.closest(".msf-remove-rule")){rule.remove();reindex();return;}
                if(e.target.closest(".msf-duplicate-rule")){const c=rule.cloneNode(true);rule.after(c);reindex();[...box.querySelectorAll(".msf-seo-rule")].forEach(hydrate);return;}
                if(e.target.closest(".msf-add-filter")){addFilter(rule);return;}
                if(e.target.closest(".msf-seo-filter-remove")){e.target.closest(".msf-seo-filter-row")?.remove();refreshDynamic(rule);return;}
                const trigger=e.target.closest(".msf-dynamic-trigger");if(trigger&&!trigger.disabled){const pop=trigger.parentElement.querySelector(".msf-dynamic-popover");document.querySelectorAll(".msf-dynamic-popover.is-open").forEach(x=>{if(x!==pop){x.classList.remove("is-open");resetDynamicPopover(x);}});if(pop&&!pop.classList.contains("is-open")){pop.innerHTML=dynamicListHtml(selectedFilters(rule));pop.classList.add("is-open");requestAnimationFrame(()=>positionDynamicPopover(pop,trigger));}else if(pop){pop.classList.remove("is-open");resetDynamicPopover(pop);}return;}
                const filterBtn=e.target.closest(".msf-dynamic-filter");if(filterBtn){const pop=filterBtn.closest(".msf-dynamic-popover"),id=filterBtn.dataset.filterId||"",trigger=pop?.closest(".msf-seo-editor-wrap")?.querySelector(".msf-dynamic-trigger");if(pop&&id){pop.innerHTML=dynamicConfigHtml(id);if(trigger)requestAnimationFrame(()=>positionDynamicPopover(pop,trigger));}return;}
                const back=e.target.closest(".msf-token-back");if(back){const pop=back.closest(".msf-dynamic-popover"),trigger=pop?.closest(".msf-seo-editor-wrap")?.querySelector(".msf-dynamic-trigger");if(pop){pop.innerHTML=dynamicListHtml(selectedFilters(rule));if(trigger)requestAnimationFrame(()=>positionDynamicPopover(pop,trigger));}return;}
                const addToken=e.target.closest(".msf-token-add");if(addToken){const cfg=addToken.closest(".msf-token-config"),pop=addToken.closest(".msf-dynamic-popover"),wrap=pop?.closest(".msf-seo-editor-wrap"),ta=wrap?.querySelector("textarea");if(cfg&&ta){const id=cfg.dataset.filterId||"", vals=["before","after","fallback","delimiter","last-delimiter"].map(k=>cfg.querySelector(`.msf-token-${k}`)?.value??"");const advanced=vals.some(v=>v!=="");const clean=vals.map(v=>String(v).replace(/::/g,":").replace(/[{}]/g,""));const t=advanced?`{{filter_${id}::${clean.join("::")}}}`:`{{filter:${id}}}`;const a=ta.selectionStart??ta.value.length,b=ta.selectionEnd??a;ta.value=ta.value.slice(0,a)+t+ta.value.slice(b);ta.focus();ta.selectionStart=ta.selectionEnd=a+t.length;}if(pop){pop.classList.remove("is-open");resetDynamicPopover(pop);}return;}
            });
            [...document.querySelectorAll(".msf-seo-rule")].forEach(hydrate);
            document.querySelectorAll(".msf-copy-sitemap").forEach(btn=>btn.addEventListener("click",()=>{const inp=document.getElementById("msf-sitemap-url");if(inp&&navigator.clipboard)navigator.clipboard.writeText(inp.value);else if(inp){inp.select();document.execCommand("copy");}}));
        });'; wp_add_inline_script( 'mairafilters-admin', $mairafilters_inline_script );
    }

    private function render_seo_rule($i,$r,$filters,$providers){
        $selected=array_values(array_slice(array_filter(array_map('absint',(array)($r['filters']??[]))),0,3));
        $provider=$r['provider']??'';
        echo '<div class="msf-seo-rule" data-rule-index="'.absint($i).'">';
        echo '<div class="msf-rule-head"><span class="msf-rule-handle">☰</span><strong class="msf-rule-summary">Page: <em>'.esc_html($r['page_slug']?:'empty').'</em> — Provider: <em>'.esc_html($providers[$provider]??'empty').'</em></strong><span class="msf-rule-actions"><button type="button" class="button-link msf-duplicate-rule" title="Duplicate" aria-label="Duplicate"><span class="dashicons dashicons-admin-page"></span></button><button type="button" class="button-link-delete msf-remove-rule" title="Delete" aria-label="Delete"><span class="dashicons dashicons-trash"></span></button></span></div>';
        echo '<div class="msf-rule-body">';
        echo '<label>Page slug<input class="widefat msf-seo-page-slug" name="mairafilters_global[seo_rules]['.absint($i).'][page_slug]" value="'.esc_attr($r['page_slug']??'').'"></label>';
        echo '<div class="msf-seo-example">Example: <span>'.esc_html(home_url('/')).'</span> <strong>page-slug</strong></div>';
        echo '<div class="msf-two-col"><label>Provider<select class="widefat msf-seo-provider" name="mairafilters_global[seo_rules]['.absint($i).'][provider]"><option value=""></option>';
        foreach($providers as $k=>$v) echo '<option value="'.esc_attr($k).'" '.selected($provider,$k,false).'>'.esc_html($v).'</option>';
        echo '</select></label><label>Query ID<input class="widefat" name="mairafilters_global[seo_rules]['.absint($i).'][query_id]" value="'.esc_attr($r['query_id']??'').'"></label></div>';
        echo '<div class="msf-seo-allowed"><strong>Allowed Filters (max 3 filters)</strong><div class="msf-seo-filter-list">';
        foreach($selected as $fid){
            echo '<div class="msf-seo-filter-row"><select class="widefat msf-seo-filter-select" name="mairafilters_global[seo_rules]['.absint($i).'][filters][]"><option value="">Filter</option>';
            foreach($filters as $id=>$f) echo '<option value="'.absint($id).'" '.selected($fid,$id,false).'>'.esc_html($f['label']).'</option>';
            echo '</select><button type="button" class="msf-seo-filter-remove" aria-label="Remove filter" title="Delete"><span class="dashicons dashicons-trash"></span></button></div>';
        }
        echo '</div><button type="button" class="button-link msf-add-filter">+ Add Filter</button></div>';
        echo '<div class="msf-seo-dynamic-field"><label>SEO Title</label><div class="msf-seo-editor-wrap"><textarea rows="2" class="widefat msf-seo-title" name="mairafilters_global[seo_rules]['.absint($i).'][title]">'.esc_textarea($r['title']??'').'</textarea><button type="button" class="msf-dynamic-trigger"';
        disabled(empty($selected),true);
        echo ' title="Dynamic tags">◉</button><div class="msf-dynamic-popover">';
        foreach($selected as $fid) if(isset($filters[$fid])) echo '<button type="button" class="msf-dynamic-filter" data-filter-id="'.absint($fid).'"><span class="msf-dynamic-chevron">»</span>'.esc_html($filters[$fid]['label']).'</button>';
        echo '</div></div></div>';
        echo '<div class="msf-seo-dynamic-field"><label>SEO Description</label><div class="msf-seo-editor-wrap"><textarea rows="3" class="widefat msf-seo-description" name="mairafilters_global[seo_rules]['.absint($i).'][description]">'.esc_textarea($r['description']??'').'</textarea><button type="button" class="msf-dynamic-trigger"';
        disabled(empty($selected),true);
        echo ' title="Dynamic tags">◉</button><div class="msf-dynamic-popover">';
        foreach($selected as $fid) if(isset($filters[$fid])) echo '<button type="button" class="msf-dynamic-filter" data-filter-id="'.absint($fid).'"><span class="msf-dynamic-chevron">»</span>'.esc_html($filters[$fid]['label']).'</button>';
        echo '</div></div></div>';
        echo '</div></div>';
    }

    private function get_matching_seo_rule(){
        if(is_admin()) return null;
        $g=$this->get_global_settings(); if(empty($g['seo_enabled'])) return null;
        $request_uri = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
        $path=trim((string)wp_parse_url($request_uri,PHP_URL_PATH),'/');
        foreach((array)$g['seo_rules'] as $r){
            $slug=trim((string)($r['page_slug']??''),'/');
            if($slug!==''){ $suffix='/'.$slug; if($path===$slug || (strlen($path)>=strlen($suffix) && substr($path,-strlen($suffix))===$suffix)) return $r; }
        }
        return null;
    }

    private function resolve_seo_template($template,$rule){
        $template=(string)$template;
        if($template==='') return '';

        $value_for_filter=function($fid){
            $fid=absint($fid); if(!$fid) return [];
            $m=$this->get_filter($fid);
            $q=(string)($m['query_var']??'');
            $raw='';
            // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public read-only filter state; no data is modified.
            if($q!=='' && isset($_GET[$q])){
                // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public read-only filter state; no data is modified.
                $raw=map_deep(wp_unslash($_GET[$q]),'sanitize_text_field');
            // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public read-only filter state; no data is modified.
            } elseif(isset($_GET['mairafilters_'.$fid])){
                // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public read-only filter state; no data is modified.
                $raw=map_deep(wp_unslash($_GET['mairafilters_'.$fid]),'sanitize_text_field');
            }
            if(is_array($raw)) $vals=$raw;
            else {
                $raw=(string)$raw;
                if($raw==='') return [];
                $vals=strpos($raw,',')!==false?explode(',',$raw):[$raw];
            }
            return array_values(array_filter(array_map(static function($v){return sanitize_text_field((string)$v);},$vals),static fn($v)=>$v!==''));
        };

        // JetSmartFilters-like advanced token:
        // {{filter_187::text before::text after::fallback::delimiter::last item delimiter}}
        $template=preg_replace_callback('/\\{\\{filter_(\\d+)::(.*?)::(.*?)::(.*?)::(.*?)::(.*?)\\}\\}/',function($m) use($value_for_filter){
            $vals=$value_for_filter($m[1]);
            $before=sanitize_text_field($m[2]);
            $after=sanitize_text_field($m[3]);
            $fallback=sanitize_text_field($m[4]);
            $delimiter=(string)$m[5];
            $last_delimiter=(string)$m[6];
            if(!$vals) return $fallback;
            if($delimiter==='') $delimiter=', ';
            if($last_delimiter==='') $last_delimiter=$delimiter;
            if(count($vals)===1) $joined=$vals[0];
            elseif(count($vals)===2) $joined=$vals[0].$last_delimiter.$vals[1];
            else $joined=implode($delimiter,array_slice($vals,0,-1)).$last_delimiter.end($vals);
            return $before.$joined.$after;
        },$template);

        // Backwards-compatible simple filter token.
        $template=preg_replace_callback('/\\{\\{filter:(\\d+)\\}\\}/',function($m) use($value_for_filter){
            return implode(', ',$value_for_filter($m[1]));
        },$template);

        return trim(wp_strip_all_tags($template));
    }

    public function seo_document_title_parts($parts){
        $r=$this->get_matching_seo_rule(); if(!$r) return $parts;
        $title=$this->resolve_seo_template($r['title']??'',$r); if($title!=='') $parts['title']=$title;
        return $parts;
    }

    public function seo_meta_description(){
        $r=$this->get_matching_seo_rule(); if(!$r) return;
        $desc=$this->resolve_seo_template($r['description']??'',$r); if($desc!=='') echo '<meta name="description" content="'.esc_attr($desc).'">'."\n";
    }

    private function settings_ajax($g){
        echo '<h2>Ajax Request Settings</h2><div class="msf-setting-block"><p>This controls the request context flag sent with Maira Filters AJAX calls.</p>';
        foreach(['default'=>'Default (ajax admin-ajax.php request)','referrer'=>'Referrer (admin-ajax + referrer context)','self'=>'Self (current page context flag)'] as $k=>$v) echo '<label class="msf-radio-line"><input type="radio" name="mairafilters_global[ajax_request_type]" value="'.esc_attr($k).'" '.checked($g['ajax_request_type'],$k,false).'> '.esc_html($v).'</label>';
        echo '</div>'; $this->setting_toggle('Add signatures to filters requests','ajax_signatures',$g,'Adds an extra signed token to Maira Filters filter requests.');
    }
    private function settings_accessibility($g){
        echo '<h2>Accessibility Settings</h2>'; $this->setting_toggle('Tabindex','tabindex_enabled',$g,'Enable keyboard-focus support for filter controls.');
        echo '<div class="msf-setting-row"><div><strong>Tabindex focus color</strong></div><input type="color" name="mairafilters_global[focus_color]" value="'.esc_attr($g['focus_color']).'"></div>';
    }
    private function settings_preloader($g){
        echo '<h2>Provider Preloader</h2>'; $this->setting_toggle('Provider preloader','preloader_enabled',$g,'Show a loader while a filtering request is in progress.'); $this->setting_toggle('Fixed position','preloader_fixed',$g,'Center the loader inside the provider.');
        echo '<div class="msf-setting-row"><div><strong>Edge gap</strong></div><input type="number" name="mairafilters_global[preloader_edge_gap]" value="'.absint($g['preloader_edge_gap']).'"></div>';
        $types=['circle_clip_growing'=>'Circle clip growing','circle_clip'=>'Circle clip','circle'=>'Circle','lines_wave'=>'Lines wave','lines_pulse'=>'Lines pulse','dots_pulse'=>'Dots pulse','dots_circle'=>'Dots circle','dots_elastic'=>'Dots elastic','wordpress'=>'WordPress'];
        echo '<div class="msf-setting-row"><div><strong>Type</strong></div><select name="mairafilters_global[preloader_type]">';foreach($types as $k=>$v)echo '<option value="'.esc_attr($k).'" '.selected($g['preloader_type'],$k,false).'>'.esc_html($v).'</option>';echo '</select></div>';
        echo '<div class="msf-setting-row"><div><strong>Size</strong></div><input type="number" name="mairafilters_global[preloader_size]" value="'.absint($g['preloader_size']).'"></div><div class="msf-setting-row"><div><strong>Color</strong></div><input type="color" name="mairafilters_global[preloader_color]" value="'.esc_attr($g['preloader_color']).'"></div>';
        $this->setting_toggle('Use background plane','preloader_plane',$g);
        echo '<div class="msf-setting-row"><div><strong>Padding</strong></div><input type="number" name="mairafilters_global[preloader_padding]" value="'.absint($g['preloader_padding']).'"></div><div class="msf-setting-row"><div><strong>Border radius</strong></div><input type="number" name="mairafilters_global[preloader_radius]" value="'.absint($g['preloader_radius']).'"></div><div class="msf-setting-row"><div><strong>Background color</strong></div><input type="color" name="mairafilters_global[preloader_bg]" value="'.esc_attr($g['preloader_bg']).'"></div><div class="msf-preloader-preview"><span></span></div>';
    }
    private function settings_compatibility($g){
        echo '<h2>WooCommerce</h2>'; $this->setting_toggle('Hide Out-of-Stock Products in Filter Results','hide_out_of_stock',$g);
        echo '<div class="msf-setting-row"><div><strong>Pagination Container CSS Selector</strong><p>Used for WooCommerce pagination compatibility.</p></div><input class="regular-text" name="mairafilters_global[pagination_container]" value="'.esc_attr($g['pagination_container']).'"></div><div class="msf-setting-row"><div><strong>Pagination Item CSS Selector</strong></div><input class="regular-text" name="mairafilters_global[pagination_item]" value="'.esc_attr($g['pagination_item']).'"></div>';
    }

    public function frontend_settings_css(){
        $g=$this->get_global_settings();
        $focus=sanitize_hex_color($g['focus_color']) ?: '#34A853';
        $size=absint($g['preloader_size']);
        $color=sanitize_hex_color($g['preloader_color']) ?: '#34A853';
        $bg=sanitize_hex_color($g['preloader_bg']) ?: '#ffffff';
        $pad=absint($g['preloader_padding']);
        $rad=absint($g['preloader_radius']);
        $css='';
        if(!empty($g['tabindex_enabled'])) $css.='.msf-filter button:focus-visible,.msf-filter input:focus-visible,.msf-filter select:focus-visible,.msf-utility button:focus-visible,.msf-utility select:focus-visible{outline:2px solid '.$focus.'!important;outline-offset:2px}';
        if(!empty($g['preloader_enabled'])){
            $css.='[data-msf-provider].msf-provider-loading,.msf-results-shell.is-loading{position:relative!important}';
            $css.='[data-msf-provider].msf-provider-loading:before,.msf-results-shell.is-loading:before{content:"";position:absolute;z-index:9998;'.(!empty($g['preloader_fixed'])?'top:50%;left:50%;transform:translate(-50%,-50%);':'top:'.absint($g['preloader_edge_gap']).'px;left:50%;transform:translateX(-50%);').'width:'.$size.'px;height:'.$size.'px;border-radius:50%;border:4px solid color-mix(in srgb,'.$color.' 22%,transparent);border-top-color:'.$color.';animation:msf-spin .75s linear infinite;'.(!empty($g['preloader_plane'])?'background:'.$bg.';padding:'.$pad.'px;box-shadow:0 2px 12px rgba(0,0,0,.12);border-radius:'.$rad.'px;':'').' }';
            $css.='@keyframes msf-spin{to{transform:'.(!empty($g['preloader_fixed'])?'translate(-50%,-50%) ':'translateX(-50%) ').'rotate(360deg)}}';
        }
        if($css!==''){
            if(!wp_style_is('mairafilters-front','registered')) $this->register_front_assets();
            wp_add_inline_style('mairafilters-front',$css);
        }
    }

    public function columns($cols){
        return ['cb'=>$cols['cb'],'title'=>'Filter Name','mairafilters_type'=>'Type','mairafilters_source'=>'Data Source','mairafilters_query'=>'Query Variable','date'=>$cols['date']];
    }
    public function column_content($col,$id){
        $m=$this->get_filter($id);
        if($col==='mairafilters_type') echo esc_html($this->type_labels()[$m['type']] ?? $m['type']);
        if($col==='mairafilters_source') echo esc_html(ucwords(str_replace('_',' ',$m['data_source'] ?: '—')));
        if($col==='mairafilters_query') echo '<code>'.esc_html($m['query_var'] ?: '—').'</code>';
    }

    public function add_metaboxes(){
        add_meta_box('mairafilters_filter_builder','Filter Settings',[$this,'render_builder'],'mairafilters_filter','normal','high');
        add_meta_box('mairafilters_labels','Filter Labels',[$this,'render_labels'],'mairafilters_filter','normal','default');
        add_meta_box('mairafilters_usage','Usage',[$this,'render_usage'],'mairafilters_filter','side','default');
    }

    public function admin_assets($hook){
        $screen=get_current_screen();
        if(!$screen || $screen->post_type!=='mairafilters_filter') return;
        wp_enqueue_style('mairafilters-admin',MAIRAFILTERS_URL.'assets/admin.css',[],MAIRAFILTERS_VERSION);
        wp_enqueue_script('mairafilters-admin',MAIRAFILTERS_URL.'assets/admin.js',['jquery'],MAIRAFILTERS_VERSION,true);
        wp_enqueue_media();
        $tax_terms=[]; $taxonomy_labels=[];
        foreach(get_taxonomies(['show_ui'=>true],'objects') as $tax){
            $taxonomy_labels[$tax->name]=($tax->labels->singular_name ?: $tax->label ?: $tax->name).' ('.$tax->name.')';
            $terms=get_terms(['taxonomy'=>$tax->name,'hide_empty'=>false,'orderby'=>'name','order'=>'ASC']);
            if(is_wp_error($terms)) continue;
            $tax_terms[$tax->name]=array_map(static function($t){return ['id'=>(string)$t->term_id,'slug'=>$t->slug,'label'=>$t->name,'parent'=>(int)$t->parent];},$terms);
        }
        $post_items=[];
        foreach(get_post_types(['show_ui'=>true],'objects') as $pt){
            $posts=get_posts(['post_type'=>$pt->name,'post_status'=>'publish','numberposts'=>-1,'orderby'=>'title','order'=>'ASC']);
            $post_items[$pt->name]=array_map(static function($p){return ['id'=>(string)$p->ID,'label'=>$p->post_title ?: ('#'.$p->ID)];},$posts);
        }
        wp_localize_script('mairafilters-admin','MAIRAFILTERS_ADMIN',['taxTerms'=>$tax_terms,'taxonomyLabels'=>$taxonomy_labels,'postItems'=>$post_items]);
    }

    public function elementor_editor_icon_assets(){
        wp_enqueue_style('mairafilters-widget-icons',MAIRAFILTERS_URL.'assets/widget-icons.css',[],MAIRAFILTERS_VERSION);
    }

    /**
     * Elementor editor preview renders widgets after wp_head. Enqueue Maira Filters frontend assets
     * before/during preview boot so selector-based Style controls update visibly without
     * requiring Save + external Preview.
     */
    public function elementor_preview_assets(){
        if(!wp_style_is('mairafilters-front','registered') || !wp_script_is('mairafilters-front','registered')) $this->register_front_assets();
        wp_enqueue_style('mairafilters-front');
        wp_enqueue_script('mairafilters-front');
    }

    private function type_labels(){ return [
        'checkboxes'=>'Checkboxes List','select'=>'Select','range'=>'Range','check_range'=>'Check Range',
        'date_range'=>'Date Range','date_period'=>'Date Period','radio'=>'Radio','rating'=>'Rating',
        'alphabet'=>'Alphabet','search'=>'Search','visual'=>'Visual'
    ]; }

    private function defaults(){ return [
        'type'=>'checkboxes','data_source'=>'taxonomy','taxonomy'=>'category','manual_options'=>'','select_manual_options'=>'','check_range_options'=>'',
        'custom_get_choices'=>0,'custom_choices_delimiter'=>'|','posts_value_field'=>'ID','posts_label_field'=>'post_title',
        'posts_post_type'=>'post','custom_field'=>'','rel_operator'=>'OR','default_enabled'=>0,'default_value'=>'',
        'terms_orderby'=>'name','terms_order'=>'ASC','show_empty'=>0,'children_only'=>0,'group_parents'=>0,
        'is_checkbox_meta'=>0,'include_mode'=>'none','include_ids'=>'','collapsible'=>0,'custom_query_var'=>0,'query_var'=>'',
        'hierarchical'=>0,'select_hierarchy'=>'','placeholder'=>'Select...','field_source_plugin'=>'','comparison_operator'=>'=','terms_meta_key'=>'','terms_meta_numeric'=>0,'min_dynamic'=>'none','min'=>'0','max'=>'100','step'=>'1',
        'prefix'=>'','suffix'=>'','inputs_enabled'=>1,'inputs_separators'=>0,'decimals'=>'0','decimal_sep'=>'.','thousand_sep'=>',',
        'date_source'=>'post_date','date_type'=>'posted','date_format'=>'mm/dd/yy','from_placeholder'=>'From','to_placeholder'=>'To',
        'available_dates'=>'all','date_min'=>'','date_max'=>'','periods'=>'Today|today\nYesterday|yesterday\nThis Week|this_week\nThis Month|this_month\nLast 30 Days|last_30_days',
        'period_type'=>'custom_range','datepicker_button_text'=>'Select Date','period_start_end_enabled'=>1,'period_start_format'=>'mm/dd/yy','period_separator'=>' - ','period_end_format'=>'mm/dd/yy',
        'search_by'=>'default','search_placeholder'=>'Search...','search_min_chars'=>3,'search_debounce'=>350,
        'radio_add_all'=>0,'radio_all_label'=>'All','radio_deselect'=>0,'rating_max'=>5,'rating_behavior'=>'greater_equal','alphabet_behavior'=>'radio','alphabet_deselect'=>0,'alphabet_options'=>'A, B, C, D, E, F, G, H, I, J, K, L, M, N, O, P, Q, R, S, T, U, V, W, X, Y, Z','alphabet_all_label'=>'All','visual_type'=>'color',
        'visual_behavior'=>'checkbox','visual_add_all'=>0,'visual_all_label'=>'All','visual_deselect'=>0,'visual_options'=>'','label'=>'','active_label'=>'','apply_type'=>'ajax','show_counts'=>0
    ]; }

    public function get_filter($id){
        $m=get_post_meta($id,'_mairafilters_settings',true);
        return wp_parse_args(is_array($m)?$m:[],$this->defaults());
    }

    public function render_builder($post){
        wp_nonce_field('mairafilters_save_filter','mairafilters_nonce');
        $m=$this->get_filter($post->ID);
        $types=$this->type_labels();
        echo '<div class="msf-admin-builder">';
        echo '<div class="msf-type-grid">';
        $icons=['checkboxes'=>'checkboxes.png','select'=>'select.png','range'=>'range.png','check_range'=>'check-range.png','date_range'=>'date-range.png','date_period'=>'date-period.png','radio'=>'radio.png','rating'=>'rating.png','alphabet'=>'alphabet.png','search'=>'search.png','visual'=>'visual.png'];
        foreach($types as $key=>$label){ $src=MAIRAFILTERS_URL.'assets/icons/'.$icons[$key]; echo '<label class="msf-type-card"><input type="radio" name="mairafilters[type]" value="'.esc_attr($key).'" '.checked($m['type'],$key,false).'><span class="msf-type-icon"><img src="'.esc_url($src).'" alt="" aria-hidden="true"></span><span>'.esc_html($label).'</span></label>'; }
        echo '</div>';

        echo '<div class="msf-fields">';
        $this->row_select('Data Source','data_source',$m['data_source'],['taxonomy'=>'Taxonomies','manual'=>'Manual Input','posts'=>'Posts','custom_fields'=>'Custom Fields'],'choice-source');
        $this->row_select('Taxonomy','taxonomy',$m['taxonomy'],$this->taxonomy_options(),'source-taxonomy');
        $this->row_select('Post Type','posts_post_type',$m['posts_post_type'],$this->post_type_options(),'source-posts');
        $this->row_select('Post value','posts_value_field',$m['posts_value_field'],['ID'=>'Post ID','post_name'=>'Post Slug'],'source-posts select-post-extra');
        $this->row_select('Post label','posts_label_field',$m['posts_label_field'],['post_title'=>'Post Title','post_name'=>'Post Slug'],'source-posts select-post-extra');
        $this->row_input('Custom Field Key','custom_field',$m['custom_field'],'Meta key whose values should become checkbox choices','source-custom_fields');
        $this->row_toggle('Get Choices From Field Data','custom_get_choices',$m['custom_get_choices'],'source-custom_fields');
        $this->row_select('Field Source Plugin','field_source_plugin',$m['field_source_plugin'],[''=>'Select...','acf'=>'ACF'],'source-custom_fields select-field-source-plugin');
        $this->row_textarea('Manual Options','manual_options',$m['manual_options'],'One option per line: Label|value. Visual filters may use Label|value|#hex|image URL','source-manual non-select-manual');
        $this->render_select_manual_options($m);
        $this->row_select('Relational Operator','rel_operator',$m['rel_operator'],['OR'=>'Union (OR)','AND'=>'Intersection (AND)'],'choice-source non-select-choice');

        // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- Admin UI option name only; no database query is performed here.
        $this->row_select('Terms Order By','terms_orderby',$m['terms_orderby'],['name'=>'Name','slug'=>'Slug','term_id'=>'ID','count'=>'Count','description'=>'Description','meta_value'=>'Meta Key','meta_value_num'=>'Meta Key Numeric'],'taxonomy-only');
        $this->row_input('Terms Meta Key','terms_meta_key',$m['terms_meta_key'],'Used when ordering by Meta Key / Meta Key Numeric','taxonomy-only terms-meta-key-row');
        $this->row_select('Terms Order','terms_order',$m['terms_order'],['ASC'=>'ASC','DESC'=>'DESC'],'taxonomy-only');
        $this->row_toggle('Add all option','radio_add_all',$m['radio_add_all'],'radio-only');
        $this->row_input('All option label','radio_all_label',$m['radio_all_label'],'All','radio-only radio-all-label');
        $this->row_toggle('Ability to deselect radio buttons','radio_deselect',$m['radio_deselect'],'radio-only');
        $this->row_toggle('Show empty terms','show_empty',$m['show_empty'],'taxonomy-only');
        $this->row_toggle('Show only children of current term','children_only',$m['children_only'],'taxonomy-only');
        $this->row_toggle('Group terms by parents','group_parents',$m['group_parents'],'taxonomy-only grouped-choice-only');
        $this->row_toggle('Collapsible','collapsible',$m['collapsible'],'taxonomy-only grouped-choice-only grouped-only');
        $this->row_toggle('Is Checkbox Meta Field','is_checkbox_meta',$m['is_checkbox_meta'],'choice-source');
        // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude -- Admin UI option value only; this is not a WP_Query argument.
        $this->row_select('Exclude / Include','include_mode',$m['include_mode'],['none'=>'None','include'=>'Include','exclude'=>'Exclude'],'choice-source include-mode-row');
        $this->row_multiselect('Exclude Or Include Items','include_ids',$m['include_ids'],'choice-source include-items-row');
        $this->row_toggle('Is hierarchical','hierarchical',$m['hierarchical'],'select-only');
        $this->render_select_hierarchy($m);
        $this->row_input('Placeholder','placeholder',$m['placeholder'],'Select...','select-only select-flat-only');
        $this->row_select('Comparison operator','comparison_operator',$m['comparison_operator'],['='=>'Equals (=)','<='=>'Less than or equals (<=)','>='=>'Greater than or equals (>=)','LIKE'=>'LIKE','EXISTS'=>'EXISTS','REGEXP'=>'REGEXP'],'select-only select-flat-only select-comparison');

        $this->row_select('Get min/max dynamically','min_dynamic',$m['min_dynamic'],['none'=>'None','woo_price'=>'WooCommerce min/max prices','post_meta'=>'Get from Post Meta by query meta key','term_meta'=>'Get from Term Meta by query meta key','user_meta'=>'Get from User Meta by query meta key'],'range-only');
        $this->row_input('Min Value','min',$m['min'],'0','range-only');
        $this->row_input('Max Value','max',$m['max'],'100','range-only');
        $this->row_input('Step','step',$m['step'],'1, 10, 100, 0.1 etc','range-only');
        $this->row_input('Values prefix','prefix',$m['prefix'],'$','range-shared-only');
        $this->row_input('Values suffix','suffix',$m['suffix'],'kg','range-shared-only');
        $this->row_toggle('Inputs enabled','inputs_enabled',$m['inputs_enabled'],'range-only');
        $this->row_toggle('Inputs separators enabled','inputs_separators',$m['inputs_separators'],'range-only range-inputs-separators');
        $this->row_input('Number of decimals','decimals',$m['decimals'],'0','range-shared-only');
        $this->row_input('Decimal separator','decimal_sep',$m['decimal_sep'],'.','range-shared-only');
        $this->row_input('Thousands separator','thousand_sep',$m['thousand_sep'],',','range-shared-only');
        $this->render_check_range_options($m);

        $this->row_select('Filter by','date_source',$m['date_source'],['meta_date'=>'Meta Date','post_date'=>'Post Date'],'date-only');
        $this->row_select('Date Type','date_type',$m['date_type'],['posted'=>'Posted','modified'=>'Modified'],'date-only post-date-only');
        $this->row_input('Date Format','date_format',$m['date_format'],'mm/dd/yy','date-range-only');
        $this->row_input('From Placeholder','from_placeholder',$m['from_placeholder'],'From','date-range-only');
        $this->row_input('To Placeholder','to_placeholder',$m['to_placeholder'],'To','date-range-only');
        $this->row_select('Period Type','period_type',$m['period_type'],['custom_range'=>'Custom range','day'=>'Day','week'=>'Week','month'=>'Month','year'=>'Year'],'date-period-only');
        $this->row_input('Datepicker Button Text','datepicker_button_text',$m['datepicker_button_text'],'Select Date','date-period-only date-period-custom-range-only');
        $this->row_select('Available dates range','available_dates',$m['available_dates'],['all'=>'All dates','future'=>'Future dates','past'=>'Past dates','custom'=>'Custom dates'],'date-only');
        $this->row_input('Minimum possible date to select','date_min',$m['date_min'],'2026-01-01, today, today - 15 days','date-only custom-dates-only');
        $this->row_input('Maximum possible date to select','date_max',$m['date_max'],'2026-12-31, today, today + 3 days','date-only custom-dates-only');
        $this->row_toggle('Start/End Date Period Enabled','period_start_end_enabled',$m['period_start_end_enabled'],'date-period-only');
        $this->row_input('Start Format','period_start_format',$m['period_start_format'],'mm/dd/yy','date-period-only date-period-start-end-only');
        $this->row_input('Separator','period_separator',$m['period_separator'],' - ','date-period-only date-period-start-end-only');
        $this->row_input('End Format','period_end_format',$m['period_end_format'],'mm/dd/yy','date-period-only date-period-start-end-only');
        echo '<div class="msf-row date-only"><label>Date Formats</label><div><p class="description"><strong>d</strong> - day of month; <strong>dd</strong> - day with leading zero; <strong>D/DD</strong> - short/full day name; <strong>m/mm</strong> - month number; <strong>M/MM</strong> - short/full month name; <strong>y/yy</strong> - two/four digit year.</p></div></div>';

        $this->row_select('Search by','search_by',$m['search_by'],['default'=>'Default WordPress search','meta'=>'By Custom Field (from Query Variable)'],'search-only search-by-row');
        $this->row_input('Placeholder','search_placeholder',$m['search_placeholder'],'Search...','search-only');

        $this->row_input('Stars count','rating_max',$m['rating_max'],'5','rating-only');
        $this->row_select('Inequality operator','rating_behavior',$m['rating_behavior'],['greater_equal'=>'Greater than or equals (>=)','less_equal'=>'Less than or equals (<=)','exact'=>'Equals (=)'],'rating-only');
        $this->row_select('Behavior','alphabet_behavior',$m['alphabet_behavior'],['radio'=>'Radio','checkbox'=>'Checkbox'],'alphabet-only');
        $this->row_toggle('Ability to deselect radio buttons','alphabet_deselect',$m['alphabet_deselect'],'alphabet-only alphabet-radio-deselect');
        $this->row_textarea('Options','alphabet_options',$m['alphabet_options'],'Use comma to separate options','alphabet-only');
        $this->row_select('Type','visual_type',$m['visual_type'],['color'=>'Color','image'=>'Image'],'visual-only');
        $this->row_select('Behavior','visual_behavior',$m['visual_behavior'],['checkbox'=>'Checkbox','radio'=>'Radio'],'visual-only');
        $this->render_visual_options($m);
        $this->row_toggle('Add all option','visual_add_all',$m['visual_add_all'],'visual-only visual-radio-only');
        $this->row_input('All option label','visual_all_label',$m['visual_all_label'],'All','visual-only visual-radio-all-label');
        $this->row_toggle('Ability to deselect radio buttons','visual_deselect',$m['visual_deselect'],'visual-only visual-radio-only');

        $this->row_toggle('Show option result counts','show_counts',$m['show_counts'],'choice-source non-select-choice');
        $this->row_toggle('Use Custom Query Variable','custom_query_var',$m['custom_query_var'],'always query-custom-toggle');
        $this->row_query_variable('Query Variable','query_var',$m['query_var'],'Set queried field key. For multiple field keys separate them with commas','always query-var-row');
        $this->row_toggle('Use Default Filter Value','default_enabled',$m['default_enabled'],'always');
        $this->row_input('Default Filter Value','default_value',$m['default_value'],'','default-value-row');
        $this->row_select('Apply type','apply_type',$m['apply_type'],['ajax'=>'AJAX on change','button'=>'Apply button','page_reload'=>'Page reload / URL'],'always');
        echo '</div></div>';
    }

    public function render_labels($post){
        $m=$this->get_filter($post->ID);
        echo '<div class="msf-admin-builder msf-fields">';
        $this->row_input('Filter Label','label',$m['label'],'e.g. Categories','always');
        $this->row_input('Active Filter Label','active_label',$m['active_label'],'e.g. Category','always');
        echo '</div>';
    }
    public function render_usage($post){
        echo '<p><strong>Filter shortcode</strong></p><code>[mairafilters_filter id="'.absint($post->ID).'" target="shop"]</code>';
        echo '<p><strong>Elementor</strong></p><p>Use the <em>Maira Filter</em> widget and choose this filter. Set its Query ID to match your Results Grid.</p>';
    }

    private function row_input($label,$name,$value,$placeholder='',$classes='always'){
        echo '<div class="msf-row '.esc_attr($classes).'" data-field="'.esc_attr($name).'"><label>'.esc_html($label).'</label><div><input type="text" name="mairafilters['.esc_attr($name).']" value="'.esc_attr($value).'" placeholder="'.esc_attr($placeholder).'" class="widefat"></div></div>';
    }
    private function row_query_variable($label,$name,$value,$placeholder='',$classes='always'){
        $suggestions=['_price'=>'WooCommerce: _price - filter by product price','_wc_average_rating'=>'WooCommerce: _wc_average_rating - filter by product rating','total_sales'=>'WooCommerce: total_sales - filter by sales count','_weight'=>'WooCommerce: _weight - product weight','_length'=>'WooCommerce: _length - product length','_width'=>'WooCommerce: _width - product width','_height'=>'WooCommerce: _height - product height','_sale_price_dates_from'=>'WooCommerce: _sale_price_dates_from - sale start date','_sale_price_dates_to'=>'WooCommerce: _sale_price_dates_to - sale end date'];
        echo '<div class="msf-row '.esc_attr($classes).'" data-field="'.esc_attr($name).'"><label>'.esc_html($label).'</label><div class="msf-query-var-wrap"><div class="msf-query-var-field"><input type="text" name="mairafilters['.esc_attr($name).']" value="'.esc_attr($value).'" placeholder="'.esc_attr($placeholder).'" class="widefat msf-query-var-input"><button type="button" class="button-link msf-query-var-toggle" aria-label="Dynamic query variables"><span class="dashicons dashicons-database-view"></span></button></div><div class="msf-query-var-menu" hidden>';
        foreach($suggestions as $key=>$title) echo '<button type="button" class="msf-query-var-choice" data-mode="direct" data-value="'.esc_attr($key).'">› '.esc_html($title).'</button>';
        echo '<button type="button" class="msf-query-var-choice" data-mode="taxonomy">› Taxonomy</button><button type="button" class="msf-query-var-choice" data-mode="plain">› Plain Query Variable</button></div>';
        echo '<div class="msf-query-var-detail" hidden><div class="msf-query-var-detail-head"><strong class="msf-qv-detail-title"></strong><button type="button" class="button-link msf-qv-back">Back</button></div><div class="msf-qv-plain" hidden><label>Variable Name<input type="text" class="widefat msf-qv-plain-input" placeholder="meta_key or query variable"></label></div><div class="msf-qv-tax" hidden><label>Taxonomy<select class="widefat msf-qv-tax-select">';
        foreach($this->taxonomy_options() as $k=>$v) echo '<option value="'.esc_attr($k).'">'.esc_html($v).'</option>';
        echo '</select></label></div></div></div></div>';
    }

    private function row_textarea($label,$name,$value,$help='',$classes='always'){
        echo '<div class="msf-row '.esc_attr($classes).'" data-field="'.esc_attr($name).'"><label>'.esc_html($label).'</label><div><textarea name="mairafilters['.esc_attr($name).']" rows="5" class="widefat">'.esc_textarea($value).'</textarea>'.($help?'<p class="description">'.esc_html($help).'</p>':'').'</div></div>';
    }
    private function row_select($label,$name,$value,$options,$classes='always'){
        echo '<div class="msf-row '.esc_attr($classes).'" data-field="'.esc_attr($name).'"><label>'.esc_html($label).'</label><div><select name="mairafilters['.esc_attr($name).']" class="widefat">';
        foreach($options as $k=>$v) echo '<option value="'.esc_attr($k).'" '.selected($value,$k,false).'>'.esc_html($v).'</option>';
        echo '</select></div></div>';
    }
    private function row_toggle($label,$name,$value,$classes='always'){
        echo '<div class="msf-row '.esc_attr($classes).'" data-field="'.esc_attr($name).'"><label>'.esc_html($label).'</label><div><label class="msf-switch"><input type="checkbox" name="mairafilters['.esc_attr($name).']" value="1" '.checked($value,1,false).'><span></span></label></div></div>';
    }
    private function row_multiselect($label,$name,$value,$classes='always'){
        $selected=array_filter(array_map('strval',is_array($value)?$value:explode(',',(string)$value)));
        echo '<div class="msf-row '.esc_attr($classes).'" data-field="'.esc_attr($name).'"><label>'.esc_html($label).'</label><div><select multiple name="mairafilters['.esc_attr($name).'][]" class="widefat msf-include-items" size="7" data-selected="'.esc_attr(wp_json_encode($selected)).'"></select><p class="description">Choose the exact items to include or exclude. Hold Ctrl/Cmd to select multiple items.</p></div></div>';
    }


    private function render_select_manual_options($m){
        $rows=$this->parse_lines($m['select_manual_options']??'',2);
        echo '<div class="msf-row select-only select-flat-only select-manual-only" data-field="select_manual_options"><label>Options List</label><div>';
        echo '<input type="hidden" class="msf-select-manual-data" name="mairafilters[select_manual_options]" value="'.esc_attr($m['select_manual_options']??'').'">';
        echo '<div class="msf-select-manual-list">';
        foreach($rows as $r){
            echo '<div class="msf-manual-row"><div class="msf-hierarchy-row-head"><strong>Option</strong><button type="button" class="button-link-delete msf-manual-remove">Remove</button></div>';
            echo '<label>Label<input type="text" class="widefat msf-manual-label" value="'.esc_attr($r[0]??'').'"></label>';
            echo '<label>Value<input type="text" class="widefat msf-manual-value" value="'.esc_attr($r[1]??'').'"></label></div>';
        }
        echo '</div><button type="button" class="button msf-manual-add">+ Add New</button></div></div>';
    }

    private function render_check_range_options($m){
        $rows=$this->parse_lines($m['check_range_options']??'',2);
        echo '<div class="msf-row check-range-only" data-field="check_range_options"><label>Options List</label><div>';
        echo '<input type="hidden" class="msf-check-range-data" name="mairafilters[check_range_options]" value="'.esc_attr($m['check_range_options']??'').'">';
        echo '<div class="msf-check-range-list">';
        foreach($rows as $r){
            echo '<div class="msf-check-range-row"><div class="msf-hierarchy-row-head"><span class="dashicons dashicons-menu"></span><span></span><button type="button" class="button-link-delete msf-check-range-remove">Remove</button></div>';
            echo '<label>Min Value<input type="text" class="widefat msf-cr-min" value="'.esc_attr($r[0]??'').'"></label>';
            echo '<label>Max Value<input type="text" class="widefat msf-cr-max" value="'.esc_attr($r[1]??'').'"></label></div>';
        }
        echo '</div><button type="button" class="button msf-check-range-add">+ Add New</button></div></div>';
    }

    private function render_select_hierarchy($m){
        $rows=$this->parse_lines($m['select_hierarchy']??'',3);
        echo '<div class="msf-row select-only select-hierarchy-only" data-field="select_hierarchy"><label>Filter hierarchy</label><div>';
        echo '<input type="hidden" class="msf-select-hierarchy-data" name="mairafilters[select_hierarchy]" value="'.esc_attr($m['select_hierarchy']??'').'">';
        echo '<div class="msf-select-hierarchy-list">';
        foreach($rows as $r){
            $label=$r[0]??''; $placeholder=$r[1]??'Select...'; $tax=$r[2]??'category';
            echo '<div class="msf-hierarchy-row"><div class="msf-hierarchy-row-head"><strong>Hierarchy level</strong><button type="button" class="button-link-delete msf-hierarchy-remove">Remove</button></div>';
            echo '<label>Label<input type="text" class="widefat msf-h-label" value="'.esc_attr($label).'"></label>';
            echo '<label>Placeholder<input type="text" class="widefat msf-h-placeholder" value="'.esc_attr($placeholder).'"></label>';
            echo '<label>Taxonomy<select class="widefat msf-h-taxonomy">';
            foreach($this->taxonomy_options() as $k=>$v) echo '<option value="'.esc_attr($k).'" '.selected($tax,$k,false).'>'.esc_html($v).'</option>';
            echo '</select></label></div>';
        }
        echo '</div><button type="button" class="button msf-hierarchy-add">+ Add New</button><p class="description">Add one or more linked taxonomy dropdown levels.</p></div></div>';
    }

    private function render_visual_options($m){
        $rows=$this->parse_lines($m['visual_options']??'',3);
        echo '<div class="msf-row visual-only msf-visual-options-row" data-field="visual_options"><label>Options List</label><div>';
        echo '<input type="hidden" class="msf-visual-options-data" name="mairafilters[visual_options]" value="'.esc_attr($m['visual_options']??'').'">';
        echo '<div class="msf-visual-admin-list">';
        foreach($rows as $r){
            $label=$r[0]??''; $value=$r[1]??''; $visual=$r[2]??'';
            echo '<div class="msf-visual-admin-row"><div class="msf-hierarchy-row-head"><span class="dashicons dashicons-menu"></span><button type="button" class="button-link-delete msf-visual-remove">Remove</button></div>';
            echo '<label>Label<input type="text" class="widefat msf-visual-label" value="'.esc_attr($label).'"></label>';
            echo '<label class="msf-visual-value-manual">Value<input type="text" class="widefat msf-visual-value" value="'.esc_attr($value).'"></label>';
            echo '<label class="msf-visual-value-select">Value<select class="widefat msf-visual-selected" data-current="'.esc_attr($value).'"></select></label>';
            echo '<label class="msf-visual-color-field">Color<input type="color" class="msf-visual-color" value="'.esc_attr(preg_match('/^#[0-9a-fA-F]{6}$/',$visual)?$visual:'#dddddd').'"><input type="text" class="widefat msf-visual-color-text" value="'.esc_attr($visual).'" placeholder="#000000"></label>';
            echo '<label class="msf-visual-image-field">Image URL<div class="msf-visual-image-line"><input type="url" class="widefat msf-visual-image" value="'.esc_attr($visual).'" placeholder="https://..."><button type="button" class="button msf-visual-media">Select image</button></div></label>';
            echo '</div>';
        }
        echo '</div><button type="button" class="button msf-visual-add">+ Add New</button></div></div>';
    }

    private function taxonomy_options(){ $out=[]; foreach(get_taxonomies(['show_ui'=>true],'objects') as $t) $out[$t->name]=$t->labels->singular_name.' ('.$t->name.')'; return $out; }
    private function post_type_options(){ $out=[]; foreach(get_post_types(['show_ui'=>true],'objects') as $p) $out[$p->name]=$p->labels->singular_name.' ('.$p->name.')'; return $out; }

    public function save_filter($id){
        if(!isset($_POST['mairafilters_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['mairafilters_nonce'])),'mairafilters_save_filter') || !current_user_can('edit_post',$id)) return;
        if(defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
        // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Each filter field is sanitized below according to its type.
        $in=isset($_POST['mairafilters']) && is_array($_POST['mairafilters']) ? wp_unslash($_POST['mairafilters']) : [];
        $d=$this->defaults(); $out=[];
        $textarea=['manual_options','select_manual_options','check_range_options','periods','visual_options','select_hierarchy','alphabet_options'];
        $bool=['default_enabled','show_empty','children_only','group_parents','collapsible','is_checkbox_meta','custom_query_var','hierarchical','inputs_enabled','show_counts','custom_get_choices','terms_meta_numeric','inputs_separators','period_start_end_enabled','radio_add_all','radio_deselect','alphabet_deselect','visual_add_all','visual_deselect'];
        foreach($d as $k=>$default){
            if($k==='include_ids'){
                $vals=$in[$k]??[];
                if(!is_array($vals)) $vals=explode(',',(string)$vals);
                $vals=array_values(array_filter(array_map('sanitize_text_field',$vals),static fn($v)=>$v!==''));
                $out[$k]=implode(',',$vals);
            } elseif(in_array($k,$bool,true)) $out[$k]=empty($in[$k])?0:1;
            elseif(in_array($k,$textarea,true)) $out[$k]=sanitize_textarea_field($in[$k]??'');
            else $out[$k]=sanitize_text_field($in[$k]??$default);
        }
        update_post_meta($id,'_mairafilters_settings',$out);
    }

    public function register_front_assets(){
        wp_register_style('mairafilters-front',MAIRAFILTERS_URL.'assets/front.css',[],MAIRAFILTERS_VERSION);
        wp_register_script('mairafilters-front',MAIRAFILTERS_URL.'assets/front.js',[],MAIRAFILTERS_VERSION,true);
        $g=$this->get_global_settings();
        wp_localize_script('mairafilters-front','MAIRAFILTERS_DATA',[
            'ajax'=>admin_url('admin-ajax.php'),'nonce'=>wp_create_nonce('mairafilters_ajax'),
            'requestType'=>$g['ajax_request_type'],'signed'=>!empty($g['ajax_signatures'])?1:0,
            'signature'=>wp_create_nonce('mairafilters_ajax_signature'),'urlType'=>$g['url_type'],
            'urlAliases'=>!empty($g['url_aliases'])?$g['url_alias_map']:'',
        ]);
    }
    private function enqueue_front(){ wp_enqueue_style('mairafilters-front'); wp_enqueue_script('mairafilters-front'); }

    private function parse_lines($str,$maxparts=4){
        $out=[]; foreach(preg_split('/\r\n|\r|\n/',trim((string)$str)) as $line){ if(trim($line)==='') continue; $parts=array_map('trim',explode('|',$line,$maxparts)); $out[]=$parts; } return $out;
    }

    private function parse_query_variable($raw){
        $raw=trim((string)$raw);
        if(strpos($raw,'tax_query::')===0) return ['mode'=>'taxonomy','value'=>sanitize_key(substr($raw,11))];
        if(strpos($raw,'_plain_query::')===0) return ['mode'=>'plain','value'=>sanitize_key(substr($raw,14))];
        return ['mode'=>'plain','value'=>sanitize_key($raw)];
    }
    private function query_taxonomy($m){
        $q=$this->parse_query_variable($m['query_var']??'');
        return $q['mode']==='taxonomy' && taxonomy_exists($q['value']) ? $q['value'] : '';
    }
    private function source_key($m){
        if(($m['type']??'')==='range' && ($m['min_dynamic']??'')==='woo_price') return '_price';
        if(!empty($m['query_var'])) { $q=$this->parse_query_variable($m['query_var']); if($q['mode']==='plain' && $q['value']) return $q['value']; }
        if(($m['data_source']??'')==='taxonomy') return sanitize_key($m['taxonomy']);
        if(($m['data_source']??'')==='custom_fields') return sanitize_key($m['custom_field']);
        return 'mairafilters_'.substr(md5(wp_json_encode($m)),0,8);
    }

    private function current_archive_term(){
        if(!(is_tax() || is_category() || is_tag())) return null;
        $obj=get_queried_object();
        return ($obj instanceof \WP_Term) ? $obj : null;
    }

    private function archive_default_for_filter($id,$m,$default,&$archive_auto=false){
        $archive_auto=false;
        // Explicit Maira Filters URL state always wins over inferred archive context.
        $param='mairafilters_'.absint($id);
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public read-only filter state from the URL; no data is modified.
        if(isset($_GET[$param])){
            // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public read-only filter state from the URL; no data is modified.
            $raw = map_deep( wp_unslash( $_GET[ $param ] ), 'sanitize_text_field' );
            if(is_array($raw)) $raw=implode(',',array_map('sanitize_text_field',$raw));
            return sanitize_text_field((string)$raw);
        }

        $term=$this->current_archive_term();
        if(!$term) return $default;
        $type=$m['type']??'';
        if(!in_array($type,['checkboxes','select','radio','visual'],true)) return $default;

        $filter_tax='';
        if(($m['data_source']??'')==='taxonomy' && taxonomy_exists($m['taxonomy']??'')) $filter_tax=sanitize_key($m['taxonomy']);
        if(!$filter_tax) $filter_tax=$this->query_taxonomy($m);

        // Hierarchical Select may declare its taxonomy in the level repeater.
        if($type==='select' && !empty($m['hierarchical']) && !empty($m['select_hierarchy'])){
            foreach($this->parse_lines($m['select_hierarchy'],3) as $level){
                $tax=sanitize_key($level[2]??'');
                if($tax===$term->taxonomy){
                    $archive_auto=true;
                    return $term->taxonomy.'::'.$term->slug;
                }
            }
        }

        if($filter_tax && $filter_tax===$term->taxonomy){
            $archive_auto=true;
            return $term->slug;
        }
        return $default;
    }

    public function filter_shortcode($atts){
        $a=shortcode_atts(['id'=>0,'target'=>'msf-results','show_label'=>'yes'],$atts);
        return $this->render_filter(absint($a['id']),sanitize_html_class($a['target']),$a['show_label']!=='no');
    }

    public function render_filter($id,$target='msf-results',$show_label=true,$widget=[]){
        if(!$id || get_post_type($id)!=='mairafilters_filter') return '';
        $this->enqueue_front(); $m=$this->get_filter($id); $type=$m['type']; $key=$this->source_key($m);
        $label=$m['label'] ?: get_the_title($id); $default=$m['default_enabled'] ? $m['default_value'] : '';
        $archive_auto=false; $default=$this->archive_default_for_filter($id,$m,$default,$archive_auto);
        $apply_method=$widget['apply_type']??$m['apply_type']; $apply_on=$widget['apply_on']??'value_change';
        $provider=sanitize_key($widget['provider']??'mairafilters');
        $layout=$widget['filters_position']??'column';
        if(!in_array($layout,['row','column'],true)) $layout='column';
        $attrs=' data-msf-filter="1" data-filter-id="'.$id.'" data-target="'.esc_attr($target).'" data-provider="'.esc_attr($provider).'" data-type="'.esc_attr($type).'" data-source="'.esc_attr($key).'" data-operator="'.esc_attr($m['rel_operator']).'" data-apply="'.esc_attr($apply_method).'" data-apply-on="'.esc_attr($apply_on).'"';
        $attrs.=' data-more-enabled="'.(!empty($widget['more_enabled'])?'1':'0').'" data-visible-items="'.max(1,absint($widget['visible_items']??5)).'"';
        if($archive_auto){ $term=$this->current_archive_term(); $attrs.=' data-archive-context="1" data-archive-taxonomy="'.esc_attr($term?$term->taxonomy:'').'" data-archive-term="'.esc_attr($term?$term->slug:'').'"'; }
        if($type==='search'){
            $min_chars=isset($widget['search_min_chars']) ? absint($widget['search_min_chars']) : absint($m['search_min_chars']);
            $debounce=isset($widget['search_debounce']) ? absint($widget['search_debounce']) : absint($m['search_debounce']);
            $typing=!empty($widget['search_typing']);
            $attrs.=' data-min-chars="'.$min_chars.'" data-debounce="'.$debounce.'" data-search-typing="'.($typing?'1':'0').'"';
        }
        ob_start(); echo wp_kses( '<div class="msf-filter msf-type-'.esc_attr($type).' msf-layout-'.esc_attr($layout).'"'.$attrs.' style="--msf-layout-direction:'.esc_attr($layout).'">', self::frontend_allowed_html() );
        if($show_label && $label) echo '<div class="msf-filter-label">'.esc_html($label).'</div>';
        switch($type){
            case 'checkboxes': $this->render_choices($m,'checkbox',$default,$widget); break;
            case 'radio': $this->render_choices($m,'radio',$default,$widget); break;
            case 'select': $this->render_select($m,$default); break;
            case 'range': $this->render_range($m,$default); break;
            case 'check_range': $this->render_check_range($m,$default,$widget); break;
            case 'date_range': $this->render_date_range($m,$default); break;
            case 'date_period': $this->render_date_period($m,$default); break;
            case 'rating': $this->render_rating($m,$default,$widget); break;
            case 'alphabet': $this->render_alphabet($m,$default); break;
            case 'search': $this->render_search($m,$default); break;
            case 'visual': $this->render_visual($m,$default,$widget); break;
        }
        if(($widget['apply_on']??'')==='button' || $apply_method==='button') echo '<button type="button" class="msf-apply">'.esc_html($widget['apply_button_text']??'Apply Filters').'</button>'; 
        echo '</div>'; return ob_get_clean();
    }

    private function get_choice_options($m){
        $items=[];
        $selected=array_values(array_filter(array_map('trim',explode(',',(string)$m['include_ids'])),static fn($v)=>$v!==''));

        if($m['data_source']==='taxonomy' && taxonomy_exists($m['taxonomy'])){
            // Fetch all terms so hierarchy can be preserved. Empty terms are filtered below.
            $args=['taxonomy'=>$m['taxonomy'],'hide_empty'=>false,'orderby'=>$m['terms_orderby'],'order'=>$m['terms_order']];
            if(in_array($m['terms_orderby'],['meta_value','meta_value_num'],true) && !empty($m['terms_meta_key'])){
                // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- User-selected term meta ordering is a core filter feature.
                $args['meta_key']=$m['terms_meta_key'];
            }
            $terms=get_terms($args);
            if(!is_wp_error($terms)){
                $by_id=[];
                foreach($terms as $t) $by_id[(int)$t->term_id]=$t;

                // Default behavior: only terms with content are shown, but keep their ancestors
                // so grouped parent/child output does not lose the parent heading.
                $allowed=[];
                if($m['show_empty']){
                    foreach($terms as $t) $allowed[(int)$t->term_id]=true;
                } else {
                    foreach($terms as $t){
                        if((int)$t->count<=0) continue;
                        $cur=$t;
                        while($cur){
                            $allowed[(int)$cur->term_id]=true;
                            $pid=(int)$cur->parent;
                            $cur=$pid && isset($by_id[$pid]) ? $by_id[$pid] : null;
                        }
                    }
                }

                foreach($terms as $t){
                    $tid=(string)$t->term_id;
                    if(empty($allowed[(int)$t->term_id])) continue;
                    if($m['include_mode']==='include' && $selected && !in_array($tid,$selected,true)) continue;
                    if($m['include_mode']==='exclude' && $selected && in_array($tid,$selected,true)) continue;
                    $items[]=['id'=>(int)$t->term_id,'label'=>$t->name,'value'=>$t->slug,'count'=>$t->count,'parent'=>(int)$t->parent];
                }
            }
        } elseif($m['data_source']==='posts'){
            $q=get_posts(['post_type'=>$m['posts_post_type'],'post_status'=>'publish','numberposts'=>-1,'orderby'=>'title','order'=>'ASC']);
            foreach($q as $p){
                $pid=(string)$p->ID;
                if($m['include_mode']==='include' && $selected && !in_array($pid,$selected,true)) continue;
                if($m['include_mode']==='exclude' && $selected && in_array($pid,$selected,true)) continue;
                $lab=$m['posts_label_field']==='post_name'?$p->post_name:$p->post_title;
                $val=$m['posts_value_field']==='post_name'?$p->post_name:$pid;
                $items[]=['id'=>(int)$p->ID,'label'=>$lab,'value'=>$val,'count'=>null,'parent'=>0];
            }
        } elseif($m['data_source']==='custom_fields' && !empty($m['custom_field']) && $m['custom_get_choices']){
            $key=$m['custom_field']; $seen=[];
            if(($m['field_source_plugin']??'')==='acf' && function_exists('acf_get_field')){
                $field=acf_get_field($key);
                if(is_array($field) && !empty($field['choices']) && is_array($field['choices'])){
                    foreach($field['choices'] as $v=>$label){
                        $v=(string)$v; if($v===''||isset($seen[$v])) continue;
                        if($m['include_mode']==='include' && $selected && !in_array($v,$selected,true)) continue;
                        if($m['include_mode']==='exclude' && $selected && in_array($v,$selected,true)) continue;
                        $seen[$v]=1; $items[]=['id'=>0,'label'=>(string)$label,'value'=>$v,'count'=>null,'parent'=>0];
                    }
                }
            }
            if(!$items){
                global $wpdb;
                // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- Read-only distinct meta lookup is required for dynamic filter choices.
                $vals=$wpdb->get_col($wpdb->prepare("SELECT DISTINCT meta_value FROM {$wpdb->postmeta} WHERE meta_key=%s AND meta_value<>'' ORDER BY meta_value ASC LIMIT 500",$key));
                foreach($vals as $raw){
                    $decoded=maybe_unserialize($raw); $list=is_array($decoded)?$decoded:[$decoded];
                    foreach($list as $v){
                        if(is_array($v)||is_object($v)) continue;
                        $v=(string)$v; if($v===''||isset($seen[$v])) continue;
                        if($m['include_mode']==='include' && $selected && !in_array($v,$selected,true)) continue;
                        if($m['include_mode']==='exclude' && $selected && in_array($v,$selected,true)) continue;
                        $seen[$v]=1; $items[]=['id'=>0,'label'=>$v,'value'=>$v,'count'=>null,'parent'=>0];
                    }
                }
            }
        } else {
            foreach($this->parse_lines(($m['type']==='select' && !empty($m['select_manual_options']))?$m['select_manual_options']:$m['manual_options'],3) as $p){
                $val=(string)($p[1]??($p[0]??''));
                if($m['include_mode']==='include' && $selected && !in_array($val,$selected,true)) continue;
                if($m['include_mode']==='exclude' && $selected && in_array($val,$selected,true)) continue;
                $items[]=['id'=>0,'label'=>$p[0]??'','value'=>$val,'count'=>null,'parent'=>0];
            }
        }
        return $items;
    }

    private function render_choice_item($m,$o,$input,$defaults,$extra_class=''){
        $checked=in_array((string)$o['value'],$defaults,true);
        echo '<label class="msf-option '.esc_attr($extra_class).'" data-term-id="'.absint($o['id']??0).'" data-option-label="'.esc_attr(mb_strtolower($o['label'])).'" data-parent="'.absint($o['parent']??0).'">';
        
        $name_attr=$input==='radio'?' name="msf-radio-'.esc_attr(substr(md5(wp_json_encode([$m['taxonomy']??'',$m['custom_field']??'',$m['query_var']??'',$m['manual_options']??''])),0,10)).'"':'';
        $deselect_attr=$input==='radio' && !empty($m['radio_deselect'])?' data-msf-radio-deselect="1"':'';
        echo wp_kses( '<input class="msf-control" type="'.esc_attr($input).'"'.$name_attr.$deselect_attr.' value="'.esc_attr($o['value']).'" '.checked($checked,true,false).'>', self::frontend_allowed_html() );
        echo '<span class="msf-control-ui"><span class="msf-checkbox-icon">✓</span></span><span class="msf-option-label">'.esc_html($o['label']).'</span>';
        if($m['show_counts'] && $o['count']!==null) echo '<span class="msf-option-count">'.absint($o['count']).'</span>';
        echo '</label>';
    }

    private function grouped_branch_has_selected($by_parent,$parent_id,$defaults,$guard=0){
        if($guard>50 || empty($by_parent[$parent_id])) return false;
        foreach($by_parent[$parent_id] as $child){
            if(in_array((string)($child['value']??''),$defaults,true)) return true;
            $cid=(int)($child['id']??0);
            if($cid && $this->grouped_branch_has_selected($by_parent,$cid,$defaults,$guard+1)) return true;
        }
        return false;
    }

    private function render_grouped_choice_level($m,$by_parent,$parent_id,$input,$defaults,$depth=0,$more=false,$visible=5){
        if(empty($by_parent[$parent_id])) return;
        $top_index=0;
        foreach($by_parent[$parent_id] as $o){
            $id=(int)($o['id']??0);
            $has_children=!empty($by_parent[$id]);
            $top_hidden=$depth===0 && $more && $top_index >= $visible;
            $top_class=$top_hidden?' msf-more-hidden':'';
            if($has_children){
                $open=$this->grouped_branch_has_selected($by_parent,$id,$defaults);
                echo '<div class="msf-term-group'.($open?' is-open':'').esc_attr($top_class).'" data-term-group="'.absint($id).'" data-depth="'.absint($depth).'">';
                echo '<div class="msf-term-parent-row">';
                if(!empty($m['collapsible'])) echo '<button type="button" class="msf-term-collapse" aria-expanded="'.($open?'true':'false').'" aria-label="Toggle child terms"><span class="msf-term-collapse-icon">'.($open?'−':'+').'</span></button>';
                $this->render_choice_item($m,$o,$input,$defaults,'msf-parent-option');
                echo '</div>';
                echo '<div class="msf-term-children"'.(!empty($m['collapsible']) && !$open?' hidden':'').'>';
                $this->render_grouped_choice_level($m,$by_parent,$id,$input,$defaults,$depth+1,false,$visible);
                echo '</div></div>';
            } else {
                $classes=[];
                if($depth) $classes[]='msf-child-option';
                if($top_hidden) $classes[]='msf-more-hidden';
                $this->render_choice_item($m,$o,$input,$defaults,implode(' ',$classes));
            }
            if($depth===0) $top_index++;
        }
    }

    private function render_choices($m,$input,$default,$widget=[]){
        $defaults=array_filter(array_map('trim',explode(',',$default)));
        $items=$this->get_choice_options($m);
        $search=!empty($widget['search_enabled']); $more=!empty($widget['more_enabled']); $drop=!empty($widget['dropdown_enabled']); $scroll=!empty($widget['scroll_enabled']);
        $visible=max(1,absint($widget['visible_items']??5)); $maxh=max(100,absint($widget['scroll_height']??260));
        if($drop) echo '<button type="button" class="msf-checkbox-dropdown-toggle" aria-expanded="true"><span>'.esc_html($widget['dropdown_label']??'Filters').'</span><span class="msf-collapse-icon">⌃</span></button><div class="msf-checkbox-dropdown-body">';
        if($search) echo '<div class="msf-checkbox-search"><span>⌕</span><input type="search" placeholder="'.esc_attr($widget['search_placeholder']??'Search options...').'" autocomplete="off"></div>';

        $grouped=in_array($input,['checkbox','radio'],true) && $m['data_source']==='taxonomy' && !empty($m['group_parents']);
        echo '<div class="msf-options'.($scroll?' msf-options-scroll':'').($grouped?' msf-grouped-options':'').'"'.($scroll?' style="'.esc_attr('--msf-scroll-height:'.$maxh.'px').'"':'').'>';

        if($input==='radio' && !empty($m['radio_add_all'])){
            $all=['id'=>0,'label'=>$m['radio_all_label']?:'All','value'=>'','count'=>null,'parent'=>0];
            $this->render_choice_item($m,$all,'radio',$defaults,'msf-radio-all');
        }

        if($grouped){
            $ids=array_column($items,'id'); $idset=array_fill_keys(array_map('intval',$ids),true);
            $by_parent=[];
            foreach($items as $o){
                $parent=(int)($o['parent']??0);
                // If a selected/visible child remains but its original parent is not in the set,
                // promote it to the root so the option is never lost.
                if($parent && empty($idset[$parent])) $parent=0;
                $by_parent[$parent][]=$o;
            }
            $this->render_grouped_choice_level($m,$by_parent,0,$input,$defaults,0,$more,$visible);
        } else {
            foreach($items as $i=>$o){
                $hidden=$more && $i >= $visible;
                $this->render_choice_item($m,$o,$input,$defaults,$hidden?'msf-more-hidden':'');
            }
        }
        echo '</div>';

        $more_count=$grouped?count($by_parent[0]??[]):count($items);
        if($more && $more_count>$visible) echo '<button type="button" class="msf-more-toggle" data-more="'.esc_attr($widget['more_text']??'Show more').'" data-less="'.esc_attr($widget['less_text']??'Show less').'" aria-expanded="false">'.esc_html($widget['more_text']??'Show more').'</button>';
        if($drop) echo '</div>';
    }

    private function render_select($m,$default){
        if(!empty($m['hierarchical']) && !empty($m['select_hierarchy'])){
            $this->render_hierarchical_select($m,$default); return;
        }
        echo '<select class="msf-control msf-select"><option value="">'.esc_html($m['placeholder'] ?: 'Select...').'</option>'; foreach($this->get_choice_options($m) as $o) echo '<option value="'.esc_attr($o['value']).'" data-term-id="'.absint($o['id']??0).'" data-parent="'.absint($o['parent']??0).'" '.selected($default,$o['value'],false).'>'.esc_html($o['label']).($m['show_counts']&&$o['count']!==null?' ('.absint($o['count']).')':'').'</option>'; echo '</select>';
    }

    private function get_hierarchy_terms($taxonomy,$m){
        $args=['taxonomy'=>$taxonomy,'hide_empty'=>false,'orderby'=>$m['terms_orderby'],'order'=>$m['terms_order']];
        if(in_array($m['terms_orderby'],['meta_value','meta_value_num'],true) && !empty($m['terms_meta_key'])){
                // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- User-selected term meta ordering is a core filter feature.
                $args['meta_key']=$m['terms_meta_key'];
            }
        $terms=get_terms($args); if(is_wp_error($terms)) return [];
        if(!empty($m['show_empty'])) return $terms;
        $by_id=[]; foreach($terms as $t)$by_id[(int)$t->term_id]=$t;
        $allowed=[];
        foreach($terms as $t){
            if((int)$t->count<=0) continue;
            $cur=$t; $guard=0;
            while($cur && $guard++<50){
                $allowed[(int)$cur->term_id]=true; $pid=(int)$cur->parent;
                $cur=$pid&&isset($by_id[$pid])?$by_id[$pid]:null;
            }
        }
        return array_values(array_filter($terms,static fn($t)=>!empty($allowed[(int)$t->term_id])));
    }

    private function render_hierarchical_select($m,$default){
        $levels=$this->parse_lines($m['select_hierarchy'],3);
        if(!$levels){ echo '<select class="msf-control msf-select"><option value="">'.esc_html($m['placeholder'] ?: 'Select...').'</option></select>'; return; }
        echo '<div class="msf-select-hierarchy">';
        foreach($levels as $i=>$level){
            $label=$level[0]??''; $placeholder=$level[1]??'Select...'; $tax=sanitize_key($level[2]??'category');
            if(!taxonomy_exists($tax)) continue;
            $terms=$this->get_hierarchy_terms($tax,$m);
            echo '<div class="msf-select-level" data-level="'.absint($i).'">';
            if($label) echo '<label class="msf-select-level-label">'.esc_html($label).'</label>';
            echo '<select class="msf-hierarchy-select msf-select" data-taxonomy="'.esc_attr($tax).'" data-level="'.absint($i).'"><option value="">'.esc_html($placeholder).'</option>';
            foreach($terms as $t) echo '<option value="'.esc_attr($t->slug).'" data-term-id="'.absint($t->term_id).'" data-parent="'.absint($t->parent).'">'.esc_html($t->name).'</option>';
            echo '</select></div>';
        }
        echo '<input type="hidden" class="msf-control msf-hierarchy-value" value="'.esc_attr($default).'">';
        echo '</div>';
    }
    private function dynamic_range_bounds($m){
        $mode=$m['min_dynamic']??'none'; if($mode==='none') return [(float)$m['min'],(float)$m['max']];
        global $wpdb; $key=sanitize_key($m['query_var'] ?: $m['custom_field']); $table='';
        if($mode==='woo_price'){ $key='_price'; $table=$wpdb->postmeta; }
        elseif($mode==='post_meta') $table=$wpdb->postmeta;
        elseif($mode==='term_meta') $table=$wpdb->termmeta;
        elseif($mode==='user_meta') $table=$wpdb->usermeta;
        if($key && $table){
            if($table===$wpdb->postmeta){
                // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- Aggregate meta bounds are calculated live for dynamic range filters.
                $row=$wpdb->get_row($wpdb->prepare("SELECT MIN(CAST(meta_value AS DECIMAL(20,6))) mn, MAX(CAST(meta_value AS DECIMAL(20,6))) mx FROM {$wpdb->postmeta} WHERE meta_key=%s AND meta_value<>''",$key),ARRAY_A);
            } elseif($table===$wpdb->termmeta){
                // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- Aggregate meta bounds are calculated live for dynamic range filters.
                $row=$wpdb->get_row($wpdb->prepare("SELECT MIN(CAST(meta_value AS DECIMAL(20,6))) mn, MAX(CAST(meta_value AS DECIMAL(20,6))) mx FROM {$wpdb->termmeta} WHERE meta_key=%s AND meta_value<>''",$key),ARRAY_A);
            } else {
                // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- Aggregate meta bounds are calculated live for dynamic range filters.
                $row=$wpdb->get_row($wpdb->prepare("SELECT MIN(CAST(meta_value AS DECIMAL(20,6))) mn, MAX(CAST(meta_value AS DECIMAL(20,6))) mx FROM {$wpdb->usermeta} WHERE meta_key=%s AND meta_value<>''",$key),ARRAY_A);
            }
            if($row && $row['mn']!==null) return [(float)$row['mn'],(float)$row['mx']];
        }
        return [(float)$m['min'],(float)$m['max']];
    }
    private function render_range($m,$default){
        [$min,$max]=$this->dynamic_range_bounds($m); if($max<$min){$t=$min;$min=$max;$max=$t;} $step=(float)$m['step'] ?: 1; $dv=explode(':',$default); $from=isset($dv[0])&&$dv[0]!==''?(float)$dv[0]:$min; $to=isset($dv[1])&&$dv[1]!==''?(float)$dv[1]:$max;
        echo '<div class="msf-range-wrap" data-prefix="'.esc_attr($m['prefix']).'" data-suffix="'.esc_attr($m['suffix']).'" data-decimals="'.absint($m['decimals']).'" data-decimal-sep="'.esc_attr($m['decimal_sep']).'" data-thousand-sep="'.esc_attr($m['thousand_sep']).'" data-input-separators="'.(!empty($m['inputs_separators'])?'1':'0').'">';
        echo '<div class="msf-dual-range"><div class="msf-range-track"></div><div class="msf-range-fill"></div><input class="msf-control msf-range-min" type="range" min="'.esc_attr($min).'" max="'.esc_attr($max).'" step="'.esc_attr($step).'" value="'.esc_attr($from).'"><input class="msf-control msf-range-max" type="range" min="'.esc_attr($min).'" max="'.esc_attr($max).'" step="'.esc_attr($step).'" value="'.esc_attr($to).'"></div><div class="msf-range-values"><span class="msf-range-from-text"></span><span class="msf-range-to-text"></span></div>';
        if($m['inputs_enabled']) echo '<div class="msf-range-inputs"><div class="msf-range-input-shell"><span class="msf-range-input-prefix">'.esc_html($m['prefix']).'</span><input class="msf-number-min" type="text" inputmode="decimal" data-raw="'.esc_attr($from).'" value="'.esc_attr($from).'"><span class="msf-range-input-suffix">'.esc_html($m['suffix']).'</span></div><span class="msf-range-input-divider">–</span><div class="msf-range-input-shell"><span class="msf-range-input-prefix">'.esc_html($m['prefix']).'</span><input class="msf-number-max" type="text" inputmode="decimal" data-raw="'.esc_attr($to).'" value="'.esc_attr($to).'"><span class="msf-range-input-suffix">'.esc_html($m['suffix']).'</span></div></div>';
        echo '</div>';
    }
    private function render_check_range($m,$default,$widget=[]){
        $defaults=array_filter(array_map('trim',explode(',',(string)$default)));
        $rows=$this->parse_lines($m['check_range_options']??'',2);
        $search=!empty($widget['search_enabled']); $more=!empty($widget['more_enabled']); $drop=!empty($widget['dropdown_enabled']); $scroll=!empty($widget['scroll_enabled']);
        $visible=max(1,absint($widget['visible_items']??5)); $maxh=max(100,absint($widget['scroll_height']??260));
        if($drop) echo '<button type="button" class="msf-checkbox-dropdown-toggle" aria-expanded="true"><span>'.esc_html($widget['dropdown_label']??'Filters').'</span><span class="msf-collapse-icon">⌃</span></button><div class="msf-checkbox-dropdown-body">';
        if($search) echo '<div class="msf-checkbox-search"><span>⌕</span><input type="search" placeholder="'.esc_attr($widget['search_placeholder']??'Search options...').'" autocomplete="off"></div>';
        echo '<div class="msf-options'.($scroll?' msf-options-scroll':'').'"'.($scroll?' style="'.esc_attr('--msf-scroll-height:'.$maxh.'px').'"':'').'>';
        $count=0;
        foreach($rows as $p){
            $min=$p[0]??''; $max=$p[1]??''; if($min===''&&$max==='') continue; $value=$min.':'.$max;
            $fmt=function($n)use($m){$n=(float)$n;return number_format($n,max(0,(int)$m['decimals']),$m['decimal_sep']?:'.',$m['thousand_sep']??',');};
            $label=($m['prefix']??'').$fmt($min).($m['suffix']??'').' — '.($m['prefix']??'').$fmt($max).($m['suffix']??'');
            $hidden=$more && $count >= $visible; $count++;
            echo '<label class="msf-option'.($hidden?' msf-more-hidden':'').'" data-option-label="'.esc_attr(strtolower(wp_strip_all_tags($label))).'"><input type="checkbox" class="msf-control" value="'.esc_attr($value).'" '.checked(in_array($value,$defaults,true),true,false).'><span class="msf-control-ui"></span><span class="msf-option-label">'.esc_html($label).'</span></label>';
        }
        echo '</div>';
        if($more && $count>$visible) echo '<button type="button" class="msf-more-toggle" data-more="'.esc_attr($widget['more_text']??'Show more').'" data-less="'.esc_attr($widget['less_text']??'Show less').'">'.esc_html($widget['more_text']??'Show more').'</button>';
        if($drop) echo '</div>';
    }

    private function resolve_date_limit($raw){
        $raw=trim((string)$raw); if($raw==='') return '';
        if(preg_match('/^\d{4}-\d{2}-\d{2}$/',$raw)) return $raw;
        $base=current_time('timestamp');
        if(preg_match('/^(?:today|current)(?:\s*([+-])\s*(\d+)\s*(day|days|week|weeks|month|months|year|years))?$/i',$raw,$m)){
            if(!empty($m[1])){ $n=(int)$m[2]*($m[1]==='-'?-1:1); $unit=strtolower($m[3]); $unit=rtrim($unit,'s'); $base=strtotime(($n>=0?'+':'').$n.' '.$unit,$base); }
            return wp_date('Y-m-d',$base);
        }
        return '';
    }
    private function split_date_default($default){
        $default=trim((string)$default); if(!$default) return ['',''];
        if(strpos($default,':')!==false) return array_pad(explode(':',$default,2),2,'');
        if(preg_match('/^(\d{4}[.\/-]\d{1,2}[.\/-]\d{1,2})\s*-\s*(\d{4}[.\/-]\d{1,2}[.\/-]\d{1,2})$/',$default,$m)) return [str_replace(['.','/'],'-',$m[1]),str_replace(['.','/'],'-',$m[2])];
        return ['',''];
    }
    private function render_date_range($m,$default){
        $d=$this->split_date_default($default); $min='';$max='';
        if(($m['available_dates']??'all')==='future') $min=wp_date('Y-m-d',current_time('timestamp'));
        elseif(($m['available_dates']??'all')==='past') $max=wp_date('Y-m-d',current_time('timestamp'));
        elseif(($m['available_dates']??'all')==='custom'){ $min=$this->resolve_date_limit($m['date_min']??''); $max=$this->resolve_date_limit($m['date_max']??''); }
        echo '<div class="msf-date-range" data-date-format="'.esc_attr($m['date_format']).'">';
        echo '<div class="msf-date-field"><input class="msf-date-display msf-date-display-from" type="text" readonly placeholder="'.esc_attr($m['from_placeholder']).'" data-min="'.esc_attr($min).'" data-max="'.esc_attr($max).'"><input class="msf-control msf-date-from" type="hidden" value="'.esc_attr($d[0]??'').'"><button type="button" class="msf-date-clear" aria-label="Clear from date">×</button></div>';
        echo '<span class="msf-date-separator">–</span>';
        echo '<div class="msf-date-field"><input class="msf-date-display msf-date-display-to" type="text" readonly placeholder="'.esc_attr($m['to_placeholder']).'" data-min="'.esc_attr($min).'" data-max="'.esc_attr($max).'"><input class="msf-control msf-date-to" type="hidden" value="'.esc_attr($d[1]??'').'"><button type="button" class="msf-date-clear" aria-label="Clear to date">×</button></div>';
        echo '</div>';
    }
    private function render_date_period($m,$default){
        $d=$this->split_date_default($default); $min=''; $max='';
        if(($m['available_dates']??'all')==='future') $min=wp_date('Y-m-d',current_time('timestamp'));
        elseif(($m['available_dates']??'all')==='past') $max=wp_date('Y-m-d',current_time('timestamp'));
        elseif(($m['available_dates']??'all')==='custom'){ $min=$this->resolve_date_limit($m['date_min']??''); $max=$this->resolve_date_limit($m['date_max']??''); }
        echo '<div class="msf-date-period" data-period-type="'.esc_attr($m['period_type']??'custom_range').'" data-button-text="'.esc_attr($m['datepicker_button_text']??'Select Date').'" data-start-end="'.(!empty($m['period_start_end_enabled'])?'1':'0').'" data-start-format="'.esc_attr($m['period_start_format']??'mm/dd/yy').'" data-separator="'.esc_attr($m['period_separator']??' - ').'" data-end-format="'.esc_attr($m['period_end_format']??'mm/dd/yy').'" data-min="'.esc_attr($min).'" data-max="'.esc_attr($max).'">';
        echo '<button type="button" class="msf-period-nav msf-period-prev" aria-label="Previous period">‹</button>';
        echo '<button type="button" class="msf-period-picker-button">'.esc_html($m['datepicker_button_text']??'Select Date').' <span class="msf-period-caret">⌄</span></button><button type="button" class="msf-period-clear" aria-label="Clear date period">×</button>';
        echo '<button type="button" class="msf-period-nav msf-period-next" aria-label="Next period">›</button>';
        echo '<input type="hidden" class="msf-control msf-period-from" value="'.esc_attr($d[0]??'').'">';
        echo '<input type="hidden" class="msf-period-to" value="'.esc_attr($d[1]??'').'">';
        echo '<div class="msf-period-calendar" hidden><div class="msf-period-cal-head"><button type="button" class="msf-period-cal-nav msf-period-cal-prev">‹</button><div class="msf-period-cal-caption"></div><button type="button" class="msf-period-cal-nav msf-period-cal-next">›</button></div><div class="msf-period-weekdays"><span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span><span>Su</span></div><div class="msf-period-days"></div></div>';
        echo '</div>';
    }
    private function render_rating($m,$default,$widget=[]){
        $max=max(1,min(10,absint($m['rating_max'])));
        $icon_html='<span class="msf-rating-glyph" aria-hidden="true">★</span>';
        if(!empty($widget['rating_icon']) && is_array($widget['rating_icon']) && class_exists('\Elementor\Icons_Manager')){
            ob_start(); \Elementor\Icons_Manager::render_icon($widget['rating_icon'],['aria-hidden'=>'true']); $tmp=ob_get_clean(); if($tmp) $icon_html=$tmp;
        }
        echo '<div class="msf-rating" role="radiogroup">';
        for($i=1;$i<=$max;$i++) echo '<button type="button" class="msf-rating-star' . esc_attr( (float) $default >= $i ? ' is-active' : '' ) . '" data-value="' . esc_attr( absint( $i ) ) . '" aria-label="' . esc_attr( $i . ' stars' ) . '">' . wp_kses_post( $icon_html ) . '</button>';
        echo '<input type="hidden" class="msf-control" value="'.esc_attr($default).'"></div>';
    }
    private function render_alphabet($m,$default){
        $behavior=($m['alphabet_behavior']??'radio')==='checkbox'?'checkbox':'radio';
        $raw=(string)($m['alphabet_options']??'');
        $opts=array_values(array_filter(array_map('trim',preg_split('/\s*,\s*/',$raw)),static fn($v)=>$v!==''));
        if(!$opts) $opts=range('A','Z');
        $defaults=$behavior==='checkbox'?array_values(array_filter(array_map('trim',explode(',',(string)$default)))):[trim((string)$default)];
        echo '<div class="msf-alphabet" data-behavior="'.esc_attr($behavior).'" data-deselect="'.(!empty($m['alphabet_deselect'])?'1':'0').'">';
        foreach($opts as $l){
            $l=strtoupper(substr(wp_strip_all_tags($l),0,8));
            if($l==='') continue;
            $active=in_array($l,$defaults,true);
            echo '<button type="button" class="msf-alpha'.($active?' is-active':'').'" data-value="'.esc_attr($l).'" aria-pressed="'.($active?'true':'false').'">'.esc_html($l).'</button>';
        }
        echo '<input type="hidden" class="msf-control" value="'.esc_attr($behavior==='radio'?($defaults[0]??''):'').'">';
        echo '</div>';
    }
    private function render_search($m,$default){ echo '<div class="msf-search-wrap"><input class="msf-control msf-search" type="search" value="'.esc_attr($default).'" placeholder="'.esc_attr($m['search_placeholder']).'" autocomplete="off"></div>'; }
    private function visual_admin_options($m){
        $rows=$this->parse_lines($m['visual_options']??'',3); $out=[];
        foreach($rows as $r){ $label=trim($r[0]??''); $value=trim($r[1]??''); $visual=trim($r[2]??''); if($value==='') continue; $out[$value]=['label'=>$label,'visual'=>$visual]; }
        return $out;
    }
    private function render_visual($m,$default,$widget=[]){
        $behavior=($m['visual_behavior']??'checkbox')==='radio'?'radio':'checkbox';
        $mapped=$this->visual_admin_options($m); $items=[];
        if(($m['data_source']??'')==='taxonomy' && taxonomy_exists($m['taxonomy']??'')){
            foreach($this->get_choice_options($m) as $o){ $slug=(string)$o['value']; if(isset($mapped[$slug])) $items[]=['label'=>$mapped[$slug]['label']?:$o['label'],'value'=>$slug,'visual'=>$mapped[$slug]['visual'],'count'=>$o['count']??null]; }
        } elseif(($m['data_source']??'')==='posts'){
            foreach($this->get_choice_options($m) as $o){ $v=(string)$o['value']; if(isset($mapped[$v])) $items[]=['label'=>$mapped[$v]['label']?:$o['label'],'value'=>$v,'visual'=>$mapped[$v]['visual'],'count'=>$o['count']??null]; }
        } else {
            foreach($mapped as $v=>$x) $items[]=['label'=>$x['label']?:$v,'value'=>$v,'visual'=>$x['visual'],'count'=>null];
        }
        $defaults=$behavior==='checkbox'?array_values(array_filter(array_map('trim',explode(',',(string)$default)))):[trim((string)$default)];
        $search=!empty($widget['search_enabled']); $more=!empty($widget['more_enabled']); $drop=!empty($widget['dropdown_enabled']); $scroll=!empty($widget['scroll_enabled']);
        $visible=max(1,absint($widget['visible_items']??5)); $maxh=max(100,absint($widget['scroll_height']??260));
        if($drop) echo '<button type="button" class="msf-checkbox-dropdown-toggle" aria-expanded="true"><span>'.esc_html($widget['dropdown_label']??'Filters').'</span><span class="msf-collapse-icon">⌃</span></button><div class="msf-checkbox-dropdown-body">';
        if($search) echo '<div class="msf-checkbox-search"><span>⌕</span><input type="search" placeholder="'.esc_attr($widget['search_placeholder']??'Search options...').'" autocomplete="off"></div>';
        echo '<div class="msf-visual-options msf-options'.($scroll?' msf-options-scroll':'').'" data-behavior="'.esc_attr($behavior).'" data-deselect="'.(!empty($m['visual_deselect'])?'1':'0').'"'.($scroll?' style="'.esc_attr('--msf-scroll-height:'.$maxh.'px').'"':'').'>';
        $index=0;
        if($behavior==='radio' && !empty($m['visual_add_all'])){
            $items=array_merge([['label'=>$m['visual_all_label']?:'All','value'=>'','visual'=>'','count'=>null]],$items);
        }
        foreach($items as $o){
            $active=$o['value']==='' ? empty(array_filter($defaults)) : in_array((string)$o['value'],$defaults,true);
            $hidden=$more && $index >= $visible; $index++;
            echo '<button type="button" class="msf-visual-item'.($active?' is-active':'').($hidden?' msf-more-hidden':'').'" data-value="'.esc_attr($o['value']).'" data-option-label="'.esc_attr(strtolower(wp_strip_all_tags($o['label']))).'" aria-pressed="'.($active?'true':'false').'">';
            if(($m['visual_type']??'color')==='color') echo '<span class="msf-swatch" style="--msf-swatch:'.esc_attr($o['visual'] ?: '#ddd').'"></span>';
            elseif(($m['visual_type']??'')==='image' && $o['visual']) { $img=$o['visual']; $aid=attachment_url_to_postid($img); if($aid){$sized=wp_get_attachment_image_url($aid,$widget['image_size']??'large'); if($sized)$img=$sized;} echo '<span class="msf-swatch msf-image" style="background-image:url(\''.esc_url($img).'\')"></span>'; }
            if(!empty($widget['show_items_label'])) echo '<span class="msf-visual-label">'.esc_html($o['label']).'</span>';
            if(!empty($m['show_counts']) && array_key_exists('count',$o) && $o['count']!==null) echo '<span class="msf-option-count msf-visual-count">'.absint($o['count']).'</span>';
            echo '</button>';
        }
        echo '<input type="hidden" class="msf-control" value="'.esc_attr($behavior==='radio'?($defaults[0]??''):'').'"></div>';
        if($more && $index>$visible) echo '<button type="button" class="msf-more-toggle" data-more="'.esc_attr($widget['more_text']??'Show more').'" data-less="'.esc_attr($widget['less_text']??'Show less').'">'.esc_html($widget['more_text']??'Show more').'</button>';
        if($drop) echo '</div>';
    }

    public function results_shortcode($atts){
        $a=shortcode_atts(['post_type'=>'post','posts_per_page'=>12,'id'=>'msf-results','columns'=>3,'show_count'=>'yes','show_reset'=>'yes','pagination'=>'yes','orderby'=>'date','order'=>'DESC'],$atts);
        return $this->render_results($a);
    }
    public function render_results($a){
        $this->enqueue_front(); $id=sanitize_html_class($a['id']); $args=['post_type'=>sanitize_key($a['post_type']),'posts_per_page'=>max(1,absint($a['posts_per_page'])),'post_status'=>'publish','paged'=>1,'orderby'=>sanitize_key($a['orderby']),'order'=>strtoupper($a['order'])==='ASC'?'ASC':'DESC']; $q=new WP_Query($args);
        ob_start(); echo '<div class="msf-results-shell" data-msf-results-shell="'.esc_attr($id).'">';
        if($a['show_count']==='yes'||$a['show_reset']==='yes'){ echo '<div class="msf-results-toolbar">'; if($a['show_count']==='yes') echo '<span class="msf-count"><strong>'.esc_html( number_format_i18n($q->found_posts) ).'</strong> results</span>'; if($a['show_reset']==='yes') echo '<button type="button" class="msf-reset" data-target="'.esc_attr($id).'">Reset filters</button>'; echo '</div>'; }
        echo '<div id="'.esc_attr($id).'" class="msf-results" style="--msf-columns:'.esc_attr( max(1,min(6,absint($a['columns']))) ).'" data-target="'.esc_attr($id).'" data-post-type="'.esc_attr($a['post_type']).'" data-per-page="'.esc_attr( absint($a['posts_per_page']) ).'" data-orderby="'.esc_attr($a['orderby']).'" data-order="'.esc_attr($a['order']).'" data-pagination="'.esc_attr($a['pagination']).'">' . wp_kses( $this->render_posts( $q ), self::frontend_allowed_html() ) . '</div>';
        echo wp_kses( $this->render_pagination( $q, $id, $a['pagination'] === 'yes' ), self::frontend_allowed_html() ); echo '</div>'; wp_reset_postdata(); return ob_get_clean();
    }
    private function render_posts($q){
        ob_start(); if($q->have_posts()){ while($q->have_posts()){ $q->the_post(); $id=get_the_ID(); echo '<article class="msf-card">'; if(has_post_thumbnail()) echo '<a class="msf-card-image" href="'.esc_url(get_permalink()).'">'.wp_kses_post( get_the_post_thumbnail($id,'medium_large') ).'</a>'; echo '<div class="msf-card-body"><h3 class="msf-card-title"><a href="'.esc_url(get_permalink()).'">'.esc_html(get_the_title()).'</a></h3>'; if(get_post_type()==='product'&&function_exists('wc_get_product')){ $p=wc_get_product($id); if($p) echo '<div class="msf-card-price">'.wp_kses_post( $p->get_price_html() ).'</div>'; } echo '<div class="msf-card-excerpt">'.esc_html(wp_trim_words(get_the_excerpt(),20)).'</div></div></article>'; } } else echo '<div class="msf-empty">No results found.</div>'; return ob_get_clean();
    }
    private function render_pagination($q,$target,$show=true){ if(!$show || $q->max_num_pages<2) return ''; $out='<nav class="msf-pagination" data-target="'.esc_attr($target).'">'; for($i=1;$i<=$q->max_num_pages;$i++) $out .= '<button type="button" data-page="' . esc_attr( absint( $i ) ) . '" class="' . esc_attr( $i === 1 ? 'is-active' : '' ) . '">' . esc_html( absint( $i ) ) . '</button>'; return $out.'</nav>'; }
    public function active_filters_shortcode($atts){ $this->enqueue_front(); $a=shortcode_atts(['target'=>'msf-results','empty_text'=>''],$atts); return '<div class="msf-active-filters" data-target="'.esc_attr($a['target']).'" data-empty-text="'.esc_attr($a['empty_text']).'"></div>'; }

    public function ajax_query(){
        check_ajax_referer('mairafilters_ajax','nonce');
        $global=$this->get_global_settings(); if(!empty($global['ajax_signatures']) && !wp_verify_nonce(sanitize_text_field( wp_unslash( $_POST['signature'] ?? '' ) ),'mairafilters_ajax_signature')) wp_send_json_error(['message'=>'Invalid Maira Filters request signature'],403);
        $post_type=sanitize_key( wp_unslash( $_POST['post_type'] ?? 'post' ) ); $pp=max(1,min(100,absint( wp_unslash( $_POST['per_page'] ?? 12 ) ))); $page=max(1,absint( wp_unslash( $_POST['page'] ?? 1 ) ));
        $filters=json_decode( sanitize_textarea_field( wp_unslash( $_POST['filters'] ?? '[]' ) ), true ); if(!is_array($filters)) $filters=[];
        $orderby=sanitize_key( wp_unslash( $_POST['orderby'] ?? 'date' ) ); $order=strtoupper(sanitize_text_field( wp_unslash( $_POST['order'] ?? 'DESC' ) ))==='ASC'?'ASC':'DESC'; $meta_key=sanitize_key( wp_unslash( $_POST['meta_key'] ?? '' ) );
        $allowed_orderby=['ID','rand','author','title','name','date','modified','comment_count','meta_value','meta_value_num','menu_order','none'];
        if(in_array($orderby,['_price','total_sales','_wc_average_rating','_wc_review_count'],true)){ $meta_key=$orderby; $orderby='meta_value_num'; }
        elseif(!in_array($orderby,$allowed_orderby,true)) $orderby='date';
        $args=['post_type'=>$post_type,'posts_per_page'=>$pp,'post_status'=>'publish','paged'=>$page,'orderby'=>$orderby,'order'=>$order];
        if($meta_key){
            // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Meta-based sorting is explicitly selected by the user.
            $args['meta_key']=$meta_key;
        }
        $tax=[];$meta=[];$date_query=[];
        foreach($filters as $f){
            $filter_id=absint($f['filter_id']??0); if(!$filter_id) continue; $m=$this->get_filter($filter_id); $type=$m['type']; $value=$f['value']??''; if($value===''||$value===[]||$value===null) continue;
            $source=$this->source_key($m);
            if(in_array($type,['checkboxes','radio','select','visual'],true)){
                $vals=is_array($value)?$value:[$value];
                if($type==='select' && !empty($m['hierarchical']) && is_string($value) && strpos($value,'::')!==false){
                    [$htax,$hslug]=array_pad(explode('::',$value,2),2,'');
                    $htax=sanitize_key($htax); $hslug=sanitize_title($hslug);
                    if($htax && $hslug && taxonomy_exists($htax)) $tax[]=['taxonomy'=>$htax,'field'=>'slug','terms'=>[$hslug],'operator'=>'IN'];
                } elseif(($qtax=$this->query_taxonomy($m))){ $tax[]=['taxonomy'=>$qtax,'field'=>'slug','terms'=>array_map('sanitize_title',$vals),'operator'=>'IN'];
                } elseif($m['data_source']==='taxonomy' && taxonomy_exists($m['taxonomy'])) $tax[]=['taxonomy'=>$m['taxonomy'],'field'=>'slug','terms'=>array_map('sanitize_title',$vals),'operator'=>'IN'];
                elseif(in_array($m['data_source'],['custom_fields','manual'],true) && $source){
                    $cmp=$this->normalize_compare($m['comparison_operator']??'=');
                    $v0=sanitize_text_field((string)($vals[0]??''));
                    if(!empty($m['is_checkbox_meta'])) $meta[]=['key'=>$source,'value'=>'"'.$v0.'"','compare'=>'LIKE'];
                    elseif($cmp==='EXISTS') $meta[]=['key'=>$source,'compare'=>'EXISTS'];
                    else $meta[]=['key'=>$source,'value'=>$v0,'compare'=>$cmp];
                } elseif($m['data_source']==='posts') {
                    $v0=absint($vals[0]??0); $qv=sanitize_key($m['query_var']??'');
                    if($type==='select' && $qv){
                        if(in_array($qv,['author','post_parent','p','page_id'],true)) $args[$qv]=$v0;
                        elseif($qv==='post__in') $args['post__in']=[$v0];
                        else { $cmp=$this->normalize_compare($m['comparison_operator']??'='); if($cmp==='EXISTS') $meta[]=['key'=>$qv,'compare'=>'EXISTS']; else $meta[]=['key'=>$qv,'value'=>$v0,'compare'=>$cmp]; }
                    } else $args['post__in']=array_map('absint',$vals);
                }
            } elseif($type==='search'){
                $v=sanitize_text_field($value); if($m['search_by']==='title'){ $args['mairafilters_title_search']=$v; } elseif($m['search_by']==='meta' && $source){ $meta[]=['key'=>$source,'value'=>$v,'compare'=>'LIKE']; } else $args['s']=$v;
            } elseif($type==='range'){
                $min=isset($value['min'])&&$value['min']!==''?(float)$value['min']:null; $max=isset($value['max'])&&$value['max']!==''?(float)$value['max']:null; if($source && ($min!==null||$max!==null)){ $cl=['key'=>$source,'type'=>'NUMERIC']; if($min!==null&&$max!==null){$cl['value']=[$min,$max];$cl['compare']='BETWEEN';} elseif($min!==null){$cl['value']=$min;$cl['compare']='>=';} else {$cl['value']=$max;$cl['compare']='<=';} $meta[]=$cl; }
            } elseif($type==='check_range'){
                $ranges=is_array($value)?$value:[$value]; $sub=['relation'=>'OR']; foreach($ranges as $r){$p=explode(':',$r,2); if(count($p)===2)$sub[]=['key'=>$source,'value'=>[(float)$p[0],(float)$p[1]],'compare'=>'BETWEEN','type'=>'NUMERIC'];} if(count($sub)>1)$meta[]=$sub;
            } elseif($type==='date_range'){
                $from=sanitize_text_field($value['from']??''); $to=sanitize_text_field($value['to']??''); if($m['date_source']==='post_date'){ $cl=['inclusive'=>true,'column'=>($m['date_type']==='modified'?'post_modified':'post_date')]; if($from)$cl['after']=$from; if($to)$cl['before']=$to; if(count($cl)>2)$date_query[]=$cl; } elseif($source){ if($from&&$to)$meta[]=['key'=>$source,'value'=>[$from,$to],'compare'=>'BETWEEN','type'=>'DATE']; elseif($from)$meta[]=['key'=>$source,'value'=>$from,'compare'=>'>=','type'=>'DATE']; elseif($to)$meta[]=['key'=>$source,'value'=>$to,'compare'=>'<=','type'=>'DATE']; }
            } elseif($type==='date_period'){
                $from=is_array($value)?sanitize_text_field($value['from']??''):''; $to=is_array($value)?sanitize_text_field($value['to']??''):'';
                if($m['date_source']==='post_date'){
                    $cl=['inclusive'=>true,'column'=>($m['date_type']==='modified'?'post_modified':'post_date')]; if($from)$cl['after']=$from; if($to)$cl['before']=$to; if(count($cl)>2)$date_query[]=$cl;
                } elseif($source){ if($from&&$to)$meta[]=['key'=>$source,'value'=>[$from,$to],'compare'=>'BETWEEN','type'=>'DATE']; elseif($from)$meta[]=['key'=>$source,'value'=>$from,'compare'=>'>=','type'=>'DATE']; elseif($to)$meta[]=['key'=>$source,'value'=>$to,'compare'=>'<=','type'=>'DATE']; }
            } elseif($type==='rating' && $source){ $cmp=($m['rating_behavior']==='exact'?'=':($m['rating_behavior']==='less_equal'?'<=':'>=')); $meta[]=['key'=>$source,'value'=>(float)$value,'compare'=>$cmp,'type'=>'NUMERIC']; }
            elseif($type==='alphabet'){
                $vals=is_array($value)?$value:explode(',',(string)$value);
                $vals=array_values(array_filter(array_map(static fn($v)=>strtoupper(substr(sanitize_text_field($v),0,8)),$vals)));
                if($vals) $args['mairafilters_alpha']=$vals;
            }
        }
        if(count($tax)>1)$tax=['relation'=>'AND']+$tax;
        // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Taxonomy filtering is the plugin's primary function; WordPress taxonomy indexes are used.
        if($tax)$args['tax_query']=$tax;
        if(count($meta)>1)$meta=['relation'=>'AND']+$meta;
        // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Meta filtering is an explicitly configured plugin feature.
        if($meta)$args['meta_query']=$meta;
        if($date_query)$args['date_query']=$date_query;
        if(!empty($args['mairafilters_alpha'])||!empty($args['mairafilters_title_search'])) add_filter('posts_where',[$this,'posts_where'],10,2);
        $q=new WP_Query($args); remove_filter('posts_where',[$this,'posts_where'],10); $target=sanitize_html_class( wp_unslash( $_POST['target'] ?? 'msf-results' ) );
        wp_send_json_success(['html'=>$this->render_posts($q),'count'=>$q->found_posts,'pagination'=>$this->render_pagination($q,$target,true),'page'=>$page,'max_pages'=>$q->max_num_pages]);
    }
    public function posts_where($where,$q){
        global $wpdb;
        if($a=$q->get('mairafilters_alpha')){
            $vals=is_array($a)?$a:[$a]; $likes=[];
            foreach($vals as $v){
                $v=trim((string)$v);
                if($v!=='') $likes[]=$wpdb->prepare("{$wpdb->posts}.post_title LIKE %s",$wpdb->esc_like($v).'%');
            }
            if($likes) $where.=' AND ('.implode(' OR ',$likes).')';
        }
        if($s=$q->get('mairafilters_title_search')) $where.=$wpdb->prepare(" AND {$wpdb->posts}.post_title LIKE %s",'%'.$wpdb->esc_like($s).'%');
        return $where;
    }
    private function normalize_compare($compare){
        $allowed=['=','<=','>=','LIKE','EXISTS','REGEXP'];
        $compare=strtoupper(trim((string)$compare));
        return in_array($compare,$allowed,true)?$compare:'=';
    }

    private function period_range($key){ $now=current_time('timestamp'); switch($key){ case 'today':$a=strtotime('today',$now);$b=strtotime('tomorrow',$now)-1;break; case 'yesterday':$a=strtotime('yesterday',$now);$b=strtotime('today',$now)-1;break; case 'this_week':$a=strtotime('monday this week',$now);$b=strtotime('sunday this week 23:59:59',$now);break; case 'this_month':$a=strtotime('first day of this month',$now);$b=strtotime('last day of this month 23:59:59',$now);break; case 'last_30_days':$a=strtotime('-30 days',$now);$b=$now;break; default:return null;} return [ wp_date( 'Y-m-d H:i:s', $a ), wp_date( 'Y-m-d H:i:s', $b ) ]; }

    private function normalize_meta_date_value($raw){
        $raw=is_scalar($raw)?trim((string)$raw):''; if($raw==='') return '';
        if(preg_match('/^\d{8}$/',$raw)) return substr($raw,0,4).'-'.substr($raw,4,2).'-'.substr($raw,6,2);
        if(preg_match('/^\d{4}-\d{2}-\d{2}/',$raw)) return substr($raw,0,10);
        if(ctype_digit($raw) && strlen($raw)>=9){ $ts=(int)$raw; if($ts>0) return wp_date('Y-m-d',$ts); }
        $ts=strtotime($raw); return $ts?wp_date('Y-m-d',$ts):'';
    }

    private function provider_filter_ids_by_dates($ids,$filters){
        $ids=array_values(array_unique(array_map('absint',$ids))); if(!$ids) return [];
        foreach($filters as $f){
            $fid=absint($f['filter_id']??0); if(!$fid) continue; $m=$this->get_filter($fid); $type=$m['type']??'';
            if(!in_array($type,['date_range','date_period'],true)) continue;
            $value=$f['value']??''; $from=''; $to='';
            if(is_array($value)){ $from=sanitize_text_field($value['from']??''); $to=sanitize_text_field($value['to']??''); }
            elseif(is_string($value) && strpos($value,':')!==false){ [$from,$to]=array_pad(explode(':',$value,2),2,''); $from=sanitize_text_field($from); $to=sanitize_text_field($to); }
            if(!$from && !$to) continue;
            $source=$this->source_key($m); $date_source=$m['date_source']??'post_date'; $date_type=$m['date_type']??'posted';
            $ids=array_values(array_filter($ids,function($id)use($from,$to,$source,$date_source,$date_type){
                if($date_source==='post_date') $raw=get_post_field($date_type==='modified'?'post_modified':'post_date',$id,'raw');
                else $raw=$source?get_post_meta($id,$source,true):'';
                $date=$this->normalize_meta_date_value($raw); if(!$date) return false;
                if($from && $date<$from) return false; if($to && $date>$to) return false; return true;
            }));
            if(!$ids) break;
        }
        return $ids;
    }

    private function provider_filter_ids_by_ratings($ids,$filters){
        $ids=array_values(array_unique(array_map('absint',$ids))); if(!$ids) return [];
        foreach($filters as $f){
            $fid=absint($f['filter_id']??0); if(!$fid) continue;
            $m=$this->get_filter($fid); if(($m['type']??'')!=='rating') continue;
            $value=$f['value']??''; if($value===''||$value===null) continue;
            $wanted=(float)$value; $source=$this->source_key($m);
            $behavior=$m['rating_behavior']??'greater_equal';
            $ids=array_values(array_filter($ids,function($id)use($wanted,$source,$behavior){
                $actual=null;
                // WooCommerce product ratings are safest through the product object;
                // this also works when the lookup table is current but post meta is stale/missing.
                if($source==='_wc_average_rating' && get_post_type($id)==='product' && function_exists('wc_get_product')){
                    $product=wc_get_product($id);
                    if($product) $actual=(float)$product->get_average_rating();
                }
                if($actual===null){
                    $raw=$source?get_post_meta($id,$source,true):'';
                    if($raw==='' || !is_numeric($raw)) return false;
                    $actual=(float)$raw;
                }
                if($behavior==='exact') return abs($actual-$wanted)<0.00001;
                if($behavior==='less_equal') return $actual<=$wanted;
                return $actual>=$wanted;
            }));
            if(!$ids) break;
        }
        return $ids;
    }

    public function ajax_provider_query(){
        check_ajax_referer('mairafilters_ajax','nonce');
        $global=$this->get_global_settings(); if(!empty($global['ajax_signatures']) && !wp_verify_nonce(sanitize_text_field( wp_unslash( $_POST['signature'] ?? '' ) ),'mairafilters_ajax_signature')) wp_send_json_error(['message'=>'Invalid Maira Filters request signature'],403);
        $post_type=sanitize_key( wp_unslash( $_POST['post_type'] ?? 'post' ) );
        $provider_kind=sanitize_key( wp_unslash( $_POST['provider_kind'] ?? '' ) );
        if(in_array($provider_kind,['elementor_products','elementor_archive_products'],true)) $post_type='product';
        // Loop Grid can render products while its wrapper itself does not expose a
        // product post type. Infer it from a rendered item ID when available.
        if($provider_kind==='elementor_loop' && $post_type==='post'){
            $visible=array_values(array_filter(array_map('absint',explode(',',sanitize_text_field( wp_unslash( $_POST['visible_ids'] ?? '' ) )))));
            if($visible){ $detected=get_post_type($visible[0]); if($detected && post_type_exists($detected)) $post_type=$detected; }
        }
        if(!post_type_exists($post_type)) $post_type='post';
        $filters=json_decode( sanitize_textarea_field( wp_unslash( $_POST['filters'] ?? '[]' ) ), true ); if(!is_array($filters)) $filters=[];
        $orderby=sanitize_key( wp_unslash( $_POST['orderby'] ?? '' ) ); $order=strtoupper(sanitize_text_field( wp_unslash( $_POST['order'] ?? 'DESC' ) ))==='ASC'?'ASC':'DESC'; $meta_key=sanitize_key( wp_unslash( $_POST['meta_key'] ?? '' ) );
        $args=['post_type'=>$post_type,'posts_per_page'=>-1,'post_status'=>'publish','fields'=>'ids','no_found_rows'=>true];
        $global=$this->get_global_settings();
        if($post_type==='product' && !empty($global['hide_out_of_stock'])){
            // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- WooCommerce stock-status filtering is intentionally requested by the plugin setting.
            $args['meta_query']=[['key'=>'_stock_status','value'=>'outofstock','compare'=>'!=']];
        }
        if($orderby){
            if(in_array($orderby,['_price','total_sales','_wc_average_rating','_wc_review_count'],true)){ $meta_key=$orderby; $orderby='meta_value_num'; }
            $allowed=['ID','rand','author','title','name','date','modified','comment_count','meta_value','meta_value_num','menu_order','none'];
            if(in_array($orderby,$allowed,true)){
                $args['orderby']=$orderby; $args['order']=$order;
                if($meta_key){
                    // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Meta-based sorting is explicitly selected by the user.
                    $args['meta_key']=$meta_key;
                }
            }
        }
        $args=$this->apply_filters_to_query_args($args,$filters,true);
        if(!empty($args['mairafilters_alpha'])||!empty($args['mairafilters_title_search'])) add_filter('posts_where',[$this,'posts_where'],10,2);
        $q=new WP_Query($args); remove_filter('posts_where',[$this,'posts_where'],10);
        $ids=$this->provider_filter_ids_by_dates(array_map('absint',$q->posts),$filters);
        $ids=$this->provider_filter_ids_by_ratings($ids,$filters);
        wp_send_json_success(['ids'=>$ids,'count'=>count($ids)]);
    }

    private function apply_filters_to_query_args($args,$filters,$skip_dates=false){
        $tax=[];$meta=[];$date_query=[];
        foreach($filters as $f){
            $filter_id=absint($f['filter_id']??0); if(!$filter_id) continue; $m=$this->get_filter($filter_id); $type=$m['type']; $value=$f['value']??''; if($value===''||$value===[]||$value===null) continue;
            $source=$this->source_key($m);
            if(in_array($type,['checkboxes','radio','select','visual'],true)){
                $vals=is_array($value)?$value:[$value];
                if($type==='select' && !empty($m['hierarchical']) && is_string($value) && strpos($value,'::')!==false){
                    [$htax,$hslug]=array_pad(explode('::',$value,2),2,'');
                    $htax=sanitize_key($htax); $hslug=sanitize_title($hslug);
                    if($htax && $hslug && taxonomy_exists($htax)) $tax[]=['taxonomy'=>$htax,'field'=>'slug','terms'=>[$hslug],'operator'=>'IN'];
                } elseif(($qtax=$this->query_taxonomy($m))){ $tax[]=['taxonomy'=>$qtax,'field'=>'slug','terms'=>array_map('sanitize_title',$vals),'operator'=>($m['rel_operator']==='AND'?'AND':'IN')];
                } elseif($m['data_source']==='taxonomy' && taxonomy_exists($m['taxonomy'])) $tax[]=['taxonomy'=>$m['taxonomy'],'field'=>'slug','terms'=>array_map('sanitize_title',$vals),'operator'=>($m['rel_operator']==='AND'?'AND':'IN')];
                elseif(in_array($m['data_source'],['custom_fields','manual'],true) && $source){
                    if($type==='select'){
                        $cmp=$this->normalize_compare($m['comparison_operator']??'='); $v0=sanitize_text_field((string)($vals[0]??''));
                        if(!empty($m['is_checkbox_meta'])) $meta[]=['key'=>$source,'value'=>'"'.$v0.'"','compare'=>'LIKE'];
                        elseif($cmp==='EXISTS') $meta[]=['key'=>$source,'compare'=>'EXISTS'];
                        else $meta[]=['key'=>$source,'value'=>$v0,'compare'=>$cmp];
                    } elseif(!empty($m['is_checkbox_meta'])){
                        $sub=['relation'=>($m['rel_operator']==='AND'?'AND':'OR')]; foreach($vals as $v)$sub[]=['key'=>$source,'value'=>'"'.sanitize_text_field($v).'"','compare'=>'LIKE']; $meta[]=$sub;
                    } else $meta[]=['key'=>$source,'value'=>array_map('sanitize_text_field',$vals),'compare'=>count($vals)>1?'IN':'='];
                } elseif($m['data_source']==='posts') {
                    $v0=absint($vals[0]??0); $qv=sanitize_key($m['query_var']??'');
                    if($type==='select' && $qv){
                        if(in_array($qv,['author','post_parent','p','page_id'],true)) $args[$qv]=$v0;
                        elseif($qv==='post__in') $args['post__in']=[$v0];
                        else { $cmp=$this->normalize_compare($m['comparison_operator']??'='); if($cmp==='EXISTS') $meta[]=['key'=>$qv,'compare'=>'EXISTS']; else $meta[]=['key'=>$qv,'value'=>$v0,'compare'=>$cmp]; }
                    } else $args['post__in']=array_map('absint',$vals);
                }
            } elseif($type==='alphabet'){
                $vals=is_array($value)?$value:explode(',',(string)$value);
                $vals=array_values(array_filter(array_map(static fn($v)=>strtoupper(substr(sanitize_text_field($v),0,8)),$vals)));
                if($vals) $args['mairafilters_alpha']=$vals;
            } elseif($type==='search'){
                $v=sanitize_text_field($value); if($m['search_by']==='title') $args['mairafilters_title_search']=$v; elseif($m['search_by']==='meta'&&$source)$meta[]=['key'=>$source,'value'=>$v,'compare'=>'LIKE']; else $args['s']=$v;
            } elseif($type==='range'){
                $min=isset($value['min'])&&$value['min']!==''?(float)$value['min']:null; $max=isset($value['max'])&&$value['max']!==''?(float)$value['max']:null; if($source&&($min!==null||$max!==null)){ $cl=['key'=>$source,'type'=>'NUMERIC']; if($min!==null&&$max!==null){$cl['value']=[$min,$max];$cl['compare']='BETWEEN';} elseif($min!==null){$cl['value']=$min;$cl['compare']='>=';} else {$cl['value']=$max;$cl['compare']='<=';} $meta[]=$cl; }
            } elseif($type==='check_range'){
                $ranges=is_array($value)?$value:[$value]; $sub=['relation'=>'OR']; foreach($ranges as $r){$p=explode(':',$r,2); if(count($p)===2 && $source)$sub[]=['key'=>$source,'value'=>[(float)$p[0],(float)$p[1]],'compare'=>'BETWEEN','type'=>'NUMERIC'];} if(count($sub)>1)$meta[]=$sub;
            } elseif($type==='date_range' && !$skip_dates){
                $from=sanitize_text_field($value['from']??'');$to=sanitize_text_field($value['to']??''); if($m['date_source']==='post_date'){ $cl=['inclusive'=>true,'column'=>($m['date_type']==='modified'?'post_modified':'post_date')];if($from)$cl['after']=$from;if($to)$cl['before']=$to;if(count($cl)>2)$date_query[]=$cl; } elseif($source){if($from&&$to)$meta[]=['key'=>$source,'value'=>[$from,$to],'compare'=>'BETWEEN','type'=>'DATE']; elseif($from)$meta[]=['key'=>$source,'value'=>$from,'compare'=>'>=','type'=>'DATE']; elseif($to)$meta[]=['key'=>$source,'value'=>$to,'compare'=>'<=','type'=>'DATE'];}
            } elseif($type==='date_period' && !$skip_dates){
                $from=is_array($value)?sanitize_text_field($value['from']??''):''; $to=is_array($value)?sanitize_text_field($value['to']??''):''; if($m['date_source']==='post_date'){ $cl=['inclusive'=>true,'column'=>($m['date_type']==='modified'?'post_modified':'post_date')];if($from)$cl['after']=$from;if($to)$cl['before']=$to;if(count($cl)>2)$date_query[]=$cl; } elseif($source){if($from&&$to)$meta[]=['key'=>$source,'value'=>[$from,$to],'compare'=>'BETWEEN','type'=>'DATE'];}
            }
        }
        if(count($tax)>1)$tax=['relation'=>'AND']+$tax;
        // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Taxonomy filtering is the plugin's primary function; WordPress taxonomy indexes are used.
        if($tax)$args['tax_query']=$tax;
        if(count($meta)>1)$meta=['relation'=>'AND']+$meta;
        // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Meta filtering is an explicitly configured plugin feature.
        if($meta)$args['meta_query']=$meta;
        if($date_query)$args['date_query']=$date_query;
        return $args;
    }

    public function elementor_provider_controls($element,$section_id,$args){
        static $done=[]; if(!is_object($element)||!method_exists($element,'get_name'))return; $name=$element->get_name();
        if(!in_array($name,['loop-grid','posts','portfolio','woocommerce-products','products','archive-posts','archive-products','woocommerce-archive-products','woocommerce-products-archive','woocommerce-archive-products-deprecated','archive-products-deprecated'],true))return;
        $provider_key=$this->provider_key_for_widget_name($name); $g=$this->get_global_settings(); if($provider_key && empty($g['providers'][$provider_key])) return;
        $key=spl_object_hash($element); if(isset($done[$key]))return;
        // Elementor Pro widgets do not all use the same internal section IDs.
        // Inject our provider section after the first completed section for every
        // supported widget instead of requiring section_layout/query/content.
        // This is especially important for WooCommerce Archive Products.
        $done[$key]=1;
        $element->start_controls_section('mairafilters_provider_section',['label'=>'Maira Filters']);
        $element->add_control('mairafilters_filterable',['label'=>'Filterable by Maira Filters','type'=>\Elementor\Controls_Manager::SWITCHER,'return_value'=>'yes','default'=>'']);
        $element->add_control('mairafilters_query_id',['label'=>'Maira Filters Query ID','type'=>\Elementor\Controls_Manager::TEXT,'default'=>'shop','condition'=>['mairafilters_filterable'=>'yes'],'description'=>'Use this same Query ID in the Maira Filters filter widget.']);
        $element->add_control('mairafilters_no_results',['label'=>'No Result Text','type'=>\Elementor\Controls_Manager::TEXT,'default'=>'Sorry, nothing to see here...','condition'=>['mairafilters_filterable'=>'yes']]);
        $element->end_controls_section();
    }

    public function elementor_provider_render_attributes($element){
        if(!is_object($element)||!method_exists($element,'get_name'))return; $name=$element->get_name();
        if(!in_array($name,['loop-grid','posts','portfolio','woocommerce-products','products','archive-posts','archive-products','woocommerce-archive-products','woocommerce-products-archive','woocommerce-archive-products-deprecated','archive-products-deprecated'],true))return;
        $provider_key=$this->provider_key_for_widget_name($name); $g=$this->get_global_settings(); if($provider_key && empty($g['providers'][$provider_key])) return;
        $s=$element->get_settings_for_display(); if(($s['mairafilters_filterable']??'')!=='yes')return;
        $qid=sanitize_html_class($s['mairafilters_query_id']??'shop'); if(!$qid)$qid='shop';
        $kind_map=[
            'loop-grid'=>'elementor_loop','posts'=>'elementor_posts','portfolio'=>'elementor_portfolio',
            'woocommerce-products'=>'elementor_products','products'=>'elementor_products','archive-posts'=>'elementor_archive','archive-products'=>'elementor_archive_products','woocommerce-archive-products'=>'elementor_archive_products','woocommerce-products-archive'=>'elementor_archive_products','woocommerce-archive-products-deprecated'=>'elementor_archive_products','archive-products-deprecated'=>'elementor_archive_products'
        ];
        $kind=$kind_map[$name]??'';
        $post_type=in_array($name,['woocommerce-products','products','archive-products','woocommerce-archive-products','woocommerce-products-archive','woocommerce-archive-products-deprecated','archive-products-deprecated'],true)?'product':'post';
        $element->add_render_attribute('_wrapper','data-msf-provider','elementor');
        $element->add_render_attribute('_wrapper','data-msf-provider-kind',$kind);
        $element->add_render_attribute('_wrapper','data-msf-post-type',$post_type);
        $element->add_render_attribute('_wrapper','data-msf-query-id',$qid);
        $element->add_render_attribute('_wrapper','data-msf-no-results',$s['mairafilters_no_results']??'Sorry, nothing to see here...');
    }

    public function elementor_category($elements){ $elements->add_category('maira-filters',['title'=>'Maira Filters','icon'=>'fa fa-plug']); }
    public function register_elementor_widgets($widgets){
        if(!class_exists('Elementor\\Widget_Base')) return; require_once MAIRAFILTERS_DIR.'includes/class-mairafilters-elementor-widgets.php';
        $widgets->register(new MAIRAFILTERS_Elementor_Filter_Widget()); $widgets->register(new MAIRAFILTERS_Elementor_Select_Widget()); $widgets->register(new MAIRAFILTERS_Elementor_Range_Widget()); $widgets->register(new MAIRAFILTERS_Elementor_Check_Range_Widget()); $widgets->register(new MAIRAFILTERS_Elementor_Date_Range_Widget()); $widgets->register(new MAIRAFILTERS_Elementor_Date_Period_Widget()); $widgets->register(new MAIRAFILTERS_Elementor_Radio_Widget()); $widgets->register(new MAIRAFILTERS_Elementor_Rating_Widget()); $widgets->register(new MAIRAFILTERS_Elementor_Alphabet_Widget()); $widgets->register(new MAIRAFILTERS_Elementor_Search_Widget()); $widgets->register(new MAIRAFILTERS_Elementor_Visual_Widget()); $widgets->register(new MAIRAFILTERS_Elementor_Results_Widget()); $widgets->register(new MAIRAFILTERS_Elementor_Sorting_Widget()); $widgets->register(new MAIRAFILTERS_Elementor_Active_Filters_Widget()); $widgets->register(new MAIRAFILTERS_Elementor_Active_Tags_Widget()); $widgets->register(new MAIRAFILTERS_Elementor_Pagination_Widget()); $widgets->register(new MAIRAFILTERS_Elementor_Remove_Filters_Widget()); $widgets->register(new MAIRAFILTERS_Elementor_Controls_Widget());
    }
}
