<?php

namespace App\Http\View\Composers;

use App\Models\Navbar;
use Illuminate\View\View;

class NavbarComposer
{
    /**
     * Bind data to the view.
     */
    public function compose(View $view): void
    {
        // Ambil Menu Utama (parent_id null) beserta anak-anaknya (submenu)
        $navbar_menus = Navbar::with('children')
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get();

        // Kirim variabel $navbar_menus ke semua view yang menggunakan composer ini
        $view->with('navbar_menus', $navbar_menus);
    }
}