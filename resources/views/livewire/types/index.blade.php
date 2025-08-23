@push('scripts')

    <script>
        document.addEventListener('livewire:load', () => {
            window.addEventListener('close-modal', () => {
                const modal = bootstrap.Modal.getInstance(document.getElementById('createTypeModal'))
                    ?? new bootstrap.Modal(document.getElementById('createTypeModal'));
                modal.hide();
            });
        });
    </script>

    <script>
        document.addEventListener('livewire:load', () => {
            window.addEventListener('close-modal-update', () => {
                document.querySelectorAll('[id^="type-"]').forEach(el => {
                    const modal = bootstrap.Modal.getInstance(el)
                        ?? new bootstrap.Modal(el);
                    modal.hide();
                });
            });
        });
    </script>

@endpush

<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row project-cards">
        <div class="col-md-12 project-list">
            <div class="card">
                <div class="row">
                    <div class="col-md-6">
                        <ul class="nav nav-tabs border-tab" id="top-tab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link">
                                    <i data-feather="target"></i>Liste des rubriques
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-0 me-0"></div>
                        <a class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createTypeModal">
                            <i data-feather="plus-square"> </i>Créer une nouvelle rubrique
                        </a>
                        <!-- Start modal creation nouelle rubrique -->
                        <div wire:ignore.self class="modal fade" id="createTypeModal" tabindex="-1" role="dialog"
                             aria-labelledby="createTypeModal" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content">
                                    <div class="modal-body">
                                        <form wire:submit.prevent="register">
                                            @csrf
                                            <div class="card-header">
                                                <h4 class="card-title mb-0">Création d'une nouvelle rubrique</h4>
                                            </div>
                                            <div class="card-body">

                                                @if ($errors->any())
                                                    <div class="alert alert-danger">
                                                        <ul class="mb-0">
                                                            @foreach ($errors->all() as $error)
                                                                <li>{{ $error }}</li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                @endif

                                                <div class="row">
                                                    <div class="col-sm-6 col-md-12">
                                                        <div class="mb-3">
                                                            <label for="name" class="form-label">Nom *</label>
                                                            <input
                                                                class="form-control @error('name') is-invalid @enderror"
                                                                autofocus
                                                                type="text" wire:model.defer="name" name="name"
                                                                placeholder="Nom de la rubrique"
                                                                id="name" aria-describedby="name"
                                                                required>
                                                            <x-error field="name"/>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-12">
                                                        <div class="mb-3">
                                                            <label for="lib" class="form-label">libellé *</label>
                                                            <input
                                                                class="form-control @error('lib') is-invalid @enderror"
                                                                type="text" wire:model.defer="lib" name="lib"
                                                                placeholder="libellé"
                                                                id="lib" aria-describedby="lib" required>
                                                            <x-error field="lib"/>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="card-footer text-end">
                                                <button class="btn btn-primary" type="submit">Envoyer</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End modal creation nouelle rubrique -->
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="card">
                <div class="card-body">
                    <div class="tab-content" id="top-tabContent">
                        <div class="tab-pane fade show active" id="top-home" role="tabpanel" aria-labelledby="top-home-tab">
                            <div class="row">
                                @foreach($types as $type)
                                    <div class="col-xxl-4 col-md-6">
                                        <div class="project-box"><span class="badge badge-light-warning">Detail</span>
                                            <h6>{{ $type->lib }}</h6>
                                            <div class="media">
                                                <img class="img-20 me-1 rounded-circle" src="{{ asset('assets/images/other-images/clock-face.png') }}" alt="" data-original-title="" title="">
                                                <div class="media-body">
                                                    <p> Id : {{ $type->name }}</p>
                                                </div>
                                            </div>
                                            <p>Etat général des finances de la rubrique {{ $type->lib }} .</p>
                                            <div class="row details">
                                                <div class="col-6"><span>Entrées </span></div>
                                                <div class="col-6 text-primary">12 </div>
                                                <div class="col-6"> <span>Sorties</span></div>
                                                <div class="col-6 text-primary">5</div>
                                                <div class="col-6"> <span>Solde Caisse</span></div>
                                                <div class="col-6 text-primary">7</div>
                                            </div>
                                            <div class="customers">
                                                <ul>
                                                    <li class="d-inline-block"><img class="img-30 rounded-circle" src="{{ asset('assets/images/user/user.png') }}" alt="" data-original-title="" title=""></li>
                                                    <li class="d-inline-block"><img class="img-30 rounded-circle" src="{{ asset('assets/images/user/user.png') }}" alt="" data-original-title="" title=""></li>
                                                    <li class="d-inline-block"><img class="img-30 rounded-circle" src="{{ asset('assets/images/user/user.png') }}" alt="" data-original-title="" title=""></li>
                                                    <li class="d-inline-block ms-2">
                                                        <p class="f-12">+10 More</p>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="project-status mt-4">
                                                <div class="media mb-0">
                                                    <p>{{ round(7*100/12) }}% </p>
                                                    <div class="media-body text-end">
                                                        <span> Disponible</span>
                                                    </div>
                                                </div>
                                                <div class="progress" style="height: 5px">
                                                    <div class="progress-bar-animated bg-primary progress-bar-striped" role="progressbar" style="width: {{ (7*100/12) }}%" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid Ends-->
