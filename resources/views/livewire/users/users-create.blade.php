<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="edit-profile">
        <div class="row">

            <div class="col-xl-12">
                <form class="card" wire:submit="register">
                    @csrf
                    <div class="card-header">
                        <h4 class="card-title mb-0">Création d'un nouveau Membre</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">

                            <div class="col-sm-6 col-md-8">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nom & prénom *</label>
                                    <input class="form-control @error('name') is-invalid @enderror" autofocus
                                           type="text" wire:model="name" name="name" placeholder="Nom et prenom"
                                           id="name" aria-describedby="name"
                                           required>
                                    <x-error field="name" />
                                </div>
                            </div>

                            <div class="col-sm-6 col-md-4">
                                <div class="mb-3">
                                    <label for="parrain" class="form-label"> Parrain ? </label>
                                    <select class="form-control btn-square @error('parrain') is-invalid @enderror"
                                            wire:model="parrain" name="parrain" id="parrain" aria-describedby="parrain">
                                        <option value="">--Selectionner--</option>
                                        @foreach($users as $usr)
                                            <option value="{{ $usr->name }}"> {{ $usr->name }} </option>
                                        @endforeach
                                    </select>
                                    <x-error field="parrain"/>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="telephone" class="form-label">telephone *</label>
                                    <input class="form-control @error('telephone') is-invalid @enderror"
                                           type="number" wire:model="telephone" name="telephone" placeholder="telephone"
                                           id="telephone" aria-describedby="telephone" required>
                                    <x-error field="telephone" />
                                </div>
                            </div>

                            <div class="col-sm-6 col-md-5">
                                <div class="mb-3">
                                    <label for="cni"  class="form-label">CNI *</label>
                                    <input class="form-control @error('cni') is-invalid @enderror"
                                           type="text" wire:model="cni" name="cni" placeholder="cni"
                                           id="cni" aria-describedby="cni" required>
                                    <x-error field="cni" />
                                </div>
                            </div>

                            <div class="col-sm-6 col-md-3">
                                <div class="mb-3">
                                    <label for="sexe" class="form-label">Sexe *</label>
                                    <select class="form-control btn-square @error('sexe') is-invalid @enderror"
                                            wire:model="sexe" name="sexe" id="sexe" aria-describedby="sexe" required>
                                        <option value="">--Selectionner--</option>
                                        <option value="M">Masculin</option>
                                        <option value="F">Feminin</option>
                                    </select>
                                    <x-error field="sexe" />
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="card-footer text-end">
                        <button class="btn btn-primary" type="submit">Créer le membre</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid Ends-->
