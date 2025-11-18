    <?php
    require_once "conexion.php";

    class Automovil {
        private $db;

        public function __construct() {
            $this->db = conexion::getInstance()->getConnection();
        }

        // =============================
        // OBTENER TODOS LOS AUTOMÓVILES
        // =============================
        public function obtenerAutomoviles() {
        try {
            $query = "SELECT 
                        a.idAutomovil,
                        a.Modelo AS modelo,
                        a.precio,
                        a.foto,
                        a.idMarca,
                        m.nombreMarca AS marca
                    FROM automoviles a
                    INNER JOIN marcas m ON a.idMarca = m.idMarca
                    ORDER BY a.idAutomovil DESC";

            $stmt = $this->db->prepare($query);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("ERROR obtenerAutomoviles(): " . $e->getMessage());
            return [];
        }
    }


        // =============================
        // OBTENER AUTOMÓVIL POR ID
        // =============================
        public function obtenerPorId($idAutomovil) {

    $sql = "SELECT 
        a.idAutomovil,
        a.Modelo AS modelo,
        a.precio,
        a.foto,
        a.idMarca,
        m.nombreMarca
        FROM automoviles a
        JOIN marcas m ON a.idMarca = m.idMarca
        WHERE a.idAutomovil = :id
        LIMIT 1";


    $stmt = $this->db->prepare($sql);
    $stmt->execute([":id" => $idAutomovil]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}


        // =============================
        // AGREGAR AUTOMÓVIL
        // =============================
        public function agregarAutomovil($marca, $modelo, $precio, $foto) {
            try {
                $query = "INSERT INTO automoviles (idMarca, Modelo, precio, foto)
                        VALUES (:marca, :modelo, :precio, :foto)";

                $stmt = $this->db->prepare($query);
                $stmt->bindParam(":marca", $marca, PDO::PARAM_INT);
                $stmt->bindParam(":modelo", $modelo);
                $stmt->bindParam(":precio", $precio);
                $stmt->bindParam(":foto", $foto);

                return $stmt->execute();

            } catch (PDOException $e) {
                error_log("ERROR agregarAutomovil(): " . $e->getMessage());
                return false;
            }
        }

        // =============================
        // ACTUALIZAR AUTOMÓVIL
        // =============================
        public function actualizarAutomovil($id, $marca, $modelo, $precio, $foto) {
            try {
                $query = "UPDATE automoviles 
                        SET idMarca = :marca,
                            Modelo = :modelo,
                            precio = :precio,
                            foto = :foto
                        WHERE idAutomovil = :id";

                $stmt = $this->db->prepare($query);

                $stmt->bindParam(":id", $id, PDO::PARAM_INT);
                $stmt->bindParam(":marca", $marca, PDO::PARAM_INT);
                $stmt->bindParam(":modelo", $modelo);
                $stmt->bindParam(":precio", $precio);
                $stmt->bindParam(":foto", $foto);

                return $stmt->execute();

            } catch (PDOException $e) {
                error_log("ERROR actualizarAutomovil(): " . $e->getMessage());
                return false;
            }
        }

        // =============================
        // ELIMINAR AUTOMÓVIL
        // =============================
        public function eliminarAutomovil($id) {
            try {
                $query = "DELETE FROM automoviles WHERE idAutomovil = :id";
                $stmt = $this->db->prepare($query);
                $stmt->bindParam(":id", $id, PDO::PARAM_INT);

                return $stmt->execute();

            } catch (PDOException $e) {
                error_log("ERROR eliminarAutomovil(): " . $e->getMessage());
                return false;
            }
        }


        public function obtenerDisponibles() {
    $query = "SELECT 
                a.idAutomovil,
                a.Modelo,
                a.precio,
                a.foto,
                m.nombreMarca AS marca
                FROM automoviles a
                INNER JOIN marcas m ON a.idMarca = m.idMarca
                WHERE a.vendido = 0 OR a.vendido IS NULL";

    $stmt = $this->db->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


        // =============================
        // MARCAR COMO VENDIDO
        // =============================
        public function marcarVendido($idAutomovil) {
            try {
                $sql = "UPDATE automoviles SET vendido = 1 WHERE idAutomovil = :id";
                $stmt = $this->db->prepare($sql);
                return $stmt->execute([":id" => $idAutomovil]);

            } catch (PDOException $e) {
                error_log("ERROR marcarVendido(): " . $e->getMessage());
                return false;
            }
        }
    }
