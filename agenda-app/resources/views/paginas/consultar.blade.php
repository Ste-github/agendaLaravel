<x-layout titulo="Consultar">
    @csrf
    <div class="mb-3">
        <table class="table">
            <thead>
                <tr> 
                    <th scope="col">Código</th>
                    <th scope="col">Data</th>
                    <th scope="col">Descrição</th>
                    <th scope="col">Modificar</th>
                </tr>
            </thead>
                <tbody>
                    @foreach($ids as $id)
                    <tr>
                        <td scope="row">{{$d->id}}</td>
                        <td scope="row">{{$d->dataEvento}}</td>
                        <td scope="row">{{$d->descricao}}</td>
                        <td> logo = Bootstrap </td>
                    <tr>
                    @endforeach
                <t/body>
        </table>
    </div>
</x-layout>