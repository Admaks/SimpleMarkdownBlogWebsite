<?php
require_once "../include/utils.php";
global $PROJECT_ROOT_DIR;
require_once $PROJECT_ROOT_DIR . '/include/class/Account.php';

php_page_header();
$account = need_login(); // 确保用户已登录

$invite_capacity = $account->invite_capacity();
$invite_button_text = strval($account->invite_count());
$invite_button_text .= '/';
$invite_button_text .= ($invite_capacity === PHP_INT_MAX) ? "INF" : $invite_capacity;
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>账户管理</title>
    <?php include $PROJECT_ROOT_DIR . '/component/scripts.php'; ?>

    <style>
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #4a5568;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #4299e1;
            box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.2);
        }

        .form-actions {
            margin-top: 30px;
            display: flex;
            gap: 15px;
        }

        .message {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
            display: none;
        }

        .message.success {
            background-color: #f0fff4;
            color: #22543d;
            border: 1px solid #c6f6d5;
            display: block;
        }

        .message.error {
            background-color: #fff5f5;
            color: #c53030;
            border: 1px solid #fed7d7;
            display: block;
        }

        .invitation-code-display {
            background-color: #edf2f7;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
            /*font-family: monospace;*/
            word-break: break-all;
        }


        /* 提示消息美化 */
        .invite-code-message {
            padding: 12px 16px;
            border-radius: 6px;
            margin: 0 0 16px 0;
            font-size: 14px;
            display: none;
        }

        .invite-code-message.success {
            display: block;
            background: #f0f9ff;
            color: #13ce66;
            border: 1px solid #e1f5fe;
        }

        .invite-code-message.error {
            display: block;
            background: #fef0f0;
            color: #f56c6c;
            border: 1px solid #fee2e2;
        }


        .invite-code-table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        }

        .invite-code-table thead {
            background: #f8f9fa;
        }

        .invite-code-table th {
            padding: 12px 16px;
            text-align: left;
            font-size: 14px;
            color: #333;
            font-weight: 600;
            border-bottom: 1px solid #e9ecef;
        }

        .invite-code-table td {
            padding: 12px 16px;
            font-size: 14px;
            color: #666;
            border-bottom: 1px solid #f1f3f5;
        }

        .invite-code-table tbody tr {
            transition: background 0.2s;
        }

        .invite-code-table tbody tr:hover {
            background: #f8f9ff;
        }

        .invite-code-table tbody tr:last-child td {
            border-bottom: none;
        }


        .status-tag {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-unused {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .status-used {
            background: #f5f5f5;
            color: #757575;
        }


        /* 响应式适配（移动端） */
        @media (max-width: 768px) {
            .invite-code-table th,
            .invite-code-table td {
                padding: 10px 8px;
                font-size: 13px;
            }

            .invite-code-section {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
<?php include $PROJECT_ROOT_DIR . '/component/navigator.php'; ?>
<div class="container">
    <div class="card-container">
        <!-- 基本信息修改 -->
        <div class="common-section">
            <h3 class="section-title"><i class="fas fa-user"></i> 基本信息修改</h3>
            <div id="profile-message" class="message"></div>
            <form id="profile-form">
                <div class="form-group">
                    <label for="user-id">用户ID</label>
                    <input type="text" id="user-id" class="form-control"
                           value="<?php echo htmlspecialchars($account->get_id()); ?>" disabled>
                </div>
                <div class="form-group">
                    <label for="username">用户名</label>
                    <input type="text" id="username" class="form-control"
                           value="<?php echo htmlspecialchars($account->get_username()); ?>" required>
                </div>
                <div class="form-actions">
                    <button type="button" class="action-button secondary" id="cancel-profile">取消</button>
                    <button type="submit" class="action-button">保存修改</button>
                    <button type="button" class="action-button danger" id="logout">登出</button>
                </div>
            </form>
        </div>

        <!-- 密码修改 -->
        <div class="common-section">
            <h3 class="section-title"><i class="fas fa-lock"></i> 密码修改</h3>
            <div id="password-message" class="message"></div>
            <form id="password-form">
                <div class="form-group">
                    <label for="current-password">当前密码</label>
                    <input type="password" id="current-password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="new-password">新密码</label>
                    <input type="password" id="new-password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="confirm-password">确认新密码</label>
                    <input type="password" id="confirm-password" class="form-control" required>
                </div>
                <div class="form-actions">
                    <button type="button" class="action-button secondary" id="cancel-password">取消</button>
                    <button type="submit" class="action-button">更新密码</button>
                </div>
            </form>
        </div>

        <!-- 邀请码管理 -->
        <div class="common-section">
            <h2 class="section-title">
                <i class="fa-solid fa-user-group"></i><span style="margin-left: 10px">邀请码管理</span></h2>
            <div id="invite-code-message" class="invite-code-message"></div>

            <!-- 生成按钮 -->
            <div style="margin: 0 0 16px 0;">
                <button type="button" class="action-button" id="btn-generate-code">生成新邀请码
                    <?= $invite_button_text ?>
                </button>
            </div>

            <!-- 邀请码表格 -->
            <table class="invite-code-table">
                <thead>
                <tr>
                    <th>邀请码</th>
                    <th style="width: 120px; text-align: center;">使用状态</th>
                    <th style="width: 100px; text-align: center;">操作</th>
                </tr>
                </thead>
                <tbody id="invite-code-table-body">
                <tr>
                    <td colspan="3" class="table-empty-tip">正在加载邀请码...</td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include $PROJECT_ROOT_DIR . '/component/foot.php'; ?>

<script>
    $(document).ready(function () {
        // 基本信息修改表单处理
        $('#profile-form').submit(function (e) {
            e.preventDefault();

            const username = $('#username').val().trim();

            // 简单验证
            if (username.length < 6) {
                $('#profile-message').text('用户名长度需大于5').addClass('error').removeClass('success');
                return;
            }

            if (!/^[A-Za-z0-9_]+$/.test(username)) {
                $('#profile-message').text('用户名只能包含字母、数字和下划线').addClass('error').removeClass('success');
                return;
            }

            // 发送请求到API
            $.get({
                url: "/api/user/set.php?username=" + username,
                contentType: "application/json",
                dataType: "json"
            }).then((res) => {
                if (res.success) {
                    $('#profile-message').text('个人信息更新成功').addClass('success').removeClass('error');
                    // 更新页面上的用户名显示
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                } else {
                    $('#profile-message').text(res.message).addClass('error').removeClass('success');
                }
            }).fail(() => {
                $('#profile-message').text('错误，请稍后重试').addClass('error').removeClass('success');
            });
        });

        $("#logout").click(function (e) {
            $.get({
                url: "/api/logout.php",
            }).then(function (res) {
                location.href = "/auth.php";
            })
        })

        $('#cancel-profile').click(function () {
            $('#username').val('<?php echo htmlspecialchars($account->get_username()); ?>');
            $('#profile-message').removeClass('success error').hide();
        });

        // 密码修改表单处理
        $('#password-form').submit(function (e) {
            e.preventDefault();

            const currentPassword = $('#current-password').val();
            const newPassword = $('#new-password').val();
            const confirmPassword = $('#confirm-password').val();

            // 验证
            if (!currentPassword) {
                $('#password-message').text('请输入当前密码').addClass('error').removeClass('success');
                return;
            }

            if (newPassword.length < 8) {
                $('#password-message').text('新密码长度需大于等于8').addClass('error').removeClass('success');
                return;
            }

            if (!/^[\x21-\x7E]+$/.test(newPassword)) {
                $('#password-message').text('密码只能包含字母、数字和符号').addClass('error').removeClass('success');
                return;
            }

            if (newPassword !== confirmPassword) {
                $('#password-message').text('两次输入的新密码不一致').addClass('error').removeClass('success');
                return;
            }

            // 发送请求到API
            $.post({
                url: "/api/user/update_password.php",
                data: JSON.stringify({
                    current_password: currentPassword,
                    new_password: newPassword
                }),
                contentType: "application/json",
                dataType: "json"
            }).then((res) => {
                if (res.success) {
                    $('#password-message').text('密码更新成功，请重新登录').addClass('success').removeClass('error');
                    $('#password-form')[0].reset();
                    // 3秒后跳转到登录页
                    setTimeout(() => {
                        window.location.href = "/auth.php";
                    }, 3000);
                } else {
                    $('#password-message').text(res.message).addClass('error').removeClass('success');
                }
            }).fail(() => {
                $('#password-message').text('网络错误，请稍后重试').addClass('error').removeClass('success');
            });
        });

        // 取消密码修改
        $('#cancel-password').click(function () {
            $('#password-form')[0].reset();
            $('#password-message').removeClass('success error').hide();
        });

        function loadInviteCodes() {
            $.get({
                url: "/api/invitation/invite_code.php",
                dataType: "json"
            }).done(function (res) {
                const $tbody = $('#invite-code-table-body');
                $tbody.empty();

                if (!res || res.length === 0) {
                    $tbody.html(`
                            <tr>
                                <td colspan="3" class="table-empty-tip">暂无邀请码，点击生成按钮创建</td>
                            </tr>
                        `);
                    return;
                }

                res.forEach(item => {
                    const invitor = item[0];
                    const invitee = item[1];
                    const code = item[2];
                    const isUsed = invitee !== null;

                    const $tr = $(`
                            <tr>
                                <td style="">${code}</td>
                                <td style="text-align: center;">
                                    <span class="status-tag ${isUsed ? 'status-used' : 'status-unused'}">
                                        ${isUsed ? '已使用' : '未使用'}
                                    </span>
                                </td>
                                <td style="text-align: center;">
                                    ${!isUsed ?
                        `<button class="action-button danger btn-delete-code" data-code="${code}">删除</button>` :
                        '<span style="color: #999; font-size: 12px;">无操作</span>'
                    }
                                </td>
                            </tr>
                        `);
                    $tbody.append($tr);
                });

                // 绑定删除事件
                $('.btn-delete-code').click(function () {
                    const code = $(this).data('code');
                    if (confirm(`确认删除邀请码【${code}】吗？删除后不可恢复！`)) {
                        deleteInviteCode(code, $(this).closest('tr'));
                    }
                });
            }).fail(function () {
                $('#invite-code-table-body').html(`
                        <tr>
                            <td colspan="3" class="table-empty-tip" style="color: #f56c6c !important;">
                                加载邀请码失败，请刷新重试
                            </td>
                        </tr>
                    `);
            });
        }

        // 2. 删除邀请码
        function deleteInviteCode(code, $tr) {
            $.ajax({
                url: "/api/invitation/delete.php",
                type: "POST",
                contentType: "application/json",
                dataType: "json",
                data: JSON.stringify({code: code})
            }).done(function (res) {
                if (res.success) {
                    $tr.fadeOut(300, function () {
                        $tr.remove();
                        if ($('#invite-code-table-body').find('tr').length === 0) {
                            $('#invite-code-table-body').html(`
                                    <tr>
                                        <td colspan="3" class="table-empty-tip">暂无邀请码，点击生成按钮创建</td>
                                    </tr>
                                `);
                        }
                    });
                    $('#invite-code-message').text('邀请码删除成功').addClass('success').removeClass('error');
                    // 3秒后隐藏提示
                    setTimeout(() => {
                        $('#invite-code-message').fadeOut();
                    }, 3000);
                } else {
                    $('#invite-code-message').text(res.message || '删除失败').addClass('error').removeClass('success');
                }
            }).fail(function () {
                $('#invite-code-message').text('网络错误，删除失败').addClass('error').removeClass('success');
            });
        }

        // 3. 生成邀请码
        $('#btn-generate-code').click(function () {
            const $btn = $(this);
            $btn.prop('disabled', true).text('生成中...');

            $.post({
                url: "/api/invitation/invite.php",
                contentType: "application/json",
                dataType: "json"
            }).done(function (res) {
                $btn.prop('disabled', false).text('生成新邀请码<?= $invite_button_text ?>');
                if (res.success) {
                    $('#invite-code-message').text(res.message).addClass('success').removeClass('error');
                    loadInviteCodes(); // 刷新表格
                } else {
                    // 显示具体的限制提示
                    $('#invite-code-message').text(res.message).addClass('error').removeClass('success');
                }
                // 3秒后自动隐藏提示
                setTimeout(() => {
                    $('#invite-code-message').fadeOut();
                }, 10000);
            }).fail(function () {
                $btn.prop('disabled', false).text('生成新邀请码<?= $invite_button_text ?>');
                $('#invite-code-message').text('网络错误，生成失败').addClass('error').removeClass('success');
                setTimeout(() => {
                    $('#invite-code-message').fadeOut();
                }, 3000);
            });
        });


        // 初始化加载
        loadInviteCodes();
    });
</script>
</body>
</html>
