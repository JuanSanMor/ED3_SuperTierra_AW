<?php
class FrontController
{
    private $prefix;

    public function __construct()
    {
        $this->prefix = rtrim(str_replace('\\', '/', dirname($_SERVER["SCRIPT_NAME"] ?? "")), "/");
    }

    private function requireLogin(): void
    {
        if (!isset($_SESSION["login"])) {
            $base = $this->prefix;
            header("Location: {$base}/user/login");
            exit;
        }
    }

    public function getRoute()
    {
        $uri = parse_url($_SERVER["REQUEST_URI"] ?? "/", PHP_URL_PATH);
        $route = $uri ?: "/";
        if ($this->prefix !== "" && strpos($route, $this->prefix) === 0) {
            $route = substr($route, strlen($this->prefix));
        }
        $route = rtrim($route, "/") ?: "/";

        switch ($route) {
            case "/":
            case "/inicio":
                require_once("./view/inicio.php");
                break;
            case "/unidades":
                ControllerMilitaryUnit::getInstance()->main();
                break;
            case "/unidades/new":
                $this->requireLogin();
                ControllerMilitaryUnit::getInstance()->new();
                break;
            case "/unidades/edit":
                $this->requireLogin();
                ControllerMilitaryUnit::getInstance()->edit();
                break;
            case "/unidades/delete":
                $this->requireLogin();
                ControllerMilitaryUnit::getInstance()->delete();
                break;
            case "/armamento":
                $this->requireLogin();
                ControllerArmament::getInstance()->main();
                break;
            case "/armamento/new":
                $this->requireLogin();
                ControllerArmament::getInstance()->new();
                break;
            case "/armamento/edit":
                $this->requireLogin();
                ControllerArmament::getInstance()->edit();
                break;
            case "/armamento/delete":
                $this->requireLogin();
                ControllerArmament::getInstance()->delete();
                break;
            case "/misiones":
                $this->requireLogin();
                ControllerMission::getInstance()->main();
                break;
            case "/misiones/new":
                $this->requireLogin();
                ControllerMission::getInstance()->new();
                break;
            case "/misiones/edit":
                $this->requireLogin();
                ControllerMission::getInstance()->edit();
                break;
            case "/misiones/delete":
                $this->requireLogin();
                ControllerMission::getInstance()->delete();
                break;
            case "/personal":
                $this->requireLogin();
                ControllerMilitaryPersonnel::getInstance()->main();
                break;
            case "/personal/new":
                $this->requireLogin();
                ControllerMilitaryPersonnel::getInstance()->new();
                break;
            case "/personal/edit":
                $this->requireLogin();
                ControllerMilitaryPersonnel::getInstance()->edit();
                break;
            case "/personal/delete":
                $this->requireLogin();
                ControllerMilitaryPersonnel::getInstance()->delete();
                break;
            case "/metricas":
                require_once("./view/metricas.php");
                break;
            case "/admisiones":
                require_once("./view/admisiones.php");
                break;
            case "/noticias":
                require_once("./view/noticias.php");
                break;
            //rutas de oferta academica
            case "/ofertaAcademica/main":
                ControllerDegree::getInstance()->main();
                break;
            case "/ofertaAcademica/new":
                ControllerDegree::getInstance()->new();
                break;
            case "/ofertaAcademica/edit":
                ControllerDegree::getInstance()->edit();
                break;
            case "/ofertaAcademica/delete":
                ControllerDegree::getInstance()->delete();
                break;
            case "/user/main":
                ControllerUser::getInstance()->main();
                break;
            case "/user/new":
                ControllerUser::getInstance()->new();
                break;
            case "/user/edit":
                ControllerUser::getInstance()->edit();
                break;
            case "/user/delete":
                ControllerUser::getInstance()->delete();
                break;
            case "/user/login":
                ControllerUser::getInstance()->login();
                break;
            case "/user/logout":
                ControllerUser::getInstance()->logout();
                break;
            default:
                require_once("./view/admisiones.php");
                break;
        }
    }
}
