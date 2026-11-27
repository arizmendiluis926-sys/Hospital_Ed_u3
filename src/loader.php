<?php
/* Carga todas las clases del proyecto y crea las instancias globales (Logger/Conexión). */
require_once ROOT_PATH . '/src/utils/helpers.php';
require_once ROOT_PATH . '/src/utils/SimpleLogger.php';
require_once ROOT_PATH . '/src/utils/Auth.php';
require_once ROOT_PATH . '/src/FrontController.php';

/* Persistencia */
require_once ROOT_PATH . '/src/persistence/MyConnection.php';

/* Entidades */
require_once ROOT_PATH . '/src/persistence/entity/User.php';
require_once ROOT_PATH . '/src/persistence/entity/Specialty.php';
require_once ROOT_PATH . '/src/persistence/entity/Doctor.php';

/* Repositorios */
require_once ROOT_PATH . '/src/persistence/repository/Repository.php';
require_once ROOT_PATH . '/src/persistence/repository/RepositoryUser.php';
require_once ROOT_PATH . '/src/persistence/repository/RepositorySpecialty.php';
require_once ROOT_PATH . '/src/persistence/repository/RepositoryDoctor.php';

/* Controladores */
require_once ROOT_PATH . '/src/controller/Controller.php';
require_once ROOT_PATH . '/src/controller/ControllerUser.php';
require_once ROOT_PATH . '/src/controller/ControllerSpecialty.php';
require_once ROOT_PATH . '/src/controller/ControllerDoctor.php';

SimpleLogger::getInstance()->info("Aplicación iniciada", ["uri" => $_SERVER['REQUEST_URI'] ?? '']);
