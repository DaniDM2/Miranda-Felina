<?php

namespace App\Support;

use App\Models\Colonia;

/**
 * Totales y porcentajes del informe de censo. No se persisten.
 *
 * El porcentaje de enteros suma los desconocidos en el numerador y usa el
 * gran total como denominador. El número que se muestra en enteros no los incluye.
 */
final readonly class InformeCenso
{
    public function __construct(
        public string $titulo,
        public string $archivo,
        public int $machosEsterilizados,
        public int $machosEnteros,
        public int $hembrasEsterilizadas,
        public int $hembrasEnteras,
        public int $itinerantes,
        public int $sexoDesconocido,
        public int $cachorros,
    ) {}

    public static function desdeColonia(Colonia $colonia): self
    {
        return new self(
            titulo: 'Censo · '.$colonia->nombre.' ('.$colonia->codigo.')',
            archivo: self::archivoDeCodigo($colonia->codigo),
            machosEsterilizados: $colonia->machos_esterilizados,
            machosEnteros: $colonia->machos_enteros,
            hembrasEsterilizadas: $colonia->hembras_esterilizadas,
            hembrasEnteras: $colonia->hembras_enteras,
            itinerantes: $colonia->itinerantes,
            sexoDesconocido: $colonia->sexo_desconocido,
            cachorros: $colonia->cachorros,
        );
    }

    public static function global(): self
    {
        $suma = self::sumar();

        return new self(
            titulo: 'Censo global',
            archivo: 'censo-global',
            machosEsterilizados: $suma['machos_esterilizados'],
            machosEnteros: $suma['machos_enteros'],
            hembrasEsterilizadas: $suma['hembras_esterilizadas'],
            hembrasEnteras: $suma['hembras_enteras'],
            itinerantes: $suma['itinerantes'],
            sexoDesconocido: $suma['sexo_desconocido'],
            cachorros: $suma['cachorros'],
        );
    }

    public function totalMachos(): int
    {
        return $this->machosEsterilizados + $this->machosEnteros;
    }

    public function totalHembras(): int
    {
        return $this->hembrasEsterilizadas + $this->hembrasEnteras;
    }

    public function desconocidos(): int
    {
        return $this->itinerantes + $this->sexoDesconocido + $this->cachorros;
    }

    public function granTotal(): int
    {
        return $this->totalMachos() + $this->totalHembras() + $this->desconocidos();
    }

    public function totalEsterilizados(): int
    {
        return $this->machosEsterilizados + $this->hembrasEsterilizadas;
    }

    public function totalEnteros(): int
    {
        return $this->machosEnteros + $this->hembrasEnteras;
    }

    public function porcentajeMachosEsterilizados(): string
    {
        return $this->porcentaje($this->machosEsterilizados, $this->totalMachos());
    }

    public function porcentajeMachosEnteros(): string
    {
        return $this->porcentaje($this->machosEnteros, $this->totalMachos());
    }

    public function porcentajeHembrasEsterilizadas(): string
    {
        return $this->porcentaje($this->hembrasEsterilizadas, $this->totalHembras());
    }

    public function porcentajeHembrasEnteras(): string
    {
        return $this->porcentaje($this->hembrasEnteras, $this->totalHembras());
    }

    public function porcentajeEsterilizados(): string
    {
        return $this->porcentaje($this->totalEsterilizados(), $this->granTotal());
    }

    public function porcentajeEnteros(): string
    {
        return $this->porcentaje($this->totalEnteros() + $this->desconocidos(), $this->granTotal());
    }

    public function nombreArchivo(string $extension): string
    {
        return $this->archivo.'.'.$extension;
    }

    public static function archivoDeCodigo(string $codigo): string
    {
        $limpio = preg_replace('/[^A-Za-z0-9._-]+/', '-', $codigo) ?? '';
        $limpio = trim($limpio, '-');

        return 'censo-'.($limpio !== '' ? $limpio : 'colonia');
    }

    private function porcentaje(int $numerador, int $denominador): string
    {
        if ($denominador === 0) {
            return '0,00%';
        }

        return number_format(($numerador / $denominador) * 100, 2, ',', '').'%';
    }

    /**
     * @return array{
     *     machos_esterilizados: int,
     *     machos_enteros: int,
     *     hembras_esterilizadas: int,
     *     hembras_enteras: int,
     *     itinerantes: int,
     *     sexo_desconocido: int,
     *     cachorros: int
     * }
     */
    private static function sumar(): array
    {
        $select = collect(AporteCenso::CAMPOS)
            ->map(fn (string $campo): string => 'COALESCE(SUM('.$campo.'), 0) as '.$campo)
            ->implode(', ');

        $fila = Colonia::query()->selectRaw($select)->firstOrFail();

        return [
            'machos_esterilizados' => (int) $fila->machos_esterilizados,
            'machos_enteros' => (int) $fila->machos_enteros,
            'hembras_esterilizadas' => (int) $fila->hembras_esterilizadas,
            'hembras_enteras' => (int) $fila->hembras_enteras,
            'itinerantes' => (int) $fila->itinerantes,
            'sexo_desconocido' => (int) $fila->sexo_desconocido,
            'cachorros' => (int) $fila->cachorros,
        ];
    }
}
