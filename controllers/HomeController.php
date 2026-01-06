<?php

class HomeController extends Controller {
    private $categoryModel;
    private $pastQuestionModel;
    private $mockQuestionModel;
    private $courseNoteModel;

    public function __construct() {
        $this->categoryModel = new Category();
        $this->pastQuestionModel = new PastQuestion();
        $this->mockQuestionModel = new MockQuestion();
        $this->courseNoteModel = new CourseNote();
    }

    public function index() {
        $gceCategories = $this->categoryModel->findByType('GCE');
        $hndCategories = $this->categoryModel->findByType('HND');
        
        $this->view('home/index', [
            'gceCategories' => $gceCategories,
            'hndCategories' => $hndCategories
        ]);
    }

    public function pastQuestions() {
        $examType = $_GET['exam_type'] ?? null;
        $categoryId = $_GET['category_id'] ?? null;
        
        $questions = [];
        if ($examType && $categoryId) {
            // Filter by exam type and category (subject/course)
            $sql = "SELECT pq.*, c.name as category_name 
                    FROM past_questions pq 
                    JOIN categories c ON pq.category_id = c.id 
                    WHERE pq.exam_type = :exam_type AND pq.category_id = :category_id 
                    ORDER BY pq.year DESC, pq.created_at DESC";
            $questions = $this->pastQuestionModel->getDb()->fetchAll($sql, [
                ':exam_type' => $examType,
                ':category_id' => $categoryId
            ]);
        } elseif ($examType) {
            // Filter by exam type only
            $sql = "SELECT pq.*, c.name as category_name 
                    FROM past_questions pq 
                    JOIN categories c ON pq.category_id = c.id 
                    WHERE pq.exam_type = :exam_type 
                    ORDER BY pq.created_at DESC";
            $questions = $this->pastQuestionModel->getDb()->fetchAll($sql, [
                ':exam_type' => $examType
            ]);
        }

        // Get available categories (subjects/courses) for the selected exam type
        $availableCategories = [];
        if ($examType) {
            // Map exam type to category type
            $categoryTypeMap = [
                'HND' => 'HND',
                'BTS' => 'BTS',
                'GCE_A_Level' => 'GCE_A_Level',
                'GCE_O_Level' => 'GCE_O_Level',
                'BAC' => 'BAC',
                'Probatoire' => 'Probatoire',
                'CAP' => 'CAP',
                'BEPC' => 'BEPC',
                'FSLC' => 'FSLC',
                'CEP' => 'CEP'
            ];
            
            $categoryType = $categoryTypeMap[$examType] ?? $examType;
            
            $sql = "SELECT DISTINCT c.id, c.name 
                    FROM categories c 
                    JOIN past_questions pq ON c.id = pq.category_id 
                    WHERE c.type = :category_type AND pq.exam_type = :exam_type 
                    ORDER BY c.name ASC";
            $availableCategories = $this->pastQuestionModel->getDb()->fetchAll($sql, [
                ':category_type' => $categoryType,
                ':exam_type' => $examType
            ]);
        }

        $this->view('home/past_questions', [
            'questions' => $questions,
            'examType' => $examType,
            'categoryId' => $categoryId,
            'availableCategories' => $availableCategories
        ]);
    }

    public function mockQuestions() {
        $examType = $_GET['exam_type'] ?? null;
        $categoryId = $_GET['category_id'] ?? null;
        
        $questions = [];
        if ($examType && $categoryId) {
            // Filter by exam type and category (subject/course)
            $sql = "SELECT mq.*, c.name as category_name 
                    FROM mock_questions mq 
                    JOIN categories c ON mq.category_id = c.id 
                    WHERE mq.exam_type = :exam_type AND mq.category_id = :category_id 
                    ORDER BY mq.created_at DESC";
            $questions = $this->mockQuestionModel->getDb()->fetchAll($sql, [
                ':exam_type' => $examType,
                ':category_id' => $categoryId
            ]);
        } elseif ($examType) {
            // Filter by exam type only
            $sql = "SELECT mq.*, c.name as category_name 
                    FROM mock_questions mq 
                    JOIN categories c ON mq.category_id = c.id 
                    WHERE mq.exam_type = :exam_type 
                    ORDER BY mq.created_at DESC";
            $questions = $this->mockQuestionModel->getDb()->fetchAll($sql, [
                ':exam_type' => $examType
            ]);
        }

        // Get available categories (subjects/courses) for the selected exam type
        $availableCategories = [];
        if ($examType) {
            $categoryTypeMap = [
                'HND' => 'HND',
                'BTS' => 'BTS',
                'GCE_A_Level' => 'GCE_A_Level',
                'GCE_O_Level' => 'GCE_O_Level',
                'BAC' => 'BAC',
                'Probatoire' => 'Probatoire',
                'CAP' => 'CAP',
                'BEPC' => 'BEPC',
                'FSLC' => 'FSLC',
                'CEP' => 'CEP'
            ];
            
            $categoryType = $categoryTypeMap[$examType] ?? $examType;
            
            $sql = "SELECT DISTINCT c.id, c.name 
                    FROM categories c 
                    JOIN mock_questions mq ON c.id = mq.category_id 
                    WHERE c.type = :category_type AND mq.exam_type = :exam_type 
                    ORDER BY c.name ASC";
            $availableCategories = $this->mockQuestionModel->getDb()->fetchAll($sql, [
                ':category_type' => $categoryType,
                ':exam_type' => $examType
            ]);
        }

        $this->view('home/mock_questions', [
            'questions' => $questions,
            'examType' => $examType,
            'categoryId' => $categoryId,
            'availableCategories' => $availableCategories
        ]);
    }

