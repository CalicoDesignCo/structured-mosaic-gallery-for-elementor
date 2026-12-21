(function () {
    'use strict';

    function px(value) {
        var parsed = parseFloat(value);
        return Number.isFinite(parsed) ? parsed : 0;
    }

    function getMetrics(gallery) {
        var style = window.getComputedStyle(gallery);
        var columns = (style.gridTemplateColumns || '').split(' ').filter(Boolean).length || 1;
        var gap = px(style.columnGap || style.gap);
        var rowGap = px(style.rowGap || style.gap);
        var rect = gallery.getBoundingClientRect();
        var columnWidth = columns > 0 ? (rect.width - gap * (columns - 1)) / columns : rect.width;
        var rowHeight = px(style.gridAutoRows);

        return { columns: columns, gap: gap, rowGap: rowGap, columnWidth: columnWidth, rowHeight: rowHeight, rect: rect };
    }

    function getPlacement(item, metrics) {
        var rect = item.getBoundingClientRect();
        var strideX = metrics.columnWidth + metrics.gap;
        var strideY = metrics.rowHeight + metrics.rowGap;
        var startCol = Math.max(1, Math.round((rect.left - metrics.rect.left) / Math.max(1, strideX)) + 1);
        var colSpan = Math.max(1, Math.round((rect.width + metrics.gap) / Math.max(1, strideX)));
        var startRow = Math.max(1, Math.round((rect.top - metrics.rect.top) / Math.max(1, strideY)) + 1);
        var rowSpan = Math.max(1, Math.round((rect.height + metrics.rowGap) / Math.max(1, strideY)));

        return {
            item: item,
            startCol: startCol,
            endCol: Math.min(metrics.columns + 1, startCol + colSpan),
            colSpan: colSpan,
            startRow: startRow,
            endRow: startRow + rowSpan,
            rowSpan: rowSpan
        };
    }

    function resetLastRow(gallery) {
        gallery.querySelectorAll('.smgfe-item').forEach(function (item) {
            item.classList.remove('smgfe-last-row-item', 'smgfe-last-row-first', 'smgfe-fill-down');
            item.style.gridColumnEnd = '';
            item.style.gridColumnStart = '';
            item.style.gridRowEnd = '';
        });
    }

    function fillBottomHoles(gallery, placements, metrics) {
        var maxEndRow = Math.max.apply(null, placements.map(function (p) { return p.endRow; }));
        var finalRow = maxEndRow - 1;
        var occupied = new Array(metrics.columns + 1).fill(false);

        placements.forEach(function (p) {
            if (p.startRow <= finalRow && p.endRow > finalRow) {
                for (var c = p.startCol; c < p.endCol; c++) occupied[c] = true;
            }
        });

        var emptyCols = [];
        for (var c = 1; c <= metrics.columns; c++) {
            if (!occupied[c]) emptyCols.push(c);
        }
        if (!emptyCols.length) return false;

        var changed = false;
        var candidates = placements.filter(function (p) { return p.endRow === finalRow; });

        candidates.forEach(function (p) {
            var coversEmpty = false;
            for (var c = p.startCol; c < p.endCol; c++) {
                if (emptyCols.indexOf(c) !== -1) {
                    coversEmpty = true;
                    break;
                }
            }
            if (coversEmpty) {
                p.item.style.gridRowEnd = 'span ' + (p.rowSpan + 1);
                p.item.classList.add('smgfe-fill-down');
                changed = true;
            }
        });

        return changed;
    }

    function stretchActualBottomRow(gallery, placements, metrics, behavior) {
        var maxEndRow = Math.max.apply(null, placements.map(function (p) { return p.endRow; }));
        var bottomItems = placements.filter(function (p) { return p.endRow === maxEndRow; });
        if (!bottomItems.length) return;
        bottomItems.sort(function (a, b) { return a.startCol - b.startCol; });

        bottomItems.forEach(function (p) { p.item.classList.add('smgfe-last-row-item'); });
        bottomItems[0].item.classList.add('smgfe-last-row-first');

        if (behavior === 'center') {
            var used = bottomItems.reduce(function (sum, p) { return sum + p.colSpan; }, 0);
            var start = Math.max(1, Math.floor((metrics.columns - Math.min(used, metrics.columns)) / 2) + 1);
            bottomItems[0].item.style.gridColumnStart = String(start);
            return;
        }

        if (behavior !== 'stretch') return;

        var singleRowItems = bottomItems.filter(function (p) { return p.rowSpan === 1; });
        if (!singleRowItems.length) return;

        singleRowItems.sort(function (a, b) { return a.startCol - b.startCol; });
        singleRowItems.forEach(function (p, index) {
            var nextStart = index < singleRowItems.length - 1
                ? singleRowItems[index + 1].startCol
                : metrics.columns + 1;
            var newStart = index === 0 ? 1 : p.startCol;
            p.item.style.gridColumnStart = String(newStart);
            p.item.style.gridColumnEnd = String(Math.max(newStart + 1, nextStart));
        });
    }

    function applyLastRow(gallery) {
        resetLastRow(gallery);
        var behavior = gallery.getAttribute('data-last-row-behavior') || 'stretch';
        if (behavior === 'natural') return;

        var items = Array.prototype.slice.call(gallery.querySelectorAll('.smgfe-item'));
        if (!items.length) return;

        var metrics = getMetrics(gallery);
        if (!metrics.rowHeight || !metrics.columnWidth) return;

        var placements = items.map(function (item) { return getPlacement(item, metrics); });
        var changed = fillBottomHoles(gallery, placements, metrics);
        if (changed) {
            window.requestAnimationFrame(function () {
                var freshMetrics = getMetrics(gallery);
                var freshPlacements = items.map(function (item) { return getPlacement(item, freshMetrics); });
                stretchActualBottomRow(gallery, freshPlacements, freshMetrics, behavior);
            });
        } else {
            stretchActualBottomRow(gallery, placements, metrics, behavior);
        }
    }

    function positionMasonry(gallery) {
        var style = window.getComputedStyle(gallery);
        var columns = parseInt(style.getPropertyValue('--smgfe-columns'), 10) || 1;
        var items = Array.from(gallery.children);
        var galleryWidth = px(style.width);
        var gap = px(style.columnGap);
        var width = (galleryWidth - gap * (columns - 1)) / columns;
        if (columns <= 1 || width <= 0 || !items.length) {
            gallery.classList.remove('smgfe-masonry-positioned');
            return;
        }

        var ends = new Array(columns).fill(0);
        gallery.style.setProperty('--smgfe-masonry-width', width + 'px');
        gallery.classList.add('smgfe-masonry-positioned');
        // Measure all tiles after assigning their width so borders and fractional sizes are included.
        var heights = items.map(function (item) { return px(window.getComputedStyle(item).height); });
        items.forEach(function (item, index) {
            var shortest = 0;
            for (var column = 1; column < columns; column++) {
                if (ends[column] < ends[shortest]) shortest = column;
            }
            item.style.setProperty('--smgfe-masonry-x', (shortest * (width + gap)) + 'px');
            item.style.setProperty('--smgfe-masonry-y', ends[shortest] + 'px');
            ends[shortest] += heights[index] + gap;
        });
        // Keep the tallest column in document flow even though individual tiles are positioned.
        gallery.style.setProperty('--smgfe-masonry-height', (Math.max.apply(null, ends) - gap) + 'px');
    }

    var masonryWidths = new WeakMap();
    var masonryObserver = typeof ResizeObserver === 'function' ? new ResizeObserver(function (entries) {
        entries.forEach(function (entry) {
            var gallery = entry.target;
            if (!gallery.isConnected) {
                masonryObserver.unobserve(gallery);
                return;
            }
            var width = entry.contentRect.width;
            if (masonryWidths.get(gallery) === width) return;
            masonryWidths.set(gallery, width);
            positionMasonry(gallery);
        });
    }) : null;

    function refreshGallery(scope) {
        if (!scope) return;
        var galleries = scope.querySelectorAll ? scope.querySelectorAll('.smgfe-gallery') : [];
        galleries.forEach(function (gallery) {
            gallery.classList.add('smgfe-ready');
            if (gallery.classList.contains('smgfe-masonry')) {
                positionMasonry(gallery);
                if (masonryObserver) masonryObserver.observe(gallery);
                return;
            }
            if (gallery.classList.contains('smgfe-aspect-ratio')) return;
            window.requestAnimationFrame(function () { applyLastRow(gallery); });
            gallery.querySelectorAll('img').forEach(function (img) {
                if (!img.complete) {
                    img.addEventListener('load', function () { applyLastRow(gallery); }, { once: true });
                }
            });
        });
    }

    var resizeTimer;
    window.addEventListener('resize', function () {
        window.clearTimeout(resizeTimer);
        resizeTimer = window.setTimeout(function () { refreshGallery(document); }, 140);
    });

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () { refreshGallery(document); });
    } else {
        refreshGallery(document);
    }

    var elementorHookRegistered = false;
    function registerElementorHook() {
        if (elementorHookRegistered || !window.elementorFrontend || !window.elementorFrontend.hooks) return;
        elementorHookRegistered = true;
        window.elementorFrontend.hooks.addAction(
            'frontend/element_ready/smgfe_structured_mosaic_gallery.default',
            function ($scope) { refreshGallery($scope && $scope[0] ? $scope[0] : document); }
        );
    }
    registerElementorHook();
    window.addEventListener('elementor/frontend/init', registerElementorHook);
    if (window.jQuery) window.jQuery(window).on('elementor/frontend/init', registerElementorHook);
})();
