<?php

namespace App\Exceptions;

use Exception;

/**
 * Es llança quan s'intenta retornar un material que no estava prestat.
 */
class MaterialNoPrestatException extends Exception {}