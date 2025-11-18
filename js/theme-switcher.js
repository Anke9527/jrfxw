// admin/js/theme-switcher.js
document.addEventListener('DOMContentLoaded', function() {
  // 初始化主题
  const savedTheme = localStorage.getItem('adminTheme') || 'default';
  setTheme(savedTheme);
  
  // 主题切换下拉菜单
  const themeToggle = document.getElementById('themeToggle');
  const themeDropdown = document.querySelector('.theme-dropdown');
  
  if (themeToggle && themeDropdown) {
    themeToggle.addEventListener('click', function(e) {
      e.stopPropagation();
      themeDropdown.classList.toggle('show');
    });
    
    // 点击其他地方关闭下拉菜单
    document.addEventListener('click', function(e) {
      if (!themeDropdown.contains(e.target) && e.target !== themeToggle) {
        themeDropdown.classList.remove('show');
      }
    });
    
    // 主题选项点击事件
    const themeOptions = document.querySelectorAll('.theme-option');
    themeOptions.forEach(option => {
      option.addEventListener('click', function() {
        const theme = this.getAttribute('data-theme');
        setTheme(theme);
        localStorage.setItem('adminTheme', theme);
        themeDropdown.classList.remove('show');
      });
    });
  }
  
  // 侧边栏切换
  const sidebarToggle = document.querySelector('.sidebar-toggle');
  const sidebar = document.querySelector('.sidebar');
  
  if (sidebarToggle && sidebar) {
    sidebarToggle.addEventListener('click', function() {
      sidebar.classList.toggle('collapsed');
      sidebar.classList.toggle('show');
    });
  }
  
  // 设置主题函数
  function setTheme(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    
    // 更新选中状态
    const themeOptions = document.querySelectorAll('.theme-option');
    themeOptions.forEach(option => {
      if (option.getAttribute('data-theme') === theme) {
        option.classList.add('active');
      } else {
        option.classList.remove('active');
      }
    });
    
    // 对于深色主题，我们还可以设置Bootstrap的主题属性
    if (theme === 'dark') {
      document.documentElement.setAttribute('data-bs-theme', 'dark');
    } else {
      document.documentElement.setAttribute('data-bs-theme', 'light');
    }
  }
});