<?php

namespace Uwuzu\Components;

require_once __DIR__ . '/filter_attributes.php';
require_once __DIR__ . '/filter_classes.php';

class Helper
{
    use Helper\Traits\FilterAttributes;
    use Helper\Traits\FilterClasses;
}
