<?php 
$pageTitle = Language::t('yearly_subscription', 'Yearly Subscription') . ' - ' . Language::t('app_name', 'The Guide - Revise');
require_once __DIR__ . '/../layouts/header.php'; 

$paymentModel = new Payment();
$userPayments = [];
if (isset($_SESSION['user_id'])) {
    $userPayments = $paymentModel->findByUser($_SESSION['user_id']);
}
?>

<style>
    .subscription-card {
        background: linear-gradient(135deg, var(--white) 0%, var(--taupe-light) 100%);
        border-radius: 20px;
        padding: 40px;
        margin-bottom: 30px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        border: 2px solid var(--turquoise-light);
    }
    
    .price-display {
        background: linear-gradient(135deg, var(--turquoise) 0%, var(--turquoise-dark) 100%);
        color: var(--white);
        padding: 30px;
        border-radius: 15px;
        text-align: center;
        margin-bottom: 30px;
    }
    
    .feature-list {
        list-style: none;
        padding: 0;
    }
    
    .feature-list li {
        padding: 15px;
        margin-bottom: 10px;
        background: var(--white);
        border-radius: 10px;
        border-left: 4px solid var(--turquoise);
        transition: all 0.3s ease;
    }
    
    .feature-list li:hover {
        transform: translateX(5px);
        box-shadow: 0 4px 12px rgba(64, 224, 208, 0.2);
    }
    
    .payment-form {
        background: var(--white);
        border-radius: 15px;
        padding: 30px;
        border: 2px solid var(--taupe-light);
    }
    
    .payment-history {
        margin-top: 30px;
    }
