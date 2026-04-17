<?php
require_once '../controllers/Controller.php';

class CoproprietaireController extends Controller {
    public function index() {
        $coproModel    = $this->loadModel('Coproprietaire');
        $residenceModel = $this->loadModel('Residence');
        $this->loadView('coproprietaire', [
            'coproprietaires' => $coproModel->getAll(),
            'residences'      => $residenceModel->getAll(),
            'total'           => $coproModel->count(),
        ]);
    }

    public function nouveau() {
        $residenceModel = $this->loadModel('Residence');
        $this->loadView('nouveau_coproprietaire', [
            'residences' => $residenceModel->getAll(),
        ]);
    }

    public function enregistrer() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $coproprietaireModel = $this->loadModel('Coproprietaire');

            $full_name  = trim($_POST['nom'] ?? '');
            $name_parts = explode(' ', $full_name, 2);
            $nom        = $name_parts[0] ?? '';
            $prenom     = $name_parts[1] ?? '';

            $data = [
                'nom'                => $nom,
                'prenom'             => $prenom,
                'email'              => trim($_POST['email'] ?? ''),
                'telephone'          => trim($_POST['telephone'] ?? ''),
                'numero_appartement' => trim($_POST['lot_reference'] ?? ''),
                'residence_id'       => filter_input(INPUT_POST, 'residence', FILTER_VALIDATE_INT) ?: null,
                'superficie'         => filter_var($_POST['surface'] ?? '', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION) ?: null,
                'type_bien'          => 'appartement'
            ];

            if ($data['nom'] && $data['email']) {
                $success = $coproprietaireModel->create($data);
                if ($success) {
                    header('Location: ?url=coproprietaire/index&success=1');
                    exit;
                }
            }

            header('Location: ?url=coproprietaire/nouveau&error=1');
            exit;
        }
    }

    public function supprimer() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id) {
            $model = $this->loadModel('Coproprietaire');
            $model->delete($id);
        }
        header('Location: ?url=coproprietaire/index&deleted=1');
        exit;
    }
}
?>