<?php
class PostData {
	public static $tablename = "post";

	// Declaramos las propiedades para evitar "dynamic properties deprecated"
	public $id;
	public $title;
	public $content;
	public $image;
	public $link;
	public $category_id;
	public $is_public;
	public $is_featured;
	public $created_at;

	// Extras que ya usa tu sistema en otras partes
	public $short_name;
	public $code;
	public $name;
	public $description;
	public $offer_txt;
	public $order_at;
	public $is_new;
	public $is_offer;

	public function __construct(){
		$this->title       = "";
		$this->content     = "";
		$this->image       = "";
		$this->link        = "";
		$this->category_id = null;
		$this->is_public   = 0;
		$this->is_featured = 0;
		$this->created_at  = "NOW()";
	}

	public function getUnit(){
		return UnitData::getById($this->unit_id);
	}

	// INSERT
	public function add(){
		$con = Database::getCon();

		$short_name  = $con->real_escape_string((string)$this->short_name);
		$code        = $con->real_escape_string((string)$this->code);
		$name        = $con->real_escape_string((string)$this->name);
		$description = $con->real_escape_string((string)$this->description);
		$image       = $con->real_escape_string((string)$this->image);
		$link        = $con->real_escape_string((string)$this->link);

		$category_id_sql = is_null($this->category_id) ? "NULL" : (int)$this->category_id;
		$is_public       = (int)$this->is_public;
		$is_featured     = (int)$this->is_featured;

		// created_at se asume "NOW()" u otra expresión SQL ya válida
		$created_at_sql  = $this->created_at; 

		$sql  = "INSERT INTO ".self::$tablename." ";
		$sql .= "(short_name,code,name,description,image,link,category_id,is_public,is_featured,created_at) ";
		$sql .= "VALUES (";
		$sql .= "\"$short_name\",";
		$sql .= "\"$code\",";
		$sql .= "\"$name\",";
		$sql .= "\"$description\",";
		$sql .= "\"$image\",";
		$sql .= "\"$link\",";
		$sql .= "$category_id_sql,";
		$sql .= "$is_public,";
		$sql .= "$is_featured,";
		$sql .= "$created_at_sql";
		$sql .= ")";

		Executor::doit($sql);
	}

	public static function delById($id){
		$id  = (int)$id;
		$sql = "DELETE FROM ".self::$tablename." WHERE id=$id";
		Executor::doit($sql);
	}

	public function del(){
		$id  = (int)$this->id;
		$sql = "DELETE FROM ".self::$tablename." WHERE id=$id";
		Executor::doit($sql);
	}

	// UPDATE principal
	public function update(){
		$con = Database::getCon();

		$code        = $con->real_escape_string((string)$this->code);
		$name        = $con->real_escape_string((string)$this->name);
		$description = $con->real_escape_string((string)$this->description);
		$link        = $con->real_escape_string((string)$this->link);

		$category_id_sql = is_null($this->category_id) ? "NULL" : (int)$this->category_id;
		$is_public       = (int)$this->is_public;
		$is_featured     = (int)$this->is_featured;
		$id              = (int)$this->id;

		$sql  = "UPDATE ".self::$tablename." SET ";
		$sql .= "code=\"$code\",";
		$sql .= "name=\"$name\",";
		$sql .= "description=\"$description\",";
		$sql .= "link=\"$link\",";
		$sql .= "is_public=$is_public,";
		$sql .= "is_featured=$is_featured,";
		$sql .= "category_id=$category_id_sql ";
		$sql .= "WHERE id=$id";

		Executor::doit($sql);
	}

	public function update_image(){
		$con   = Database::getCon();
		$image = $con->real_escape_string((string)$this->image);
		$id    = (int)$this->id;

		$sql = "UPDATE ".self::$tablename." SET image=\"$image\" WHERE id=$id";
		Executor::doit($sql);
	}

	public static function getById($id){
		$id   = (int)$id;
		$sql  = "SELECT * FROM ".self::$tablename." WHERE id=$id";
		$query = Executor::doit($sql);
		return Model::one($query[0], new PostData());
	}

	public static function getAll(){
		$sql   = "SELECT * FROM ".self::$tablename." ORDER BY created_at DESC";
		$query = Executor::doit($sql);
		return Model::many($query[0], new PostData());
	}

	public static function getPublicsByCategoryId($id){
		$id    = (int)$id;
		$sql   = "SELECT * FROM ".self::$tablename." WHERE category_id=$id AND is_public=1 ORDER BY created_at DESC";
		$query = Executor::doit($sql);
		return Model::many($query[0], new PostData());
	}

	public static function get4News(){
		$sql   = "SELECT * FROM ".self::$tablename." WHERE is_new=1 AND is_public=1 ORDER BY created_at DESC LIMIT 4";
		$query = Executor::doit($sql);
		return Model::many($query[0], new PostData());
	}

	public static function get4Offers(){
		$sql   = "SELECT * FROM ".self::$tablename." WHERE is_offer=1 AND is_public=1 ORDER BY created_at DESC LIMIT 4";
		$query = Executor::doit($sql);
		return Model::many($query[0], new PostData());
	}

	public static function getNews(){
		$sql   = "SELECT * FROM ".self::$tablename." WHERE is_new=1 AND is_public=1 ORDER BY created_at DESC LIMIT 4";
		$query = Executor::doit($sql);
		return Model::many($query[0], new PostData());
	}

	public static function getFeatureds(){
		$sql   = "SELECT * FROM ".self::$tablename." WHERE is_featured=1 AND is_public=1 ORDER BY created_at DESC LIMIT 6";
		$query = Executor::doit($sql);
		return Model::many($query[0], new PostData());
	}

	public static function getLike($q){
		$con = Database::getCon();
		$q   = $con->real_escape_string((string)$q);

		$sql  = "SELECT * FROM ".self::$tablename." ";
		$sql .= "WHERE name LIKE '%$q%' OR description LIKE '%$q%'";
		$query = Executor::doit($sql);
		return Model::many($query[0], new PostData());
	}
}
?>
