<?php
require_once './../include/utils.php';
global $PROJECT_ROOT_DIR;
require_once $PROJECT_ROOT_DIR . '/include/class/Passage.php';

php_page_header();

// 控制是否允许编辑用户信息的变量
$allowEditProfile = true; // true表示允许编辑，false表示不允许
// 控制是否显示文章编辑/删除按钮的变量
$allowEditDeletePassage = true; // true显示按钮，false隐藏
// 使用登录的账户
$use_login_account = true;

$login_account = need_login();
$account = $login_account;

if (isset($_GET['uid']) && (int)$_GET["uid"] != $login_account->get_id()) {
    $account_from_id = Account::from_id($_GET['uid']);
    if (!isset($account_from_id)) {
        http_response_code(404);
        exit();
    }

    $account = $account_from_id;
    $allowEditProfile = false;
    $allowEditDeletePassage = false;
    $use_login_account = false;
}

$passages = Passage::from_uid($account->get_id(), function ($row) use ($use_login_account) {
    if (!$use_login_account && !$row["public"]) {
        return null;
    }

    // 内容过长时截断（保留预览）
    $row['content_short'] = mb_strlen($row['content']) > 100
        ? mb_substr($row['content'], 0, 100) . '...'
        : $row['content'];

    return $row;
});

$stared_passages = Passage::from_stared($account->get_id(), function ($row) use ($use_login_account) {
    // 内容过长时截断（保留预览）
    $row['content_short'] = mb_strlen($row['content']) > 100
        ? mb_substr($row['content'], 0, 100) . '...'
        : $row['content'];

    return $row;
});

// 计算文章总数（用于分页判断）
$passageCount = count($passages);
$staredPassageCount = count($stared_passages);
$itemsPerPage = 10; // 每页显示10条
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $account->get_username() ?>的个人空间</title>

    <?php include '../component/scripts.php' ?>
    <link href="/css/passage.css" rel="stylesheet">
    <style>
        /* 用户信息卡片 */
        .user-card {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .user-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background-color: #e3f2fd;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: #4299e1;
            flex-shrink: 0;
        }

        .user-info {
            flex-grow: 1;
        }

        .user-info h2 {
            color: #2d3748;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .user-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 15px;
        }

        .user-meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #4a5568;
        }

        .user-meta-item i {
            color: #4299e1;
        }

        .user-actions {
            display: flex;
            gap: 10px;
        }


        /* 删除确认弹窗样式 */
        .delete-confirm-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1010;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .delete-confirm-modal.active {
            opacity: 1;
            visibility: visible;
        }

        .delete-confirm-content {
            background-color: white;
            border-radius: 12px;
            width: 100%;
            max-width: 400px;
            padding: 25px;
            transform: translateY(-20px);
            transition: all 0.3s ease;
        }

        .delete-confirm-modal.active .delete-confirm-content {
            transform: translateY(0);
        }

        .delete-confirm-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            gap: 10px;
        }

        .delete-confirm-header i {
            color: #e53e3e;
            font-size: 24px;
        }

        .delete-confirm-header h3 {
            margin: 0;
            color: #2d3748;
            font-size: 18px;
        }

        .delete-confirm-message {
            color: #4a5568;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .delete-confirm-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        /* 分页样式 */
        .pagination-container {
            /*display: flex;*/
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin-top: 25px;
            flex-wrap: wrap;
            display: none; /* 初始隐藏分页控件 */
        }

        .pagination-btn {
            padding: 8px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background-color: white;
            color: #4a5568;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 14px;
        }

        .pagination-btn:hover {
            background-color: #f7fafc;
            border-color: #4299e1;
        }

        .pagination-btn.active {
            background-color: #4299e1;
            color: white;
            border-color: #4299e1;
        }

        .pagination-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            background-color: white;
            border-color: #e2e8f0;
        }

        /* 响应式调整 */
        @media (max-width: 768px) {
            .user-card {
                flex-direction: column;
                text-align: center;
                padding: 25px 20px;
            }

            .user-meta {
                justify-content: center;
            }

            .user-actions {
                justify-content: center;
            }

            .pagination-container {
                padding: 0 10px;
            }
        }
    </style>
</head>
<body>

<?php include $PROJECT_ROOT_DIR . '/component/navigator.php' ?>

