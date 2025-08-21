<?php include 'includes/header.php'; ?>

<div class="dashboard-header">
    <div class="welcome-text">
        <h1 id="welcomeText">Welcome back!</h1>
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

<div class="dashboard-grid">
    <div class="main-panel">
        <div class="priority-stats">
            <div class="stat-card high">
                <div class="stat-number" id="highCount">0</div>
                <div class="stat-label">High</div>
            </div>
            <div class="stat-card medium">
                <div class="stat-number" id="mediumCount">0</div>
                <div class="stat-label">Medium</div>
            </div>
            <div class="stat-card low">
                <div class="stat-number" id="lowCount">0</div>
                <div class="stat-label">Low</div>
            </div>
        </div>
    </div>
    
    <div class="task-panels">
        <div class="task-panel">
            <div class="panel-header">
                <h3 class="panel-title">On Going Task</h3>
                <button class="delete-all-btn">Delete All Task</button>
            </div>
            <div class="task-list" id="ongoingTasks"></div>
        </div>
        
        <div class="task-panel">
            <div class="panel-header">
                <h3 class="panel-title">Completed Task</h3>
                <button class="clear-completed-btn">Clear Completed Task</button>
            </div>
            <div class="task-list" id="completedTasks"></div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>