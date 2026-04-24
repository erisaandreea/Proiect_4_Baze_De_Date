@extends('layouts.app')

@section('content')

<section class="projects-section bg-light" style="padding-top: 7rem;">
    <div class="container px-4 px-lg-5">

        <h2 class="mb-4">Panou Admin</h2>
        <p>Bine ai venit, <strong><?php echo auth()->user()->email; ?></strong>!</p>

        <?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo session('success'); ?></div>
        <?php endif; ?>

        <!-- Admini -->
        <h4 class="mt-4">Administratori</h4>
        <table class="table table-bordered table-hover">
            <thead class="table-danger">
                <tr>
                    <th>#</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Actiuni</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($admins as $user): ?>
                <tr>
                    <td><?php echo $user->id; ?></td>
                    <td><?php echo $user->email; ?></td>
                    <td><span class="badge bg-danger">Admin</span></td>
                    <td>
                        <?php if($user->id !== auth()->user()->id): ?>
                        <form method="POST" action="<?php echo route('admin.role', $user->id); ?>" style="display:inline">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="rol" value="user">
                            <button class="btn btn-sm btn-warning">Fa User</button>
                        </form>
                        <form method="POST" action="<?php echo route('admin.delete', $user->id); ?>" style="display:inline">
                            <?php echo csrf_field(); ?>
                            <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Stergi acest admin?')">
                                Sterge
                            </button>
                        </form>
                        <?php else: ?>
                            <span class="text-muted">Tu</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Utilizatori -->
        <h4 class="mt-4">Utilizatori</h4>
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Actiuni</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($users as $user): ?>
                <tr>
                    <td><?php echo $user->id; ?></td>
                    <td><?php echo $user->email; ?></td>
                    <td><span class="badge bg-secondary">User</span></td>
                    <td>
                        <form method="POST" action="<?php echo route('admin.role', $user->id); ?>" style="display:inline">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="rol" value="admin">
                            <button class="btn btn-sm btn-success">Fa Admin</button>
                        </form>
                        <form method="POST" action="<?php echo route('admin.delete', $user->id); ?>" style="display:inline">
                            <?php echo csrf_field(); ?>
                            <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Stergi acest utilizator?')">
                                Sterge
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Fotografii -->
<h4 class="mt-5">Fotografii</h4>

<a href="<?php echo route('photos.create'); ?>" class="btn btn-success mb-3">
    + Adauga Fotografie
</a>

<table class="table table-bordered table-hover">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Poza</th>
            <th>Titlu</th>
            <th>Descriere</th>
            <th>Actiuni</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($photos as $photo): ?>
        <tr>
            <td><?php echo $photo->id; ?></td>
            <td>
                <img src="<?php echo route('photos.image', $photo->id); ?>"
                     style="height: 60px; width: 80px; object-fit: cover;">
            </td>
            <td><?php echo $photo->title; ?></td>
            <td><?php echo $photo->description; ?></td>
            <td>
                <!-- Formular editare -->
                <form method="POST" action="<?php echo route('photos.update', $photo->id); ?>"
                      enctype="multipart/form-data" class="mb-2">
                    <?php echo csrf_field(); ?>

                    <div class="mb-1">
                        <input type="text" name="title" class="form-control form-control-sm"
                               value="<?php echo $photo->title; ?>" placeholder="Titlu">
                    </div>
                    <div class="mb-1">
                        <input type="text" name="description" class="form-control form-control-sm"
                               value="<?php echo $photo->description; ?>" placeholder="Descriere">
                    </div>
                    <div class="mb-1">
                        <input type="file" name="image" class="form-control form-control-sm"
                               accept="image/*">
                        <small class="text-muted">Lasa gol daca nu vrei sa schimbi poza</small>
                    </div>
                    <button class="btn btn-sm btn-warning w-100">Salveaza</button>
                </form>

                <!-- Sterge -->
                <form method="POST" action="<?php echo route('photos.delete', $photo->id); ?>">
                    <?php echo csrf_field(); ?>
                    <button class="btn btn-sm btn-danger w-100"
                            onclick="return confirm('Stergi poza?')">
                        Sterge
                    </button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

        <a href="<?php echo route('admin.logs'); ?>" class="btn btn-primary mt-3">
            Vezi Loguri
        </a>

    </div>
</section>

@endsection