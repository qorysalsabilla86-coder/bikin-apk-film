<div>
    <form action="{{ route(name: 'login.post')}} " method="POST">
        @csrf
        @method("POST")
        <input type="email" name="email" placeholder="Email">
<input type="password" name="password" placeholder="Password">
<button type="submit">Login </button>
</form>
</div>
