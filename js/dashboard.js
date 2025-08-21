let currentDate = null;
let tasks = [];
let dateOffset = 0;
let currentPage = 1;
let itemsPerPage = 5;
let ongoingCurrentPage = 1;
let completedCurrentPage = 1;

document.addEventListener('DOMContentLoaded', function() {
    initializeDashboard();
    setupEventListeners();
    loadUserProfile();
    loadTasks();
    updateStats();
});

function initializeDashboard() {
    renderDateNavigation();
    updateCurrentDateDisplay();
}

function setupEventListeners() {
    const addTaskBtn = document.getElementById('addTaskBtn');
    const mobileToggle = document.getElementById('mobileToggle');
    const sidebar = document.querySelector('.sidebar');
    const logoutBtn = document.getElementById('logoutBtn');
    const searchForm = document.getElementById('searchTaskForm');

    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const searchInput = searchForm.querySelector('.search-input');
            const searchTerm = searchInput.value.trim();
            window.location.href = `my-tasks.php?search=${encodeURIComponent(searchTerm)}`;
        });
    }

    if (addTaskBtn) {
        addTaskBtn.addEventListener('click', showAddTaskModal);
    }
    
    if (mobileToggle) {
        mobileToggle.addEventListener('click', () => {
            sidebar.classList.toggle('open');
            const icon = mobileToggle.querySelector('i');
            if (sidebar.classList.contains('open')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-xmark');
            } else {
                icon.classList.remove('fa-xmark');
                icon.classList.add('fa-bars');
            }
        });
    }
    
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            handleLogout();
        });
    }
    
    document.addEventListener('click', (e) => {
        if (e.target.matches('.task-checkbox')) {
            e.preventDefault();
            toggleTaskStatus(e.target.dataset.taskId);
        }
        
        if (e.target.matches('.delete-btn')) {
            deleteTask(e.target.dataset.taskId);
        }
        
        if (e.target.matches('.date-item')) {
            selectDate(e.target.dataset.date);
        }
        
        if (e.target.matches('.date-nav-btn.prev')) {
            e.preventDefault();
            const isMobile = window.innerWidth <= 768;
            const navStep = isMobile ? 3 : 7;
            navigateDate(-navStep);
        }
        
        if (e.target.matches('.date-nav-btn.next')) {
            e.preventDefault();
            const isMobile = window.innerWidth <= 768;
            const navStep = isMobile ? 3 : 7;
            navigateDate(navStep);
        }
        
        if (e.target.matches('.delete-all-btn')) {
            deleteAllTasks();
        }
        
        if (e.target.matches('.clear-completed-btn')) {
            clearCompletedTasks();
        }

        if (e.target.matches('.pagination-btn')) {
            const page = parseInt(e.target.dataset.page);
            const type = e.target.dataset.type;
            if (type === 'ongoing') {
                ongoingCurrentPage = page;
            } else if (type === 'completed') {
                completedCurrentPage = page;
            } else {
                currentPage = page;
            }
            renderTasks();
            if (window.renderAllTasks) {
                window.renderAllTasks(window.allTasks);
            }
            if (window.renderCompletedTasks) {
                window.renderCompletedTasks(window.completedTasksList);
            }
        }
    });

    document.addEventListener('change', (e) => {
        if (e.target.matches('.items-per-page-select')) {
            const newItemsPerPage = parseInt(e.target.value);
            if (e.target.dataset.type === 'ongoing') {
                ongoingCurrentPage = 1;
            } else if (e.target.dataset.type === 'completed') {
                completedCurrentPage = 1;
            } else {
                itemsPerPage = newItemsPerPage;
                currentPage = 1;
            }
            renderTasks();
            if (window.renderAllTasks) {
                window.renderAllTasks(window.allTasks);
            }
            if (window.renderCompletedTasks) {
                window.renderCompletedTasks(window.completedTasksList);
            }
        }
    });
}

function navigateDate(days) {
    dateOffset += days;
    renderDateNavigation();
}