    public function courseNotes() {
        $examType = $_GET['exam_type'] ?? null;
        $categoryId = $_GET['category_id'] ?? null;
        
        $notes = [];
        if ($examType && $categoryId) {
            // Filter by exam type and category (subject/course)
            $sql = "SELECT cn.*, c.name as category_name 
                    FROM course_notes cn 
                    JOIN categories c ON cn.category_id = c.id 
                    WHERE cn.exam_type = :exam_type AND cn.category_id = :category_id 
                    ORDER BY cn.created_at DESC";
            $notes = $this->courseNoteModel->getDb()->fetchAll($sql, [
                ':exam_type' => $examType,
                ':category_id' => $categoryId
            ]);
        } elseif ($examType) {
            // Filter by exam type only
            $sql = "SELECT cn.*, c.name as category_name 
                    FROM course_notes cn 
                    JOIN categories c ON cn.category_id = c.id 
                    WHERE cn.exam_type = :exam_type 
                    ORDER BY cn.created_at DESC";
            $notes = $this->courseNoteModel->getDb()->fetchAll($sql, [
                ':exam_type' => $examType
            ]);
        }

        // Get available categories (subjects/courses) for the selected exam type
        $availableCategories = [];
        if ($examType) {
            $categoryTypeMap = [
                'HND' => 'HND',
                'BTS' => 'BTS',
                'GCE_A_Level' => 'GCE_A_Level',
                'GCE_O_Level' => 'GCE_O_Level',
                'BAC' => 'BAC',
                'Probatoire' => 'Probatoire',
                'CAP' => 'CAP',
                'BEPC' => 'BEPC',
                'FSLC' => 'FSLC',
                'CEP' => 'CEP'
            ];
            
            $categoryType = $categoryTypeMap[$examType] ?? $examType;
            
            $sql = "SELECT DISTINCT c.id, c.name 
                    FROM categories c 
                    JOIN course_notes cn ON c.id = cn.category_id 
                    WHERE c.type = :category_type AND cn.exam_type = :exam_type 
                    ORDER BY c.name ASC";
            $availableCategories = $this->courseNoteModel->getDb()->fetchAll($sql, [
                ':category_type' => $categoryType,
                ':exam_type' => $examType
            ]);
        }

        $this->view('home/course_notes', [
            'notes' => $notes,
            'examType' => $examType,
            'categoryId' => $categoryId,
            'availableCategories' => $availableCategories
        ]);
    }

    public function viewDocument($type, $id) {
        $hasSubscription = $this->hasActiveSubscription();
        
        switch ($type) {
            case 'past_question':
                $item = $this->pastQuestionModel->findOne(['id' => $id]);
                break;
            case 'mock_question':
                $item = $this->mockQuestionModel->findOne(['id' => $id]);
                break;
            case 'course_note':
                $item = $this->courseNoteModel->findOne(['id' => $id]);
                break;
            default:
                $this->redirect('/');
                return;
        }

        if (!$item) {
            $this->redirect('/');
            return;
        }

        $this->view('home/view_document', [
            'item' => $item,
            'type' => $type,
            'hasSubscription' => $hasSubscription
        ]);
    }

    public function downloadDocument($type, $id) {
        if (!$this->hasActiveSubscription()) {
            $_SESSION['error'] = 'You need an active subscription to download documents.';
            $this->redirect('/subscription');
            return;
        }

        switch ($type) {
            case 'past_question':
                $item = $this->pastQuestionModel->findOne(['id' => $id]);
                break;
            case 'mock_question':
                $item = $this->mockQuestionModel->findOne(['id' => $id]);
                break;
            case 'course_note':
                $item = $this->courseNoteModel->findOne(['id' => $id]);
                break;
            default:
                $this->redirect('/');
                return;
        }

        if (!$item || empty($item['file_path'])) {
            $_SESSION['error'] = 'File not found.';
            $this->redirect('/');
            return;
        }

        $filePath = __DIR__ . '/../uploads/' . $item['file_path'];
        
        if (!file_exists($filePath)) {
            $_SESSION['error'] = 'File not found on server.';
            $this->redirect('/');
            return;
        }

        // Determine MIME type
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        $mimeType = mime_content_type($filePath);
        
        if ($extension === 'pdf') {
            $mimeType = 'application/pdf';
        } elseif (in_array($extension, ['jpg', 'jpeg'])) {
            $mimeType = 'image/jpeg';
        } elseif ($extension === 'png') {
            $mimeType = 'image/png';
        }
        
        // Force download with attachment disposition
        header('Content-Type: ' . $mimeType);
        header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
        header('Content-Length: ' . filesize($filePath));
        header('Cache-Control: private, max-age=0');
        
        readfile($filePath);
        exit;
    }

    public function subscription() {
        $this->view('home/subscription');
    }
}
