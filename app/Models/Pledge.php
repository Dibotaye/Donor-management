<?php

namespace App\Models;

/**
 * Alias — the real implementation lives in App\Infrastructure\Models\Pledge.
 * This keeps Laravel conventions (factories, policies, etc.) working.
 */
class Pledge extends \App\Infrastructure\Models\Pledge {}