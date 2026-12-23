<?php

namespace App\Enum;

enum IncidentStatus: string
{
    case Open = 'open';
    case InProgress = 'in_progress';
    case Closed = 'closed';
}