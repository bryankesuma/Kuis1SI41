<x-layout title="Tambah Prodi">

    <div class="container py-5">

        <div class="row justify-content-center">

            <div class="col-md-7">

                {{-- Card --}}
                <div class="card shadow border-0 rounded-4">

                    {{-- Header --}}
                    <div class="card-header bg-primary text-white py-3 rounded-top-4">
                        <h3 class="mb-0 fw-bold">
                           Form Tambah Prodi
                        </h3>
                    </div>

                    {{-- Body --}}
                    <div class="card-body">

                        {{-- Alert Error --}}
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">

                                <strong>Terjadi kesalahan!</strong>

                                <ul class="mb-0 mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>

                                <button type="button"
                                        class="btn-close"
                                        data-bs-dismiss="alert"
                                        aria-label="Close">
                                </button>

                            </div>
                        @endif

                        {{-- Form --}}
                        <form action="/prodi" method="POST" enctype="multipart/form-data">

                            @csrf
                            <input type="text" name="nama_prodi">
                            <input type="text" name="alias_prodi">
                            <input type="text" name="nama_kaprodi">
                            <input type="file" name="photo_kaprodi" accept="image/*">
                            <select name="fakultas_id">
                                @foreach ($fakultas as $f)
                                    <option value="{{ $f->id }}">{{ $f->nama_fakultas }}</option>
                                @endforeach
                            </select>

                            <div class="mb-3">

                                <label for ="prodi" class="form-label">
                                    aProdi
                                </label>
                                <select class="form-select" name="fakultas_id" id="fakultas">
                                    <option value="">Pilih Fakultas</option>
                                    @forreach
                                        <option value="{{ $fakultas->id }}">
                                            {{ $fakultas->nama_fakultas }}
                                        </option>
                                    @endforreach
                                </label>
                            </div>

                            <div class="mb-3">

                                <label class="form-label fw-semibold">
                                    Nama Prodi
                                </label>

                                <input
                                    type="text"
                                    name="nama_prodi"
                                    class="form-control"
                                    value="nama_prodi"
                                    placeholder="Masukkan nama prodi">

                            </div>

                            <div class="mb-3">

                                <label class="form-label fw-semibold">
                                    Alias Prodi
                                </label>

                                <input
                                    type="text"
                                    name="alias_prodi"
                                    class="form-control"
                                    value="alias_prodi"
                                    placeholder="Masukkan alias prodi">

                            </div>

                            <div class="mb-3">

                                <label class="form-label fw-semibold">
                                    Photo Kaprodi
                                </label>

                                <input
                                    type="text"
                                    name="photo_kaprodi"
                                    class="form-control"
                                    accept="image/*"
                                    placeholder="Pilih Photo Kaprodi">
                            </div>

                            <div class="mb-4">

                                <label class="form-label fw-semibold">
                                    Nama Kaprodi
                                </label>

                                <input
                                    type="text"
                                    name="nama_kaprodi"
                                    class="nama_kaprodi"
                                    value="{{ old('nama_dekan') }}"
                                    placeholder="Masukkan nama dekan">

                            </div>

                            {{-- Button --}}
                            <div class="d-flex justify-content-between">

                                <a href="{{ url('/fakultas') }}"
                                   class="btn btn-outline-secondary">
                                    Kembali
                                </a>

                                <button type="submit"
                                        class="btn btn-primary px-4">
                                    Simpan
                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-layout>