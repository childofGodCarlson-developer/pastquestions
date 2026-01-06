<?php 
$pageTitle = Language::t('mock_questions', 'Mock Questions') . ' - ' . Language::t('app_name', 'The Guide - Revise');
require_once __DIR__ . '/../layouts/header.php'; 

// Exam types are NOT translated - keep original names
$examTypes = [
    'HND' => 'HND',
    'BTS' => 'BTS',
    'GCE_A_Level' => 'GCE A\'Level',
    'GCE_O_Level' => 'GCE O\'Level',
    'BAC' => 'BAC',
    'Probatoire' => 'Probatoire',
    'CAP' => 'CAP',
    'BEPC' => 'BEPC',
    'FSLC' => 'FSLC',
    'CEP' => 'CEP'
];
?>

<style>
    /* Enhanced Beautiful Styling */
    .exam-type-btn {
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        border: 3px solid var(--turquoise);
        color: var(--turquoise-dark);
        padding: 18px 32px;
        margin: 10px;
        border-radius: 16px;
        font-weight: 700;
        font-size: 1.1rem;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        cursor: pointer;
        box-shadow: 0 4px 15px rgba(64, 224, 208, 0.25);
        position: relative;
        overflow: hidden;
    }
    
    .exam-type-btn::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }
    
    .exam-type-btn:hover::before {
        width: 300px;
        height: 300px;
    }
    
    .exam-type-btn:hover {
        background: linear-gradient(135deg, var(--turquoise) 0%, var(--turquoise-dark) 100%);
        color: var(--white);
        transform: translateY(-5px) scale(1.08);
        box-shadow: 0 10px 30px rgba(64, 224, 208, 0.5);
        border-color: var(--turquoise-dark);
    }
    
    .exam-type-btn.active {
        background: linear-gradient(135deg, var(--turquoise) 0%, var(--turquoise-dark) 100%);
        color: var(--white);
        border-color: var(--turquoise-dark);
        transform: scale(1.05);
        box-shadow: 0 8px 25px rgba(64, 224, 208, 0.4);
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0%, 100% { box-shadow: 0 8px 25px rgba(64, 224, 208, 0.4); }
        50% { box-shadow: 0 8px 35px rgba(64, 224, 208, 0.6); }
    }
    
    .subject-btn {
        background: linear-gradient(135deg, var(--taupe-light) 0%, var(--white) 100%);
        border: 2px solid var(--taupe);
        color: var(--dark);
        padding: 12px 24px;
        margin: 8px;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(212, 197, 185, 0.2);
    }
    
    .subject-btn:hover {
        background: linear-gradient(135deg, var(--taupe) 0%, var(--taupe-dark) 100%);
        color: var(--white);
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 6px 20px rgba(212, 197, 185, 0.4);
    }
    
    .subject-btn.active {
        background: linear-gradient(135deg, var(--taupe-dark) 0%, var(--taupe) 100%);
        color: var(--white);
        border-color: var(--taupe-dark);
        transform: scale(1.05);
    }
    
    .question-card {
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        border: 2px solid var(--taupe-light);
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 20px;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        animation: fadeInUp 0.6s ease;
        position: relative;
        overflow: hidden;
    }
    
    .question-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(64, 224, 208, 0.1), transparent);
        transition: left 0.5s;
    }
    
    .question-card:hover::before {
        left: 100%;
    }
    
    .question-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 15px 40px rgba(64, 224, 208, 0.3);
        border-color: var(--turquoise);
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .selection-section {
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        border-radius: 25px;
        padding: 40px;
        margin-bottom: 40px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        animation: fadeIn 0.6s ease;
        border: 2px solid var(--taupe-light);
    }
    
    @keyframes fadeIn {
        from { 
            opacity: 0; 
            transform: scale(0.95);
        }
        to { 
            opacity: 1;
            transform: scale(1);
        }
    }
    
    .questions-section {
        animation: fadeIn 0.6s ease;
    }
    
    .file-icon {
        font-size: 64px;
        color: var(--turquoise);
        margin-right: 20px;
        animation: float 3s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }
    
    .page-title {
        background: linear-gradient(135deg, var(--turquoise) 0%, var(--turquoise-dark) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-weight: 800;
        font-size: 2.5rem;
        margin-bottom: 30px;
        text-align: center;
    }
    
    .btn-primary, .btn-success {
        border-radius: 12px;
        padding: 12px 28px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    
    .btn-primary:hover, .btn-success:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    }
    
    .loading-spinner {
        display: none;
        text-align: center;
        padding: 60px;
    }
    
    .spinner-border {
        width: 4rem;
        height: 4rem;
        border-width: 0.4rem;
    }
</style>

<div class="container my-5">
    <h1 class="page-title">
        <i class="material-icons" style="vertical-align: middle; font-size: 3rem; color: var(--turquoise);">quiz</i>
        <?= Language::t('mock_questions', 'Mock Questions') ?>
    </h1>
    
    <!-- Exam Type Selection -->
    <div class="selection-section">
        <h3 class="mb-4 text-center" style="color: var(--turquoise-dark); font-weight: 700;">
            <i class="material-icons" style="vertical-align: middle; font-size: 2rem;">category</i>
            <?= Language::t('select_exam_type', 'Select Exam Type') ?>
        </h3>
        <div class="d-flex flex-wrap justify-content-center">
            <?php foreach ($examTypes as $key => $label): ?>
                <button class="exam-type-btn <?= ($examType === $key) ? 'active' : '' ?>" 
                        onclick="selectExamType('<?= $key ?>')">
                    <?= htmlspecialchars($label) ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>
    
    <!-- Subject/Course Selection (shown after exam type is selected) -->
    <?php if ($examType && !empty($availableCategories)): ?>
        <div class="selection-section" id="subjectSelection" style="animation: fadeInUp 0.5s ease;">
            <h3 class="mb-4 text-center" style="color: var(--taupe-dark); font-weight: 700;">
                <i class="material-icons" style="vertical-align: middle; font-size: 2rem;">subject</i>
                <?= Language::getCurrentLanguage() === 'fr' ? 'Sélectionner le Sujet/Cours' : 'Select Subject/Course' ?>
            </h3>
            <div class="d-flex flex-wrap justify-content-center">
                <?php foreach ($availableCategories as $category): ?>
                    <button class="subject-btn <?= (!empty($categoryId) && $categoryId == $category['id']) ? 'active' : '' ?>" 
                            onclick="selectCategory(<?= $category['id'] ?>)">
                        <?= htmlspecialchars($category['name']) ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
    <?php elseif ($examType && empty($availableCategories)): ?>
        <div class="alert alert-info text-center" style="border-radius: 15px; padding: 30px;">
            <i class="material-icons" style="font-size: 48px; margin-bottom: 15px;">info</i>
            <h5><?= Language::getCurrentLanguage() === 'fr' ? 'Aucun sujet/cours disponible pour ce type d\'examen' : 'No subjects/courses available for this exam type' ?></h5>
        </div>
    <?php endif; ?>
    
    <!-- Loading Spinner -->
    <div class="loading-spinner" id="loadingSpinner">
        <div class="spinner-border text-primary" role="status" style="color: var(--turquoise) !important;">
            <span class="visually-hidden"><?= Language::t('loading', 'Loading...') ?></span>
        </div>
    </div>
    
    <!-- Questions List (shown after subject/course is selected) -->
    <?php if ($examType && !empty($categoryId)): ?>
        <div class="questions-section" id="questionsSection">
            <?php if (!empty($questions)): ?>
                <div class="text-center mb-4">
                    <h3 style="color: var(--turquoise-dark); font-weight: 700;">
                        <i class="material-icons" style="vertical-align: middle; font-size: 2rem;">list</i>
                        <?= count($questions) ?> <?= Language::getCurrentLanguage() === 'fr' ? 'Questions trouvées' : 'Questions Found' ?>
                    </h3>
                </div>
                <div class="row">
                    <?php foreach ($questions as $index => $question): ?>
                        <div class="col-12 mb-3" style="animation-delay: <?= $index * 0.1 ?>s;">
                            <div class="question-card">
                                <div class="d-flex align-items-center">
                                    <div class="file-icon">
                                        <?php if ($question['file_type'] === 'pdf'): ?>
                                            <i class="material-icons">picture_as_pdf</i>
                                        <?php elseif ($question['file_type'] === 'image'): ?>
                                            <i class="material-icons">image</i>
                                        <?php else: ?>
                                            <i class="material-icons">description</i>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h4 style="color: var(--dark); margin-bottom: 12px; font-weight: 700;">
                                            <?= htmlspecialchars($question['title']) ?>
                                        </h4>
                                        <?php if (isset($question['category_name'])): ?>
                                            <span class="badge me-2 mb-2" style="background: var(--turquoise) !important; padding: 8px 16px; font-size: 0.9rem; font-weight: 600;">
                                                <?= htmlspecialchars($question['category_name']) ?>
                                            </span>
                                        <?php endif; ?>
                                        <?php if ($question['question_text']): ?>
                                            <p class="text-muted mb-2" style="font-size: 1.1rem; line-height: 1.6;">
                                                <?= htmlspecialchars(substr($question['question_text'], 0, 200)) ?>
                                                <?= strlen($question['question_text']) > 200 ? '...' : '' ?>
                                            </p>
                                        <?php endif; ?>
                                        <div class="d-flex align-items-center">
                                            <?php if ($question['file_type'] !== 'none'): ?>
                                                <span class="badge me-2" style="background: var(--turquoise) !important; padding: 8px 16px; font-size: 0.9rem; font-weight: 600;">
                                                    <?= strtoupper($question['file_type']) ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="badge me-2" style="background: var(--taupe) !important; padding: 8px 16px; font-size: 0.9rem; font-weight: 600;">TEXT</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="ms-4">
                                        <a href="<?= UrlHelper::to('/view/mock_question/' . $question['id']) ?>" 
                                           class="btn btn-primary me-2">
                                            <i class="material-icons" style="font-size: 20px; vertical-align: middle;">visibility</i>
                                            <?= Language::t('view', 'View') ?>
                                        </a>
                                        <?php if ($this->hasActiveSubscription()): ?>
                                            <?php if ($question['file_type'] !== 'none'): ?>
                                                <a href="<?= UrlHelper::to('/download/mock_question/' . $question['id']) ?>" 
                                                   class="btn btn-success">
                                                    <i class="material-icons" style="font-size: 20px; vertical-align: middle;">download</i>
                                                    <?= Language::t('download', 'Download') ?>
                                                </a>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <?php if ($question['file_type'] !== 'none'): ?>
                                                <button class="btn btn-secondary" 
                                                        onclick="showPaymentModal()">
                                                    <i class="material-icons" style="font-size: 20px; vertical-align: middle;">lock</i>
                                                    <?= Language::t('subscribe_to_download', 'Subscribe to Download') ?>
                                                </button>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-info text-center" style="background: linear-gradient(135deg, var(--turquoise-light) 0%, var(--white) 100%); border: 2px solid var(--turquoise); border-radius: 20px; padding: 40px;">
                    <i class="material-icons" style="font-size: 64px; margin-bottom: 20px; color: var(--turquoise);">info</i>
                    <h4 style="color: var(--dark); font-weight: 700;">
                        <?= Language::getCurrentLanguage() === 'fr' ? 'Aucune question trouvée pour ce sujet/cours' : 'No questions found for this subject/course' ?>
                    </h4>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header" style="background: linear-gradient(135deg, var(--turquoise) 0%, var(--turquoise-dark) 100%); color: var(--white); padding: 25px;">
                <h4 class="modal-title" style="font-weight: 700;">
                    <i class="material-icons" style="vertical-align: middle; font-size: 28px;">payment</i>
                    <?= Language::t('yearly_subscription', 'Yearly Subscription') ?>
                </h4>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="padding: 30px;">
                <div class="text-center mb-4">
                    <h2 style="color: var(--turquoise-dark); font-weight: 800; font-size: 2.5rem;">
                        <?= Language::t('subscription_fee', '2000 CFA') ?>
                    </h2>
                    <p class="text-muted" style="font-size: 1.1rem;"><?= Language::t('per_year', 'Per Year') ?></p>
                </div>
                
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <div class="alert alert-warning" style="border-radius: 15px; padding: 20px;">
                        <i class="material-icons" style="font-size: 32px; vertical-align: middle;">warning</i>
                        <?= Language::getCurrentLanguage() === 'fr' 
                            ? 'Vous devez vous connecter pour effectuer un paiement.' 
                            : 'You must be logged in to make a payment.' ?>
                        <br><br>
                        <a href="<?= UrlHelper::to('/login') ?>" class="btn btn-primary me-2">
                            <?= Language::t('login', 'Login') ?>
                        </a>
                        <a href="<?= UrlHelper::to('/register') ?>" class="btn btn-secondary">
                            <?= Language::t('register', 'Register') ?>
                        </a>
                    </div>
                <?php else: ?>
                    <form method="POST" action="<?= UrlHelper::to('/payment/fapshi/initiate') ?>" id="paymentForm">
                        <div class="mb-3">
                            <label class="form-label" style="font-weight: 600;">
                                <i class="material-icons" style="font-size: 18px; vertical-align: middle;">person</i>
                                <?= Language::getCurrentLanguage() === 'fr' ? 'Nom complet' : 'Full Name' ?>
                            </label>
                            <input type="text" class="form-control" name="payer_name" required 
                                   placeholder="<?= Language::getCurrentLanguage() === 'fr' ? 'Entrez votre nom complet' : 'Enter your full name' ?>"
                                   style="border-radius: 10px; padding: 12px;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" style="font-weight: 600;">
                                <i class="material-icons" style="font-size: 18px; vertical-align: middle;">phone</i>
                                <?= Language::getCurrentLanguage() === 'fr' ? 'Numéro de téléphone' : 'Phone Number' ?>
                            </label>
                            <input type="tel" class="form-control" name="phone_number" required 
                                   placeholder="<?= Language::getCurrentLanguage() === 'fr' ? 'Ex: 237 6XX XXX XXX' : 'Ex: 237 6XX XXX XXX' ?>"
                                   pattern="[0-9+\s]+"
                                   style="border-radius: 10px; padding: 12px;">
                            <small class="text-muted">
                                <?= Language::getCurrentLanguage() === 'fr' ? 'Format: 237 6XX XXX XXX (Mobile Money)' : 'Format: 237 6XX XXX XXX (Mobile Money)' ?>
                            </small>
                        </div>
                        <div class="alert alert-info" style="border-radius: 15px; padding: 20px;">
                            <i class="material-icons" style="font-size: 24px; vertical-align: middle;">info</i>
                            <?= Language::getCurrentLanguage() === 'fr' 
                                ? 'Après le paiement réussi via FAPSHI, votre abonnement sera activé par l\'administrateur dans les 5 à 30 minutes.' 
                                : 'After successful payment via FAPSHI, your subscription will be activated by the administrator within 5 to 30 minutes.' ?>
                        </div>
                        <button type="submit" class="btn btn-primary w-100" style="padding: 15px; font-size: 1.1rem; font-weight: 700; border-radius: 12px;">
                            <i class="material-icons" style="font-size: 24px; vertical-align: middle;">payment</i>
                            <?= Language::getCurrentLanguage() === 'fr' ? 'Payer 2000 FCFA avec FAPSHI' : 'Pay 2000 CFA with FAPSHI' ?>
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function selectExamType(examType) {
    document.getElementById('loadingSpinner').style.display = 'block';
    window.location.href = '<?= UrlHelper::to('/mock-questions') ?>?exam_type=' + examType;
}

function selectCategory(categoryId) {
    const examType = new URLSearchParams(window.location.search).get('exam_type');
    if (examType) {
        document.getElementById('loadingSpinner').style.display = 'block';
        window.location.href = '<?= UrlHelper::to('/mock-questions') ?>?exam_type=' + examType + '&category_id=' + categoryId;
    }
}

function showPaymentModal() {
    const modal = new bootstrap.Modal(document.getElementById('paymentModal'));
    modal.show();
}

// Add smooth scroll to questions section
document.addEventListener('DOMContentLoaded', function() {
    const questionsSection = document.getElementById('questionsSection');
    if (questionsSection) {
        setTimeout(() => {
            questionsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }, 300);
    }
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>