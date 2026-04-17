<?php
require_once '../controllers/Controller.php';

class PaymentController extends Controller {
    public function index() {
        $paymentModel = $this->loadModel('Payment');
        $this->loadView('paiements', [
            'paiements' => $paymentModel->getAll(),
            'total'     => $paymentModel->totalAmount(),
            'nb'        => $paymentModel->count(),
        ]);
    }

    public function nouveau() {
        $coproModel = $this->loadModel('Coproprietaire');
        $paymentModel = $this->loadModel('Payment');
        $this->loadView('nouveau_paiement', [
            'derniers_paiements' => $paymentModel->getRecent(3),
            'coproprietaires'    => $coproModel->getAll(),
        ]);
    }

    public function enregistrer() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $paymentModel        = $this->loadModel('Payment');
            $coproprietaireModel = $this->loadModel('Coproprietaire');

            $montant        = filter_input(INPUT_POST, 'montant', FILTER_VALIDATE_FLOAT);
            $date_paiement  = $_POST['date_paiement'] ?? date('Y-m-d');
            $mode_reglement = $_POST['mode_reglement'] ?? 'virement';
            $mois           = filter_input(INPUT_POST, 'mois', FILTER_VALIDATE_INT);
            $annee          = filter_input(INPUT_POST, 'annee', FILTER_VALIDATE_INT);
            $copro_name     = trim($_POST['coproprietaire'] ?? '');

            $coproprietaire_id = $coproprietaireModel->findByName($copro_name);

            if ($coproprietaire_id && $montant > 0 && $mois && $annee) {
                $success = $paymentModel->create([
                    'coproprietaire_id' => $coproprietaire_id,
                    'montant'           => $montant,
                    'date_paiement'     => $date_paiement,
                    'mode_reglement'    => $mode_reglement,
                    'mois'              => $mois,
                    'annee'             => $annee,
                ]);

                if ($success) {
                    header('Location: ?url=payment/nouveau&success=1');
                    exit;
                }
            }

            header('Location: ?url=payment/nouveau&error=1');
            exit;
        }
    }

    public function supprimer() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id) {
            $model = $this->loadModel('Payment');
            $model->delete($id);
        }
        header('Location: ?url=payment/index&deleted=1');
        exit;
    }
}
?>