<?php include 'includes/header.php'; ?>

<div class="dashboard-header">
    <div class="welcome-text">
        <h1>My Tasks</h1>
        <div class="current-date" id="currentDate"></div>
    </div>
</div>

<div class="date-navigation">
    <div class="date-carousel">
        <button class="date-nav-btn prev">←</button>
        <div class="date-header">
            <div class="month-year"></div>
            <div class="date-grid" id="dateGrid"></div>
        </div>
        <button class="date-nav-btn next">→</button>
    </div>
</div>

<div class="add-task-section">
    <button class="add-task-btn" id="addTaskBtn">Add Task</button>
</div>

<div class="main-panel">
    <div class="task-panel">
        <div class="panel-header">
            <h3 class="panel-title">My Tasks (Ongoing)</h3>
            <button class="delete-all-btn">Delete All Tasks</button>
        </div>
        <div class="task-controls">
            <div class="items-per-page">
                <label for="itemsPerPage">Show:</label>
                <select id="itemsPerPage" class="items-per-page-select">
                    <option value="5">5 tasks</option>
                    <option value="10">10 tasks</option>
                    <option value="15">15 tasks</option>
                </select>
            </div>
        </div>
        <div class="task-list" id="allTasks"></div>
    </div>
</div>

<script>
    (function() {
        let pageAllTasks = [];
        let pageSelectedDate = null;
        let pageCurrentPage = 1;
        let pageItemsPerPage = 5;

        function loadAllTasksPage(date = null) {
            pageSelectedDate = date;
            pageCurrentPage = 1;
            
            let url = 'api/tasks.php?action=get';
            if (date) {
                url += `&date=${date}`;
            }
            
            fetch(url)
                .then(response => response.text())
                .then(text => {
                    const data = JSON.parse(text);
                    if (data.success) {
                        let tasksToShow = data.tasks.filter(task => 
                            task.status === 'ongoing' || task.status === 'late'
                        );
                        
                        const urlParams = new URLSearchParams(window.location.search);
                        const searchTerm = urlParams.get('search');

                        if (searchTerm) {
                            tasksToShow = tasksToShow.filter(task => 
                                task.title.toLowerCase().includes(searchTerm.toLowerCase())
                            );
                        }
                        
                        pageAllTasks = tasksToShow;
                        window.allTasks = tasksToShow;
                        renderPageMyTasks(searchTerm);
                    }
                })
                .catch(error => console.error('Failed to load tasks:', error));
        }
        
        function renderPageMyTasks(searchTerm = null) {
            const container = document.getElementById('allTasks');
            if (!container) return;

            const totalItems = pageAllTasks.length;
            const totalPages = Math.ceil(totalItems / pageItemsPerPage);
            const startIndex = (pageCurrentPage - 1) * pageItemsPerPage;
            const endIndex = startIndex + pageItemsPerPage;
            const currentPageItems = pageAllTasks.slice(startIndex, endIndex);
            
            if (totalItems === 0) {
                if (searchTerm) {
                    const safeSearchTerm = searchTerm.replace(/</g, "&lt;").replace(/>/g, "&gt;");
                    container.innerHTML = `<div class="empty-state">Tugas tidak ditemukan untuk pencarian: "<strong>${safeSearchTerm}</strong>"</div>`;
                } else {
                    container.innerHTML = '<div class="empty-state">No ongoing tasks yet</div>';
                }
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
                            <span class="task-status-badge status-${task.status}">${getPageStatusDisplayText(task.status)}</span>
                            <span class="task-date">${window.formatDate ? window.formatDate(task.task_date) : task.task_date}</span>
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
                        <button class="pagination-btn" onclick="window.goToMyTasksPage(${pageCurrentPage - 1})" ${pageCurrentPage === 1 ? 'disabled' : ''}>‹</button>
                `;
                
                for (let i = 1; i <= totalPages; i++) {
                    paginationHtml += `<button class="pagination-btn ${i === pageCurrentPage ? 'active' : ''}" onclick="window.goToMyTasksPage(${i})">${i}</button>`;
                }
                
                paginationHtml += `
                        <button class="pagination-btn" onclick="window.goToMyTasksPage(${pageCurrentPage + 1})" ${pageCurrentPage === totalPages ? 'disabled' : ''}>›</button>
                        <div class="pagination-info">Showing ${startIndex + 1}-${Math.min(endIndex, totalItems)} of ${totalItems}</div>
                    </div>
                `;
            }

            container.innerHTML = tasksHtml + paginationHtml;
        }

        function getPageStatusDisplayText(status) {
            switch(status) {
                case 'ongoing': return 'ongoing';
                case 'completed': return 'completed';
                case 'late': return 'late';
                case 'completed_late': return 'completed late';
                default: return status;
            }
        }

        window.goToMyTasksPage = function(page) {
            if (page < 1 || page > Math.ceil(pageAllTasks.length / pageItemsPerPage)) return;
            pageCurrentPage = page;
            renderPageMyTasks();
        };

        window.loadAllTasks = function(date = null) {
            loadAllTasksPage(date);
        };

        document.addEventListener('DOMContentLoaded', function() {
            if (window.loadUserProfile) {
                window.loadUserProfile();
            }
            loadAllTasksPage();
        });

        document.getElementById('itemsPerPage').addEventListener('change', function() {
            pageItemsPerPage = parseInt(this.value);
            pageCurrentPage = 1;
            renderPageMyTasks();
        });
    })();
</script>

<?php include 'includes/footer.php'; ?>