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
        const $holder = $(this).closest("[data-id]");
        const tradeNo = $holder.attr("data-tradeNo"), itemId = parseInt($holder.attr("data-id"));
        util.post("/shop/order/getOrder", {trade_no: tradeNo, item_id: itemId}, res => {
            treasure.show(res.data);
            // 兜底：弹窗打开后确保有一键复制按钮
            setTimeout(() => {
                const $popup = $(".layui-layer-content, .component-popup, .swal2-popup").last();
                if ($popup.length && !$popup.find(".btn-copy-treasure").length) {
                    const text = res.data.treasure || "";
                    const $btn = $(`
                        <div style="text-align:center;padding:12px 0 8px;">
                            <button type="button" class="btn btn-primary btn-copy-treasure" style="border-radius:20px;padding:6px 22px;font-size:13px;">
                                <i class="fa fa-copy me-1"></i>一键复制
                            </button>
                        </div>
                    `);
                    $popup.append($btn);
                    $btn.find(".btn-copy-treasure").on("click", function() {
                        const doCopy = (t) => {
                            const ta = document.createElement("textarea");
                            ta.value = t;
                            ta.style.position = "fixed";
                            ta.style.left = "-9999px";
                            document.body.appendChild(ta);
                            ta.select();
                            try { document.execCommand("copy"); message.success("复制成功！"); }
                            catch (e) { message.error("复制失败，请手动复制"); }
                            document.body.removeChild(ta);
                        };
                        if (navigator.clipboard && navigator.clipboard.writeText) {
                            navigator.clipboard.writeText(text).then(() => message.success("复制成功！")).catch(() => doCopy(text));
                        } else {
                            doCopy(text);
                        }
                    });
                }
            }, 300);
        });
    });

    $btnTreasureCopy.click(function () {
        const $holder = $(this).closest("[data-id]");
        const tradeNo = $holder.attr("data-tradeNo"), itemId = parseInt($holder.attr("data-id"));
        util.post("/shop/order/getOrder", {trade_no: tradeNo, item_id: itemId}, res => {
            util.copyTextToClipboard(res.data.treasure, () => {
                message.success("复制成功！");
            }, () => {
                message.success("复制失败，请手动复制！");
            });
        });
    });

    $btnTreasureDownload.click(function () {
        const $holder = $(this).closest("[data-id]");
        const tradeNo = $holder.attr("data-tradeNo"), itemId = parseInt($holder.attr("data-id"));
        window.open(`/shop/order/download?tradeNo=${tradeNo}&itemId=${itemId}`);
    });
}();