<div class="main-sidebar sidebar-style-3 " style="">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand">
            <a href="index-2.html"> <img src='{{ asset('images/logo.png') }}' width="60x"  style="background: white" >  LIGHT ACADEMY </a>
        </div>
        <div class="sidebar-brand sidebar-brand-sm">
            <a href="index-2.html">CP</a>
        </div>
        <ul class="sidebar-menu">
            <li class="menu-header">Accueil</li>
            <li class="dropdown ">
                <a href="/admin/dachboard" class="nav-link "><i class="fas fa-fire"></i><span>Accueil</span></a>
            </li>
            <li class="menu-header">Professeurs</li>
            <li class="dropdown">
                <a href="#" class="nav-link has-dropdown"><i class="fas fa-chalkboard-teacher"></i> <span>Professeurs</span></a>
                <ul class="dropdown-menu">
                    <li class=""><a class="nav-link" href="/professeurs">Liste des Professeurs</a></li>
                    <li ><a class="nav-link beep beep-sidebar" href="/professeurs/create">Ajouter Professeur</a></li>
                </ul>
            </li>

            <li class="menu-header">Étudiants</li>
            <li class="dropdown ">
                <a href="#" class="nav-link has-dropdown" data-toggle="dropdown"><i class="fas fa-user-graduate"></i> <span>Étudiants</span></a>
                <ul class="dropdown-menu">
                    <li class=""><a class="nav-link" href="/etudiants">Liste des Étudiants</a></li>
                    <li><a class="nav-link beep beep-sidebar" href="/etudiants/create">Ajouter Étudiant</a></li>
                </ul>
            </li>
            
            <li class="menu-header">Groupes</li>
            <li class="dropdown ">
                <a href="#" class="nav-link has-dropdown" data-toggle="dropdown"><i class="fas fa-users"></i> <span>Groupes</span></a>
                <ul class="dropdown-menu">
                    <li class=""><a class="nav-link">Liste des Groupes</a></li>
                    <li><a class="nav-link beep beep-sidebar" href="/groupes/create">Ajouter Groupe</a></li>
                </ul>
            </li>
            <li class="menu-header">Cours</li>
            <li class="dropdown ">
                <a href="#" class="nav-link has-dropdown" data-toggle="dropdown"><i class="fas fa-book"></i><span>Cours</span></a>
                <ul class="dropdown-menu">
                    <li class=" "><a class="nav-link" href="/cours">Liste des Cours</a></li>
                    <li><a class="nav-link beep beep-sidebar" href="/cours/create">Ajouter Cours</a></li>
                </ul>
            </li>

            <li class="menu-header">Utilisateurs</li>
            <li class="dropdown ">
                <a href="#" class="nav-link has-dropdown" data-toggle="dropdown"><i class="fas fa-user-shield"></i><span>Utilisateurs</span></a>
                <ul class="dropdown-menu">
                    <li class=" "><a class="nav-link" href="/usere">Liste des Utilisateurs</a></li>
                    <li><a class="nav-link beep beep-sidebar" href="/usere/create">Ajouter Utilisateur</a></li>
                </ul>
            </li>
        </ul><br>
        <div class="mb-4 p-3 hide-sidebar-mini">
            <a class="btn btn-primary btn-lg btn-block btn-icon-split" style="background-color: white; border-color: #fff; color: #ff2727;"><i class="fas fa-power-off"></i> Logout</a>
        </div>
    </aside>
</div>
