<x-layout>
    <h1>Edit Prodi</h1>

    @if ($errors->any())
        <div class="alert alert-danger" >

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form action="/prodi/{{ $prodi->id }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <input type="text" name="nama_prodi"
            value="{{ old('nama_prodi', $prodi->nama_prodi) }}">
        <div class="form-group">
            <input 
                name="nama_prodi"
                type="text"
                value="{{ $fakultas->nama }}"
                class="form-control"
                placeholder="Nama Prodi">
        </div>
        <div class="form-group">
            <input
                name="nama_kaprodi"
                type="text"
                value="{{ $fakultas->kaprodi }}"
                class="form-control"
                placeholder="Nama Kaprodi">
        </div>
         <div class="form-group">
            <input
                name="alias_prodi"
                type="text"
                value="{{ $fakultas->alias }}"
                class="form-control"
                placeholder="Alias Prodi">
        </div>
        <button type="submit" class="btn btn-primary">
            Update
        </button>
    </form>

</x-layout>
