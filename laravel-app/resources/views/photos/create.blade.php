@extends('layouts.app')

@section('content')

<section class="signup-section" style="min-height: 100vh;">
    <div class="container px-4 px-lg-5">
        <div class="row justify-content-center" style="padding-top: 10rem;">
            <div class="col-md-6">
                <div class="card bg-black text-white p-4">

                    <h3 class="text-center text-white mb-4">Adauga Fotografie</h3>

                    <form method="POST" action="<?php echo route('photos.store'); ?>"
                          enctype="multipart/form-data" autocomplete="off">
                        <?php echo csrf_field(); ?>

                        <div class="mb-3">
                            <label class="text-white-50">Titlu</label>
                            <input type="text" name="title"
                                   class="form-control <?php echo $errors->has('title') ? 'is-invalid' : ''; ?>"
                                   placeholder="Titlul fotografiei">
                            <?php if($errors->has('title')): ?>
                                <div class="invalid-feedback"><?php echo $errors->first('title'); ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label class="text-white-50">Descriere</label>
                            <textarea name="description" class="form-control" rows="3"
                                      placeholder="Descriere..."></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="text-white-50">Imagine</label>
                            <input type="file" name="image"
                                   class="form-control <?php echo $errors->has('image') ? 'is-invalid' : ''; ?>"
                                   accept="image/*">
                            <?php if($errors->has('image')): ?>
                                <div class="invalid-feedback"><?php echo $errors->first('image'); ?></div>
                            <?php endif; ?>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Incarca Fotografia
                        </button>

                        <a href="<?php echo route('projects'); ?>" class="btn btn-secondary w-100 mt-2">
                            Anuleaza
                        </a>

                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection