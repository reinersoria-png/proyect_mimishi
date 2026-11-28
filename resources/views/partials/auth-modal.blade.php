@guest
<dialog id="mimishiAuth" class="mimishi-auth" aria-labelledby="authTitulo" data-login="{{ route('login.form') }}" data-registro="{{ route('registro.form') }}" data-inicial="{{ old('_auth_panel', request('auth')) }}">
    <div class="auth-shell">
        <button type="button" class="auth-close" aria-label="Cerrar ventana">×</button>
        <div class="auth-brand"><img class="auth-brand-logo" src="{{ asset('images/LogoMimishi.png') }}" alt="MIMISHI"><span>Todo para tu michi</span><img class="auth-brand-photo" src="{{ asset('images/auth/acceso.webp') }}" alt="Gato en un rincón acogedor" ></div>
        <div class="auth-content">
            <h2 id="authTitulo">¡Qué gusto verte!</h2>
            <p class="auth-intro">Ingresa y encuentra todo para tu gato.</p>
            <div class="auth-switch" role="group" aria-label="Tipo de acceso"><button type="button" data-auth-switch="login">Iniciar sesión</button><button type="button" data-auth-switch="registro">Crear cuenta</button></div>
            <div class="auth-errors" role="alert" @if(!$errors->any() || !old('_auth_panel')) hidden @endif>@if(old('_auth_panel')) @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach @endif</div>
            <form method="POST" action="{{ route('login') }}" data-auth-form="login">@csrf
                <input type="hidden" name="_auth_panel" value="login">
                <label for="modal-login-email">Correo electrónico</label><input id="modal-login-email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}">
                <label for="modal-login-password">Contraseña</label><input id="modal-login-password" name="password" type="password" autocomplete="current-password" required>
                <button class="auth-submit" type="submit">Ingresar</button>
            </form>
            <form method="POST" action="{{ route('registro') }}" data-auth-form="registro" hidden>@csrf
                <input type="hidden" name="_auth_panel" value="registro">
                <label for="modal-registro-nombre">Nombre completo</label><input id="modal-registro-nombre" name="name" autocomplete="name" maxlength="255" required value="{{ old('name') }}">
                <label for="modal-registro-email">Correo electrónico</label><input id="modal-registro-email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}">
                <label for="modal-registro-tel">Teléfono</label><input id="modal-registro-tel" name="telefono" type="tel" inputmode="numeric" autocomplete="tel-national" maxlength="9" pattern="9[0-9]{8}" title="9 dígitos empezando por 9" required value="{{ old('telefono') }}">
                <label for="modal-registro-password">Contraseña (mínimo 8 caracteres)</label><input id="modal-registro-password" name="password" type="password" autocomplete="new-password" minlength="8" required>
                <label for="modal-registro-confirm">Confirmar contraseña</label><input id="modal-registro-confirm" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required>
                <button class="auth-submit" type="submit">Crear mi cuenta</button>
            </form>
        </div>
    </div>
</dialog>
@endguest
