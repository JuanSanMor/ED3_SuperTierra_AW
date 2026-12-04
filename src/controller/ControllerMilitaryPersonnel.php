<?php
class ControllerMilitaryPersonnel extends Controller
{
    private static ?ControllerMilitaryPersonnel $instance = null;

    public static function getInstance(): self
    {
        if (self::$instance === null) self::$instance = new self();
        return self::$instance;
    }

    public function __construct()
    {
        $this->repository = new RepositoryMilitaryPersonnel();
    }

    protected function validate($object): bool
    {
        if ($object->getId() < 0) throw new Exception("El ID no es válido.");
        if ($object->getName() === "") throw new Exception("Se debe proporcionar el nombre.");
        if ($object->getRank() === "") throw new Exception("Se debe proporcionar el rango.");
        if ($object->getSpecialty() === "") throw new Exception("Se debe proporcionar la especialidad.");
        if ($object->getStatus() === "") throw new Exception("Se debe seleccionar un estado.");
        if ($object->getUnitId() < 1) throw new Exception("Se debe asignar una unidad.");
        return true;
    }

    public function main(): void
    {
        $personnelList = [];
        $units = [];
        $errors = [];
        try {
            $personnelList = $this->getRepository()->getAll();
            $units = (new RepositoryMilitaryUnit())->getAll();
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/military/personnelMain.php");
    }

    public function new(): void
    {
        $title = "Registrar personal";
        $personnel = new MilitaryPersonnel();
        $units = (new RepositoryMilitaryUnit())->getAll();
        $errors = [];
        try {
            if (!empty($_POST)) {
                $personnel->setId(isset($_POST["id"]) ? (int)$_POST["id"] : 0);
                $personnel->setName(trim($_POST["name"] ?? ""));
                $personnel->setRank(trim($_POST["rank"] ?? ""));
                $personnel->setSpecialty(trim($_POST["specialty"] ?? ""));
                $personnel->setStatus($_POST["status"] ?? "");
                $personnel->setUnitId((int)($_POST["unit_id"] ?? 0));
                $this->save($personnel);
                $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
                header("Location: {$base}/personal");
                exit;
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/military/personnelForm.php");
    }

    public function edit(): void
    {
        $title = "Editar personal";
        $personnel = new MilitaryPersonnel();
        $units = (new RepositoryMilitaryUnit())->getAll();
        $errors = [];
        try {
            if (!empty($_POST)) {
                $personnel = $this->getRepository()->getById((int)$_POST["id"]);
                if ($personnel === null) throw new Exception("No se encontró el registro de personal.");
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/military/personnelForm.php");
    }

    public function delete(): void
    {
        try {
            if (!empty($_POST)) $this->getRepository()->delete((int)$_POST["id"]);
        } catch (Exception $ex) {
            SimpleLogger::getInstance()->error("Error al eliminar personal", ["error" => $ex->getMessage()]);
        }
        header("Location: ../personal");
        exit;
    }
}
