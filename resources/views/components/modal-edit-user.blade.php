<!-- Start modal Modification membre -->
<div wire:ignore.self class="modal fade" id="edituser-{{ $user->id }}" tabindex="-1" role="dialog"
     aria-labelledby="edituser-{{ $user->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <form wire:submit.prevent="update({{ $user->id }})">
                    @csrf
                    <div class="card-header">
                        <h4 class="card-title mb-0">Modification de {{ $user->name }}</h4>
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
                            <div class="col-sm-12 col-md-12">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nom & prénom *</label>
                                    <input class="form-control @error('name') is-invalid @enderror" autofocus
                                           type="text" wire:model="name" name="name" placeholder="Nom et prenom"
                                           id="name" aria-describedby="name"
                                           required>
                                    <x-error field="name"/>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-12">
                                <div class="mb-3">
                                    <label for="parrain" class="form-label"> Parrain ? </label>
                                    <select class="form-control btn-square @error('parrain') is-invalid @enderror"
                                            wire:model="parrain" name="parrain" id="parrain" aria-describedby="parrain">
                                        <option value="">--Selectionner--</option>
                                        @foreach($parrains as $usr)
                                            @if($usr->name != 'AJSD' && $usr->name != $user->name)
                                                <option value="{{ $usr->name }}"> {{ $usr->name }} </option>
                                            @endif
                                        @endforeach
                                    </select>
                                    <x-error field="parrain"/>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-12">
                                <div class="mb-3">
                                    <label for="telephone" class="form-label">telephone *</label>
                                    <input class="form-control @error('telephone') is-invalid @enderror"
                                           type="number" wire:model="telephone" name="telephone" placeholder="telephone"
                                           id="telephone" aria-describedby="telephone" required>
                                    <x-error field="telephone"/>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-12">
                                <div class="mb-3">
                                    <label for="cni" class="form-label">CNI *</label>
                                    <input class="form-control @error('cni') is-invalid @enderror"
                                           type="text" wire:model="cni" name="cni" placeholder="cni"
                                           id="cni" aria-describedby="cni" required>
                                    <x-error field="cni"/>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-12">
                                <div class="mb-3">
                                    <label for="sexe" class="form-label">Sexe *</label>
                                    <select class="form-control btn-square @error('sexe') is-invalid @enderror"
                                            wire:model="sexe" name="sexe" id="sexe" aria-describedby="sexe" required>
                                        <option value="">--Selectionner--</option>
                                        <option value="M">Masculin</option>
                                        <option value="F">Feminin</option>
                                    </select>
                                    <x-error field="sexe"/>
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
<!-- End modal Modification membre -->
