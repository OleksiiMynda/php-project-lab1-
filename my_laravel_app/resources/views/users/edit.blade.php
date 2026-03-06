<h1>Редагувати користувача: {{ $user->name }}</h1>

@if ($errors->any())
    <div style="color: red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('users.update', $user->id) }}" method="POST">
    @csrf
    @method('PUT') <label>Ім'я:</label><br>
    <input type="text" name="name" value="{{ $user->name }}"><br>
    
    <label>Email:</label><br>
    <input type="email" name="email" value="{{ $user->email }}"><br>
    
    <label>Новий пароль (залиште порожнім, якщо не хочете змінювати):</label><br>
    <input type="password" name="password"><br><br>
    
    <button type="submit">Оновити</button>
</form>