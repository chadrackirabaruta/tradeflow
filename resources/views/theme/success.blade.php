@if (Session::has('success_message'))
    <div id="success-message" class="alert alert-success" style="margin-left:20px;">
        {{ Session::get('success_message') }}
    </div>
    <script>
        setTimeout(function() {
            document.getElementById('success-message').style.display = 'none';
        }, 7000); // 7000 milliseconds = 7 seconds
    </script>
@endif

@if (Session::has('errorMessage'))
    <div id="danger-message" class="alert alert-danger" style="margin-left:20px;">
        {{ Session::get('errorMessage') }}
    </div>
    <script>
        setTimeout(function() {
            document.getElementById('danger-message').style.display = 'none';
        }, 7000); // 7000 milliseconds = 7 seconds
    </script>
@endif

@if ($errors->any())
    <div id="danger-message" class="alert alert-danger" style="margin-left:20px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li class="text-danger"> {{ $error }} </li>
            @endforeach
        </ul>
    </div>
@endif


<!-- <div class="bloc-title">
    @if (session()->has('errorMessage'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                html: '<div><h2 class="text-danger">{{ session('errorMessage') }}</h2><div>',
            });
        </script>
    @endif

    @if (session()->has('success_message'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success',
                html: '<div><h2 class="text-success">{{ session('success_message') }}</h2><div>',
            });
        </script>
    @endif
</div> -->