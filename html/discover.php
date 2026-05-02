<?php
require_once './../include/utils.php';
global $PROJECT_ROOT_DIR;
require_once $PROJECT_ROOT_DIR . '/include/class/Passage.php';

php_page_header();

$login_account = need_login();


$passages_reco = Passage::chaos_reco();
$passages = [];
foreach ($passages_reco as $row) {
    // 内容过长时截断（保留预览）
    $row['content_short'] = mb_strlen($row['content']) > 100
        ? mb_substr($row['content'], 0, 100) . '...'
        : $row['content'];

    $passages[] = $row;
}

?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>发现</title>

    <?php include '../component/scripts.php' ?>
    <link href="/css/passage.css" rel="stylesheet">

</head>
<body>

<?php include $PROJECT_ROOT_DIR . '/component/navigator.php' ?>

<div class="card-container">
    <!-- 文章列表卡片 -->
    <div class="common-section">
        <!--        <div class="passages-header">-->
        <h2 class="section-title"><i class="fas fa-file-alt"></i> 推荐的文章</h2>
        <!--        </div>-->

        <?php if (empty($passages)): ?>
            <div class="empty-passages">
                <i class="far fa-folder-open"></i>
                <h3>暂无文章</h3>
            </div>
        <?php else: ?>
            <div class="passages-list">
                <?php foreach ($passages as $passage): ?>
                    <div class="passage-item" data-pid="<?php echo $passage['pid']; ?>">
                        <div class="passage-item-header">
                            <h3 class="passage-item-title"><?php echo htmlspecialchars($passage['name']); ?></h3>
                        </div>
                        <p class="passage-item-content"><?php echo htmlspecialchars($passage['content_short']); ?></p>
                        <div class="passage-item-meta">
                            <span><i class="far fa-clock"></i> <?php echo date('Y-m-d', strtotime($passage['update_time'])); ?></span>
                            <span><i class="fa-solid fa-user"></i> <?php echo $passage['author'] ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

</div>


<script>
    // 页面加载动画
    $(document).ready(function () {
        // 初始加载动画
        $('.card-container > div').css({
            'opacity': '0',
            'marginTop': '20px'
        }).each(function (index) {
            $(this).delay(index * 200).animate({
                opacity: 1,
                marginTop: '0'
            }, 800);
        });

        // 文章主体点击事件 - 进入阅读页面（排除按钮区域）
        $('.passage-item').click(function (e) {
            // 如果点击的不是按钮区域，才触发阅读跳转
            if (!$(e.target).closest('.passage-actions').length) {
                const pid = $(this).data('pid');
                // alert(`准备进入文章阅读页面，文章ID: ${pid}`);
                window.location.href = `/read.php?pid=${pid}`;
            }
        });
    });
</script>
</body>
</html>
