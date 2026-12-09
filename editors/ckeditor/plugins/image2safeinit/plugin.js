/* Recover stale image widget metadata without discarding article content. */
(function () {
    'use strict';

    function containsImage(element) {
        if (element.name === 'img') {
            return true;
        }
        var children = element.children || [];
        for (var i = 0; i < children.length; i++) {
            if (containsImage(children[i])) {
                return true;
            }
        }
        return false;
    }

    function clearWidgetMetadata(element, isWrapper) {
        var attributes = element.attributes;
        for (var name in attributes) {
            if (/^data-cke-widget-/.test(name) || name === 'data-widget' ||
                (isWrapper && (name === 'data-cke-filter' || name === 'data-cke-display-name'))) {
                delete attributes[name];
            }
        }
        if (attributes['class']) {
            var classes = attributes['class'].split(/\s+/);
            var kept = [];
            for (var i = 0; i < classes.length; i++) {
                if (classes[i] && !/^cke_(widget|image)_/.test(classes[i])) {
                    kept.push(classes[i]);
                }
            }
            if (kept.length) {
                attributes['class'] = kept.join(' ');
            } else {
                delete attributes['class'];
            }
        }
        if (isWrapper) {
            delete attributes.contenteditable;
            delete attributes.tabindex;
        }
    }

    CKEDITOR.plugins.add('image2safeinit', {
        requires: 'image2',
        beforeInit: function (editor) {
            editor.on('widgetDefinition', function (event) {
                var definition = event.data;
                if (definition.name !== 'image') {
                    return;
                }
                var upcast = definition.upcast;
                definition.upcast = function (element, data) {
                    return containsImage(element) ? upcast.call(this, element, data) : false;
                };
            });

            // The widget plugin processes the parsed HTML at priority 8.
            editor.on('toHtml', function (event) {
                event.data.dataValue.forEach(function (element) {
                    if (element.attributes['data-widget'] !== 'image' || containsImage(element)) {
                        return;
                    }
                    var parent = element.parent;
                    if (parent && parent.attributes && parent.attributes['data-cke-widget-wrapper']) {
                        clearWidgetMetadata(parent, true);
                    }
                    clearWidgetMetadata(element, false);
                }, CKEDITOR.NODE_ELEMENT, true);
            }, null, null, 7);
        }
    });
}());
