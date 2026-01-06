<?php

class LanguageController extends Controller {
    public function switch($lang) {
        Language::setLanguage($lang);
        $referer = $_SERVER['HTTP_REFERER'] ?? '/';
        $this->redirect($referer);
    }
}
