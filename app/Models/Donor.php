<?php

namespace App\Models;

/**
 * Alias — the real implementation lives in App\Infrastructure\Models\Donor.
 * This keeps Laravel conventions (factories, policies, etc.) working.
 */
class Donor extends \App\Infrastructure\Models\Donor {}