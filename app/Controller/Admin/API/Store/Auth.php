<?php
declare (strict_types=1);

namespace App\Controller\Admin\API\Store;

use App\Controller\Admin\Base;
use App\Interceptor\Admin;
use App\Interceptor\PostDecrypt;
use App\Validator\Store\Captcha;
use Kernel\Annotation\Inject;
use Kernel\Annotation\Interceptor;
use Kernel\Annotation\Validator;
use Kernel\Context\Interface\Response;
use Kernel\Exception\RuntimeException;
use Kernel\Plugin\Plugin;
use Kernel\Validator\Method;

class Auth extends Base
{

    #[Inject]
    private \App\Service\Store\Auth $auth;


    /**
     * 验证码（不需要登录）
     * @param string $type
     * @return Response
     */
    #[Validator([[Captcha::class, "type"]], Method::GET)]
    public function captcha(string $type): Response
    {
        return $this->response->raw($this->auth->captcha($type))->withHeader("Content-Type", "image/png");
    }


    /**
     * 登录
     * @return Response
     * @throws RuntimeException
     * @throws \ReflectionException
     */
    #[Interceptor(class: [PostDecrypt::class, Admin::class], type: Interceptor::API)]
    #[Validator([
        [\App\Validator\Store\Auth::class, ["loginUsername", "loginPassword", "captcha"]]
    ])]
    public function login(): Response
    {
        $login = $this->auth->login($this->request->post("username"), $this->request->post("password"), $this->request->post("captcha"));
        Plugin::inst()->setStoreUser($login->id, $login->key, "main");
        return $this->json();
    }


    /**
     * 注册
     * @return Response
     * @throws RuntimeException
     * @throws \ReflectionException
     */
    #[Interceptor(class: [PostDecrypt::class, Admin::class], type: Interceptor::API)]
    #[Validator([
        [\App\Validator\Store\Auth::class, ["registerUsername", "registerPassword", "code", "email", "captcha"]]
    ])]
    public function register(): Response
    {
        $login = $this->auth->register($this->request->post("username"), $this->request->post("password"), $this->request->post("email"), $this->request->post("code"), $this->request->post("captcha"));
        Plugin::inst()->setStoreUser($login->id, $login->key, "main");
        return $this->json();
    }

    /**
     * 重置密码
     * @return Response
     * @throws RuntimeException
     * @throws \ReflectionException
     */
    #[Interceptor(class: [PostDecrypt::class, Admin::class], type: Interceptor::API)]
    #[Validator([
        [\App\Validator\Store\Auth::class, ["email", "registerPassword", "code", "captcha"]]
    ])]
    public function reset(): Response
    {
        $login = $this->auth->reset($this->request->post("email"), $this->request->post("password"), $this->request->post("code"), $this->request->post("captcha"));
        Plugin::inst()->setStoreUser($login->id, $login->key, "main");
        return $this->json();
    }


    /**
     * 发送邮件
     * @return Response
     * @throws RuntimeException
     */
    #[Interceptor(class: [PostDecrypt::class, Admin::class], type: Interceptor::API)]
    #[Validator([
        [\App\Validator\Store\Auth::class, ["sendEmail", "type", "captcha"]]
    ])]
    public function sendEmail(): Response
    {
        $this->auth->sendEmail(type: $this->request->post("type"), email: $this->request->post("email"), captcha: $this->request->post("captcha"));
        return $this->json();
    }
}