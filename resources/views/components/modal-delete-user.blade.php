<!-- Start modal suppression membre -->
<div class="modal fade" id="user-{{ $user->id }}" tabindex="-1" role="dialog" aria-labelledby="user-{{ $user->id }}"
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="modal-toggle-wrapper">
                    <ul class="modal-img">
                        <li><img src="{{asset('assets/images/gif/danger.gif')}}" alt="error"></li>
                    </ul>
                    <h4 class="text-center pb-2">Ohh! Voulez-vous vraiment supprimer {{$user->name }} {{ $user->id }}
                        ?? </h4>
                    <br>
                    <p class="text-center">
                        Merci de vous rassurer que le membre ne détient aucune écriture comptable dans les livres.</p>
                    <button class="btn btn-secondary d-flex m-auto" type="button"
                            wire:click="deleteUser({{ $user->id }})">OK
                    </button>
                    <br>
                    <button class="btn rounded-pill w-100 pb-0 dark-toggle-btn" type="button" data-bs-dismiss="modal">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End modal suppression membre -->
