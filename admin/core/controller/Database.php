<?php
class Database {
    public static $db;
    public static $con;

    // ✅ Declaramos las propiedades para evitar "dynamic property deprecated"
    public $user;
    public $pass;
    public $host;
    public $ddbb;

    public function __construct(){
        $this->user = "brightro_katalog";    // Usuario de la base de datos
        $this->pass = "rootadmin01";         // Contraseña de la base de datos
        $this->host = "localhost";           // Host (según DirectAdmin)
        $this->ddbb = "brightro_katalog";    // Nombre de la base de datos
    }

    public function connect(){
        $con = new mysqli($this->host, $this->user, $this->pass, $this->ddbb);
        if ($con->connect_error) {
            die("Error de conexión: " . $con->connect_error);
        }
        return $con;
    }

    public static function getCon(){
        if (self::$con == null && self::$db == null) {
            self::$db  = new Database();
            self::$con = self::$db->connect();
        }
        return self::$con;
    }
}
?>
