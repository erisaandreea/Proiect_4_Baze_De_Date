@extends('layouts.app')

@section('content')

<!-- About -->
<section class="about-section text-center" id="about">
    <div class="container px-4 px-lg-5">
        <div class="row gx-4 gx-lg-5 justify-content-center">
            <div class="col-lg-8">
                <h2 class="text-white mb-4">Despre Noi</h2>
                <p class="text-white-50">
                    Suntem o echipa de fotografi pasionati de natura, portrete si fotografie urbana.
                    Fiecare cadru spune o poveste unica, surprinsa cu pasiune si dedicatie.
                </p>
            </div>
        </div>
        <img class="img-fluid" src="<?php echo asset('assets/img/ipad.png'); ?>" alt="About" />
    </div>
</section>

@endsection