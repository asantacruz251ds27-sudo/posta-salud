<label>
    Nombre completo
    <input type="text" name="name" value="{{ old('name', $usuario->name) }}" required>
    @error('name') <small style="color: #b3261e;">{{ $message }}</small> @enderror
</label>

<label>
    Correo electrónico
    <input type="email" name="email" value="{{ old('email', $usuario->email) }}" required>
    @error('email') <small style="color: #b3261e;">{{ $message }}</small> @enderror
</label>

<label>
    Rol en el sistema
    <select name="rol" required>
        <option value="">Selecciona un rol...</option>
        @foreach (\App\Models\User::ROLES as $clave => $etiqueta)
            <option value="{{ $clave }}" @selected(old('rol', $usuario->rol) === $clave)>
                {{ $etiqueta }}
            </option>
        @endforeach
    </select>
    @error('rol') <small style="color: #b3261e;">{{ $message }}</small> @enderror
</label>

<label>
    Contraseña {{ $usuario->exists ? '(dejar en blanco para mantener la actual)' : '' }}
    <input type="password" name="password" {{ $usuario->exists ? '' : 'required' }}>
    @error('password') <small style="color: #b3261e;">{{ $message }}</small> @enderror
</label>

<label>
    Confirmar contraseña
    <input type="password" name="password_confirmation" {{ $usuario->exists ? '' : 'required' }}>
</label>