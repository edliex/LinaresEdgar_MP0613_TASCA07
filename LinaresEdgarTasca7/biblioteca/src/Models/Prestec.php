<?php

namespace App\Models;

use DateTime;

/**
 * Representa un préstec d'un material a un usuari, controlant dates, retards i multes.
 */
class Prestec {
    private DateTime $dataPrestec;
    private ?DateTime $dataRetorn = null;

    public function __construct(
        private Material $material,
        private Usuari $usuari,
        private int $diesLimitPrestec = 14,
        ?DateTime $dataPrestec = null
    ) {
        $this->dataPrestec = $dataPrestec ?? new DateTime();
    }

    /**
     * Marca el préstec com a retornat establint la data actual.
     */
    public function retornar(): void {
        $this->dataRetorn = new DateTime();
    }

    public function estaActiu(): bool {
        return $this->dataRetorn === null;
    }

    /**
     * Calcula els dies que han passat per sobre del límit (0 si està dins de termini).
     */
    public function calcularDiesRetard(): int {
        $dataReferencia = $this->dataRetorn ?? new DateTime();
        $diesTranscorreguts = (int) $this->dataPrestec->diff($dataReferencia)->format('%r%a');

        return max(0, $diesTranscorreguts - $this->diesLimitPrestec);
    }

    /**
     * Delega el càlcul de la multa al material segons els dies de retard.
     */
    public function calcularMulta(): float {
        return $this->material->calcularMulta($this->calcularDiesRetard());
    }

    public function estaVencut(): bool {
        return $this->calcularDiesRetard() > 0;
    }

    /**
     * Retorna els dies que queden fins al límit (negatiu si ja està vençut).
     */
    public function getDiesPendents(): int {
        $dataReferencia = $this->dataRetorn ?? new DateTime();
        $diesTranscorreguts = (int) $this->dataPrestec->diff($dataReferencia)->format('%r%a');

        return $this->diesLimitPrestec - $diesTranscorreguts;
    }

    public function getMaterial(): Material {
        return $this->material;
    }

    public function getUsuari(): Usuari {
        return $this->usuari;
    }

    public function getDataPrestec(): DateTime {
        return $this->dataPrestec;
    }

    public function getDataRetorn(): ?DateTime {
        return $this->dataRetorn;
    }

    public function getDiesLimitPrestec(): int {
        return $this->diesLimitPrestec;
    }
}