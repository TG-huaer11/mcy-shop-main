<?php
declare (strict_types=1);

namespace App\Validator\User;

use App\Const\Session;
use App\Controller\User\Base;
use App\Service\Common\Captcha;
use Kernel\Annotation\Inject;
use Kernel\Annotation\Regex;
use Kernel\Annotation\Required;
use Kernel\Util\Str;

class Security extends Base
{

    #[Inject]
    private Captcha $captcha;

    /**
     * @param string $value
     * @return bool|string
     */
    public function email(mixed $value): bool|string
    {
        if (!$value) {
            return "邮箱不能为空";
        }

        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            return '邮箱格式错误';
        }

        if (\App\Model\User::query()->where("email", $value)->exists()) {
            return '该邮箱已被他人使用';
        }

        return true;
    }


    #[Regex("/^\d{6}$/", "当前邮箱验证码错误")]
    public function currentEmailCode(mixed $value): bool|string
    {
        //如果当前没有绑定邮箱，则不验证
        if (!$this->getUser()->email) {
            return true;
        }

        if (!$value) {
            return '当前邮箱验证码不能为空';
        }

        if (!$this->captcha->verify(sprintf(Session::EMAIL_CODE, "edit_current", $this->getUser()->email), $value)) {
            return "当前邮箱验证码错误";
        }
        return true;
    }

    #[Required("新邮箱的验证码不能为空")]
    #[Regex("/^\d{6}$/", "新邮箱验证码错误")]
    public function newEmailCode(mixed $value): bool|string
    {
        if (!$this->captcha->verify(sprintf(Session::EMAIL_CODE, "edit_new", $this->request->post("email")), $value)) {
            return "新邮箱验证码错误";
        }
        return true;
    }


    #[Required("当前登录密码不能为空")]
    public function currentPassword(mixed $value): bool|string
    {
        if (!hash_equals((string)$this->getUser()->password, Str::generatePassword((string)$value, $this->getUser()->salt))) {
            return "当前登录密码错误";
        }
        return true;
    }

    #[Required("新密码不能为空")]
    #[Regex(Auth::password, "登录密码应为字母、数字、特殊符号(~!@#$%^&*()_.)，两种及以上组合，8-26位字符串")]
    public function newPassword(mixed $value): bool|string
    {
        return true;
    }

    #[Required("确认密码不能为空")]
    public function reNewPassword(mixed $value): bool|string
    {
        if ((string)$value !== (string)$this->request->post("new_password")) {
            return "两次密码输入不一致";
        }
        return true;
    }


    #[Required("兑现方式不能为空")]
    public function type(mixed $value): bool|string
    {
        if (!in_array((int)$value, [0, 1], true)) {
            return "兑现方式不正确";
        }
        return true;
    }

    #[Required("姓名不能为空")]
    public function name(mixed $value): bool|string
    {
        $value = trim((string)$value);
        if ($value === "" || mb_strlen($value) > 32) {
            return "姓名不正确";
        }
        return true;
    }

    #[Required("账号不能为空")]
    public function idCard(mixed $value): bool|string
    {
        $value = trim((string)$value);
        $type = (int)$this->request->post("type");
        if ($type === 0) {
            if (!preg_match('/^[A-Za-z0-9@._+\-]{4,64}$/', $value)) {
                return "请填写正确的支付宝账号";
            }
            return true;
        }
        if ($type === 1) {
            if (!preg_match('/^T[1-9A-HJ-NP-Za-km-z]{33}$/', $value)) {
                return "请填写正确的 TRC20 地址";
            }
            return true;
        }
        return "兑现方式不正确";
    }

}