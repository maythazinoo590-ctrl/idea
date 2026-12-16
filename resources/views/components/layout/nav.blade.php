<nav class="border-b border-border px-6">
    <div class="max-w-7xl mx-auto h-16 flex items-center justify-between">
        <div>
            <a href="/"> <img src="/images/logo.png" alt="" width="100" alt="Idea logo"></a>
        </div>
        <div class="flex items-center gap-6">
            @auth
                <form method="POST" action="/logout">
                    <button>Logout</button>
                </form>
            @endauth
            @guest
                <a href="/login" class="text-sm text-muted-foreground hover:text-foreground transition-colors">
                    Sign in
                </a>
                <a href="/register" class="btn">
                    Register
                </a>
            @endguest

        </div>
    </div>
</nav>
