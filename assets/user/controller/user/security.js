!function () {
    util.bindButtonUpload(".avatar-file", "/user/upload?mime=image", function (res) {
        $(".image-avatar").attr("src", res.url);
        $(".avatar-input").val(res.url);
        util.post("/user/security/general/edit", {avatar: res.url}, function () {
            layer.msg("头像已更新");
        });
    });

    $('.general-save-btn').click(function () {
        const data = util.arrayToObject($('.general-form').serializeArray());
        util.post("/user/security/general/edit", data, res => {
            layer.msg("基本设置已更新");
        });
    });


    $('.send-current-email-code').click(function () {
        util.post({
            url: "/user/security/email/current/code",
            done: res => {
                message.success("验证码已发送，请注意查收");
                util.countDown(this, 60);
            }
        });
    });

    $('.send-new-email-code').click(function () {
        util.post({
            url: "/user/security/email/new/code",
            data: {email: $('input[name=email]').val()},
            done: res => {
                message.success("验证码已发送，请注意查收");
                util.countDown(this, 60);
            }
        });
    });


    $('.email-save-btn').click(function () {
        util.post({
            url: "/user/security/email/bind",
            data: util.arrayToObject($('.email-form').serializeArray()),
            done: res => {
                layer.msg("邮箱更改成功");
                setTimeout(() => {
                    window.location.hash = "#user-email-tab";
                    window.location.reload();
                }, 500);
            }
        });
    });


    $('.passwd-save-btn').click(function () {
        util.post({
            url: "/user/security/password/edit",
            data: util.arrayToObject($('.passwd-form').serializeArray()),
            done: res => {
                layer.msg("密码更改成功");
                setTimeout(() => {
                    window.location.hash = "#user-passwd-tab";
                    window.location.reload();
                }, 500);
            }
        });
    });


    function syncCashoutFields() {
        const type = String($("#card-type").val() || "0");
        if (type === "1") {
            $(".cashout-name-label").text("网络协议");
            $("#real-name").val("TRC20").prop("readonly", true);
            $(".cashout-account-label").text("地址");
            $("#id-card").attr("placeholder", "请输入 TRC20 地址");
        } else {
            $(".cashout-name-label").text("姓名");
            $("#real-name").prop("readonly", false);
            if ($("#real-name").val() === "TRC20") {
                $("#real-name").val("");
            }
            $(".cashout-account-label").text("支付宝账号");
            $("#id-card").attr("placeholder", "请输入支付宝账号");
        }
    }

    $("#card-type").on("change", syncCashoutFields);
    syncCashoutFields();

    $('.identity-save-btn').click(function () {
        syncCashoutFields();
        util.post({
            url: "/user/security/identity",
            data: util.arrayToObject($('.identity-form').serializeArray()),
            done: res => {
                layer.msg((res && res.msg) || "已保存");
                setTimeout(() => {
                    window.location.hash = "#user-identity-tab";
                    window.location.reload();
                }, 500);
            }
        });
    });

    $('.cashout-remove').click(function () {
        const id = $(this).data("id");
        message.ask("解除后可以重新绑定，确认解除？", () => {
            util.post({
                url: "/user/security/identity/remove",
                data: {id: id},
                done: () => {
                    window.location.hash = "#user-identity-tab";
                    window.location.reload();
                }
            });
        });
    });

    $('.resubmit-identity').click(function () {
        util.post({
            url: "/user/security/identity/resubmit",
            done: res => {
                window.location.hash = "#user-identity-tab";
                window.location.reload();
            }
        });
    });

    $('button[data-bs-toggle=tab]').click(function (){
        location.hash = $(this).attr("id");
    });



    location.hash && $(location.hash).click();
}();