<?php 
$pageTitle = 'Manage Subscriptions - Admin';
require_once __DIR__ . '/../layouts/header.php'; 
?>

<style>
    .payment-card {
        background: var(--white);
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 20px;
        border: 2px solid var(--taupe-light);
        transition: all 0.3s ease;
    }
    
    .payment-card:hover {
        box-shadow: 0 8px 25px rgba(64, 224, 208, 0.2);
        border-color: var(--turquoise);
    }
    
    .payment-card.pending {
        border-left: 5px solid #ffc107;
    }
    
    .payment-card.completed {
        border-left: 5px solid #10b981;
    }
    
    .payment-card.failed {
        border-left: 5px solid #ef4444;
    }
    
    .badge-status {
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 600;
    }
</style>

<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="material-icons" style="vertical-align: middle;">payment</i> Subscription Management</h2>
        <div>
            <span class="badge bg-warning me-2"><?= count($pendingPayments) ?> Pending</span>
            <span class="badge bg-success"><?= count($completedPayments) ?> Completed</span>
        </div>
    </div>
    
    <!-- Pending Payments -->
    <div class="card mb-4">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">
                <i class="material-icons" style="vertical-align: middle;">pending</i>
                Pending Payments (<?= count($pendingPayments) ?>)
            </h4>
        </div>
        <div class="card-body">
            <?php if (!empty($pendingPayments)): ?>
                <?php foreach ($pendingPayments as $payment): ?>
                    <div class="payment-card pending">
                        <div class="row align-items-center">
                            <div class="col-md-3">
                                <strong>User:</strong><br>
                                <span class="text-primary"><?= htmlspecialchars($payment['username']) ?></span><br>
                                <small class="text-muted"><?= htmlspecialchars($payment['email']) ?></small>
                            </div>
                            <div class="col-md-2">
                                <strong>Amount:</strong><br>
                                <span style="font-size: 1.2rem; font-weight: 700; color: var(--turquoise-dark);">
                                    <?= number_format($payment['amount'], 0) ?> CFA
                                </span>
                            </div>
                            <div class="col-md-2">
                                <strong>Date:</strong><br>
                                <?= date('Y-m-d H:i', strtotime($payment['payment_date'])) ?>
                            </div>
                            <div class="col-md-3">
                                <strong>Transaction Details:</strong><br>
                                <?php if ($payment['transaction_id']): ?>
                                    <small>ID: <?= htmlspecialchars($payment['transaction_id']) ?></small><br>
                                <?php endif; ?>
                                <?php if ($payment['fapshi_reference']): ?>
                                    <small>Ref: <?= htmlspecialchars($payment['fapshi_reference']) ?></small><br>
                                <?php endif; ?>
                                <?php if ($payment['phone_number']): ?>
                                    <small>Phone: <?= htmlspecialchars($payment['phone_number']) ?></small><br>
                                <?php endif; ?>
                                <?php if ($payment['payer_name']): ?>
                                    <small>Name: <?= htmlspecialchars($payment['payer_name']) ?></small>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-2 text-end">
                                <form method="POST" action="<?= UrlHelper::to('/admin/subscriptions/' . $payment['id'] . '/activate') ?>" style="display: inline;">
                                    <button type="submit" class="btn btn-success btn-sm mb-2" onclick="return confirm('Activate subscription for this user?')">
                                        <i class="material-icons" style="font-size: 18px; vertical-align: middle;">check_circle</i> Activate
                                    </button>
                                </form>
                                <br>
                                <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#rejectModal<?= $payment['id'] ?>">
                                    <i class="material-icons" style="font-size: 18px; vertical-align: middle;">cancel</i> Reject
                                </button>
                            </div>
                        </div>
                        <?php if ($payment['notes']): ?>
                            <div class="mt-2">
                                <small class="text-muted"><strong>Notes:</strong> <?= htmlspecialchars($payment['notes']) ?></small>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Reject Modal -->
                    <div class="modal fade" id="rejectModal<?= $payment['id'] ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header bg-danger text-white">
                                    <h5 class="modal-title">Reject Payment</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <form method="POST" action="<?= UrlHelper::to('/admin/subscriptions/' . $payment['id'] . '/reject') ?>">
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Rejection Reason</label>
                                            <textarea class="form-control" name="rejection_reason" rows="3" required placeholder="Enter reason for rejection..."></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-danger">Reject Payment</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="alert alert-info text-center">
                    <i class="material-icons" style="font-size: 48px; margin-bottom: 15px;">info</i>
                    <p class="mb-0">No pending payments at the moment.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Completed Payments -->
    <div class="card">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">
                <i class="material-icons" style="vertical-align: middle;">check_circle</i>
                Recent Completed Payments
            </h4>
        </div>
        <div class="card-body">
            <?php if (!empty($completedPayments)): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Amount</th>
                                <th>Date</th>
                                <th>Transaction ID</th>
                                <th>Phone</th>
                                <th>Name</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($completedPayments as $payment): ?>
                                <tr>
                                    <td>
                                        <strong><?= htmlspecialchars($payment['username']) ?></strong><br>
                                        <small class="text-muted"><?= htmlspecialchars($payment['email']) ?></small>
                                    </td>
                                    <td><strong><?= number_format($payment['amount'], 0) ?> CFA</strong></td>
                                    <td><?= date('Y-m-d H:i', strtotime($payment['payment_date'])) ?></td>
                                    <td><?= htmlspecialchars($payment['transaction_id'] ?? 'N/A') ?></td>
                                    <td><?= htmlspecialchars($payment['phone_number'] ?? 'N/A') ?></td>
                                    <td><?= htmlspecialchars($payment['payer_name'] ?? 'N/A') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info text-center">
                    <i class="material-icons" style="font-size: 48px; margin-bottom: 15px;">info</i>
                    <p class="mb-0">No completed payments yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
