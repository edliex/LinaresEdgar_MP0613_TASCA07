<?php

namespace App\Models;

use App\Exceptions\EmailInvalidException;
use DateTime;
use LogicException;

/**
 * Representa un usuari registrat a la biblioteca i gestiona els seus préstecs i notificacions.
 */
class Usuari {
    private int $id;
    private string $nom;
    private string $email;
    private array $materialsPrestats = [];
    private DateTime $dataRegistre;
    private array $notificacions = [];

    /**
     * Inicialitza l'usuari validant el correu electrònic i registrant la data actual.
     */
    public function __construct(int $id, string $nom, string $email) {
        if (!$this->validarEmail($email)) {
            throw new EmailInvalidException("El correu electrònic '{$email}' no té un format vàlid.");
        }

        $this->id = $id;
        $this->nom = $nom;
        $this->email = $email;
        $this->dataRegistre = new DateTime();
    }

    /**
     * Permet llegir les propietats bàsiques com si fossin públiques (ex: $usuari->nom).
     */
    public function __get(string $propietat): mixed {
        return match ($propietat) {
            'id' => $this->id,
            'nom' => $this->nom,
            'email' => $this->email,
            'dataRegistre' => $this->dataRegistre,
            default => null,
        };
    }

    /**
     * Només permet modificar l'email (amb validació). Qualsevol altra propietat llança LogicException.
     */
    public function __set(string $propietat, mixed $valor): void {
        if ($propietat !== 'email') {
            throw new LogicException("No es pot modificar la propietat '{$propietat}'.");
        }

        if (!is_string($valor) || !$this->validarEmail($valor)) {
            throw new EmailInvalidException("El correu electrònic '{$valor}' no té un format vàlid.");
        }

        $this->email = $valor;
    }

    /**
     * Indica a PHP quines propietats guardar en serialitzar l'objecte (exclou $notificacions).
     */
    public function __sleep(): array {
        return ['id', 'nom', 'email', 'materialsPrestats', 'dataRegistre'];
    }

    /**
     * En recuperar l'objecte de la sessió, reinicialitza les notificacions com a array buit.
     */
    public function __wakeup(): void {
        $this->notificacions = [];
    }

    public function __toString(): string {
        $numPrestecs = $this->getNumeroMaterialsPrestats();

        return "{$this->nom} <{$this->email}> - {$numPrestecs} préstecs";
    }

    public function afegirPrestec(Material $material): void {
        $this->materialsPrestats[$material->getId()] = $material;
    }

    public function eliminarPrestec(int $materialId): void {
        unset($this->materialsPrestats[$materialId]);
    }

    public function getMaterialsPrestats(): array {
        return $this->materialsPrestats;
    }

    public function getNumeroMaterialsPrestats(): int {
        return count($this->materialsPrestats);
    }

    public function afegirNotificacio(string $missatge): void {
        $this->notificacions[] = $missatge;
    }

    /**
     * Retorna les notificacions pendents i les buida perquè no es tornin a mostrar.
     */
    public function obtenirNotificacions(): array {
        $pendents = $this->notificacions;
        $this->notificacions = [];

        return $pendents;
    }

    private function validarEmail(string $email): bool {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
}