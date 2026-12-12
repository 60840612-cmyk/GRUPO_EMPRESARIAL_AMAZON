<?php

namespace App\Support;

class InsigniaEstado
{
    /**
     * @return array{etiqueta: string, clase: string}
     */
    public static function ordenTrabajo(string $estado): array
    {
        return match ($estado) {
            'pendiente' => ['etiqueta' => 'Pendiente', 'clase' => 'bg-white text-amason-petrol border border-primary'],
            'en_proceso' => ['etiqueta' => 'En Proceso', 'clase' => 'badge-amason-petrol'],
            'pausada' => ['etiqueta' => 'Pausada', 'clase' => 'bg-white text-amason-red border border-danger'],
            'finalizada' => ['etiqueta' => 'Finalizada', 'clase' => 'badge-amason-petrol'],
            'facturada' => ['etiqueta' => 'Facturada', 'clase' => 'badge-amason-petrol'],
            'anulada' => ['etiqueta' => 'Anulada', 'clase' => 'badge-amason-red'],
            default => ['etiqueta' => ucfirst($estado), 'clase' => 'bg-white text-dark border'],
        };
    }

    /**
     * @return array{etiqueta: string, clase: string}
     */
    public static function herramienta(string $estado): array
    {
        return match ($estado) {
            'disponible' => ['etiqueta' => 'Disponible', 'clase' => 'badge-amason-petrol'],
            'asignada' => ['etiqueta' => 'Asignada', 'clase' => 'bg-white text-amason-red border border-danger'],
            'mantenimiento' => ['etiqueta' => 'Mantenimiento', 'clase' => 'bg-white text-amason-petrol border border-primary'],
            'danada' => ['etiqueta' => 'Dañada', 'clase' => 'badge-amason-red'],
            'baja' => ['etiqueta' => 'De baja', 'clase' => 'badge-amason-red'],
            default => ['etiqueta' => ucfirst($estado), 'clase' => 'bg-white text-dark border'],
        };
    }

    /**
     * @return array{etiqueta: string, clase: string}
     */
    public static function asignacion(string $estado): array
    {
        return match ($estado) {
            'prestada' => ['etiqueta' => 'Prestada', 'clase' => 'bg-white text-amason-red border border-danger'],
            'devuelta' => ['etiqueta' => 'Devuelta', 'clase' => 'badge-amason-petrol'],
            'danada' => ['etiqueta' => 'Devuelta con daño', 'clase' => 'badge-amason-red'],
            'perdida' => ['etiqueta' => 'Perdida', 'clase' => 'badge-amason-red'],
            default => ['etiqueta' => ucfirst($estado), 'clase' => 'bg-white text-dark border'],
        };
    }

    /**
     * @return array{etiqueta: string, clase: string}
     */
    public static function movimiento(string $tipo): array
    {
        return match ($tipo) {
            'entrada' => ['etiqueta' => 'Entrada', 'clase' => 'badge-amason-petrol'],
            'salida' => ['etiqueta' => 'Salida', 'clase' => 'badge-amason-red'],
            'ajuste' => ['etiqueta' => 'Ajuste', 'clase' => 'bg-white text-amason-petrol border border-primary'],
            default => ['etiqueta' => ucfirst($tipo), 'clase' => 'bg-white text-dark border'],
        };
    }
}

