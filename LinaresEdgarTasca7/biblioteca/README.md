Instal·lació i execució:

composer install
php -S localhost:8000

Obrir al navegador: http://localhost:8000/index.php

URLs operatives:

index.php - Dashboard principal amb resum del sistema.

index.php?page=materials - Llistat de tots els materials (filtre opcional amb &type=llibre|revista|dvd).

index.php?page=material&id=X - Detall d'un material, accions ràpides i historial d'auditoria.

index.php?page=usuaris - Llistat d'usuaris registrats.

index.php?page=usuari&id=X - Perfil de l'usuari amb préstecs actius (&action=prestecs per a l'historial complet).

index.php?page=prestecs - Llistat de préstecs actius destacant els vençuts.

index.php?page=prestec&material_id=X&usuari_id=Y - Realitza un préstec.

index.php?page=retorn&material_id=X - Retorna un material i mostra la multa si n'hi ha.

index.php?page=reserves - Llistat de reserves actives.

index.php?page=reserva&material_id=X&usuari_id=Y - Crea una reserva.

index.php?page=estadistiques - Estadístiques generals de la biblioteca.

index.php?page=auditoria - Historial global d'accions de tots els materials.

index.php?page=demo_magic - Demo de __toString, __call, __get i __set.

index.php?page=demo_serialization - Demo de __sleep i __wakeup amb serialize().

index.php?page=demo_exceptions - Demo de les 5 excepcions personalitzades.

index.php?page=demo_autoload - Llistat de classes App\ carregades per Composer.

index.php?page=reset - Reinicia les dades de la sessió.

Decisions de disseny i millores

Router centralitzat: index.php gestiona totes les rutes amb match i captura les excepcions amb try/catch perquè no apareguin errors fatals.

Accions ràpides: la vista de detall del material inclou formularis per prestar, reservar i retornar directament.

Navegació per a demos: s'ha afegit una barra secundària amb accés directe a les 4 demos tècniques i al botó de reset.

Vídeo de demostració:

Enllaç: https://drive.google.com/file/d/1WC4kMVKPHqvI6qXgwOMEYVinEptCCYPz/view?usp=sharing