async function loadUserProfile() {
    try {
        const response = await fetch('api/profile.php?action=get', {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json'
            }
        });
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const text = await response.text();
        if (!text) {
            throw new Error('Empty response from profile API');
        }
        
        const data = JSON.parse(text);
        if (data.success && data.profile) {
            const profile = data.profile;
            const userNameEl = document.getElementById('userName');
            const userPositionEl = document.getElementById('userPosition');
            const userAvatarEl = document.getElementById('userAvatar');
            const welcomeTextEl = document.getElementById('welcomeText');
            if (userNameEl) userNameEl.textContent = profile.full_name;
            if (userPositionEl) userPositionEl.textContent = profile.position;
            if (userAvatarEl) userAvatarEl.src = `assets/avatars/${profile.avatar}`;
            if (welcomeTextEl) welcomeTextEl.textContent = `Welcome back, ${profile.full_name.split(' ')[0]}!`;
        } else {
            console.error('Profile load failed:', data.message);
        }
    } catch (error) {
        console.error('Failed to load profile:', error);
    }
}

async function loadTasks(date = null) {
    try {
        let url = 'api/tasks.php?action=get';
        if (date) {
            url += `&date=${date}`;
        }
        
        const response = await fetch(url, {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json'
            }
        });
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const text = await response.text();
        if (!text) {
            throw new Error('Empty response from tasks API');
        }
        
        const data = JSON.parse(text);
        if (data.success) {
            tasks = data.tasks;
            renderTasks();
        }
    } catch (error) {
        console.error('Failed to load tasks:', error);
    }
}

async function updateStats() {
    try {
        const response = await fetch('api/tasks.php?action=stats', {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json'
            }
        });
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const text = await response.text();
        if (!text) {
            throw new Error('Empty response from stats API');
        }
        
        const data = JSON.parse(text);
        if (data.success) {
            renderStats(data.stats);
        }
    } catch (error) {
        console.error('Failed to load stats:', error);
    }
}

function renderStats(stats) {
    const statCards = {
        high: document.getElementById('highCount'),
        medium: document.getElementById('mediumCount'),
        low: document.getElementById('lowCount')
    };
    Object.keys(statCards).forEach(key => {
        if (statCards[key]) {
            statCards[key].textContent = '0';
        }
    });
    stats.forEach(stat => {
        const key = stat.priority.toLowerCase();
        if (statCards[key] && (stat.status === 'ongoing' || stat.status === 'late')) {
            const currentCount = parseInt(statCards[key].textContent) || 0;
            statCards[key].textContent = currentCount + parseInt(stat.count);
        }
    });
}

function renderDateNavigation() {
    const today = new Date();
    today.setDate(today.getDate() + dateOffset);
    const isMobile = window.innerWidth <= 768;
    const dateCount = isMobile ? 3 : 14;
    const dates = generateDateRange(today, dateCount);
    const dateCarousel = document.querySelector('.date-carousel');
    
    if (!dateCarousel) return;

    const monthYear = today.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
    
    const existingPrevBtn = dateCarousel.querySelector('.date-nav-btn.prev');
    const existingNextBtn = dateCarousel.querySelector('.date-nav-btn.next');
    const existingDateHeader = dateCarousel.querySelector('.date-header');
    
    if (!existingPrevBtn || !existingNextBtn || !existingDateHeader) {
        dateCarousel.innerHTML = `
            <button class="date-nav-btn prev">←</button>
            <div class="date-header">
                <div class="month-year">${monthYear}</div>
                <div class="date-grid" id="dateGrid"></div>
            </div>
            <button class="date-nav-btn next">→</button>
        `;
    } else {
        existingDateHeader.querySelector('.month-year').textContent = monthYear;
    }
    
    const dateGrid = document.getElementById('dateGrid');
    if (dateGrid) {
        dateGrid.innerHTML = dates.map(date => {
            const dateObj = new Date(date);
            const dayName = dateObj.toLocaleDateString('en-US', { weekday: 'short' });
            const dayNumber = dateObj.getDate();
            const isSelected = date === currentDate;
            
            return `
                <div class="date-item ${isSelected ? 'active' : ''}" data-date="${date}">
                    <div class="date-day">${dayName}</div>
                    <div class="date-number">${dayNumber}</div>
                </div>
            `;
        }).join('');
    }
}

