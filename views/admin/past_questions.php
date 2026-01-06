<?php 
$pageTitle = 'Manage Past Questions - Admin';
require_once __DIR__ . '/../layouts/header.php'; 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="material-icons" style="vertical-align: middle;">description</i> Manage Past Questions</h2>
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
                        <th>Title</th>
                        <th>Category</th>
                        <th>Year</th>
                        <th>Type</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($questions as $question): ?>
                        <tr>
                            <td><?= htmlspecialchars($question['title']) ?></td>
                            <td>
                                <span class="badge bg-info"><?= htmlspecialchars($question['category_name'] ?? 'N/A') ?></span>
                            </td>
                            <td><?= $question['year'] ?? 'N/A' ?></td>
                            <td><span class="badge bg-primary"><?= strtoupper($question['file_type']) ?></span></td>
                            <td>
                                <button class="btn btn-sm btn-warning" onclick="editQuestion(<?= htmlspecialchars(json_encode($question)) ?>)">
                                    <i class="material-icons" style="font-size: 18px;">edit</i>
                                </button>
                                <a href="<?= UrlHelper::to('/admin/past-questions/delete/' . $question['id']) ?>" 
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
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Past Question</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="questionForm" method="POST" enctype="multipart/form-data" action="<?= UrlHelper::to('/admin/past-questions/create') ?>">
                <div class="modal-body">
                    <input type="hidden" id="questionId" name="id">
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select class="form-select" name="category_id" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?> (<?= $cat['type'] ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Exam Type</label>
                        <select class="form-select" name="exam_type" required>
                            <option value="">Select Exam Type</option>
                            <option value="HND">HND</option>
                            <option value="BTS">BTS</option>
                            <option value="GCE_A_Level">GCE A'Level</option>
                            <option value="GCE_O_Level">GCE O'Level</option>
                            <option value="BAC">BAC</option>
                            <option value="Probatoire">Probatoire</option>
                            <option value="CAP">CAP</option>
                            <option value="BEPC">BEPC</option>
                            <option value="FSLC">FSLC</option>
                            <option value="CEP">CEP</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" class="form-control" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Year</label>
                        <input type="number" class="form-control" name="year" min="2000" max="2099">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">File Type</label>
                        <select class="form-select" name="file_type" required>
                            <option value="pdf">PDF</option>
                            <option value="image">Image</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">File</label>
                        <input type="file" class="form-control" name="file" accept=".pdf,.jpg,.jpeg,.png" id="fileInput">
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
let isEdit = false;
function editQuestion(question) {
    isEdit = true;
    document.getElementById('modalTitle').textContent = 'Edit Past Question';
    document.getElementById('questionId').value = question.id;
    document.querySelector('select[name="category_id"]').value = question.category_id;
    document.querySelector('select[name="exam_type"]').value = question.exam_type || '';
    document.querySelector('input[name="title"]').value = question.title;
    document.querySelector('textarea[name="description"]').value = question.description || '';
    document.querySelector('input[name="year"]').value = question.year || '';
    document.querySelector('select[name="file_type"]').value = question.file_type;
    document.getElementById('fileInput').required = false;
    document.getElementById('questionForm').action = '<?= UrlHelper::to('/admin/past-questions/update') ?>/' + question.id;
    new bootstrap.Modal(document.getElementById('createModal')).show();
}

document.getElementById('createModal').addEventListener('hidden.bs.modal', function() {
    isEdit = false;
    document.getElementById('modalTitle').textContent = 'Add Past Question';
    document.getElementById('questionForm').reset();
    document.getElementById('questionForm').action = '<?= UrlHelper::to('/admin/past-questions/create') ?>';
    document.getElementById('fileInput').required = true;
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
