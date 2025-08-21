<?php include 'includes/header.php'; ?>

<div class="dashboard-header">
    <div class="welcome-text">
        <h1>Completed Tasks</h1>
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

<div class="main-panel">
    <div class="task-panel">
        <div class="panel-header">
            <h3 class="panel-title">Completed Tasks</h3>
            <button class="clear-completed-btn">Move Back to Ongoing</button>
        </div>
        <div class="task-controls">
            <div class="items-per-page">
                <label for="itemsPerPageCompleted">Show:</label>
                <select id="itemsPerPageCompleted" class="items-per-page-select">
                    <option value="5">5 tasks</option>
                    <option value="10">10 tasks</option>
                    <option value="15">15 tasks</option>
                </select>
            </div>
        </div>
        <div class="task-list" id="completedTasksList"></div>
    </div>
</div>

<script>
    (function() {
        let pageCompletedTasks = [];
        let pageSelectedDate = null;
        let pageCurrentPage = 1;
        let pageItemsPerPage = 5;

        function loadCompletedTasksPage(date = null) {
            pageSelectedDate = date;
            pageCurrentPage = 1;
            
            fetch(`api/tasks.php?action=get${date ? `&date=${date}` : ''}`)
                .then(response => response.text())
                .then(text => {
                    const data = JSON.parse(text);
                    if (data.success) {
                        let tasksToShow = data.tasks.filter(task => 
                            task.status === 'completed' || task.status === 'completed_late'
                        );

                        pageCompletedTasks = tasksToShow;
                        window.completedTasksList = tasksToShow;
                        renderPageCompletedTasks();
                    }
                })
                .catch(error => console.error('Failed to load completed tasks:', error));
        }
        
        function renderPageCompletedTasks() {
            const container = document.getElementById('completedTasksList');
            if (!container) return;

            const totalItems = pageCompletedTasks.length;
            const totalPages = Math.ceil(totalItems / pageItemsPerPage);
            const startIndex = (pageCurrentPage - 1) * pageItemsPerPage;
            const endIndex = startIndex + pageItemsPerPage;
            const currentPageItems = pageCompletedTasks.slice(startIndex, endIndex);
            
            if (totalItems === 0) {
                container.innerHTML = '<div class="empty-state">No completed tasks yet</div>';
                return;
            }

            const tasksHtml = currentPageItems.map(task => `
                <div class="task-item ${task.priority.toLowerCase()} ${task.status}">
                    <input type="checkbox" class="task-checkbox" 
                           data-task-id="${task.id}" 
                           checked>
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
                        <button class="pagination-btn" onclick="window.goToCompletedPage(${pageCurrentPage - 1})" ${pageCurrentPage === 1 ? 'disabled' : ''}>‹</button>
                `;
                
                for (let i = 1; i <= totalPages; i++) {
                    paginationHtml += `<button class="pagination-btn ${i === pageCurrentPage ? 'active' : ''}" onclick="window.goToCompletedPage(${i})">${i}</button>`;
                }
                
                paginationHtml += `
                        <button class="pagination-btn" onclick="window.goToCompletedPage(${pageCurrentPage + 1})" ${pageCurrentPage === totalPages ? 'disabled' : ''}>›</button>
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

        window.goToCompletedPage = function(page) {
            if (page < 1 || page > Math.ceil(pageCompletedTasks.length / pageItemsPerPage)) return;
            pageCurrentPage = page;
            renderPageCompletedTasks();
        };

        window.loadCompletedTasks = function(date = null) {
            loadCompletedTasksPage(date);
        };

        document.addEventListener('DOMContentLoaded', function() {
            if (window.loadUserProfile) {
                window.loadUserProfile();
            }
            loadCompletedTasksPage();
        });

        document.getElementById('itemsPerPageCompleted').addEventListener('change', function() {
            pageItemsPerPage = parseInt(this.value);
            pageCurrentPage = 1;
            renderPageCompletedTasks();
        });
    })();
</script>

<?php include 'includes/footer.php'; ?>