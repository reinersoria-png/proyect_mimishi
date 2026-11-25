<form method="POST" action="{{ route('perfil.contrasena') }}">@csrf @method('PATCH')
<label for="current_password">Contraseña actual</label><input id="current_password" name="current_password" type="password" autocomplete="current-password" required>
<label for="password">Nueva contraseña</label><input id="password" name="password" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
<label for="password_confirmation">Confirmar contraseña</label><input id="password_confirmation" name="password_confirmation" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
<button class="btn" type="submit">Cambiar contraseña</button></form>