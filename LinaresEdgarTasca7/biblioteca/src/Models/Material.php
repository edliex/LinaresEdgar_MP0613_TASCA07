<?php
namespace App\Models;
 
use App\Traits\Auditoria;
/**
 * Classe abstracta base que representa qualsevol material de la biblioteca.
 */
abstract class Material {
    use Auditoria;
 
    protected bool $disponible = true;
 
    public function __construct(
        protected int $id,
        protected string $titol,
        protected string $autor,
        protected int $anyPublicacio
    ) {
        $this->id = $id;
        $this->titol = $titol;
        $this->autor = $autor;
        $this->anyPublicacio = $anyPublicacio;
    }

    abstract public function calcularMulta(int $diesRetard): float;
    abstract public function getTipus(): string;
    /**
     * Marca el material com a prestat si està disponible i registra l'acció.
     */
    public function prestar(): bool {
        if ($this->disponible) {
            $this->disponible = false;
            $this->registrarAccio('prestat');
            return true;
        }
        return false;
    }
    /**
     * Marca el material com a disponible de nou i registra l'acció.
     */
    public function retornar(): void {
        $this->disponible = true;
        $this->registrarAccio('retornat');
    }

    public function __toString(): string {
        $estat = $this->disponible ? "Disponible" : "Prestat";
        return "[{$this->getTipus()}] #{$this->id} - {$this->titol} - $estat";
    }
    
    public function getId(): int {
        return $this->id;
    }

    public function getTitol(): string {
        return $this->titol;
    }

    public function getAutor(): string {
        return $this->autor;
    }

    public function getAnyPublicacio(): int {
        return $this->anyPublicacio;
    }

    public function isDisponible(): bool {
        return $this->disponible;
    }
}
