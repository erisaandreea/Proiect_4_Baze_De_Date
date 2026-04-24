\@extends('layouts.app')

@section('content')

<section class="signup-section" style="min-height: 100vh;">
    <div class="container px-4 px-lg-5">
        <div class="row justify-content-center" style="padding-top: 10rem;">
            <div class="col-md-5">
                <div class="card bg-black text-white p-4">

                    <h3 class="text-center text-white mb-4">Inregistrare</h3>

                    <form method="POST" action="<?php echo route('register'); ?>" autocomplete="off">
                        <?php echo csrf_field(); ?>

                        <div class="mb-3">
                            <label class="text-white-50">Email</label>
                            <input type="email" name="email"
                                   autocomplete="new-password"
                                   class="form-control <?php echo $errors->has('email') ? 'is-invalid' : ''; ?>"
                                   placeholder="email@example.com">
                            <?php if($errors->has('email')): ?>
                                <div class="invalid-feedback"><?php echo $errors->first('email'); ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label class="text-white-50">Parola</label>
                            <input type="password" name="password"
                                   autocomplete="new-password"
                                   class="form-control <?php echo $errors->has('password') ? 'is-invalid' : ''; ?>"
                                   placeholder="Parola ta">
                            <?php if($errors->has('password')): ?>
                                <div class="invalid-feedback"><?php echo $errors->first('password'); ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label class="text-white-50">Confirma Parola</label>
                            <input type="password" name="password_confirmation"
                                   autocomplete="new-password"
                                   class="form-control"
                                   placeholder="Repeta parola">
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Creeaza cont
                        </button>
                    </form>

                    <p class="text-center text-white-50 mt-3">
                        Ai deja cont?
                        <a href="<?php echo route('login'); ?>" class="text-white">
                            Conecteaza-te
                        </a>
                    </p>

                </div>
            </div>
        </div>
    </div>
</section>

@endsection