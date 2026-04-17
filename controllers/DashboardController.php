<?php
require_once '../controllers/Controller.php';

class DashboardController extends Controller {
    public function index() {
        $residenceModel    = $this->loadModel('Residence');
        $coproModel        = $this->loadModel('Coproprietaire');
        $paymentModel      = $this->loadModel('Payment');

        $data = [
            'total_residences'    => $residenceModel->count(),
            'total_coproprietaires' => $coproModel->count(),
            'total_paiements'     => $paymentModel->totalAmount(),
            'nb_paiements'        => $paymentModel->count(),
            'derniers_paiements'  => $paymentModel->getRecent(5),
        ];

        $this->loadView('dashboard', $data);
    }
}
?>