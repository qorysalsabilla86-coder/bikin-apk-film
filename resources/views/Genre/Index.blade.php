<div>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>name</th>
        </tr>
</thead>
<body>
    @foreach ($genres as $genre)
    <tr>
        <td>{{ $genre->id }}</td>
    <td>{{ $genre->name }}</td>
    </tr>

    @endforeach
    </body>
    </table>
    <a href="{{  route(name:"genre.create") }}">
        <buttom>
            add genre
        </buttom>
    </a>
</div>
