<?php
http_response_code(403);
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 Forbidden</title>
    <?php include_once __DIR__ . '/../component/scripts.php'; ?>
    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #f0f2f5;
            padding: 20px;
            position: relative;
        }

        .forbidden-container {
            width: 100%;
            max-width: 500px;
            background-color: rgba(255, 255, 255, 0.60);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
            text-align: center;
            position: relative;
            z-index: 2;
            transition: all 0.3s ease;
        }

        .forbidden-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 36px rgba(0, 0, 0, 0.2);
        }

        .error-icon {
            font-size: 80px;
            color: #e53e3e;
            margin-bottom: 20px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
            100% {
                transform: scale(1);
            }
        }

        .forbidden-container h1 {
            font-size: 48px;
            color: #2d3748;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .forbidden-container h2 {
            font-size: 24px;
            color: #4a5568;
            margin-bottom: 25px;
            position: relative;
            display: inline-block;
        }

        .forbidden-container h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background-color: #e53e3e;
            border-radius: 3px;
        }

        .forbidden-container p {
            color: #718096;
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .back-button {
            display: inline-block;
            padding: 12px 30px;
            background-color: #4299e1;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(66, 153, 225, 0.2);
        }

        .back-button:hover {
            background-color: #3182ce;
            transform: translateY(-2px);
            box-shadow: 0 6px 8px rgba(66, 153, 225, 0.3);
        }

        .back-button i {
            margin-right: 8px;
        }

        .footer-note {
            position: absolute;
            bottom: 20px;
            left: 0;
            right: 0;
            text-align: center;
            color: #718096;
            font-size: 12px;
            z-index: 2;
        }
    </style>
</head>
<body>

<div class="forbidden-container">
    <div class="error-icon">
        <i class="fas fa-ban"></i>
    </div>
    <h1>403</h1>
    <h2>Forbidden</h2>
    <p>抱歉，您没有访问该页面的权限。<br>请检查您的登录状态或联系管理员获取访问权限。</p>
    <a href="/" class="back-button">
        <i class="fas fa-arrow-left"></i> 返回首页
    </a>
</div>


<script>
    // 添加页面载入动画效果
    $(document).ready(function () {
        $('.forbidden-container').css('opacity', '0').animate({
            opacity: 1,
            marginTop: '0'
        }, 800);
    });
</script>
</body>
</html>
