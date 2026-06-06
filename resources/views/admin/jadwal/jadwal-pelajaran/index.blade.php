@extends('layouts.admin')

@section('content')
    <div class="card">
        <form method="GET" action="{{ route('admin.jadwal.jadwal-pelajaran.index') }}">
            <div class="form-group">
                <label for="kelas_id">Filter Kelas</label>
                <select name="kelas_id" id="kelas_id">
                    <option value="">-- Semua Kelas --</option>
                    @foreach($dataKelas as $item)
                        <option value="{{ $item->id }}" {{ (string) $kelasId === (string) $item->id ? 'selected' : '' }}>
                            {{ $item->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="hari_id">Filter Hari</label>
                <select name="hari_id" id="hari_id">
                    <option value="">-- Semua Hari --</option>
                    @foreach($dataHari as $item)
                        <option value="{{ $item->id }}" {{ (string) $hariId === (string) $item->id ? 'selected' : '' }}>
                            {{ $item->nama_hari }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Terapkan Filter</button>
                <a href="{{ route('admin.jadwal.jadwal-pelajaran.index') }}" class="btn btn-secondary">Reset</a>
                <a href="{{ route('admin.jadwal.jadwal-pelajaran.create') }}" class="btn btn-success">Tambah Jadwal</a>
            </div>
        </form>
    </div>

    @if($kelasId && $hariId)
        <div class="card">
            <h2 style="margin-top: 0;">Ringkasan Guru Akademik</h2>

            <table class="detail-table">
                <tr>
                    <td>Guru Pertama Akademik</td>
                    <td>{{ $guruPertamaAkademik?->nama_guru ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Guru Terakhir Akademik</td>
                    <td>{{ $guruTerakhirAkademik?->nama_guru ?? '-' }}</td>
                </tr>
            </table>

            <p style="margin-top: 16px; color: #6b7280;">
                Guru pertama dan terakhir akademik dihitung hanya dari slot dengan jenis <strong>pelajaran</strong>.
            </p>
        </div>
    @endif

    @php
        $urutanHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
    @endphp

    @forelse($dataJadwalPerKelas as $namaKelas => $items)
        @php
            $itemsPerHari = $items->groupBy(function ($item) {
                return $item->hari?->nama_hari ?? 'Tanpa Hari';
            });

            $hariTersedia = collect($urutanHari)->filter(function ($hari) use ($itemsPerHari) {
                return $itemsPerHari->has($hari);
            })->values();

            if ($hariTersedia->isEmpty()) {
                $hariTersedia = $itemsPerHari->keys()->values();
            }

            $cardId = 'kelas-' . \Illuminate\Support\Str::slug($namaKelas);
        @endphp

        <div class="card jadwal-kelas-card" id="{{ $cardId }}">
            <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:16px;">
                <div>
                    <h2 style="margin:0;">{{ $namaKelas }}</h2>
                    <p class="section-note" style="margin:4px 0 0 0;">
                        Total slot jadwal: {{ $items->count() }}
                    </p>
                </div>

                <span class="badge badge-success">{{ $items->count() }} Slot</span>
            </div>

            @if($hariTersedia->count() > 0)
                <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:18px;">
                    <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                        <button type="button" class="btn btn-secondary btn-prev-hari" data-target="{{ $cardId }}">
                            Previous
                        </button>

                        <span class="badge badge-warning hari-label" data-target="{{ $cardId }}">
                            {{ $hariTersedia->first() }}
                        </span>

                        <button type="button" class="btn btn-secondary btn-next-hari" data-target="{{ $cardId }}">
                            Next
                        </button>
                    </div>

                    <div class="section-note">
                        Navigasi hari untuk {{ $namaKelas }}
                    </div>
                </div>
            @endif

            @forelse($hariTersedia as $indexHari => $namaHari)
                @php
                    $jadwalHariIni = $itemsPerHari->get($namaHari, collect());
                @endphp

                <div class="jadwal-hari-panel"
                     data-card="{{ $cardId }}"
                     data-hari-index="{{ $indexHari }}"
                     data-hari-label="{{ $namaHari }}"
                     style="{{ $indexHari === 0 ? '' : 'display:none;' }}">
                    <div style="margin-bottom:12px;">
                        <h3 style="margin:0 0 4px 0; font-size:18px;">{{ $namaHari }}</h3>
                        <p class="section-note" style="margin:0;">
                            Menampilkan {{ $jadwalHariIni->count() }} slot jadwal untuk {{ $namaKelas }} pada hari {{ $namaHari }}.
                        </p>
                    </div>

                    <div class="table-wrapper">
                        <table class="table">
                            <thead>
                            <tr>
                                <th width="50">No</th>
                                <th width="170">Jam</th>
                                <th width="140">Jenis Jadwal</th>
                                <th width="220">Guru</th>
                                <th>Mata Pelajaran / Kegiatan</th>
                                <th width="100">Status</th>
                                <th width="220">Aksi</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($jadwalHariIni as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        Jam ke-{{ $item->jamPelajaran?->nomor_jam ?? '-' }}
                                        @if($item->jamPelajaran?->jam_mulai && $item->jamPelajaran?->jam_selesai)
                                            <br>
                                            {{ $item->jamPelajaran->jam_mulai }} - {{ $item->jamPelajaran->jam_selesai }}
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->jenis_jadwal === 'pelajaran')
                                            <span class="badge badge-success">Pelajaran</span>
                                        @else
                                            <span class="badge badge-warning">Non Pelajaran</span>
                                        @endif
                                    </td>
                                    <td>{{ $item->guru?->nama_guru ?? '-' }}</td>
                                    <td>{{ $item->mataPelajaran?->nama_mata_pelajaran ?? 'Kegiatan Non Pelajaran' }}</td>
                                    <td>
                                        @if($item->is_aktif)
                                            <span class="badge badge-success">Aktif</span>
                                        @else
                                            <span class="badge badge-danger">Tidak Aktif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div style="display:flex; gap:6px; flex-wrap:wrap;">
                                            <a href="{{ route('admin.jadwal.jadwal-pelajaran.show', $item) }}" class="btn btn-success" style="padding:6px 10px;">Detail</a>
                                            <a href="{{ route('admin.jadwal.jadwal-pelajaran.edit', $item) }}" class="btn btn-warning" style="padding:6px 10px;">Ubah</a>
                                            <form action="{{ route('admin.jadwal.jadwal-pelajaran.destroy', $item) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger" style="padding:6px 10px;">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">Belum ada data jadwal untuk {{ $namaHari }}.</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @empty
                <div class="section-note">Belum ada pembagian jadwal per hari.</div>
            @endforelse
        </div>
    @empty
        <div class="card">
            Belum ada data jadwal pelajaran.
        </div>
    @endforelse

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const cards = document.querySelectorAll('.jadwal-kelas-card');

            cards.forEach(function (card) {
                const cardId = card.id;
                const panels = card.querySelectorAll('.jadwal-hari-panel[data-card="' + cardId + '"]');
                const label = card.querySelector('.hari-label[data-target="' + cardId + '"]');
                const prevBtn = card.querySelector('.btn-prev-hari[data-target="' + cardId + '"]');
                const nextBtn = card.querySelector('.btn-next-hari[data-target="' + cardId + '"]');

                if (!panels.length || !label || !prevBtn || !nextBtn) {
                    return;
                }

                let currentIndex = 0;

                function renderHari(index) {
                    panels.forEach(function (panel, panelIndex) {
                        panel.style.display = panelIndex === index ? '' : 'none';
                    });

                    const activePanel = panels[index];
                    label.textContent = activePanel.getAttribute('data-hari-label');

                    prevBtn.disabled = index === 0;
                    nextBtn.disabled = index === panels.length - 1;

                    prevBtn.style.opacity = index === 0 ? '0.5' : '1';
                    nextBtn.style.opacity = index === panels.length - 1 ? '0.5' : '1';
                    prevBtn.style.cursor = index === 0 ? 'not-allowed' : 'pointer';
                    nextBtn.style.cursor = index === panels.length - 1 ? 'not-allowed' : 'pointer';
                }

                prevBtn.addEventListener('click', function () {
                    if (currentIndex > 0) {
                        currentIndex--;
                        renderHari(currentIndex);
                    }
                });

                nextBtn.addEventListener('click', function () {
                    if (currentIndex < panels.length - 1) {
                        currentIndex++;
                        renderHari(currentIndex);
                    }
                });

                renderHari(currentIndex);
            });
        });
    </script>
@endsection