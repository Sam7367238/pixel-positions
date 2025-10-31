<?php

namespace Tests\Unit;

use App\Models\Employer;
use App\Models\Job;
use PHPUnit\Framework\TestCase;

use function PHPUnit\Framework\assertTrue;

class JobTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function test_belongs_to_employer(): void
    {
        $employer = Employer::factory() -> create();
        $job = Job::factory() -> create([
            "employer_id" => $employer -> id
        ]);

        assertTrue($job -> employer -> is($employer));
    }

    public function test_can_have_tags(): void {
        $job = Job::factory() -> create();

        $job -> tag("Front-end");

        assert(count($job -> tags) === 1);
    }
}