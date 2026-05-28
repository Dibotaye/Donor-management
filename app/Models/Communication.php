<?php

namespace App\Models;

/**
 * Alias — the real implementation lives in App\Infrastructure\Models\Communication.
 * This keeps Laravel conventions (factories, policies, etc.) working.
 */
class Communication extends \App\Infrastructure\Models\Communication {}