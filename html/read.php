<?php
require_once "../include/utils.php";
global $PROJECT_ROOT_DIR;
require_once $PROJECT_ROOT_DIR . '/include/class/Account.php';
require_once $PROJECT_ROOT_DIR . '/include/class/Passage.php';

php_page_header();

//need_login();
$account = Account::from_environment();

if (!isset($account)) {
    forbidden();
}

if (!isset($_GET['pid'])) {
    forbidden();
}

$passage = Passage::from_pid($_GET["pid"]);
$record = Passage::from_pid($_GET["pid"])->visit($account->get_id());

if (!isset($record)) {
    forbidden();
}

$isCollected = $passage->is_stared($account->get_id());

// 格式化时间
$createTime = !empty($record['create_time']) ? date('Y-m-d H:i:s', strtotime($record['create_time'])) : '未知';
$updateTime = !empty($record['update_time']) ? date('Y-m-d H:i:s', strtotime($record['update_time'])) : '未更新';
// 处理公开状态显示
$publicStatus = $record['public'] ? '公开' : '私有';
$publicStatusClass = $record['public'] ? 'text-success' : 'text-secondary';

$author = Account::from_id($record['uid']);
// 获取作者信息
$authorName = $author->get_username();
$authorId = $author->get_id();

// 处理访问量默认值
$visitCount = $record['visit_count'] ?? 0;

?>


<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($record['name'] ?? 'Markdown 预览'); ?></title>

    <script src="https://cdn.jsdelivr.net/gh/highlightjs/cdn-release@11.11.1/build/highlight.min.js"></script>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/gh/highlightjs/cdn-release@11.11.1/build/styles/github.min.css">
    <script src="https://cdn.jsdelivr.net/gh/highlightjs/cdn-release@11.11.1/build/languages/javascript.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/highlightjs/cdn-release@11.11.1/build/languages/php.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/highlightjs/cdn-release@11.11.1/build/languages/python.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/highlightjs/cdn-release@11.11.1/build/languages/xml.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/highlightjs/cdn-release@11.11.1/build/languages/css.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/highlightjs/cdn-release@11.11.1/build/languages/sql.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/highlightjs/cdn-release@11.11.1/build/languages/java.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/highlightjs/cdn-release@11.11.1/build/languages/typescript.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/highlightjs/cdn-release@11.11.1/build/languages/cpp.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/highlightjs/cdn-release@11.11.1/build/languages/go.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/highlightjs/cdn-release@11.11.1/build/languages/bash.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/highlightjs/cdn-release@11.11.1/build/languages/json.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/highlightjs/cdn-release@11.11.1/build/languages/markdown.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/highlightjs/cdn-release@11.11.1/build/languages/ruby.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/highlightjs/cdn-release@11.11.1/build/languages/csharp.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/highlightjs/cdn-release@11.11.1/build/languages/swift.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/highlightjs/cdn-release@11.11.1/build/languages/rust.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/marked/lib/marked.umd.js"></script>


    <?php include '../component/scripts.php' ?>
    <link href="/css/markdown.css" rel="stylesheet">
    <style>
        /* 收藏按钮样式 */
        #favoriteBtn {
            padding: 4px 12px;
            transition: all 0.2s ease;
            border-radius: 6px;
        }

        #favoriteBtn:hover {
            transform: translateY(-2px);
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        #favoriteBtn:disabled {
            opacity: 0.7;
            transform: none;
            box-shadow: none;
        }

        /* 提示框位置调整 */
        .toast-container {
            top: 20px !important;
        }

        .passage-info {
            background-color: #f8fafc;
            border-radius: 8px;
            padding: 18px 24px;
            margin-bottom: 30px;
            border: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column; /* 纵向排列两行 */
            gap: 12px; /* 两行之间的间距 */
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: #4a5568;
        }

        .info-item i {
            color: #4299e1;
            font-size: 16px;
            width: 20px;
            text-align: center;
        }

        .info-item .label {
            font-weight: 600;
            color: #2d3748;
            margin-right: 4px;
        }

        .info-item .value {
            color: #4a5568;
        }

        .info-row {
            display: flex;
            flex-wrap: wrap;
            gap: 15px 25px;
            align-items: center;
        }

        /* 基本信息行 */
        .basic-row {
            padding-bottom: 8px;
            border-bottom: 1px dashed #e2e8f0;
        }

        /* 时间信息行 */
        .time-row {
            padding-top: 8px;
        }

        @media (max-width: 768px) {
            .passage-info {
                padding: 15px 20px;
                gap: 12px 20px;
            }

            .markdown-header h2 {
                font-size: 28px;
            }

            .info-row {
                gap: 12px 20px;
            }

            .basic-row {
                padding-bottom: 5px;
            }

            .time-row {
                padding-top: 5px;
            }

            #favoriteBtn {
                width: 100%;
                margin-top: 5px;
            }
        }
    </style>
