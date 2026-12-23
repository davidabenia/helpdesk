<?php

namespace App\Enum;

enum IncidentPriority: string
{
    case Open = 'open';
    case InProgress = 'in_progress';
    case Closed = 'closed';
}
