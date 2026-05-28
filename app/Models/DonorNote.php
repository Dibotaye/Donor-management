<?php

namespace App\Models;

/**
 * Alias — the real implementation lives in App\Infrastructure\Models\DonorNote.
 * This keeps Laravel conventions (factories, policies, etc.) working.
 */
class DonorNote extends \App\Infrastructure\Models\DonorNote {}