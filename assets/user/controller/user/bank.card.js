!function () {
    let table = null;
    const modal = (title, assign = {}) => {
        component.popup({
            submit: '/user/bank/card/save',
            tab: [
                {
                    name: title,
                    form: [
                        {
                            title: false,
                            name: "domain_tips",
                            type: "custom",
                            complete: (form, dom) => {
                                dom.html(`
<div class="block-tips">
<p>请各位用户务必留意，避免因信息不匹配导致不必要的资金损失，概不负责，信息请自行核实。</p>
</div>
                                    `);

                            }
                        },
                        {
                            title: "收款方式",
                            name: "bank_id",
                            type: "select",
                            placeholder: "请选择收款方式",
                            dict: "bank",
                            required: true
                        },
                        {
                            title: "收款号码",
                            name: "card_no",
                            type: "input",
                            placeholder: "请输入收款号码",
                            tips: "支付宝填支付宝账号，微信填微信账号，USDT 填收款地址",
                            required: true
                        },
                        {
                            title: "补充收款码图片",
                            name: "card_image_switch",
                            type: "switch",
                            change: (form, val) => {
                                val ? form.show("card_image") : form.hide("card_image");
                            },
                            tips: "特殊情况下需要补充照片，比如微信收款码，支付宝收款码等"
                        },
                        {
                            title: "上传照片",
                            name: "card_image",
                            type: "image",
                            uploadUrl: '/user/upload',
                            photoAlbumUrl: '/user/upload/get',
                            width: 320,
                            hide: true,
                            placeholder: "请选择补充照片",
                            tips: "一般此处上传收款码"
                        }
                    ]
                }
            ],
            assign: assign,
            content: {
                css: {
                    height: "auto",
                    overflow: "inherit"
                }
            },
            autoPosition: true,
            height: "auto",
            done: () => {
                table.refresh();
            }
        });
    }
    table = new Table("/user/bank/card/get", "#bank-card-table");
    table.disablePagination();
    table.setColumns([
        {field: 'bank', title: '收款方式', formatter: format.category},
        {field: 'card_no', title: '收款号码'},
        {field: 'card_image', title: '收款码图片', type: "image"},
        {field: 'status', title: '状态', dict: "user_bank_card_status"},
        {
            field: 'operation', title: '操作', type: 'button', buttons: [
                {
                    icon: 'icon-shanchu1',
                    title: '解绑此卡',
                    class: 'acg-badge-h-red',
                    click: (event, value, row, index) => {
                        component.deleteDatabase("/user/bank/card/del", [row.id], () => {
                            table.refresh();
                        });
                    }
                }
            ]
        },
    ]);

    table.setFloatMessage([
        {field: 'today_withdraw_amount', title: '今日提现'},
        {field: 'yesterday_withdraw_amount', title: '昨日提现'},
        {field: 'weekday_withdraw_amount', title: '本周提现'},
        {field: 'month_withdraw_amount', title: '本月提现'},
        {field: 'last_month_withdraw_amount', title: '上月提现'},
        {field: 'total_withdraw_amount', title: '总提现'}
    ]);

    table.render();

    $('.add-bank-card').click(() => {
        modal(util.icon("icon-tianjia") + "<space></space>绑定收款方式");
    });
}();