</head>
<body>
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;">
    <div id="favoriteToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header">
            <i class="fa fa-info-circle me-2 text-primary"></i>
            <strong class="me-auto">操作提示</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body" id="toastMessage">
        </div>
    </div>
</div>

<?php include $PROJECT_ROOT_DIR . '/component/navigator.php' ?>
<div class="card-container">
    <div class="common-section">
        <div class="markdown-header">
            <h1 class="underline-title"><?php echo htmlspecialchars($record['name'] ?? '无标题文章'); ?></h1>
        </div>

        <div class="passage-info">
            <!-- 第一行：基本信息（作者、文章ID、状态、访问量、收藏按钮） -->
            <div class="info-row basic-row">
                <div class="info-item" onclick="location.assign('/personal.php?uid=<?php echo $authorId; ?>')"
                     style="cursor: pointer;">
                    <i class="fa fa-user"></i>
                    <span class="label">作者：</span>
                    <span class="value"><?php echo htmlspecialchars($authorName); ?></span>
                    <span class="value">(ID: <?php echo $authorId; ?>)</span>
                </div>
                <div class="info-item">
                    <i class="fa fa-file-alt"></i>
                    <span class="label">文章ID：</span>
                    <span class="value"><?php echo $record['pid']; ?></span>
                </div>
                <div class="info-item">
                    <i class="fa fa-eye"></i>
                    <span class="label">状态：</span>
                    <span class="value <?php echo $publicStatusClass; ?>"><?php echo $publicStatus; ?></span>
                </div>
                <div class="info-item">
                    <i class="fa fa-line-chart"></i>
                    <span class="label">访问量：</span>
                    <span class="value"><?php echo $visitCount; ?></span>
                </div>
                <div class="info-item">
                    <button id="favoriteBtn"
                            class="btn btn-sm  <?php echo $isCollected ? 'btn-primary' : 'btn-outline-primary'; ?>"
                            data-pid="<?php echo $record["pid"]; ?>"
                            data-collected="<?php echo $isCollected ? 1 : 0; ?>">
                        <i class="fa <?php echo $isCollected ? 'fa-heart' : 'fa-heart-o'; ?>"></i>
                        <span><?php echo $isCollected ? '已收藏' : '收藏'; ?></span>
                    </button>
                </div>
            </div>

            <div class="info-row time-row">
                <div class="info-item">
                    <i class="fa fa-calendar-plus"></i>
                    <span class="label">创建时间：</span>
                    <span class="value"><?php echo $createTime; ?></span>
                </div>
                <div class="info-item">
                    <i class="fa fa-calendar-edit"></i>
                    <span class="label">更新时间：</span>
                    <span class="value"><?php echo $updateTime; ?></span>
                </div>
            </div>
        </div>

        <div class="markdown-content" id="markdownContent">
            <!-- Markdown内容将通过JS渲染到这里 -->
        </div>
    </div>
