<?php 
$pageTitle = 'Manage Users - Admin';
require_once __DIR__ . '/../layouts/header.php'; 
?>

<h2 class="mb-4"><i class="material-icons" style="vertical-align: middle;">people</i> Manage Users</h2>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Subscription</th>
                        <th>Expiry Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= htmlspecialchars($user['username']) ?></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td>
                                <span class="badge bg-<?= $user['role'] === 'admin' ? 'danger' : 'primary' ?>">
                                    <?= ucfirst($user['role']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($user['subscription_expiry'] && strtotime($user['subscription_expiry']) > time()): ?>
                                    <span class="badge bg-success">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?= $user['subscription_expiry'] ? date('Y-m-d', strtotime($user['subscription_expiry'])) : 'N/A' ?>
                            </td>
                            <td>
                                <?php if ($user['role'] !== 'admin'): ?>
                                    <form method="POST" action="<?= UrlHelper::to('/admin/users/' . $user['id'] . '/subscription') ?>" style="display: inline;">
                                        <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Activate 1-year subscription for this user?')">
                                            <i class="material-icons" style="font-size: 18px;">check_circle</i> Activate Subscription
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
