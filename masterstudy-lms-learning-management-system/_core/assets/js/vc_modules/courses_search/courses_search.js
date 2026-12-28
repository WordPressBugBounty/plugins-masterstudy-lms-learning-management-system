"use strict";

jQuery(function () {
  (window.stmCourseSearch || []).forEach(function (config) {
    var root = document.getElementById(config.id);
    if (!root) return;
    new Vue({
      el: root,
      data: function data() {
        return {
          search: config.search,
          loading: false
        };
      },
      render: function render(h) {
        var _this = this;
        var url = new URL(config.url, window.location.href);
        url.searchParams.set('search', this.search);
        var label = config.button ? h('span', {
          "class": 'heading_font'
        }, config.button) : h('i', {
          "class": 'stmlms-magnifier'
        });
        return h('div', {
          attrs: {
            id: config.id
          },
          "class": ['stm_lms_courses_search', 'is_vue_loaded', {
            loading: this.loading
          }]
        }, [h('a', {
          attrs: {
            href: url.href
          },
          "class": 'stm_lms_courses_search__button sbc'
        }, [label]), h(Vue2Autocomplete["default"], {
          props: {
            name: 'search',
            placeholder: config.placeholder,
            url: config.endpoint,
            param: 'search',
            anchor: 'value',
            label: 'label',
            debounce: 1000,
            model: 'search',
            onSelect: function onSelect(item) {
              window.location.href = item.url;
            },
            onInput: function onInput(value) {
              _this.loading = true;
              _this.search = value;
            },
            onAjaxLoaded: function onAjaxLoaded() {
              _this.loading = false;
            }
          }
        })]);
      }
    });
  });
});