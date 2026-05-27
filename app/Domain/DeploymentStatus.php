<?php

declare(strict_types=1);

namespace App\Domain;

enum DeploymentStatus: string
{
    case DRAFT = 'DRAFT';
    case BLOCKED = 'BLOCKED';
    case READY = 'READY';
    case DEPLOYED = 'DEPLOYED';
    case ROLLED_BACK = 'ROLLED_BACK';
}
