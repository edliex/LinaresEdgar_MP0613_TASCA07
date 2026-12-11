<?php

namespace App\Exceptions;

use Exception;

/**
 * Es llança quan no es troba un usuari per ID o per nom.
 */
class UsuariNoTrobatException extends Exception {}