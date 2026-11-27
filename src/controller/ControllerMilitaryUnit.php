<?php
class ControllerMilitaryUnit extends Controller
{
    private static ?ControllerMilitaryUnit $instance = null;

    public static function getInstance(): self
    {
        if (self::$instance === null) self::$instance = new self();
        return self::$instance;
    }

    public function __construct() { $this->repository = new RepositoryMilitaryUnit(); }

    protected function validate($object): bool
    {
        if ($object->getId() < 0) throw new Exception("El ID no es válido.");
        if ($object->getName() === "") throw new Exception("Se debe proporcionar el nombre de la unidad.");
        if ($object->getLocation() === "") throw new Exception("Se debe proporcionar la ubicación.");
        return true;
    }

    public function main(): void
    {
        $units = [];
        $errors = [];
        try { $units = $this->getRepository()->getAll(); } catch (Exception $ex) { $errors[] = $ex->getMessage(); }
        require_once("./view/military/unitMain.php");
    }

    public function new(): void
    {
        $title = "Registrar unidad";
        $unit = new MilitaryUnit();
        $errors = [];
        try {
            if (!empty($_POST)) {
                $unit->setId(isset($_POST["id"]) ? (int)$_POST["id"] : 0);
                $unit->setName($_POST["name"] ?? "");
                $unit->setLocation($_POST["location"] ?? "");
                $unit->setType($_POST["type"] ?? "");
                $unit->setStatus($_POST["status"] ?? "");
                $unit->setDescription($_POST["description"] ?? "");
                $this->save($unit);
                $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
                header("Location: {$base}/unidades");
                exit;
            }
        } catch (Exception $ex) { $errors[] = $ex->getMessage(); }
        require_once("./view/military/unitForm.php");
    }

    public function edit(): void
    {
        $title = "Editar unidad";
        $unit = new MilitaryUnit();
        $errors = [];
        try {
            if (!empty($_POST)) $unit = $this->getRepository()->getById((int)$_POST["id"]);
        } catch (Exception $ex) { $errors[] = $ex->getMessage(); }
        require_once("./view/military/unitForm.php");
    }

    public function delete(): void
    {
        try { if (!empty($_POST)) $this->getRepository()->delete((int)$_POST["id"]); }
        catch (Exception $ex) { SimpleLogger::getInstance()->error("Error al eliminar unidad", ["error" => $ex->getMessage()]); }
        header("Location: ../unidades");
        exit;
    }
}
