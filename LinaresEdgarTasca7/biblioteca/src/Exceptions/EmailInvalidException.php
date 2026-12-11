<?php

namespace App\Exceptions;

use Exception;

/**
 * Es llança quan s'intenta assignar un correu electrònic amb format incorrecte.
 */
class EmailInvalidException extends Exception {}