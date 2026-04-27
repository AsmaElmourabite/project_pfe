<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;
    protected function mockServices()
{
    $businessUtil = $this->mock(\App\Utils\BusinessUtil::class);
    $moduleUtil = $this->mock(\App\Utils\ModuleUtil::class);

    $businessUtil->shouldReceive('activityLog')->andReturn(true);
    $moduleUtil->shouldReceive('hasThePermissionInSubscription')->andReturn(true);

    return [$businessUtil, $moduleUtil];
}
}
