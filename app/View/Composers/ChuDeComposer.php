<?php

namespace App\View\Composers;

use App\Models\ChuDe;
use Illuminate\View\View;

class ChuDeComposer
{
    public function compose(View $view)
    {
        $view->with('chude', ChuDe::orderBy('tenchude')->get());
    }
}
