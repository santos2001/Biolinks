<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

<div class="container">


    <div class="row my-5">

        <h5>Preencha o formulário para fazer login no sistema</h5>

        <div class="justify-content-center align-items-center col-lg-6 col-md-6 col-sm-12 col/12">

            <div class="badge badge-danger">
            @if ($errors->any())

                @foreach($errors as $item)
                    {{ $item }}
                @endforeach

            @endif
            </div>


        <form method="POST" action="{{ route("login") }}" class="shadow p-3 rounded">
            @csrf

            <div class="form-group my-4">
                <label><strong>Email</strong></label>
                 <input type="email" placeholder="insira o seu email" name="email" class="form-control border-secondary my-2" required />
            </div>


            <div class="form-group my-4">
                <label><strong>Palavra passe</strong></label>
                <input type="password" placeholder="insira sua palavra passe" name="password" class="form-control border-secondary my-2" required  />
            </div>

            <input type="submit" class="btn btn-success w-100" value="ENVIAR" />

        </form>
        </div>


    </div>
</div>
