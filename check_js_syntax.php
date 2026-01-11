<?php
// 检查app.js语法的简单脚本
$js_file = 'app.js';

if (file_exists($js_file)) {
    // 读取文件内容
    $js_content = file_get_contents($js_file);
    
    // 简单的语法检查 - 检查括号匹配
    function checkBrackets($content) {
        $stack = [];
        $brackets = [
            '(' => ')',
            '{' => '}',
            '[' => ']'
        ];
        
        for ($i = 0; $i < strlen($content); $i++) {
            $char = $content[$i];
            
            // 跳过字符串中的括号
            if ($char == '"' || $char == "'") {
                $quote = $char;
                $i++;
                while ($i < strlen($content) && $content[$i] != $quote) {
                    // 处理转义字符
                    if ($content[$i] == '\\') {
                        $i++;
                    }
                    $i++;
                }
            } elseif (isset($brackets[$char])) {
                // 左括号
                array_push($stack, $char);
            } elseif (in_array($char, $brackets)) {
                // 右括号
                if (empty($stack)) {
                    return "错误: 第" . ($i + 1) . "行有多余的右括号 '$char'";
                }
                $last = array_pop($stack);
                if ($brackets[$last] != $char) {
                    return "错误: 第" . ($i + 1) . "行括号不匹配 - 找到 '$char'，期望 '{$brackets[$last]}'";
                }
            }
        }
        
        if (!empty($stack)) {
            return "错误: 有未闭合的括号 " . implode(', ', $stack);
        }
        
        return "括号匹配正常";
    }
    
    // 检查括号
    $bracket_result = checkBrackets($js_content);
    
    // 检查函数定义
    $has_initForum = strpos($js_content, 'function initForum()') !== false;
    $has_backend_methods = strpos($js_content, 'async getForumPosts()') !== false;
    
    echo "=== app.js 文件检查结果 ===<br>";
    echo "文件存在: " . (file_exists($js_file) ? "是" : "否") . "<br>";
    echo "文件大小: " . filesize($js_file) . " 字节<br>";
    echo "括号检查: $bracket_result<br>";
    echo "包含 initForum 函数: " . ($has_initForum ? "是" : "否") . "<br>";
    echo "包含 Backend.getForumPosts 方法: " . ($has_backend_methods ? "是" : "否") . "<br>";
    
    // 检查 DOMContentLoaded 事件监听器
    $has_dom_loaded = strpos($js_content, 'document.addEventListener(\'DOMContentLoaded\'') !== false;
    $has_forum_init = strpos($js_content, 'await initForum()') !== false;
    echo "包含 DOMContentLoaded 监听器: " . ($has_dom_loaded ? "是" : "否") . "<br>";
    echo "在 DOMContentLoaded 中调用 initForum: " . ($has_forum_init ? "是" : "否") . "<br>";
    
    // 检查 forum.html 文件
    $forum_html = 'forum.html';
    if (file_exists($forum_html)) {
        $html_content = file_get_contents($forum_html);
        $has_app_js = strpos($html_content, '<script src="app.js"></script>') !== false;
        echo "<br>=== forum.html 文件检查结果 ===<br>";
        echo "包含 app.js 引用: " . ($has_app_js ? "是" : "否") . "<br>";
    }
    
    // 检查是否有重复的 initForum 调用
    $forum_html_lines = file($forum_html);
    $script_lines = [];
    $in_script = false;
    
    foreach ($forum_html_lines as $line_num => $line) {
        if (strpos($line, '<script') !== false) {
            $in_script = true;
        }
        if ($in_script) {
            $script_lines[] = trim($line);
        }
        if (strpos($line, '</script>') !== false) {
            $in_script = false;
        }
    }
    
    $has_initForum_call = false;
    foreach ($script_lines as $line) {
        if (strpos($line, 'initForum()') !== false) {
            $has_initForum_call = true;
            break;
        }
    }
    
    echo "forum.html 中有内联调用 initForum: " . ($has_initForum_call ? "是" : "否") . "<br>";
    
} else {
    echo "错误: 找不到 app.js 文件";
}
?>