<x-layout>
    <h1>Detail Prodi</h1>

        <table class="table" >
             @if ($prodi->photo_kaprodi)
                <img src="{{ asset('storage/' .$prodi->photo_kaprodi) }}"
                    alt="{{ $prodi->nama_kaprodi }}">
            @else
                <div>No Photo</div>
            @endif
            
            <tbody>
                <tr>
                    <td>Nama Prodi</td>
                    <td>:</td>
                    <td>{{$fakulta->nama}}</td>
                </tr>
                <tr>
                    <td>Nama Kaprodi</td>
                    <td>:</td>
                    <td>{{$fakulta->kaprodi}}</td>
                </tr>
                <tr>
                    <td>Alias Prodi</td>
                    <td>:</td>
                    <td>{{$fakulta->alias}}</td>
                </tr>
                <tr>
                    <td>Photo Kaprodi</td>
                    <td>:</td>
                    <td>{{$prodi->photo}}</td>
                   
                </tr>
            </tbody>
        </table>
    </div>
</x-layout>
