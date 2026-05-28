<?php

namespace App\Models;

/**
 * Alias — the real implementation lives in App\Infrastructure\Models\Campaign.
 * This keeps Laravel conventions (factories, policies, etc.) working.
 */
class Campaign extends \App\Infrastructure\Models\Campaign {}