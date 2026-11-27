<?php
class ControllerSpecialty extends Controller {
    private static ?ControllerSpecialty $instance = null;

    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->repository = new RepositorySpecialty();
    }

    protected function validate(object $object): bool {
        if ($object->getId() < 0) throw new Exception("El ID del objeto no es válido");
        if ($object->getName() === "") throw new Exception("Se debe proporcionar un nombre");
        if (!preg_match('/^.{1,80}$/u', $object->getName())) throw new Exception("El nombre no puede exceder 80 caracteres");
        if ($object->getDescription() === "") throw new Exception("Se debe proporcionar una descripción");
        return true;
    }

    /** Listado (público) */
    public function main(): void {
        $errors = [];
        $listSpecialty = [];
        try {
            $listSpecialty = $this->getRepository()->getAll();
        } catch (Exception $ex) {
            $errors[] = "No se pudo cargar el listado de especialidades.";
        }
        $this->render('specialty/main', compact('listSpecialty', 'errors'));
    }

    /** Muestra el formulario vacío (new) o con datos (edit?id=N) */
    public function form(): void {
        $errors = [];
        $objSpecialty = new Specialty();
        $id = (int)($_GET['id'] ?? 0);
        $titleDlg = "Agregar especialidad";

        if ($id > 0) {
            $titleDlg = "Editar especialidad";
            try {
                $objSpecialty = $this->getRepository()->getById($id);
            } catch (Exception $ex) { $objSpecialty = null; }
            if ($objSpecialty === null) {
                flash('warning', 'La especialidad solicitada no existe.');
                redirect('especialidades');
            }
        }
        $this->render('specialty/data', compact('titleDlg', 'objSpecialty', 'errors'));
    }

    public function saveAction(): void {
        $this->requirePost('especialidades');
        $errors = [];
        $obj = new Specialty();
        $obj->setId((int)($_POST['id'] ?? 0));
        $obj->setName(trim($_POST['name'] ?? ''));
        $obj->setDescription(trim($_POST['description'] ?? ''));

        try {
            $this->save($obj);
            flash('success', 'Especialidad guardada correctamente.');
            SimpleLogger::getInstance()->info("Especialidad guardada", ["usuario" => Auth::userId(), "id" => $obj->getId()]);
            redirect('especialidades');
        } catch (PDOException $ex) {
            $errors[] = $this->dbMessage($ex, "Ya existe una especialidad con ese nombre.");
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        $titleDlg = $obj->getId() > 0 ? "Editar especialidad" : "Agregar especialidad";
        $objSpecialty = $obj;
        $this->render('specialty/data', compact('titleDlg', 'objSpecialty', 'errors'));
    }

    public function delete(): void {
        $this->requirePost('especialidades');
        try {
            $this->getRepository()->delete((int)($_POST['id'] ?? 0));
            flash('success', 'Especialidad eliminada.');
            SimpleLogger::getInstance()->info("Especialidad eliminada", ["usuario" => Auth::userId(), "id" => $_POST['id'] ?? 0]);
        } catch (PDOException $ex) {
            flash('danger', $this->dbMessage($ex, "", "No se puede eliminar: hay doctores asignados a esta especialidad."));
        } catch (Exception $ex) {
            flash('danger', 'No se pudo eliminar la especialidad.');
        }
        redirect('especialidades');
    }
}
