@extends('layouts.app')

@section('content')

<section class="projects-section bg-light" id="projects">
    <div class="container px-4 px-lg-5">

        <?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo session('success'); ?></div>
        <?php endif; ?>

        <!-- Search -->
        <form method="GET" action="<?php echo route('projects'); ?>" class="mb-5">
            <div class="row">
                <div class="col-md-8">
                    <input type="text" name="search" class="form-control"
                           placeholder="Cauta dupa titlu..."
                           value="<?php echo request('search'); ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Cauta</button>
                </div>
                <div class="col-md-2">
                    <a href="<?php echo route('projects'); ?>" class="btn btn-secondary w-100">Reset</a>
                </div>
            </div>
        </form>

        <?php if(count($photos) === 0): ?>
            <p class="text-center text-muted">Nu exista fotografii.</p>
        <?php endif; ?>

        <?php $first = true; $i = 0; foreach($photos as $photo): ?>

        <?php if($first): ?>
        <div class="row gx-0 mb-4 mb-lg-5 align-items-center">
            <div class="col-xl-8 col-lg-7">
                <img class="img-fluid mb-3 mb-lg-0"
                     src="<?php echo route('photos.image', $photo->id); ?>"
                     alt="<?php echo $photo->title; ?>" />
            </div>
            <div class="col-xl-4 col-lg-5">
                <div class="featured-text text-center text-lg-left">
                    <h4><?php echo $photo->title; ?></h4>
                    <p class="text-black-50 mb-0"><?php echo $photo->description; ?></p>
                </div>
            </div>
        </div>
        <?php $first = false; ?>

        <?php elseif($i % 2 !== 0): ?>
        <div class="row gx-0 mb-5 mb-lg-0 justify-content-center">
            <div class="col-lg-6">
                <img class="img-fluid"
                     src="<?php echo route('photos.image', $photo->id); ?>"
                     alt="<?php echo $photo->title; ?>" />
            </div>
            <div class="col-lg-6">
                <div class="bg-black text-center h-100 project">
                    <div class="d-flex h-100">
                        <div class="project-text w-100 my-auto text-center text-lg-left">
                            <h4 class="text-white"><?php echo $photo->title; ?></h4>
                            <p class="mb-0 text-white-50"><?php echo $photo->description; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php else: ?>
        <div class="row gx-0 justify-content-center">
            <div class="col-lg-6">
                <img class="img-fluid"
                     src="<?php echo route('photos.image', $photo->id); ?>"
                     alt="<?php echo $photo->title; ?>" />
            </div>
            <div class="col-lg-6 order-lg-first">
                <div class="bg-black text-center h-100 project">
                    <div class="d-flex h-100">
                        <div class="project-text w-100 my-auto text-center text-lg-right">
                            <h4 class="text-white"><?php echo $photo->title; ?></h4>
                            <p class="mb-0 text-white-50"><?php echo $photo->description; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php $i++; endforeach; ?>

    </div>
</section>

@endsection