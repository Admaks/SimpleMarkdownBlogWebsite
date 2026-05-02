<?php
require_once "../include/utils.php";
global $PROJECT_ROOT_DIR;
require_once $PROJECT_ROOT_DIR . '/include/class/Account.php';

php_page_header();

$from = '/index.php';
if (isset($_REQUEST['from'])) {
    $from = $_REQUEST['from'];
}

$account = Account::from_environment();
if (isset($account)) {
    header("location: $from");
    exit;
}

$active_form = 'login'; // 默认显示登录表单

if (isset($_REQUEST['register'])) {
    $active_form = 'register';
}

?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $active_form === 'login' ? "登录" : "注册" ?></title>
    <?php include '../component/scripts.php'; ?>

    <style>
        .auth-container {
            width: 20vw;
            max-width: 450px;
            background-color: rgba(255, 255, 255, 0.60); /* 提高不透明度确保内容可见 */
            backdrop-filter: blur(8px); /* 背景模糊效果 */
            -webkit-backdrop-filter: blur(8px); /* 兼容 Safari */
            padding: 35px 40px;
            border-radius: 12px; /* 卡片圆角 */
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15); /* 卡片阴影 */
            text-align: center;
            position: relative;
            z-index: 2;
            overflow: visible;
            transition: all 1s cubic-bezier(0.25, 0.8, 0.25, 1); /* 整体过渡效果 */
        }

        .auth-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 36px rgba(0, 0, 0, 0.2);
        }

        /* 页面背景 */
        body {
            position: relative;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
        }

        /* 标题样式 */
        .auth-container h2 {
            color: #2d3748;
            font-size: 26px; /* 增大标题字体 */
            margin: 0 0 20px;
            position: relative;
            font-weight: 600;
            line-height: 1.2;
        }

        /* 标题下分割线 */
        .auth-container h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px; /* 分割线宽度 */
            height: 3px; /* 分割线高度 */
            background-color: #4299e1; /* 分割线颜色 */
            border-radius: 3px;
            transition: all 0.3s ease;
        }

        .auth-container:hover h2::after {
            width: 80px; /*  hover 时分割线变宽 */
        }

        .form-wrapper {
            position: relative;
            width: 100%;
            transition: transform 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .auth-form {
            width: 100%;
            display: none; /* 默认隐藏所有表单 */
        }

        /* 显示当前激活的表单 */
        .auth-form.active {
            display: block;
        }

        .form-group {
            position: relative;
            margin-bottom: 22px;
        }

        .form-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #718096;
            font-size: 18px; /* 增大图标大小 */
            transition: color 0.3s ease;
        }

        .auth-container input[type="text"],
        .auth-container input[type="password"] {
            width: 100%;
            padding: 15px 15px 15px 45px; /* 增大输入框内边距 */
            border: 1px solid #dee2e6;
            border-radius: 8px; /* 输入框圆角 */
            box-sizing: border-box;
            font-size: 16px; /* 增大输入框字体 */
            transition: all 0.3s ease;
            background-color: rgba(255, 255, 255, 0.6);
            color: #2d3748;
        }

        .auth-container input:focus {
            outline: none;
            border-color: #4299e1;
            box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.2);
        }

        .auth-container input:focus + i {
            color: #4299e1; /* 聚焦时图标变色 */
        }

        .auth-container button {
            width: 100%;
            padding: 15px; /* 增大按钮内边距 */
            background-color: #4299e1;
            color: white;
            border: none;
            border-radius: 8px; /* 按钮圆角 */
            font-size: 16px; /* 增大按钮字体 */
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            box-shadow: 0 4px 6px rgba(66, 153, 225, 0.2);
        }

        .auth-container button:hover {
            background-color: #3182ce;
            transform: translateY(-2px);
            box-shadow: 0 6px 8px rgba(66, 153, 225, 0.3);
        }

        .auth-container button:active {
            transform: translateY(0);
            box-shadow: 0 2px 4px rgba(66, 153, 225, 0.2);
        }

        .error-message {
            color: #e53e3e;
            background-color: #fef2f2;
            border: 1px solid #fcc5c5;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
            text-align: left;
            display: none;
            font-size: 14px; /* 错误信息字体大小 */
            animation: fadeIn 0.3s ease;
        }

        .error-message.show {
            display: block;
        }

        .toggle-link {
            margin-top: 25px;
            font-size: 14px; /* 切换链接字体大小 */
            color: #718096;
        }

        .toggle-link a {
            color: #4299e1;
            cursor: pointer;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .toggle-link a:hover {
            color: #3182ce;
            text-decoration: underline;
        }

        /* 记住我选项样式 */
        .remember {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            margin: 15px 0;
            font-size: 14px;
            color: #4a5568;
            user-select: none;
        }

        .remember input {
            margin-right: 8px;
            width: auto;
        }

        /* 动画效果 */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* 确保表单切换时内容正确显示 */
        #login-form.active {
            animation: slideInRight 0.4s ease;
        }

        #register-form.active {
            animation: slideInLeft 0.4s ease;
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }


    </style>