function selectDate(date) {
    currentDate = date;
    ongoingCurrentPage = 1;
    completedCurrentPage = 1;
    document.querySelectorAll('.date-item').forEach(item => {
        item.classList.remove('active');
    });
    const selectedItem = document.querySelector(`[data-date="${date}"]`);
    if (selectedItem) {
        selectedItem.classList.add('active');
    }
    
    loadTasks(date);
    if (window.loadAllTasks) {
        loadAllTasks(date);
    }
    if (window.loadCompletedTasks) {
        loadCompletedTasks(date);
    }
}

function renderTasks() {
    const ongoingTasks = tasks.filter(task => task.status === 'ongoing' || task.status === 'late');
    const completedTasks = tasks.filter(task => task.status === 'completed' || task.status === 'completed_late');
    
    renderTaskListWithPagination('ongoingTasks', ongoingTasks, ongoingCurrentPage, 5, 'ongoing');
    renderTaskListWithPagination('completedTasks', completedTasks, completedCurrentPage, 5, 'completed');
}

function renderTaskListWithPagination(containerId, taskList, currentPageNum, itemsPerPageNum, type) {
    const container = document.getElementById(containerId);
    if (!container) return;

    const totalItems = taskList.length;
    const totalPages = Math.ceil(totalItems / itemsPerPageNum);
    const startIndex = (currentPageNum - 1) * itemsPerPageNum;
    const endIndex = startIndex + itemsPerPageNum;
    const currentPageItems = taskList.slice(startIndex, endIndex);

    if (totalItems === 0) {
        container.innerHTML = '<div class="empty-state">No tasks yet</div>';
        return;
    }

    const tasksHtml = currentPageItems.map(task => `
        <div class="task-item ${task.priority.toLowerCase()} ${task.status}">
            <input type="checkbox" class="task-checkbox" 
                   data-task-id="${task.id}" 
                   ${(task.status === 'completed' || task.status === 'completed_late') ? 'checked' : ''}>
            <div class="task-content">
                <div class="task-title ${task.status}">${task.title}</div>
                <div class="task-meta">
                    <span class="task-priority priority-${task.priority.toLowerCase()}">${task.priority}</span>
                    <span class="task-status-badge status-${task.status}">${getStatusDisplayText(task.status)}</span>
                    <span class="task-date">${formatDate(task.task_date)}</span>
                </div>
            </div>
            <div class="task-actions">
                <button class="task-action-btn delete-btn" data-task-id="${task.id}">🗑️</button>
            </div>
        </div>
    `).join('');

    let paginationHtml = '';
    if (totalPages > 1) {
        paginationHtml = `
            <div class="pagination">
                <button class="pagination-btn" data-page="${currentPageNum - 1}" data-type="${type}" ${currentPageNum === 1 ? 'disabled' : ''}>‹</button>
        `;
        
        for (let i = 1; i <= totalPages; i++) {
            paginationHtml += `<button class="pagination-btn ${i === currentPageNum ? 'active' : ''}" data-page="${i}" data-type="${type}">${i}</button>`;
        }
        
        paginationHtml += `
                <button class="pagination-btn" data-page="${currentPageNum + 1}" data-type="${type}" ${currentPageNum === totalPages ? 'disabled' : ''}>›</button>
                <div class="pagination-info">Showing ${startIndex + 1}-${Math.min(endIndex, totalItems)} of ${totalItems}</div>
            </div>
        `;
    }

    container.innerHTML = tasksHtml + paginationHtml;
}

function getStatusDisplayText(status) {
    switch(status) {
        case 'ongoing': return 'ongoing';
        case 'completed': return 'completed';
        case 'late': return 'late';
        case 'completed_late': return 'completed late';
        default: return status;
    }
}

