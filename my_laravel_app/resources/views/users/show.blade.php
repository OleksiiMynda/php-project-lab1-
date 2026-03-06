<h1>Деталі користувача</h1>
<p><strong>ID:</strong> {{ $user->id }}</p>
<p><strong>Ім'я:</strong> {{ $user->name }}</p>
<p><strong>Email:</strong> {{ $user->email }}</p>

<a href="{{ route('users.index') }}">Повернутися до списку</a>