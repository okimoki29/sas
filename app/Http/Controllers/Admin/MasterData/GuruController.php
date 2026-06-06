<?php

namespace App\Http\Controllers\Admin\MasterData;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GuruController extends Controller
{
    public function index(): View
    {
        $dataGuru = Guru::with('user')
            ->orderBy('nama_guru')
            ->paginate(10);

        return view('admin.master-data.guru.index', [
            'title' => 'Data Guru',
            'subtitle' => 'Kelola data guru aktif yang digunakan pada jadwal pelajaran, absensi, jurnal mengajar, dan akun login guru.',
            'dataGuru' => $dataGuru,
        ]);
    }

    public function create(): View
    {
        return view('admin.master-data.guru.create', [
            'title' => 'Tambah Guru',
            'subtitle' => 'Input data guru baru.',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $dataValid = $request->validate([
            'nip' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('guru', 'nip'),
            ],
            'nuptk' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('guru', 'nuptk'),
            ],
            'nama_guru' => ['required', 'string', 'max:150'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'email' => [
                'nullable',
                'email',
                'max:150',
                Rule::unique('guru', 'email'),
            ],
            'alamat' => ['nullable', 'string'],
            'is_aktif' => ['required', 'boolean'],
        ], [
            'nama_guru.required' => 'Nama guru wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin harus L atau P.',
            'email.email' => 'Format email guru tidak valid.',
            'nip.unique' => 'NIPY sudah digunakan.',
            'nuptk.unique' => 'NUPTK sudah digunakan.',
            'email.unique' => 'Email guru sudah digunakan.',
        ]);

        $dataValid['nip'] = $this->normalisasiKolomOpsional($request->input('nip'));
        $dataValid['nuptk'] = $this->normalisasiKolomOpsional($request->input('nuptk'));
        $dataValid['email'] = $this->normalisasiKolomOpsional($request->input('email'));
        $dataValid['no_hp'] = $this->normalisasiKolomOpsional($request->input('no_hp'));
        $dataValid['alamat'] = $this->normalisasiKolomOpsional($request->input('alamat'));

        Guru::create($dataValid);

        return redirect()
            ->route('admin.master-data.guru.index')
            ->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function show(Guru $guru): View
    {
        $guru->load('user');

        return view('admin.master-data.guru.show', [
            'title' => 'Detail Guru',
            'subtitle' => 'Informasi lengkap data guru dan akun login.',
            'guru' => $guru,
        ]);
    }

    public function edit(Guru $guru): View
    {
        return view('admin.master-data.guru.edit', [
            'title' => 'Ubah Guru',
            'subtitle' => 'Perbarui data guru.',
            'guru' => $guru,
        ]);
    }

    public function update(Request $request, Guru $guru): RedirectResponse
    {
        $dataValid = $request->validate([
            'nip' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('guru', 'nip')->ignore($guru->id),
            ],
            'nuptk' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('guru', 'nuptk')->ignore($guru->id),
            ],
            'nama_guru' => ['required', 'string', 'max:150'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'email' => [
                'nullable',
                'email',
                'max:150',
                Rule::unique('guru', 'email')->ignore($guru->id),
            ],
            'alamat' => ['nullable', 'string'],
            'is_aktif' => ['required', 'boolean'],
        ], [
            'nama_guru.required' => 'Nama guru wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin harus L atau P.',
            'email.email' => 'Format email guru tidak valid.',
            'nip.unique' => 'NIPY sudah digunakan.',
            'nuptk.unique' => 'NUPTK sudah digunakan.',
            'email.unique' => 'Email guru sudah digunakan.',
        ]);

        $dataValid['nip'] = $this->normalisasiKolomOpsional($request->input('nip'));
        $dataValid['nuptk'] = $this->normalisasiKolomOpsional($request->input('nuptk'));
        $dataValid['email'] = $this->normalisasiKolomOpsional($request->input('email'));
        $dataValid['no_hp'] = $this->normalisasiKolomOpsional($request->input('no_hp'));
        $dataValid['alamat'] = $this->normalisasiKolomOpsional($request->input('alamat'));

        $guru->update($dataValid);

        return redirect()
            ->route('admin.master-data.guru.index')
            ->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy(Guru $guru): RedirectResponse
    {
        $guru->load('user');

        if ($guru->user) {
            return redirect()
                ->route('admin.master-data.guru.index')
                ->with('error', 'Data guru tidak dapat dihapus karena masih terhubung dengan akun login. Hapus atau lepas akun login terlebih dahulu.');
        }

        $guru->delete();

        return redirect()
            ->route('admin.master-data.guru.index')
            ->with('success', 'Data guru berhasil dihapus.');
    }

    public function resetPassword(Guru $guru): RedirectResponse
    {
        $guru->load('user');

        if (!$guru->user) {
            return redirect()
                ->route('admin.master-data.guru.index')
                ->with('error', 'Akun login guru belum tersedia, jadi password tidak bisa direset.');
        }

        $passwordBaru = 'SmkTbb#' . random_int(1000, 9999);

        $guru->user->update([
            'password' => Hash::make($passwordBaru),
            'password_reset_terakhir' => $passwordBaru,
        ]);

        return redirect()
            ->route('admin.master-data.guru.show', $guru)
            ->with('success', 'Password login untuk guru ' . $guru->nama_guru . ' berhasil direset menjadi ' . $passwordBaru . '.');
    }

    private function normalisasiKolomOpsional(?string $value): ?string
    {
        $value = trim((string) $value);

        if ($value === '' || $value === '-') {
            return null;
        }

        return $value;
    }
}