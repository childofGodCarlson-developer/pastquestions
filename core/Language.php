<?php

class Language {
    private static $currentLang = 'en';
    private static $translations = [];

    public static function init() {
        // Set language from session or default to English
        if (isset($_SESSION['language'])) {
            self::$currentLang = $_SESSION['language'];
        }
        
        // Load translations
        self::loadTranslations();
    }

    public static function setLanguage($lang) {
        if (in_array($lang, ['en', 'fr'])) {
            $_SESSION['language'] = $lang;
            self::$currentLang = $lang;
            self::loadTranslations();
        }
    }

    public static function getCurrentLanguage() {
        return self::$currentLang;
    }

    public static function t($key, $default = null) {
        if (isset(self::$translations[self::$currentLang][$key])) {
            return self::$translations[self::$currentLang][$key];
        }
        return $default !== null ? $default : $key;
    }

    private static function loadTranslations() {
        self::$translations = [
            'en' => [
                'app_name' => 'The Guide - Revise',
                'home' => 'Home',
                'past_questions' => 'Past Questions',
                'mock_questions' => 'Mock Exams',
                'course_notes' => 'Course Notes',
                'login' => 'Login',
                'register' => 'Register',
                'logout' => 'Logout',
                'admin_panel' => 'Admin Panel',
                'welcome' => 'Welcome',
                'subscribe' => 'Subscribe',
                'premium' => 'Premium',
                'select_exam_type' => 'Select Exam Type',
                'select_year' => 'Select Year',
                'view' => 'View',
                'download' => 'Download',
                'subscribe_to_download' => 'Subscribe to Download',
                'yearly_subscription' => 'Yearly Subscription',
                'subscription_fee' => '2000 CFA',
                'per_year' => 'Per Year',
                'pay_now' => 'Pay Now',
                'no_questions_found' => 'No questions found for the selected criteria',
                'loading' => 'Loading...',
            ],
            'fr' => [
                'app_name' => 'Le Guide - Réviser',
                'home' => 'Accueil',
                'past_questions' => 'Anciennes Epreuves',
                'mock_questions' => 'Examens Blancs',
                'course_notes' => 'Notes de Cours',
                'login' => 'Connexion',
                'register' => 'S\'inscrire',
                'logout' => 'Déconnexion',
                'admin_panel' => 'Panneau d\'Administration',
                'welcome' => 'Bienvenue',
                'subscribe' => 'S\'abonner',
                'premium' => 'Premium',
                'select_exam_type' => 'Sélectionner le Type d\'Examen',
                'select_year' => 'Sélectionner l\'Année',
                'view' => 'Voir',
                'download' => 'Télécharger',
                'subscribe_to_download' => 'S\'abonner pour Télécharger',
                'yearly_subscription' => 'Abonnement Annuel',
                'subscription_fee' => '2000 FCFA',
                'per_year' => 'Par An',
                'pay_now' => 'Payer Maintenant',
                'no_questions_found' => 'Aucune question trouvée pour les critères sélectionnés',
                'loading' => 'Chargement...',
            ]
        ];
    }
}
