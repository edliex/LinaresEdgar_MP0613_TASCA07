<?php

namespace App\Exceptions;

use Exception;

/**
 * Es llança quan es cerca un material per ID i no existeix a la biblioteca.
 */
class MaterialNoTrobatException extends Exception {}