</head>
<body>

<div class="auth-container">
    <h2 id="form-title">用户登录</h2>

    <div class="form-wrapper" id="form-wrapper">
        <!-- 登录表单 -->
        <div id="login-form" class="auth-form <?php echo $active_form === 'login' ? 'active' : ''; ?>">
            <div>
                <div id="login-error" class="error-message">
                </div>

            </div>
            <div class="form-group">
                <i class="fas fa-user"></i>
                <input type="text" id="username" placeholder="用户名" required>
            </div>
            <div class="form-group">
                <i class="fas fa-lock"></i>
                <input type="password" id="password" placeholder="密码" required>
            </div>

            <!-- 新增：记住我选项 -->
            <div class="remember">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">记住我</label>
            </div>

            <button id="login-button">登录</button>

            <div class="toggle-link">
                还没有账号? <a href="#" id="show-register">立即注册</a>
            </div>
        </div>

        <!-- 注册表单 -->
        <div id="register-form" class="auth-form <?php echo $active_form !== 'login' ? 'active' : ''; ?>">
            <div>
                <div id="register-error" class="error-message">
                </div>
            </div>
            <div class="form-group">
                <i class="fas fa-user-plus"></i>
                <input type="text" id="new-username" placeholder="用户名" required>
            </div>
            <div class="form-group">
                <i class="fas fa-lock"></i>
                <input type="password" id="new-password" placeholder="密码" required>
            </div>
            <div class="form-group">
                <i class="fas fa-lock"></i>
                <input type="password" id="new-password-confirm" placeholder="确认密码" required>
            </div>

            <!-- 新增：邀请码输入框 -->
            <div class="form-group">
                <i class="fas fa-key"></i>
                <input type="text" id="invitation-code" placeholder="邀请码" required>
            </div>

            <button id="register-button">注册</button>

            <div class="toggle-link">
                已有账号? <a href="#" id="show-login">返回登录</a>
            </div>
        </div>
    </div>
</div>

