<?php

namespace App\Data;

use App\Models\Biblioteca;
use App\Models\DVD;
use App\Models\Llibre;
use App\Models\Revista;
use App\Models\Usuari;
use DateTime;

/**
 * Genera una instància de Biblioteca amb dades inicials reals per a proves i demostracions.
 */
class DataGenerator {
    /**
     * Crea i retorna una biblioteca poblada amb materials, usuaris, préstecs i reserves.
     */
    public static function crear(): Biblioteca {
        $biblioteca = new Biblioteca('Biblioteca Digital');

        // 4 Llibres (IDs 1-4)
        $biblioteca->afegirMaterial(new Llibre(1, 'El nom de la rosa', 'Umberto Eco', 1980, 512));
        $biblioteca->afegirMaterial(new Llibre(2, 'La plaça del Diamant', 'Mercè Rodoreda', 1962, 256));
        $biblioteca->afegirMaterial(new Llibre(3, '1984', 'George Orwell', 1949, 328));
        $biblioteca->afegirMaterial(new Llibre(4, 'Tirant lo Blanc', 'Joanot Martorell', 1490, 896));

        // 3 Revistes (IDs 5-7)
        $biblioteca->afegirMaterial(new Revista(5, 'National Geographic', 'National Geographic Society', 2026, 312));
        $biblioteca->afegirMaterial(new Revista(6, 'Sàpiens', 'Grup Abacus', 2026, 284));
        $biblioteca->afegirMaterial(new Revista(7, 'Investigación y Ciencia', 'Prensa Científica', 2025, 560));

        // 3 DVDs (IDs 8-10)
        $biblioteca->afegirMaterial(new DVD(8, 'Inception', 'Christopher Nolan', 2010, 148));
        $biblioteca->afegirMaterial(new DVD(9, 'El Padrí', 'Francis Ford Coppola', 1972, 175));
        $biblioteca->afegirMaterial(new DVD(10, 'El viatge de Chihiro', 'Hayao Miyazaki', 2001, 125));

        // 4 Usuaris (IDs 1-4)
        $biblioteca->afegirUsuari(new Usuari(1, 'Anna Puig', 'anna.puig@mail.com'));
        $biblioteca->afegirUsuari(new Usuari(2, 'Marc Soler', 'marc.soler@mail.com'));
        $biblioteca->afegirUsuari(new Usuari(3, 'Laura Vidal', 'laura.vidal@mail.com'));
        $biblioteca->afegirUsuari(new Usuari(4, 'Pau Ferrer', 'pau.ferrer@mail.com'));

        // 2 Préstecs actius (un vençut de fa 21 dies -> 7 dies de retard -> 3.50 € de multa)
        $biblioteca->prestarMaterial(1, 1, new DateTime('-21 days'));
        $biblioteca->prestarMaterial(5, 2, new DateTime('-3 days'));

        // 1 Reserva activa (sobre un DVD disponible)
        $biblioteca->reservarMaterial(8, 3);

        return $biblioteca;
    }
}