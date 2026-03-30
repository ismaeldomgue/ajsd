@push('scripts')

    <script>
        document.addEventListener('livewire:load', () => {
            window.addEventListener('close-modal', () => {
                const modal = bootstrap.Modal.getInstance(document.getElementById('createSeanceModal'))
                    ?? new bootstrap.Modal(document.getElementById('createSeanceModal'));
                modal.hide();
            });
        });
    </script>

    <script>
        document.addEventListener('livewire:load', () => {
            window.addEventListener('close-modal-update', () => {
                document.querySelectorAll('[id^="editseance-"]').forEach(el => {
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
                    <div class="col-sm-12 d-flex justify-content-between align-items-center">
                        <div>
                            <h4>Liste des seances</h4>
                            <span>Les différentes seances de l'association (assemblée générale).</span>
                        </div>
                        <div class="m-t-10">
                            <button class="btn btn-primary" type="button" data-bs-toggle="modal"
                                    data-bs-target="#createSeanceModal" wire:click="resetFields">
                                Créer une nouvelle seance
                            </button>
                            <!-- End modal to create seance -->
                            <x-modal-create-seance :users="$users"/>
                            <!-- End modal to create seance -->
                        </div>
                    </div>

                </div>
                <div class="card-body">
                    <div wire:ignore class="table-responsive">
                        <table class="display" id="basic-1">
                            <thead>
                            <tr>
                                <th>Lieu</th>
                                <th>Ordre du jour</th>
                                <th>Date</th>
                                <th>Statut</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($seances as $seance)
                                <tr>
                                    <td>{{ $seance->lieu }}</td>
                                    <td>{{ \Illuminate\Support\Str::limit($seance->ordre, 50) }}</td>
                                    <td>{{ $seance->date_seance->format('d/m/Y') }}</td>
                                    <td>
                                        @if($seance->statut)
                                            <span class="badge rounded-pill badge-success">Ouverte</span>
                                        @else
                                            <span class="badge rounded-pill badge-dark">Fermée</span>
                                        @endif
                                    </td>
                                    {{--<td>{{ $users->where('id', $seance->user_id)->value('name') }}</td>--}}
                                    <td>
                                        <ul class="action">
                                            <li>
                                                <a class="btn btn-xs btn-outline-warning"
                                                   wire:click="editSeance({{ $seance->id }})" data-bs-toggle="modal"
                                                   data-bs-target="#editseance-{{ $seance->id }}">
                                                    <i class="icon-pencil"></i>
                                                </a>
                                            </li>

                                            {{-- <li class="delete">
                                                 <a class="btn btn-xs btn-outline-danger"
                                                    wire:click="editSeance({{ $seance->id }})" data-bs-toggle="modal"
                                                    data-bs-target="#editseance-{{ $seance->id }}">
                                                     <i class="icon-trash"></i>
                                                 </a>
                                             </li>--}}
                                        </ul>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    @foreach($seances as $seance)
                        <!-- Start modal to update seance -->
                        <x-modal-edit-seance :seance="$seance" :users="$users"/>
                        <!-- End modal to update seance -->
                    @endforeach
                </div>
            </div>
        </div>
        <!-- Zero Configuration  Ends-->
    </div>
</div>
<!-- Container-fluid Ends-->
