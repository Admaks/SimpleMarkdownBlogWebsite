<?php
require_once "../include/utils.php";
global $PROJECT_ROOT_DIR;
require_once $PROJECT_ROOT_DIR . "/include/class/Passage.php";

php_page_header();
$account = need_login();

// 检查是否有pid参数，判断是编辑还是新建
$isEditMode = isset($_GET['pid']) && !empty($_GET['pid']);
$articleId = $isEditMode ? $_GET['pid'] : null;

// 编辑模式下加载文章信息
$articleInfo = null;
if ($isEditMode) {
    $passage = Passage::from_pid($_GET['pid']);
    if ($passage->owner($account->get_id())) {
        $articleInfo = $passage;
    } else {
        forbidden();
    }
    $articleInfo = $passage->get();
}

?>


<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $isEditMode ? '编辑文章' : '文章上传'; ?></title>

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
        /* 上传区域样式 */
        .upload-section {
            padding: 25px;
            background-color: #f8fafc;
            border-radius: 8px;
            margin-bottom: 30px;
            border: 1px solid #e2e8f0;
        }

        .upload-section .form-label {
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 12px;
            display: block;
        }

        .file-input-wrapper {
            position: relative;
            display: inline-block;
            width: 100%;
        }

        #mdFile {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            cursor: pointer;
        }

        .file-input-placeholder {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 15px;
            background-color: white;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            color: #4a5568;
        }

        .file-info {
            display: flex;
            align-items: center;
            gap: 8px;
            flex: 1;
        }

        .file-name {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 300px;
        }

        /* 文件名编辑框样式 */
        .filename-edit-wrapper {
            margin-top: 15px;
        }

        .filename-edit-wrapper .form-label {
            font-size: 14px;
            margin-bottom: 8px;
            color: #4a5568;
        }

        #fileNameInput {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            font-size: 14px;
            color: #2d3748;
            transition: border-color 0.2s ease;
        }

        #fileNameInput:focus {
            outline: none;
            border-color: #4299e1;
            box-shadow: 0 0 0 2px rgba(66, 153, 225, 0.2);
        }

        /* 是否公开开关样式 */
        .public-switch-wrapper {
            margin-top: 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 0;
        }

        .public-switch-wrapper .form-label {
            font-size: 14px;
            margin-bottom: 0;
            color: #4a5568;
            display: flex;
            align-items: center;
            gap: 6px;
        }


        .upload-btn-group {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }


        .markdown-icon {
            font-size: 60px;
            color: #4299e1;
            margin-bottom: 15px;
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


        .markdown-header h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background-color: #4299e1;
            border-radius: 3px;
        }

        /* 编辑区域样式 */
        .edit-section {
            margin-top: 30px;
        }

        .edit-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .edit-mode-switch {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .edit-mode-switch label {
            color: #4a5568;
            font-weight: 500;
        }

        .markdown-editor {
            width: 100%;
            min-height: 400px;
            padding: 15px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-family: SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 14px;
            line-height: 1.6;
            resize: vertical;
            transition: border-color 0.2s ease;
        }

        .markdown-editor:focus {
            outline: none;
            border-color: #4299e1;
            box-shadow: 0 0 0 2px rgba(66, 153, 225, 0.2);
        }

        .markdown-preview {
            display: none;
            min-height: 400px;
            padding: 20px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background-color: #f8fafc;
        }

        .action-buttons {
            margin-top: 15px;
            display: flex;
            justify-content: center;
        }


        /* 提示信息样式 */
        .alert-message {
            margin-top: 10px;
            padding: 10px;
            border-radius: 6px;
            display: none;
        }

        /* 响应式调整 */
        @media (max-width: 768px) {
            .file-name {
                max-width: 200px;
            }

            .upload-btn-group, .edit-mode-switch {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<?php include $PROJECT_ROOT_DIR . '/component/navigator.php' ?>

<div class="card-container">

    <div class="common-section">
        <!-- 文件上传区域 -->
        <div class="upload-section">
            <label class="form-label"><i
                        class="fas fa-file-upload"></i> <?php echo $isEditMode ? '更新文章' : '上传Markdown文件'; ?>
            </label>
            <div class="file-input-wrapper">
                <div class="file-input-placeholder">
                    <div class="file-info">
                        <i class="fas fa-file-alt text-primary"></i>
                        <span class="file-name" id="fileName">未选择文件</span>
                    </div>
                    <span class="text-muted">点击选择 .md 文件</span>
                </div>
                <input type="file" id="mdFile" accept=".md, .markdown"/>
            </div>

            <!-- 文件名编辑框 -->
            <div class="filename-edit-wrapper">
                <label class="form-label"><i class="fas fa-pen"></i>文章名</label>
                <input type="text" id="fileNameInput"
                       placeholder="请输入文件名..." <?php //echo $isEditMode ? '' : 'disabled'; ?>>
            </div>

            <!-- 是否公开开关 -->
            <div class="public-switch-wrapper">
                <label class="form-label"><i class="fas fa-globe"></i> 文章是否公开</label>
                <label class="switch">
                    <input type="checkbox" id="isPublicSwitch" checked <?php //echo $isEditMode ? '' : 'disabled'; ?>>
                    <span class="slider"></span>
                </label>
            </div>

            <div class="upload-btn-group">
                <button class="action-button" id="uploadSaveBtn">
                    <i class="fas fa-save"></i> <?php echo $isEditMode ? '更新文章' : '上传文章'; ?>
                </button>
                <button class="action-button secondary" id="clearFileBtn">
                    <i class="fas fa-times"></i> 清空选择
                </button>
            </div>
            <div class="alert-message" id="alertMessage"></div>
        </div>

        <!-- 编辑区域 -->
        <div class="edit-section">
            <div class="edit-controls">
                <label class="form-label"><i class="fas fa-edit"></i> 文章内容</label>
                <div class="edit-mode-switch">
                    <label for="editModeSwitch">编辑模式</label>
                    <label class="switch">
                        <input type="checkbox" id="editModeSwitch">
                        <span class="slider"></span>
                    </label>
                    <label for="editModeSwitch">预览模式</label>
                </div>
            </div>

            <textarea id="markdownEditor" class="markdown-editor" placeholder="请输入Markdown内容..."></textarea>

            <div class="markdown-preview markdown-content" id="markdownPreview">
                <!-- 预览内容将在这里显示 -->
            </div>
        </div>

        <div class="action-buttons">
            <button class="action-button" id="refreshBtn">
                <i class="fas fa-sync-alt"></i> 刷新预览
            </button>
        </div>
    </div>
</div>

<!-- 引入jQuery -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<!-- 引入Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // 全局变量存储当前Markdown内容
    let currentMarkdownContent = ``;
    let isEditMode = <?php echo $isEditMode ? 'true' : 'false'; ?>;
    let currentMode = 'edit'; // 'edit' 或 'preview'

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
            marginTop: '0'
        }, 800);

        // 编辑模式下加载文章信息
        <?php if ($isEditMode && $articleInfo): ?>
        // 填充文章信息到表单
        $('#fileNameInput').val('<?php echo htmlspecialchars($articleInfo['name']); ?>');
        $('#isPublicSwitch').prop('checked', <?php echo $articleInfo['public'] ? 'true' : 'false'; ?>);
        $('#markdownEditor').val(<?php
            echo json_encode(
                $articleInfo['content'],
                JSON_UNESCAPED_SLASHES
                | JSON_UNESCAPED_UNICODE
                | JSON_UNESCAPED_LINE_TERMINATORS
            );?>);

        // 初始化当前Markdown内容
        currentMarkdownContent = $('#markdownEditor').val();
        renderMarkdown();
        <?php endif; ?>

        // 监听文件选择事件 - 自动加载并预览
        $('#mdFile').on('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                // 验证文件类型
                const fileExt = file.name.split('.').pop().toLowerCase();
                if (fileExt !== 'md' && fileExt !== 'markdown') {
                    showAlert('请选择 .md 或 .markdown 格式的文件', 'danger');
                    $(this).val('');
                    $('#fileName').text('未选择文件');
                    // if (!isEditMode) {
                    //     $('#fileNameInput').val('').prop('disabled', true);
                    //     $('#isPublicSwitch').prop('disabled', true);
                    // }
                    return;
                }

                // 显示文件名
                $('#fileName').text(file.name);
                // 提取文件名（去除扩展名）并填充到编辑框
                if (!isEditMode) {
                    const fileNameWithoutExt = file.name.substring(0, file.name.lastIndexOf('.'));
                    $('#fileNameInput').val(fileNameWithoutExt);
                    // $('#isPublicSwitch').prop('disabled', false);
                }

                // 自动读取并加载文件内容
                const reader = new FileReader();
                reader.onload = function (e) {
                    try {
                        currentMarkdownContent = e.target.result;
                        $('#markdownEditor').val(currentMarkdownContent);
                        renderMarkdown();
                        showAlert(`文件已加载: ${file.name}`, 'success');
                    } catch (error) {
                        showAlert(`加载失败: ${error.message}`, 'danger');
                    }
                };
                reader.onerror = function () {
                    showAlert('文件读取失败，请检查文件是否损坏', 'danger');
                };
                reader.readAsText(file, 'UTF-8');
            } else {
                $('#fileName').text('未选择文件');
                // if (!isEditMode) {
                //     $('#fileNameInput').val('').prop('disabled', true);
                //     $('#isPublicSwitch').prop('disabled', true).prop('checked', false);
                // }
            }
        });

        // 上传保存文件按钮点击事件
        $('#uploadSaveBtn').click(function () {
            // 验证自定义文件名
            const customFileName = $('#fileNameInput').val().trim();
            if (!customFileName) {
                showAlert('请输入自定义文件名', 'warning');
                $('#fileNameInput').focus();
                return;
            }

            // 获取内容
            let markdownText;

            // 使用编辑器内容
            markdownText = $('#markdownEditor').val();

            // 空内容校验
            if (!markdownText.trim()) {
                showAlert('文章内容不能为空', 'danger');
                return;
            }

            processSave(markdownText);
            // }

            // 处理保存逻辑
            function processSave(content) {
                // 获取是否公开的状态
                const isPublic = $('#isPublicSwitch').is(':checked');

                // 构建JSON请求体
                const jsonData = {
                    content: content,
                    name: customFileName,
                    public: isPublic
                };

                // 如果是编辑模式，添加文章ID
                if (isEditMode) {
                    jsonData.pid = <?php echo $articleId ? json_encode($articleId) : 'null'; ?>;
                }


                const apiUrl = '/api/passage/edit.php';
                $.ajax({
                    url: apiUrl,
                    type: 'POST',
                    data: JSON.stringify(jsonData),
                    contentType: 'application/json;charset=utf-8',
                    dataType: 'json',
                    beforeSend: function () {
                        $('#uploadSaveBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> ' + (isEditMode ? '更新中...' : '上传中...'));
                        showAlert(isEditMode ? '正在更新文章，请稍候...' : '正在上传Markdown文本，请稍候...', 'info');
                    },
                    success: function (response) {
                        if (response.success) {
                            showAlert(isEditMode ? '文章更新成功' : 'Markdown文件上传成功', 'success');
                            window.location.href = `/edit.php?pid=${response.pid}`;

                        } else {
                            showAlert(`${isEditMode ? '更新失败' : '上传失败'}: ${response.message || '未知错误'}`, 'danger');
                        }
                    },
                    error: function (xhr, status, error) {
                        showAlert(`${isEditMode ? '更新请求失败' : '上传请求失败'}: ${error} (状态码: ${xhr.status})`, 'danger');
                        console.error(isEditMode ? '更新错误:' : '上传错误:', xhr, status, error);
                    },
                    complete: function () {
                        $('#uploadSaveBtn').prop('disabled', false).html('<i class="fas fa-save"></i> ' + (isEditMode ? '更新文章' : '上传保存文件'));
                    }
                });
            }
        });

        // 清空文件选择按钮点击事件
        $('#clearFileBtn').click(function () {
            $('#mdFile').val('');
            $('#fileName').text('未选择文件');
            if (!isEditMode) {
                $('#fileNameInput').val('').prop('disabled', true);
                $('#isPublicSwitch').prop('disabled', true).prop('checked', false);
            }
            showAlert('已清空文件选择', 'info');
        });

        // 编辑/预览模式开关切换
        $('#editModeSwitch').change(function () {
            if ($(this).is(':checked')) {
                // 切换到预览模式
                currentMarkdownContent = $('#markdownEditor').val();
                renderMarkdown();
                $('#markdownEditor').hide();
                $('#markdownPreview').show();
                currentMode = 'preview';
            } else {
                // 切换到编辑模式
                $('#markdownPreview').hide();
                $('#markdownEditor').show();
                currentMode = 'edit';
            }
        });

        // 刷新按钮点击事件
        $('#refreshBtn').click(function () {
            // 更新当前内容
            currentMarkdownContent = $('#markdownEditor').val();

            // 添加刷新动画
            const previewElement = currentMode === 'preview' ? $('#markdownPreview') : $('#markdownEditor');
            previewElement.fadeOut(300, function () {
                renderMarkdown();
                $(this).fadeIn(300);
            });
        });
    });

    // 渲染Markdown内容
    function renderMarkdown() {
        marked.setOptions({
            gfm: true,                // 开启GitHub风格Markdown
            breaks: true,             // 支持换行
            mangle: false,            // 禁止混淆链接
            headerIds: false,         // 关闭自动生成标题ID
        });

        const html = marked.parse(currentMarkdownContent);
        $('#markdownPreview').html(html);
        hljs.highlightAll();
    }

    // 显示提示信息
    function showAlert(message, type = 'info') {
        const alertType = {
            success: 'alert-success text-success',
            danger: 'alert-danger text-danger',
            warning: 'alert-warning text-warning',
            info: 'alert-info text-info'
        };

        const alertEl = $('#alertMessage');
        alertEl.removeClass().addClass(`alert-message ${alertType[type]}`);
        alertEl.html(`<i class="fas fa-${type === 'success' ? 'check-circle' : type === 'danger' ? 'exclamation-circle' : type === 'warning' ? 'exclamation-triangle' : 'info-circle'}"></i> ${message}`);
        alertEl.fadeIn(300).delay(3000).fadeOut(300);
    }
</script>
</body>
</html>