<script>

    function showLoginForm() {
        const $formTitle = $('#form-title');
        const $loginForm = $('#login-form');
        const $registerForm = $('#register-form');
        const $loginError = $('#login-error');
        const $registerError = $('#register-error');

        $formTitle.text('用户登录');
        $registerError.removeClass('show');

        // 切换表单显示状态
        $registerForm.removeClass('active');
        $loginForm.addClass('active');

        // 重置表单内容
        // $loginForm[0].reset();
    }

    function showRegisterForm() {
        const $formTitle = $('#form-title');
        const $loginForm = $('#login-form');
        const $registerForm = $('#register-form');
        const $loginError = $('#login-error');
        const $registerError = $('#register-error');

        $formTitle.text('用户注册');
        $loginError.removeClass('show');

        // 切换表单显示状态
        $loginForm.removeClass('active');
        $registerForm.addClass('active');

        // // 重置表单内容
        // $registerForm[0].reset();
    }

    $(document).ready(function () {
        const $formTitle = $('#form-title');
        const $loginForm = $('#login-form');
        const $registerForm = $('#register-form');
        const $loginError = $('#login-error');
        const $registerError = $('#register-error');

        // 初始状态设置
        if ($loginForm.hasClass('active')) {
            $formTitle.text('用户登录');
        } else if ($registerForm.hasClass('active')) {
            $formTitle.text('用户注册');
        }

        $('#show-register').on('click', function (e) {
            e.preventDefault();
            showRegisterForm();
        });

        $('#show-login').on('click', function (e) {
            e.preventDefault();
            showLoginForm();
        });

        $('#register-button').click(function (e) {
            e.preventDefault();

            let val = $('#new-username').val();
            if (!val) {
                $('#register-error').text('请输入用户名').addClass('show');
                return;
            }
            if (val.length < 6) {
                $('#register-error').text('用户名长度需大于5').addClass('show');
                return;
            }
            if (!/^[A-Za-z0-9_]+$/.test(val)) {
                $('#register-error').text('用户名只能包含字母数字和下划线').addClass('show');
                return;
            }

            val = $('#new-password').val();
            if (!val) {
                $('#register-error').text('请输入密码').addClass('show');
                return;
            }
            if (val.length < 8) {
                $('#register-error').text('密码长度需大于等于8').addClass('show');
                return;
            }
            if (!/^[\x21-\x7E]+$/.test(val)) {
                $('#register-error').text('密码只能包含符号数字和字母').addClass('show');
                return;
            }

            if (!$('#new-password-confirm').val()) {
                $('#register-error').text('请确认密码').addClass('show');
                return;
            }
            if ($('#new-password').val() !== $('#new-password-confirm').val()) {
                $('#register-error').text('密码不匹配').addClass('show');
                return;
            }

            // 新增：邀请码验证
            val = $('#invitation-code').val();
            if (!val) {
                $('#register-error').text('请输入邀请码').addClass('show');
                return;
            }
            if (val.length < 10) {
                $('#register-error').text('邀请码长度需大于10').addClass('show');
                return;
            }

            $.post({
                url: "/api/register.php",
                data: JSON.stringify({
                    username: $("#new-username").val(),
                    password: $("#new-password").val(),
                    invitation_code: $("#invitation-code").val() // 新增：发送邀请码
                }),
                contentType: "application/json",
                dataType: "json"
            }).then((res) => {
                if (res.success) {
                    showLoginForm();
                } else {
                    $('#register-error').text(res.message).addClass('show');
                }
            }).fail((res) => {
                $('#register-error').text("网络错误").addClass('show');
            });
        });

        $("#login-button").click(function (e) {
            e.preventDefault();

            let val = $('#username').val();
            console.log(val)
            if (!val) {
                $('#login-error').text('请输入用户名').addClass('show');
                return;
            }
            if (val.length < 6) {
                $('#login-error').text('用户名长度需大于5').addClass('show');
                return;
            }
            if (!/^[A-Za-z0-9_]+$/.test(val)) {
                $('#login-error').text('用户名只能包含字母数字和下划线').addClass('show');
            }


            val = $('#password').val();
            if (!val) {
                $('#login-error').text('请输入密码').addClass('show');
                return;
            }
            if (val.length < 8) {
                $('#login-error').text('密码长度需大于等于8').addClass('show');
                return;
            }
            if (!/^[\x21-\x7E]+$/.test(val)) {
                $('#login-error').text('密码只能包含符号数字和字母').addClass('show');
                return;
            }

            $.post({
                url: "/api/login.php",
                data: JSON.stringify({
                    username: $("#username").val(),
                    password: $("#password").val(),
                    remember: $("#remember").is(":checked") // 新增：发送记住我状态
                }),
                contentType: "application/json",
                dataType: "json"
            }).then((res) => {
                if (res.success) {
                    window.location.href = "<?php echo $from?>";
                } else {
                    $('#login-error').text(res.message).addClass('show');
                }
            }).fail((res) => {
                $('#login-error').text("网络错误").addClass('show');
            });
        });
    });


</script>
</body>
</html>
