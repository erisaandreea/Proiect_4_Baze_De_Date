@extends('layouts.app')

@section('content')

<section class="about-section text-center" style="padding-top: 7rem;">
    <div class="container px-4 px-lg-5">
        <div class="row gx-4 gx-lg-5 justify-content-center">
            <div class="col-lg-8">
                <h2 class="text-white mb-4">
                    Bine ai venit, <?php echo auth()->user()->email; ?>!
                </h2>
                <p class="text-white-50">
                    Esti conectat ca 
                    <strong><?php echo auth()->user()->rol; ?></strong>.
                </p>
                <a href="<?php echo route('logout'); ?>" class="btn btn-primary mt-3">
                    Deconecteaza-te
                </a>
            </div>
        </div>
    </div>
</section>

@endsection