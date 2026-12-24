!function () {
    document.addEventListener('click', function (e) {
        var a = e.target.closest ? e.target.closest('a') : null;
        if (!a) return;
        var href = a.getAttribute('href') || '';
        if (!href || href.indexOf('javascript') === 0 || href.charAt(0) === '#') return;
        if (a.closest('#sidebar')) {
            e.stopImmediatePropagation();
            return;
        }
        var node = a;
        while (node && node !== document.body) {
            if (node.id === 'sidebar') break;
            var st = window.getComputedStyle(node);
            if (st.position === 'fixed' && node.offsetHeight > 0 && node.offsetHeight < 160) {
                e.stopImmediatePropagation();
                return;
            }
            node = node.parentElement;
        }
    }, true);

    if (util.isPc()) {
        $(document).pjax('a[target!=_blank]', '#main-container', {fragment: '#main-container', timeout: 8000});
        $(document).on('pjax:send', function () {
            $(".loading").css("display", "block");
        });
        $(document).on('pjax:complete', function () {
            $(".loading").css("display", "none");
        });
        $("a[target!=_blank]").click(function () {
            $('a[target!=_blank]').removeClass("active");
            $(this).addClass("active");
        });
    }
}();
