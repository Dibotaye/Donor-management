<?php

namespace App\Models;

/**
 * Alias — the real implementation lives in App\Infrastructure\Models\Donation.
 * This keeps Laravel conventions (factories, policies, etc.) working.
 */
class Donation extends \App\Infrastructure\Models\Donation {}