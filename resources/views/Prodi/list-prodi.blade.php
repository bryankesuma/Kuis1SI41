<x-layout title="List Prodi">
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1>List Prodi</h1>

            <div>
                <a href="/fakultas/create" class="btn btn-primary">
                    Tambah Prodi
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Prodi</th>
                    <th>Nama Kaprodi</th>
                    <th>Alias Kaprodi</th>
                    <th width="250">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($fakultas as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nama_prodi }}</td>
                        <td>{{ $item->alias_prodi }}</td>
                        <td>{{ $item->nama_kaprodi }}</td>
                        <td>{{ $item->fakultas->nama_fakultas ?? 'Tidak ada fakultas ' }}</td>
                        <td class="d-flex gap-2">
                            <a
                                href="/prodi{{ $item->id }}"
                                class="btn btn-info btn-sm"
                            >
                                Detail
                            </a>

                            <a
                                href="/fakultas/{{ $item->id }}/edit"
                                class="btn btn-warning btn-sm"
                            >
                                Edit
                            </a>

                            <form
                                action="/fakultas/{{ $item->id }}"
                                method="POST"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')"
                                >
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">
                            Data fakultas belum tersedia.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layout>
