// Copy code functionality
function copyCode(button) {
    // Find the parent container with bg-slate-800 (code block wrapper)
    const codeBlock = button.closest('.bg-slate-800');
    const pre = codeBlock ? codeBlock.querySelector('pre') : null;
    if (!pre) return;
    
    const code = pre.innerText;
    
    navigator.clipboard.writeText(code).then(() => {
        const originalText = button.textContent;
        button.textContent = 'Copied!';
        button.classList.add('bg-emerald-500', 'border-emerald-500', 'text-white');
        
        setTimeout(() => {
            button.textContent = originalText;
            button.classList.remove('bg-emerald-500', 'border-emerald-500', 'text-white');
        }, 2000);
    }).catch(() => {
        // Fallback for older browsers
        const textarea = document.createElement('textarea');
        textarea.value = code;
        document.body.appendChild(textarea);
        textarea.select();
        document.execCommand('copy');
        document.body.removeChild(textarea);
        
        button.textContent = 'Copied!';
        setTimeout(() => {
            button.textContent = 'Copy';
        }, 2000);
    });
}

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({ behavior: 'smooth' });
        }
    });
});

// Progress tracking (localStorage)
const progressKey = 'php_learning_progress';
let visitedPages = JSON.parse(localStorage.getItem(progressKey) || '[]');

// Remove duplicates
visitedPages = [...new Set(visitedPages)];

// Track current page visit
const currentPage = window.location.pathname.split('/').pop();
if (currentPage && !visitedPages.includes(currentPage)) {
    visitedPages.push(currentPage);
    localStorage.setItem(progressKey, JSON.stringify(visitedPages));
}

// Update progress bar
const totalPages = 7; // Total lesson pages (course_view to use_database)
const lessonPages = visitedPages.filter(p => p !== 'index.php' && p !== '' && p !== 'live_coder.php');
const progress = Math.round((lessonPages.length / totalPages) * 100);
const clampedProgress = Math.min(progress, 100);
const progressFill = document.querySelector('.progress-fill');
const progressPercent = document.querySelector('.progress-percent');

if (progressFill) progressFill.style.width = clampedProgress + '%';
if (progressPercent) progressPercent.textContent = clampedProgress + '%';

// Mobile menu toggle
const menuToggle = () => {
    const sidebar = document.getElementById('sidebar');
    if (sidebar) {
        sidebar.classList.toggle('open');
    }
};

// Add keyboard shortcuts
document.addEventListener('keydown', (e) => {
    // Ctrl/Cmd + / for quick navigation (if needed)
    if ((e.ctrlKey || e.metaKey) && e.key === '/') {
        e.preventDefault();
        // Could open a quick navigation modal
    }
});

// Intersection Observer for animations
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('animate-in');
        }
    });
}, observerOptions);

// Observe all sections
document.querySelectorAll('.section, .topic-card').forEach(el => {
    observer.observe(el);
});

// Add active state to nav items based on scroll position
const sections = document.querySelectorAll('.section[id]');
const navItems = document.querySelectorAll('.nav-item');

window.addEventListener('scroll', () => {
    let current = '';
    
    sections.forEach(section => {
        const sectionTop = section.offsetTop;
        const sectionHeight = section.clientHeight;
        if (scrollY >= sectionTop - 200) {
            current = section.getAttribute('id');
        }
    });
    
    navItems.forEach(item => {
        item.classList.remove('active');
        if (item.getAttribute('href') === '#' + current) {
            item.classList.add('active');
        }
    });
});

// Toast notifications for actions
function showToast(message, type = 'info') {
    const toast = document.createElement('div');
    toast.className = 'toast toast-' + type;
    toast.textContent = message;
    toast.style.cssText = `
        position: fixed;
        bottom: 20px;
        right: 20px;
        padding: 12px 24px;
        background: ${type === 'success' ? 'var(--success)' : 'var(--primary)'};
        color: white;
        border-radius: 8px;
        z-index: 1000;
        animation: slideIn 0.3s ease;
    `;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Add toast animations to style tag
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
`;
document.head.appendChild(style);

// Syntax highlighting for code blocks (basic)
document.querySelectorAll('.code-content pre code').forEach(block => {
    const code = block.innerHTML;
    
    // Basic keyword highlighting
    const keywords = ['if', 'else', 'elseif', 'switch', 'case', 'default', 'for', 'while', 'do', 'foreach', 'as', 'function', 'return', 'echo', 'print', 'true', 'false', 'null', 'break', 'continue', 'try', 'catch', 'throw', 'new', 'class', 'public', 'private', 'protected', 'extends', 'interface', 'trait', 'use', 'namespace', 'const', 'static', 'final', 'abstract'];
    
    keywords.forEach(kw => {
        const regex = new RegExp(`\\b(${kw})\\b`, 'g');
        block.innerHTML = block.innerHTML.replace(regex, '<span class="keyword">$1</span>');
    });
    
    // String highlighting
    block.innerHTML = block.innerHTML.replace(/(["'])((?:(?!\1)[^\\]|\\.)*)(\1)/g, '<span class="string">$1$2$3</span>');
    
    // Number highlighting
    block.innerHTML = block.innerHTML.replace(/\b(\d+\.?\d*)\b/g, '<span class="number">$1</span>');
    
    // Comments
    block.innerHTML = block.innerHTML.replace(/(\/\/.*$|\/\*[\s\S]*?\*\/)/gm, '<span class="comment">$1</span>');
    
    // Variables
    block.innerHTML = block.innerHTML.replace(/(\$\w+)/g, '<span class="variable">$1</span>');
});