!function () {

    let $searchOrderBtn = $(".search-order-btn");
    let $searchOrderKeyword = $(".search-order-keyword");
    let $btnTreasureShow = $(".btn-treasure-show");
    let $btnTreasureCopy = $(".btn-treasure-copy");
    let $btnTreasureDownload = $(".btn-treasure-download");

    $searchOrderBtn.click(() => {
        let kw = ($searchOrderKeyword.val() || "").trim();
        if (kw.length < 4) {
            message.warning("请输入联系方式（至少4个字符）");
            return false;
        }
        // 仍兼容 24 位订单号
        if (/^\d{24}$/.test(kw)) {
            window.location.href = "/search?tradeNo=" + encodeURIComponent(kw);
            return;
        }
        window.location.href = "/search?contact=" + encodeURIComponent(kw);
    });

    $searchOrderKeyword.on('keypress', function (e) {
        if (e.which === 13) {
            $searchOrderBtn.click();
        }
    });

    $btnTreasureShow.click(function () {
        const tradeNo = $(this).parent().attr("data-tradeNo"), itemId = parseInt($(this).parent().attr("data-id"));
        util.post("/shop/order/getOrder", {trade_no: tradeNo, item_id: itemId}, res => {
            treasure.show(res.data);
        });
    });

    $btnTreasureCopy.click(function () {
        const tradeNo = $(this).parent().attr("data-tradeNo"), itemId = parseInt($(this).parent().attr("data-id"));
        util.post("/shop/order/getOrder", {trade_no: tradeNo, item_id: itemId}, res => {
            util.copyTextToClipboard(res.data.treasure, () => {
                message.success("复制成功！");
            }, () => {
                message.success("复制失败，请手动复制！");
            });
        });
    });

    $btnTreasureDownload.click(function () {
        const tradeNo = $(this).parent().attr("data-tradeNo"), itemId = parseInt($(this).parent().attr("data-id"));
        window.open(`/shop/order/download?tradeNo=${tradeNo}&itemId=${itemId}`);
    });
}();