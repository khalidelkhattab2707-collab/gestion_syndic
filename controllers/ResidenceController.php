<?php
require_once '../controllers/Controller.php';

class ResidenceController extends Controller {
    public function index() {
        $residenceModel = $this->loadModel('Residence');
        $this->loadView('gestion_residences', [
            'residences'       => $residenceModel->getAll(),
            'total_residences' => $residenceModel->count(),
        ]);
    }

    public function nouveau() {
        $this->loadView('nouvelle_residence');
    }

    public function enregistrer() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $residenceModel = $this->loadModel('Residence');

            $data = [
                'nom'                => trim($_POST['nom_residence'] ?? ''),
                'ville'              => trim($_POST['ville'] ?? ''),
                'nombre_unites'      => filter_input(INPUT_POST, 'unites', FILTER_VALIDATE_INT),
                'annee_construction' => filter_input(INPUT_POST, 'annee_construction', FILTER_VALIDATE_INT),
                'adresse'            => trim($_POST['adresse'] ?? ''),
                'description'        => trim($_POST['description'] ?? '')
            ];

            if ($data['nom'] && $data['adresse']) {
                $success = $residenceModel->create($data);
                if ($success) {
                    header('Location: ?url=residence/index&success=1');
                    exit;
                }
            }

            header('Location: ?url=residence/nouveau&error=1');
            exit;
        }
    }

    public function details() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $residenceModel = $this->loadModel('Residence');
        $residence = $id ? $residenceModel->getById($id) : null;
        $this->loadView('details_residence', ['residence' => $residence]);
    }

    public function supprimer() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id) {
            $residenceModel = $this->loadModel('Residence');
            $residenceModel->delete($id);
        }
        header('Location: ?url=residence/index&deleted=1');
        exit;
    }
}
?>