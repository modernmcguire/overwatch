<?php

namespace ModernMcGuire\Overwatch\Tests\Fixtures;

use ModernMcGuire\Overwatch\Metrics\Metric;

class TotalUsers extends Metric
{
    const KEY = 'app_users';

    public function handle()
    {
        return 10;
    }
}
