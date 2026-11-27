<?php
/* Controlador base: conecta las vistas con el repositorio y concentra la lógica de negocio común. */
abstract class Controller {
    protected ?Repository $repository = null;

    public function getRepository(): Repository {
        return $this->repository;
    }

    /** Lanza Exception con el mensaje de error si el objeto no es válido. */
    abstract protected function validate(object $object): bool;

    public function save(object $object): bool {
        try {
            if ($this->validate($object)) {
                return $this->repository->save($object);
            }
            return false;
        } catch (Exception $ex) {
            SimpleLogger::getInstance()->error("Error al procesar save", [
                "error" => $ex->getMessage(), "clase" => get_class($this)
            ]);
            throw $ex;
        }
    }

    /** Carga una vista de /view pasándole variables. */
    protected function render(string $view, array $data = []): void {
        extract($data);
        require ROOT_PATH . '/view/' . $view . '.php';
    }

    /** Las acciones que modifican datos solo aceptan POST con token CSRF válido. */
    protected function requirePost(string $backRoute): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrfVerify()) {
            flash('danger', 'Solicitud no válida. Intenta de nuevo.');
            redirect($backRoute);
        }
    }

    /** Traduce errores comunes de MariaDB a mensajes entendibles. */
    protected function dbMessage(PDOException $ex, string $duplicate = "Ya existe un registro con esos datos.",
                                 string $inUse = "No se puede eliminar: el registro está en uso."): string {
        $code = $ex->errorInfo[1] ?? 0;
        if ($code === 1062) return $duplicate;
        if ($code === 1451) return $inUse;
        if ($code === 1452) return "La referencia seleccionada no existe.";
        return "Error de base de datos. Consulta el log.";
    }
}
