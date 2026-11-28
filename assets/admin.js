(function ($) {
    function esc(s) {
        return $('<div>').text(s == null ? '' : String(s)).html();
    }
    function populateIncludeItems() {
        const $sel = $('.msf-include-items');
        if (!$sel.length)
            return;
        let selected = [];
        try {
            selected = JSON.parse($sel.attr('data-selected') || '[]') || [];
        }
        catch (e) { }
        const live = $sel.val();
        if (Array.isArray(live) && live.length)
            selected = live.map(String);
        const source = $('select[name="mairafilters[data_source]"]').val() || 'taxonomy';
        let items = [];
        if (source === 'taxonomy') {
            const tax = $('select[name="mairafilters[taxonomy]"]').val() || 'category';
            items = (window.MAIRAFILTERS_ADMIN?.taxTerms?.[tax] || []).map(x => ({ id: String(x.id), label: x.label, parent: +x.parent || 0 }));
            const byId = {};
            items.forEach(x => byId[x.id] = x);
            const depth = x => {
                let d = 0, p = x.parent, guard = 0;
                while (p && byId[String(p)] && guard++ < 20) {
                    d++;
                    p = byId[String(p)].parent;
                }
                return d;
            };
            items.forEach(x => x.label = '— '.repeat(depth(x)) + x.label);
        }
        else if (source === 'posts') {
            const pt = $('select[name="mairafilters[posts_post_type]"]').val() || 'post';
            items = (window.MAIRAFILTERS_ADMIN?.postItems?.[pt] || []);
        }
        else if (source === 'manual') {
            const type = $('input[name="mairafilters[type]"]:checked').val() || 'checkboxes';
            const text = type === 'select' ? ($('.msf-select-manual-data').val() || '') : ($('textarea[name="mairafilters[manual_options]"]').val() || '');
            items = text.split(/\r?\n/).map(line => line.trim()).filter(Boolean).map(line => {
                const p = line.split('|').map(v => v.trim());
                return { id: String(p[1] || p[0] || ''), label: p[0] || '' };
            });
        }
        $sel.empty();
        items.forEach(x => $sel.append('<option value="' + esc(x.id) + '"' + (selected.includes(String(x.id)) ? ' selected' : '') + '>' + esc(x.label) + '</option>'));
        $sel.attr('data-selected', JSON.stringify(selected));
    }
    function syncHierarchy() {
        const lines = [];
        $('.msf-select-hierarchy-list .msf-hierarchy-row').each(function () {
            const label = $(this).find('.msf-h-label').val() || '';
            const placeholder = $(this).find('.msf-h-placeholder').val() || 'Select...';
            const tax = $(this).find('.msf-h-taxonomy').val() || 'category';
            lines.push([label, placeholder, tax].map(v => String(v).replace(/[|\r\n]/g, ' ')).join('|'));
        });
        $('.msf-select-hierarchy-data').val(lines.join('\n'));
    }
    function hierarchyRow() {
        const labels = window.MAIRAFILTERS_ADMIN?.taxonomyLabels || {};
        const taxOptions = Object.keys(window.MAIRAFILTERS_ADMIN?.taxTerms || {}).map(t => '<option value="' + esc(t) + '">' + esc(labels[t] || t) + '</option>').join('');
        return '<div class="msf-hierarchy-row"><div class="msf-hierarchy-row-head"><strong>Hierarchy level</strong><button type="button" class="button-link-delete msf-hierarchy-remove">Remove</button></div><label>Label<input type="text" class="widefat msf-h-label"></label><label>Placeholder<input type="text" class="widefat msf-h-placeholder" value="Select..."></label><label>Taxonomy<select class="widefat msf-h-taxonomy">' + taxOptions + '</select></label></div>';
    }
    function syncManual() {
        const lines = [];
        $('.msf-select-manual-list .msf-manual-row').each(function () {
            const label = $(this).find('.msf-manual-label').val() || '';
            const value = $(this).find('.msf-manual-value').val() || '';
            lines.push([label, value].map(v => String(v).replace(/[|\r\n]/g, ' ')).join('|'));
        });
        $('.msf-select-manual-data').val(lines.join('\n'));
    }
    function manualRow() {
        return '<div class="msf-manual-row"><div class="msf-hierarchy-row-head"><strong>Option</strong><button type="button" class="button-link-delete msf-manual-remove">Remove</button></div><label>Label<input type="text" class="widefat msf-manual-label"></label><label>Value<input type="text" class="widefat msf-manual-value"></label></div>';
    }
    function syncCheckRange() {
        const lines = [];
        $('.msf-check-range-list .msf-check-range-row').each(function () {
            const min = $(this).find('.msf-cr-min').val() || '';
            const max = $(this).find('.msf-cr-max').val() || '';
            if (min !== '' || max !== '')
                lines.push([min, max].map(v => String(v).replace(/[|\r\n]/g, ' ')).join('|'));
        });
        $('.msf-check-range-data').val(lines.join('\n'));
    }
    function checkRangeRow() {
        return '<div class="msf-check-range-row"><div class="msf-hierarchy-row-head"><span class="dashicons dashicons-menu"></span><span></span><button type="button" class="button-link-delete msf-check-range-remove">Remove</button></div><label>Min Value<input type="text" class="widefat msf-cr-min"></label><label>Max Value<input type="text" class="widefat msf-cr-max"></label></div>';
    }
    function visualChoiceItems() {
        const source = $('select[name="mairafilters[data_source]"]').val() || 'taxonomy';
        if (source === 'taxonomy') {
            const tax = $('select[name="mairafilters[taxonomy]"]').val() || 'category';
            return (window.MAIRAFILTERS_ADMIN?.taxTerms?.[tax] || []).map(x => ({ value: String(x.slug || x.id || ''), label: x.label || String(x.slug || x.id || '') }));
        }
        if (source === 'posts') {
            const pt = $('select[name="mairafilters[posts_post_type]"]').val() || 'post';
            return (window.MAIRAFILTERS_ADMIN?.postItems?.[pt] || []).map(x => ({ value: String(x.id || ''), label: x.label || String(x.id || '') }));
        }
        return [];
    }
    function populateVisualSelects() {
        const source = $('select[name="mairafilters[data_source]"]').val() || 'taxonomy';
        const items = visualChoiceItems();
        $('.msf-visual-admin-row').each(function () {
            const $row = $(this), $sel = $row.find('.msf-visual-selected');
            let cur = String($sel.val() || $sel.attr('data-current') || '');
            $sel.empty().append('<option value="">Select item...</option>');
            items.forEach(x => $sel.append('<option value="' + esc(x.value) + '"' + (x.value === cur ? ' selected' : '') + '>' + esc(x.label) + '</option>'));
            $sel.attr('data-current', cur);
            $row.find('.msf-visual-value-select').toggle(source !== 'manual');
            $row.find('.msf-visual-value-manual').toggle(source === 'manual');
        });
    }
    function syncVisual() {
        const source = $('select[name="mairafilters[data_source]"]').val() || 'taxonomy';
        const type = $('select[name="mairafilters[visual_type]"]').val() || 'color';
        const lines = [];
        $('.msf-visual-admin-list .msf-visual-admin-row').each(function () {
            const $row = $(this), label = $row.find('.msf-visual-label').val() || '';
            const value = source === 'manual' ? ($row.find('.msf-visual-value').val() || '') : ($row.find('.msf-visual-selected').val() || '');
            const visual = type === 'image' ? ($row.find('.msf-visual-image').val() || '') : ($row.find('.msf-visual-color-text').val() || $row.find('.msf-visual-color').val() || '');
            if (label !== '' || value !== '' || visual !== '')
                lines.push([label, value, visual].map(v => String(v).replace(/[|\r\n]/g, ' ')).join('|'));
        });
        $('.msf-visual-options-data').val(lines.join('\n'));
    }
    function visualRow() {
        return '<div class="msf-visual-admin-row"><div class="msf-hierarchy-row-head"><span class="dashicons dashicons-menu"></span><button type="button" class="button-link-delete msf-visual-remove">Remove</button></div><label>Label<input type="text" class="widefat msf-visual-label"></label><label class="msf-visual-value-manual">Value<input type="text" class="widefat msf-visual-value"></label><label class="msf-visual-value-select">Value<select class="widefat msf-visual-selected"><option value="">Select item...</option></select></label><label class="msf-visual-color-field">Color<input type="color" class="msf-visual-color" value="#dddddd"><input type="text" class="widefat msf-visual-color-text" value="#dddddd" placeholder="#000000"></label><label class="msf-visual-image-field">Image URL<div class="msf-visual-image-line"><input type="url" class="widefat msf-visual-image" placeholder="https://..."><button type="button" class="button msf-visual-media">Select image</button></div></label></div>';
    }
    function refreshVisualFields() {
        const type = $('select[name="mairafilters[visual_type]"]').val() || 'color';
        $('.msf-visual-color-field').toggle(type === 'color');
        $('.msf-visual-image-field').toggle(type === 'image');
        populateVisualSelects();
    }
    function refresh() {
        const type = $('input[name="mairafilters[type]"]:checked').val() || 'checkboxes';
        const source = $('select[name="mairafilters[data_source]"]').val() || 'taxonomy';
        const hierarchical = type === 'select' && $('input[name="mairafilters[hierarchical]"]').is(':checked');
        $('.msf-row').removeClass('is-hidden');
        $('.choice-source').toggleClass('is-hidden', !['checkboxes', 'radio', 'select', 'visual'].includes(type) || hierarchical);
        $('.source-taxonomy').toggleClass('is-hidden', source !== 'taxonomy' || !['checkboxes', 'radio', 'select', 'visual'].includes(type) || hierarchical);
        $('.source-posts').toggleClass('is-hidden', source !== 'posts' || !['checkboxes', 'radio', 'select', 'visual'].includes(type) || hierarchical);
        $('.source-custom_fields,.custom-fields-only').toggleClass('is-hidden', source !== 'custom_fields' || !['checkboxes', 'radio', 'select', 'visual'].includes(type) || hierarchical);
        $('.source-manual').toggleClass('is-hidden', source !== 'manual' || !['checkboxes', 'radio', 'select'].includes(type) || hierarchical);
        $('.taxonomy-only').toggleClass('is-hidden', source !== 'taxonomy' || !['checkboxes', 'radio', 'select', 'visual'].includes(type) || hierarchical);
        const termsOrderBy = $('select[name="mairafilters[terms_orderby]"]').val() || 'name';
        $('.terms-meta-key-row').toggleClass('is-hidden', source !== 'taxonomy' || !['checkboxes', 'radio', 'select', 'visual'].includes(type) || hierarchical || !['meta_value', 'meta_value_num'].includes(termsOrderBy));
        $('.checkboxes-only').toggleClass('is-hidden', type !== 'checkboxes');
        $('.radio-only').toggleClass('is-hidden', type !== 'radio');
        $('.radio-all-label').toggleClass('is-hidden', type !== 'radio' || !$('input[name="mairafilters[radio_add_all]"]').is(':checked'));
        $('.grouped-choice-only').toggleClass('is-hidden', !['checkboxes', 'radio'].includes(type));
        $('.select-only').toggleClass('is-hidden', type !== 'select');
        $('.select-hierarchy-only').toggleClass('is-hidden', !hierarchical);
        $('.select-flat-only').toggleClass('is-hidden', type !== 'select' || hierarchical);
        $('.select-manual-only').toggleClass('is-hidden', type !== 'select' || hierarchical || source !== 'manual');
        $('.non-select-manual').toggleClass('is-hidden', source !== 'manual' || !['checkboxes', 'radio'].includes(type) || hierarchical);
        $('.select-post-extra').toggleClass('is-hidden', source !== 'posts' || !['checkboxes', 'radio', 'visual'].includes(type) || hierarchical);
        $('.non-select-choice').toggleClass('is-hidden', hierarchical || !['checkboxes', 'radio', 'visual'].includes(type));
        $('.select-comparison').toggleClass('is-hidden', type !== 'select' || hierarchical || !['manual', 'posts', 'custom_fields'].includes(source));
        $('.select-field-source-plugin').toggleClass('is-hidden', hierarchical || source !== 'custom_fields' || !['checkboxes', 'radio', 'select', 'visual'].includes(type) || !$('input[name="mairafilters[custom_get_choices]"]').is(':checked'));
        $('.range-only').toggleClass('is-hidden', type !== 'range');
        $('.range-shared-only').toggleClass('is-hidden', !['range', 'check_range'].includes(type));
        if (type === 'range') {
            const dyn = $('select[name="mairafilters[min_dynamic]"]').val() || 'none';
            $('[data-field="min"],[data-field="max"]').toggleClass('is-hidden', dyn !== 'none');
            $('.range-inputs-separators').toggleClass('is-hidden', !$('input[name="mairafilters[inputs_enabled]"]').is(':checked'));
        }
        $('.check-range-only').toggleClass('is-hidden', type !== 'check_range');
        $('.date-only').toggleClass('is-hidden', !['date_range', 'date_period'].includes(type));
        $('.date-range-only').toggleClass('is-hidden', type !== 'date_range');
        $('.date-period-only').toggleClass('is-hidden', type !== 'date_period');
        $('.post-date-only').toggleClass('is-hidden', !['date_range', 'date_period'].includes(type) || $('select[name="mairafilters[date_source]"]').val() !== 'post_date');
        $('.query-var-row').toggleClass('is-hidden', ['date_range', 'date_period'].includes(type) && $('select[name="mairafilters[date_source]"]').val() === 'post_date' ? true : $('.query-var-row').hasClass('is-hidden'));
        $('.custom-dates-only').toggleClass('is-hidden', !['date_range', 'date_period'].includes(type) || $('select[name="mairafilters[available_dates]"]').val() !== 'custom');
        $('.date-period-custom-range-only').toggleClass('is-hidden', type !== 'date_period' || $('select[name="mairafilters[period_type]"]').val() !== 'custom_range');
        $('.date-period-start-end-only').toggleClass('is-hidden', type !== 'date_period' || !$('input[name="mairafilters[period_start_end_enabled]"]').is(':checked'));
        $('.search-only').toggleClass('is-hidden', type !== 'search');
        if (type === 'search') {
            const searchMode = $('select[name="mairafilters[search_by]"]').val() || 'default';
            $('.query-custom-toggle').addClass('is-hidden');
            $('.query-var-row').toggleClass('is-hidden', searchMode !== 'meta');
            $('[data-field="apply_type"]').addClass('is-hidden');
        }
        $('.rating-only').toggleClass('is-hidden', type !== 'rating');
        $('.alphabet-only').toggleClass('is-hidden', type !== 'alphabet');
        $('.alphabet-radio-deselect').toggleClass('is-hidden', type !== 'alphabet' || $('select[name="mairafilters[alphabet_behavior]"]').val() !== 'radio');
        $('.visual-only').toggleClass('is-hidden', type !== 'visual');
        if (type === 'visual') {
            const $ds = $('select[name="mairafilters[data_source]"]');
            $ds.find('option[value="custom_fields"]').prop('disabled', true).prop('hidden', true);
            if ($ds.val() === 'custom_fields')
                $ds.val('taxonomy');
            $('.visual-radio-only').toggleClass('is-hidden', ($('select[name="mairafilters[visual_behavior]"]').val() || 'checkbox') !== 'radio');
            $('.visual-radio-all-label').toggleClass('is-hidden', ($('select[name="mairafilters[visual_behavior]"]').val() || 'checkbox') !== 'radio' || !$('input[name="mairafilters[visual_add_all]"]').is(':checked'));
            refreshVisualFields();
        }
        else {
            $('select[name="mairafilters[data_source]"] option[value="custom_fields"]').prop('disabled', false).prop('hidden', false);
        }
        $('.default-value-row').toggleClass('is-hidden', !$('input[name="mairafilters[default_enabled]"]').is(':checked'));
        $('.grouped-only').toggleClass('is-hidden', source !== 'taxonomy' || !['checkboxes', 'radio'].includes(type) || !$('input[name="mairafilters[group_parents]"]').is(':checked'));
        const selectIncludeAllowed = type !== 'select' || ['taxonomy', 'posts'].includes(source);
        $('.include-mode-row').toggleClass('is-hidden', hierarchical || !['checkboxes', 'radio', 'select', 'visual'].includes(type) || !selectIncludeAllowed);
        $('.include-items-row').toggleClass('is-hidden', hierarchical || !['checkboxes', 'radio', 'select', 'visual'].includes(type) || !selectIncludeAllowed || $('select[name="mairafilters[include_mode]"]').val() === 'none');
        $('[data-field="data_source"]').toggleClass('is-hidden', !['checkboxes', 'radio', 'select', 'visual'].includes(type) || hierarchical);
        if (type !== 'range') {
            $('.query-var-row .msf-query-var-input').prop('required', false).removeAttr('aria-required');
            $('.query-var-row > label').text('Query Variable');
        }
        if (type === 'check_range') {
            // Check Range admin polish only: keep runtime/query logic untouched.
            // Match the reference layout: Options List first, then formatting fields.
            const $fields = $('#mairafilters_filter_builder .msf-admin-builder > .msf-fields').first();
            const field = name => $fields.find('> .msf-row[data-field="' + name + '"]');
            const $options = field('check_range_options');
            const $prefix = field('prefix');
            if ($options.length && $prefix.length)
                $options.insertBefore($prefix);
            // Query Variable is required for Check Range and should always be visible.
            $('.query-custom-toggle').addClass('is-hidden');
            $('.query-var-row').removeClass('is-hidden');
            $('.query-var-row .msf-query-var-input').prop('required', true).attr('aria-required', 'true');
            $('.query-var-row > label').text('Query Variable *');
        }
        if (type === 'select') {
            const taxMode = !hierarchical && source === 'taxonomy';
            $('.query-custom-toggle').toggleClass('is-hidden', !taxMode);
            $('.query-var-row').toggleClass('is-hidden', hierarchical || (taxMode && !$('input[name="mairafilters[custom_query_var]"]').is(':checked')));
        }
        else if (type === 'radio' || type === 'checkboxes') {
            $('.query-custom-toggle').removeClass('is-hidden');
            $('.query-var-row').toggleClass('is-hidden', !$('input[name="mairafilters[custom_query_var]"]').is(':checked'));
        }
        else if (type === 'range') {
            // Range filter always needs a query variable. Keep the field visible and required; no toggle.
            $('.query-custom-toggle').addClass('is-hidden');
            $('.query-var-row').removeClass('is-hidden');
            $('.query-var-row .msf-query-var-input').prop('required', true).attr('aria-required', 'true');
            $('.query-var-row > label').text('Query Variable *');
        }
        else if (['date_range', 'date_period'].includes(type)) {
            $('.query-custom-toggle').addClass('is-hidden');
            $('.query-var-row').toggleClass('is-hidden', $('select[name="mairafilters[date_source]"]').val() === 'post_date');
        }
        else if (type === 'search') {
            $('.query-custom-toggle').addClass('is-hidden');
            $('.query-var-row').toggleClass('is-hidden', ($('select[name="mairafilters[search_by]"]').val() || 'default') !== 'meta');
        }
        else {
            $('.query-custom-toggle,.query-var-row').removeClass('is-hidden');
            $('.query-var-row .msf-query-var-input').prop('required', false).removeAttr('aria-required');
            $('.query-var-row > label').text('Query Variable');
        }
        // Select filter admin polish: match the compact hierarchy/non-hierarchy layout without touching runtime filtering logic.
        if (type === 'select') {
            // IMPORTANT: scope all Select-filter polishing to the Filter Settings metabox only.
            // The Filter Labels metabox also uses .msf-fields, so using a global selector here
            // would clone/move rows into that metabox when jQuery insert/prepend is used.
            const $fields = $('#mairafilters_filter_builder .msf-admin-builder > .msf-fields').first();
            const field = name => $fields.find('> .msf-row[data-field="' + name + '"]');
            const $hier = field('hierarchical');
            const $data = field('data_source');
            const $tax = field('taxonomy');
            const $orderby = field('terms_orderby');
            const $order = field('terms_order');
            const $placeholder = field('placeholder');
            const $showEmpty = field('show_empty');
            const $children = field('children_only');
            const $checkboxMeta = field('is_checkbox_meta');
            const $include = field('include_mode');
            const $includeItems = field('include_ids');
            const $customQ = field('custom_query_var');
            const $queryVar = field('query_var');
            const $defaultToggle = field('default_enabled');
            const $defaultValue = field('default_value');
            const $hierarchy = $fields.find('> .msf-row.select-hierarchy-only');
            // Reference order: Is hierarchical first; Placeholder directly after ordering controls in flat mode.
            if ($hier.length && $fields.length)
                $fields.prepend($hier);
            if (!hierarchical && $placeholder.length && $order.length)
                $placeholder.insertAfter($order);
            // Select never needs these generic fields.
            field('terms_meta_key').addClass('is-hidden');
            field('date_type').addClass('is-hidden');
            if (hierarchical) {
                // In hierarchical mode only hierarchy, item ordering and default-value controls remain.
                $fields.find('> .msf-row').not($hier).not($hierarchy).not($orderby).not($order).not($defaultToggle).not($defaultValue).addClass('is-hidden');
                $hier.removeClass('is-hidden');
                $hierarchy.removeClass('is-hidden');
                $orderby.removeClass('is-hidden');
                $order.removeClass('is-hidden');
                $defaultToggle.removeClass('is-hidden');
                $defaultValue.toggleClass('is-hidden', !$('input[name="mairafilters[default_enabled]"]').is(':checked'));
                $orderby.find('> label').text('Items Order By');
                $order.find('> label').text('Items Order');
            }
            else {
                $orderby.find('> label').text('Terms Order By');
                $order.find('> label').text('Terms Order');
                $hier.removeClass('is-hidden');
                $data.removeClass('is-hidden');
                if (source === 'taxonomy')
                    $tax.removeClass('is-hidden');
                $orderby.removeClass('is-hidden');
                $order.removeClass('is-hidden');
                $placeholder.removeClass('is-hidden');
                if (source === 'taxonomy') {
                    $showEmpty.removeClass('is-hidden');
                    $children.removeClass('is-hidden');
                }
                $checkboxMeta.removeClass('is-hidden');
                if (['taxonomy', 'posts'].includes(source))
                    $include.removeClass('is-hidden');
                if (['taxonomy', 'posts'].includes(source) && $('select[name="mairafilters[include_mode]"]').val() !== 'none')
                    $includeItems.removeClass('is-hidden');
                if (source === 'taxonomy') {
                    $customQ.removeClass('is-hidden');
                    $queryVar.toggleClass('is-hidden', !$('input[name="mairafilters[custom_query_var]"]').is(':checked'));
                }
                $defaultToggle.removeClass('is-hidden');
                $defaultValue.toggleClass('is-hidden', !$('input[name="mairafilters[default_enabled]"]').is(':checked'));
            }
        }
        else {
            $('[data-field="terms_orderby"] > label').text('Terms Order By');
            $('[data-field="terms_order"] > label').text('Terms Order');
        }
        populateIncludeItems();
    }
    $(document).on('change', 'input[name="mairafilters[type]"],select[name="mairafilters[data_source]"],select[name="mairafilters[taxonomy]"],select[name="mairafilters[terms_orderby]"],select[name="mairafilters[posts_post_type]"],select[name="mairafilters[date_source]"],select[name="mairafilters[include_mode]"],input[name="mairafilters[default_enabled]"],input[name="mairafilters[group_parents]"],input[name="mairafilters[hierarchical]"],input[name="mairafilters[custom_get_choices]"],input[name="mairafilters[custom_query_var]"],select[name="mairafilters[min_dynamic]"],input[name="mairafilters[inputs_enabled]"],select[name="mairafilters[available_dates]"],select[name="mairafilters[period_type]"],input[name="mairafilters[period_start_end_enabled]"],input[name="mairafilters[radio_add_all]"],select[name="mairafilters[alphabet_behavior]"],select[name="mairafilters[search_by]"],select[name="mairafilters[visual_type]"],select[name="mairafilters[visual_behavior]"],input[name="mairafilters[visual_add_all]"]', refresh);
    $(document).on('input', 'textarea[name="mairafilters[manual_options]"]', function () {
        if ($('select[name="mairafilters[data_source]"]').val() === 'manual')
            populateIncludeItems();
    });
    $(document).on('click', '.msf-hierarchy-add', function () {
        $('.msf-select-hierarchy-list').append(hierarchyRow());
        syncHierarchy();
    });
    $(document).on('click', '.msf-hierarchy-remove', function () {
        $(this).closest('.msf-hierarchy-row').remove();
        syncHierarchy();
    });
    $(document).on('input change', '.msf-h-label,.msf-h-placeholder,.msf-h-taxonomy', syncHierarchy);
    $(document).on('click', '.msf-manual-add', function () {
        $('.msf-select-manual-list').append(manualRow());
        syncManual();
        populateIncludeItems();
    });
    $(document).on('click', '.msf-manual-remove', function () {
        $(this).closest('.msf-manual-row').remove();
        syncManual();
        populateIncludeItems();
    });
    $(document).on('input change', '.msf-manual-label,.msf-manual-value', function () {
        syncManual();
        populateIncludeItems();
    });
    $(document).on('click', '.msf-check-range-add', function () {
        $('.msf-check-range-list').append(checkRangeRow());
        syncCheckRange();
    });
    $(document).on('click', '.msf-check-range-remove', function () {
        $(this).closest('.msf-check-range-row').remove();
        syncCheckRange();
    });
    $(document).on('input change', '.msf-cr-min,.msf-cr-max', syncCheckRange);
    $(document).on('click', '.msf-visual-add', function () {
        $('.msf-visual-admin-list').append(visualRow());
        refreshVisualFields();
        syncVisual();
    });
    $(document).on('click', '.msf-visual-remove', function () {
        $(this).closest('.msf-visual-admin-row').remove();
        syncVisual();
    });
    $(document).on('input change', '.msf-visual-label,.msf-visual-value,.msf-visual-selected,.msf-visual-color-text,.msf-visual-image', syncVisual);
    $(document).on('input change', '.msf-visual-color', function () {
        $(this).siblings('.msf-visual-color-text').val($(this).val());
        syncVisual();
    });
    $(document).on('click', '.msf-visual-media', function (e) {
        e.preventDefault();
        const $row = $(this).closest('.msf-visual-admin-row');
        const frame = wp.media({ title: 'Select image', button: { text: 'Use image' }, multiple: false, library: { type: 'image' } });
        frame.on('select', function () {
            const a = frame.state().get('selection').first().toJSON();
            $row.find('.msf-visual-image').val(a.url || '').trigger('change');
        });
        frame.open();
    });
    $(document).on('change', 'select[name="mairafilters[data_source]"],select[name="mairafilters[taxonomy]"],select[name="mairafilters[posts_post_type]"]', function () {
        if (($('input[name="mairafilters[type]"]:checked').val() || '') === 'visual')
            setTimeout(populateVisualSelects, 0);
    });
    $('form#post').on('submit', function () {
        syncHierarchy();
        syncManual();
        syncCheckRange();
        syncVisual();
    });
    $(document).on('click', '.msf-query-var-toggle', function (e) {
        e.preventDefault();
        e.stopPropagation();
        const menu = $(this).closest('.msf-query-var-wrap').find('.msf-query-var-menu');
        $('.msf-query-var-menu').not(menu).prop('hidden', true);
        menu.prop('hidden', !menu.prop('hidden'));
    });
    $(document).on('click', '.msf-query-var-choice', function () {
        const wrap = $(this).closest('.msf-query-var-wrap'), mode = String($(this).data('mode') || 'direct'), v = String($(this).data('value') || '');
        if (mode === 'direct') {
            wrap.find('.msf-query-var-input').val(v).trigger('change');
            wrap.find('.msf-query-var-menu').prop('hidden', true);
            return;
        }
        wrap.find('.msf-query-var-menu').prop('hidden', true);
        wrap.find('.msf-query-var-detail').prop('hidden', false);
        wrap.find('.msf-qv-plain,.msf-qv-tax').prop('hidden', true);
        if (mode === 'plain') {
            wrap.find('.msf-qv-detail-title').text('Plain Query Variable');
            wrap.find('.msf-qv-plain').prop('hidden', false);
            const raw = wrap.find('.msf-query-var-input').val() || '';
            wrap.find('.msf-qv-plain-input').val(raw.startsWith('_plain_query::') ? raw.slice(14) : '').focus();
        }
        if (mode === 'taxonomy') {
            wrap.find('.msf-qv-detail-title').text('Taxonomy');
            wrap.find('.msf-qv-tax').prop('hidden', false);
            const raw = wrap.find('.msf-query-var-input').val() || '';
            const cur = raw.startsWith('tax_query::') ? raw.slice(11) : ($('select[name="mairafilters[taxonomy]"]').val() || 'category');
            wrap.find('.msf-qv-tax-select').val(cur).trigger('change');
        }
    });
    $(document).on('input', '.msf-qv-plain-input', function () {
        const wrap = $(this).closest('.msf-query-var-wrap'), v = $(this).val().trim();
        wrap.find('.msf-query-var-input').val(v ? '_plain_query::' + v : '_plain_query::').trigger('change');
    });
    $(document).on('change', '.msf-qv-tax-select', function () {
        const wrap = $(this).closest('.msf-query-var-wrap'), v = $(this).val() || '';
        wrap.find('.msf-query-var-input').val(v ? 'tax_query::' + v : 'tax_query::').trigger('change');
    });
    $(document).on('click', '.msf-qv-back', function () {
        const wrap = $(this).closest('.msf-query-var-wrap');
        wrap.find('.msf-query-var-detail').prop('hidden', true);
        wrap.find('.msf-query-var-menu').prop('hidden', false);
    });
    $(document).on('click', function (e) {
        if (!$(e.target).closest('.msf-query-var-wrap').length)
            $('.msf-query-var-menu').prop('hidden', true);
    });
    $(refresh);
})(jQuery);
