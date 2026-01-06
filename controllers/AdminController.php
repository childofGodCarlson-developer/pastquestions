<?php

class AdminController extends Controller {
    private $categoryModel;
    private $pastQuestionModel;
    private $mockQuestionModel;
    private $courseNoteModel;
    private $userModel;
    private $paymentModel;

    public function __construct() {
        $this->requireAdmin();
        $this->categoryModel = new Category();
        $this->pastQuestionModel = new PastQuestion();
        $this->mockQuestionModel = new MockQuestion();
        $this->courseNoteModel = new CourseNote();
        $this->userModel = new User();
        $this->paymentModel = new Payment();
    }

    public function dashboard() {
        $stats = [
            'total_users' => count($this->userModel->findAll()),
            'active_subscriptions' => count($this->userModel->findAll(['subscription_status' => 'active'])),
            'total_past_questions' => count($this->pastQuestionModel->findAll()),
            'total_mock_questions' => count($this->mockQuestionModel->findAll()),
            'total_course_notes' => count($this->courseNoteModel->findAll()),
        ];

        $this->view('admin/dashboard', ['stats' => $stats]);
    }

    // Past Questions CRUD
    public function pastQuestions() {
        $questions = $this->pastQuestionModel->getAllWithCategory();
        $categories = $this->categoryModel->findAll([], 'name ASC');
        $this->view('admin/past_questions', ['questions' => $questions, 'categories' => $categories]);
    }

    public function createPastQuestion() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $filePath = $this->handleFileUpload($_FILES['file'] ?? null);
            
