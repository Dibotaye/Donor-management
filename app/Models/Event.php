<?php

namespace App\Models;

/**
 * Alias — the real implementation lives in App\Infrastructure\Models\Event.
 * This keeps Laravel conventions (factories, policies, etc.) working.
 */
class Event extends \App\Infrastructure\Models\Event {}