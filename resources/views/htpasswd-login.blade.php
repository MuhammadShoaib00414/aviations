{{-- <form method="POST" action="{{ url('/htpasswd-login') }}">
    @csrf
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
</form> --}}
<style>
    /* From Uiverse.io by Satwinder04 */
    .input-container {
        position: relative;
        width: 200px;
    }

    .input-container .input-auth {
        font-size: 16px;
        width: 100%;
        border: none;
        border-bottom: 2px solid #979595;
        padding: 0px;
        background-color: transparent;
        outline: none;
    }

    .input-container .label {
        position: absolute;
        top: 0;
        left: 0;
        color: #979595;
        transition: all 0.3s ease;
        pointer-events: none;
    }

    .input-container .input-auth:focus~.label,
    .input-container .input-auth:valid~.label {
        top: -20px;
        font-size: 16px;
        color: #3b557c;
    }

    .input-container .underline {
        position: absolute;
        bottom: 0;
        left: 0;
        height: 2px;
        width: 100%;
        background-color: #3b557c;
        transform: scaleX(0);
        transition: all 0.3s ease;
    }

    .input-container .input-auth:focus~.underline,
    .input-container .input-auth:valid~.underline {
        transform: scaleX(1);
    }
</style>

<form method="POST" action="{{ url('/htpasswd-login') }}">
    @csrf
    <div class="row">
        <div class="col-12">
            <div class="input-container">
                <input class="input-auth" type="text" name="username" required>
                <label for="input" class="label">Username</label>
                <div class="underline"></div>
            </div>
        </div>
        <div class="col-12">
            <div class="input-container">
                <input class="input-auth" type="password" name="password" required>
                <label for="input" class="label">Password</label>
                <div class="underline"></div>
            </div>
        </div>
        <div class="col-12">
            <button type="submit">Login</button>
        </div>
    </div>

</form>
