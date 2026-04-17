<?php
require_once '../controllers/Controller.php';

class SettingsController extends Controller {
    public function index() {
        $this->loadView('settings_index');
    }
}
?>