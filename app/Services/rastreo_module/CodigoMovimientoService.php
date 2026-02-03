<?php

namespace App\Services\rastreo_module;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CodigoMovimientoService
{
    const PREFIJO = 'lot';
    const MAX_LENGTH = 50;

    /**
     * Genera un código único para movimientos de inventario
     *
     * @param  string|null  $codigoPadre
     * @return string
     * @throws \Exception
     */
    public static function generar(?string $codigoPadre = null): string
    {
        if ($codigoPadre === null) {
            return self::generarCodigoRaiz();
        }

        return self::generarSubCodigo($codigoPadre);
    }

    /**
     * Genera código raíz: lot-001, lot-002...
     */
    protected static function generarCodigoRaiz(): string
    {
        $ultimo = DB::table('movimientos_inventarios')
            ->where('codigo_rastreo', 'like', self::PREFIJO . '-%')
            ->whereRaw("codigo_rastreo NOT LIKE '%.%'")
            ->orderBy('codigo_rastreo', 'desc')
            ->value('codigo_rastreo');

        $numero = 1;

        if ($ultimo) {
            preg_match('/(\d+)$/', $ultimo, $match);
            $numero = ((int) $match[1]) + 1;
        }

        $codigo = self::PREFIJO . '-' . str_pad($numero, 3, '0', STR_PAD_LEFT);

        self::validarCodigo($codigo);

        return $codigo;
    }

    /**
     * Genera sub-lote a partir de un código padre
     */
    protected static function generarSubCodigo(string $codigoPadre): string
    {
        // Busca hijos directos
        $hijos = DB::table('movimientos_inventarios')
            ->where('codigo_rastreo', 'like', $codigoPadre . '.%')
            ->whereRaw("LENGTH(REPLACE(codigo_rastreo, ?, '')) = LENGTH(REPLACE(?, '', '')) + 2", [
                $codigoPadre,
                $codigoPadre
            ])
            ->pluck('codigo_rastreo');

        $sufijo = 'a';

        if ($hijos->isNotEmpty()) {
            $ultLetra = $hijos
                ->map(fn ($c) => substr($c, strrpos($c, '.') + 1))
                ->sort()
                ->last();

            $sufijo = self::incrementarLetra($ultLetra);
        }

        $codigo = $codigoPadre . '.' . $sufijo;

        self::validarCodigo($codigo);

        return $codigo;
    }

    /**
     * Incrementa letras: a → b → c
     */
    protected static function incrementarLetra(string $letra): string
    {
        $ascii = ord($letra);
        if ($ascii >= 122) { // z
            throw new \Exception('Se alcanzó el límite de sub-lotes');
        }

        return chr($ascii + 1);
    }

    /**
     * Valida unicidad y longitud
     */
    protected static function validarCodigo(string $codigo): void
    {
        if (strlen($codigo) > self::MAX_LENGTH) {
            throw new \Exception('El código excede los 50 caracteres');
        }

        $existe = DB::table('movimientos_inventarios')
            ->where('codigo_rastreo', $codigo)
            ->exists();

        if ($existe) {
            throw new \Exception("El código {$codigo} ya existe");
        }
    }
}
