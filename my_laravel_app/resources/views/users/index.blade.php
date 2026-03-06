<h1>Список користувачів</h1>
<a href="{{ route('users.create') }}">Створити нового</a>

@if (session('success'))
    <div style="color: green;">{{ session('success') }}</div>
@endif

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Ім'я</th>
        <th>Email</th>
        <th>Дії</th>
    </tr>
    @foreach ($users as $user)
    <tr>
        <td>{{ $user->id }}</td>
        <td>{{ $user->name }}</td>
        <td>{{ $user->email }}</td>
        <td>
            <a href="{{ route('users.show', $user->id) }}">Перегляд</a>
            <a href="{{ route('users.edit', $user->id) }}">Редагувати</a>
            
            <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Ви впевнені, що хочете видалити цього користувача?');">
                @csrf
                @method('DELETE')
                <button type="submit">Видалити</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

{{ $users->links() }}