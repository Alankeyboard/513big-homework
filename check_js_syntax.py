# -*- coding: utf-8 -*-
"""
检查app.js文件语法的简单脚本
"""

import re
import os

def check_js_syntax(file_path):
    """检查JavaScript文件的基本语法"""
    if not os.path.exists(file_path):
        print(f"错误: 找不到文件 {file_path}")
        return False
    
    with open(file_path, 'r', encoding='utf-8') as f:
        content = f.read()
    
    print(f"=== 检查 {file_path} ===")
    print(f"文件大小: {len(content)} 字节")
    print()
    
    # 检查括号匹配
    def check_brackets(text):
        stack = []
        brackets = {'(': ')', '{': '}', '[': ']'}
        
        for i, char in enumerate(text):
            if char in brackets:
                stack.append((char, i))
            elif char in brackets.values():
                if not stack:
                    return f"错误: 在位置 {i} 有多余的右括号 '{char}'"
                last, last_pos = stack.pop()
                if brackets[last] != char:
                    return f"错误: 在位置 {i} 括号不匹配 - 找到 '{char}'，期望 '{brackets[last]}'"
        
        if stack:
            return f"错误: 有未闭合的括号 {[b[0] for b in stack]}"
        
        return "括号匹配正常"
    
    bracket_result = check_brackets(content)
    print(f"括号检查: {bracket_result}")
    
    # 检查关键函数和方法
    key_elements = [
        ('initForum函数', 'function initForum()'),
        ('getForumPosts方法', 'async getForumPosts()'),
        ('createForumPost方法', 'async createForumPost(title, content)'),
        ('DOMContentLoaded监听器', "document.addEventListener('DOMContentLoaded'"),
        ('initForum调用', 'await initForum()')
    ]
    
    print()
    print("关键元素检查:")
    all_found = True
    for name, pattern in key_elements:
        found = pattern in content
        print(f"{name}: {'✓ 找到' if found else '✗ 未找到'}")
        if not found:
            all_found = False
    
    # 检查是否有明显的语法错误
    # 这只是简单检查，不能替代完整的语法解析
    syntax_issues = []
    
    # 检查未闭合的字符串
    quote_stack = []
    for i, char in enumerate(content):
        if char in ['"', "'"]:
            if quote_stack and quote_stack[-1] == char:
                quote_stack.pop()
            else:
                quote_stack.append(char)
    
    if quote_stack:
        syntax_issues.append(f"有未闭合的字符串")
    
    # 检查未闭合的注释
    if '/*' in content and '*/' not in content.split('/*', 1)[1]:
        syntax_issues.append(f"有未闭合的多行注释")
    
    if syntax_issues:
        print()
        print("潜在语法问题:")
        for issue in syntax_issues:
            print(f"  - {issue}")
    
    return all_found and '错误' not in bracket_result and not syntax_issues

def check_forum_html(file_path):
    """检查forum.html文件"""
    if not os.path.exists(file_path):
        print(f"错误: 找不到文件 {file_path}")
        return False
    
    with open(file_path, 'r', encoding='utf-8') as f:
        content = f.read()
    
    print(f"\n=== 检查 {file_path} ===")
    
    # 检查app.js引用
    app_js_ref = '<script src="app.js"></script>' in content
    print(f"引用app.js: {'✓ 找到' if app_js_ref else '✗ 未找到'}")
    
    # 检查是否有内联脚本调用initForum
    inline_init = 'initForum()' in content
    print(f"内联调用initForum: {'✓ 找到' if inline_init else '✗ 未找到'}")
    
    return app_js_ref

if __name__ == "__main__":
    print("=== JavaScript文件语法检查 ===")
    print()
    
    # 检查app.js
    js_file = 'app.js'
    js_ok = check_js_syntax(js_file)
    
    # 检查forum.html
    html_file = 'forum.html'
    html_ok = check_forum_html(html_file)
    
    print()
    print("=== 总结 ===")
    if js_ok and html_ok:
        print("✓ 所有检查通过")
        print("\n可能的问题：")
        print("1. 浏览器缓存问题 - 尝试清除缓存")
        print("2. 文件加载顺序问题 - 确保app.js正确加载")
        print("3. 其他JavaScript冲突 - 检查浏览器控制台的其他错误")
    else:
        print("✗ 检查未通过")