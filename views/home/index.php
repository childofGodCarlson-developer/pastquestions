<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row mb-4">
    <div class="col-12">
        <div class="card bg-gradient-primary text-white p-4" style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);">
            <div class="card-body text-center">
                <h1 class="display-4 mb-3">Welcome to The Guide - Revise</h1>
                <p class="lead">Your comprehensive library for GCE and HND past questions, mock exams, and course notes in Cameroon</p>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="material-icons" style="font-size: 64px; color: #6366f1;">description</i>
                <h4 class="mt-3">Past Questions</h4>
                <p>Access past examination questions for both GCE and HND programs</p>
                <a href="<?= UrlHelper::to('/past-questions') ?>" class="btn btn-primary">Browse Past Questions</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="material-icons" style="font-size: 64px; color: #8b5cf6;">quiz</i>
                <h4 class="mt-3">Mock Questions</h4>
                <p>Practice with mock questions and their detailed answers</p>
                <a href="<?= UrlHelper::to('/mock-questions') ?>" class="btn btn-primary">Browse Mock Questions</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="material-icons" style="font-size: 64px; color: #10b981;">book</i>
                <h4 class="mt-3">Course Notes</h4>
                <p>Study with comprehensive summary course notes</p>
                <a href="<?= UrlHelper::to('/course-notes') ?>" class="btn btn-primary">Browse Course Notes</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="material-icons">school</i> GCE Categories</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($gceCategories)): ?>
                    <div class="list-group">
                        <?php foreach ($gceCategories as $category): ?>
                            <a href="<?= UrlHelper::to('/past-questions/category/' . $category['id']) ?>" class="list-group-item list-group-item-action">
                                <i class="material-icons" style="vertical-align: middle;">folder</i>
                                <?= htmlspecialchars($category['name']) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted">No GCE categories available yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0"><i class="material-icons">business</i> HND Categories</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($hndCategories)): ?>
                    <div class="list-group">
                        <?php foreach ($hndCategories as $category): ?>
                            <a href="<?= UrlHelper::to('/past-questions/category/' . $category['id']) ?>" class="list-group-item list-group-item-action">
                                <i class="material-icons" style="vertical-align: middle;">folder</i>
                                <?= htmlspecialchars($category['name']) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted">No HND categories available yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
