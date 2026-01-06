<?php 
$pageTitle = 'View Document - The Guide - Revise';
require_once __DIR__ . '/../layouts/header.php'; 
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><?= htmlspecialchars($item['title']) ?></h4>
        <div>
            <?php if ($hasSubscription): ?>
                <a href="<?= UrlHelper::to('/download/' . $type . '/' . $item['id']) ?>" class="btn btn-success">
                    <i class="material-icons" style="font-size: 18px; vertical-align: middle;">download</i> Download
                </a>
            <?php else: ?>
                <button class="btn btn-secondary" disabled>
                    <i class="material-icons" style="font-size: 18px; vertical-align: middle;">lock</i> Subscribe to Download
                </button>
            <?php endif; ?>
        </div>
    </div>
    <div class="card-body">
        <?php if ($item['description']): ?>
            <p class="text-muted mb-3"><?= nl2br(htmlspecialchars($item['description'])) ?></p>
        <?php endif; ?>
        
        <?php if ($item['file_type'] === 'pdf' && !empty($item['file_path'])): ?>
            <div class="<?= $hasSubscription ? '' : 'no-screenshot' ?>" style="position: relative; width: 100%; min-height: 600px;">
                <div style="width: 100%; height: 800px; border: 2px solid var(--taupe-light); border-radius: 12px; overflow: hidden; background: #f5f5f5; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                    <iframe src="<?= UrlHelper::to('/file/' . htmlspecialchars($item['file_path'])) ?>#toolbar=0&navpanes=0&scrollbar=0" 
                            style="width: 100%; height: 100%; border: none;" 
                            class="<?= $hasSubscription ? '' : 'no-screenshot' ?>"
                            frameborder="0"
                            id="pdfViewer"
                            type="application/pdf"
                            allowfullscreen></iframe>
                </div>
                <p class="text-muted mt-3 text-center">
                    <a href="<?= UrlHelper::to('/file/' . htmlspecialchars($item['file_path'])) ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                        <i class="material-icons" style="font-size: 16px; vertical-align: middle;">open_in_new</i> Open in New Tab
                    </a>
                </p>
            </div>
        <?php elseif ($item['file_type'] === 'image' && !empty($item['file_path'])): ?>
            <div class="<?= $hasSubscription ? '' : 'no-screenshot' ?>" style="position: relative; text-align: center;">
                <img src="<?= UrlHelper::to('/file/' . htmlspecialchars($item['file_path'])) ?>" 
                     class="img-fluid <?= $hasSubscription ? '' : 'no-screenshot' ?>" 
                     alt="<?= htmlspecialchars($item['title']) ?>"
                     style="max-width: 100%; height: auto; border: 2px solid var(--taupe-light); border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
            </div>
        <?php elseif ($type === 'mock_question' && $item['question_text']): ?>
            <div class="mb-4">
                <h5>Question:</h5>
                <div class="p-3 bg-light rounded <?= $hasSubscription ? '' : 'no-screenshot' ?>">
                    <?= nl2br(htmlspecialchars($item['question_text'])) ?>
                </div>
            </div>
            <?php if ($item['answer_text']): ?>
                <div>
                    <h5>Answer:</h5>
                    <div class="p-3 bg-light rounded <?= $hasSubscription ? '' : 'no-screenshot' ?>">
                        <?= nl2br(htmlspecialchars($item['answer_text'])) ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
        
        <?php if (!$hasSubscription): ?>
            <div class="alert alert-warning mt-3">
                <i class="material-icons">info</i> 
                <strong>Free Preview:</strong> You can view this content but cannot download it. 
                <a href="<?= UrlHelper::to('/subscription') ?>" class="alert-link">Subscribe now</a> to unlock downloads for only 2000 CFA per year.
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Handle PDF viewer loading
document.addEventListener('DOMContentLoaded', function() {
    const iframe = document.getElementById('pdfViewer');
    if (iframe) {
        // Check if PDF loads successfully
        iframe.addEventListener('load', function() {
            console.log('PDF loaded successfully');
        });
        
        // If iframe fails to load, show message
        iframe.addEventListener('error', function() {
            const pdfUrl = iframe.src.replace('#toolbar=0&navpanes=0&scrollbar=0', '');
            iframe.parentElement.innerHTML = '<div class="alert alert-warning text-center p-5" style="border-radius: 15px;"><i class="material-icons" style="font-size: 48px; color: var(--turquoise);">error</i><p class="mt-3" style="font-size: 1.1rem;">Unable to display PDF in this browser. <br><a href="' + pdfUrl + '" target="_blank" class="btn btn-primary mt-3" style="border-radius: 10px; padding: 12px 24px;"><i class="material-icons" style="font-size: 20px; vertical-align: middle;">open_in_new</i> Open in New Tab</a></p></div>';
        });
        
        // Fallback: if PDF doesn't load after 5 seconds, show alternative
        setTimeout(function() {
            if (iframe && iframe.contentDocument && iframe.contentDocument.body && iframe.contentDocument.body.innerHTML.trim() === '') {
                const pdfUrl = iframe.src.replace('#toolbar=0&navpanes=0&scrollbar=0', '');
                iframe.parentElement.innerHTML = '<div class="alert alert-info text-center p-5" style="border-radius: 15px;"><i class="material-icons" style="font-size: 48px; color: var(--turquoise);">info</i><p class="mt-3" style="font-size: 1.1rem;">Click below to view the PDF in a new window.<br><a href="' + pdfUrl + '" target="_blank" class="btn btn-primary mt-3" style="border-radius: 10px; padding: 12px 24px;"><i class="material-icons" style="font-size: 20px; vertical-align: middle;">open_in_new</i> Open PDF</a></p></div>';
            }
        }, 5000);
    }
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
