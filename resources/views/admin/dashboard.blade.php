@extends('layouts.admin.app')
@section('title', 'Dachboard')
@section('content')
    <?php
    use App\Models\Admin;
    use App\Models\Professeur;
    use App\Models\Etudiant;
    use App\Models\Cours;
    use App\Models\Groupe;
    
    $professeurs = Professeur::count();
    $cours = Cours::count();
    $etudiants = Etudiant::count();
    $admins = Admin::count();
    $groups = Groupe::count();
    ?>
    <section class="section">
        <div class="row">
            <div class="col-lg-4 col-md-4 col-sm-12">
                <div class="card card-statistic-2">
                    <div class="card-icon shadow-primary bg-primary">
                        <i class="fas fa-users-line"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Admins</h4>
                        </div>
                        <div class="card-body">
                            {{ $admins }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-12">
                <div class="card card-statistic-2">
                    <div class="card-icon shadow-primary bg-primary">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Etudiants</h4>
                        </div>
                        <div class="card-body">
                            {{ $etudiants }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-12">
                <div class="card card-statistic-2">
                    <div class="card-icon shadow-primary bg-primary">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Professeurs</h4>
                        </div>
                        <div class="card-body">
                            {{ $professeurs }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-12">
                <div class="card card-statistic-2">
                    <div class="card-icon shadow-primary bg-primary">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Cours</h4>
                        </div>
                        <div class="card-body">
                            {{ $cours }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-12">
                <div class="card card-statistic-2">
                    <div class="card-icon shadow-primary bg-primary">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Groupes</h4>
                        </div>
                        <div class="card-body">
                            {{ $groups }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