<div class="card-container">
    <!-- 用户信息卡片 -->
    <div class="user-card basic-card">
        <div class="user-avatar">
            <i class="fas fa-user"></i>
        </div>
        <div class="user-info">
            <h2><?php echo htmlspecialchars($account->get_username()); ?></h2>
            <div class="user-meta">
                <div class="user-meta-item">
                    <i class="fas fa-id-card"></i>
                    <span>ID: <?php echo htmlspecialchars($account->get_id()); ?></span>
                </div>
                <div class="user-meta-item">
                    <i class="fas fa-file-alt"></i>
                    <span>文章数量: <?php echo $passageCount; ?></span>
                </div>
                <div class="user-meta-item">
                    <i class="fas fa-star"></i>
                    <span>收藏数量: <?php echo $staredPassageCount; ?></span>
                </div>
                <div class="user-meta-item">
                    <i class="fa-solid fa-heart"></i>
                    <span>被收藏数量: <?php echo Passage::count_stars_statics($account->get_id()); ?></span>
                </div>
                <div class="user-meta-item">
                    <i class="fa-solid fa-eye"></i>
                    <span>被浏览数量: <?php echo Passage::count_visits_statics($account->get_id()); ?></span>
                </div>
            </div>
            <div class="user-actions">
                <a href="edit.php" class="action-button">
                    <i class="fas fa-plus"></i> 上传新文章
                </a>
                <?php if ($allowEditProfile): ?>
                    <a class="action-button secondary" href="/account.php">
                        <i class="fas fa-edit"></i> 设置
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- 文章列表卡片 -->
    <div class="passages-card common-section">
        <h2 class="section-title"><i
                    class="fas fa-file-alt"></i> <?php echo $use_login_account ? "我" : $account->get_username(); ?>的文章
        </h2>

        <?php if (empty($passages)): ?>
            <div class="empty-passages">
                <i class="far fa-folder-open"></i>
                <h3>暂无文章</h3>
                <p>您还没有上传任何文章</p>
            </div>
        <?php else: ?>
            <div class="passages-list" id="mainPassagesList">
                <?php foreach ($passages as $passage): ?>
                    <!-- 服务端初始隐藏所有文章项 -->
                    <div class="passage-item" data-pid="<?php echo $passage['pid']; ?>" style="display: none;">
                        <div class="passage-item-header">
                            <h3 class="passage-item-title"><?php echo htmlspecialchars($passage['name']); ?></h3>
                            <div class="passage-item-badges">
                                <span class="public-badge <?php echo $passage['public'] ? 'public' : 'private'; ?>">
                                    <?php if ($passage['public']): ?>
                                        <i class="fas fa-globe"></i> 公开
                                    <?php else: ?>
                                        <i class="fas fa-lock"></i> 私有
                                    <?php endif; ?>
                                </span>
                                <?php if ($allowEditDeletePassage): ?>
                                    <div class="passage-actions">
                                        <button class="passage-btn edit" data-pid="<?php echo $passage['pid']; ?>">
                                            <i class="fas fa-pen"></i> 编辑
                                        </button>
                                        <button class="passage-btn delete" data-pid="<?php echo $passage['pid']; ?>">
                                            <i class="fas fa-trash"></i> 删除
                                        </button>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <p class="passage-item-content"><?php echo htmlspecialchars($passage['content_short']); ?></p>
                        <div class="passage-item-meta">
                            <span><i class="far fa-clock"></i> <?php echo date('Y-m-d', strtotime($passage['update_time'])); ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <!-- 文章列表分页容器（初始隐藏） -->
            <div class="pagination-container" id="passagesPagination"></div>
        <?php endif; ?>
    </div>

    <!-- 收藏文章列表卡片 -->
    <div class="passages-card common-section">
        <h2 class="section-title"><i
                    class="fas fa-star"></i> <?php echo $use_login_account ? "我" : $account->get_username(); ?>收藏的文章
        </h2>

        <?php if (empty($stared_passages)): ?>
            <div class="empty-passages">
                <i class="far fa-star"></i>
                <h3>暂无收藏</h3>
                <p>您还没有收藏任何文章</p>
            </div>
        <?php else: ?>
            <div class="passages-list" id="staredPassagesList">
                <?php foreach ($stared_passages as $passage): ?>
                    <!-- 服务端初始隐藏所有收藏项 -->
                    <div class="passage-item" data-pid="<?php echo $passage['pid']; ?>" style="display: none;">
                        <div class="passage-item-header">
                            <h3 class="passage-item-title"><?php echo htmlspecialchars($passage['name']); ?></h3>
                            <div class="passage-item-badges">
                                <span class="public-badge <?php echo $passage['public'] ? 'public' : 'private'; ?>">
                                    <?php if ($passage['public']): ?>
                                        <i class="fas fa-globe"></i> 公开
                                    <?php else: ?>
                                        <i class="fas fa-lock"></i> 私有
                                    <?php endif; ?>
                                </span>
                            </div>
                        </div>
                        <p class="passage-item-content"><?php echo htmlspecialchars($passage['content_short']); ?></p>
                        <div class="passage-item-meta">
                            <span><i class="far fa-clock"></i> <?php echo date('Y-m-d', strtotime($passage['update_time'])); ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <!-- 收藏列表分页容器（初始隐藏） -->
            <div class="pagination-container" id="staredPassagesPagination"></div>
        <?php endif; ?>
    </div>
