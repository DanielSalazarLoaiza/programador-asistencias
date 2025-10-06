<?php

class Clase
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function crear($fecha, $hora_inicio, $hora_fin, $ambiente_id, $instructor_id, $grupo_id, $dia_semana = null)
    {
        // Verificar si existe la columna dia_semana
        $verificar_columna = "SHOW COLUMNS FROM clases LIKE 'dia_semana'";
        $existe_columna = $this->db->query($verificar_columna);
        
        if ($existe_columna->num_rows == 0) {
            // Agregar columna si no existe
            $agregar_columna = "ALTER TABLE clases ADD COLUMN dia_semana VARCHAR(20) AFTER id_grupo";
            $this->db->query($agregar_columna);
        }
        
        $stmt = $this->db->prepare("INSERT INTO clases (fecha, hora_inicio, hora_fin, id_ambiente, id_instructor, id_grupo, dia_semana) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssiiss", $fecha, $hora_inicio, $hora_fin, $ambiente_id, $instructor_id, $grupo_id, $dia_semana);
        return $stmt->execute();
    }

    public function obtenerTodas()
    {
        $sql = "SELECT c.*, a.nombre AS ambiente_nombre, i.nombre AS instructor_nombre, g.nombre AS grupo_nombre 
                FROM clases c 
                LEFT JOIN ambientes a ON c.id_ambiente = a.id 
                LEFT JOIN instructores i ON c.id_instructor = i.id 
                LEFT JOIN grupos g ON c.id_grupo = g.id";
        $resultado = $this->db->query($sql);
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    public function obtenerPorId($id)
    {
        $sql = "SELECT c.*, a.nombre AS ambiente_nombre, i.nombre AS instructor_nombre, g.nombre AS grupo_nombre 
                FROM clases c 
                LEFT JOIN ambientes a ON c.id_ambiente = a.id 
                LEFT JOIN instructores i ON c.id_instructor = i.id 
                LEFT JOIN grupos g ON c.id_grupo = g.id 
                WHERE c.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function actualizar($id, $fecha, $hora_inicio, $hora_fin, $ambiente_id, $instructor_id, $grupo_id, $dia_semana)
    {
        $stmt = $this->db->prepare("UPDATE clases SET fecha = ?, hora_inicio = ?, hora_fin = ?, id_ambiente = ?, id_instructor = ?, id_grupo = ?, dia_semana = ? WHERE id = ?");
        $stmt->bind_param("sssiiisi", $fecha, $hora_inicio, $hora_fin, $ambiente_id, $instructor_id, $grupo_id, $dia_semana, $id);
        return $stmt->execute();
    }

    public function obtenerPorFecha($fecha)
    {
        $sql = "SELECT c.*, a.nombre AS ambiente_nombre, i.nombre AS instructor_nombre, g.nombre AS grupo_nombre 
                FROM clases c 
                LEFT JOIN ambientes a ON c.id_ambiente = a.id 
                LEFT JOIN instructores i ON c.id_instructor = i.id 
                LEFT JOIN grupos g ON c.id_grupo = g.id 
                WHERE c.fecha = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $fecha);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    public function eliminar($id)
    {
        $stmt = $this->db->prepare("DELETE FROM clases WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function haySolapamiento($fecha, $hora_inicio, $hora_fin, $ambiente_id, $dia_semana, $excluir_id = null)
    {
        $sql = "SELECT * FROM clases WHERE id != ? AND (fecha = ? OR dia_semana = ?) AND id_ambiente = ? AND ((? < hora_fin AND ? > hora_inicio))";
        $stmt = $this->db->prepare($sql);
        $excluir_id = $excluir_id ?: 0;
        $stmt->bind_param("ississ", $excluir_id, $fecha, $dia_semana, $ambiente_id, $hora_inicio, $hora_fin);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->num_rows > 0;
    }

    public function obtenerPorGrupo($grupo_id)
    {
        $sql = "SELECT c.*, a.nombre AS ambiente_nombre, i.nombre AS instructor_nombre, g.nombre AS grupo_nombre 
                FROM clases c 
                LEFT JOIN ambientes a ON c.id_ambiente = a.id 
                LEFT JOIN instructores i ON c.id_instructor = i.id 
                LEFT JOIN grupos g ON c.id_grupo = g.id 
                WHERE c.id_grupo = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $grupo_id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    public function obtenerPorAmbiente($ambiente_id)
    {
        $sql = "SELECT c.*, a.nombre AS ambiente_nombre, i.nombre AS instructor_nombre, g.nombre AS grupo_nombre 
                FROM clases c 
                LEFT JOIN ambientes a ON c.id_ambiente = a.id 
                LEFT JOIN instructores i ON c.id_instructor = i.id 
                LEFT JOIN grupos g ON c.id_grupo = g.id 
                WHERE c.id_ambiente = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $ambiente_id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    public function obtenerPorInstructor($instructor_id)
    {
        $sql = "SELECT c.*, a.nombre AS ambiente_nombre, i.nombre AS instructor_nombre, g.nombre AS grupo_nombre 
                FROM clases c 
                LEFT JOIN ambientes a ON c.id_ambiente = a.id 
                LEFT JOIN instructores i ON c.id_instructor = i.id 
                LEFT JOIN grupos g ON c.id_grupo = g.id 
                WHERE c.id_instructor = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $instructor_id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    public function obtenerGrupos()
    {
        $resultado = $this->db->query("SELECT * FROM grupos");
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    public function obtenerAmbientes()
    {
        $resultado = $this->db->query("SELECT * FROM ambientes");
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    public function obtenerInstructores()
    {
        $resultado = $this->db->query("SELECT * FROM instructores");
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    public function obtenerProgramas()
    {
        $resultado = $this->db->query("SELECT * FROM programas");
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    public function obtenerGruposPorPrograma($programa_id)
    {
        $stmt = $this->db->prepare("SELECT * FROM grupos WHERE id_programa = ?");
        $stmt->bind_param("i", $programa_id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    public function obtenerAprendicesPorGrupo($grupo_id)
    {
        $stmt = $this->db->prepare("SELECT * FROM aprendices WHERE id_grupo = ?");
        $stmt->bind_param("i", $grupo_id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    public function obtenerAsistenciasPorClase($clase_id)
    {
        $sql = "SELECT a.*, ap.nombre AS aprendiz_nombre 
                FROM asistencias a 
                JOIN aprendices ap ON a.id_aprendiz = ap.id 
                WHERE a.id_clase = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $clase_id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }
    
    public function obtenerPorDiaSemana($dia_semana)
    {
        $sql = "SELECT c.*, a.nombre AS ambiente_nombre, i.nombre AS instructor_nombre, g.nombre AS grupo_nombre 
                FROM clases c 
                LEFT JOIN ambientes a ON c.id_ambiente = a.id 
                LEFT JOIN instructores i ON c.id_instructor = i.id 
                LEFT JOIN grupos g ON c.id_grupo = g.id 
                WHERE c.dia_semana = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $dia_semana);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }
    
    public function obtenerPorDia($dia)
    {
        return $this->obtenerPorDiaSemana($dia);
    }

    public function obtenerNombreAmbiente($ambiente_id)
    {
        if (!$ambiente_id) {
            return "No asignado";
        }
        
        $consulta = "SELECT nombre FROM ambientes WHERE id = ?";
        $stmt = $this->db->prepare($consulta);
        $stmt->bind_param("i", $ambiente_id);
        $stmt->execute();
     
        $nombre = null;
        $stmt->bind_result($nombre);
        $stmt->fetch();
        $stmt->close();
        
        return $nombre ?: "No encontrado";
    }

    public function obtenerNombreInstructor($instructor_id)
    {
        if (!$instructor_id) {
            return "No asignado";
        }
        
        $consulta = "SELECT nombre FROM instructores WHERE id = ?";
        $stmt = $this->db->prepare($consulta);
        $stmt->bind_param("i", $instructor_id);
        $stmt->execute();
        $nombre = null;
        $stmt->bind_result($nombre);
        $stmt->fetch();
        $stmt->close();
        
        return $nombre ?: "No encontrado";
    }

    public function obtenerGrupoNombre($grupo_id)
    {
        if (!$grupo_id) {
            return "No asignado";
        }
        
        $consulta = "SELECT nombre FROM grupos WHERE id = ?";
        $stmt = $this->db->prepare($consulta);
        $stmt->bind_param("i", $grupo_id);
        $stmt->execute();
        $nombre = null;
        $stmt->bind_result($nombre);
        $stmt->fetch();
        $stmt->close();
        
        return $nombre ?: "No encontrado";
    }

    public function obtenerAmbientePorId($ambiente_id)
    {
        if (!$ambiente_id) {
            return null;
        }
        
        $consulta = "SELECT * FROM ambientes WHERE id = ?";
        $stmt = $this->db->prepare($consulta);
        $stmt->bind_param("i", $ambiente_id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $ambiente = $resultado->fetch_assoc();
        $stmt->close();
        
        return $ambiente;
    }

    public function obtenerFaltasPorAprendiz($aprendiz_id) {
        $sql = "SELECT COUNT(*) as faltas FROM asistencias 
                WHERE id_aprendiz = ? AND (asistencia = 0 OR asistencia IS NULL)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $aprendiz_id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $fila = $resultado->fetch_assoc();
        return $fila['faltas'] ?? 0;
    }
    
    public function obtenerDetallesFaltasPorAprendiz($aprendiz_id) {
        $sql = "SELECT c.fecha, c.hora_inicio, c.hora_fin 
                FROM asistencias a
                JOIN clases c ON a.id_clase = c.id
                WHERE a.id_aprendiz = ? AND (a.asistencia = 0 OR a.asistencia IS NULL)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $aprendiz_id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }
    
    public function registrarAsistencia($clase_id, $aprendiz_id, $asistencia, $horas = 0) {
        // Verificar si ya existe un registro
        $consulta_verificar = "SELECT id FROM asistencias WHERE id_clase = ? AND id_aprendiz = ?";
        $stmt_verificar = $this->db->prepare($consulta_verificar);
        $stmt_verificar->bind_param("ii", $clase_id, $aprendiz_id);
        $stmt_verificar->execute();
        $resultado_verificar = $stmt_verificar->get_result();
        
        if ($resultado_verificar->num_rows > 0) {
            // Actualizar registro existente
            $sql = "UPDATE asistencias SET asistencia = ?, horas_asistencia = ? 
                    WHERE id_clase = ? AND id_aprendiz = ?";
        } else {
            // Insertar nuevo registro
            $sql = "INSERT INTO asistencias (asistencia, horas_asistencia, id_clase, id_aprendiz) 
                    VALUES (?, ?, ?, ?)";
        }
        
        $stmt = $this->db->prepare($sql);
        $estado_asistencia = $asistencia ? 1 : 0;
        $stmt->bind_param("iiii", $estado_asistencia, $horas, $clase_id, $aprendiz_id);
        return $stmt->execute();
    }

    public function obtenerNombreCentro($centro_id) {
        if (!$centro_id) {
            return "No asignado";
        }
        
        $consulta = "SELECT nombre FROM centros WHERE id = ?";
        $stmt = $this->db->prepare($consulta);
        $stmt->bind_param("i", $centro_id);
        $stmt->execute();
        $nombre = null;
        $stmt->bind_result($nombre);
        $stmt->fetch();
        $stmt->close();
        
        return $nombre ?: "No encontrado";
    }

    public function obtenerNombrePrograma($programa_id) {
        if (!$programa_id) {
            return "No asignado";
        }
        
        $consulta = "SELECT nombre FROM programas WHERE id = ?";
        $stmt = $this->db->prepare($consulta);
        $stmt->bind_param("i", $programa_id);
        $stmt->execute();
        $nombre = null;
        $stmt->bind_result($nombre);
        $stmt->fetch();
        $stmt->close();
        
        return $nombre ?: "No encontrado";
    }

    public function obtenerTodosAprendices() {
        $sql = "SELECT a.*, g.nombre AS grupo_nombre 
                FROM aprendices a 
                LEFT JOIN grupos g ON a.id_grupo = g.id";
        $resultado = $this->db->query($sql);
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    public function obtenerCentros() {
        $resultado = $this->db->query("SELECT * FROM centros");
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    public function crearUsuario($nombre, $correo, $password, $rol_id) {
        $stmt = $this->db->prepare("INSERT INTO usuarios (nombre, correo, contraseña, id_rol) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $nombre, $correo, $password, $rol_id);
        return $stmt->execute();
    }

    public function actualizarUsuario($correo, $nombre, $password = null) {
        if ($password) {
            $stmt = $this->db->prepare("UPDATE usuarios SET nombre = ?, contraseña = ? WHERE correo = ?");
            $stmt->bind_param("sss", $nombre, $password, $correo);
        } else {
            $stmt = $this->db->prepare("UPDATE usuarios SET nombre = ? WHERE correo = ?");
            $stmt->bind_param("ss", $nombre, $correo);
        }
        return $stmt->execute();
    }

    public function eliminarUsuario($correo) {
        $stmt = $this->db->prepare("DELETE FROM usuarios WHERE correo = ?");
        $stmt->bind_param("s", $correo);
        return $stmt->execute();
    }

    public function actualizarPrograma($id, $nombre) {
        $stmt = $this->db->prepare("UPDATE programas SET nombre = ? WHERE id = ?");
        $stmt->bind_param("si", $nombre, $id);
        return $stmt->execute();
    }

    public function eliminarPrograma($id) {
        $stmt = $this->db->prepare("DELETE FROM programas WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function actualizarAmbiente($id, $nombre, $centro_id) {
        $stmt = $this->db->prepare("UPDATE ambientes SET nombre = ?, id_centro = ? WHERE id = ?");
        $stmt->bind_param("sii", $nombre, $centro_id, $id);
        return $stmt->execute();
    }

    public function eliminarAmbiente($id) {
        $stmt = $this->db->prepare("DELETE FROM ambientes WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function actualizarFicha($id, $nombre, $numero_ficha, $programa_id) {
        $stmt = $this->db->prepare("UPDATE grupos SET nombre = ?, numero_ficha = ?, id_programa = ? WHERE id = ?");
        $stmt->bind_param("ssii", $nombre, $numero_ficha, $programa_id, $id);
        return $stmt->execute();
    }

    public function eliminarFicha($id) {
        $stmt = $this->db->prepare("DELETE FROM grupos WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function actualizarInstructor($id, $nombre, $correo, $centro_id) {
        // Actualizar instructor
        $stmt = $this->db->prepare("UPDATE instructores SET nombre = ?, correo = ?, id_centro = ? WHERE id = ?");
        $stmt->bind_param("ssii", $nombre, $correo, $centro_id, $id);
        
        if ($stmt->execute()) {
            // Actualizar usuario correspondiente
            $this->actualizarUsuario($correo, $nombre);
            return true;
        }
        return false;
    }

    public function eliminarInstructor($id) {
        // Obtener correo antes de eliminar
        $correo = null;
        $stmt = $this->db->prepare("SELECT correo FROM instructores WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->bind_result($correo);
        $stmt->fetch();
        $stmt->close();
        
        // Eliminar instructor
        $stmt = $this->db->prepare("DELETE FROM instructores WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            // Eliminar usuario correspondiente si existe
            if ($correo) {
                $this->eliminarUsuario($correo);
            }
            return true;
        }
        return false;
    }

    public function actualizarAprendiz($id, $nombre, $correo, $grupo_id) {
        // Actualizar aprendiz
        $stmt = $this->db->prepare("UPDATE aprendices SET nombre = ?, correo = ?, id_grupo = ? WHERE id = ?");
        $stmt->bind_param("ssii", $nombre, $correo, $grupo_id, $id);
        
        if ($stmt->execute()) {
            // Actualizar usuario correspondiente
            $this->actualizarUsuario($correo, $nombre);
            return true;
        }
        return false;
    }

    public function eliminarAprendiz($id) {
        // Obtener correo antes de eliminar
        $correo = null;
        $stmt = $this->db->prepare("SELECT correo FROM aprendices WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->bind_result($correo);
        $stmt->fetch();
        $stmt->close();
        
        // Eliminar aprendiz
        $stmt = $this->db->prepare("DELETE FROM aprendices WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            // Eliminar usuario correspondiente si existe
            if ($correo) {
                $this->eliminarUsuario($correo);
            }
            return true;
        }
        return false;
    }
}