            if ($filePath) {
                $this->pastQuestionModel->create([
                    'category_id' => $_POST['category_id'],
                    'exam_type' => $_POST['exam_type'] ?? null,
                    'title' => $_POST['title'],
                    'description' => $_POST['description'] ?? '',
                    'file_path' => $filePath,
                    'file_type' => $_POST['file_type'],
                    'year' => $_POST['year'] ?? null
                ]);
                $_SESSION['success'] = 'Past question created successfully';
            } else {
                $_SESSION['error'] = 'File upload failed';
            }
            $this->redirect('/admin/past-questions');
        }
    }

    public function updatePastQuestion($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'category_id' => $_POST['category_id'],
                'exam_type' => $_POST['exam_type'] ?? null,
                'title' => $_POST['title'],
                'description' => $_POST['description'] ?? '',
                'file_type' => $_POST['file_type'],
                'year' => $_POST['year'] ?? null
            ];

            if (!empty($_FILES['file']['name'])) {
                $filePath = $this->handleFileUpload($_FILES['file']);
                if ($filePath) {
                    $data['file_path'] = $filePath;
                }
            }

            $this->pastQuestionModel->update($id, $data);
            $_SESSION['success'] = 'Past question updated successfully';
            $this->redirect('/admin/past-questions');
        }
    }

    public function deletePastQuestion($id) {
        $this->pastQuestionModel->delete($id);
        $_SESSION['success'] = 'Past question deleted successfully';
        $this->redirect('/admin/past-questions');
    }

    // Mock Questions CRUD
    public function mockQuestions() {
        $questions = $this->mockQuestionModel->getAllWithCategory();
        $categories = $this->categoryModel->findAll([], 'name ASC');
        $this->view('admin/mock_questions', ['questions' => $questions, 'categories' => $categories]);
    }

    public function createMockQuestion() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'category_id' => $_POST['category_id'],
                'exam_type' => $_POST['exam_type'] ?? null,
                'title' => $_POST['title'],
                'question_text' => $_POST['question_text'] ?? '',
                'answer_text' => $_POST['answer_text'] ?? '',
                'file_type' => $_POST['file_type'] ?? 'none'
            ];

            if (!empty($_FILES['file']['name']) && $_POST['file_type'] !== 'none') {
                $filePath = $this->handleFileUpload($_FILES['file']);
                if ($filePath) {
                    $data['file_path'] = $filePath;
                }
            }

            $this->mockQuestionModel->create($data);
            $_SESSION['success'] = 'Mock question created successfully';
            $this->redirect('/admin/mock-questions');
        }
    }

    public function updateMockQuestion($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'category_id' => $_POST['category_id'],
                'exam_type' => $_POST['exam_type'] ?? null,
                'title' => $_POST['title'],
                'question_text' => $_POST['question_text'] ?? '',
                'answer_text' => $_POST['answer_text'] ?? '',
                'file_type' => $_POST['file_type'] ?? 'none'
            ];

            if (!empty($_FILES['file']['name']) && $_POST['file_type'] !== 'none') {
                $filePath = $this->handleFileUpload($_FILES['file']);
                if ($filePath) {
                    $data['file_path'] = $filePath;
                }
            }

            $this->mockQuestionModel->update($id, $data);
            $_SESSION['success'] = 'Mock question updated successfully';
            $this->redirect('/admin/mock-questions');
        }
    }

    public function deleteMockQuestion($id) {
        $this->mockQuestionModel->delete($id);
        $_SESSION['success'] = 'Mock question deleted successfully';
        $this->redirect('/admin/mock-questions');
    }

    // Course Notes CRUD
    public function courseNotes() {
        $notes = $this->courseNoteModel->getAllWithCategory();
        $categories = $this->categoryModel->findAll([], 'name ASC');
        $this->view('admin/course_notes', ['notes' => $notes, 'categories' => $categories]);
    }

    public function createCourseNote() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $filePath = $this->handleFileUpload($_FILES['file'] ?? null);
            
            if ($filePath) {
                $this->courseNoteModel->create([
                    'category_id' => $_POST['category_id'],
                    'exam_type' => $_POST['exam_type'] ?? null,
                    'title' => $_POST['title'],
                    'description' => $_POST['description'] ?? '',
                    'file_path' => $filePath,
                    'file_type' => $_POST['file_type']
                ]);
                $_SESSION['success'] = 'Course note created successfully';
            } else {
                $_SESSION['error'] = 'File upload failed';
            }
            $this->redirect('/admin/course-notes');
        }
    }

    public function updateCourseNote($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'category_id' => $_POST['category_id'],
                'exam_type' => $_POST['exam_type'] ?? null,
                'title' => $_POST['title'],
                'description' => $_POST['description'] ?? '',
                'file_type' => $_POST['file_type']
            ];

            if (!empty($_FILES['file']['name'])) {
                $filePath = $this->handleFileUpload($_FILES['file']);
                if ($filePath) {
                    $data['file_path'] = $filePath;
                }
            }

            $this->courseNoteModel->update($id, $data);
            $_SESSION['success'] = 'Course note updated successfully';
            $this->redirect('/admin/course-notes');
        }
    }

    public function deleteCourseNote($id) {
        $this->courseNoteModel->delete($id);
        $_SESSION['success'] = 'Course note deleted successfully';
        $this->redirect('/admin/course-notes');
    }

    // Categories CRUD
    public function categories() {
        $categories = $this->categoryModel->findAll([], 'type ASC, name ASC');
        $this->view('admin/categories', ['categories' => $categories]);
    }

    public function createCategory() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->categoryModel->create([
                'name' => $_POST['name'],
                'type' => $_POST['type'],
                'description' => $_POST['description'] ?? ''
            ]);
            $_SESSION['success'] = 'Category created successfully';
            $this->redirect('/admin/categories');
        }
    }

    public function updateCategory($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->categoryModel->update($id, [
                'name' => $_POST['name'],
                'type' => $_POST['type'],
                'description' => $_POST['description'] ?? ''
            ]);
            $_SESSION['success'] = 'Category updated successfully';
            $this->redirect('/admin/categories');
        }
    }

    public function deleteCategory($id) {
        $this->categoryModel->delete($id);
        $_SESSION['success'] = 'Category deleted successfully';
        $this->redirect('/admin/categories');
    }

    // Users and Payments
    public function users() {
        $users = $this->userModel->findAll([], 'created_at DESC');
        $this->view('admin/users', ['users' => $users]);
    }

    public function updateUserSubscription($userId) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $expiryDate = date('Y-m-d', strtotime('+1 year'));
            $this->userModel->updateSubscription($userId, $expiryDate);
            
            $this->paymentModel->createPayment($userId, 2000, 'admin_' . time());
            $_SESSION['success'] = 'Subscription updated successfully';
            $this->redirect('/admin/users');
        }
    }

    // Subscription Management
    public function subscriptions() {
        $paymentModel = new Payment();
        
        // Get all pending payments
        $sql = "SELECT p.*, u.username, u.email 
                FROM payments p 
                JOIN users u ON p.user_id = u.id 
                WHERE p.status = 'pending' 
                ORDER BY p.payment_date DESC";
        $pendingPayments = $paymentModel->getDb()->fetchAll($sql);
        
        // Get all completed payments
        $sql = "SELECT p.*, u.username, u.email 
                FROM payments p 
                JOIN users u ON p.user_id = u.id 
                WHERE p.status = 'completed' 
                ORDER BY p.payment_date DESC 
                LIMIT 50";
        $completedPayments = $paymentModel->getDb()->fetchAll($sql);
        
        $this->view('admin/subscriptions', [
            'pendingPayments' => $pendingPayments,
            'completedPayments' => $completedPayments
        ]);
    }

    public function activateSubscription($paymentId) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $paymentModel = new Payment();
            $payment = $paymentModel->findOne(['id' => $paymentId]);
            
            if ($payment && $payment['status'] === 'pending') {
                // Update payment status
                $paymentModel->update($paymentId, [
                    'status' => 'completed',
                    'notes' => 'Subscription activated by admin on ' . date('Y-m-d H:i:s')
                ]);
                
                // Activate user subscription
                $expiryDate = date('Y-m-d', strtotime('+1 year'));
                $this->userModel->updateSubscription($payment['user_id'], $expiryDate);
                
                // Update session if it's the current user
                if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $payment['user_id']) {
                    $_SESSION['subscription_expiry'] = $expiryDate;
                }
                
                $_SESSION['success'] = 'Subscription activated successfully';
            } else {
                $_SESSION['error'] = 'Payment not found or already processed';
            }
            
            $this->redirect('/admin/subscriptions');
        }
    }

    public function rejectPayment($paymentId) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $paymentModel = new Payment();
            $payment = $paymentModel->findOne(['id' => $paymentId]);
            
            if ($payment && $payment['status'] === 'pending') {
                $paymentModel->update($paymentId, [
                    'status' => 'failed',
                    'notes' => 'Payment rejected by admin on ' . date('Y-m-d H:i:s') . '. Reason: ' . ($_POST['rejection_reason'] ?? 'Not specified')
                ]);
                
                $_SESSION['success'] = 'Payment rejected';
            } else {
                $_SESSION['error'] = 'Payment not found or already processed';
            }
            
            $this->redirect('/admin/subscriptions');
        }
    }

    private function handleFileUpload($file) {
        if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $allowedTypes = ['application/pdf', 'image/jpeg', 'image/png', 'image/jpg'];
        $maxSize = 50 * 1024 * 1024; // 50MB

        if (!in_array($file['type'], $allowedTypes)) {
            return null;
        }

        if ($file['size'] > $maxSize) {
            return null;
        }

        $uploadDir = __DIR__ . '/../uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '_' . time() . '.' . $extension;
        $filePath = $uploadDir . $filename;

        if (move_uploaded_file($file['tmp_name'], $filePath)) {
            return $filename;
        }

        return null;
    }
}
