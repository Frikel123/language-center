@extends('layouts.admin.app')

@section('title', 'Professeurs')

@section('content')
    <!-- Modal -->
    <div class="modal fade" id="sendMailModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">

        <div class="modal-dialog">
            <div class="modal-content">

                <form id="sendMailForm">
                    @csrf
                    <div id="responseMessage" class="mt-3"
                        style="color:green; text-align:center; font-size:25px; font-weight:bold;"></div>

                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <div class="modal-header">
                        <h3 class="modal-title fs-5" id="exampleModalLabel">Send Email to Students</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fas fa-times fs-4 text-dark"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="emailSubject" class="form-label">Subject</label>
                            <input type="text" class="form-control" id="emailSubject" placeholder="Email subject"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="emailMessage" class="form-label">Message</label>
                            <textarea class="form-control" id="emailMessage" rows="4" placeholder="Your message" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="modalsendMailBtn">Send Email</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="mt-2">
        <h3>Professeur Information :</h3>
        <hr>
        <div style="width:150px;height:150px;margin-bottom:10px;">
            <img src="{{ asset('storage/' . $professeur->image) }}"
                style="height: 100%; width:100%; object-fit:cover; border-radius:10px;"
                alt="professeur  {{ $professeur->name }}" />

        </div>
        <p><span class="font-weight-bold">Name:</span> {{ $professeur->name }}</h4>
        <p>
            <span class="font-weight-bold">Tel :</span> {{ $professeur->tel }}
        </p>
        <p>
            <span class="font-weight-bold">Email :</span> {{ $professeur->email }}
        </p>
        <p>
            <span class="font-weight-bold">Cin :</span> {{ $professeur->cin }}
        </p>
    </div>

    <div class="mt-2">
        <h3>Liste de groupes affecter pour ce prof :</h3>
        <hr>
        <div class="d-flex align-items-center flex-wrap">
            @forelse ($professeur->groupes as $group)
                <div class="mr-2">
                    <p><span class="font-weight-bold">Name:</span> {{ $group->name }}</p>
                    <p>
                        <span class="font-weight-bold">Capacipte :</span> {{ $group->capacite }}
                    </p>
                    </p>
                    <p>
                        <span class="font-weight-bold">Date Debut :</span> {{ $group->date_debut }}
                    </p>
                    <p>
                        <span class="font-weight-bold">Date Fin :</span> {{ $group->date_fin }}
                    </p>
                    <button class="btn btn-info" id="btn-getEtudiants" data-groupId="{{ $group->id }}">Afficher les
                        etudiants de ce groupe</button>
                </div>

            @empty
                <h3 class="text-center">Aucun groupe affecter pour {{ $professeur->name }}</h3>
            @endforelse
        </div>
    </div>

    <div class="mt-4" style="display: none">
        <h3>
            Liste Des etudiants pour ce groupe :
        </h3>
        <hr>

        <div id="etudinats">

        </div>


    </div>



@endsection
