<?php 
$pageTitle = Language::getCurrentLanguage() === 'fr' ? 'Paiement Annulé' : 'Payment Cancelled';
require_once __DIR__ . '/../layouts/header.php'; 
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card text-center" style="border-radius: 20px; border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.1);">
                <div class="card-body p-5">
                    <div class="mb-4">
                        <i class="material-icons" style="font-size: 100px; color: var(--taupe-dark);">cancel</i>
                    </div>
                    <h2 class="mb-3" style="color: var(--taupe-dark); font-weight: 700;">
                        <?= Language::getCurrentLanguage() === 'fr' ? 'Paiement Annulé' : 'Payment Cancelled' ?>
                    </h2>
                    <p class="lead mb-4" style="font-size: 1.2rem;">
                        <?= htmlspecialchars($message) ?>
                    </p>
                    <div class="mt-4">
                        <a href="<?= UrlHelper::to('/subscription') ?>" class="btn btn-primary me-2" style="padding: 12px 30px; border-radius: 10px;">
                            <i class="material-icons" style="vertical-align: middle;">payment</i>
                            <?= Language::getCurrentLanguage() === 'fr' ? 'Réessayer le paiement' : 'Try Again' ?>
                        </a>
                        <a href="<?= UrlHelper::to('/') ?>" class="btn btn-secondary" style="padding: 12px 30px; border-radius: 10px;">
                            <i class="material-icons" style="vertical-align: middle;">home</i>
                            <?= Language::t('home', 'Home') ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
