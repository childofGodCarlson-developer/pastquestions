<?php 
$pageTitle = 'Admin Dashboard - The Guide - Revise';
require_once __DIR__ . '/../layouts/header.php'; 
?>

<h2 class="mb-4"><i class="material-icons" style="vertical-align: middle;">dashboard</i> Admin Dashboard</h2>

<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50">Total Users</h6>
                        <h3><?= $stats['total_users'] ?></h3>
                    </div>
                    <i class="material-icons" style="font-size: 48px; opacity: 0.5;">people</i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50">Active Subscriptions</h6>
                        <h3><?= $stats['active_subscriptions'] ?></h3>
                    </div>
                    <i class="material-icons" style="font-size: 48px; opacity: 0.5;">check_circle</i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50">Past Questions</h6>
                        <h3><?= $stats['total_past_questions'] ?></h3>
                    </div>
                    <i class="material-icons" style="font-size: 48px; opacity: 0.5;">description</i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50">Mock Questions</h6>
                        <h3><?= $stats['total_mock_questions'] ?></h3>
                    </div>
                    <i class="material-icons" style="font-size: 48px; opacity: 0.5;">quiz</i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="list-group">
                    <a href="<?= UrlHelper::to('/admin/past-questions') ?>" class="list-group-item list-group-item-action">
                        <i class="material-icons" style="vertical-align: middle;">description</i> Manage Past Questions
                    </a>
                    <a href="<?= UrlHelper::to('/admin/mock-questions') ?>" class="list-group-item list-group-item-action">
                        <i class="material-icons" style="vertical-align: middle;">quiz</i> Manage Mock Questions
                    </a>
                    <a href="<?= UrlHelper::to('/admin/course-notes') ?>" class="list-group-item list-group-item-action">
                        <i class="material-icons" style="vertical-align: middle;">book</i> Manage Course Notes
                    </a>
                    <a href="<?= UrlHelper::to('/admin/categories') ?>" class="list-group-item list-group-item-action">
                        <i class="material-icons" style="vertical-align: middle;">folder</i> Manage Categories
                    </a>
                    <a href="<?= UrlHelper::to('/admin/users') ?>" class="list-group-item list-group-item-action">
                        <i class="material-icons" style="vertical-align: middle;">people</i> Manage Users
                    </a>
                    <a href="<?= UrlHelper::to('/admin/subscriptions') ?>" class="list-group-item list-group-item-action">
                        <i class="material-icons" style="vertical-align: middle;">payment</i> Manage Subscriptions
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Statistics</h5>
            </div>
            <div class="card-body">
                <ul class="list-group">
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Total Course Notes</span>
                        <strong><?= $stats['total_course_notes'] ?></strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Total Content Items</span>
                        <strong><?= $stats['total_past_questions'] + $stats['total_mock_questions'] + $stats['total_course_notes'] ?></strong>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
