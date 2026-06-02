<x-layout>
    <h1>Detail Prodi</h1>

        <table class="table" >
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
            </tbody>
        </table>
    </div>
</x-layout>
