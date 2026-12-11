<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\LembagaPlaceholder;
use Illuminate\View\View;

class LembagaController extends Controller
{
    /**
     * Show the institutions that applied for a grant.
     */
    public function __invoke(): View
    {
        return view('admin.lembaga.index', [
            'lembaga' => LembagaPlaceholder::daftar(),
            'ringkasan' => LembagaPlaceholder::ringkasan(),
        ]);
    }
}
