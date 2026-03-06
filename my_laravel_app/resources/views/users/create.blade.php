<h1>Створити користувача</h1>

@if ($errors->any())
    <div style="color: red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('users.store') }}" method="POST">
    @csrf
    <label>Ім'я:</label><br>
    <input type="text" name="name" value="{{ old('name') }}"><br>
    
    <label>Email:</label><br>
    <input type="email" name="email" value="{{ old('email') }}"><br>
    
    <label>Пароль:</label><br>
    <input type="password" name="password"><br><br>
    
    <button type="submit">Зберегти</button>
</form>