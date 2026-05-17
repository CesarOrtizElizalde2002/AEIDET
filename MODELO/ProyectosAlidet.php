<?php
class ProyectosAlidet {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function registrarProyecto($datos) {
        // Consulta preparada con todos los campos de la tabla
        $sql = "INSERT INTO proyectos_alidet
        (foreg, nombre, segm, estado_id, plantel_id, modalidad_id, categoria_id, linea_id, objetivo,
         nomaut1,emailautor1,telautor1,dirautor1,genautor1_id,
         nomaut2,emailautor2,telautor2,dirautor2,genautor2_id,
         nomaut3,emailautor3,telautor3,dirautor3,genautor3_id,
         nomaut4,emailautor4,telautor4,dirautor4,genautor4_id,
         asetec,procasetec,nivacaasetec,emailasetec,genasetec_id,telasetec,dirasetec,
         asemet,procasemet,nivacaasemet,emailasemet,genasemet_id,telasemet,dirasemet,
         area1_id,area2_id,area3_id,area4_id,
         nomreg,cargoreg,telreg,emailreg,descarga)
        VALUES (?,?,?,?,?,?,?,?,?,
                ?,?,?,?,?,
                ?,?,?,?,?,
                ?,?,?,?,?,
                ?,?,?,?,?,
                ?,?,?,?,?,
                ?,?,?,?,?,
                ?,?,?,?,?,
                ?,?,?,?,?)";

        $stmt = mysqli_prepare($this->conexion, $sql);

        mysqli_stmt_bind_param($stmt,
            "sssiississsssssssssssssssssssssssssssssssssssss",
            $datos['foreg'], $datos['nombre'], $datos['segm'], $datos['estado_id'], $datos['plantel_id'],
            $datos['modalidad_id'], $datos['categoria_id'], $datos['linea_id'], $datos['objetivo'],

            $datos['nomaut1'], $datos['emailautor1'], $datos['telautor1'], $datos['dirautor1'], $datos['genautor1_id'],
            $datos['nomaut2'], $datos['emailautor2'], $datos['telautor2'], $datos['dirautor2'], $datos['genautor2_id'],
            $datos['nomaut3'], $datos['emailautor3'], $datos['telautor3'], $datos['dirautor3'], $datos['genautor3_id'],
            $datos['nomaut4'], $datos['emailautor4'], $datos['telautor4'], $datos['dirautor4'], $datos['genautor4_id'],

            $datos['asetec'], $datos['procasetec'], $datos['nivacaasetec'], $datos['emailasetec'], $datos['genasetec_id'], $datos['telasetec'], $datos['dirasetec'],
            $datos['asemet'], $datos['procasemet'], $datos['nivacaasemet'], $datos['emailasemet'], $datos['genasemet_id'], $datos['telasemet'], $datos['dirasemet'],

            $datos['area1_id'], $datos['area2_id'], $datos['area3_id'], $datos['area4_id'],
            $datos['nomreg'], $datos['cargoreg'], $datos['telreg'], $datos['emailreg'], $datos['descarga']
        );

        $resultado = mysqli_stmt_execute($stmt);
        if (!$resultado) {
            $error = mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
            return $error; // Retorna el error en caso de fallo
        }

        mysqli_stmt_close($stmt);
        return true;
    }
}
?>
