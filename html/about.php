<?php
require_once "../include/utils.php";
global $PROJECT_ROOT_DIR;
php_page_header();
need_login();
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>关于我们 - Markdown博客平台</title>

    <?php include $PROJECT_ROOT_DIR . '/component/scripts.php' ?>
    <style>
        .info-card {
            background-color: #f8fafc;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
            border: 1px solid #e2e8f0;
        }

        .info-card h3 {
            color: #2d3748;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .info-card p {
            color: #4a5568;
            line-height: 1.8;
            margin-bottom: 15px;
        }

        .tech-list {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 20px;
        }

        .tech-item {
            background-color: white;
            border-radius: 8px;
            padding: 10px 15px;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 8px;
            color: #2d3748;
        }

        .project-features {
            margin-top: 20px;
        }

        .feature-item {
            display: flex;
            gap: 12px;
            margin-bottom: 15px;
        }

        .feature-item i {
            color: #4299e1;
            margin-top: 4px;
        }
    </style>
</head>
<body>
<?php include $PROJECT_ROOT_DIR . '/component/navigator.php' ?>

<div class="card-container">
    <div class="common-section">
        <h3 class="section-title"><i class="fas fa-user"></i> 项目信息</h3>
        <div class="info-card">
            <p><strong>学号：</strong>20231001219</p>
            <p><strong>姓名：</strong>姜竟怡</p>
            <p><strong>项目名称：</strong>Markdown博客平台</p>
            <p><strong>项目类型：</strong>web程序设计作业</p>
        </div>
    </div>

    <div class="common-section">
        <h3 class="section-title"><i class="fas fa-code"></i> 技术栈</h3>
        <p>本项目采用以下技术开发完成：</p>
        <div class="tech-list">
            <div class="tech-item"><i class="fab fa-html5"></i> HTML</div>
            <div class="tech-item"><i class="fab fa-css3-alt"></i> CSS</div>
            <div class="tech-item"><i class="fab fa-js"></i> JavaScript</div>
            <div class="tech-item"><i class="fab fa-php"></i> PHP</div>
            <div class="tech-item"><i class="fab fa-node-js"></i> jQuery</div>
            <div class="tech-item"><i class="fab fa-bootstrap"></i> Bootstrap</div>
            <div class="tech-item"><i class="fas fa-database"></i> MySQL</div>
        </div>
    </div>

    <div class="common-section">
        <h3 class="section-title"><i class="fas fa-star"></i> 项目简介</h3>
        <p>
            本项目是一个专注于Markdown格式的在线写作平台，旨在为用户提供简洁、高效的写作体验。通过本平台，用户可以轻松创建、编辑、预览和管理Markdown文档，并支持云端存储和多设备同步。</p>

        <div class="project-features">
            <h4>主要功能：</h4>
            <div class="feature-item">
                <i class="fas fa-check-circle"></i>
                <div>Markdown写作，简单轻便</div>
            </div>
            <div class="feature-item">
                <i class="fas fa-check-circle"></i>
                <div>云端自动保存，防止内容丢失</div>
            </div>
            <div class="feature-item">
                <i class="fas fa-check-circle"></i>
                <div>支持文章公开/私有设置</div>
            </div>
            <div class="feature-item">
                <i class="fas fa-check-circle"></i>
                <div>代码高亮显示，支持多种编程语言</div>
            </div>
            <div class="feature-item">
                <i class="fas fa-check-circle"></i>
                <div>文章收藏与管理</div>
            </div>
        </div>
    </div>
</div>

<?php include $PROJECT_ROOT_DIR . '/component/foot.php' ?>
</body>
</html>
