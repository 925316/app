<?php

use function Pest\Laravel\get;

test('guest guide page renders the redemption journey', function () {
    get('/guide')
        ->assertOk()
        ->assertSeeText('From marketplace key to running app.')
        ->assertSeeText('Register, activate, download.')
        ->assertSeeText('What a valid key looks like.')
        ->assertSeeText('One device at a time, self-service recovery.')
        ->assertSeeText('72-hour cooldown');
});

test('guest help page renders the FAQ sections', function () {
    get('/help')
        ->assertOk()
        ->assertSeeText('Stuck? Fix it yourself in minutes.')
        ->assertSeeText('Why a key is rejected.')
        ->assertSeeText('Switch machines without support.')
        ->assertSeeText('Sign-in and verification problems.')
        ->assertSeeText('How do I move to a new PC?');
});

test('visitor navigation links the three public pages together', function () {
    get('/')
        ->assertOk()
        ->assertSee(route('guide'), false)
        ->assertSee(route('help'), false);

    get('/guide')
        ->assertOk()
        ->assertSee(route('help'), false);

    get('/help')
        ->assertOk()
        ->assertSee(route('guide'), false);
});

test('visitor pages translate core labels to Chinese', function () {
    $cookieName = (string) config('app.locale_cookie_name', 'locale');

    $this->withCookie($cookieName, 'zh_CN')
        ->get('/guide')
        ->assertOk()
        ->assertSeeText('兑换指南')
        ->assertSeeText('三步');

    $this->withCookie($cookieName, 'zh_CN')
        ->get('/help')
        ->assertOk()
        ->assertSeeText('帮助与常见问题');
});

test('guest login page carries redemption copy and visitor nav', function () {
    get('/login')
        ->assertOk()
        ->assertSeeText('Sign in to manage your license')
        ->assertSeeText('Activate keys, bind devices, and download releases after signing in.')
        ->assertSeeText('New to redemption?')
        ->assertSee('data-visitor-nav', false)
        ->assertSee(route('guide'), false)
        ->assertSee('data-page="auth-login"', false)
        ->assertSee('data-auth-form="login"', false);
});

test('guest register page carries redemption copy and visitor nav', function () {
    get('/register')
        ->assertOk()
        ->assertSeeText('Create your account to redeem a key')
        ->assertSeeText('Register, verify your email, then activate the key from your purchase.')
        ->assertSeeText('New to redemption?')
        ->assertSee('data-visitor-nav', false)
        ->assertSee(route('guide'), false)
        ->assertSee('data-page="auth-register"', false)
        ->assertSee('data-auth-form="register"', false);
});

test('auth pages translate redemption copy to Chinese', function () {
    $cookieName = (string) config('app.locale_cookie_name', 'locale');

    $this->withCookie($cookieName, 'zh_CN')
        ->get('/login')
        ->assertOk()
        ->assertSeeText('登录以管理你的授权')
        ->assertSeeText('第一次兑换?');

    $this->withCookie($cookieName, 'zh_CN')
        ->get('/register')
        ->assertOk()
        ->assertSeeText('注册账户以兑换密钥')
        ->assertSeeText('第一次兑换?');
});
