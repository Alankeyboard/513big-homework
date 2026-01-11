// 简化版论坛功能JavaScript

// 后端API调用
const Backend = {
  async detect() {
    // 简化的后端检测
    return true;
  },
  async getForumPosts() {
    try {
      const r = await fetch('server/api/forum_posts_list.php', { credentials: 'include' });
      const j = await r.json();
      if (!r.ok) throw new Error(j.error || '获取帖子失败');
      return j.posts || [];
    } catch (error) {
      console.error('获取帖子失败:', error);
      return [];
    }
  },
  async createForumPost(title, content) {
    try {
      const r = await fetch('server/api/forum_posts_create.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: `title=${encodeURIComponent(title)}&content=${encodeURIComponent(content)}`,
        credentials: 'include'
      });
      const j = await r.json();
      if (!r.ok) throw new Error(j.error || '创建帖子失败');
      return j.post;
    } catch (error) {
      console.error('创建帖子失败:', error);
      throw error;
    }
  }
};

// 辅助函数
function escapeHtml(text) {
  const div = document.createElement('div');
  div.textContent = text;
  return div.innerHTML;
}

function formatDate(dateString) {
  const date = new Date(dateString);
  return date.toLocaleString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  });
}

// 论坛初始化函数
async function initForum() {
  console.log('initForum函数被调用');
  
  const postFormContainer = document.getElementById('post-form-container');
  const postForm = document.getElementById('post-form');
  const postsContainer = document.getElementById('posts-container');
  
  // 检查是否在论坛页面
  if (!postFormContainer || !postsContainer) {
    console.log('不是论坛页面，跳过初始化');
    return;
  }
  
  console.log('开始初始化论坛功能');
  
  const currentUser = Storage.getCurrentUser();
  console.log('当前用户:', currentUser);
  
  // 如果用户未登录，隐藏发布表单
  if (!currentUser) {
    postFormContainer.innerHTML = `
      <div class="login-prompt">
        <h2>Welcome to the Forum</h2>
        <p>Please <a href="login.html">login</a> or <a href="https://alan660.infinityfreeapp.com/wordpress/ii/?i=1">register</a> to create posts.</p>
      </div>
    `;
  }
  
  // 加载帖子
  await loadPosts();
  
  // 处理帖子提交
  if (postForm && currentUser) {
    postForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      
      const title = document.getElementById('post-title').value.trim();
      const content = document.getElementById('post-content').value.trim();
      
      if (title && content) {
        try {
          // 显示加载状态
          const submitBtn = postForm.querySelector('button[type="submit"]');
          const originalText = submitBtn.textContent;
          submitBtn.textContent = '发布中...';
          submitBtn.disabled = true;
          
          // 保存帖子
          await Backend.createForumPost(title, content);
          
          // 清除表单
          postForm.reset();
          
          // 重新加载帖子
          await loadPosts();
          
          // 恢复按钮状态
          submitBtn.textContent = originalText;
          submitBtn.disabled = false;
          
        } catch (error) {
          alert('发布帖子失败: ' + error.message);
        }
      }
    });
  }
  
  async function loadPosts() {
    try {
      // 显示加载状态
      postsContainer.innerHTML = '<div class="loading">加载帖子中...</div>';
      
      // 获取帖子
      const posts = await Backend.getForumPosts();
      console.log('获取到帖子:', posts);
      
      if (posts.length === 0) {
        postsContainer.innerHTML = '<div class="no-posts">No posts yet. Be the first to post!</div>';
        return;
      }
      
      // 显示帖子
      postsContainer.innerHTML = posts.map(post => `
        <div class="post-item">
          <div class="post-header">
            <h3 class="post-title">${escapeHtml(post.title)}</h3>
            <div class="post-meta">
              <span>by ${escapeHtml(post.author)}</span> | 
              <span>${formatDate(post.created_at)}</span>
            </div>
          </div>
          <div class="post-content">${escapeHtml(post.content)}</div>
        </div>
      `).join('');
      
    } catch (error) {
      console.error('加载帖子失败:', error);
      postsContainer.innerHTML = '<div class="error">加载帖子失败: ' + error.message + '</div>';
    }
  }
}

// 页面加载完成后初始化论坛
document.addEventListener('DOMContentLoaded', async () => {
  console.log('DOMContentLoaded事件触发');
  await initForum();
});

// 导出函数以便调试
window.initForum = initForum;
window.Backend = Backend;
window.Storage = Storage;