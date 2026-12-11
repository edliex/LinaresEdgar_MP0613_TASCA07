<?php

namespace App\Models;

use App\Interfaces\Reservable;

/**
 * Representa un llibre de la biblioteca. Es pot reservar. 
 */
class Llibre extends Material implements Reservable {
    private int $numeroPagines;
    private ?string $usuariReserva = null; 

    public function __construct(
        int $id,
        string $titol,
        string $autor,
        int $anyPublicacio,
        int $numeroPagines
    ) {
        parent::__construct($id, $titol, $autor, $anyPublicacio);
        $this->setNumeroPagines($numeroPagines);
    }

    public function calcularMulta(int $diesRetard): float {
        return max(0, $diesRetard) * 0.50;
    }

    public function getTipus(): string {
        return 'Llibre';
    }

    public function getNumeroPagines(): int {
        return $this->numeroPagines;
    }

    /**
     * Assigna el número de pàgines validant que sigui superior a 0.
     */
    public function setNumeroPagines(int $pagines): void {
        if ($pagines <= 0) {
            throw new \InvalidArgumentException('El número de pàgines ha de ser superior a 0.');
        }

        $this->numeroPagines = $pagines;
    }

    /**
     * Reserva el llibre per a un usuari si no està ja reservat.
     */
    public function reservar(string $nomUsuari): bool {
        if ($this->usuariReserva !== null) { 
            return false;
        }

        $this->usuariReserva = $nomUsuari; 
        $this->registrarAccio('reservat', "Usuari: {$nomUsuari}");
        return true;
    }

    /**
     * Cancel·la la reserva actual si n'hi ha una.
     */
    public function cancelarReserva(): bool {
        if ($this->usuariReserva === null) { 
            return false;
        }

        $this->usuariReserva = null;
        $this->registrarAccio('reserva_cancel·lada'); // <-- CANVI: acció exacta amb guió baix
        return true;
    }

    public function estaReservat(): bool {
        return $this->usuariReserva !== null; 
    }

    public function getUsuariReserva(): ?string {
        return $this->usuariReserva;
    }
}