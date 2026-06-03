<x-layout>
    <div>
         <h1>Add Fakultas</h1>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger" >

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        
    @endif

    <form action="/fakultas" method="post">
        @csrf
        <div class="form-group">
            <input 
                name="nama_fakultas"
                type="text"
                class="form-control"
                value="{{ old('nama_fakultas') }}"
                placeholder="Nama Fakultas">
        </div>
        <div class="form-group">
            <input
                name="nama_dekan"
                type="text"
                class="form-control"
                placeholder="Nama Dekan">
        </div>
        <button type="submit" class="btn btn-primary">
            Simpan
        </button>
    </form>
</x-layout>