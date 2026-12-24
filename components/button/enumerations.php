<?php

declare(strict_types=1);

namespace Uwuzu\Components\Button;

enum Color: string
{
    case Filled = 'filled';
    case Ghost = 'ghost';
    case Outlined = 'outlined';
    case Tonal = 'tonal';
}

enum Error: string
{
    case Always = 'always';
    case Hover = 'hover';
    case None = 'none';
}

enum Size: string
{
    case Large = 'large';
    case Medium = 'medium';
    case Small = 'small';
}
