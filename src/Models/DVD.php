<?php

namespace App\Models;

use App\Interfaces\Reservable;

/**
 * Representa un DVD de la biblioteca. Es pot reservar.
 */
class DVD extends Material implements Reservable {
    private int $duracio;
    private ?string $usuariReserva = null; 

    public function __construct(
        int $id,
        string $titol,
        string $autor,
        int $anyPublicacio,
        int $duracio
    ) {
        parent::__construct($id, $titol, $autor, $anyPublicacio);
        $this->setDuracio($duracio);
    }

    public function calcularMulta(int $diesRetard): float {
        return max(0, $diesRetard) * 1.00;
    }

    public function getTipus(): string {
        return 'DVD';
    }

    public function getDuracio(): int {
        return $this->duracio;
    }

    /**
     * Assigna la duració en minuts validant que sigui superior a 0. 
     */
    public function setDuracio(int $minuts): void {
        if ($minuts <= 0) {
            throw new \InvalidArgumentException('La duració ha de ser superior a 0 minuts.');
        }

        $this->duracio = $minuts;
    }

    /**
     * Retorna la duració formatada en hores i minuts (ex: "2h 30min"). 
     */
    public function getDuracioFormatada(): string {
        $hores = intdiv($this->duracio, 60);
        $minuts = $this->duracio % 60;

        return sprintf('%dh %dmin', $hores, $minuts);
    }

    /**
     * Reserva el DVD per a un usuari si no està ja reservat.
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
        $this->registrarAccio('reserva_cancel·lada'); 
        return true;
    }

    public function estaReservat(): bool {
        return $this->usuariReserva !== null; 
    }

    public function getUsuariReserva(): ?string {
        return $this->usuariReserva; 
    }
}