<?php
class ControllerMission extends Controller
{
    private static ?ControllerMission $instance = null;

    public static function getInstance(): self
    {
        if (self::$instance === null) self::$instance = new self();
        return self::$instance;
    }

    public function __construct()
    {
        $this->repository = new RepositoryMission();
    }

    protected function validate($object): bool
    {
        if ($object->getId() < 0) throw new Exception("El ID no es válido.");
        if ($object->getName() === "") throw new Exception("Se debe proporcionar el nombre de la misión.");
        if ($object->getDescription() === "") throw new Exception("Se debe proporcionar una descripción.");
        if ($object->getLocation() === "") throw new Exception("Se debe proporcionar la ubicación.");
        if ($object->getStatus() === "") throw new Exception("Se debe seleccionar un estado.");
        if ($object->getUnitId() < 1) throw new Exception("Se debe asignar una unidad.");

        $startDate = DateTimeImmutable::createFromFormat("!Y-m-d", $object->getStartDate());
        $endDate = DateTimeImmutable::createFromFormat("!Y-m-d", $object->getEndDate());
        if ($startDate === false || $startDate->format("Y-m-d") !== $object->getStartDate()) {
            throw new Exception("La fecha de inicio no es válida.");
        }
        if ($endDate === false || $endDate->format("Y-m-d") !== $object->getEndDate()) {
            throw new Exception("La fecha de término no es válida.");
        }
        if ($object->getStartDate() > $object->getEndDate()) {
            throw new Exception("La fecha de término debe ser igual o posterior a la fecha de inicio.");
        }

        return true;
    }

    public function main(): void
    {
        $missions = [];
        $units = [];
        $errors = [];
        try {
            $missions = $this->getRepository()->getAll();
            $units = (new RepositoryMilitaryUnit())->getAll();
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/military/missionMain.php");
    }

    public function new(): void
    {
        $title = "Registrar misión";
        $mission = new Mission();
        $units = (new RepositoryMilitaryUnit())->getAll();
        $errors = [];
        try {
            if (!empty($_POST)) {
                $mission->setId(isset($_POST["id"]) ? (int)$_POST["id"] : 0);
                $mission->setName(trim($_POST["name"] ?? ""));
                $mission->setDescription(trim($_POST["description"] ?? ""));
                $mission->setLocation(trim($_POST["location"] ?? ""));
                $mission->setStatus($_POST["status"] ?? "");
                $mission->setStartDate($_POST["start_date"] ?? "");
                $mission->setEndDate($_POST["end_date"] ?? "");
                $mission->setUnitId((int)($_POST["unit_id"] ?? 0));
                $this->save($mission);
                $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
                header("Location: {$base}/misiones");
                exit;
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/military/missionForm.php");
    }

    public function edit(): void
    {
        $title = "Editar misión";
        $mission = new Mission();
        $units = (new RepositoryMilitaryUnit())->getAll();
        $errors = [];
        try {
            if (!empty($_POST)) {
                $mission = $this->getRepository()->getById((int)$_POST["id"]);
                if ($mission === null) throw new Exception("No se encontró la misión.");
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/military/missionForm.php");
    }

    public function delete(): void
    {
        try {
            if (!empty($_POST)) $this->getRepository()->delete((int)$_POST["id"]);
        } catch (Exception $ex) {
            SimpleLogger::getInstance()->error("Error al eliminar misión", ["error" => $ex->getMessage()]);
        }
        header("Location: ../misiones");
        exit;
    }
}
