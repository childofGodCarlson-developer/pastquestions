<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'The Guide - Revise' ?></title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <?php 
    $config = require __DIR__ . '/../../config/app.php';
    $baseUrl = rtrim($config['base_url'], '/');
    ?>
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/css/style.css">
    
    <style>
        :root {
            --turquoise: #40E0D0;
            --turquoise-dark: #2EC4B6;
            --turquoise-light: #7FEFE8;
            --taupe: #D4C5B9;
            --taupe-dark: #B8A99C;
            --taupe-light: #E8DDD4;
            --white: #FFFFFF;
            --dark: #2C3E50;
            --success-color: #10b981;
            --danger-color: #ef4444;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--taupe-light) 0%, var(--white) 100%);
            min-height: 100vh;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--turquoise) 0%, var(--turquoise-dark) 100%);
            box-shadow: 0 4px 15px rgba(64, 224, 208, 0.3);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 16px rgba(0,0,0,0.12);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--turquoise) 0%, var(--turquoise-dark) 100%);
            border: none;
            border-radius: 8px;
            padding: 10px 24px;
            font-weight: 500;
            color: var(--white);
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(64, 224, 208, 0.4);
            background: linear-gradient(135deg, var(--turquoise-dark) 0%, var(--turquoise) 100%);
        }
        
        .btn-secondary {
            background: var(--taupe);
            border: none;
            color: var(--dark);
            transition: all 0.3s ease;
        }
        
        .btn-secondary:hover {
            background: var(--taupe-dark);
            transform: translateY(-2px);
        }
        
        .card {
            background: var(--white);
            border: 1px solid var(--taupe-light);
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--turquoise-light) 0%, var(--turquoise) 100%);
            color: var(--white);
        }
        
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 500;
        }
        
        /* Screenshot prevention for free users */
        .no-screenshot {
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
            -webkit-touch-callout: none;
            -webkit-tap-highlight-color: transparent;
        }
        
        .no-screenshot img {
            pointer-events: none;
            -webkit-user-drag: none;
            -khtml-user-drag: none;
            -moz-user-drag: none;
            -o-user-drag: none;
            user-drag: none;
        }
        
        .no-screenshot::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: transparent;
            z-index: 1;
        }
        
        .alert {
            border-radius: 8px;
            border: none;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="<?= UrlHelper::to('/') ?>">
                <i class="material-icons" style="vertical-align: middle;">menu_book</i>
                The Guide - Revise
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= UrlHelper::to('/') ?>"><?= Language::t('home', 'Home') ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= UrlHelper::to('/past-questions') ?>"><?= Language::t('past_questions', 'Past Questions') ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= UrlHelper::to('/mock-questions') ?>"><?= Language::t('mock_questions', 'Mock Questions') ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= UrlHelper::to('/course-notes') ?>"><?= Language::t('course_notes', 'Course Notes') ?></a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="languageDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="material-icons" style="font-size: 18px; vertical-align: middle;">language</i>
                            <?= Language::getCurrentLanguage() === 'en' ? 'EN' : 'FR' ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?= UrlHelper::to('/language/en') ?>">English</a></li>
                            <li><a class="dropdown-item" href="<?= UrlHelper::to('/language/fr') ?>">Français</a></li>
                        </ul>
                    </li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= UrlHelper::to('/admin') ?>">Admin Panel</a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <span class="nav-link">Welcome, <?= htmlspecialchars($_SESSION['username']) ?></span>
                        </li>
                        <?php if (!isset($_SESSION['subscription_expiry']) || strtotime($_SESSION['subscription_expiry']) <= time()): ?>
                            <li class="nav-item">
                                <a class="nav-link text-warning" href="<?= UrlHelper::to('/subscription') ?>">
                                    <i class="material-icons" style="font-size: 18px; vertical-align: middle;">lock</i>
                                    Subscribe
                                </a>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <span class="nav-link text-success">
                                    <i class="material-icons" style="font-size: 18px; vertical-align: middle;">check_circle</i>
                                    Premium
                                </span>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= UrlHelper::to('/logout') ?>">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= UrlHelper::to('/login') ?>">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= UrlHelper::to('/register') ?>">Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    
    <main class="container my-4">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($_SESSION['success']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($_SESSION['error']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
