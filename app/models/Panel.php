<?php
class Panel
{
    public static function resumen(): array
    {
        return Conexion::fila("sp_panel_resumen");
    }

    public static function masAlquilados(): array
    {
        return Conexion::listar("sp_panel_mas_alquilados");
    }
}
