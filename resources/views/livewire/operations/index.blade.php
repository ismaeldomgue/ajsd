@push('scripts')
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
                    <h4>Liste des Codes Opérations</h4>
                    <span>Les mises à jour des Codes opérations de l'association relèvent de la compétence de l'administrateur.</span>
                </div>
                <div wire:ignore class="card-body">
                    <div class="table-responsive">
                        <table class="display" id="basic-1">
                            <thead>
                            <tr>
                                <th>Nom</th>
                                <th>libellé</th>
                                <th>Date</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($operations as $ope)
                                <tr>
                                    <td>{{ $ope->ope }}</td>
                                    <td>{{ $ope->lib }}</td>
                                    <td>{{ $ope->created_at->format('d/m/Y') }}</td>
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
