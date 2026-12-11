<?php

namespace App\Traits;

/**
 * Trait per registrar i consultar l'historial d'accions dels materials.
 */
trait Auditoria {
    private array $historial = [];

    /**
     * Afegeix una nova entrada a l'historial amb la data i hora actuals.
     */
    public function registrarAccio(string $accio, string $detalls = ''): void {
        $this->historial[] = [
            'data' => date('Y-m-d H:i:s'),
            'accio' => $accio,
            'detalls' => $detalls,
        ];
    }

    public function obtenirHistorial(): array {
        return $this->historial;
    }

    /**
     * Retorna l'última acció registrada o null si l'historial està buit.
     */
    public function obtenirUltimaAccio(): ?array {
        if (empty($this->historial)) {
            return null;
        }

        return $this->historial[array_key_last($this->historial)];
    }

    public function netejarHistorial(): void {
        $this->historial = [];
    }
}