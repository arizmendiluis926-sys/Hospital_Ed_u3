<?php
class ControllerDoctor extends Controller {
    private static ?ControllerDoctor $instance = null;
    private RepositorySpecialty $repositorySpecialty;

    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->repository = new RepositoryDoctor();
        $this->repositorySpecialty = new RepositorySpecialty();
    }

    protected function validate(object $object): bool {
        if ($object->getId() < 0) throw new Exception("El ID del objeto no es válido");
        if ($object->getName() === "") throw new Exception("Se debe proporcionar el nombre del doctor");
        if (!preg_match('/^[A-Za-z0-9]{6,20}$/', $object->getLicense()))
            throw new Exception("La cédula profesional debe tener entre 6 y 20 letras o números");
        if ($object->getSpecialtyId() <= 0) throw new Exception("Selecciona una especialidad");
        if (!preg_match('/^[0-9+\-\s()]{7,20}$/', $object->getPhone()))
            throw new Exception("El teléfono no es válido");
        if (!filter_var($object->getEmail(), FILTER_VALIDATE_EMAIL))
            throw new Exception("El correo electrónico no es válido");
        return true;
    }

    /** Devuelve [id => nombre] de especialidades para selects y listados. */
    private function specialtyMap(): array {
        $map = [];
        foreach ($this->repositorySpecialty->getAll() as $s) {
            $map[$s->getId()] = $s->getName();
        }
        return $map;
    }

    public function main(): void {
        $errors = [];
        $listDoctor = [];
        $specialties = [];
        try {
            $listDoctor = $this->getRepository()->getAll();
            $specialties = $this->specialtyMap();
        } catch (Exception $ex) {
            $errors[] = "No se pudo cargar el listado de doctores.";
        }
        $this->render('doctor/main', compact('listDoctor', 'specialties', 'errors'));
    }

    public function form(): void {
        $errors = [];
        $objDoctor = new Doctor();
        $id = (int)($_GET['id'] ?? 0);
        $titleDlg = "Agregar doctor";

        if ($id > 0) {
            $titleDlg = "Editar doctor";
            try {
                $objDoctor = $this->getRepository()->getById($id);
            } catch (Exception $ex) { $objDoctor = null; }
            if ($objDoctor === null) {
                flash('warning', 'El doctor solicitado no existe.');
                redirect('doctores');
            }
        }
        $specialties = $this->specialtyMap();
        $this->render('doctor/data', compact('titleDlg', 'objDoctor', 'specialties', 'errors'));
    }

    public function saveAction(): void {
        $this->requirePost('doctores');
        $errors = [];
        $obj = new Doctor();
        $obj->setId((int)($_POST['id'] ?? 0));
        $obj->setName(trim($_POST['name'] ?? ''));
        $obj->setLicense(trim($_POST['license'] ?? ''));
        $obj->setSpecialtyId((int)($_POST['specialty_id'] ?? 0));
        $obj->setPhone(trim($_POST['phone'] ?? ''));
        $obj->setEmail(trim($_POST['email'] ?? ''));

        try {
            $this->save($obj);
            flash('success', 'Doctor guardado correctamente.');
            SimpleLogger::getInstance()->info("Doctor guardado", ["usuario" => Auth::userId(), "id" => $obj->getId()]);
            redirect('doctores');
        } catch (PDOException $ex) {
            $errors[] = $this->dbMessage($ex, "La cédula o el correo ya están registrados para otro doctor.");
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        $titleDlg = $obj->getId() > 0 ? "Editar doctor" : "Agregar doctor";
        $objDoctor = $obj;
        $specialties = $this->specialtyMap();
        $this->render('doctor/data', compact('titleDlg', 'objDoctor', 'specialties', 'errors'));
    }

    public function delete(): void {
        $this->requirePost('doctores');
        try {
            $this->getRepository()->delete((int)($_POST['id'] ?? 0));
            flash('success', 'Doctor eliminado.');
            SimpleLogger::getInstance()->info("Doctor eliminado", ["usuario" => Auth::userId(), "id" => $_POST['id'] ?? 0]);
        } catch (Exception $ex) {
            flash('danger', 'No se pudo eliminar al doctor.');
        }
        redirect('doctores');
    }
}
