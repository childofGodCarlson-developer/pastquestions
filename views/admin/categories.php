<?php 
$pageTitle = 'Manage Categories - Admin';
require_once __DIR__ . '/../layouts/header.php'; 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="material-icons" style="vertical-align: middle;">folder</i> Manage Categories</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
        <i class="material-icons" style="font-size: 18px; vertical-align: middle;">add</i> Add New
    </button>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $category): ?>
                        <tr>
                            <td><?= htmlspecialchars($category['name']) ?></td>
                            <td><span class="badge bg-primary"><?= $category['type'] ?></span></td>
                            <td><?= htmlspecialchars(substr($category['description'] ?? '', 0, 50)) ?>...</td>
                            <td>
                                <button class="btn btn-sm btn-warning" onclick="editCategory(<?= htmlspecialchars(json_encode($category)) ?>)">
                                    <i class="material-icons" style="font-size: 18px;">edit</i>
                                </button>
                                <a href="<?= UrlHelper::to('/admin/categories/delete/' . $category['id']) ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Are you sure?')">
                                    <i class="material-icons" style="font-size: 18px;">delete</i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Create/Edit Modal -->
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="categoryForm" method="POST" action="<?= UrlHelper::to('/admin/categories/create') ?>">
                <div class="modal-body">
                    <input type="hidden" id="categoryId" name="id">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Type</label>
                        <select class="form-select" name="type" required>
                            <option value="GCE">GCE</option>
                            <option value="HND">HND</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editCategory(category) {
    document.getElementById('modalTitle').textContent = 'Edit Category';
    document.getElementById('categoryId').value = category.id;
    document.querySelector('input[name="name"]').value = category.name;
    document.querySelector('select[name="type"]').value = category.type;
    document.querySelector('textarea[name="description"]').value = category.description || '';
    document.getElementById('categoryForm').action = '<?= UrlHelper::to('/admin/categories/update') ?>/' + category.id;
    new bootstrap.Modal(document.getElementById('createModal')).show();
}

document.getElementById('createModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('modalTitle').textContent = 'Add Category';
    document.getElementById('categoryForm').reset();
    document.getElementById('categoryForm').action = '<?= UrlHelper::to('/admin/categories/create') ?>';
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
