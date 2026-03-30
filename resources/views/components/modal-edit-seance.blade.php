<div wire:ignore.self {{ $attributes->class(['modal fade']) }} id="editseance-{{ $seance->id }}" tabindex="-1"
     role="dialog" wire:key="edit-modal-{{ $seance->id }}"
     aria-labelledby="editseance-{{ $seance->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <form wire:submit.prevent="updateSeance({{ $seance->id }})">
                    @csrf
                    <div class="card-header">
                        <h4 class="card-title mb-0">Modification seance {{ $seance->name }}</h4>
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
                                    <label for="lieu" class="form-label">Date Seance *</label>
                                    <input
                                        class="form-control @error('date_seance') is-invalid @enderror"
                                        autofocus
                                        type="date" wire:model.defer="date_seance" name="date_seance"
                                        placeholder="Date de la seance"
                                        id="date_seance" aria-describedby="date_seance"
                                        required>
                                    <x-error field="date_seance"/>
                                </div>
                            </div>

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
                                    <label for="user_id" class="form-label">Membre accueillant </label>
                                    <select
                                        class="form-control btn-square @error('user_id') is-invalid @enderror"
                                        wire:model="user_id" name="user_id" id="user_id"
                                        aria-describedby="user_id">
                                        <option value="">--Selectionner--</option>
                                        @foreach($users as $usr)
                                            <option value="{{ $usr->id }}"> {{ $usr->name }} </option>
                                        @endforeach
                                    </select>
                                    <x-error field="user_id"/>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="mb-3">
                                    <div class="media align-items-center">
                                        <label class="col-form-label m-r-10 mb-0">Statut de la séance *</label>
                                        <div class="media-body text-end icon-state">
                                            <label class="switch mb-0">
                                                <input type="checkbox" id="statut" wire:model="statut"
                                                    @checked(old('statut', $seance->statut)) />
                                                <span class="switch-state"></span>
                                            </label>
                                        </div>
                                    </div>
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
