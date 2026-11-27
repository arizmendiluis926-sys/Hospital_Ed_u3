<?php
class ControllerUser extends Controller {
    private static ?ControllerUser $instance = null;

    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->repository = new RepositoryUser();
    }

    protected function validate(object $object): bool {
        if ($object->getId() < 0) throw new Exception("El ID del objeto no es válido");
        if ($object->getName() === "") throw new Exception("Se debe proporcionar un nombre");
        if (!preg_match('/^[0-9+\-\s()]{7,20}$/', $object->getPhone())) throw new Exception("El teléfono no es válido");
        if (!filter_var($object->getEmail(), FILTER_VALIDATE_EMAIL)) throw new Exception("El correo electrónico no es válido");
        if ($object->getPassword() === "") throw new Exception("Se debe proporcionar una contraseña");
        return true;
    }

    /* ======================= CRUD de usuarios (requiere sesión) ======================= */

    public function main(): void {
        $errors = [];
        $listUser = [];
        try {
            $listUser = $this->getRepository()->getAll();
        } catch (Exception $ex) {
            $errors[] = "No se pudo cargar el listado de usuarios.";
        }
        $this->render('user/main', compact('listUser', 'errors'));
    }

    public function form(): void {
        $errors = [];
        $objUser = new User();
        $id = (int)($_GET['id'] ?? 0);
        $titleDlg = "Agregar usuario";

        if ($id > 0) {
            $titleDlg = "Editar usuario";
            try {
                $objUser = $this->getRepository()->getById($id);
            } catch (Exception $ex) { $objUser = null; }
            if ($objUser === null) {
                flash('warning', 'El usuario solicitado no existe.');
                redirect('usuarios');
            }
        }
        $this->render('user/data', compact('titleDlg', 'objUser', 'errors'));
    }

    public function saveAction(): void {
        $this->requirePost('usuarios');
        $errors = [];
        $obj = new User();
        $obj->setId((int)($_POST['id'] ?? 0));
        $obj->setName(trim($_POST['name'] ?? ''));
        $obj->setPhone(trim($_POST['phone'] ?? ''));
        $obj->setEmail(strtolower(trim($_POST['email'] ?? '')));
        $plain = (string)($_POST['password'] ?? '');

        try {
            if ($obj->getId() === 0) {
                // Usuario nuevo: la contraseña es obligatoria y se cifra
                if (strlen($plain) < 8) throw new Exception("La contraseña debe tener al menos 8 caracteres");
                $obj->setPassword(password_hash($plain, PASSWORD_DEFAULT));
            } else {
                // Edición: si no se escribe contraseña, se conserva la actual
                $current = $this->getRepository()->getById($obj->getId());
                if ($current === null) throw new Exception("El usuario no existe");
                if ($plain === '') {
                    $obj->setPassword($current->getPassword());
                } else {
                    if (strlen($plain) < 8) throw new Exception("La contraseña debe tener al menos 8 caracteres");
                    $obj->setPassword(password_hash($plain, PASSWORD_DEFAULT));
                }
            }
            $this->save($obj);
            flash('success', 'Usuario guardado correctamente.');
            SimpleLogger::getInstance()->info("Usuario guardado", ["por" => Auth::userId(), "id" => $obj->getId()]);
            redirect('usuarios');
        } catch (PDOException $ex) {
            $errors[] = $this->dbMessage($ex, "Ya existe un usuario con ese correo electrónico.");
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        $titleDlg = $obj->getId() > 0 ? "Editar usuario" : "Agregar usuario";
        $objUser = $obj;
        $this->render('user/data', compact('titleDlg', 'objUser', 'errors'));
    }

    public function delete(): void {
        $this->requirePost('usuarios');
        $id = (int)($_POST['id'] ?? 0);
        if ($id === Auth::userId()) {
            flash('warning', 'No puedes eliminar tu propia cuenta mientras tienes la sesión abierta.');
            redirect('usuarios');
        }
        try {
            $this->getRepository()->delete($id);
            flash('success', 'Usuario eliminado.');
            SimpleLogger::getInstance()->info("Usuario eliminado", ["por" => Auth::userId(), "id" => $id]);
        } catch (Exception $ex) {
            flash('danger', 'No se pudo eliminar al usuario.');
        }
        redirect('usuarios');
    }

    /* ======================= Autenticación ======================= */

    public function login(): void {
        if (Auth::check()) redirect('');
        $errors = [];
        $email = "";

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                if (!csrfVerify()) throw new Exception("Solicitud no válida. Recarga la página e intenta de nuevo.");
                $email = strtolower(trim($_POST['email'] ?? ''));
                $password = (string)($_POST['password'] ?? '');

                $user = $this->getRepository()->getByEmail($email);
                // Mismo mensaje para usuario inexistente o contraseña incorrecta (no revela cuál falló)
                if ($user === null || !password_verify($password, $user->getPassword())) {
                    SimpleLogger::getInstance()->info("Intento de login fallido", ["email" => $email]);
                    throw new Exception("Correo o contraseña incorrectos");
                }
                Auth::login($user);
                SimpleLogger::getInstance()->info("Inicio de sesión", ["id" => $user->getId()]);
                flash('success', 'Bienvenido(a), ' . $user->getName() . '.');
                redirect('');
            } catch (PDOException $ex) {
                $errors[] = "Error de base de datos. Intenta más tarde.";
            } catch (Exception $ex) {
                $errors[] = $ex->getMessage();
            }
        }
        $this->render('user/login', compact('errors', 'email'));
    }

    /** Registro público de nuevos usuarios */
    public function register(): void {
        if (Auth::check()) redirect('');
        $errors = [];
        $objUser = new User();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                if (!csrfVerify()) throw new Exception("Solicitud no válida. Recarga la página e intenta de nuevo.");
                $objUser->setName(trim($_POST['name'] ?? ''));
                $objUser->setPhone(trim($_POST['phone'] ?? ''));
                $objUser->setEmail(strtolower(trim($_POST['email'] ?? '')));
                $plain = (string)($_POST['password'] ?? '');
                if (strlen($plain) < 8) throw new Exception("La contraseña debe tener al menos 8 caracteres");
                if ($plain !== (string)($_POST['password2'] ?? '')) throw new Exception("Las contraseñas no coinciden");
                $objUser->setPassword(password_hash($plain, PASSWORD_DEFAULT));

                $this->save($objUser);
                SimpleLogger::getInstance()->info("Usuario registrado", ["email" => $objUser->getEmail()]);
                flash('success', 'Cuenta creada. Ya puedes iniciar sesión.');
                redirect('login');
            } catch (PDOException $ex) {
                $errors[] = $this->dbMessage($ex, "Ya existe una cuenta con ese correo electrónico.");
            } catch (Exception $ex) {
                $errors[] = $ex->getMessage();
            }
        }
        $this->render('user/register', compact('errors', 'objUser'));
    }

    public function logout(): void {
        // El cierre de sesión solo se acepta por POST con token CSRF (evita cierres forzados desde otros sitios)
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrfVerify()) redirect('');
        SimpleLogger::getInstance()->info("Cierre de sesión", ["id" => Auth::userId()]);
        Auth::logout();
        // Reinicia sesión limpia para poder mostrar el mensaje
        session_start();
        flash('info', 'Has cerrado sesión correctamente.');
        redirect('');
    }
}
