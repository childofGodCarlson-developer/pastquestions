<?php

class PaymentController extends Controller {
    private $paymentModel;
    private $userModel;

    public function __construct() {
        $this->paymentModel = new Payment();
        $this->userModel = new User();
    }

    public function initiatePayment() {
        $this->requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_SESSION['user_id'];
            $amount = 2000; // Fixed subscription fee
            $phoneNumber = $_POST['phone_number'] ?? '';
            $payerName = $_POST['payer_name'] ?? '';
            
            // Validate inputs
            if (empty($phoneNumber) || empty($payerName)) {
                $_SESSION['error'] = Language::getCurrentLanguage() === 'fr' 
                    ? 'Veuillez remplir tous les champs requis.'
                    : 'Please fill in all required fields.';
                $this->redirect('/subscription');
                return;
            }
            
            // Create pending payment record
            $paymentId = $this->paymentModel->create([
                'user_id' => $userId,
                'amount' => $amount,
                'status' => 'pending',
                'payment_method' => 'fapshi',
                'phone_number' => $phoneNumber,
                'payer_name' => $payerName,
                'notes' => 'Payment initiated via FAPSHI. Awaiting confirmation.'
            ]);
            
            // Store payment ID in session for callback
            $_SESSION['pending_payment_id'] = $paymentId;
            
            // Get FAPSHI payment URL from config
            $config = require __DIR__ . '/../config/app.php';
            $fapshiUrl = $config['fapshi_payment_url'] ?? 'https://fapshi.com/payment';
            
            $callbackUrl = UrlHelper::to('/payment/fapshi/callback');
            $returnUrl = UrlHelper::to('/payment/success');
            $cancelUrl = UrlHelper::to('/payment/cancel');
            
            // Generate unique reference
            $reference = 'PAY_' . $paymentId . '_' . time();
            
            // Update payment with reference
            $this->paymentModel->update($paymentId, ['fapshi_reference' => $reference]);
            
            // Build FAPSHI payment URL with parameters
            // Adjust parameters based on actual FAPSHI API requirements
            $paymentUrl = $fapshiUrl . "?" . http_build_query([
                'amount' => $amount,
                'currency' => 'XAF',
                'reference' => $reference,
                'callback_url' => $callbackUrl,
                'return_url' => $returnUrl,
                'cancel_url' => $cancelUrl,
                'phone' => $phoneNumber,
                'name' => $payerName,
                'description' => 'Subscription - The Guide Revise - 2000 CFA'
            ]);
            
            // Redirect to FAPSHI
            header("Location: " . $paymentUrl);
            exit;
        }
        
        $this->redirect('/subscription');
    }

    public function fapshiCallback() {
        // Handle FAPSHI webhook/callback
        // This will be called by FAPSHI after payment
        
        $paymentId = $_GET['payment_id'] ?? $_POST['payment_id'] ?? null;
        $transactionId = $_GET['transaction_id'] ?? $_POST['transaction_id'] ?? null;
        $status = $_GET['status'] ?? $_POST['status'] ?? 'pending';
        $reference = $_GET['reference'] ?? $_POST['reference'] ?? null;
        $phoneNumber = $_GET['phone'] ?? $_POST['phone'] ?? null;
        $payerName = $_GET['name'] ?? $_POST['name'] ?? null;
        
        // Extract payment ID from reference if needed
        if (!$paymentId && $reference) {
            preg_match('/PAY_(\d+)_/', $reference, $matches);
            $paymentId = $matches[1] ?? null;
        }
        
        // If payment ID from session
        if (!$paymentId && isset($_SESSION['pending_payment_id'])) {
            $paymentId = $_SESSION['pending_payment_id'];
        }
        
        if ($paymentId) {
            // Update payment record
            $payment = $this->paymentModel->findOne(['id' => $paymentId]);
            
            if ($payment) {
                $updateData = [
                    'transaction_id' => $transactionId,
                    'fapshi_reference' => $reference,
                    'status' => ($status === 'success' || $status === 'completed') ? 'pending' : 'failed',
                    'notes' => 'Payment received via FAPSHI. Awaiting admin activation.'
                ];
                
                if ($phoneNumber) {
                    $updateData['phone_number'] = $phoneNumber;
                }
                if ($payerName) {
                    $updateData['payer_name'] = $payerName;
                }
                
                $this->paymentModel->update($paymentId, $updateData);
                
                // Return success response for webhook
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    http_response_code(200);
                    echo json_encode(['status' => 'success']);
                    exit;
                }
            }
        }
        
        // Redirect to success page
        $this->redirect('/payment/success');
    }

    public function paymentSuccess() {
        $this->requireLogin();
        
        $message = Language::getCurrentLanguage() === 'fr' 
            ? 'Votre paiement a été reçu avec succès. L\'administrateur activera votre abonnement dans les 5 à 30 minutes.'
            : 'Your payment has been received successfully. The administrator will activate your subscription within 5 to 30 minutes.';
        
        $this->view('payment/success', ['message' => $message]);
    }

    public function paymentCancel() {
        $this->requireLogin();
        
        $message = Language::getCurrentLanguage() === 'fr' 
            ? 'Le paiement a été annulé.'
            : 'Payment was cancelled.';
        
        $this->view('payment/cancel', ['message' => $message]);
    }

    public function processPayment() {
        $this->requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_SESSION['user_id'];
            $amount = 2000;
            $transactionId = $_POST['transaction_id'] ?? null;
            $paymentMethod = $_POST['payment_method'] ?? 'manual';
            $phoneNumber = $_POST['phone_number'] ?? null;
            $payerName = $_POST['payer_name'] ?? null;
            
            // Create payment record
            $paymentId = $this->paymentModel->create([
                'user_id' => $userId,
                'amount' => $amount,
                'status' => 'pending',
                'transaction_id' => $transactionId,
                'payment_method' => $paymentMethod,
                'phone_number' => $phoneNumber,
                'payer_name' => $payerName,
                'notes' => 'Payment submitted by user. Awaiting admin approval.'
            ]);
            
            $_SESSION['success'] = Language::getCurrentLanguage() === 'fr' 
                ? 'Votre demande de paiement a été soumise. L\'administrateur l\'activera après vérification.'
                : 'Your payment request has been submitted. The administrator will activate it after verification.';
            
            $this->redirect('/subscription');
        }
    }
}