</div>
<script>
    const markdownContent = <?php
        echo json_encode(
            $record['content'],
            JSON_UNESCAPED_SLASHES
            | JSON_UNESCAPED_UNICODE
            | JSON_UNESCAPED_LINE_TERMINATORS
        );?>;

    // 页面加载完成后执行
    $(document).ready(function () {
        // 初始渲染Markdown
        renderMarkdown();

        // 添加载入动画效果
        $('.markdown-container').css({
            'opacity': '0',
            'marginTop': '20px'
        }).animate({
            opacity: 1,
            marginTop: '40px' // 恢复原间距
        }, 800);

        //收藏按钮点击事件
        initFavoriteButton();
    });

    // 渲染Markdown内容
    function renderMarkdown() {
        if (!markdownContent) {
            $('#markdownContent').html('<div style="text-align:center; color:#718096; padding:20px;">暂无Markdown内容</div>');
            return;
        }

        marked.setOptions({
            gfm: true,                // 必须：开启GitHub风格Markdown
            breaks: true,             // 支持换行
            mangle: false,            // 禁止混淆链接
            headerIds: false,         // 关闭自动生成标题ID
        });

        const html = marked.parse(markdownContent);
        $('#markdownContent').html(html);

        hljs.highlightAll();
    }

    // 收藏功能初始化
    function initFavoriteButton() {
        const $favoriteBtn = $('#favoriteBtn');

        $favoriteBtn.click(function () {
            const $btn = $(this);
            // const pid = $btn.data('pid');
            const isCollected = $btn.data('collected') === 1;
            const action = isCollected ? 'unstar' : 'star';

            // 禁用按钮防止重复点击
            $btn.prop('disabled', true);
            $btn.html(`<i class="fa fa-spinner fa-spin"></i> 处理中...`);

            // 发送AJAX请求到收藏接口
            $.ajax({
                url: `/api/passage/star.php?pid=<?= $record["pid"] ?>&action=${action}`, // 后端接口地址
                type: 'GET',
                dataType: 'json',
                success: function (res) {
                    if (res.success) {
                        // 操作成功 - 切换按钮状态
                        if (action === 'star') {
                            $btn.data('collected', 1);
                            $btn.removeClass('btn-outline-primary').addClass('btn-primary');
                            $btn.html(`<i class="fa fa-heart"></i> 已收藏`);
                            showToast('收藏成功 ✨', 'success');
                        } else {
                            $btn.data('collected', 0);
                            $btn.removeClass('btn-primary').addClass('btn-outline-primary');
                            $btn.html(`<i class="fa fa-heart-o"></i> 收藏`);
                            showToast('取消收藏成功 🗑️', 'success');
                        }
                    } else {
                        // 操作失败
                        showToast(res.msg || '操作失败，请重试', 'error');
                    }
                },
                error: function (xhr, status, error) {
                    // 网络错误
                    showToast('网络异常，请稍后再试', 'error');
                    console.error('收藏接口请求失败：', error);
                },
                complete: function () {
                    // 恢复按钮状态
                    $btn.prop('disabled', false);
                }
            });
        });
    }


    function showToast(message, type) {
        const $toast = $('#favoriteToast');
        const $toastBody = $('#toastMessage');
        const $icon = $toast.find('.toast-header i');

        // 设置提示内容和样式
        $toastBody.text(message);
        if (type === 'success') {
            $icon.removeClass('text-primary text-danger').addClass('text-success');
            $icon.attr('class', 'fa fa-check-circle me-2 text-success');
        } else if (type === 'error') {
            $icon.removeClass('text-primary text-success').addClass('text-danger');
            $icon.attr('class', 'fa fa-exclamation-circle me-2 text-danger');
        }

        // 显示Toast提示
        const toast = new bootstrap.Toast($toast[0], {
            delay: 3000 // 3秒后自动关闭
        });
        toast.show();
    }
</script>
</body>
</html>
