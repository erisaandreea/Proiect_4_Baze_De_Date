@extends('layouts.app')

@section('content')

<!-- Login Form -->
<section class="signup-section" id="signup">
    <div class="container px-4 px-lg-5">
        <div class="row gx-4 gx-lg-5">
            <div class="col-md-10 col-lg-6 mx-auto text-center">
                <i class="fas fa-user fa-2x mb-2 text-white"></i>
                <h2 class="text-white mb-5">Conecteaza-te!</h2>

                <?php if(session('error')): ?>
                    <div class="alert alert-danger"><?php echo session('error'); ?></div>
                <?php endif; ?>

                <?php if(session('success')): ?>
                    <div class="alert alert-success"><?php echo session('success'); ?></div>
                <?php endif; ?>

                <form method="POST" action="<?php echo route('login'); ?>" autocomplete="off">
                    <?php echo csrf_field(); ?>

                    <div class="mb-3">
                        <input class="form-control <?php echo $errors->has('email') ? 'is-invalid' : ''; ?>"
                               type="email" name="email"
                               autocomplete="new-password"
                               placeholder="Add email adress..." />
                        <?php if($errors->has('email')): ?>
                            <div class="invalid-feedback"><?php echo $errors->first('email'); ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <input class="form-control <?php echo $errors->has('password') ? 'is-invalid' : ''; ?>"
                               type="password" name="password"
                               autocomplete="new-password"
                               placeholder="Add Password ..." />
                        <?php if($errors->has('password')): ?>
                            <div class="invalid-feedback"><?php echo $errors->first('password'); ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3 d-flex align-items-center justify-content-center">
                        <input type="checkbox" name="remember" id="remember" class="me-2">
                        <label for="remember" class="text-white-50 mb-0">Tine-ma minte</label>
                    </div>

                    <button class="btn btn-primary w-100" type="submit">
                        Conecteaza-te!
                    </button>

                    <p class="text-white-50 mt-3">
                        Nu ai cont?
                        <a href="<?php echo route('register'); ?>" class="text-white">
                            Inregistreaza-te
                        </a>
                    </p>

                </form>
            </div>
        </div>
    </div>
</section>

<!-- Contact Info -->
<section class="contact-section bg-black">
    <div class="container px-4 px-lg-5">
        <div class="row gx-4 gx-lg-5">
            <div class="col-md-4 mb-3 mb-md-0">
                <div class="card py-4 h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-map-marked-alt text-primary mb-2"></i>
                        <h4 class="text-uppercase m-0">Adresa</h4>
                        <hr class="my-4 mx-auto" />
                        <div class="small text-black-50">Suceava, Romania</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3 mb-md-0">
                <div class="card py-4 h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-envelope text-primary mb-2"></i>
                        <h4 class="text-uppercase m-0">Email</h4>
                        <hr class="my-4 mx-auto" />
                        <div class="small text-black-50">contact@photoapp.ro</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3 mb-md-0">
                <div class="card py-4 h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-mobile-alt text-primary mb-2"></i>
                        <h4 class="text-uppercase m-0">Telefon</h4>
                        <hr class="my-4 mx-auto" />
                        <div class="small text-black-50">+40 700 000 000</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="social d-flex justify-content-center">
            <a class="mx-2" href="#"><i class="fab fa-twitter"></i></a>
            <a class="mx-2" href="#"><i class="fab fa-facebook-f"></i></a>
            <a class="mx-2" href="#"><i class="fab fa-github"></i></a>
        </div>
    </div>
</section>

@endsection