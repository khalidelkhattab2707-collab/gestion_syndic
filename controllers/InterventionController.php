<?php
require_once '../controllers/Controller.php';

class InterventionController extends Controller {
    public function index() {
        $this->loadView('intervention_index');
    }
}
?>