<?php

declare(strict_types=1);

return ['solaire' => 'Équipement solaire']
    + array_map(static fn (array $service): string => $service['title'], $site['services'])
    + ['autre' => $site['contact']['other']];
