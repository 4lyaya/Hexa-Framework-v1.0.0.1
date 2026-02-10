<div class="container">
    <h1>Login {{ $appName }}</h1>

    <form action="/login" method="POST">
        @csrf

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control">
        </div>

        @if($error)
        <div class="alert alert-danger">{{ $error }}</div>
        @endif

        <button type="submit" class="btn btn-primary">Login</button>
    </form>
</div>