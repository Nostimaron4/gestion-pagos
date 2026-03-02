<?php
session_start();
ini_set('display_errors', 1);
Class Action {
	private $db;

	public function __construct() {
		ob_start();
   	include 'db_connect.php';
    
    $this->db = $conn;
	}
	function __destruct() {
	    $this->db->close();
	    ob_end_flush();
	}

	function login(){
		extract($_POST);		
		$qry = $this->db->query("SELECT * FROM users where username = '".$username."' and password = '".md5($password)."' ");
		if($qry->num_rows > 0){
			foreach ($qry->fetch_array() as $key => $value) {
				if($key != 'passwors' && !is_numeric($key))
					$_SESSION['login_'.$key] = $value;
			}
				return 1;
		}else{
			return 3;
		}
	}
	function login2(){
		
		extract($_POST);		
		$qry = $this->db->query("SELECT * FROM complainants where email = '".$email."' and password = '".md5($password)."' ");
		if($qry->num_rows > 0){
			foreach ($qry->fetch_array() as $key => $value) {
				if($key != 'passwors' && !is_numeric($key))
					$_SESSION['login_'.$key] = $value;
			}
				return 1;
		}else{
			return 3;
		}
	}
	function logout(){
		session_destroy();
		foreach ($_SESSION as $key => $value) {
			unset($_SESSION[$key]);
		}
		header("location:login.php");
	}
	function logout2(){
		session_destroy();
		foreach ($_SESSION as $key => $value) {
			unset($_SESSION[$key]);
		}
		header("location:../index.php");
	}

	function save_user(){
		extract($_POST);
		$data = " name = '$name' ";
		$data .= ", username = '$username' ";
		if(!empty($password))
		$data .= ", password = '".md5($password)."' ";
		$data .= ", type = '$type' ";
		if($type == 1)
			$establishment_id = 0;
		$data .= ", establishment_id = '$establishment_id' ";
		$chk = $this->db->query("Select * from users where username = '$username' and id !='$id' ")->num_rows;
		if($chk > 0){
			return 2;
			exit;
		}
		if(empty($id)){
			$save = $this->db->query("INSERT INTO users set ".$data);
		}else{
			$save = $this->db->query("UPDATE users set ".$data." where id = ".$id);
		}
		if($save){
			return 1;
		}
	}
	function delete_user(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM users where id = ".$id);
		if($delete)
			return 1;
	}
	function signup(){
		extract($_POST);
		$data = " name = '$name' ";
		$data .= ", email = '$email' ";
		$data .= ", address = '$address' ";
		$data .= ", contact = '$contact' ";
		$data .= ", password = '".md5($password)."' ";
		$chk = $this->db->query("SELECT * from complainants where email ='$email' ".(!empty($id) ? " and id != '$id' " : ''))->num_rows;
		if($chk > 0){
			return 3;
			exit;
		}
		if(empty($id))
			$save = $this->db->query("INSERT INTO complainants set $data");
		else
			$save = $this->db->query("UPDATE complainants set $data where id=$id ");
		if($save){
			if(empty($id))
				$id = $this->db->insert_id;
				$qry = $this->db->query("SELECT * FROM complainants where id = $id ");
				if($qry->num_rows > 0){
					foreach ($qry->fetch_array() as $key => $value) {
						if($key != 'password' && !is_numeric($key))
							$_SESSION['login_'.$key] = $value;
					}
						return 1;
				}else{
					return 3;
				}
		}
	}
	function update_account(){
		extract($_POST);
		$data = " name = '".$firstname.' '.$lastname."' ";
		$data .= ", username = '$email' ";
		if(!empty($password))
		$data .= ", password = '".md5($password)."' ";
		$chk = $this->db->query("SELECT * FROM users where username = '$email' and id != '{$_SESSION['login_id']}' ")->num_rows;
		if($chk > 0){
			return 2;
			exit;
		}
			$save = $this->db->query("UPDATE users set $data where id = '{$_SESSION['login_id']}' ");
		if($save){
			$data = '';
			foreach($_POST as $k => $v){
				if($k =='password')
					continue;
				if(empty($data) && !is_numeric($k) )
					$data = " $k = '$v' ";
				else
					$data .= ", $k = '$v' ";
			}
			if($_FILES['img']['tmp_name'] != ''){
							$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
							$move = move_uploaded_file($_FILES['img']['tmp_name'],'assets/uploads/'. $fname);
							$data .= ", avatar = '$fname' ";

			}
			$save_alumni = $this->db->query("UPDATE alumnus_bio set $data where id = '{$_SESSION['bio']['id']}' ");
			if($data){
				foreach ($_SESSION as $key => $value) {
					unset($_SESSION[$key]);
				}
				$login = $this->login2();
				if($login)
				return 1;
			}
		}
	}

	function save_settings(){
		extract($_POST);
		$data = " name = '".str_replace("'","&#x2019;",$name)."' ";
		$data .= ", email = '$email' ";
		$data .= ", contact = '$contact' ";
		$data .= ", about_content = '".htmlentities(str_replace("'","&#x2019;",$about))."' ";
		if($_FILES['img']['tmp_name'] != ''){
						$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
						$move = move_uploaded_file($_FILES['img']['tmp_name'],'assets/uploads/'. $fname);
					$data .= ", cover_img = '$fname' ";

		}
		
		// echo "INSERT INTO system_settings set ".$data;
		$chk = $this->db->query("SELECT * FROM system_settings");
		if($chk->num_rows > 0){
			$save = $this->db->query("UPDATE system_settings set ".$data);
		}else{
			$save = $this->db->query("INSERT INTO system_settings set ".$data);
		}
		if($save){
		$query = $this->db->query("SELECT * FROM system_settings limit 1")->fetch_array();
		foreach ($query as $key => $value) {
			if(!is_numeric($key))
				$_SESSION['system'][$key] = $value;
		}

			return 1;
				}
	}
	function save_course(){
    // Obtenemos los datos directamente del arreglo $_POST
    $id = isset($_POST['id']) ? $_POST['id'] : '';
    $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : '';
    $descripcion = isset($_POST['descripcion']) ? $_POST['descripcion'] : '';
    $limite_cupos = isset($_POST['limite_cupos']) ? $_POST['limite_cupos'] : 0;
    $duracion_meses = isset($_POST['duracion_meses']) ? $_POST['duracion_meses'] : 0;
    $costo_inscripcion = isset($_POST['costo_inscripcion']) ? $_POST['costo_inscripcion'] : 0;
    $costo_mensualidad = isset($_POST['costo_mensualidad']) ? $_POST['costo_mensualidad'] : 0;
    $estado = isset($_POST['estado']) ? $_POST['estado'] : 'Activo';

    // Armamos el set de datos para SQL
    $data = " nombre = '$nombre' ";
    $data .= ", descripcion = '$descripcion' ";
    $data .= ", limite_cupos = '$limite_cupos' ";
    $data .= ", duracion_meses = '$duracion_meses' ";
    $data .= ", costo_inscripcion = '$costo_inscripcion' ";
    $data .= ", costo_mensualidad = '$costo_mensualidad' ";
    $data .= ", estado = '$estado' ";

    // Verificamos si el nombre ya existe (excluyendo el actual si estamos editando)
    $where = !empty($id) ? " AND id != $id " : "";
    $check = $this->db->query("SELECT * FROM cursos WHERE nombre = '$nombre' $where")->num_rows;
    
    if($check > 0){
        return 2; // El nombre ya existe
    }

    if(empty($id)){
        // Insertar nuevo
        $save = $this->db->query("INSERT INTO cursos SET $data");
    } else {
        // Actualizar existente
        $save = $this->db->query("UPDATE cursos SET $data WHERE id = $id");
    }

    if($save){
        return 1;
    } else {
        // Si hay un error de base de datos, lo devolvemos para verlo en el alert
        return "Error DB: " . $this->db->error;
    }
}

    function delete_course(){
        extract($_POST);
        // Nota: Solo se debería borrar si no tiene alumnos inscritos (opcional)
        $delete = $this->db->query("DELETE FROM cursos where id = ".$id);
        if($delete) return 1;
    }
	function save_student(){
        extract($_POST);
        $data = "";
        foreach($_POST as $k => $v){
            // Definimos qué campos NO deben entrar en el string de la consulta
            if(!in_array($k, array('id')) && !is_numeric($k)){
                if(empty($data)){
                    $data .= " $k='$v' ";
                }else{
                    $data .= ", $k='$v' ";
                }
            }
        }

        // Validamos si la cédula ya existe (usando el nuevo nombre de campo 'cedula')
        // Si es una edición (id no vacío), ignoramos el registro actual
        $check = $this->db->query("SELECT * FROM estudiantes where cedula ='$cedula' ".(!empty($id) ? " and id != {$id} " : ''))->num_rows;
        
        if($check > 0){
            return 2; // Retorna 2 si la cédula ya existe
            exit;
        }

        if(empty($id)){
            // Insertar en la nueva tabla 'estudiantes'
            $save = $this->db->query("INSERT INTO estudiantes set $data");
        }else{
            // Actualizar en la nueva tabla 'estudiantes'
            $save = $this->db->query("UPDATE estudiantes set $data where id = $id");
        }

        if($save)
            return 1;
    }

    function delete_student(){
        extract($_POST);
        // Borrado físico del estudiante
        $delete = $this->db->query("DELETE FROM estudiantes where id = ".$id);
        if($delete){
            return 1;
        }
    }
	function save_fees(){
    // Recogemos los datos manualmente del POST para evitar errores de "Undefined variable"
    $id = isset($_POST['id']) ? $_POST['id'] : '';
    $estudiante_id = isset($_POST['estudiante_id']) ? $_POST['estudiante_id'] : '';
    $curso_id = isset($_POST['curso_id']) ? $_POST['curso_id'] : '';
    $total_pagar = isset($_POST['total_pagar']) ? $_POST['total_pagar'] : 0;

    // 1. Validar duplicados (solo si es una nueva matrícula)
    if(empty($id)){
        $check = $this->db->query("SELECT * FROM matriculas where estudiante_id = '$estudiante_id' and curso_id = '$curso_id' ")->num_rows;
        if($check > 0){
            return 2; // Error: Ya está inscrito
        }
    }

    // 2. Preparar la cadena de datos para SQL
    $data = " estudiante_id = '$estudiante_id' ";
    $data .= ", curso_id = '$curso_id' ";
    $data .= ", total_pagar = '$total_pagar' ";

    if(empty($id)){
        // Nueva Matrícula
        $data .= ", fecha_inscripcion = '" . date('Y-m-d') . "' ";
        $save = $this->db->query("INSERT INTO matriculas set $data");
    } else {
        // Editar Matrícula existente
        $save = $this->db->query("UPDATE matriculas set $data where id = $id");
    }

    if($save){
        return 1; // Éxito
    } else {
        return "Error DB: " . $this->db->error;
    }
}

function delete_fees(){
    extract($_POST);
    // Al borrar una matrícula, por integridad, deberíamos borrar sus pagos también
    $this->db->query("DELETE FROM pagos where matricula_id = ".$id);
    $delete = $this->db->query("DELETE FROM matriculas where id = ".$id);
    if($delete) return 1;
}
	function save_payment(){
    // Recogemos los datos del POST
    $id = isset($_POST['id']) ? $_POST['id'] : '';
    $matricula_id = isset($_POST['matricula_id']) ? $_POST['matricula_id'] : '';
    $monto = isset($_POST['monto']) ? $_POST['monto'] : 0;
    $observaciones = isset($_POST['observaciones']) ? $_POST['observaciones'] : '';

    $data = " matricula_id = '$matricula_id' ";
    $data .= ", monto = '$monto' ";
    $data .= ", observaciones = '$observaciones' ";

    if(empty($id)){
        $data .= ", fecha_pago = '".date('Y-m-d')."' ";
        $save = $this->db->query("INSERT INTO pagos SET $data");
        $id = $this->db->insert_id;
    } else {
        $save = $this->db->query("UPDATE pagos SET $data WHERE id = $id");
    }

    if($save){
        return json_encode(array('status'=>1, 'id'=>$id));
    }
}
	function delete_payment(){
    extract($_POST);
    $delete = $this->db->query("DELETE FROM pagos where id = ".$id);
    if($delete) return 1;
}
}