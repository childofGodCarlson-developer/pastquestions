<?php

// Public routes
$router->get('/', 'HomeController', 'index');
$router->get('/past-questions', 'HomeController', 'pastQuestions');
$router->get('/language/{lang}', 'LanguageController', 'switch');
$router->get('/mock-questions', 'HomeController', 'mockQuestions');
$router->get('/course-notes', 'HomeController', 'courseNotes');
$router->get('/view/{type}/{id}', 'HomeController', 'viewDocument');
$router->get('/download/{type}/{id}', 'HomeController', 'downloadDocument');
$router->get('/file/{filename}', 'FileController', 'serve');
$router->get('/subscription', 'HomeController', 'subscription');
$router->post('/payment/process', 'PaymentController', 'processPayment');
$router->post('/payment/fapshi/initiate', 'PaymentController', 'initiatePayment');
$router->get('/payment/fapshi/callback', 'PaymentController', 'fapshiCallback');
$router->post('/payment/fapshi/callback', 'PaymentController', 'fapshiCallback');
$router->get('/payment/success', 'PaymentController', 'paymentSuccess');
$router->get('/payment/cancel', 'PaymentController', 'paymentCancel');

// Auth routes
$router->get('/login', 'AuthController', 'login');
$router->post('/login', 'AuthController', 'login');
$router->get('/register', 'AuthController', 'register');
$router->post('/register', 'AuthController', 'register');
$router->get('/logout', 'AuthController', 'logout');

// Admin routes
$router->get('/admin', 'AdminController', 'dashboard');
$router->get('/admin/dashboard', 'AdminController', 'dashboard');

// Past Questions
$router->get('/admin/past-questions', 'AdminController', 'pastQuestions');
$router->post('/admin/past-questions/create', 'AdminController', 'createPastQuestion');
$router->post('/admin/past-questions/update/{id}', 'AdminController', 'updatePastQuestion');
$router->get('/admin/past-questions/delete/{id}', 'AdminController', 'deletePastQuestion');

// Mock Questions
$router->get('/admin/mock-questions', 'AdminController', 'mockQuestions');
$router->post('/admin/mock-questions/create', 'AdminController', 'createMockQuestion');
$router->post('/admin/mock-questions/update/{id}', 'AdminController', 'updateMockQuestion');
$router->get('/admin/mock-questions/delete/{id}', 'AdminController', 'deleteMockQuestion');

// Course Notes
$router->get('/admin/course-notes', 'AdminController', 'courseNotes');
$router->post('/admin/course-notes/create', 'AdminController', 'createCourseNote');
$router->post('/admin/course-notes/update/{id}', 'AdminController', 'updateCourseNote');
$router->get('/admin/course-notes/delete/{id}', 'AdminController', 'deleteCourseNote');

// Categories
$router->get('/admin/categories', 'AdminController', 'categories');
$router->post('/admin/categories/create', 'AdminController', 'createCategory');
$router->post('/admin/categories/update/{id}', 'AdminController', 'updateCategory');
$router->get('/admin/categories/delete/{id}', 'AdminController', 'deleteCategory');

// Users
$router->get('/admin/users', 'AdminController', 'users');
$router->post('/admin/users/{id}/subscription', 'AdminController', 'updateUserSubscription');

// Subscriptions Management
$router->get('/admin/subscriptions', 'AdminController', 'subscriptions');
$router->post('/admin/subscriptions/{id}/activate', 'AdminController', 'activateSubscription');
$router->post('/admin/subscriptions/{id}/reject', 'AdminController', 'rejectPayment');