</style>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="subscription-card">
                <div class="text-center mb-4">
                    <h1 class="display-4" style="color: var(--turquoise-dark); font-weight: 800;">
                        <i class="material-icons" style="font-size: 4rem; vertical-align: middle;">lock</i>
                        <?= Language::t('yearly_subscription', 'Yearly Subscription') ?>
                    </h1>
                </div>
                
                <div class="price-display">
                    <h2 style="font-size: 3rem; font-weight: 800; margin: 0;">
                        <?= Language::t('subscription_fee', '2000 CFA') ?>
                    </h2>
                    <p style="font-size: 1.2rem; margin-top: 10px; opacity: 0.9;">
                        <?= Language::t('per_year', 'Per Year') ?>
                    </p>
                </div>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($this->hasActiveSubscription()): ?>
                        <div class="alert alert-success text-center" style="border-radius: 15px; padding: 25px;">
                            <i class="material-icons" style="font-size: 48px; margin-bottom: 15px;">check_circle</i>
                            <h4><?= Language::getCurrentLanguage() === 'fr' ? 'Abonnement Actif' : 'Active Subscription' ?></h4>
                            <?php if (isset($_SESSION['subscription_expiry'])): ?>
                                <p class="mb-0" style="font-size: 1.1rem;">
                                    <?= Language::getCurrentLanguage() === 'fr' ? 'Expire le' : 'Expires on' ?>: 
                                    <strong><?= date('F d, Y', strtotime($_SESSION['subscription_expiry'])) ?></strong>
                                </p>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="mb-4">
                            <h4 class="mb-3" style="color: var(--turquoise-dark);">
                                <i class="material-icons" style="vertical-align: middle;">star</i>
                                <?= Language::getCurrentLanguage() === 'fr' ? 'Avantages Premium' : 'Premium Benefits' ?>
                            </h4>
                            <ul class="feature-list">
                                <li>
                                    <i class="material-icons text-success" style="vertical-align: middle; margin-right: 10px;">check_circle</i>
                                    <strong><?= Language::getCurrentLanguage() === 'fr' ? 'Téléchargements illimités' : 'Unlimited downloads' ?></strong> de tous les documents
                                </li>
                                <li>
                                    <i class="material-icons text-success" style="vertical-align: middle; margin-right: 10px;">check_circle</i>
                                    <?= Language::getCurrentLanguage() === 'fr' ? 'Accès à toutes les questions passées, examens blancs et notes de cours' : 'Access to all past questions, mock exams, and course notes' ?>
                                </li>
                                <li>
                                    <i class="material-icons text-success" style="vertical-align: middle; margin-right: 10px;">check_circle</i>
                                    <?= Language::getCurrentLanguage() === 'fr' ? 'Aucune restriction de téléchargement' : 'No download restrictions' ?>
                                </li>
                                <li>
                                    <i class="material-icons text-success" style="vertical-align: middle; margin-right: 10px;">check_circle</i>
                                    <?= Language::getCurrentLanguage() === 'fr' ? 'Support prioritaire' : 'Priority support' ?>
                                </li>
                            </ul>
                        </div>
                        
                        <!-- FAPSHI Payment Form -->
                        <div class="payment-form">
                            <h4 class="mb-4" style="color: var(--turquoise-dark);">
                                <i class="material-icons" style="vertical-align: middle;">payment</i>
                                <?= Language::getCurrentLanguage() === 'fr' ? 'Payer avec FAPSHI' : 'Pay with FAPSHI' ?>
                            </h4>
                            
                            <form method="POST" action="<?= UrlHelper::to('/payment/fapshi/initiate') ?>" id="fapshiPaymentForm">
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
                                
                                <div class="alert alert-info" style="border-radius: 12px; padding: 20px;">
                                    <i class="material-icons" style="font-size: 24px; vertical-align: middle;">info</i>
                                    <strong><?= Language::getCurrentLanguage() === 'fr' ? 'Note importante:' : 'Important Note:' ?></strong>
                                    <p class="mb-0 mt-2">
                                        <?= Language::getCurrentLanguage() === 'fr' 
                                            ? 'Après le paiement réussi via FAPSHI, votre abonnement sera activé par l\'administrateur dans les 5 à 30 minutes. Vous recevrez une notification une fois l\'activation terminée.' 
                                            : 'After successful payment via FAPSHI, your subscription will be activated by the administrator within 5 to 30 minutes. You will receive a notification once activation is complete.' ?>
                                    </p>
                                </div>
                                
                                <button type="submit" class="btn btn-primary w-100" style="padding: 15px; font-size: 1.2rem; font-weight: 700; border-radius: 12px;">
                                    <i class="material-icons" style="font-size: 24px; vertical-align: middle;">payment</i>
                                    <?= Language::getCurrentLanguage() === 'fr' ? 'Payer 2000 FCFA avec FAPSHI' : 'Pay 2000 CFA with FAPSHI' ?>
                                </button>
                            </form>
                        </div>
                        
                        <!-- Manual Payment Option (Alternative) -->
                        <div class="payment-form mt-4">
                            <h5 class="mb-3" style="color: var(--taupe-dark);">
                                <i class="material-icons" style="vertical-align: middle;">alternate_email</i>
                                <?= Language::getCurrentLanguage() === 'fr' ? 'Paiement manuel (Alternative)' : 'Manual Payment (Alternative)' ?>
                            </h5>
                            
                            <form method="POST" action="<?= UrlHelper::to('/payment/process') ?>">
                                <div class="mb-3">
                                    <label class="form-label" style="font-weight: 600;">
                                        <?= Language::getCurrentLanguage() === 'fr' ? 'Numéro de transaction' : 'Transaction Number' ?>
                                    </label>
                                    <input type="text" class="form-control" name="transaction_id" 
                                           placeholder="<?= Language::getCurrentLanguage() === 'fr' ? 'Entrez le numéro de transaction' : 'Enter transaction number' ?>"
                                           style="border-radius: 10px; padding: 12px;">
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label" style="font-weight: 600;">
                                        <?= Language::getCurrentLanguage() === 'fr' ? 'Méthode de paiement' : 'Payment Method' ?>
                                    </label>
                                    <select class="form-select" name="payment_method" style="border-radius: 10px; padding: 12px;">
                                        <option value="mobile_money"><?= Language::getCurrentLanguage() === 'fr' ? 'Mobile Money' : 'Mobile Money' ?></option>
                                        <option value="bank_transfer"><?= Language::getCurrentLanguage() === 'fr' ? 'Virement bancaire' : 'Bank Transfer' ?></option>
                                        <option value="cash"><?= Language::getCurrentLanguage() === 'fr' ? 'Espèces' : 'Cash' ?></option>
                                    </select>
                                </div>
                                
                                <button type="submit" class="btn btn-secondary w-100" style="padding: 12px; border-radius: 10px;">
                                    <?= Language::getCurrentLanguage() === 'fr' ? 'Soumettre le paiement manuel' : 'Submit Manual Payment' ?>
                                </button>
                            </form>
                        </div>
                        
                        <!-- Payment History -->
                        <?php if (!empty($userPayments)): ?>
                            <div class="payment-history">
                                <h5 class="mb-3" style="color: var(--turquoise-dark);">
                                    <i class="material-icons" style="vertical-align: middle;">history</i>
                                    <?= Language::getCurrentLanguage() === 'fr' ? 'Historique des paiements' : 'Payment History' ?>
                                </h5>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th><?= Language::getCurrentLanguage() === 'fr' ? 'Date' : 'Date' ?></th>
                                                <th><?= Language::getCurrentLanguage() === 'fr' ? 'Montant' : 'Amount' ?></th>
                                                <th><?= Language::getCurrentLanguage() === 'fr' ? 'Statut' : 'Status' ?></th>
                                                <th><?= Language::getCurrentLanguage() === 'fr' ? 'Transaction ID' : 'Transaction ID' ?></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($userPayments as $payment): ?>
                                                <tr>
                                                    <td><?= date('Y-m-d H:i', strtotime($payment['payment_date'])) ?></td>
                                                    <td><?= number_format($payment['amount'], 0) ?> CFA</td>
                                                    <td>
                                                        <?php if ($payment['status'] === 'completed'): ?>
                                                            <span class="badge bg-success"><?= Language::getCurrentLanguage() === 'fr' ? 'Complété' : 'Completed' ?></span>
                                                        <?php elseif ($payment['status'] === 'pending'): ?>
                                                            <span class="badge bg-warning"><?= Language::getCurrentLanguage() === 'fr' ? 'En attente' : 'Pending' ?></span>
                                                        <?php else: ?>
                                                            <span class="badge bg-danger"><?= Language::getCurrentLanguage() === 'fr' ? 'Échoué' : 'Failed' ?></span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?= htmlspecialchars($payment['transaction_id'] ?? 'N/A') ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="alert alert-warning text-center" style="border-radius: 15px; padding: 30px;">
                        <i class="material-icons" style="font-size: 64px; margin-bottom: 20px;">warning</i>
                        <h4><?= Language::getCurrentLanguage() === 'fr' ? 'Connexion requise' : 'Login Required' ?></h4>
                        <p><?= Language::getCurrentLanguage() === 'fr' ? 'Veuillez vous connecter ou vous inscrire pour souscrire un abonnement.' : 'Please login or register to subscribe.' ?></p>
                        <a href="<?= UrlHelper::to('/login') ?>" class="btn btn-primary me-2">
                            <?= Language::t('login', 'Login') ?>
                        </a>
                        <a href="<?= UrlHelper::to('/register') ?>" class="btn btn-secondary">
                            <?= Language::t('register', 'Register') ?>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>