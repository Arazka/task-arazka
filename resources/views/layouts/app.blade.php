<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Task Management</title>

    {{-- bootdtrap css --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>

    <main class="container d-flex flex-column justify-content-center align-items-center" style="max-width: 800px;">

        {{-- header --}}
        @auth
            <div class="w-100 border mt-4 rounded-4 p-4 mb-4" style="max-width: 800px;">
                <div class="w-100 d-flex justify-content-between align-items-center">
                    <div>
                        <a href="{{ route('dashboard.index') }}">Dashboard</a>
                        <a href="{{ route('tasks.index') }}">Task</a>
                        @if (Auth::user()->role === 'admin')
                            <a href="{{ route('users.index') }}">User</a>
                        @endif
                    </div>
                    <div class="dropdown">
                        <div class="dropdown-toggle fw-semibold" type="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Welcome back {{ Auth::user()->name }}!
                        </div>
                        <ul class="dropdown-menu">
                            @if (Auth::user()->role === 'user')
                                <li><a class="dropdown-item" href="{{ route('update.profile') }}">Profile</a></li>
                            @endif
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        @endauth

        {{-- content --}}
        @yield('content')
    </main>

    {{-- bootdtrap js --}}
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
        integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous">
    </script>

    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        })
    </script>

    @yield('scripts')
</body>

</html>
