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
    <script src="{{asset('assets/js/datatable/datatables/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('assets/js/datatable/datatables/datatable.custom.js')}}"></script>
@endpush

@push('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/datatables.css') }}">
@endpush

<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row">
        <!-- Zero Configuration  Starts-->
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header pb-0 card-no-border">
                    <h4>Liste des seances</h4>
                    <span>Les différentes seances de l'association correspondent à l'ouverture de la reunion.</span>
                    <div class="m-t-10">
                        <button class="btn btn-primary" type="button" data-bs-toggle="modal"
                                data-bs-target="#createTypeModal">
                            Créer une nouvelle seance
                        </button>
                        <div wire:ignore.self class="modal fade" id="createTypeModal" tabindex="-1" role="dialog"
                             aria-labelledby="createTypeModal" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content">
                                    <div class="modal-body">
                                        <form wire:submit.prevent="register">
                                            @csrf
                                            <div class="card-header">
                                                <h4 class="card-title mb-0">Création d'une nouvelle seance</h4>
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
                                                            <label for="lieu" class="form-label">Lieu *</label>
                                                            <input
                                                                class="form-control @error('lieu') is-invalid @enderror"
                                                                autofocus
                                                                type="text" wire:model.defer="lieu" name="lieu"
                                                                placeholder="Nom de la seance"
                                                                id="lieu" aria-describedby="lieu"
                                                                required>
                                                            <x-error field="lieu"/>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-12">
                                                        <div class="mb-3">
                                                            <label for="ordre" class="form-label">Ordre du jour
                                                                *</label>
                                                            <textarea
                                                                class="form-control @error('ordre') is-invalid @enderror"
                                                                type="text" wire:model.defer="ordre" name="ordre"
                                                                aria-describedby="ordre" required
                                                                id="ordre" rows="5">

                                                            </textarea>
                                                            <x-error field="ordre"/>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-12">
                                                        <div class="mb-3">
                                                            <label for="user_id" class="form-label"> Président de seance *</label>
                                                            <select
                                                                class="form-control btn-square @error('user_id') is-invalid @enderror"
                                                                wire:model="user_id" name="user_id" id="user_id"
                                                                aria-describedby="user_id">
                                                                <option value="">--Selectionner--</option>
                                                                @foreach($users as $usr)
                                                                    <option
                                                                        value="{{ $usr->id }}"> {{ $usr->name }} </option>
                                                                @endforeach
                                                            </select>
                                                            <x-error field="user_id"/>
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
                    </div>
                </div>
                <div wire:ignore class="card-body">
                    <div class="table-responsive">
                        <table class="display" id="basic-1">
                            <thead>
                            <tr>
                                <th>Lieu</th>
                                <th>Ordre du jour</th>
                                <th>Président de seance</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($seances as $seance)
                                <tr>
                                    <td>{{ $seance->lieu }}</td>
                                    <td>{{ \Illuminate\Support\Str::limit($seance->ordre, 50) }}</td>
                                    <td>{{ $users->where('id', $seance->user_id)->value('name') }}</td>
                                    <td>{{ $seance->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <ul class="action">
                                            <li class="edit">
                                                <a data-bs-toggle="modal" data-bs-target="#type-{{ $seance->id }}">
                                                    <i class="icon-pencil-alt"></i>
                                                </a>
                                            </li>
                                            <!-- Start modal to update Type -->
                                            <div wire:ignore.self class="modal fade" id="type-{{ $seance->id }}"
                                                 tabindex="-1" role="dialog"
                                                 aria-labelledby="type-{{ $seance->id }}" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-body">
                                                            <form wire:submit.prevent="updateType({{$seance->id}})">
                                                                @csrf
                                                                <div class="card-header">
                                                                    <h4 class="card-title mb-0">Modification de
                                                                        seance {{ $seance->lieu }}</h4>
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

                                                                        <div class="col-md-12">
                                                                            <div class="mb-3">
                                                                                <label for="lib" class="form-label">libellé
                                                                                    *</label>
                                                                                <input
                                                                                    class="form-control @error('lib') is-invalid @enderror"
                                                                                    type="text" wire:model.defer="lib"
                                                                                    name="lib"
                                                                                    placeholder="{{ $seance->lieu }}"
                                                                                    id="lib" aria-describedby="lib"
                                                                                    required>
                                                                                <x-error field="lib"/>
                                                                            </div>
                                                                        </div>

                                                                    </div>
                                                                </div>
                                                                <div class="card-footer text-end">
                                                                    <button class="btn btn-primary" type="submit">
                                                                        Envoyer
                                                                    </button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- End modal to update Type -->
                                            <li class="delete"><a href="#"><i class="icon-eye"></i></a></li>
                                        </ul>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- Zero Configuration  Ends-->
    </div>
</div>
<!-- Container-fluid Ends-->