</div>

<!-- 删除确认弹窗 -->
<div class="delete-confirm-modal" id="deleteConfirmModal">
    <div class="delete-confirm-content">
        <div class="delete-confirm-header">
            <i class="fas fa-exclamation-circle"></i>
            <h3>确认删除</h3>
        </div>
        <div class="delete-confirm-message">
            确定要删除文章"<span id="deletePassageTitle"></span>"吗？此操作不可撤销。
        </div>
        <div class="delete-confirm-footer">
            <button class="action-button secondary" id="cancelDelete">取消</button>
            <button class="action-button" id="confirmDelete">确认删除</button>
        </div>
    </div>
</div>

<script>
    // jQuery风格通用分页初始化函数
    function initPagination(listContainerId, paginationContainerId, itemsPerPage = 10) {
        const $listContainer = $(`#${listContainerId}`);
        const $paginationContainer = $(`#${paginationContainerId}`);

        // 容器不存在或无数据时直接返回
        if (!$listContainer.length || !$paginationContainer.length || $listContainer.find('.passage-item').length === 0) {
            $paginationContainer.hide();
            return;
        }

        const $items = $listContainer.find('.passage-item');
        const totalItems = $items.length;
        const totalPages = Math.ceil(totalItems / itemsPerPage);
        let currentPage = 1;

        // 仅当总条数超过每页条数时显示分页
        if (totalItems <= itemsPerPage) {
            $items.show(); // 显示所有项
            $paginationContainer.hide(); // 隐藏分页控件
            return;
        }

        // 显示分页控件
        $paginationContainer.css('display', 'flex');

        // 渲染指定页码的内容
        function renderPage(page) {
            const startIndex = (page - 1) * itemsPerPage;
            const endIndex = Math.min(startIndex + itemsPerPage, totalItems);

            // 隐藏所有项，再显示当前页项（性能优化）
            $items.hide();
            $items.slice(startIndex, endIndex).show();

            renderPaginationButtons();
        }

        // 渲染分页按钮（jQuery风格）
        function renderPaginationButtons() {
            $paginationContainer.empty();

            // 上一页按钮
            const $prevBtn = $('<button>').addClass('pagination-btn').text('上一页');
            $prevBtn.prop('disabled', currentPage === 1);
            $prevBtn.click(function () {
                if (currentPage > 1) {
                    currentPage--;
                    renderPage(currentPage);
                }
            });
            $paginationContainer.append($prevBtn);

            // 页码按钮（优化显示：最多显示5个页码）
            const startPage = Math.max(1, currentPage - 2);
            const endPage = Math.min(totalPages, currentPage + 2);

            // 显示第一页（非起始页时）
            if (startPage > 1) {
                $paginationContainer.append(createPageButton(1));
                if (startPage > 2) {
                    $paginationContainer.append($('<span>').text('...').css('margin', '0 4px'));
                }
            }

            // 显示中间页码
            for (let i = startPage; i <= endPage; i++) {
                $paginationContainer.append(createPageButton(i));
            }

            // 显示最后一页（非结束页时）
            if (endPage < totalPages) {
                if (endPage < totalPages - 1) {
                    $paginationContainer.append($('<span>').text('...').css('margin', '0 4px'));
                }
                $paginationContainer.append(createPageButton(totalPages));
            }

            // 下一页按钮
            const $nextBtn = $('<button>').addClass('pagination-btn').text('下一页');
            $nextBtn.prop('disabled', currentPage === totalPages);
            $nextBtn.click(function () {
                if (currentPage < totalPages) {
                    currentPage++;
                    renderPage(currentPage);
                }
            });
            $paginationContainer.append($nextBtn);
        }

        // 创建单个页码按钮（jQuery风格）
        function createPageButton(pageNum) {
            const $btn = $('<button>').addClass('pagination-btn').text(pageNum);
            if (pageNum === currentPage) {
                $btn.addClass('active');
            }
            $btn.click(function () {
                currentPage = pageNum;
                renderPage(currentPage);
            });
            return $btn;
        }

        // 初始化第一页
        renderPage(currentPage);
    }

    // 页面加载完成后初始化（jQuery ready）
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

        // 初始化分页（每页10条，仅超过10条时显示分页）
        initPagination('mainPassagesList', 'passagesPagination', 10);
        initPagination('staredPassagesList', 'staredPassagesPagination', 10);

        // 文章主体点击事件 - 进入阅读页面（排除按钮区域）
        $('.passage-item').click(function (e) {
            if (!$(e.target).closest('.passage-actions').length) {
                const pid = $(this).data('pid');
                window.location.href = `/read.php?pid=${pid}`;
            }
        });

        <?php if ($allowEditDeletePassage): ?>
        // 文章编辑按钮点击事件
        $('.passage-btn.edit').click(function (e) {
            e.stopPropagation();
            const pid = $(this).data('pid');
            window.location.href = `/edit.php?pid=${pid}`;
        });

        // 删除确认弹窗控制
        const $deleteModal = $('#deleteConfirmModal');
        let currentDeletePid = null;
        let $currentPassageItem = null;

        // 文章删除按钮点击事件
        $('.passage-btn.delete').click(function (e) {
            e.stopPropagation();
            currentDeletePid = $(this).data('pid');
            $currentPassageItem = $(this).closest('.passage-item');
            const passageTitle = $currentPassageItem.find('.passage-item-title').text();

            $('#deletePassageTitle').text(passageTitle);
            $deleteModal.addClass('active');
        });

        // 取消删除
        $('#cancelDelete').click(function () {
            $deleteModal.removeClass('active');
            currentDeletePid = null;
            $currentPassageItem = null;
        });

        // 点击弹窗外部关闭
        $deleteModal.click(function (e) {
            if (e.target === this) {
                $deleteModal.removeClass('active');
                currentDeletePid = null;
                $currentPassageItem = null;
            }
        });

        // 确认删除
        $('#confirmDelete').click(function () {
            console.log('confirm');
            if (currentDeletePid && $currentPassageItem) {
                $.get({
                    url: `/api/passage/delete.php?pid=${currentDeletePid}`,
                    dataType: 'json',
                }).then(function (data) {
                    if (data.success) {
                        // 删除动画
                        $currentPassageItem.animate({
                            opacity: 0,
                            height: 0,
                            marginBottom: 0,
                            padding: 0
                        }, 300, function () {
                            $(this).remove();
                            // 更新文章数量统计
                            const passageCount = $('.passages-list:first .passage-item').length;
                            $('.user-meta-item:contains("文章数量")').html(`<i class="fas fa-file-alt"></i><span>文章数量: ${passageCount}</span>`);

                            // 无文章时显示空状态
                            if (passageCount === 0) {
                                $('#mainPassagesList').replaceWith(`
                                    <div class="empty-passages">
                                        <i class="far fa-folder-open"></i>
                                        <h3>暂无文章</h3>
                                        <p>您还没有上传任何文章</p>
                                    </div>
                                `);
                                $('#passagesPagination').hide();
                            } else {
                                // 重新初始化分页
                                initPagination('mainPassagesList', 'passagesPagination', 10);
                            }
                        });

                        $deleteModal.removeClass('active');
                        currentDeletePid = null;
                        $currentPassageItem = null;
                    } else {
                        alert(`文章ID ${currentDeletePid} 删除失败`);
                    }
                }).fail(function () {
                    alert('网络错误，删除失败');
                });
            }
        });
        <?php endif; ?>
    });
</script>
</body>
</html>
