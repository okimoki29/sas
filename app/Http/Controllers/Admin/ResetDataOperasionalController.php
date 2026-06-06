<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResetDataOperasionalController extends Controller
{
    public function index(): View
    {
        return view('admin.reset-data.index', [
            'title' => 'Manajemen Periode Akademik',
            'subtitle' => 'Kelola periode aktif, arsip semester, dan persiapan pergantian tahun ajaran.',
        ]);
    }

    public function reset(Request $request): RedirectResponse
    {
        return redirect()
            ->route('admin.reset-data.index')
            ->with(
                'error',
                'Fitur reset data telah dinonaktifkan. Gunakan Manajemen Periode Akademik.'
            );
    }
}