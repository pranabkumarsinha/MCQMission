@section('main-content')
    <style>
        .error {
            text-align: center;
            background: #e9fdfe;
            height: 100vh;
        }
    </style>
    <section class="error">
        <div class="container">
            <img src="{{ asset('images/error.jpg') }}" alt="" />
            <p>Sorry, we can't find that page.
                You will have to explore the home page.</p>
        </div>
    </section>
@stop
