// Study Guide JavaScript with Interactive Features
// No SCSS import needed - pure JavaScript

document.addEventListener('DOMContentLoaded', () => {
  // Initialize Smooth Scrolling for Navigation
  initSmoothScroll();
  
  // Initialize Code Copy Buttons
  initCodeCopyButtons();
  
  // Initialize Search Functionality
  initSearch();
  
  // Initialize Progress Tracker
  initProgressTracker();
  
  // Initialize Theme Toggle
  initThemeToggle();
  
  // Initialize Scroll Animations
  initScrollAnimations();
  
  // Initialize Active Navigation
  initActiveNavigation();
});

// Smooth Scroll for anchor links
function initSmoothScroll() {
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      e.preventDefault();
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        target.scrollIntoView({
          behavior: 'smooth',
          block: 'start'
        });
      }
    });
  });
}

// Copy Code to Clipboard
function initCodeCopyButtons() {
  document.querySelectorAll('.code-block').forEach(block => {
    const button = document.createElement('button');
    button.className = 'btn btn-sm btn-copy';
    button.innerHTML = '<i class="bi bi-clipboard"></i> Kopieren';
    button.title = 'Code kopieren';
    
    button.addEventListener('click', () => {
      const code = block.querySelector('code').textContent;
      navigator.clipboard.writeText(code).then(() => {
        button.innerHTML = '<i class="bi bi-check"></i> Kopiert!';
        button.classList.add('copied');
        setTimeout(() => {
          button.innerHTML = '<i class="bi bi-clipboard"></i> Kopieren';
          button.classList.remove('copied');
        }, 2000);
      });
    });
    
    block.appendChild(button);
  });
}

// Search Functionality
function initSearch() {
  const searchInput = document.getElementById('studySearchInput');
  if (!searchInput) return;
  
  // If no structured sections in simplified template, hide search UI
  const hasSections = document.querySelectorAll('.study-section').length > 0;
  if (!hasSections) {
    const searchBox = searchInput.closest('.search-box');
    if (searchBox) searchBox.style.display = 'none';
    return;
  }
  
  searchInput.addEventListener('input', (e) => {
    const searchTerm = e.target.value.toLowerCase();
    const sections = document.querySelectorAll('.study-section');
    
    sections.forEach(section => {
      const text = section.textContent.toLowerCase();
      const match = text.includes(searchTerm);
      section.style.display = match ? 'block' : 'none';
      
      // Highlight matching text
      if (searchTerm && match) {
        section.classList.add('search-match');
      } else {
        section.classList.remove('search-match');
      }
    });
  });
}

// Progress Tracker - marks sections as "completed"
function initProgressTracker() {
  const checkboxes = document.querySelectorAll('.progress-check');
  
  // Hide progress card entirely if there are no checkboxes (simplified template)
  if (checkboxes.length === 0) {
    const progressCard = document.querySelector('.progress-card');
    if (progressCard) progressCard.style.display = 'none';
    return;
  }
  
  // Load saved progress
  checkboxes.forEach(checkbox => {
    const sectionId = checkbox.dataset.section;
    const isCompleted = localStorage.getItem(`study_${sectionId}`) === 'true';
    checkbox.checked = isCompleted;
    updateSectionState(checkbox);
  });
  
  // Save progress on change
  checkboxes.forEach(checkbox => {
    checkbox.addEventListener('change', () => {
      const sectionId = checkbox.dataset.section;
      localStorage.setItem(`study_${sectionId}`, checkbox.checked);
      updateSectionState(checkbox);
      updateOverallProgress();
    });
  });
  
  updateOverallProgress();
}

function updateSectionState(checkbox) {
  const section = checkbox.closest('.study-section');
  if (checkbox.checked) {
    section.classList.add('completed');
  } else {
    section.classList.remove('completed');
  }
}

function updateOverallProgress() {
  const checkboxes = document.querySelectorAll('.progress-check');
  const completed = document.querySelectorAll('.progress-check:checked').length;
  const total = checkboxes.length;
  const percentage = total > 0 ? Math.round((completed / total) * 100) : 0;
  
  const progressBar = document.getElementById('overallProgress');
  const progressText = document.getElementById('progressText');
  
  if (progressBar) {
    progressBar.style.width = percentage + '%';
    progressBar.setAttribute('aria-valuenow', percentage);
    progressBar.textContent = percentage + '%';
  }
  
  if (progressText) {
    progressText.textContent = `${completed} von ${total} Themen`;
  }
}

// Theme Toggle (Light/Dark Mode)
function initThemeToggle() {
  const themeToggle = document.getElementById('themeToggle');
  if (!themeToggle) return;
  
  // Load saved theme
  const savedTheme = localStorage.getItem('studyTheme') || 'light';
  document.documentElement.setAttribute('data-theme', savedTheme);
  updateThemeIcon(savedTheme);
  
  themeToggle.addEventListener('click', () => {
    const currentTheme = document.documentElement.getAttribute('data-theme');
    const newTheme = currentTheme === 'light' ? 'dark' : 'light';
    
    document.documentElement.setAttribute('data-theme', newTheme);
    localStorage.setItem('studyTheme', newTheme);
    updateThemeIcon(newTheme);
  });
}

function updateThemeIcon(theme) {
  const icon = document.querySelector('#themeToggle i');
  if (icon) {
    icon.className = theme === 'light' ? 'bi bi-moon-stars-fill' : 'bi bi-sun-fill';
  }
}

// Scroll Animations
function initScrollAnimations() {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('in-view');
      }
    });
  }, {
    threshold: 0.1
  });
  
  document.querySelectorAll('.animate-on-scroll').forEach(el => {
    observer.observe(el);
  });
}

// Active Navigation based on scroll position
function initActiveNavigation() {
  let sections = document.querySelectorAll('.main-content h2[id]');
  if (sections.length === 0) {
    sections = document.querySelectorAll('.study-section');
  }
  const navLinks = document.querySelectorAll('.nav-chapters a');
  
  window.addEventListener('scroll', () => {
    let currentSection = '';
    
    sections.forEach(section => {
      const sectionTop = section.offsetTop;
      const sectionHeight = section.clientHeight;
      if (window.pageYOffset >= sectionTop - 200) {
        currentSection = section.getAttribute('id');
      }
    });
    
    navLinks.forEach(link => {
      link.classList.remove('active');
      if (link.getAttribute('href') === `#${currentSection}`) {
        link.classList.add('active');
      }
    });
  });
}

// Print Function
window.printStudyGuide = function() {
  window.print();
};

// Reset Progress
window.resetProgress = function() {
  if (confirm('Möchtest du deinen gesamten Lernfortschritt zurücksetzen?')) {
    const checkboxes = document.querySelectorAll('.progress-check');
    checkboxes.forEach(checkbox => {
      checkbox.checked = false;
      localStorage.removeItem(`study_${checkbox.dataset.section}`);
      updateSectionState(checkbox);
    });
    updateOverallProgress();
  }
};
