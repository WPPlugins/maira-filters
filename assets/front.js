(() => {
    const state = {};
    const esc = s => String(s ?? '').replace(/[&<>'"]/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;' }[c]));
    function requestMeta(fd) {
        if (MAIRAFILTERS_DATA?.signed && MAIRAFILTERS_DATA?.signature)
            fd.append('signature', MAIRAFILTERS_DATA.signature);
        fd.append('request_context', MAIRAFILTERS_DATA?.requestType || 'default');
        if ((MAIRAFILTERS_DATA?.requestType || '') === 'referrer')
            fd.append('request_referrer', location.href);
        if ((MAIRAFILTERS_DATA?.requestType || '') === 'self')
            fd.append('request_page', location.pathname + location.search);
        return fd;
    }
    function filtersFor(target) {
        return [...document.querySelectorAll('.msf-filter[data-target="' + CSS.escape(target) + '"]')].map(readFilter).filter(x => x && x.value !== '' && !(Array.isArray(x.value) && !x.value.length));
    }
    function utilityState(target) {
        const sort = document.querySelector('.msf-sorting-widget[data-target="' + CSS.escape(target) + '"] .msf-sorting-select');
        let sorting = null;
        if (sort && sort.value) {
            try {
                sorting = JSON.parse(atob(sort.value));
            }
            catch (e) {
                sorting = null;
            }
        }
        const pagination = document.querySelector('.msf-utility-pagination[data-target="' + CSS.escape(target) + '"]');
        return { sorting, pagination };
    }
    function renderUtilityPagination(target, provider, filtered, page = 1) {
        const box = document.querySelector('.msf-utility-pagination[data-target="' + CSS.escape(target) + '"]');
        if (!box)
            return filtered;
        const pp = Math.max(1, parseInt(box.dataset.perPage || 6, 10)), loadMore = box.dataset.loadMore === '1';
        const max = Math.max(1, Math.ceil(filtered.length / pp));
        page = Math.max(1, Math.min(page, max));
        box.dataset.page = page;
        const reveal = loadMore ? page * pp : pp, start = loadMore ? 0 : (page - 1) * pp, end = loadMore ? reveal : start + pp;
        filtered.forEach((item, i) => item.classList.toggle('msf-utility-page-hidden', !(i >= start && i < end)));
        box.innerHTML = '';
        if (loadMore) {
            if (end < filtered.length) {
                const b = document.createElement('button');
                b.type = 'button';
                b.className = 'msf-load-more';
                b.textContent = box.dataset.loadMoreText || 'Load More';
                b.dataset.page = page + 1;
                box.appendChild(b);
            }
            return filtered;
        }
        if (max <= 1)
            return filtered;
        if (box.dataset.prevNext === '1') {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'msf-page msf-prev';
            b.textContent = box.dataset.prev || 'Prev';
            b.dataset.page = Math.max(1, page - 1);
            b.disabled = page === 1;
            if (!(box.dataset.hideInactive === '1' && page === 1))
                box.appendChild(b);
        }
        if (box.dataset.items === '1') {
            const center = parseInt(box.dataset.centerOffset || 2, 10), edge = parseInt(box.dataset.edgeOffset || 1, 10);
            let pages = new Set();
            for (let i = 1; i <= Math.min(edge, max); i++)
                pages.add(i);
            for (let i = Math.max(1, max - edge + 1); i <= max; i++)
                pages.add(i);
            for (let i = Math.max(1, page - center); i <= Math.min(max, page + center); i++)
                pages.add(i);
            [...pages].sort((a, b) => a - b).forEach((n, idx, arr) => {
                if (idx && n - arr[idx - 1] > 1) {
                    const sp = document.createElement('span');
                    sp.className = 'msf-page-gap';
                    sp.textContent = '…';
                    box.appendChild(sp);
                }
                const b = document.createElement('button');
                b.type = 'button';
                b.className = 'msf-page' + (n === page ? ' is-active' : '');
                b.textContent = n;
                b.dataset.page = n;
                box.appendChild(b);
            });
        }
        if (box.dataset.prevNext === '1') {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'msf-page msf-next';
            b.textContent = box.dataset.next || 'Next';
            b.dataset.page = Math.min(max, page + 1);
            b.disabled = page === max;
            if (!(box.dataset.hideInactive === '1' && page === max))
                box.appendChild(b);
        }
        return filtered;
    }
    function scrollProvider(target) {
        const box = document.querySelector('.msf-utility-pagination[data-target="' + CSS.escape(target) + '"]');
        if (!box || box.dataset.autoscroll !== '1')
            return;
        const p = findElementorProvider(target, '');
        if (!p)
            return;
        const y = p.getBoundingClientRect().top + window.scrollY - parseInt(box.dataset.topOffset || 0, 10);
        window.scrollTo({ top: y, behavior: 'smooth' });
    }
    function readFilter(el) {
        const type = el.dataset.type, filter_id = parseInt(el.dataset.filterId || 0, 10), label = el.querySelector('.msf-filter-label')?.textContent || '';
        let value = '';
        let display = [];
        if (['checkboxes', 'radio', 'check_range'].includes(type)) {
            const checked = [...el.querySelectorAll('.msf-control:checked')];
            value = checked.map(x => x.value).filter(v => v !== '');
            display = checked.filter(x => x.value !== '').map(x => x.closest('.msf-option')?.querySelector('.msf-option-label')?.textContent || x.value);
        }
        else if (type === 'range') {
            const a = el.querySelector('.msf-range-min'), b = el.querySelector('.msf-range-max');
            const av = a?.value || '', bv = b?.value || '';
            const untouched = a && b && String(av) === String(a.min) && String(bv) === String(b.max);
            value = untouched ? '' : { min: av, max: bv };
            display = untouched ? [] : [av + ' – ' + bv];
        }
        else if (type === 'date_range') {
            const a = el.querySelector('.msf-date-from'), b = el.querySelector('.msf-date-to');
            const av = a?.value || '', bv = b?.value || '';
            value = (av || bv) ? { from: av, to: bv } : '';
            display = (av || bv) ? [(el.querySelector('.msf-date-display-from')?.value || av) + ' – ' + (el.querySelector('.msf-date-display-to')?.value || bv)] : [];
        }
        else if (type === 'date_period') {
            const a = el.querySelector('.msf-period-from'), b = el.querySelector('.msf-period-to');
            const av = a?.value || '', bv = b?.value || '';
            value = (av || bv) ? { from: av, to: bv } : '';
            display = (av || bv) ? [el.querySelector('.msf-period-picker-button')?.textContent?.replace(/[⌄⌃×]/g, '').trim() || ((av || '') + ' – ' + (bv || ''))] : [];
        }
        else if (type === 'alphabet') {
            const wrap = el.querySelector('.msf-alphabet'), behavior = wrap?.dataset.behavior || 'radio';
            const vals = [...el.querySelectorAll('.msf-alpha.is-active')].map(x => x.dataset.value).filter(Boolean);
            if (behavior === 'checkbox') {
                value = vals;
                display = vals.slice();
            }
            else {
                value = vals[0] || '';
                display = value ? [value] : [];
            }
        }
        else if (type === 'visual') {
            const wrap = el.querySelector('.msf-visual-options'), behavior = wrap?.dataset.behavior || 'checkbox';
            const active = [...el.querySelectorAll('.msf-visual-item.is-active')].filter(x => x.dataset.value !== '');
            const vals = active.map(x => x.dataset.value);
            display = active.map(x => x.querySelector('.msf-visual-label')?.textContent || x.dataset.value);
            if (behavior === 'checkbox')
                value = vals;
            else
                value = vals[0] || '';
        }
        else {
            const c = el.querySelector('.msf-control');
            value = c?.value || '';
            if (c?.tagName === 'SELECT')
                display = [c.selectedOptions[0]?.textContent || value];
            else
                display = [value];
        }
        return { filter_id, type, source: el.dataset.source || '', value, label, display };
    }
    function parseRangeInput(w, v) {
        let x = String(v ?? '');
        if (w?.dataset.inputSeparators === '1') {
            const th = w.dataset.thousandSep || ',';
            const dec = w.dataset.decimalSep || '.';
            if (th)
                x = x.split(th).join('');
            if (dec !== '.')
                x = x.replace(dec, '.');
        }
        x = x.replace(/[^0-9+\-.]/g, '');
        const n = parseFloat(x);
        return Number.isFinite(n) ? n : 0;
    }
    function formatRangeInput(w, v) {
        const n = Number(v);
        if (!Number.isFinite(n))
            return String(v);
        if (w?.dataset.inputSeparators !== '1')
            return String(v);
        const d = +(w.dataset.decimals || 0), dec = w.dataset.decimalSep || '.', th = w.dataset.thousandSep || ',';
        let a = n.toFixed(d).split('.');
        a[0] = a[0].replace(/\B(?=(\d{3})+(?!\d))/g, th);
        return d ? a[0] + dec + a[1] : a[0];
    }
    function updateRange(el) {
        const a = el.querySelector('.msf-range-min'), b = el.querySelector('.msf-range-max');
        if (!a || !b)
            return;
        let av = +a.value, bv = +b.value;
        if (av > bv) {
            if (document.activeElement === a)
                a.value = bv;
            else
                b.value = av;
            av = +a.value;
            bv = +b.value;
        }
        const min = +a.min, max = +a.max, span = max - min || 1;
        const fill = el.querySelector('.msf-range-fill');
        if (fill) {
            fill.style.left = ((av - min) / span * 100) + '%';
            fill.style.width = ((bv - av) / span * 100) + '%';
        }
        const wrap = el.querySelector('.msf-range-wrap');
        const pre = wrap?.dataset.prefix || '', suf = wrap?.dataset.suffix || '';
        const dec = Math.max(0, +(wrap?.dataset.decimals || 0));
        const decSep = wrap?.dataset.decimalSep || '.', thSep = wrap?.dataset.thousandSep ?? ',';
        const formatDisplay = x => {
            let parts = (+x).toFixed(dec).split('.');
            if (thSep)
                parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, thSep);
            const num = dec ? parts[0] + decSep + parts[1] : parts[0];
            return pre + num + suf;
        };
        const ft = el.querySelector('.msf-range-from-text'), tt = el.querySelector('.msf-range-to-text');
        if (ft)
            ft.textContent = formatDisplay(av);
        if (tt)
            tt.textContent = formatDisplay(bv);
        const ni = el.querySelector('.msf-number-min'), na = el.querySelector('.msf-number-max');
        if (ni && document.activeElement !== ni) {
            ni.dataset.raw = av;
            ni.value = formatRangeInput(wrap, av);
        }
        if (na && document.activeElement !== na) {
            na.dataset.raw = bv;
            na.value = formatRangeInput(wrap, bv);
        }
    }
    function dateObj(iso) {
        if (!iso)
            return null;
        const p = iso.split('-').map(Number);
        if (p.length !== 3 || !p[0])
            return null;
        return new Date(p[0], p[1] - 1, p[2]);
    }
    function isoDate(d) {
        return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
    }
    function formatDate(iso, fmt) {
        const d = dateObj(iso);
        if (!d)
            return '';
        const days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'], daysF = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'], mons = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'], monsF = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        let out = fmt || 'mm/dd/yy';
        const map = { DD: daysF[d.getDay()], D: days[d.getDay()], MM: monsF[d.getMonth()], M: mons[d.getMonth()], dd: String(d.getDate()).padStart(2, '0'), d: String(d.getDate()), mm: String(d.getMonth() + 1).padStart(2, '0'), m: String(d.getMonth() + 1), yy: String(d.getFullYear()), y: String(d.getFullYear()).slice(-2) };
        return out.replace(/DD|D|MM|M|dd|d|mm|m|yy|y/g, k => map[k]);
    }
    function ensureCalendar(el, input) {
        let cal = el.querySelector('.msf-date-calendar');
        if (!cal) {
            cal = document.createElement('div');
            cal.className = 'msf-date-calendar';
            cal.hidden = true;
            cal.innerHTML = '<div class="msf-cal-head"><button type="button" class="msf-cal-nav msf-cal-prev">‹</button><div class="msf-cal-caption"></div><button type="button" class="msf-cal-nav msf-cal-next">›</button></div><div class="msf-cal-weekdays"><span>Su</span><span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span></div><div class="msf-cal-days"></div>';
            el.querySelector('.msf-date-range').appendChild(cal);
        }
        cal._input = input;
        const hidden = input.classList.contains('msf-date-display-from') ? el.querySelector('.msf-date-from') : el.querySelector('.msf-date-to');
        const chosen = dateObj(hidden?.value) || new Date();
        cal._view = new Date(chosen.getFullYear(), chosen.getMonth(), 1);
        renderCalendar(el, cal);
        cal.hidden = false;
        return cal;
    }
    function renderCalendar(el, cal) {
        const d = cal._view || new Date(), y = d.getFullYear(), m = d.getMonth();
        cal.querySelector('.msf-cal-caption').textContent = d.toLocaleString(undefined, { month: 'long', year: 'numeric' });
        const days = cal.querySelector('.msf-cal-days');
        days.innerHTML = '';
        const first = new Date(y, m, 1).getDay(), last = new Date(y, m + 1, 0).getDate();
        const input = cal._input, min = input?.dataset.min || '', max = input?.dataset.max || '';
        const hidden = input?.classList.contains('msf-date-display-from') ? el.querySelector('.msf-date-from') : el.querySelector('.msf-date-to');
        const selected = hidden?.value || '';
        for (let i = 0; i < first; i++) {
            const x = document.createElement('span');
            x.className = 'msf-cal-blank';
            days.appendChild(x);
        }
        for (let n = 1; n <= last; n++) {
            const iso = y + '-' + String(m + 1).padStart(2, '0') + '-' + String(n).padStart(2, '0');
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'msf-cal-day';
            b.textContent = n;
            b.dataset.date = iso;
            if (iso === selected)
                b.classList.add('is-selected');
            if (iso === isoDate(new Date()))
                b.classList.add('is-current');
            if ((min && iso < min) || (max && iso > max)) {
                b.disabled = true;
                b.classList.add('is-disabled');
            }
            days.appendChild(b);
        }
    }
    function initDateRange(el) {
        const fmt = el.querySelector('.msf-date-range')?.dataset.dateFormat || 'mm/dd/yy';
        [['.msf-date-from', '.msf-date-display-from'], ['.msf-date-to', '.msf-date-display-to']].forEach(([h, v]) => {
            const hidden = el.querySelector(h), vis = el.querySelector(v);
            if (hidden && vis && hidden.value)
                vis.value = formatDate(hidden.value, fmt);
        });
    }
    function addDays(d, n) {
        const x = new Date(d.getFullYear(), d.getMonth(), d.getDate());
        x.setDate(x.getDate() + n);
        return x;
    }
    function periodBounds(type, iso) {
        const d = dateObj(iso) || new Date();
        let a = new Date(d.getFullYear(), d.getMonth(), d.getDate()), b = new Date(a);
        if (type === 'week') {
            const wd = (a.getDay() + 6) % 7;
            a = addDays(a, -wd);
            b = addDays(a, 6);
        }
        else if (type === 'month') {
            a = new Date(d.getFullYear(), d.getMonth(), 1);
            b = new Date(d.getFullYear(), d.getMonth() + 1, 0);
        }
        else if (type === 'year') {
            a = new Date(d.getFullYear(), 0, 1);
            b = new Date(d.getFullYear(), 11, 31);
        }
        return [isoDate(a), isoDate(b)];
    }
    function periodText(wrap, from, to) {
        if (!from && !to)
            return wrap?.dataset.buttonText || 'Select Date';
        if (wrap?.dataset.startEnd === '1') {
            const sf = wrap.dataset.startFormat || 'mm/dd/yy', ef = wrap.dataset.endFormat || sf, sep = wrap.dataset.separator ?? ' - ';
            return formatDate(from || to, sf) + (to ? sep + formatDate(to, ef) : '');
        }
        return formatDate(from || to, wrap?.dataset.startFormat || 'mm/dd/yy');
    }
    function updatePeriodUI(el) {
        const w = el.querySelector('.msf-date-period'), a = el.querySelector('.msf-period-from'), b = el.querySelector('.msf-period-to'), btn = el.querySelector('.msf-period-picker-button');
        if (!w || !a || !b || !btn)
            return;
        btn.innerHTML = esc(periodText(w, a.value, b.value)) + ' <span class="msf-period-caret">⌄</span>';
        const has = !!(a.value || b.value);
        el.querySelectorAll('.msf-period-nav').forEach(x => x.disabled = !has);
    }
    function initDatePeriod(el) {
        const w = el.querySelector('.msf-date-period'), a = el.querySelector('.msf-period-from'), b = el.querySelector('.msf-period-to');
        if (!w || !a || !b)
            return;
        updatePeriodUI(el);
    }
    function renderPeriodCalendar(el) {
        const w = el.querySelector('.msf-date-period'), cal = el.querySelector('.msf-period-calendar');
        if (!w || !cal)
            return;
        const a = el.querySelector('.msf-period-from')?.value || '', b = el.querySelector('.msf-period-to')?.value || '', base = dateObj(a) || new Date(), view = cal._view || new Date(base.getFullYear(), base.getMonth(), 1);
        cal._view = view;
        cal.querySelector('.msf-period-cal-caption').textContent = view.toLocaleString(undefined, { month: 'long', year: 'numeric' });
        const days = cal.querySelector('.msf-period-days');
        days.innerHTML = '';
        const first = (new Date(view.getFullYear(), view.getMonth(), 1).getDay() + 6) % 7, last = new Date(view.getFullYear(), view.getMonth() + 1, 0).getDate(), min = w.dataset.min || '', max = w.dataset.max || '';
        for (let i = 0; i < first; i++) {
            const x = document.createElement('span');
            x.className = 'msf-period-cal-blank';
            days.appendChild(x);
        }
        for (let n = 1; n <= last; n++) {
            const iso = view.getFullYear() + '-' + String(view.getMonth() + 1).padStart(2, '0') + '-' + String(n).padStart(2, '0');
            const x = document.createElement('button');
            x.type = 'button';
            x.className = 'msf-period-day';
            x.textContent = n;
            x.dataset.date = iso;
            if (iso === isoDate(new Date()))
                x.classList.add('is-current');
            if (a && b && iso >= a && iso <= b)
                x.classList.add('is-in-range');
            if (iso === a || iso === b)
                x.classList.add('is-active');
            if ((min && iso < min) || (max && iso > max)) {
                x.disabled = true;
                x.classList.add('is-disabled');
            }
            days.appendChild(x);
        }
    }
    function openPeriodCalendar(el) {
        const cal = el.querySelector('.msf-period-calendar');
        if (!cal)
            return;
        const a = el.querySelector('.msf-period-from')?.value || '';
        const d = dateObj(a) || new Date();
        cal._view = new Date(d.getFullYear(), d.getMonth(), 1);
        renderPeriodCalendar(el);
        cal.hidden = false;
        const caret = el.querySelector('.msf-period-caret');
        if (caret)
            caret.textContent = '⌃';
    }
    function closePeriodCalendar(el) {
        const cal = el.querySelector('.msf-period-calendar');
        if (cal)
            cal.hidden = true;
        const caret = el.querySelector('.msf-period-caret');
        if (caret)
            caret.textContent = '⌄';
    }
    function setPeriodFromDate(el, iso) {
        const w = el.querySelector('.msf-date-period'), a = el.querySelector('.msf-period-from'), b = el.querySelector('.msf-period-to');
        if (!w || !a || !b)
            return false;
        const type = w.dataset.periodType || 'custom_range';
        if (type === 'custom_range') {
            if (!a.value || b.value) {
                a.value = iso;
                b.value = '';
                renderPeriodCalendar(el);
                updatePeriodUI(el);
                return false;
            }
            if (iso < a.value) {
                b.value = a.value;
                a.value = iso;
            }
            else
                b.value = iso;
            closePeriodCalendar(el);
        }
        else {
            const r = periodBounds(type, iso);
            a.value = r[0];
            b.value = r[1];
            closePeriodCalendar(el);
        }
        updatePeriodUI(el);
        return true;
    }
    function shiftPeriod(el, dir) {
        const w = el.querySelector('.msf-date-period'), a = el.querySelector('.msf-period-from'), b = el.querySelector('.msf-period-to');
        if (!w || !a || !b || !a.value)
            return;
        const type = w.dataset.periodType || 'custom_range', ad = dateObj(a.value), bd = dateObj(b.value || a.value);
        if (type === 'day') {
            a.value = isoDate(addDays(ad, dir));
            b.value = a.value;
        }
        else if (type === 'week') {
            a.value = isoDate(addDays(ad, 7 * dir));
            b.value = isoDate(addDays(bd, 7 * dir));
        }
        else if (type === 'month') {
            const d = new Date(ad.getFullYear(), ad.getMonth() + dir, 1), r = periodBounds('month', isoDate(d));
            a.value = r[0];
            b.value = r[1];
        }
        else if (type === 'year') {
            const d = new Date(ad.getFullYear() + dir, 0, 1), r = periodBounds('year', isoDate(d));
            a.value = r[0];
            b.value = r[1];
        }
        else {
            const span = Math.max(0, Math.round((bd - ad) / 86400000));
            a.value = isoDate(addDays(ad, (span + 1) * dir));
            b.value = isoDate(addDays(bd, (span + 1) * dir));
        }
        updatePeriodUI(el);
    }
    function hydrateHierarchyDefault(el) {
        const wrap = el.querySelector('.msf-select-hierarchy');
        if (!wrap)
            return;
        const hidden = wrap.querySelector('.msf-hierarchy-value');
        const raw = hidden?.value || '';
        if (!raw.includes('::'))
            return;
        const [tax, slug] = raw.split('::', 2);
        if (!tax || !slug)
            return;
        const selects = [...wrap.querySelectorAll('.msf-hierarchy-select[data-taxonomy="' + CSS.escape(tax) + '"]')];
        if (!selects.length)
            return;
        const map = new Map();
        selects[0].querySelectorAll('option[data-term-id]').forEach(o => map.set(+(o.dataset.termId || 0), { id: +(o.dataset.termId || 0), parent: +(o.dataset.parent || 0), slug: o.value }));
        let target = [...map.values()].find(x => x.slug === slug);
        if (!target)
            return;
        const chain = [];
        let guard = 0;
        while (target && guard++ < 50) {
            chain.unshift(target);
            target = target.parent ? map.get(target.parent) : null;
        }
        selects.forEach((sel, i) => {
            sel.value = chain[i]?.slug || '';
        });
    }
    function updateHierarchy(el) {
        const wrap = el.querySelector('.msf-select-hierarchy');
        if (!wrap)
            return;
        const selects = [...wrap.querySelectorAll('.msf-hierarchy-select')];
        let last = '';
        for (let i = 0; i < selects.length; i++) {
            const sel = selects[i], prev = selects[i - 1];
            if (i > 0) {
                const prevOpt = prev?.selectedOptions?.[0], prevTax = prev?.dataset.taxonomy || '', tax = sel.dataset.taxonomy || '';
                const prevId = +(prevOpt?.dataset.termId || 0);
                [...sel.options].forEach((o, idx) => {
                    if (idx === 0) {
                        o.hidden = false;
                        o.disabled = false;
                        return;
                    }
                    const parent = +(o.dataset.parent || 0);
                    const show = prevTax === tax ? (!!prevId && parent === prevId) : parent === 0;
                    o.hidden = !show;
                    o.disabled = !show;
                });
                if (sel.selectedOptions[0]?.disabled)
                    sel.selectedIndex = 0;
            }
            else {
                [...sel.options].forEach((o, idx) => {
                    if (idx === 0) {
                        o.hidden = false;
                        o.disabled = false;
                        return;
                    }
                    const show = +(o.dataset.parent || 0) === 0;
                    o.hidden = !show;
                    o.disabled = !show;
                });
            }
            if (sel.value)
                last = (sel.dataset.taxonomy || '') + '::' + sel.value;
        }
        const hidden = wrap.querySelector('.msf-hierarchy-value');
        if (hidden)
            hidden.value = last;
    }
    function postIdFromLoopItem(el) {
        if (!el)
            return 0;
        const candidates = [el, ...el.querySelectorAll('[class*="post-"],[class*="e-loop-item-"],[data-post-id],[data-product_id],[data-product-id]')];
        for (const node of candidates) {
            for (const c of [...(node.classList || [])]) {
                const m = c.match(/^(?:e-loop-item-|post-)(\d+)$/);
                if (m)
                    return parseInt(m[1], 10);
            }
            const raw = node.getAttribute?.('data-post-id') || node.getAttribute?.('data-product_id') || node.getAttribute?.('data-product-id') || '';
            if (/^\d+$/.test(raw))
                return parseInt(raw, 10);
        }
        const btn = el.querySelector?.('[data-product_id],[data-product-id]');
        const bid = btn?.getAttribute('data-product_id') || btn?.getAttribute('data-product-id') || '';
        if (/^\d+$/.test(bid))
            return parseInt(bid, 10);
        return 0;
    }
    function findElementorProvider(target, providerKind) {
        const q = '[data-msf-provider="elementor"][data-msf-query-id="' + CSS.escape(target) + '"]';
        const nodes = [...document.querySelectorAll(q)];
        if (!nodes.length)
            return null;
        // In a shared Query ID group, individual filter widgets may have different
        // provider dropdown values. Never let one filter's hint block the entire group.
        // Prefer an exact provider-kind match, but safely fall back to the actual
        // enabled Elementor provider that owns this Query ID.
        const exact = providerKind ? nodes.find(n => n.dataset.msfProviderKind === providerKind) : null;
        if (exact)
            return exact;
        const visible = nodes.find(n => n.offsetParent !== null);
        return visible || nodes[0] || null;
    }
    function providerItems(provider) {
        const selectors = {
            elementor_loop: '.e-loop-item, article.elementor-post, article.post, li.product, article.product',
            elementor_posts: 'article.elementor-post, .elementor-posts-container article, article.post, .elementor-grid article[class*="post-"], .elementor-post',
            elementor_portfolio: '.elementor-portfolio-item, article.elementor-post, article.post, [class*="post-"]',
            elementor_products: 'li.product, .products > .product, article.product, .elementor-products-grid .product',
            elementor_archive: 'article.elementor-post, article.post, .elementor-posts-container article, .e-loop-item, main article[class*="post-"]',
            elementor_archive_products: 'li.product, .products > .product, article.product, .e-loop-item, .woocommerce .product'
        };
        const list = [...provider.querySelectorAll(selectors[provider.dataset.msfProviderKind] || '.e-loop-item, article.post, article.elementor-post, li.product, article.product')];
        return list.filter((el, i, a) => a.indexOf(el) === i && !a.some((other, j) => j !== i && other.contains(el) && postIdFromLoopItem(other) === postIdFromLoopItem(el) && postIdFromLoopItem(el)));
    }
    async function runElementorProvider(target, all, providerKind, page = 1) {
        const provider = findElementorProvider(target, providerKind);
        if (!provider)
            return false;
        const items = providerItems(provider);
        if (!items.length)
            return false;
        let postType = provider.dataset.msfPostType || 'post';
        const firstId = items.map(postIdFromLoopItem).find(Boolean);
        if (firstId && postType === 'post') {
            const c = items.find(x => postIdFromLoopItem(x) === firstId);
            const pt = [...c.classList].find(x => x.startsWith('type-'));
            if (pt)
                postType = pt.slice(5);
        }
        const util = utilityState(target), sort = util.sorting || {};
        provider.classList.add('msf-provider-loading');
        const fd = new FormData();
        fd.append('action', 'mairafilters_provider_query');
        fd.append('nonce', MAIRAFILTERS_DATA.nonce);
        fd.append('target', target);
        fd.append('post_type', postType);
        fd.append('provider_kind', provider.dataset.msfProviderKind || providerKind || '');
        fd.append('visible_ids', items.map(postIdFromLoopItem).filter(Boolean).join(','));
        fd.append('filters', JSON.stringify(all));
        fd.append('orderby', sort.orderby || '');
        fd.append('order', sort.order || '');
        fd.append('meta_key', sort.meta_key || '');
        requestMeta(fd);
        try {
            const r = await fetch(MAIRAFILTERS_DATA.ajax, { method: 'POST', credentials: 'same-origin', body: fd });
            const j = await r.json();
            if (!j.success)
                return false;
            const ordered = (j.data.ids || []).map(Number), ids = new Set(ordered), pos = new Map(ordered.map((id, i) => [id, i]));
            let filtered = [];
            items.forEach(item => {
                const id = postIdFromLoopItem(item), show = !all.length || !id || ids.has(id);
                item.classList.toggle('msf-provider-hidden', !show);
                item.classList.remove('msf-utility-page-hidden');
                if (show)
                    filtered.push(item);
            });
            if (sort.orderby) {
                filtered.sort((a, b) => (pos.get(postIdFromLoopItem(a)) ?? 999999) - (pos.get(postIdFromLoopItem(b)) ?? 999999));
                const parent = filtered[0]?.parentElement;
                if (parent)
                    filtered.forEach(x => parent.appendChild(x));
            }
            renderUtilityPagination(target, provider, filtered, page);
            let shown = filtered.filter(x => !x.classList.contains('msf-utility-page-hidden')).length;
            let empty = provider.querySelector('.msf-elementor-no-results');
            if (!empty) {
                empty = document.createElement('div');
                empty.className = 'msf-elementor-no-results';
                provider.appendChild(empty);
            }
            empty.textContent = provider.dataset.msfNoResults || 'Sorry, nothing to see here...';
            empty.style.display = shown ? 'none' : 'block';
            return true;
        }
        finally {
            provider.classList.remove('msf-provider-loading');
        }
    }
    async function run(target, page = 1, force = false, initialContext = false) {
        const targetFilters = [...document.querySelectorAll('.msf-filter[data-target="' + CSS.escape(target) + '"]')];
        const method = targetFilters[0]?.dataset.apply || 'ajax';
        if (method === 'page_reload') {
            if (initialContext)
                return;
            const all = filtersFor(target);
            const u = new URL(location.href);
            [...u.searchParams.keys()].filter(k => k.startsWith('mairafilters_')).forEach(k => u.searchParams.delete(k));
            all.forEach(f => {
                if (f.value && (!Array.isArray(f.value) || f.value.length))
                    u.searchParams.set('mairafilters_' + f.filter_id, typeof f.value === 'object' ? JSON.stringify(f.value) : Array.isArray(f.value) ? f.value.join(',') : f.value);
            });
            location.href = u.toString();
            return;
        }
        const result = document.getElementById(target);
        const all = filtersFor(target);
        /* Each filter controls its own apply timing. A button-mode filter must not block other filters sharing the same Query ID. */
        if (!result) {
            // Resolve the provider from the enabled Elementor widget itself, not from the
            // first filter in the shared Query ID group. This is critical when Rating,
            // Checkbox, Select, Range, etc. all target the same grid.
            const hint = targetFilters.map(x => x.dataset.provider || '').find(x => x.startsWith('elementor_')) || '';
            const actual = findElementorProvider(target, hint);
            if (actual) {
                const ok = await runElementorProvider(target, all, actual.dataset.msfProviderKind || hint, page);
                if (ok) {
                    renderActive(target, all);
                    if (!initialContext)
                        syncUrl(target, all);
                }
                return;
            }
            if (method === 'mixed') {
                location.reload();
            }
            return;
        }
        const shell = result.closest('.msf-results-shell');
        shell?.classList.add('is-loading');
        const util = utilityState(target), sort = util.sorting || {};
        const fd = new FormData();
        fd.append('action', 'mairafilters_query');
        fd.append('nonce', MAIRAFILTERS_DATA.nonce);
        fd.append('target', target);
        fd.append('post_type', result.dataset.postType || 'post');
        fd.append('per_page', result.dataset.perPage || 12);
        fd.append('orderby', sort.orderby || result.dataset.orderby || 'date');
        fd.append('order', sort.order || result.dataset.order || 'DESC');
        fd.append('meta_key', sort.meta_key || '');
        fd.append('page', page);
        fd.append('filters', JSON.stringify(all));
        requestMeta(fd);
        try {
            const r = await fetch(MAIRAFILTERS_DATA.ajax, { method: 'POST', credentials: 'same-origin', body: fd });
            const j = await r.json();
            if (j.success) {
                result.innerHTML = j.data.html;
                const c = shell?.querySelector('.msf-count');
                if (c)
                    c.innerHTML = '<strong>' + j.data.count + '</strong> results';
                const old = shell?.querySelector('.msf-pagination');
                if (old)
                    old.outerHTML = j.data.pagination || '';
                renderActive(target, all);
                if (!initialContext)
                    syncUrl(target, all);
            }
        }
        finally {
            shell?.classList.remove('is-loading');
        }
    }
    function renderActive(target, all) {
        document.querySelectorAll('.msf-active-filters[data-target="' + CSS.escape(target) + '"]').forEach(box => {
            let list = box.querySelector('.msf-active-list');
            if (!list) {
                box.innerHTML = '';
                list = box;
            }
            else
                list.innerHTML = '';
            all.forEach(f => {
                if (!f.value || Array.isArray(f.value) && !f.value.length)
                    return;
                const vals = Array.isArray(f.value) ? f.value : [f.value];
                vals.forEach((v, i) => {
                    const d = f.display?.[i] || f.display?.[0] || String(v);
                    if (!d || d === ' – ')
                        return;
                    const b = document.createElement('button');
                    b.type = 'button';
                    b.className = 'msf-active-chip';
                    b.dataset.filterId = f.filter_id;
                    b.dataset.value = typeof v === 'object' ? JSON.stringify(v) : v;
                    b.innerHTML = '<span>' + esc(f.label ? (f.label + ': ' + d) : d) + '</span><b>×</b>';
                    list.appendChild(b);
                });
            });
        });
    }
    function syncUrl(target, all) {
        const u = new URL(location.href);
        [...u.searchParams.keys()].filter(k => k.startsWith('mairafilters_')).forEach(k => u.searchParams.delete(k));
        all.forEach(f => {
            if (!f.value || Array.isArray(f.value) && !f.value.length)
                return;
            u.searchParams.set('mairafilters_' + f.filter_id, typeof f.value === 'object' ? JSON.stringify(f.value) : Array.isArray(f.value) ? f.value.join(',') : f.value);
        });
        history.replaceState({}, '', u);
    }
    function clearFilter(el) {
        el.querySelectorAll('input[type=checkbox],input[type=radio]').forEach(x => x.checked = false);
        el.querySelectorAll('select').forEach(x => x.selectedIndex = 0);
        el.querySelectorAll('input[type=search],input[type=hidden],input[type=date],.msf-date-display').forEach(x => x.value = '');
        el.querySelectorAll('.is-active').forEach(x => {
            x.classList.remove('is-active');
            if (x.classList.contains('msf-alpha'))
                x.setAttribute('aria-pressed', 'false');
        });
        if (el.dataset.type === 'date_range') {
            el.querySelectorAll('.msf-date-display').forEach(x => x.value = '');
        }
        if (el.dataset.type === 'range') {
            const a = el.querySelector('.msf-range-min'), b = el.querySelector('.msf-range-max');
            if (a)
                a.value = a.min;
            if (b)
                b.value = b.max;
            updateRange(el);
        }
        if (el.dataset.type === 'select' && el.querySelector('.msf-select-hierarchy'))
            updateHierarchy(el);
        if (el.dataset.type === 'date_period') {
            const w = el.querySelector('.msf-date-period');
            const a = el.querySelector('.msf-period-from'), b = el.querySelector('.msf-period-to');
            if (a)
                a.value = '';
            if (b)
                b.value = '';
            updatePeriodUI(el);
        }
    }
    function initMoreLess(el) {
        const opts = el.querySelector('.msf-options');
        if (!opts)
            return;
        const enabled = el.dataset.moreEnabled === '1', visible = Math.max(1, parseInt(el.dataset.visibleItems || '5', 10) || 5), btn = el.querySelector('.msf-more-toggle');
        const grouped = opts.classList.contains('msf-grouped-options');
        const items = grouped ? [...opts.children].filter(x => x.classList.contains('msf-term-group') || x.classList.contains('msf-option')) : [...opts.children].filter(x => x.classList.contains('msf-option') || x.classList.contains('msf-visual-item'));
        if (!enabled) {
            items.forEach(x => x.classList.remove('msf-more-hidden'));
            opts.classList.remove('is-expanded');
            if (btn)
                btn.hidden = true;
            return;
        }
        items.forEach((x, i) => x.classList.toggle('msf-more-hidden', i >= visible));
        opts.classList.remove('is-expanded');
        if (btn) {
            btn.hidden = items.length <= visible;
            btn.textContent = btn.dataset.more || 'Show more';
            btn.setAttribute('aria-expanded', 'false');
        }
    }
    function init(el) {
        if (el.dataset.msfInitialized === '1') {
            initMoreLess(el);
            return;
        }
        el.dataset.msfInitialized = '1';
        if (el.dataset.type === 'range')
            updateRange(el);
        if (el.dataset.type === 'select' && el.querySelector('.msf-select-hierarchy')) {
            hydrateHierarchyDefault(el);
            updateHierarchy(el);
        }
        if (el.dataset.type === 'date_range')
            initDateRange(el);
        if (el.dataset.type === 'date_period')
            initDatePeriod(el);
        initMoreLess(el);
    }
    const archiveBooted = new Set();
    function initAll() {
        const els = [...document.querySelectorAll('.msf-filter')];
        els.forEach(init);
        const targets = new Set(els.filter(el => el.dataset.archiveContext === '1').map(el => el.dataset.target).filter(Boolean));
        targets.forEach(target => {
            if (archiveBooted.has(target))
                return;
            archiveBooted.add(target);
            setTimeout(() => run(target, 1, true, true), 0);
        });
        const utilityTargets = new Set([...document.querySelectorAll('.msf-utility[data-target]')].map(x => x.dataset.target).filter(Boolean));
        utilityTargets.forEach(t => {
            renderActive(t, filtersFor(t));
            const p = findElementorProvider(t, '');
            if (p) {
                const vis = providerItems(p).filter(x => !x.classList.contains('msf-provider-hidden'));
                renderUtilityPagination(t, p, vis, 1);
            }
        });
    }
    document.addEventListener('input', e => {
        const el = e.target.closest('.msf-filter');
        if (!el)
            return;
        if (e.target.matches('.msf-range-min,.msf-range-max'))
            updateRange(el);
        if (e.target.matches('.msf-number-min,.msf-number-max')) {
            const min = el.querySelector('.msf-range-min'), max = el.querySelector('.msf-range-max');
            const w = el.querySelector('.msf-range-wrap'), v = parseRangeInput(w, e.target.value);
            if (e.target.matches('.msf-number-min'))
                min.value = v;
            else
                max.value = v;
            updateRange(el);
        }
        if (el.dataset.type === 'search') {
            if (el.dataset.applyOn === 'button' || el.dataset.searchTyping !== '1')
                return;
            clearTimeout(el._t);
            el._t = setTimeout(() => {
                if (e.target.value.length >= +(el.dataset.minChars || 0) || e.target.value.length === 0)
                    run(el.dataset.target);
            }, +(el.dataset.debounce || 350));
        }
        else if (el.dataset.applyOn !== 'button')
            run(el.dataset.target);
    });
    document.addEventListener('change', e => {
        if (e.target.matches('.msf-sorting-select')) {
            const w = e.target.closest('.msf-sorting-widget');
            if (w)
                run(w.dataset.target, 1, true);
            return;
        }
        const el = e.target.closest('.msf-filter');
        if (!el)
            return;
        if (e.target.matches('.msf-hierarchy-select')) {
            const selects = [...el.querySelectorAll('.msf-hierarchy-select')], idx = selects.indexOf(e.target);
            for (let i = idx + 1; i < selects.length; i++)
                selects[i].selectedIndex = 0;
            updateHierarchy(el);
        }
        if (el.dataset.type === 'search') {
            if (el.dataset.applyOn !== 'button' && el.dataset.searchTyping !== '1') {
                const v = e.target.value || '';
                if (v.length >= +(el.dataset.minChars || 0) || v.length === 0)
                    run(el.dataset.target);
            }
            return;
        }
        if (el.dataset.applyOn !== 'button')
            run(el.dataset.target);
    });
    document.addEventListener('keydown', e => {
        if (e.key !== 'Enter' || !e.target.matches('.msf-filter[data-type="search"] .msf-search'))
            return;
        const el = e.target.closest('.msf-filter');
        if (!el)
            return;
        e.preventDefault();
        const v = e.target.value || '';
        if (v.length >= +(el.dataset.minChars || 0) || v.length === 0)
            run(el.dataset.target, 1, true);
    });
    document.addEventListener('keyup', e => {
        if (!e.target.matches('.msf-checkbox-search input'))
            return;
        const el = e.target.closest('.msf-filter'), q = e.target.value.trim().toLowerCase();
        el.querySelectorAll('.msf-option,.msf-visual-item').forEach(o => o.classList.toggle('is-search-hidden', !!(q && !(o.dataset.optionLabel || '').includes(q))));
    });
    document.addEventListener('focusin', e => {
        const input = e.target.closest('.msf-date-display');
        if (!input)
            return;
        const el = input.closest('.msf-filter');
        if (el)
            ensureCalendar(el, input);
    });
    document.addEventListener('pointerdown', e => {
        const opt = e.target.closest('.msf-filter[data-type="radio"] .msf-option');
        const r = opt?.querySelector('input[type="radio"][data-msf-radio-deselect="1"]') || e.target.closest('.msf-filter[data-type="radio"] input[type="radio"][data-msf-radio-deselect="1"]');
        if (r)
            r.dataset.wasChecked = r.checked ? '1' : '0';
    });
    document.addEventListener('pointerover', e => {
        const star = e.target.closest('.msf-rating-star');
        if (!star)
            return;
        const el = star.closest('.msf-filter');
        if (!el)
            return;
        const v = +star.dataset.value;
        el.querySelectorAll('.msf-rating-star').forEach(x => x.classList.toggle('is-preview', +x.dataset.value <= v));
    });
    document.addEventListener('pointerout', e => {
        const rating = e.target.closest('.msf-rating');
        if (!rating)
            return;
        const to = e.relatedTarget;
        if (to && rating.contains(to))
            return;
        rating.querySelectorAll('.msf-rating-star').forEach(x => x.classList.remove('is-preview'));
    });
    document.addEventListener('click', e => {
        const radioOpt = e.target.closest('.msf-filter[data-type="radio"] .msf-option');
        const radio = e.target.closest('.msf-filter[data-type="radio"] input[type="radio"]') || radioOpt?.querySelector('input[type="radio"]');
        if (radio) {
            const el = radio.closest('.msf-filter');
            if (radio.classList.contains('msf-control') && radio.value === '') {
                el.querySelectorAll('input[type="radio"].msf-control').forEach(x => {
                    if (x !== radio)
                        x.checked = false;
                });
            }
            else {
                const all = el.querySelector('.msf-radio-all input[type="radio"]');
                if (all)
                    all.checked = false;
            }
            if (radio.dataset.msfRadioDeselect === '1' && radio.dataset.wasChecked === '1' && radio.value !== '') {
                e.preventDefault();
                radio.checked = false;
            }
            delete radio.dataset.wasChecked;
            if (el.dataset.applyOn !== 'button')
                setTimeout(() => run(el.dataset.target), 0);
            return;
        }
        const pp = e.target.closest('.msf-period-picker-button');
        if (pp) {
            const el = pp.closest('.msf-filter'), cal = el?.querySelector('.msf-period-calendar');
            if (el && cal) {
                if (cal.hidden)
                    openPeriodCalendar(el);
                else
                    closePeriodCalendar(el);
            }
            return;
        }
        const pnav = e.target.closest('.msf-period-prev,.msf-period-next');
        if (pnav) {
            const el = pnav.closest('.msf-filter');
            if (!el)
                return;
            shiftPeriod(el, pnav.classList.contains('msf-period-next') ? 1 : -1);
            if (el.dataset.applyOn !== 'button')
                run(el.dataset.target);
            return;
        }
        const pcnav = e.target.closest('.msf-period-cal-prev,.msf-period-cal-next');
        if (pcnav) {
            const cal = pcnav.closest('.msf-period-calendar'), el = pcnav.closest('.msf-filter');
            if (!cal || !el)
                return;
            cal._view = new Date(cal._view.getFullYear(), cal._view.getMonth() + (pcnav.classList.contains('msf-period-cal-next') ? 1 : -1), 1);
            renderPeriodCalendar(el);
            return;
        }
        const pday = e.target.closest('.msf-period-day');
        if (pday && !pday.disabled) {
            const el = pday.closest('.msf-filter');
            if (!el)
                return;
            const a = el.querySelector('.msf-period-from'), b = el.querySelector('.msf-period-to'), w = el.querySelector('.msf-date-period');
            if (a && b && a.value && pday.dataset.date === a.value && (w?.dataset.periodType || 'custom_range') !== 'custom_range') {
                a.value = '';
                b.value = '';
                updatePeriodUI(el);
                closePeriodCalendar(el);
                if (el.dataset.applyOn !== 'button')
                    run(el.dataset.target);
                return;
            }
            const done = setPeriodFromDate(el, pday.dataset.date);
            if (done && el.dataset.applyOn !== 'button')
                run(el.dataset.target);
            return;
        }
        const nav = e.target.closest('.msf-cal-prev,.msf-cal-next');
        if (nav) {
            const cal = nav.closest('.msf-date-calendar'), el = nav.closest('.msf-filter');
            if (!cal || !el)
                return;
            cal._view = new Date(cal._view.getFullYear(), cal._view.getMonth() + (nav.classList.contains('msf-cal-next') ? 1 : -1), 1);
            renderCalendar(el, cal);
            return;
        }
        const day = e.target.closest('.msf-cal-day');
        if (day && !day.disabled) {
            const cal = day.closest('.msf-date-calendar'), el = day.closest('.msf-filter'), input = cal?._input;
            if (!el || !input)
                return;
            const hidden = input.classList.contains('msf-date-display-from') ? el.querySelector('.msf-date-from') : el.querySelector('.msf-date-to');
            if (hidden.value === day.dataset.date) {
                hidden.value = '';
                input.value = '';
            }
            else {
                hidden.value = day.dataset.date;
                input.value = formatDate(day.dataset.date, el.querySelector('.msf-date-range')?.dataset.dateFormat || 'mm/dd/yy');
            }
            cal.hidden = true;
            if (el.dataset.applyOn !== 'button')
                run(el.dataset.target);
            return;
        }
        const dclear = e.target.closest('.msf-date-clear');
        if (dclear) {
            const el = dclear.closest('.msf-filter'), field = dclear.closest('.msf-date-field'), vis = field?.querySelector('.msf-date-display'), hid = field?.querySelector('input[type="hidden"]');
            if (vis)
                vis.value = '';
            if (hid)
                hid.value = '';
            if (el && el.dataset.applyOn !== 'button')
                run(el.dataset.target);
            return;
        }
        const pclear = e.target.closest('.msf-period-clear');
        if (pclear) {
            const el = pclear.closest('.msf-filter'), a = el?.querySelector('.msf-period-from'), b = el?.querySelector('.msf-period-to');
            if (a)
                a.value = '';
            if (b)
                b.value = '';
            if (el) {
                updatePeriodUI(el);
                closePeriodCalendar(el);
                if (el.dataset.applyOn !== 'button')
                    run(el.dataset.target);
            }
            return;
        }
        const termToggle = e.target.closest('.msf-term-collapse');
        if (termToggle) {
            e.preventDefault();
            e.stopPropagation();
            const group = termToggle.closest('.msf-term-group'), children = group?.querySelector(':scope > .msf-term-children');
            if (!group || !children)
                return;
            const open = group.classList.toggle('is-open');
            children.hidden = !open;
            termToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            const icon = termToggle.querySelector('.msf-term-collapse-icon');
            if (icon)
                icon.textContent = open ? '−' : '+';
            return;
        }
        const more = e.target.closest('.msf-more-toggle');
        if (more) {
            const el = more.closest('.msf-filter'), opts = el?.querySelector('.msf-options');
            if (!opts)
                return;
            const open = opts.classList.toggle('is-expanded');
            more.textContent = open ? (more.dataset.less || 'Show less') : (more.dataset.more || 'Show more');
            more.setAttribute('aria-expanded', open ? 'true' : 'false');
            return;
        }
        const dd = e.target.closest('.msf-checkbox-dropdown-toggle');
        if (dd) {
            const el = dd.closest('.msf-filter'), closed = el.classList.toggle('is-collapsed');
            dd.setAttribute('aria-expanded', closed ? 'false' : 'true');
            return;
        }
        const star = e.target.closest('.msf-rating-star');
        if (star) {
            const el = star.closest('.msf-filter'), v = star.dataset.value;
            el.querySelector('.msf-control').value = v;
            el.querySelectorAll('.msf-rating-star').forEach(x => {
                x.classList.toggle('is-active', +x.dataset.value <= +v);
                x.classList.remove('is-preview');
            });
            if (el.dataset.applyOn !== 'button')
                run(el.dataset.target);
            return;
        }
        const alpha = e.target.closest('.msf-alpha');
        if (alpha) {
            const el = alpha.closest('.msf-filter'), wrap = alpha.closest('.msf-alphabet'), behavior = wrap?.dataset.behavior || 'radio';
            if (behavior === 'checkbox') {
                alpha.classList.toggle('is-active');
                alpha.setAttribute('aria-pressed', alpha.classList.contains('is-active') ? 'true' : 'false');
            }
            else {
                const same = alpha.classList.contains('is-active') && wrap?.dataset.deselect === '1';
                el.querySelectorAll('.msf-alpha').forEach(x => {
                    x.classList.remove('is-active');
                    x.setAttribute('aria-pressed', 'false');
                });
                if (!same) {
                    alpha.classList.add('is-active');
                    alpha.setAttribute('aria-pressed', 'true');
                }
            }
            if (el.dataset.applyOn !== 'button')
                run(el.dataset.target);
            return;
        }
        const visual = e.target.closest('.msf-visual-item');
        if (visual) {
            const el = visual.closest('.msf-filter'), wrap = visual.closest('.msf-visual-options'), behavior = wrap?.dataset.behavior || 'checkbox', v = visual.dataset.value || '';
            if (behavior === 'checkbox') {
                visual.classList.toggle('is-active');
                visual.setAttribute('aria-pressed', visual.classList.contains('is-active') ? 'true' : 'false');
            }
            else {
                const same = visual.classList.contains('is-active') && wrap?.dataset.deselect === '1' && v !== '';
                el.querySelectorAll('.msf-visual-item').forEach(x => {
                    x.classList.remove('is-active');
                    x.setAttribute('aria-pressed', 'false');
                });
                if (!same) {
                    visual.classList.add('is-active');
                    visual.setAttribute('aria-pressed', 'true');
                }
            }
            const h = el.querySelector('.msf-control');
            if (h)
                h.value = behavior === 'radio' && !same ? v : '';
            if (el.dataset.applyOn !== 'button')
                run(el.dataset.target);
            return;
        }
        const clear = e.target.closest('.msf-search-clear');
        if (clear) {
            const el = clear.closest('.msf-filter');
            el.querySelector('.msf-search').value = '';
            if (el.dataset.applyOn !== 'button')
                run(el.dataset.target);
            return;
        }
        const apply = e.target.closest('.msf-apply');
        if (apply) {
            run(apply.closest('.msf-filter').dataset.target, 1, true);
            return;
        }
        const ext = e.target.closest('.msf-external-apply');
        if (ext) {
            const box = ext.closest('.msf-external-controls'), t = box?.dataset.target || '';
            if (t)
                run(t, 1, true);
            return;
        }
        const reset = e.target.closest('.msf-reset');
        if (reset) {
            const t = reset.dataset.target || reset.closest('.msf-external-controls')?.dataset.target || '';
            if (!t)
                return;
            document.querySelectorAll('.msf-filter[data-target="' + CSS.escape(t) + '"]').forEach(clearFilter);
            run(t, 1, true);
            return;
        }
        const upg = e.target.closest('.msf-utility-pagination button');
        if (upg) {
            const box = upg.closest('.msf-utility-pagination'), t = box.dataset.target, p = +upg.dataset.page || 1;
            run(t, p, true);
            scrollProvider(t);
            return;
        }
        const pg = e.target.closest('.msf-pagination button');
        if (pg) {
            run(pg.closest('.msf-pagination').dataset.target, +pg.dataset.page, true);
            return;
        }
        const chip = e.target.closest('.msf-active-chip');
        if (chip) {
            const box = chip.closest('.msf-active-filters'), t = box.dataset.target, el = document.querySelector('.msf-filter[data-target="' + CSS.escape(t) + '"][data-filter-id="' + chip.dataset.filterId + '"]');
            if (el) {
                clearFilter(el);
                run(t, 1, true);
            }
            return;
        }
    });
    document.addEventListener('DOMContentLoaded', initAll);
    window.addEventListener('elementor/frontend/init', () => {
        try {
            elementorFrontend.hooks.addAction('frontend/element_ready/global', () => setTimeout(initAll, 0));
        }
        catch (e) {
            setTimeout(initAll, 0);
        }
    });
})();
