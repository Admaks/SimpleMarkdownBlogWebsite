<?php
require_once "../include/utils.php";
global $PROJECT_ROOT_DIR;
php_page_header();
need_login();

require_once $PROJECT_ROOT_DIR . '/include/class/Passage.php';

$recommendation = Passage::chaos_reco();

?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Markdown博客平台 - 简洁高效的写作体验</title>

    <?php include $PROJECT_ROOT_DIR . '/component/scripts.php' ?>
    <style>
        /* 英雄区域 */
        .hero-section {
            background: linear-gradient(135deg, #4299e1 0%, #3182ce 100%);
            color: white;
            padding: 60px 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: 2.5rem;
            margin-bottom: 20px;
            font-weight: 700;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto 30px;
            opacity: 0.9;
        }

        .hero-cta {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 24px;
            background-color: white;
            color: #4299e1;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .hero-cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
            color: #3182ce;
        }

        /* 滚动文字链接 */
        .scroll-links {
            padding: 20px;
            overflow: hidden;
            position: relative;
            margin-bottom: 0;
        }

        .scroll-links:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 36px rgba(0, 0, 0, 0.2);
        }

        .scroll-container {
            white-space: nowrap;
            animation: scrollText 35s linear infinite;
            padding: 10px 0;
        }

        .scroll-container:hover {
            animation-play-state: paused;
        }

        .scroll-link {
            display: inline-block;
            margin: 0 25px;
            color: #4299e1;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 5px 10px;
            border-radius: 6px;
        }

        .scroll-link:hover {
            color: #3182ce;
            background-color: rgba(66, 153, 225, 0.1);
            transform: scale(1.05);
        }

        .scroll-link i {
            margin-right: 5px;
        }

        /* 特性介绍区域 */
        .features-section {
            margin: 0 0;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .feature-card {
            background-color: rgba(255, 255, 255, 0.90);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
            padding: 30px;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }

        .feature-icon {
            font-size: 36px;
            color: #4299e1;
            margin-bottom: 20px;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background-color: rgba(66, 153, 225, 0.1);
        }

        .feature-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 15px;
        }

        .feature-desc {
            color: #4a5568;
            margin-bottom: 20px;
            flex-grow: 1;
        }

        .feature-link {
            color: #4299e1;
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.3s ease;
        }

        .feature-link:hover {
            color: #3182ce;
        }

        /* 轮播图样式 */
        .timeline-section {
        }


        /* 轮播图专属样式 */
        .carousel {
            margin-top: 20px;
        }

        .carousel-content {
            padding: 20px;
            background-color: #f8fafc;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .carousel-item {
            transition: transform 0.6s ease-in-out;
        }

        .feature-list {
            list-style: none;
            padding: 0;
            margin-top: 15px;
        }

        .feature-list li {
            margin-bottom: 8px;
            color: #4a5568;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .carousel-indicators button {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background-color: #4299e1;
            opacity: 0.5;
        }

        .carousel-indicators button.active {
            opacity: 1;
        }

        .carousel-control-prev,
        .carousel-control-next {
            width: 5%;
        }

        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            background-color: rgba(66, 153, 225, 0.5);
            border-radius: 50%;
            padding: 15px;
        }

        /* 按钮区域 */
        .buttons-section {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }

        .buttons-section:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 36px rgba(0, 0, 0, 0.2);
        }

        /* 表格区域 */
        .table-section {
        }


        .data-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 8px;
            overflow: hidden;
        }

        .data-table th,
        .data-table td {
            padding: 14px 18px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        .data-table th {
            background-color: #f8fafc;
            font-weight: 600;
            color: #2d3748;
            position: sticky;
            top: 0;
        }

        .data-table tr:last-child td {
            border-bottom: none;
        }

        .data-table tr:hover td {
            background-color: #f7fafc;
        }

        .table-icon {
            color: #4299e1;
            margin-right: 8px;
        }

        /* 统计卡片 */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 0;
        }

        .stat-card {
            background-color: rgba(255, 255, 255, 0.90);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
            padding: 25px;
            transition: all 0.3s ease;
            text-align: center;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 36px rgba(0, 0, 0, 0.2);
        }

        .stat-icon {
            font-size: 32px;
            color: #4299e1;
            margin-bottom: 15px;
        }

        .stat-value {
            font-size: 2.2rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #4a5568;
            font-size: 0.9rem;
        }


        /* 动画效果 */
        @keyframes scrollText {
            0% {
                transform: translateX(100%);
            }
            100% {
                transform: translateX(-100%);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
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

        .fade-in {
            animation: fadeIn 0.8s ease forwards;
        }

        .delay-1 {
            animation-delay: 0.1s;
        }

        .delay-2 {
            animation-delay: 0.2s;
        }

        .delay-3 {
            animation-delay: 0.3s;
        }

        .delay-4 {
            animation-delay: 0.4s;
        }

        .delay-5 {
            animation-delay: 0.5s;
        }

        /* 响应式设计 */
        @media (max-width: 992px) {
            .hero-title {
                font-size: 2rem;
            }

            .features-grid {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .hero-section {
                padding: 40px 20px;
            }

            .hero-title {
                font-size: 1.8rem;
            }

            /* 轮播图响应式 */
            .carousel-content .row {
                flex-direction: column;
            }

            .carousel-content .col-md-6 {
                margin-bottom: 20px;
            }

            .scroll-link {
                margin: 0 10px;
                font-size: 14px;
            }

            .action-button {
                padding: 10px 20px;
                font-size: 14px;
                width: 100%;
                justify-content: center;
            }

            .table-section {
                padding: 20px;
                overflow-x: auto;
            }

            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 576px) {
            .section-title {
                font-size: 1.5rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .timeline-image {
                height: 150px;
            }

            .carousel-control-prev,
            .carousel-control-next {
                width: 10%;
            }
        }
    </style>
</head>
<body>
<!-- 导航栏 -->
<?php include $PROJECT_ROOT_DIR . '/component/navigator.php' ?>

<!--<div class="container">-->
<div class="card-container">
    <section class="hero-section common-section fade-in">
        <div class="hero-content">
            <h1 class="hero-title">简洁高效的Markdown写作平台</h1>
            <p class="hero-subtitle">专注于内容创作，提供实时预览、云端同步和丰富的导出选项，让您的写作更流畅</p>
            <a href="/edit.php" class="hero-cta">
                <i class="fas fa-pen"></i> 开始写作
            </a>
        </div>
    </section>

    <!-- 滚动文字链接区域 -->
    <div class="scroll-links common-section fade-in delay-1">
        <div class="scroll-container">
            <a href="/edit.php" class="scroll-link"><i class="fas fa-edit"></i> 新建文档</a>
            <a href="/personal.php" class="scroll-link"><i class="fas fa-user"></i> 个人中心</a>
            <a href="#" class="scroll-link"><i class="fas fa-book"></i> 使用指南</a>
            <a href="#" class="scroll-link"><i class="fas fa-question-circle"></i> 帮助中心</a>
            <a href="#" class="scroll-link"><i class="fas fa-sync-alt"></i> 同步设置</a>
            <a href="#" class="scroll-link"><i class="fas fa-cog"></i> 系统设置</a>
            <a href="#" class="scroll-link"><i class="fas fa-star"></i> 收藏文档</a>
            <a href="#" class="scroll-link"><i class="fas fa-history"></i> 编辑历史</a>
            <a href="#" class="scroll-link"><i class="fas fa-trash"></i> 回收站</a>
            <a href="#" class="scroll-link"><i class="fas fa-share-alt"></i> 分享文档</a>
            <!-- 重复链接以实现无缝滚动 -->
            <a href="/edit.php" class="scroll-link"><i class="fas fa-edit"></i> 新建文档</a>
            <a href="/personal.php" class="scroll-link"><i class="fas fa-user"></i> 个人中心</a>
        </div>
    </div>

    <!-- 统计数据 -->
    <section class="stats-grid fade-in delay-2">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-file-alt"></i>
            </div>
            <div class="stat-value"><?= Passage::count_passages_statics() ?></div>
            <div class="stat-label">总文档数</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-value"><?= Account::count_users_statics() ?></div>
            <div class="stat-label">活跃用户</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-cloud-upload-alt"></i>
            </div>
            <div class="stat-value"><?= Passage::count_stars_statics() ?></div>
            <div class="stat-label">总收藏数</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-eye"></i>
            </div>
            <div class="stat-value"><?= Passage::count_visits_statics() ?></div>
            <div class="stat-label">总浏览量</div>
        </div>
    </section>

    <!-- 特性介绍 -->
    <section class="features-section fade-in delay-3">
        <div class="section-header">
            <h2 class="section-title">强大功能，简单操作</h2>
            <p class="section-subtitle">我们提供丰富的功能，让您的Markdown写作体验更加流畅高效</p>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-cloud"></i>
                </div>
                <h3 class="feature-title">云端同步</h3>
                <p class="feature-desc">自动保存并同步到云端，多设备无缝切换，随时随地继续创作。</p>
                <a href="#" class="feature-link">了解更多 <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-code"></i>
                </div>
                <h3 class="feature-title">代码高亮</h3>
                <p class="feature-desc">支持多种编程语言的代码高亮显示，让技术文章更易读。</p>
                <a href="#" class="feature-link">了解更多 <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-share-alt"></i>
                </div>
                <h3 class="feature-title">便捷分享</h3>
                <p class="feature-desc">一键生成分享链接，支持设置访问权限，轻松分享您的作品。</p>
                <a href="#" class="feature-link">了解更多 <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <!-- 功能介绍轮播图区域-->
    <div class="timeline-section common-section fade-in delay-4">
        <h2 class="section-title"><i class="fas fa-star"></i> 核心功能</h2>

        <!-- 轮播图容器 -->
        <div id="featuresCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
            <!-- 指示器 -->
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#featuresCarousel" data-bs-slide-to="0" class="active"
                        aria-current="true" aria-label="实时编辑预览"></button>
                <button type="button" data-bs-target="#featuresCarousel" data-bs-slide-to="1"
                        aria-label="云端同步"></button>
                <button type="button" data-bs-target="#featuresCarousel" data-bs-slide-to="2"
                        aria-label="代码高亮"></button>
                <button type="button" data-bs-target="#featuresCarousel" data-bs-slide-to="3"
                        aria-label="便捷分享"></button>
            </div>

            <!-- 轮播内容 -->
            <div class="carousel-inner">
                <!-- 功能 1：实时编辑预览 -->
                <div class="carousel-item active">
                    <div class="carousel-content">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <img src="https://picsum.photos/seed/editor/600/400" alt="实时编辑预览"
                                     class="timeline-image w-100">
                            </div>
                            <div class="col-md-6">
                                <h3 class="timeline-title">实时编辑预览</h3>
                                <p class="mt-3">
                                    编辑Markdown后查看渲染效果，所见即所得，让排版更精准高效。支持完整的Markdown语法，包括标题、列表、链接、图片等。</p>
                                <ul class="feature-list mt-3">
                                    <!--                                    <li><i class="fas fa-check text-success"></i> 即时渲染，双向同步</li>-->
                                    <li><i class="fas fa-check text-success"></i> 完整Markdown语法支持</li>
                                    <li><i class="fas fa-check text-success"></i> 支持直接上传markdown文件</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 功能 2：云端同步 -->
                <div class="carousel-item">
                    <div class="carousel-content">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <img src="https://picsum.photos/seed/cloud/600/400" alt="云端同步"
                                     class="timeline-image w-100">
                            </div>
                            <div class="col-md-6">
                                <h3 class="timeline-title">云端同步</h3>
                                <p class="mt-3">保存并同步到云端，多设备无缝切换，随时随地继续创作。无需担心数据丢失</p>
                                <ul class="feature-list mt-3">
                                    <li><i class="fas fa-check text-success"></i> 云端同步</li>
                                    <li><i class="fas fa-check text-success"></i> 多设备跨平台访问</li>
                                    <!--                                    <li><i class="fas fa-check text-success"></i> 数据加密安全备份</li>-->
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 功能 3：代码高亮 -->
                <div class="carousel-item">
                    <div class="carousel-content">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <img src="https://picsum.photos/seed/code/600/400" alt="代码高亮"
                                     class="timeline-image w-100">
                            </div>
                            <div class="col-md-6">
                                <h3 class="timeline-title">代码高亮</h3>
                                <p class="mt-3">支持常见种编程语言的代码高亮显示，让技术文章更易读。</p>
                                <ul class="feature-list mt-3">
                                    <li><i class="fas fa-check text-success"></i> 常见编程语言支持</li>
                                    <li><i class="fas fa-check text-success"></i> 代码复制</li>
                                    <!--                                    <li><i class="fas fa-check text-success"></i> 自定义语法高亮样式</li>-->
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 功能 4：便捷分享 -->
                <div class="carousel-item">
                    <div class="carousel-content">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <img src="https://picsum.photos/seed/share/600/400" alt="便捷分享"
                                     class="timeline-image w-100">
                            </div>
                            <div class="col-md-6">
                                <h3 class="timeline-title">便捷分享</h3>
                                <p class="mt-3">一键生成分享链接，支持设置访问权限，轻松分享您的作品。</p>
                                <ul class="feature-list mt-3">
                                    <li><i class="fas fa-check text-success"></i> 精细化权限管理</li>
                                    <!--                                    <li><i class="fas fa-check text-success"></i> PDF/HTML/Word多格式导出</li>-->
                                    <li><i class="fas fa-check text-success"></i> 一键分享链接</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 控制按钮 -->
            <button class="carousel-control-prev" type="button" data-bs-target="#featuresCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">上一个</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#featuresCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">下一个</span>
            </button>
        </div>
    </div>

    <!-- 热门文章表格 -->
    <div class="table-section common-section fade-in delay-5">
        <h2 class="section-title"><i class="fas fa-fire-alt"></i> 热门文章</h2>
        <table class="data-table">
            <thead>
            <tr>
                <th>标题</th>
                <th>作者</th>
                <th>发布日期</th>
                <th>浏览量</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($recommendation as $passage) { ?>
                <tr onclick="window.location.href='/read.php?pid=<?= $passage['pid'] ?>';" style="cursor:pointer;">
                    <td><span><i class="fas fa-file-alt table-icon"></i><?= $passage["name"] ?></span></td>
                    <td><?= $passage["author"] ?></td>
                    <td><?= date('Y-m-d H:i:s', strtotime($passage['create_time'])) ?></td>
                    <td><i class="fas fa-eye table-icon"></i><?= $passage['visit_count'] ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- 按钮区域 -->
    <div class="buttons-section common-section fade-in delay-5">
        <a href="/edit.php" class="action-button">
            <i class="fas fa-pen"></i> 新建文档
        </a>
        <a href="/edit.php" class="action-button secondary">
            <i class="fas fa-cloud-download-alt"></i> 导入文档
        </a>
        <a href="/help.php" class="action-button success">
            <i class="fas fa-book"></i> 查看教程
        </a>
        <a href="/personal.php" class="action-button">
            <i class="fas fa-user-circle"></i> 我的空间
        </a>
    </div>
</div>


<script>
    // 轮播图初始化（确保加载完成）
    document.addEventListener('DOMContentLoaded', function () {
        const carousel = new bootstrap.Carousel('#featuresCarousel', {
            interval: 2500, // 自动轮播间隔5秒
            wrap: true,     // 循环轮播
            pause: 'hover'  // 鼠标悬停暂停
        });
    });
</script>
</body>
</html>
