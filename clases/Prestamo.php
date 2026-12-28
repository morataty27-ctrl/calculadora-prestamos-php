<?php
declare(strict_types=1);

/**
 * Representa un préstamo y permite calcular sus valores con interés simple.
 */
class Prestamo
{
    private float $monto;
    private float $tasaInteres;
    private int $plazo;

    public function __construct(float $monto, float $tasaInteres, int $plazo)
    {
        if (!is_finite($monto) || $monto <= 0) {
            throw new InvalidArgumentException('El monto debe ser un número mayor que cero.');
        }
        if (!is_finite($tasaInteres) || $tasaInteres < 0 || $tasaInteres > 100) {
            throw new InvalidArgumentException('La tasa debe estar entre 0 y 100%.');
        }
        if ($plazo < 1 || $plazo > 600) {
            throw new InvalidArgumentException('El plazo debe estar entre 1 y 600 meses.');
        }

        $this->monto = $monto;
        $this->tasaInteres = $tasaInteres;
        $this->plazo = $plazo;
    }

    public function calcularInteres(): float
    {
        return $this->monto * ($this->tasaInteres / 100) * ($this->plazo / 12);
    }

    public function calcularTotalPagar(): float
    {
        return $this->monto + $this->calcularInteres();
    }

    public function calcularCuotaMensual(): float
    {
        return $this->calcularTotalPagar() / $this->plazo;
    }

    public function obtenerResumen(): array
    {
        return [
            'monto' => $this->monto,
            'tasaInteres' => $this->tasaInteres,
            'plazo' => $this->plazo,
            'interes' => $this->calcularInteres(),
            'total' => $this->calcularTotalPagar(),
            'cuota' => $this->calcularCuotaMensual(),
        ];
    }
}
