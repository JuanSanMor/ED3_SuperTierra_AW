<?php
class ControllerArmament extends Controller
{
    private static ?ControllerArmament $instance = null;

    public static function getInstance(): self
    {
        if (self::$instance === null) self::$instance = new self();
        return self::$instance;
    }

    public function __construct() { $this->repository = new RepositoryArmament(); }

    protected function validate($object): bool
    {
        if ($object->getId() < 0) throw new Exception("El ID no es válido.");
        if ($object->getName() === "") throw new Exception("Se debe proporcionar el nombre del armamento.");
        if ($object->getQuantity() < 0) throw new Exception("La cantidad no puede ser negativa.");
        return true;
    }

    public function main(): void
    {
        $items = [];
        $units = [];
        $errors = [];
        try {
            $items = $this->getRepository()->getAll();
            $units = (new RepositoryMilitaryUnit())->getAll();
        } catch (Exception $ex) { $errors[] = $ex->getMessage(); }
        require_once("./view/military/armamentMain.php");
    }

    public function new(): void
    {
        $title = "Registrar armamento";
        $item = new Armament();
        $units = (new RepositoryMilitaryUnit())->getAll();
        $errors = [];
        try {
            if (!empty($_POST)) {
                $item->setId(isset($_POST["id"]) ? (int)$_POST["id"] : 0);
                $item->setName($_POST["name"] ?? "");
                $item->setCaliber($_POST["caliber"] ?? "");
                $item->setQuantity((int)($_POST["quantity"] ?? 0));
                $item->setStatus($_POST["status"] ?? "");
                $item->setUnitId((int)($_POST["unit_id"] ?? 0));
                $this->save($item);
                $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
                header("Location: {$base}/armamento");
                exit;
            }
        } catch (Exception $ex) { $errors[] = $ex->getMessage(); }
        require_once("./view/military/armamentForm.php");
    }

    public function edit(): void
    {
        $title = "Editar armamento";
        $item = new Armament();
        $units = (new RepositoryMilitaryUnit())->getAll();
        $errors = [];
        try { if (!empty($_POST)) $item = $this->getRepository()->getById((int)$_POST["id"]); }
        catch (Exception $ex) { $errors[] = $ex->getMessage(); }
        require_once("./view/military/armamentForm.php");
    }

    public function delete(): void
    {
        try { if (!empty($_POST)) $this->getRepository()->delete((int)$_POST["id"]); }
        catch (Exception $ex) { SimpleLogger::getInstance()->error("Error al eliminar armamento", ["error" => $ex->getMessage()]); }
        header("Location: ../armamento");
        exit;
    }
}
