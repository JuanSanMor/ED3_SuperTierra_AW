<?php
class ControllerUser extends Controller
{

    private static ?ControllerUser $instance = null; //varible statica de tipo ConrollerDegree 
    //llamada $instance nulla
    public static function getInstance(): self
    { //metodo paa recuperar una instancia de tipo 
        //ControllerDegree
        if (self::$instance === null) { //si 
            self::$instance = new self();
        }
        return self::$instance;
    }
    public function __construct()
    {
        $this->repository = new RepositoryUser();
    }
    protected function validate($object): bool
    {
        if ($object->getId() < 0) throw new Exception("el ID del objeto no es valido");
        if ($object->getName() === "") throw new Exception("Se debe proporcionar un nombre");
        if ($object->getPhone() === "") throw new Exception("Se debe proporcionar un teléfono");
        if ($object->getEmail() === "") throw new Exception("Se debe proporcionar un correo electrónico");
        if ($object->getPassword() === "") throw new Exception("Se debe proporcionar una contraseña");
        return true;
    }
    public function main(): void
    {
        $listDegree = array();
        $errors = [];
        try {
            $listDegree = $this->getRepository()->getAll();
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/user/MainUserView.php");
        return;
    }
    public function new(): void
    {
        $titleDlg = "Agregar información de usuario";
        $tipoPassword = "password";
        $objUser = new User();
        $errors = [];

        try {
            if (!empty($_POST)) {
                $objUser->setId($_POST["id"]);
                $objUser->setName($_POST["name"]);
                $objUser->setEmail($_POST["email"]);
                $objUser->setPhone($_POST["phone"]);
                $objUser->setPassword($_POST["password"]);
                if ($objUser->getId() === 0) {
                    $passwordSeguro = password_hash($_POST["password"], PASSWORD_DEFAULT);
                    $objUser->setPassword($passwordSeguro);
                } else {
                    $objUser->setPassword($_POST["password"]);
                }
                $this->getInstance()->save($objUser);
                header("Location: " . (isset($_SESSION["login"]) ? "./main" : "./login"));
                exit;
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/user/dataUserView.php");
    }

    public function edit(): void
    {
        $titleDlg = "Editar información de usuario";
        $tipoPassword = "hidden";
        $objUser = new User();
        $errors = [];

        try {
            if (!empty($_POST)) {
                $objUser = $this->getInstance()->getRepository()->getById($_POST["id"]);
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/user/dataUserView.php");
    }

    public function delete(): void
    {
        $errors = [];
        try {
            if (!empty($_POST)) {
                $this->getRepository()->delete((int) $_POST["id"]);
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        header("Location: ./main");
        exit;
    }

    public function login()
    {
        $errors = [];
        $email = "";
        $password = "";

        try {
            if (!empty($_POST)) {
                $email = $_POST["email"];
                $password = $_POST["password"];

                $user = $this->getRepository()->getByEmail($email);
                if ($user === null) {
                    throw new Exception("No se ha encontrado el usuario");
                }
                if (!password_verify($password, $user->getPassword())) {
                    throw new Exception("Contraseña incorrecta");
                }
                $_SESSION["userName"] = $user->getName();
                $_SESSION["userEmail"] = $user->getEmail();
                $_SESSION["login"] = 1;
                header("Location: ../");
                exit;
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/user/loginUserView.php");
    }

    public function logout()
    {
        session_destroy();
        header("Location: ../");
    }
}