function showConfirmation(title, text, onConfirm, type = 'danger') {
    const modal = document.createElement('div');
    modal.className = 'confirmation-modal';
    const iconClass = type === 'warning' ? 'warning' : '';
    const btnClass = type === 'warning' ? 'warning' : 'confirm';
    const icon = type === 'warning' ? '⚠️' : '❗';

    modal.innerHTML = `
        <div class="confirmation-content">
            <div class="confirmation-icon ${iconClass}">${icon}</div>
            <div class="confirmation-title">${title}</div>
            <div class="confirmation-text">${text}</div>
            <div class="confirmation-buttons">
                <button class="confirmation-btn cancel">Cancel</button>
                <button class="confirmation-btn ${btnClass}">Confirm</button>
            </div>
        </div>
    `;
    document.body.appendChild(modal);
    
    modal.querySelector('.confirmation-btn.cancel').addEventListener('click', () => {
        modal.remove();
    });
    modal.querySelector('.confirmation-btn.confirm, .confirmation-btn.warning').addEventListener('click', () => {
        modal.remove();
        onConfirm();
    });
    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.remove();
        }
    });
}

function showAddTaskModal() {
    const modal = document.createElement('div');
    modal.className = 'modal';
    const defaultDate = currentDate || getCurrentDate();
    modal.innerHTML = `
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Add New Task</h3>
                <button class="modal-close">&times;</button>
            </div>
            <form id="addTaskForm">
                <div class="form-group">
                    <label class="form-label">Task</label>
                    <input type="text" name="title" class="form-input" required placeholder="Enter your task here...">
                </div>
                <div class="form-group">
                    <label class="form-label">Date</label>
                    <input type="date" name="task_date" class="form-input" value="${defaultDate}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Priority</label>
                    <select name="priority" class="form-input form-select" required>
                        <option value="">Select priority</option>
                        <option value="High">High</option>
                        <option value="Medium">Medium</option>
                        <option value="Low">Low</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>
    `;
    document.body.appendChild(modal);
    
    modal.querySelector('.modal-close').addEventListener('click', () => {
        modal.remove();
    });
    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.remove();
        }
    });
    modal.querySelector('#addTaskForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const formData = new FormData(e.target);
        
        const params = new URLSearchParams();
        params.append('action', 'add');
        params.append('title', formData.get('title'));
        params.append('task_date', formData.get('task_date'));
        params.append('priority', formData.get('priority'));
        
        try {
            const response = await fetch('api/tasks.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: params
            });
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const text = await response.text();
            
            if (!text) {
                throw new Error('Empty response from add task API');
            }
            
            const data = JSON.parse(text);
            if (data.success) {
                modal.remove();
                loadTasks(currentDate);
                updateStats();
                showAlert('Task added successfully!');
                
                if (window.loadAllTasks) {
                    loadAllTasks(currentDate);
                }
                if (window.loadCompletedTasks) {
                    loadCompletedTasks(currentDate);
                }
            } else {
                showAlert(data.message, 'error');
            }
        } catch (error) {
            console.error('Add task error:', error);
            showAlert('Failed to add task', 'error');
        }
    });
}

async function toggleTaskStatus(taskId) {
    let task = tasks.find(t => t.id == taskId);
    if (!task) {
        if (window.allTasks) {
            const allTask = window.allTasks.find(t => t.id == taskId);
            if (allTask) {
                task = allTask;
            }
        }
        if (window.completedTasksList) {
            const completedTask = window.completedTasksList.find(t => t.id == taskId);
            if (completedTask) {
                task = completedTask;
            }
        }
    }
    
    if (!task) return;
    
    let newStatus;
    if (task.status === 'ongoing') {
        newStatus = 'completed';
    } else if (task.status === 'late') {
        newStatus = 'completed';
    } else if (task.status === 'completed') {
        newStatus = 'ongoing';
    } else if (task.status === 'completed_late') {
        newStatus = 'ongoing';
    }

    try {
        const params = new URLSearchParams();
        params.append('action', 'update_status');
        params.append('task_id', taskId);
        params.append('status', newStatus);

        const response = await fetch('api/tasks.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: params
        });
        const data = await response.json();
        
        if (data.success) {
            loadTasks(currentDate);
            updateStats();
            
            if (window.loadAllTasks) {
                loadAllTasks(currentDate);
            }
            if (window.loadCompletedTasks) {
                loadCompletedTasks(currentDate);
            }
        }
    } catch (error) {
        showAlert('Failed to update task', 'error');
    }
}

