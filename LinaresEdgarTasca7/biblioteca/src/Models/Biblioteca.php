<?php

namespace App\Models;

use App\Exceptions\MaterialNoDisponibleException;
use App\Exceptions\MaterialNoPrestatException;
use App\Exceptions\MaterialNoTrobatException;
use App\Exceptions\UsuariNoTrobatException;
use App\Interfaces\Reservable;
use BadMethodCallException;
use DateTime;

/**
 * Classe principal que gestiona els materials, usuaris, préstecs, reserves i estadístiques.
 */
class Biblioteca {
    private array $materials = [];
    private array $usuaris = [];
    private array $prestecs = [];

    public function __construct(
        private string $nom
    ) {}

    // --- Gestió de materials ---

    public function afegirMaterial(Material $material): void {
        $this->materials[$material->getId()] = $material;
    }

    public function eliminarMaterial(int $id): bool {
        if (!isset($this->materials[$id])) {
            return false;
        }

        unset($this->materials[$id]);
        return true;
    }

    public function cercarPerId(int $id): ?Material {
        return $this->materials[$id] ?? null;
    }

    public function cercarPerTitol(string $titol): array {
        return array_filter(
            $this->materials,
            fn(Material $m): bool => stripos($m->getTitol(), $titol) !== false
        );
    }

    public function cercarPerAutor(string $autor): array {
        return array_filter(
            $this->materials,
            fn(Material $m): bool => stripos($m->getAutor(), $autor) !== false
        );
    }

    // --- Llistats ---

    public function llistarDisponibles(): array {
        return array_filter(
            $this->materials,
            fn(Material $m): bool => $m->isDisponible()
        );
    }

    public function llistarPrestats(): array {
        return array_filter(
            $this->materials,
            fn(Material $m): bool => !$m->isDisponible()
        );
    }

    public function llistarPerTipus(string $tipus): array {
        return array_filter(
            $this->materials,
            fn(Material $m): bool => $m->getTipus() === $tipus
        );
    }

    public function llistarPrestecsActius(): array {
        return array_filter(
            $this->prestecs,
            fn(Prestec $p): bool => $p->estaActiu()
        );
    }

    public function llistarReserves(): array {
        return array_filter(
            $this->materials,
            fn(Material $m): bool => $m instanceof Reservable && $m->estaReservat()
        );
    }

    public function llistarPrestecsUsuari(int $usuariId): array {
        return array_filter(
            $this->prestecs,
            fn(Prestec $p): bool => $p->getUsuari()->id === $usuariId
        );
    }

    // --- Gestió d'usuaris ---

    public function afegirUsuari(Usuari $usuari): void {
        $this->usuaris[$usuari->id] = $usuari;
    }

    /**
     * Cerca un usuari per ID (int) o per nom (string). Llança excepció si no existeix.
     */
    public function cercarUsuari(int|string $identificador): Usuari {
        if (is_int($identificador)) {
            if (!isset($this->usuaris[$identificador])) {
                throw new UsuariNoTrobatException("No existeix cap usuari amb ID {$identificador}.");
            }
            return $this->usuaris[$identificador];
        }

        foreach ($this->usuaris as $usuari) {
            if (strcasecmp($usuari->nom, $identificador) === 0) {
                return $usuari;
            }
        }

        throw new UsuariNoTrobatException("No existeix cap usuari amb el nom '{$identificador}'.");
    }

    // --- Gestió de préstecs i reserves ---

    /**
     * Realitza el préstec d'un material a un usuari comprovant disponibilitat i reserves.
     */
    public function prestarMaterial(int $materialId, int $usuariId, ?DateTime $dataPrestec = null): Prestec {
        $material = $this->cercarPerId($materialId);
        if ($material === null) {
            throw new MaterialNoTrobatException("No existeix cap material amb ID {$materialId}.");
        }

        $usuari = $this->cercarUsuari($usuariId);

        if (!$material->isDisponible()) {
            throw new MaterialNoDisponibleException($materialId, 'El material ja està prestat.');
        }

        if ($material instanceof Reservable && $material->estaReservat()) {
            if ($material->getUsuariReserva() !== $usuari->nom) {
                throw new MaterialNoDisponibleException(
                    $materialId,
                    "El material està reservat per {$material->getUsuariReserva()}."
                );
            }
            $material->cancelarReserva();
        }

        $material->prestar();
        $prestec = new Prestec($material, $usuari, 14, $dataPrestec);
        $this->prestecs[] = $prestec;
        $usuari->afegirPrestec($material);
        $usuari->afegirNotificacio("Préstec realitzat: {$material->getTitol()}");

        return $prestec;
    }

    /**
     * Tanca el préstec actiu d'un material i retorna l'import de la multa.
     */
    public function retornarMaterial(int $materialId): float {
        $material = $this->cercarPerId($materialId);
        if ($material === null) {
            throw new MaterialNoTrobatException("No existeix cap material amb ID {$materialId}.");
        }

        foreach ($this->prestecs as $prestec) {
            if ($prestec->estaActiu() && $prestec->getMaterial()->getId() === $materialId) {
                $prestec->retornar();
                $material->retornar();
                $prestec->getUsuari()->eliminarPrestec($materialId);

                return $prestec->calcularMulta();
            }
        }

        throw new MaterialNoPrestatException("El material amb ID {$materialId} no estava prestat.");
    }

    /**
     * Reserva un material per a un usuari si implementa la interfície Reservable.
     */
    public function reservarMaterial(int $materialId, int $usuariId): bool {
        $material = $this->cercarPerId($materialId);
        if ($material === null) {
            throw new MaterialNoTrobatException("No existeix cap material amb ID {$materialId}.");
        }

        $usuari = $this->cercarUsuari($usuariId);

        if (!$material instanceof Reservable) {
            throw new MaterialNoDisponibleException($materialId, 'Les revistes no es poden reservar');
        }

        return $material->reservar($usuari->nom);
    }

    // --- Mètode màgic __call ---

    /**
     * Intercepta crides a mètodes no definits (getLlibres, getRevistes, getDVDs, etc.).
     */
    public function __call(string $nom, array $arguments): mixed {
        return match ($nom) {
            'getLlibres' => $this->llistarPerTipus('Llibre'),
            'getRevistes' => $this->llistarPerTipus('Revista'),
            'getDVDs' => $this->llistarPerTipus('DVD'),
            'getMaterials' => $this->materials,
            'getUsuaris' => $this->usuaris,
            'getNom' => $this->nom,
            default => throw new BadMethodCallException("El mètode '{$nom}' no existeix a Biblioteca."),
        };
    }

    // --- Estadístiques ---

    public function obtenirEstadistiques(): array {
        $multesPendents = 0.0;
        foreach ($this->llistarPrestecsActius() as $prestec) {
            $multesPendents += $prestec->calcularMulta();
        }

        return [
            'total' => count($this->materials),
            'disponibles' => count($this->llistarDisponibles()),
            'prestats' => count($this->llistarPrestats()),
            'reservats' => count($this->llistarReserves()),
            'perTipus' => [
                'Llibre' => count($this->llistarPerTipus('Llibre')),
                'Revista' => count($this->llistarPerTipus('Revista')),
                'DVD' => count($this->llistarPerTipus('DVD')),
            ],
            'multesPendents' => round($multesPendents, 2),
        ];
    }
}