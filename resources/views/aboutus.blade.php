<div>
    <body>
        {{-- <h1>A propos de nous</h1>
        <p>Ce que nous vous offronsm vous ne pouvew le trouver nulle part ailleurs dans votre vie</p>
        <p>Name: {{$name}}</p>
        <p>Email: {{$email}}</p> --}}

        @for($i = 0; $i < 16; $i++)
        <p>Voici pour vous : {{ $i }}</p>
        @if($i == 5)
        <p>Voici le type que nous cherchons c'est extctement {{ $i }}</p>
        @endif
        @endfor 
    </body>
</div>