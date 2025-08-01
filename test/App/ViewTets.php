<?php

namespace Tests\App;

use App\App\View;
use PHPUnit\Framework\TestCase;

class ViewTets extends TestCase
{
    public function testRender(): void
    {
        View::render('Home/index', [
            'title' => 'Login Management'
        ]);

        $this->expectOutputRegex('[Login Management]');
        $this->expectOutputRegex('[html]');
        $this->expectOutputRegex('[body]');
        $this->expectOutputRegex('[Login]');
        $this->expectOutputRegex('[Register]');
    }
}