async function deleteTask(taskId) {
    showConfirmation(
        'Delete Task',
        'Are you sure you want to delete this task? This action cannot be undone.',
        async () => {
            try {
                const params = new URLSearchParams();
                params.append('action', 'delete');
                params.append('task_id', taskId);
                
                const response = await fetch('api/tasks.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: params
                });
                
                const data = await response.json();
                
                if (data.success) {
                    loadTasks(currentDate);
                    updateStats();
                    showAlert('Task deleted successfully!');
                    
                    if (window.loadAllTasks) {
                        loadAllTasks(currentDate);
                    }
                    if (window.loadCompletedTasks) {
                        loadCompletedTasks(currentDate);
                    }
                }
            } catch (error) {
                showAlert('Failed to delete task', 'error');
            }
        }
    );
}

async function deleteAllTasks() {
    showConfirmation(
        'Delete All Tasks',
        'Are you sure you want to delete all tasks? This action cannot be undone.',
        async () => {
            try {
                const params = new URLSearchParams();
                params.append('action', 'delete_all');
                
                const response = await fetch('api/tasks.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: params
                });
                
                const data = await response.json();
                
                if (data.success) {
                    loadTasks(currentDate);
                    updateStats();
                    showAlert('All tasks deleted successfully!');
                    
                    if (window.loadAllTasks) {
                        loadAllTasks(currentDate);
                    }
                    if (window.loadCompletedTasks) {
                        loadCompletedTasks(currentDate);
                    }
                }
            } catch (error) {
                showAlert('Failed to delete tasks', 'error');
            }
        }
    );
}

async function clearCompletedTasks() {
    showConfirmation(
        'Move Completed Tasks',
        'Are you sure you want to move all completed tasks back to ongoing status?',
        async () => {
            try {
                const params = new URLSearchParams();
                params.append('action', 'clear_completed');
                
                const response = await fetch('api/tasks.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: params
                });
                
                const data = await response.json();
                
                if (data.success) {
                    loadTasks(currentDate);
                    updateStats();
                    showAlert('All completed tasks moved to ongoing successfully!');
                    
                    if (window.loadAllTasks) {
                        loadAllTasks(currentDate);
                    }
                    if (window.loadCompletedTasks) {
                        loadCompletedTasks(currentDate);
                    }
                }
            } catch (error) {
                showAlert('Failed to clear completed tasks', 'error');
            }
        },
        'warning'
    );
}

async function handleLogout() {
    showConfirmation(
        'Logout',
        'Are you sure you want to logout?',
        async () => {
            try {
                const params = new URLSearchParams();
                params.append('action', 'logout');
                
                const response = await fetch('api/auth.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: params
                });
                
                const data = await response.json();
                
                if (data.success) {
                    showAlert('Logged out successfully!');
                    setTimeout(() => {
                        window.location.href = 'login.php';
                    }, 1000);
                } else {
                    showAlert('Logout failed', 'error');
                }
            } catch (error) {
                showAlert('Logout failed', 'error');
            }
        },
        'warning'
    );
}

function updateCurrentDateDisplay() {
    const dateDisplay = document.getElementById('currentDate');
    if (dateDisplay) {
        dateDisplay.textContent = new Date().toLocaleDateString('en-US', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
    }
}

window.addEventListener('resize', () => {
    renderDateNavigation();
});