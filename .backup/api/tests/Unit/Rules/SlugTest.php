<?php

namespace Tests\Unit\Rules;

use App\Rules\Rule;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class SlugTest extends TestCase
{
    private array $messages = [
        'The :attribute must be a valid slug (lowercase letters, numbers, and single hyphens only).',
        'The :attribute must not begin with hyphens.',
        'The :attribute must not end with hyphens.',
        'The :attribute must not contain double hyphens.',
    ];

    private \Closure $fail;

    public function setUp(): void
    {
        parent::setUp();

        $this->fail = function ($m) {
            $this->assertTrue(in_array($m, $this->messages));
        };
    }

    #[Test]
    public function slug_does_not_contain_upper_case_or_special_char(): void
    {
        // $this->withExceptionHandling();

        $slug = 'bad.slug';

        Rule::slug()->validate('slug', $slug, $this->fail);
    }

    #[Test]
    public function slug_does_not_begin_with_hyphen(): void
    {
        // $this->withExceptionHandling();

        $slug = '-bad-slug';

        Rule::slug()->validate('slug', $slug, $this->fail);
    }

    #[Test]
    public function slug_does_not_end_with_hyphen(): void
    {
        // $this->withExceptionHandling();

        $slug = 'bad-slug-';

        Rule::slug()->validate('slug', $slug, $this->fail);
    }

    #[Test]
    public function slug_does_not_contain_double_hyphen(): void
    {
        // $this->withExceptionHandling();

        $slug = 'bad--slug';

        Rule::slug()->validate('slug', $slug, $this->fail);
    }
}
